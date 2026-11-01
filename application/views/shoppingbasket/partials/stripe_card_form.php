<?php
/**
 * Card payment box (Stripe Elements + 3D Secure).
 * Expects: $cust_info, $payable_amount, $api_message (optional).
 * The card number is typed into a Stripe-hosted field, so it never touches this server.
 * On "Pay Now": the server creates the payment (amount worked out on the server), Stripe.js
 * confirms it (the bank's 3D Secure window opens when the amount is $500 or more), and only then
 * is the confirmed payment id posted to the normal order-confirmation step.
 */
$keys = stripe_keys();
$bill_first = isset($cust_info->billing_fname) ? trim($cust_info->billing_fname . ' ' . (isset($cust_info->billing_lname) ? $cust_info->billing_lname : '')) : '';
$bill = array(
    'name'  => $bill_first,
    'email' => !empty($cust_info->billing_email) ? $cust_info->billing_email : (isset($cust_info->email) ? $cust_info->email : ''),
    'address' => array(
        'line1'       => isset($cust_info->billing_adres1) ? (string) $cust_info->billing_adres1 : '',
        'city'        => isset($cust_info->billing_city) ? (string) $cust_info->billing_city : '',
        'postal_code' => isset($cust_info->billing_postcode) ? (string) $cust_info->billing_postcode : '',
        'country'     => 'US',
    ),
);
?>
<div id="paymentSection">
	<input type="hidden" name="city" value="<?php echo htmlspecialchars((string) $cust_info->city, ENT_QUOTES, 'UTF-8'); ?>">
	<input type="hidden" name="zipcode" value="<?php echo htmlspecialchars((string) $cust_info->postcode, ENT_QUOTES, 'UTF-8'); ?>">
	<input type="hidden" name="countryCode" value="<?php echo htmlspecialchars((string) $cust_info->country, ENT_QUOTES, 'UTF-8'); ?>">
	<input type="hidden" name="payableAmount" value="<?php echo number_format((float) $payable_amount, 2, '.', ''); ?>">
	<ul>
		<li>
			<label>Card details</label>
			<div id="card-element" style="padding:12px;border:1px solid #ccc;border-radius:3px;background:#fff;"></div>
		</li>
		<li>
			<label>Name on card</label>
			<input type="text" placeholder="John Doe" id="name_on_card" name="name_on_card" value="<?php echo htmlspecialchars($bill['name'], ENT_QUOTES, 'UTF-8'); ?>">
		</li>
		<li>
			<input type="hidden" name="odrID" id="odrID" value="<?php echo (int) $this->session->userdata('svar_orderid'); ?>"/>
			<input type="submit" name="card_submit" id="cardSubmitBtn" value="Pay Now" class="payment-btn">
		</li>
	</ul>
	<?php if ((float) $payable_amount >= FRAUD_3DS_MIN_USD) { ?>
	<p style="font-size:12px;color:#555;margin-top:8px;">For your protection, your bank may ask you to confirm this purchase (for example with a code sent to your phone).</p>
	<?php } ?>
</div>
<div id="payment-errors" class="p-2 text-danger"><?php echo isset($api_message) ? htmlspecialchars((string) $api_message, ENT_QUOTES, 'UTF-8') : ''; ?></div>

<script src="https://js.stripe.com/v3/"></script>
<script>
(function () {
	<?php if ($keys['test']) { ?>
	var b = document.createElement('div'); b.textContent = 'STRIPE TEST MODE - no real card is charged'; b.style.cssText = 'position:fixed;left:0;right:0;top:0;z-index:99999;background:#b00020;color:#fff;text-align:center;font:600 13px Arial;padding:6px'; document.body.appendChild(b);
	<?php } ?>
	var BILLING = <?php echo json_encode($bill); ?>;
	var CREATE_URL = <?php echo json_encode(base_url('shoppingbasket/stripe_create_intent')); ?>;
	var DECLINED_URL = <?php echo json_encode(base_url('shoppingbasket/stripe_payment_failed')); ?>;
	var stripe = Stripe(<?php echo json_encode($keys['publishable']); ?>);
	var card = stripe.elements().create('card', { hidePostalCode: true, style: { base: { fontSize: '16px', color: '#222' } } });
	card.mount('#card-element');

	jQuery(function ($) {
		var form = $('#frmcontinue'), btn = $('#cardSubmitBtn'), errBox = $('#payment-errors'), busy = false;

		function fail(msg) {
			busy = false;
			btn.prop('disabled', false).val('Pay Now');
			errBox.addClass('alert alert-danger').text(msg);
		}

		form.on('submit', function (e) {
			if (form.data('paid')) { return true; }
			e.preventDefault();
			if (busy) { return false; }
			busy = true;
			errBox.removeClass('alert alert-danger').text('');
			btn.prop('disabled', true).val('Processing...');
			var bd = $.extend(true, {}, BILLING);
			var typedName = $.trim($('#name_on_card').val());
			if (typedName) { bd.name = typedName; }

			$.ajax({ url: CREATE_URL, type: 'POST', dataType: 'json', data: { payableAmount: $('input[name=payableAmount]').val() } })
				.done(function (res) {
					if (!res || !res.ok) { fail(res && res.message ? res.message : 'We could not start the payment. Please refresh the page and try again.'); return; }
					stripe.confirmCardPayment(res.client_secret, { payment_method: { card: card, billing_details: bd } }).then(function (r) {
						if (r.error) {
							// Tell the store about the declined attempt (the server reads the real reason from Stripe).
							$.post(DECLINED_URL, { payment_intent: r.error.payment_intent ? r.error.payment_intent.id : '' });
							fail(r.error.message);
							return;
						}
						var st = r.paymentIntent.status;
						if (st === 'succeeded' || st === 'requires_capture') {
							$('<input type="hidden" name="paymentIntentId">').val(r.paymentIntent.id).appendTo(form);
							form.data('paid', 1);
							form.get(0).submit();
						} else {
							fail('The payment was not completed (' + st + '). Please try again.');
						}
					});
				})
				.fail(function () { fail('Network problem. Please try again.'); });
			return false;
		});
	});
})();
</script>
