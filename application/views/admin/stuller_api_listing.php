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
    display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;
    margin: 0 0 14px; padding: 10px 0; border-bottom: 1px solid #e5e5e5;
}
.oma-filters label { display: block; font-weight: 600; font-size: 12px; margin-bottom: 4px; color: #333; }
.oma-filters select {
    padding: 4px 8px; min-width: 140px; max-width: 220px; border: 1px solid #ccc; border-radius: 3px;
}
.oma-filters select[multiple] {
    min-height: 88px; max-width: 200px;
}
.oma-filters .oma-filter-hint { font-size: 10px; color: #888; font-weight: normal; }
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
    margin: 0 3px 3px 0; vertical-align: middle;
}
.oma-table td.oma-img-cell {
    max-width: 360px; white-space: normal; overflow: visible;
}
.oma-thumbs { display: inline-flex; flex-wrap: wrap; gap: 2px; max-width: 340px; white-space: normal; }
.oma-paging { margin-top: 14px; }
.oma-paging a, .oma-paging span {
    display: inline-block; padding: 5px 10px; margin-right: 4px;
    border: 1px solid #ccc; border-radius: 3px; text-decoration: none; color: #333;
}
.oma-paging a.active { background: #337ab7; color: #fff; border-color: #337ab7; }
.oma-empty { padding: 30px; text-align: center; color: #888; }
.oma-btn-view {
    display: inline-block; padding: 4px 12px; background: #337ab7; color: #fff !important;
    border-radius: 3px; text-decoration: none; font-size: 12px; font-weight: 600;
    white-space: nowrap;
}
.oma-btn-view:hover { background: #286090; color: #fff !important; text-decoration: none; }
</style>

<?php
if (!isset($image_cols)) { $image_cols = array(); }
if (!isset($link_cols)) { $link_cols = array(); }
if (!isset($table_name)) { $table_name = 'filtered_stuller_products_fixed'; }
if (!isset($filters)) { $filters = array(); }
if (!isset($filter_defs)) { $filter_defs = array(); }
if (!isset($filter_options)) { $filter_options = array(); }
if (!isset($style_tags_sel)) { $style_tags_sel = array(); }
if (!isset($options_category)) { $options_category = array(); }
if (!isset($filter_category)) { $filter_category = ''; }

$listing_action = SITE_URL . 'stuller_admin/listing';

if (!function_exists('stl_extract_image_urls')) {
    function stl_extract_image_urls($raw)
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return array();
        }
        $urls = array();
        if ($raw[0] === '{' || $raw[0] === '[') {
            $decoded = json_decode(str_replace("'", '"', $raw), true);
            if (is_array($decoded)) {
                foreach ($decoded as $u) {
                    $u = trim((string) $u);
                    if ($u !== '') {
                        $urls[] = $u;
                    }
                }
            }
        }
        if (empty($urls)) {
            foreach (explode(',', $raw) as $p) {
                $p = trim($p);
                if ($p !== '' && (stripos($p, 'http://') === 0 || stripos($p, 'https://') === 0)) {
                    $urls[] = $p;
                }
            }
        }
        $out = array();
        foreach ($urls as $u) {
            if ($u !== '' && !isset($out[$u])) {
                $out[$u] = $u;
            }
            if (count($out) >= 12) {
                break;
            }
        }
        return array_values($out);
    }
}
?>

<div class="inner">
  <div class="contentpanel">
    <div><?php echo function_exists('admin_main_menu_list') ? admin_main_menu_list() : ''; ?></div>

    <div class="oma-wrap">
      <h1>Stuller</h1>
      <div class="oma-meta">
        Table: <b><?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?></b>
        &nbsp;|&nbsp; Total rows: <b><?php echo (int) $total; ?></b>
        &nbsp;|&nbsp; Showing page <?php echo (int) $page; ?> of <?php echo max(1, (int) $total_pages); ?>
      </div>

      <form class="oma-toolbar" method="get" action="<?php echo htmlspecialchars($listing_action, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpj12" />
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($filter_category, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php foreach ($filters as $fkey => $fval) { ?>
          <input type="hidden" name="<?php echo htmlspecialchars($fkey, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($fval, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php } ?>
        <?php foreach ($style_tags_sel as $tag) { ?>
          <input type="hidden" name="style_tag[]" value="<?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php } ?>
        <input type="text" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search SKU / name / category..." />
        <select name="limit">
          <?php foreach (array(25, 50, 100, 200) as $opt) { ?>
            <option value="<?php echo $opt; ?>" <?php echo ((int)$limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?> / page</option>
          <?php } ?>
        </select>
        <button type="submit">Search</button>
        <a class="btn btn-secondary" href="<?php echo SITE_URL; ?>stuller_admin/listing?pc=tpj&cp=tpj12">Reset</a>
      </form>

      <form class="oma-filters" method="get" action="<?php echo htmlspecialchars($listing_action, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpj12" />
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
        // rendered here — a fresh set per category, per the Overview
        // sheet's "Recommended Filters" column. Nothing else shows until a
        // Category is picked.
        foreach ($filter_defs as $def) {
            $key = $def['key'];
            $type = isset($def['type']) ? $def['type'] : 'select';
            $opts = isset($filter_options[$key]) ? $filter_options[$key] : array();

            if ($type === 'multi') {
                $selected = $style_tags_sel;
        ?>
          <div>
            <label><?php echo htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8'); ?>: <span class="oma-filter-hint">(Ctrl/Cmd multi)</span></label>
            <select name="style_tag[]" multiple size="5">
              <?php foreach ($opts as $opt) { ?>
                <option value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo in_array($opt, $selected, true) ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php } ?>
            </select>
          </div>
        <?php
                continue;
            }

            $selected = isset($filters[$key]) ? $filters[$key] : '';
        ?>
          <div>
            <label><?php echo htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8'); ?>:</label>
            <select name="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" onchange="this.form.submit()">
              <option value=""><?php echo htmlspecialchars($def['all'], ENT_QUOTES, 'UTF-8'); ?></option>
              <?php foreach ($opts as $opt) { ?>
                <option value="<?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($selected === (string) $opt) ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php } ?>
            </select>
          </div>
        <?php } ?>

        <div>
          <label>&nbsp;</label>
          <button type="submit" class="btn" style="padding:6px 12px;border:1px solid #337ab7;background:#337ab7;color:#fff;border-radius:4px;cursor:pointer;">Apply Style Tags</button>
        </div>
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
                      $is_image_col = in_array($col, $image_cols, true);
                      $is_link_col  = in_array($col, $link_cols, true);
                      $image_urls = $is_image_col ? stl_extract_image_urls($val) : array();
                      $link_href  = trim((string) $val);
                      if ($link_href !== '' && stripos($link_href, 'http://') !== 0 && stripos($link_href, 'https://') !== 0) {
                          $link_href = '';
                      }
                  ?>
                    <td class="<?php echo !empty($image_urls) ? 'oma-img-cell' : ''; ?>" title="<?php echo htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8'); ?>">
                      <?php if (!empty($image_urls)) { ?>
                        <div class="oma-thumbs">
                          <?php foreach ($image_urls as $img_url) { ?>
                            <a href="<?php echo htmlspecialchars($img_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                              <img class="thumb" src="<?php echo htmlspecialchars($img_url, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" />
                            </a>
                          <?php } ?>
                        </div>
                      <?php } elseif ($is_link_col && $link_href !== '') { ?>
                        <a class="oma-btn-view" href="<?php echo htmlspecialchars($link_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View</a>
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
          $page_params = array_merge(
              array('pc' => 'tpj', 'cp' => 'tpj12', 'limit' => (int) $limit, 'q' => $q, 'category' => $filter_category),
              $filters
          );
          // style_tag[] for paging
          $base_qs = http_build_query($page_params);
          foreach ($style_tags_sel as $tag) {
              $base_qs .= '&style_tag[]=' . rawurlencode($tag);
          }
          $base = $listing_action . '?' . $base_qs . '&page=';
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
