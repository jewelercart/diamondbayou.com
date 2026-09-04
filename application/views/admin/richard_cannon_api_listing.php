<style>
.oma-wrap { padding: 10px 15px 30px; }
.oma-wrap h1 { margin: 0 0 8px; font-size: 22px; }
.oma-meta { color: #666; margin-bottom: 14px; font-size: 13px; }
.oma-toolbar {
    display: flex; gap: 10px; flex-wrap: wrap; align-items: center;
    margin-bottom: 14px;
}
.oma-toolbar input[type=text] {
    min-width: 220px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px;
}
.oma-toolbar button, .oma-toolbar a.btn {
    padding: 6px 12px; border: 1px solid #337ab7; background: #337ab7; color: #fff;
    border-radius: 4px; text-decoration: none; cursor: pointer;
}
.oma-toolbar a.btn-secondary {
    background: #fff; color: #333; border-color: #ccc;
}
.oma-filters {
    display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;
    margin: 0 0 14px; padding: 10px 0; border-bottom: 1px solid #e5e5e5;
}
.oma-filters label { display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px; color: #333; }
.oma-filters select {
    padding: 4px 8px; min-width: 160px; max-width: 220px; border: 1px solid #ccc; border-radius: 3px;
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

<?php
if (!isset($image_cols)) { $image_cols = array(); }
if (!isset($table_name)) { $table_name = 'filtered_richard_cannon_products_fixed'; }
if (!isset($options_category)) { $options_category = array(); }
if (!isset($filter_category)) { $filter_category = ''; }
if (!isset($filter_defs)) { $filter_defs = array(); }
if (!isset($filters)) { $filters = array(); }
if (!isset($filter_options)) { $filter_options = array(); }

$listing_action = SITE_URL . 'richard_cannon_admin/listing';
$query_keep = array(
    'pc' => 'tpj',
    'cp' => 'tpd4',
    'limit' => (int) $limit,
    'q' => $q,
    'category' => $filter_category,
);
foreach ($filters as $fkey => $fval) {
    $query_keep[$fkey] = $fval;
}
?>

<div class="inner">
  <div class="contentpanel">
    <div><?php echo function_exists('admin_main_menu_list') ? admin_main_menu_list() : ''; ?></div>

    <div class="oma-wrap">
      <h1>Richard Cannon</h1>
      <div class="oma-meta">
        Table: <b><?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?></b>
        &nbsp;|&nbsp; Total rows: <b><?php echo (int) $total; ?></b>
        &nbsp;|&nbsp; Showing page <?php echo (int) $page; ?> of <?php echo max(1, (int) $total_pages); ?>
      </div>

      <form class="oma-toolbar" method="get" action="<?php echo htmlspecialchars($listing_action, ENT_QUOTES, 'UTF-8'); ?>" id="rca-search-form">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpd4" />
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($filter_category, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php foreach ($filters as $fkey => $fval) { ?>
          <input type="hidden" name="<?php echo htmlspecialchars($fkey, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($fval, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php } ?>
        <input type="text" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search SKU / name / ref..." />
        <select name="limit">
          <?php foreach (array(25, 50, 100, 200) as $opt) { ?>
            <option value="<?php echo $opt; ?>" <?php echo ((int)$limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?> / page</option>
          <?php } ?>
        </select>
        <button type="submit">Search</button>
        <a class="btn btn-secondary" href="<?php echo SITE_URL; ?>richard_cannon_admin/listing?pc=tpj&cp=tpd4">Reset</a>
      </form>

      <form class="oma-filters" method="get" action="<?php echo htmlspecialchars($listing_action, ENT_QUOTES, 'UTF-8'); ?>" id="rca-filter-form">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpd4" />
        <input type="hidden" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" />
        <input type="hidden" name="limit" value="<?php echo (int) $limit; ?>" />

        <div>
          <label>Category:</label>
          <select name="category" onchange="this.form.submit()">
            <option value="">All Category</option>
            <?php foreach ($options_category as $opt) { ?>
              <option value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($filter_category === $opt) ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
          </select>
        </div>

        <?php
        // Only the filters relevant to the currently-selected Category are
        // rendered here — a fresh set per category, per the Overview sheet's
        // "Recommended Filters" column (e.g. Rings gets Diamond Shape/Color/
        // Setting Type/Gemstone/Ring Size; Chains gets Chain Style/Clasp
        // Type/Chain Length instead). Nothing shows until a Category is
        // picked.
        foreach ($filter_defs as $def) {
            $fkey = $def['key'];
            $opts = isset($filter_options[$fkey]) ? $filter_options[$fkey] : array();
            $selected = isset($filters[$fkey]) ? $filters[$fkey] : '';
        ?>
          <div>
            <label><?php echo htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8'); ?>:</label>
            <select name="<?php echo htmlspecialchars($fkey, ENT_QUOTES, 'UTF-8'); ?>" onchange="this.form.submit()">
              <option value="">All <?php echo htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8'); ?></option>
              <?php foreach ($opts as $opt) { ?>
                <option value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($selected === $opt) ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php } ?>
            </select>
          </div>
        <?php } ?>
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
                      $is_image = in_array($col, $image_cols, true) && is_string($val) && $val !== ''
                          && (stripos($val, 'http') === 0 || strpos($val, '/') === 0);
                  ?>
                    <td title="<?php echo htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8'); ?>">
                      <?php if ($is_image) { ?>
                        <a href="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                          <img class="thumb" src="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" />
                        </a>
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
          $qs = http_build_query(array_merge($query_keep, array('page' => null)));
          // rebuild base without page
          $base = $listing_action . '?' . http_build_query($query_keep) . '&page=';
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
