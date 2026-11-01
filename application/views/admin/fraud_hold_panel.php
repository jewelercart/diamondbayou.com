<?php
/**
 * Admin order page: ID-check hold and secure-fulfillment details.
 * Expects $row_ordt (the dev_order row).
 */
$fraudReady = array_key_exists('fraud_hold', $row_ordt);
$CI =& get_instance();
$CI->load->library('plaid_idv');
$plaidOn = $CI->plaid_idv->enabled();
$onHold = $fraudReady && (int) $row_ordt['fraud_hold'] === 1;
$status = $fraudReady ? $row_ordt['id_verification_status'] : 'NONE';
$flash = $this->session->flashdata('fraud_msg');
$easyPostFlash = $this->session->flashdata('easypost_msg');
$CI->load->library('Easypost_service');
$easyPostTestMode = $CI->easypost_service->isTestMode();
$easyPostMode = $easyPostTestMode ? 'TEST' : 'PRODUCTION';
$easyPostState = $this->session->userdata('easypost_order_' . (int) $row_ordt['id'] . '_' . strtolower($easyPostMode));
// Full order total = items + sales tax + shipping (what the card is charged).
$fullTotal = round((float) $row_ordt['totalprice'] * (1 + (float) $row_ordt['salestax_percent'] / 100) + (float) $row_ordt['shiping_price'], 2);
$orderTotal = (isset($row_ordt['amount_paid']) && (float) $row_ordt['amount_paid'] > 0) ? (float) $row_ordt['amount_paid'] : $fullTotal;
$daysHeld = ($onHold && !empty($row_ordt['hold_started'])) ? floor((time() - strtotime($row_ordt['hold_started'])) / 86400) : 0;
$piId = $fraudReady ? $row_ordt['stripe_payment_intent_id'] : '';

// The shipping address the buyer entered for THIS order (a copy saved at checkout, so later profile edits cannot change it).
$ship = $CI->db->get_where($CI->config->item('table_perfix') . 'shippinginfo', array('orderid' => $row_ordt['orders_id']), 1)->row_array();
$cust = $CI->db->get_where($CI->config->item('table_perfix') . 'customerinfo', array('id' => $row_ordt['customerid']), 1)->row_array();
$shipLines = array();
$shipFlags = array();
if ($ship) {
    $name = trim($ship['billfname'] . ' ' . $ship['billlname']);
    $addr = trim($ship['toaddress']);
    $loc = trim(implode(', ', array_filter(array(trim($ship['tocity']), trim($ship['tostate']), trim($ship['tocountry'])))) . ' ' . trim($ship['topostcode']));
    $shipLines = array_filter(array($name, trim($ship['tocompany']), $addr, $loc, trim($ship['tophone'])));
    $haystack = $addr . ' ' . $ship['tocompany'];
    if (!preg_match('/post\s*office|\busps\b|\bp\.?\s*o\.?\s*box\b|united states postal/i', $haystack)) {
        $shipFlags[] = 'Does not look like a post office address (no "Post Office", "USPS" or "P.O. Box" in it). Check before shipping.';
    }
    if ($cust && trim($cust['billing_postcode']) !== '' && trim($ship['topostcode']) !== '' && trim($cust['billing_postcode']) !== trim($ship['topostcode'])) {
        $shipFlags[] = 'Shipping ZIP (' . $ship['topostcode'] . ') is different from the billing ZIP (' . $cust['billing_postcode'] . ').';
    }
} else {
    $shipFlags[] = 'No shipping address was saved for this order.';
}
$stripeBase = ($fraudReady && $row_ordt['stripe_mode'] === 'test') ? 'https://dashboard.stripe.com/test/payments/' : 'https://dashboard.stripe.com/payments/';
if ($flash) { ?>
<div style="padding:10px 14px;margin:10px 0;background:#e8f1fb;border-left:4px solid #0C4C7F;"><?php echo htmlspecialchars($flash, ENT_QUOTES, 'UTF-8'); ?></div>
<?php }
if ($easyPostFlash) { ?>
<div style="padding:10px 14px;margin:10px 0;max-width:760px;background:#fff8df;border-left:4px solid #e3b341;"><?php echo htmlspecialchars($easyPostFlash, ENT_QUOTES, 'UTF-8'); ?></div>
<?php }
if ($onHold) { ?>
<div style="border:2px solid #dc3545;border-radius:6px;margin:14px 0;max-width:760px;background:#fff;">
	<div style="background:#dc3545;color:#fff;padding:10px 16px;font-weight:600;">
		&#128680; ID CHECK REQUIRED &mdash; card authorized, NOT charged yet
		<span style="float:right;font-weight:normal;">Day <?php echo (int) $daysHeld; ?> of <?php echo (int) FRAUD_HOLD_DAYS; ?> before automatic release</span>
	</div>
	<div style="padding:14px 16px;">
		<p style="margin:0 0 8px;"><strong>Amount on hold:</strong> $<?php echo number_format($fullTotal, 2); ?> (items + tax + shipping)<br>
		<strong>ID check status:</strong> <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?><?php if ($plaidOn && !empty($row_ordt['plaid_idv_session_id'])) { ?> (Plaid link sent, attempt <?php echo (int) $row_ordt['verification_attempts'] + 1; ?> of 3)<?php } ?>
		<?php if (!empty($row_ordt['verified_legal_name'])) { ?> &middot; <strong>Name on ID:</strong> <?php echo htmlspecialchars($row_ordt['verified_legal_name'], ENT_QUOTES, 'UTF-8'); ?><?php } ?>
		<?php if ($piId) { ?><br><a href="<?php echo $stripeBase . urlencode($piId); ?>" target="_blank" rel="noopener">View this payment in Stripe</a><?php } ?></p>
		<p style="margin:0 0 10px;font-size:13px;color:#555;">Before charging: confirm the buyer's identity (call them, check the government ID name matches the name on the card/order), then press <em>Verify &amp; Capture</em>.</p>
		<form method="post" action="<?php echo SITE_URL; ?>admin/fraud_hold_action/<?php echo (int) $row_ordt['id']; ?>" style="display:inline;" onsubmit="return confirm('Confirm the ID matches. This will CHARGE the customer card and release the order for shipping.');">
			<input type="hidden" name="action" value="verify">
			<button type="submit" class="btn btn-success" style="margin-right:8px;">Verify &amp; Capture payment</button>
		</form>
		<?php if ($plaidOn) { ?>
		<form method="post" action="<?php echo SITE_URL; ?>admin/fraud_hold_action/<?php echo (int) $row_ordt['id']; ?>" style="display:inline;" onsubmit="return confirm('Email the buyer a new Plaid ID verification link?');">
			<input type="hidden" name="action" value="send_link">
			<button type="submit" class="btn btn-primary" style="margin-right:8px;"><?php echo empty($row_ordt['plaid_idv_session_id']) ? 'Send ID verification link' : 'Resend ID verification link'; ?></button>
		</form>
		<?php } ?>
		<form method="post" action="<?php echo SITE_URL; ?>admin/fraud_hold_action/<?php echo (int) $row_ordt['id']; ?>" style="display:inline;" onsubmit="return confirm('Release the hold and CANCEL this order? Nothing will be charged.');">
			<input type="hidden" name="action" value="release">
			<button type="submit" class="btn btn-danger">Release hold &amp; cancel order</button>
		</form>
	</div>
</div>
<?php } elseif ($fraudReady && $status !== 'NONE') { ?>
<div style="padding:10px 14px;margin:10px 0;max-width:760px;background:#f3f7fa;border-left:4px solid #0C4C7F;">
	<strong>ID check:</strong> <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>
	<?php if ($piId) { ?> &middot; <a href="<?php echo $stripeBase . urlencode($piId); ?>" target="_blank" rel="noopener">Stripe payment</a><?php } ?>
</div>
<?php } ?>

