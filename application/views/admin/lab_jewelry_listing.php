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
.oma-filters { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin:0 0 14px; padding:10px 0; border-bottom:1px solid #e5e5e5; }
.oma-filters label { display:block; font-weight:600; font-size:12px; margin-bottom:4px; }
.oma-filters select { padding:5px 8px; min-width:155px; max-width:230px; border:1px solid #ccc; border-radius:3px; }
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
.oma-table video.thumb {
    width: 120px; height: 90px; object-fit: cover; border: 1px solid #ddd; border-radius: 3px;
    margin: 0 3px 3px 0; vertical-align: middle; background: #000;
}
.oma-table td.oma-video-cell {
    max-width: 130px; white-space: normal; overflow: visible;
}
.oma-table td.oma-img-cell {
    max-width: 360px; white-space: normal; overflow: visible;
}
.oma-thumbs { display: inline-flex; flex-wrap: wrap; gap: 2px; max-width: 340px; white-space: normal; }
.oma-col-actions { display: none; }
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
if (!isset($video_cols)) { $video_cols = array(); }
if (!isset($link_cols)) { $link_cols = array('product_url'); }
if (!isset($table_name)) { $table_name = 'lab_jwelery'; }
if (!isset($has_enabled)) { $has_enabled = false; }
if (!isset($filter_category)) { $filter_category = ''; }
if (!isset($options_category)) { $options_category = array(); }
if (!isset($filter_defs)) { $filter_defs = array(); }
if (!isset($filter_options)) { $filter_options = array(); }
if (!isset($filters)) { $filters = array(); }

$listing_action = SITE_URL . 'lab_jewelry_admin/listing';

if (!function_exists('lj_extract_image_urls')) {
    function lj_extract_image_urls($raw)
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
            $parts = preg_split('/\s*\|\|\s*|\s*[|;]\s*|\s*,\s*/', $raw);
            foreach ($parts as $p) {
                $p = trim($p, " \t\n\r\0\x0B\"'");
                if ($p !== '' && (stripos($p, 'http://') === 0 || stripos($p, 'https://') === 0 || strpos($p, '/') === 0)) {
                    $urls[] = $p;
                }
            }
        }
        if (empty($urls) && preg_match_all('#https?://[^\s\|,\"\'<>]+#i', $raw, $m)) {
            $urls = $m[0];
        }
        $out = array();
        foreach ($urls as $u) {
            if ($u === '' || !(stripos($u, 'http://') === 0 || stripos($u, 'https://') === 0 || strpos($u, '/') === 0)) {
                continue; // reject javascript:, data:, and other non-http(s)/relative schemes
            }
            if (!isset($out[$u])) {
                $out[$u] = $u;
            }
            if (count($out) >= 20) {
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
      <h1>Lab Jewelry</h1>
      <div class="oma-meta">
        Table: <b><?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?></b>
        &nbsp;|&nbsp; Total rows: <b><?php echo (int) $total; ?></b>
        &nbsp;|&nbsp; Showing page <?php echo (int) $page; ?> of <?php echo max(1, (int) $total_pages); ?>
      </div>

      <form class="oma-toolbar" method="get" action="<?php echo htmlspecialchars($listing_action, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpj23" />
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($filter_category, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php foreach ($filters as $key => $value) { ?>
          <input type="hidden" name="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>" />
        <?php } ?>
        <input type="text" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search SKU / name / category..." />
        <select name="limit">
          <?php foreach (array(25, 50, 100, 200) as $opt) { ?>
            <option value="<?php echo $opt; ?>" <?php echo ((int)$limit === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?> / page</option>
          <?php } ?>
        </select>
        <button type="submit">Search</button>
        <a class="btn btn-secondary" href="<?php echo SITE_URL; ?>lab_jewelry_admin/listing?pc=tpj&cp=tpj23">Reset</a>
      </form>

      <form class="oma-filters" method="get" action="<?php echo htmlspecialchars($listing_action, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="pc" value="tpj" />
        <input type="hidden" name="cp" value="tpj23" />
        <input type="hidden" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" />
        <input type="hidden" name="limit" value="<?php echo (int) $limit; ?>" />
        <div>
          <label for="lab-category">Category</label>
          <select id="lab-category" name="category" onchange="Array.prototype.forEach.call(this.form.querySelectorAll('select'), function(select) { if (select.name !== 'category') select.value = ''; }); this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($options_category as $option) { ?>
              <option value="<?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $option === $filter_category ? 'selected' : ''; ?>><?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
          </select>
        </div>
        <?php foreach ($filter_defs as $key => $def) {
          $selected = isset($filters[$key]) ? $filters[$key] : '';
          $options = isset($filter_options[$key]) ? $filter_options[$key] : array();
        ?>
          <div>
            <label for="lab-<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8'); ?></label>
            <select id="lab-<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" name="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" onchange="this.form.submit()">
              <option value="">All <?php echo htmlspecialchars($def['label'], ENT_QUOTES, 'UTF-8'); ?></option>
              <?php foreach ($options as $option) { ?>
                <option value="<?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $option === $selected ? 'selected' : ''; ?>><?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?></option>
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
                <?php if ($has_enabled) { ?><th class="oma-col-actions">Actions</th><?php } ?>
                <?php foreach ($columns as $col) {
                    if (strtolower($col) === 'is_enabled') { continue; }
                ?>
                  <th title="<?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?></th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php
              $return_qs = http_build_query(array(
                  'pc' => 'tpj', 'cp' => 'tpj23', 'limit' => (int) $limit, 'q' => $q, 'page' => (int) $page,
                  'category' => $filter_category,
              ) + $filters);
              foreach ($rows as $row) {
                  $rid = isset($row['id']) ? (int) $row['id'] : 0;
                  $enabled = !isset($row['is_enabled']) || (int) $row['is_enabled'] === 1;
              ?>
                <tr>
                  <?php if ($has_enabled) { ?>
                  <td class="oma-col-actions" style="white-space:normal;">
                    <a href="<?php echo SITE_URL; ?>lab_jewelry_admin/toggle?id=<?php echo $rid; ?>&return=<?php echo urlencode('lab_jewelry_admin/listing?' . $return_qs); ?>"
                       style="display:inline-block;padding:3px 10px;border-radius:3px;font-size:11px;font-weight:600;text-decoration:none;<?php echo $enabled ? 'background:#eaf6ea;color:#2c662d;border:1px solid #b7dfb7;' : 'background:#fdeaea;color:#a33;border:1px solid #f0b8b8;'; ?>">
                      <?php echo $enabled ? 'Enabled — click to disable' : 'Disabled — click to enable'; ?>
                    </a>
                  </td>
                  <?php } ?>
                  <?php foreach ($columns as $col) {
                      if (strtolower($col) === 'is_enabled') { continue; }
                      $val = isset($row[$col]) ? $row[$col] : '';
                      $is_image_col = in_array($col, $image_cols, true);
                      $is_video_col = in_array($col, $video_cols, true);
                      $is_link_col  = in_array($col, $link_cols, true) || strtolower($col) === 'product_url';
                      $image_urls = $is_image_col ? lj_extract_image_urls($val) : array();
                      $video_url  = '';
                      if ($is_video_col) {
                          $vraw = trim((string) $val);
                          if (stripos($vraw, 'http://') === 0 || stripos($vraw, 'https://') === 0) {
                              $video_url = $vraw;
                          }
                      }
                      $link_href  = trim((string) $val);
                      if ($link_href !== '' && stripos($link_href, 'http://') !== 0 && stripos($link_href, 'https://') !== 0) {
                          $link_href = '';
                      }
                  ?>
                    <td class="<?php echo !empty($image_urls) ? 'oma-img-cell' : ($video_url !== '' ? 'oma-video-cell' : ''); ?>" title="<?php echo htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8'); ?>">
                      <?php if (!empty($image_urls)) { ?>
                        <div class="oma-thumbs">
                          <?php foreach ($image_urls as $img_url) { ?>
                            <a href="<?php echo htmlspecialchars($img_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                              <img class="thumb" src="<?php echo htmlspecialchars($img_url, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" />
                            </a>
                          <?php } ?>
                        </div>
                      <?php } elseif ($video_url !== '') { ?>
                        <video class="thumb" controls preload="none" src="<?php echo htmlspecialchars($video_url, ENT_QUOTES, 'UTF-8'); ?>"></video>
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
          $base_qs = http_build_query(array_merge(array(
              'pc' => 'tpj', 'cp' => 'tpj23', 'limit' => (int) $limit, 'q' => $q, 'category' => $filter_category,
          ), $filters));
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
