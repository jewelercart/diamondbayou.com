<style>
.ocl-wrap { padding: 10px 15px 30px; }
.ocl-wrap h1 { margin: 0 0 8px; font-size: 22px; }
.ocl-meta { color: #666; margin-bottom: 14px; font-size: 13px; }
.ocl-cards { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
.ocl-card {
    border: 1px solid #ddd; border-radius: 6px; padding: 12px 14px; min-width: 200px;
    background: #fff; flex: 1 1 200px; max-width: 280px;
}
.ocl-card .vn { font-weight: 700; font-size: 15px; margin-bottom: 6px; }
.ocl-card .st { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
.ocl-st-running { background: #fff3cd; color: #856404; }
.ocl-st-success { background: #d4edda; color: #155724; }
.ocl-st-failed { background: #f8d7da; color: #721c24; }
.ocl-card .tm { font-size: 12px; color: #555; margin-top: 8px; line-height: 1.5; }
.ocl-toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
.ocl-toolbar select, .ocl-toolbar button {
    padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px;
}
.ocl-toolbar button { background: #337ab7; color: #fff; border-color: #337ab7; cursor: pointer; }
.ocl-toolbar a { padding: 6px 12px; border: 1px solid #ccc; border-radius: 4px; text-decoration: none; color: #333; background: #fff; }
.ocl-table-scroll { width: 100%; overflow: auto; border: 1px solid #ddd; background: #fff; max-height: 65vh; }
.ocl-table { border-collapse: collapse; width: 100%; font-size: 12px; }
.ocl-table th, .ocl-table td {
    border: 1px solid #e5e5e5; padding: 7px 8px; text-align: left; vertical-align: top;
}
.ocl-table th { position: sticky; top: 0; background: #f5f7fa; z-index: 2; }
.ocl-table tr:nth-child(even) td { background: #fafafa; }
.ocl-paging { margin-top: 14px; }
.ocl-paging a, .ocl-paging span {
    display: inline-block; padding: 5px 10px; margin-right: 4px;
    border: 1px solid #ccc; border-radius: 3px; text-decoration: none; color: #333;
}
.ocl-paging a.active { background: #337ab7; color: #fff; border-color: #337ab7; }
.ocl-empty { padding: 24px; text-align: center; color: #888; }
.ocl-err { color: #a94442; max-width: 320px; word-break: break-word; }
</style>

<?php
if (!isset($latest)) { $latest = array(); }
if (!isset($rows)) { $rows = array(); }
if (!isset($vendors)) { $vendors = array(); }
if (!isset($filter_vendor)) { $filter_vendor = ''; }
if (!isset($filter_status)) { $filter_status = ''; }
$listing = SITE_URL . 'odoo_cron_log/listing';
?>

<div class="inner">
  <div class="contentpanel">
    <div><?php echo function_exists('admin_main_menu_list') ? admin_main_menu_list() : ''; ?></div>

    <div class="ocl-wrap">
      <h1>Odoo Cron History</h1>
      <div class="ocl-meta">
        Client can see yahan se cron chali ya nahi — vendor start / finish time.
        &nbsp;|&nbsp; Total logs: <b><?php echo (int) $total; ?></b>
      </div>

      <?php if (!empty($latest)) { ?>
        <h3 style="margin:0 0 8px;font-size:15px;">Latest run per vendor</h3>
        <div class="ocl-cards">
          <?php foreach ($latest as $L) {
              $st = isset($L['status']) ? $L['status'] : '';
              $cls = 'ocl-st-' . preg_replace('/[^a-z]/', '', strtolower($st));
          ?>
            <div class="ocl-card">
              <div class="vn"><?php echo htmlspecialchars($L['vendor_name'], ENT_QUOTES, 'UTF-8'); ?></div>
              <span class="st <?php echo $cls; ?>"><?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?></span>
              <div class="tm">
                <div><b>Start:</b> <?php echo htmlspecialchars($L['started_at'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div><b>Finish:</b> <?php echo !empty($L['finished_at']) ? htmlspecialchars($L['finished_at'], ENT_QUOTES, 'UTF-8') : '— (running)'; ?></div>
                <?php if (!empty($L['duration_seconds'])) { ?>
                  <div><b>Duration:</b> <?php echo (int) $L['duration_seconds']; ?> sec</div>
                <?php } ?>
                <div><b>Rows:</b> <?php echo (int) $L['rows_imported']; ?></div>
              </div>
            </div>
          <?php } ?>
        </div>
      <?php } ?>

      <form class="ocl-toolbar" method="get" action="<?php echo htmlspecialchars($listing, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpj21" />
        <select name="vendor">
          <option value="">All Vendors</option>
          <?php foreach ($vendors as $vk => $vn) { ?>
            <option value="<?php echo htmlspecialchars($vk, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($filter_vendor === $vk) ? 'selected' : ''; ?>><?php echo htmlspecialchars($vn, ENT_QUOTES, 'UTF-8'); ?></option>
          <?php } ?>
        </select>
        <select name="status">
          <option value="">All Status</option>
          <?php foreach (array('running', 'success', 'failed') as $st) { ?>
            <option value="<?php echo $st; ?>" <?php echo ($filter_status === $st) ? 'selected' : ''; ?>><?php echo ucfirst($st); ?></option>
          <?php } ?>
        </select>
        <select name="limit">
          <?php foreach (array(25, 50, 100, 200) as $opt) { ?>
            <option value="<?php echo $opt; ?>" <?php echo ((int)$limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?> / page</option>
          <?php } ?>
        </select>
        <button type="submit">Filter</button>
        <a href="<?php echo SITE_URL; ?>odoo_cron_log/listing?pc=tpj&cp=tpj21">Reset</a>
      </form>

      <?php if (empty($rows)) { ?>
        <div class="ocl-empty">There is no cron history yet. It will appear here after the cron runs for the first time.</div>
      <?php } else { ?>
        <div class="ocl-table-scroll">
          <table class="ocl-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Vendor</th>
                <th>Status</th>
                <th>Start Time</th>
                <th>Finish Time</th>
                <th>Duration</th>
                <th>Rows</th>
                <th>Download</th>
                <th>Import</th>
                <th>Via</th>
                <th>Error</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $r) {
                  $st = isset($r['status']) ? $r['status'] : '';
                  $cls = 'ocl-st-' . preg_replace('/[^a-z]/', '', strtolower($st));
              ?>
                <tr>
                  <td><?php echo (int) $r['id']; ?></td>
                  <td><b><?php echo htmlspecialchars($r['vendor_name'], ENT_QUOTES, 'UTF-8'); ?></b><br><small><?php echo htmlspecialchars($r['vendor_key'], ENT_QUOTES, 'UTF-8'); ?></small></td>
                  <td><span class="st <?php echo $cls; ?>"><?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?></span></td>
                  <td><?php echo htmlspecialchars($r['started_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo !empty($r['finished_at']) ? htmlspecialchars($r['finished_at'], ENT_QUOTES, 'UTF-8') : '—'; ?></td>
                  <td><?php echo ($r['duration_seconds'] !== null && $r['duration_seconds'] !== '') ? ((int) $r['duration_seconds'] . 's') : '—'; ?></td>
                  <td><?php echo (int) $r['rows_imported']; ?></td>
                  <td><?php echo $r['download_ok'] === null ? '—' : ((int)$r['download_ok'] ? 'Yes' : 'No'); ?></td>
                  <td><?php echo $r['import_ok'] === null ? '—' : ((int)$r['import_ok'] ? 'Yes' : 'No'); ?></td>
                  <td><?php echo htmlspecialchars((string) $r['triggered_by'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="ocl-err"><?php echo !empty($r['error_message']) ? htmlspecialchars($r['error_message'], ENT_QUOTES, 'UTF-8') : ''; ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

        <?php
          $totp = max(1, (int) $total_pages);
          $cur = (int) $page;
          $base = $listing . '?' . http_build_query(array(
              'pc' => 'tpj',
              'cp' => 'tpj21',
              'vendor' => $filter_vendor,
              'status' => $filter_status,
              'limit' => (int) $limit,
          )) . '&page=';
        ?>
        <div class="ocl-paging">
          <?php if ($cur > 1) { ?><a href="<?php echo $base . ($cur - 1); ?>">&laquo; Prev</a><?php } ?>
          <?php
            $start = max(1, $cur - 2);
            $end = min($totp, $cur + 2);
            for ($i = $start; $i <= $end; $i++) {
                $c = ($i === $cur) ? 'active' : '';
                echo '<a class="' . $c . '" href="' . $base . $i . '">' . $i . '</a>';
            }
          ?>
          <?php if ($cur < $totp) { ?><a href="<?php echo $base . ($cur + 1); ?>">Next &raquo;</a><?php } ?>
        </div>
      <?php } ?>
    </div>
  </div>
</div>
