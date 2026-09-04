<?php
/**
 * Shared admin listing for Odoo vendor tables.
 * Expected vars: page_name, table_name, listing_base, pc, cp,
 * columns, rows, total, page, limit, total_pages, q, image_cols, search_hint
 */
if (!isset($image_cols)) {
    $image_cols = array();
}
if (!isset($search_hint)) {
    $search_hint = 'Search...';
}
if (!isset($pc)) {
    $pc = 'tpj';
}
if (!isset($cp)) {
    $cp = '';
}
$listing_base = isset($listing_base) ? rtrim($listing_base, '?&') : SITE_URL;
?>
<style>
.oma-wrap { padding: 10px 15px 30px; }
.oma-wrap h1 { margin: 0 0 8px; font-size: 22px; }
.oma-meta { color: #666; margin-bottom: 14px; font-size: 13px; }
.oma-toolbar {
    display: flex; gap: 10px; flex-wrap: wrap; align-items: center;
    margin-bottom: 14px;
}
.oma-toolbar input[type=text] {
    min-width: 260px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px;
}
.oma-toolbar button, .oma-toolbar a.btn {
    padding: 6px 12px; border: 1px solid #337ab7; background: #337ab7; color: #fff;
    border-radius: 4px; text-decoration: none; cursor: pointer;
}
.oma-toolbar a.btn-secondary {
    background: #fff; color: #333; border-color: #ccc;
}
.oma-table-scroll {
    width: 100%; overflow: auto; border: 1px solid #ddd; background: #fff;
    max-height: 70vh;
}
.oma-table {
    border-collapse: collapse; width: max-content; min-width: 100%;
    font-size: 12px;
}
.oma-table th, .oma-table td {
    border: 1px solid #e5e5e5; padding: 6px 8px; vertical-align: top;
    white-space: nowrap; max-width: 280px; overflow: hidden; text-overflow: ellipsis;
}
.oma-table th {
    position: sticky; top: 0; background: #f5f7fa; z-index: 2;
    font-weight: 600; color: #333;
}
.oma-table tr:nth-child(even) td { background: #fafafa; }
.oma-table img.thumb {
    width: 48px; height: 48px; object-fit: cover; border: 1px solid #ddd; border-radius: 3px;
}
.oma-paging { margin-top: 14px; }
.oma-paging a, .oma-paging span {
    display: inline-block; padding: 5px 10px; margin-right: 4px;
    border: 1px solid #ccc; border-radius: 3px; text-decoration: none; color: #333;
}
.oma-paging a.active { background: #337ab7; color: #fff; border-color: #337ab7; }
.oma-empty { padding: 30px; text-align: center; color: #888; }
</style>

<div class="inner">
  <div class="contentpanel">
    <div><?php echo function_exists('admin_main_menu_list') ? admin_main_menu_list() : ''; ?></div>

    <div class="oma-wrap">
      <h1><?php echo htmlspecialchars($page_name, ENT_QUOTES, 'UTF-8'); ?></h1>
      <div class="oma-meta">
        Table: <b><?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?></b>
        &nbsp;|&nbsp; Total rows: <b><?php echo (int) $total; ?></b>
        &nbsp;|&nbsp; Showing page <?php echo (int) $page; ?> of <?php echo max(1, (int) $total_pages); ?>
      </div>

      <form class="oma-toolbar" method="get" action="<?php echo htmlspecialchars($listing_base, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="pc" value="<?php echo htmlspecialchars($pc, ENT_QUOTES, 'UTF-8'); ?>" />
        <input type="hidden" name="cp" value="<?php echo htmlspecialchars($cp, ENT_QUOTES, 'UTF-8'); ?>" />
        <input type="text" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?php echo htmlspecialchars($search_hint, ENT_QUOTES, 'UTF-8'); ?>" />
        <select name="limit">
          <?php foreach (array(25, 50, 100, 200) as $opt) { ?>
            <option value="<?php echo $opt; ?>" <?php echo ((int)$limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?> / page</option>
          <?php } ?>
        </select>
        <button type="submit">Search</button>
        <a class="btn btn-secondary" href="<?php echo htmlspecialchars($listing_base . '?pc=' . urlencode($pc) . '&cp=' . urlencode($cp), ENT_QUOTES, 'UTF-8'); ?>">Reset</a>
      </form>

      <?php if (empty($rows)) { ?>
        <div class="oma-empty">No data found in <code><?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?></code>.</div>
      <?php } else { ?>
        <div class="oma-table-scroll">
          <table class="oma-table">
            <thead>
              <tr>
                <?php foreach ($columns as $col) { ?>
                  <th title="<?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?></th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row) { ?>
                <tr>
                  <?php foreach ($columns as $col) {
                      $val = isset($row[$col]) ? $row[$col] : '';
                      $is_image = in_array($col, $image_cols, true) && is_string($val) && $val !== '' && (stripos($val, 'http') === 0 || strpos($val, '/') !== false);
                  ?>
                    <td title="<?php echo htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8'); ?>">
                      <?php if ($is_image) { ?>
                        <img class="thumb" src="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>" alt="" />
                      <?php } else {
                        $text = (string) $val;
                        if (strlen($text) > 80) {
                            $text = substr($text, 0, 77) . '...';
                        }
                        echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
                      } ?>
                    </td>
                  <?php } ?>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

        <?php
          $totp = max(1, (int) $total_pages);
          $cur  = (int) $page;
          $base = $listing_base . '?pc=' . urlencode($pc) . '&cp=' . urlencode($cp) . '&limit=' . (int) $limit . '&q=' . urlencode($q) . '&page=';
        ?>
        <div class="oma-paging">
          <?php if ($cur > 1) { ?>
            <a href="<?php echo $base . ($cur - 1); ?>">&laquo; Prev</a>
          <?php } ?>
          <?php
            $start = max(1, $cur - 2);
            $end   = min($totp, $cur + 2);
            if ($start > 1) {
                echo '<a href="' . $base . '1">1</a>';
                if ($start > 2) echo '<span>…</span>';
            }
            for ($i = $start; $i <= $end; $i++) {
                $cls = ($i === $cur) ? 'active' : '';
                echo '<a class="' . $cls . '" href="' . $base . $i . '">' . $i . '</a>';
            }
            if ($end < $totp) {
                if ($end < $totp - 1) echo '<span>…</span>';
                echo '<a href="' . $base . $totp . '">' . $totp . '</a>';
            }
          ?>
          <?php if ($cur < $totp) { ?>
            <a href="<?php echo $base . ($cur + 1); ?>">Next &raquo;</a>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </div>
</div>
