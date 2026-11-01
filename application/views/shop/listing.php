<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title><?php echo htmlspecialchars(isset($page_title) ? $page_title : 'Shop', ENT_QUOTES, 'UTF-8'); ?></title>
  <style>
    body { font-family: Georgia, serif; margin: 40px; color: #222; }
    .chip { display: inline-block; padding: 6px 12px; margin: 4px 6px 4px 0;
            background: #f0f4f7; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
    .chip b { color: #0b5a7a; }
    pre { background: #f7f7f7; padding: 14px; border: 1px solid #e5e5e5; overflow: auto; }
    .notes { color: #555; font-size: 14px; margin: 8px 0 20px; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 18px; margin-top: 24px; }
    .card { border: 1px solid #e8e8e8; padding: 10px; }
    .card img { width: 100%; height: 140px; object-fit: cover; background: #f5f5f5; }
    .card .meta { font-size: 12px; color: #666; margin-top: 6px; }
    .card .name { font-size: 13px; margin-top: 4px; min-height: 36px; }
    .card .price { font-weight: bold; margin-top: 4px; }
    .src { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: #0b5a7a; }
  </style>
</head>
<body>
  <h1><?php echo htmlspecialchars(isset($page_title) ? $page_title : 'Shop', ENT_QUOTES, 'UTF-8'); ?></h1>

  <div>
    <span class="chip">Category: <b><?php echo htmlspecialchars(isset($category_label) ? $category_label : $category, ENT_QUOTES, 'UTF-8'); ?></b>
      <small>(<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>)</small></span>
    <?php if (!empty($filter_type)) { ?>
      <span class="chip">Filter type: <b><?php echo htmlspecialchars($filter_type, ENT_QUOTES, 'UTF-8'); ?></b></span>
    <?php } ?>
    <?php if (!empty($filter_slug)) { ?>
      <span class="chip">URL slug: <b><?php echo htmlspecialchars($filter_slug, ENT_QUOTES, 'UTF-8'); ?></b></span>
    <?php } ?>
    <?php if (!empty($filter_name)) { ?>
      <span class="chip">Clicked name: <b><?php echo htmlspecialchars($filter_name, ENT_QUOTES, 'UTF-8'); ?></b></span>
    <?php } ?>
    <?php if (!empty($is_clearance)) { ?>
      <span class="chip">Clearance: <b>under $1,500</b></span>
    <?php } ?>
    <span class="chip">Total: <b><?php echo (int) (isset($total) ? $total : 0); ?></b></span>
  </div>

  <?php if (!empty($source_counts)) { ?>
    <div style="margin-top:10px;">
      <?php foreach ($source_counts as $src => $cnt) { ?>
        <span class="chip"><?php echo htmlspecialchars(shop_source_label($src), ENT_QUOTES, 'UTF-8'); ?>: <b><?php echo (int) $cnt; ?></b></span>
      <?php } ?>
    </div>
  <?php } ?>

  <?php if (!empty($query_notes)) { ?>
    <div class="notes">
      <?php foreach ($query_notes as $n) { echo htmlspecialchars($n, ENT_QUOTES, 'UTF-8') . '<br>'; } ?>
    </div>
  <?php } ?>

  <h3>Active filters</h3>
  <pre><?php echo htmlspecialchars(print_r(isset($active_filters) ? $active_filters : array(), true), ENT_QUOTES, 'UTF-8'); ?></pre>

  <?php if (!empty($show_sql) && !empty($debug_sql)) { ?>
    <h3>SQL debug (show_sql=yes)</h3>
    <?php foreach ($debug_sql as $i => $row) { ?>
      <pre>#<?php echo (int) ($i + 1); ?> · <?php echo htmlspecialchars($row['type'] . ' · ' . $row['table'], ENT_QUOTES, 'UTF-8'); ?>

<?php echo htmlspecialchars($row['sql'], ENT_QUOTES, 'UTF-8'); ?></pre>
    <?php } ?>
  <?php } ?>

  <?php if (!empty($products)) { ?>
    <div class="grid">
      <?php foreach ($products as $p) { ?>
        <div class="card">
          <?php if (!empty($p['image'])) { ?>
            <img src="<?php echo htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" />
          <?php } else { ?>
            <div style="height:140px;background:#eee;"></div>
          <?php } ?>
          <div class="src"><?php echo htmlspecialchars(isset($p['source_label']) ? $p['source_label'] : $p['source'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="name"><?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?></div>
          <div class="meta">SKU: <?php echo htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8'); ?></div>
          <?php if ($p['price'] !== '' && $p['price'] !== null) { ?>
            <div class="price">$<?php echo htmlspecialchars($p['price'], ENT_QUOTES, 'UTF-8'); ?></div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <p>No products matched (or category not wired yet).</p>
  <?php } ?>
</body>
</html>