<?php if ($fraudReady && ($piId || $onHold)) { ?>
<div style="margin:10px 0;padding:12px 16px;max-width:760px;background:#f8f9fa;border:1px solid #dee2e6;">
	<strong>Secure fulfillment</strong><br>
	Ship via <strong>USPS Registered Mail</strong> to the address below, marked <strong>HOLD FOR PICKUP</strong> to the verified buyer name.<br>
	<div style="margin:8px 0;padding:8px 12px;background:#fff;border:1px solid #cfd8e3;">
		<strong>Ship to (as entered at checkout):</strong><br>
		<?php if ($shipLines) { echo nl2br(htmlspecialchars(implode(PHP_EOL, $shipLines), ENT_QUOTES, 'UTF-8')); } else { echo '<em>none saved</em>'; } ?>
		<?php foreach ($shipFlags as $f) { ?>
		<div style="margin-top:6px;color:#a94442;font-weight:600;">&#9888; <?php echo htmlspecialchars($f, ENT_QUOTES, 'UTF-8'); ?></div>
		<?php } ?>
	</div>
	Declared / insured value: <strong>$<?php echo number_format(min($orderTotal, 50000), 2); ?></strong> (USPS Registered Mail maximum $50,000). Signature and matching photo ID required at pickup.
	<div style="margin-top:12px;padding:10px 12px;background:#eef5fb;border:1px solid #bfd3e6;">
		<strong>EasyPost <?php echo $easyPostMode; ?> USPS Registered Mail label</strong>
		<?php if (!$easyPostTestMode) { ?><div style="margin-top:5px;color:#a94442;font-weight:600;">Production mode: buying a label charges the EasyPost wallet. Use only a real paid and ID-verified order.</div><?php } ?>
		<?php if (is_array($easyPostState) && !empty($easyPostState['purchased'])) { $epPurchased = $easyPostState['purchased']; ?>
		<div style="margin-top:6px;">
			<strong><?php echo $easyPostMode; ?> label created:</strong> <?php echo htmlspecialchars($epPurchased['carrier'] . ' ' . $epPurchased['service'], ENT_QUOTES, 'UTF-8'); ?>,
			$<?php echo number_format((float) $epPurchased['rate'], 2); ?><br>
			<strong>Tracking:</strong> <?php echo htmlspecialchars($epPurchased['tracking_code'], ENT_QUOTES, 'UTF-8'); ?>
			<?php if (!empty($epPurchased['label_url'])) { ?> &middot; <a href="<?php echo htmlspecialchars($epPurchased['label_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Open label</a><?php } ?>
		</div>
		<?php } elseif (is_array($easyPostState) && !empty($easyPostState['rates'])) { ?>
		<div style="margin-top:8px;">
			<?php if (!empty($easyPostState['to_address'])) { ?><div style="margin-bottom:7px;"><strong>EasyPost destination:</strong> <?php echo htmlspecialchars($easyPostState['to_address'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
			<?php foreach ($easyPostState['rates'] as $epRate) { ?>
			<form method="post" action="<?php echo SITE_URL; ?>admin/easypost_order_action/<?php echo (int) $row_ordt['id']; ?>" style="display:inline-block;margin:0 6px 6px 0;" onsubmit="return confirm('<?php echo $easyPostTestMode ? 'Purchase this TEST label? No production postage will be charged.' : 'FINAL CONFIRMATION: Purchase this PRODUCTION USPS Registered Mail label and charge the EasyPost wallet?'; ?>');">
				<input type="hidden" name="easypost_action" value="buy">
				<input type="hidden" name="rate_id" value="<?php echo htmlspecialchars($epRate['id'], ENT_QUOTES, 'UTF-8'); ?>">
				<button type="submit" class="btn btn-primary">Buy <?php echo $easyPostMode; ?> <?php echo htmlspecialchars($epRate['carrier'] . ' ' . $epRate['service'], ENT_QUOTES, 'UTF-8'); ?> &mdash; $<?php echo number_format((float) $epRate['rate'], 2); ?></button>
			</form>
			<?php } ?>
			<form method="post" action="<?php echo SITE_URL; ?>admin/easypost_order_action/<?php echo (int) $row_ordt['id']; ?>" style="margin-top:4px;">
				<input type="hidden" name="easypost_action" value="rates">
				<input type="text" name="destination_city" placeholder="City" required style="width:130px;padding:6px;">
				<input type="text" name="destination_state" placeholder="State (GA)" maxlength="2" required style="width:90px;padding:6px;text-transform:uppercase;">
				<input type="text" name="destination_zip" placeholder="ZIP" required style="width:90px;padding:6px;">
				<input type="text" name="destination_country" value="US" placeholder="Country" maxlength="2" required style="width:65px;padding:6px;text-transform:uppercase;">
				<button type="submit" class="btn btn-default">Refresh <?php echo $easyPostMode; ?> Rates</button>
			</form>
		</div>
		<?php } else { ?>
		<form method="post" action="<?php echo SITE_URL; ?>admin/easypost_order_action/<?php echo (int) $row_ordt['id']; ?>" style="margin-top:8px;">
			<input type="hidden" name="easypost_action" value="rates">
			<input type="text" name="destination_city" placeholder="City" required style="width:130px;padding:6px;">
			<input type="text" name="destination_state" placeholder="State (GA)" maxlength="2" required style="width:90px;padding:6px;text-transform:uppercase;">
			<input type="text" name="destination_zip" placeholder="ZIP" required style="width:90px;padding:6px;">
			<input type="text" name="destination_country" value="US" placeholder="Country" maxlength="2" required style="width:65px;padding:6px;text-transform:uppercase;">
			<button type="submit" class="btn btn-primary">Get EasyPost <?php echo $easyPostMode; ?> Rates</button>
		</form>
		<?php } ?>
		<div style="margin-top:5px;font-size:12px;color:#666;">Rates include Registered Mail value, return receipt, and restricted signature. Nothing is purchased until an administrator confirms a rate. HOLD FOR PICKUP requires a confirmed USPS/Post Office destination.</div>
	</div>
	<?php if (!empty($row_ordt['internal_fraud_notes'])) { ?>
	<hr style="margin:10px 0;">
	<strong>Internal notes</strong>
	<pre style="white-space:pre-wrap;background:#fff;border:1px solid #e3e3e3;padding:8px;margin:6px 0 0;font-size:12px;"><?php echo htmlspecialchars($row_ordt['internal_fraud_notes'], ENT_QUOTES, 'UTF-8'); ?></pre>
	<?php } ?>
	<form method="post" action="<?php echo SITE_URL; ?>admin/fraud_hold_action/<?php echo (int) $row_ordt['id']; ?>" style="margin-top:8px;">
		<input type="hidden" name="action" value="note">
		<input type="text" name="note" maxlength="500" placeholder="Add an internal note (staff only)" style="width:68%;padding:6px;">
		<button type="submit" class="btn btn-default">Add note</button>
	</form>
</div>
<?php } ?>
