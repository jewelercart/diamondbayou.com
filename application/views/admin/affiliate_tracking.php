<?php
$money = function ($value) { return '$' . number_format((float) $value, 2); };
$totals = array('users' => count($affiliates), 'active' => 0, 'sales' => 0, 'approved' => 0, 'pending' => 0, 'paid' => 0);
foreach ($affiliates as $row) {
    if (isset($row['status']) && $row['status'] === 'active') $totals['active']++;
    $totals['sales'] += (float) $row['sales_total'];
    $totals['approved'] += (float) $row['approved_balance'];
    $totals['pending'] += (float) $row['pending_balance'];
    $totals['paid'] += (float) $row['paid_total'];
}
?>
<style>
.affiliate-admin{padding:20px}.affiliate-admin *{box-sizing:border-box}.affiliate-admin h1{margin:0 0 4px}.affiliate-admin .muted{color:#6b7280}.affiliate-admin .notice{padding:12px 15px;margin:15px 0;border-radius:4px}.affiliate-admin .success{background:#e8f7ed;color:#176b34}.affiliate-admin .error{background:#fff0f0;color:#a02020}.affiliate-admin .stats{display:grid;grid-template-columns:repeat(6,minmax(120px,1fr));gap:12px;margin:20px 0}.affiliate-admin .stat,.affiliate-admin .panel{background:#fff;border:1px solid #d9e0e6;border-radius:6px;padding:16px}.affiliate-admin .stat span{display:block;color:#6b7280;font-size:12px;text-transform:uppercase}.affiliate-admin .stat strong{display:block;font-size:22px;margin-top:5px}.affiliate-admin .panel{margin:16px 0;overflow:auto}.affiliate-admin table{width:100%;border-collapse:collapse;min-width:900px}.affiliate-admin th,.affiliate-admin td{padding:10px;border-bottom:1px solid #e4e8ec;text-align:left;vertical-align:top}.affiliate-admin th{background:#f5f7f9;font-size:12px;text-transform:uppercase}.affiliate-admin .badge{display:inline-block;padding:4px 8px;border-radius:20px;background:#eef1f4;text-transform:capitalize}.affiliate-admin .badge.active,.affiliate-admin .badge.approved,.affiliate-admin .badge.paid{background:#e3f5e8;color:#176b34}.affiliate-admin .badge.pending,.affiliate-admin .badge.pending_payment,.affiliate-admin .badge.past_due{background:#fff3cd;color:#795b00}.affiliate-admin .badge.suspended,.affiliate-admin .badge.cancelled,.affiliate-admin .badge.reversed{background:#fde8e8;color:#9b1c1c}.affiliate-admin .btn-track{display:inline-block;background:#17649a;color:#fff!important;border:0;border-radius:4px;padding:8px 12px;text-decoration:none;cursor:pointer}.affiliate-admin .btn-pay{background:#19733c}.affiliate-admin .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.affiliate-admin form input,.affiliate-admin form textarea{width:100%;padding:9px;border:1px solid #cbd2d9;margin:5px 0 10px}.affiliate-admin code{background:#f2f4f6;padding:2px 5px}.affiliate-admin .back{display:inline-block;margin-bottom:12px}@media(max-width:1100px){.affiliate-admin .stats{grid-template-columns:repeat(3,1fr)}.affiliate-admin .detail-grid{grid-template-columns:1fr}}@media(max-width:650px){.affiliate-admin .stats{grid-template-columns:1fr 1fr}}
</style>
<div class="inner">
  <div class="contentpanel affiliate-admin">
    <div><?php echo admin_main_menu_list(); ?></div>
    <h1>Affiliate Tracking</h1>
    <p class="muted">Accounts, subscriptions, visitors, orders, commissions, balances and payouts.</p>

    <?php if (!$tracking_ready): ?>
      <div class="notice error">Tracking tables are missing. Run <code>scripts/affiliate_tracking.sql</code>.</div>
    <?php else: ?>
      <?php if (!empty($message)): ?><div class="notice <?php echo $message_type === 'success' ? 'success' : 'error'; ?>"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
      <div class="stats">
        <div class="stat"><span>Affiliate users</span><strong><?php echo number_format($totals['users']); ?></strong></div>
        <div class="stat"><span>Active stores</span><strong><?php echo number_format($totals['active']); ?></strong></div>
        <div class="stat"><span>Tracked sales</span><strong><?php echo $money($totals['sales']); ?></strong></div>
        <div class="stat"><span>Pending commission</span><strong><?php echo $money($totals['pending']); ?></strong></div>
        <div class="stat"><span>Payable balance</span><strong><?php echo $money($totals['approved']); ?></strong></div>
        <div class="stat"><span>Paid commission</span><strong><?php echo $money($totals['paid']); ?></strong></div>
      </div>

      <?php if ($affiliate): ?>
        <a class="back" href="<?php echo site_url('admin/affiliate_tracking'); ?>">Back to all affiliates</a>
        <div class="detail-grid">
          <section class="panel">
            <h2><?php echo htmlspecialchars(trim($affiliate['fname'] . ' ' . $affiliate['lname']), ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($affiliate['email'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($affiliate['user_name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($affiliate['phone'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Status:</strong> <span class="badge <?php echo htmlspecialchars($affiliate['status']); ?>"><?php echo htmlspecialchars(str_replace('_', ' ', $affiliate['status'])); ?></span></p>
            <p><strong>Store:</strong> <a target="_blank" rel="noopener" href="<?php echo site_url('affiliate/' . $affiliate['id']); ?>"><?php echo site_url('affiliate/' . $affiliate['id']); ?></a></p>
            <p><strong>Custom domain:</strong> <?php echo htmlspecialchars($affiliate['custom_domain'] ?: 'Not connected', ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Commission rate:</strong> <?php echo number_format($affiliate['commission_percent'], 2); ?>%</p>
          </section>
          <section class="panel">
            <h2>Record payout</h2>
            <p>Marks every approved commission for this affiliate as paid.</p>
            <form method="post" onsubmit="return confirm('Mark all approved commissions as paid?');">
              <label>Payment reference</label><input name="payout_reference" placeholder="Bank transfer, check or payment ID" required>
              <label>Internal note</label><textarea name="payout_note" rows="3" placeholder="Optional payout note"></textarea>
              <button class="btn-track btn-pay" name="record_payout" value="1" type="submit">Mark approved balance paid</button>
            </form>
          </section>
        </div>

        <section class="panel"><h2>Commission ledger</h2><table><thead><tr><th>Order</th><th>Sale</th><th>Rate</th><th>Commission</th><th>Status</th><th>Created</th><th>Updated</th></tr></thead><tbody>
        <?php if (!$affiliate['commissions']): ?><tr><td colspan="7">No commissions recorded.</td></tr><?php else: foreach ($affiliate['commissions'] as $row): ?>
          <tr><td><?php echo htmlspecialchars($row['order_id']); ?></td><td><?php echo $money($row['order_total']); ?></td><td><?php echo number_format($row['commission_percent'], 2); ?>%</td><td><?php echo $money($row['commission_amount']); ?></td><td><span class="badge <?php echo htmlspecialchars($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td><td><?php echo htmlspecialchars($row['created_at']); ?></td><td><?php echo htmlspecialchars($row['updated_at']); ?></td></tr>
        <?php endforeach; endif; ?></tbody></table></section>

        <section class="panel"><h2>Payout history</h2><table><thead><tr><th>Amount</th><th>Reference</th><th>Note</th><th>Status</th><th>Paid</th><th>Admin ID</th></tr></thead><tbody>
        <?php if (!$affiliate['payouts']): ?><tr><td colspan="6">No payouts recorded.</td></tr><?php else: foreach ($affiliate['payouts'] as $row): ?>
          <tr><td><?php echo $money($row['amount']); ?> <?php echo htmlspecialchars($row['currency']); ?></td><td><?php echo htmlspecialchars($row['reference']); ?></td><td><?php echo nl2br(htmlspecialchars($row['note'])); ?></td><td><span class="badge <?php echo htmlspecialchars($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td><td><?php echo htmlspecialchars($row['paid_at']); ?></td><td><?php echo (int) $row['created_by']; ?></td></tr>
        <?php endforeach; endif; ?></tbody></table></section>

        <section class="panel"><h2>Recent activity</h2><table><thead><tr><th>Time</th><th>Activity</th><th>Page</th><th>Order</th><th>Amount</th><th>Visitor</th><th>IP</th></tr></thead><tbody>
        <?php if (!$affiliate['events']): ?><tr><td colspan="7">No activity recorded.</td></tr><?php else: foreach ($affiliate['events'] as $row): ?>
          <tr><td><?php echo htmlspecialchars($row['created_at']); ?></td><td><?php echo htmlspecialchars(str_replace('_', ' ', $row['event_type'])); ?></td><td><?php echo htmlspecialchars($row['path']); ?></td><td><?php echo htmlspecialchars($row['order_id']); ?></td><td><?php echo $row['amount'] !== null ? $money($row['amount']) : ''; ?></td><td><code><?php echo htmlspecialchars(substr($row['visitor_key'], 0, 10)); ?></code></td><td><?php echo htmlspecialchars($row['ip_address']); ?></td></tr>
        <?php endforeach; endif; ?></tbody></table></section>
      <?php else: ?>
        <section class="panel"><table><thead><tr><th>Affiliate</th><th>Subscription</th><th>Visitors</th><th>Activity</th><th>Orders</th><th>Sales</th><th>Pending</th><th>Payable</th><th>Paid</th><th>Last activity</th><th></th></tr></thead><tbody>
        <?php if (!$affiliates): ?><tr><td colspan="11">No affiliate users found.</td></tr><?php else: foreach ($affiliates as $row): ?>
          <tr><td><strong><?php echo htmlspecialchars(trim($row['fname'] . ' ' . $row['lname']), ENT_QUOTES, 'UTF-8'); ?></strong><br><?php echo htmlspecialchars($row['email']); ?><br><span class="muted">ID <?php echo (int) $row['retailer_id']; ?></span></td><td><span class="badge <?php echo htmlspecialchars($row['status'] ?: 'not_started'); ?>"><?php echo htmlspecialchars($row['status'] ? str_replace('_', ' ', $row['status']) : 'not started'); ?></span></td><td><?php echo number_format($row['unique_visitors']); ?></td><td><?php echo number_format($row['activity_count']); ?></td><td><?php echo number_format($row['orders_count']); ?></td><td><?php echo $money($row['sales_total']); ?></td><td><?php echo $money($row['pending_balance']); ?></td><td><?php echo $money($row['approved_balance']); ?></td><td><?php echo $money($row['paid_total']); ?></td><td><?php echo htmlspecialchars($row['last_activity'] ?: 'None'); ?></td><td><?php if ($row['tenant_id']): ?><a class="btn-track" href="<?php echo site_url('admin/affiliate_tracking/' . $row['tenant_id']); ?>">View</a><?php else: ?>No store<?php endif; ?></td></tr>
        <?php endforeach; endif; ?></tbody></table></section>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
