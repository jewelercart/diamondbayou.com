<?php defined('BASEPATH') OR exit('No direct script access allowed');
$placeholder = base_url('product-image-unavailable.svg');
$base_path = 'shop/' . rawurlencode($category);
if (!empty($filter_type) && !empty($filter_slug)) {
    $base_path .= '/' . rawurlencode($filter_type) . '/' . rawurlencode($filter_slug);
}
$page_url = function ($p) use ($base_path, $limit, $show_sql) {
    $q = array('page' => (int) $p);
    if (!empty($limit) && (int) $limit !== 24) {
        $q['limit'] = (int) $limit;
    }
    if (!empty($show_sql)) {
        $q['show_sql'] = 'yes';
    }
    return site_url($base_path) . '?' . http_build_query($q);
};
$total_pages = isset($total_pages) ? (int) $total_pages : 1;
$curr = isset($page) ? (int) $page : 1;
?>
<style>
.shop-ring-wrap {
  --ink: #0a2b49;
  --muted: #6b7280;
  --line: #e6e8eb;
  --card: #ffffff;
  --pad: clamp(16px, 3vw, 28px);
  padding: 8px 0 48px;
  background: #f7f8f9;
}
.shop-ring-head { padding: 20px var(--pad) 12px; }
.shop-ring-head h1 {
  font-size: clamp(22px, 2.4vw, 30px);
  margin: 0 0 6px;
  color: var(--ink);
  font-weight: 600;
  letter-spacing: -0.02em;
}
.shop-ring-head .sub { color: var(--muted); font-size: 14px; margin: 0; }

.shop-sql-debug {
  margin: 0 var(--pad) 20px;
  background: #111827;
  color: #e5e7eb;
  border-radius: 8px;
  padding: 14px 16px;
  overflow: auto;
}
.shop-sql-debug h3 {
  margin: 0 0 10px;
  font-size: 13px;
  font-weight: 600;
  color: #93c5fd;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.shop-sql-debug .sql-item {
  margin: 0 0 12px;
  padding-bottom: 12px;
  border-bottom: 1px solid #374151;
}
.shop-sql-debug .sql-item:last-child {
  margin-bottom: 0;
  padding-bottom: 0;
  border-bottom: 0;
}
.shop-sql-debug .sql-meta {
  font-size: 11px;
  color: #9ca3af;
  margin-bottom: 4px;
}
.shop-sql-debug pre {
  margin: 0;
  white-space: pre-wrap;
  word-break: break-word;
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 12px;
  line-height: 1.45;
  color: #f9fafb;
}

.shop-ring-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  padding: 0 var(--pad) 24px;
  list-style: none;
  margin: 0;
}

.sr-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: 0;
  overflow: hidden;
  transition: box-shadow .2s ease, transform .2s ease;
}
.sr-card:hover {
  box-shadow: 0 10px 28px rgba(10, 43, 73, 0.1);
  transform: translateY(-2px);
}

.sr-card__link { display: block; color: inherit; text-decoration: none; }
.sr-card__title a { color: inherit; text-decoration: none; }
.sr-card__media {
  position: relative;
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #fff;
  border-bottom: 1px solid var(--line);
  flex: 0 0 auto;
}
.sr-card__media img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: contain;
  object-position: center;
  padding: 18px;
  display: block;
}

.sr-card__body {
  display: flex;
  flex-direction: column;
  flex: 1 1 auto;
  padding: 16px 16px 18px;
  text-align: left;
  min-height: 148px;
}

.sr-card__title {
  margin: 0 0 8px;
  font-size: 15px;
  font-weight: 600;
  color: #111;
  line-height: 1.35;
  height: 2.7em;
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

.sr-card__sku {
  margin: 0 0 12px;
  font-size: 13px;
  color: var(--muted);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.sr-card__sku span { color: #333; }

.sr-card__meta {
  margin-top: auto;
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 10px;
}

.sr-card__price {
  font-size: 17px;
  font-weight: 700;
  color: #111;
  line-height: 1.2;
}
.sr-card__price small {
  display: block;
  font-size: 11px;
  font-weight: 500;
  color: var(--muted);
  margin-top: 2px;
}
.sr-card__source {
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: #0b5a7a;
  font-weight: 600;
  text-align: right;
  max-width: 45%;
}

.shop-pagination {
  display: flex; justify-content: center; align-items: center; flex-wrap: wrap;
  gap: 6px; padding: 8px var(--pad) 20px;
}
.shop-pagination a, .shop-pagination span {
  display: inline-block; min-width: 40px; padding: 8px 12px;
  border: 1px solid #d6d6d6; text-align: center; text-decoration: none;
  color: var(--ink); background: #fff; font-size: 14px;
}
.shop-pagination a:hover { background: #eef3f7; }
.shop-pagination .active {
  background: var(--ink); color: #fff; border-color: var(--ink);
}
.shop-pagination .disabled { color: #aaa; pointer-events: none; }
.shop-empty { padding: 48px var(--pad); color: var(--muted); }

@media (max-width: 992px) {
  .shop-ring-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
}
@media (max-width: 520px) {
  .shop-ring-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
  .sr-card__media { padding: 0; }
  .sr-card__media img { padding: 10px; }
  .sr-card__body { padding: 12px; min-height: 132px; }
  .sr-card__title { font-size: 13px; }
  .sr-card__price { font-size: 15px; }
}
</style>

<div class="shop-ring-wrap">
  <div class="shop-ring-head">
    <h1><?php echo htmlspecialchars(isset($page_title) ? $page_title : 'Rings', ENT_QUOTES, 'UTF-8'); ?></h1>
    <div class="sub">
      <?php echo number_format((int) (isset($total) ? $total : 0)); ?> products
      <?php if (!empty($source_counts)) {
          $bits = array();
          foreach ($source_counts as $src => $cnt) {
              if ((int) $cnt > 0) {
                  $bits[] = shop_source_label($src) . ': ' . number_format((int) $cnt);
              }
          }
          if ($bits) {
              echo ' · ' . htmlspecialchars(implode(' · ', $bits), ENT_QUOTES, 'UTF-8');
          }
      } ?>
    </div>
    </div>

  <?php if (!empty($show_sql) && !empty($debug_sql)) { ?>
  <div class="shop-sql-debug">
    <h3>SQL debug (show_sql=yes)</h3>
    <?php foreach ($debug_sql as $i => $row) { ?>
      <div class="sql-item">
        <div class="sql-meta">#<?php echo (int) ($i + 1); ?> · <?php echo htmlspecialchars($row['type'], ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars($row['table'], ENT_QUOTES, 'UTF-8'); ?></div>
        <pre><?php echo htmlspecialchars($row['sql'], ENT_QUOTES, 'UTF-8'); ?></pre>
      </div>
    <?php } ?>
  </div>
  <?php } ?>

  <?php if (!empty($products)) { ?>
  <ul class="shop-ring-grid">
    <?php foreach ($products as $p) {
        $img = !empty($p['image']) ? $p['image'] : $placeholder;
        $price_raw = isset($p['price']) ? preg_replace('/[^0-9.]/', '', (string) $p['price']) : '';
        $price_num = ($price_raw !== '' && is_numeric($price_raw)) ? (float) $price_raw : 0;
        $title = $p['name'] !== '' ? $p['name'] : 'Ring';
    ?>
    <li>
      <article class="sr-card">
        <?php $card_url = !empty($p['detail_url']) ? (string) $p['detail_url'] : ''; ?>
        <div class="sr-card__media">
          <?php if ($card_url !== '') { ?><a class="sr-card__link" href="<?php echo htmlspecialchars($card_url, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"><?php } ?>
          <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
               alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
               loading="lazy"
               onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';" />
          <?php if ($card_url !== '') { ?></a><?php } ?>
        </div>
        <div class="sr-card__body">
          <h2 class="sr-card__title"><?php if ($card_url !== '') { ?><a href="<?php echo htmlspecialchars($card_url, ENT_QUOTES, 'UTF-8'); ?>"><?php } ?><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?><?php if ($card_url !== '') { ?></a><?php } ?></h2>
          <p class="sr-card__sku"><span>SKU:</span> <?php echo htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8'); ?></p>
          <?php if (!empty($p['note'])) { ?><div class="sr-card__note" style="font-size:12px;color:#8a5a00;margin:4px 0 0;"><?php echo htmlspecialchars($p['note'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
          <div class="sr-card__meta">
            <div class="sr-card__price">
              <?php if ($price_num > 0) { ?>
                $<?php echo number_format($price_num, 2, '.', ','); ?>
                <small>Retail Price</small>
              <?php } else { ?>
                &nbsp;<small>Price on request</small>
              <?php } ?>
            </div>
            <?php if (!empty($p['source_label'])) { ?>
              <div class="sr-card__source"><?php echo htmlspecialchars($p['source_label'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
          </div>
        </div>
      </article>
    </li>
    <?php } ?>
  </ul>
  <?php } else { ?>
    <div class="shop-empty">No rings matched this filter.</div>
  <?php } ?>

  <?php if ($total_pages > 1) { ?>
  <nav class="shop-pagination" aria-label="Rings pagination">
    <?php if ($curr > 1) { ?>
      <a href="<?php echo htmlspecialchars($page_url($curr - 1), ENT_QUOTES, 'UTF-8'); ?>">Prev</a>
    <?php } else { ?>
      <span class="disabled">Prev</span>
    <?php } ?>

    <?php
    $window = 2;
    $start = max(1, $curr - $window);
    $end = min($total_pages, $curr + $window);
    if ($start > 1) {
        echo '<a href="' . htmlspecialchars($page_url(1), ENT_QUOTES, 'UTF-8') . '">1</a>';
        if ($start > 2) {
            echo '<span class="disabled">…</span>';
        }
    }
    for ($i = $start; $i <= $end; $i++) {
        if ($i === $curr) {
            echo '<span class="active">' . $i . '</span>';
        } else {
            echo '<a href="' . htmlspecialchars($page_url($i), ENT_QUOTES, 'UTF-8') . '">' . $i . '</a>';
        }
    }
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            echo '<span class="disabled">…</span>';
        }
        echo '<a href="' . htmlspecialchars($page_url($total_pages), ENT_QUOTES, 'UTF-8') . '">' . $total_pages . '</a>';
    }
    ?>

    <?php if ($curr < $total_pages) { ?>
      <a href="<?php echo htmlspecialchars($page_url($curr + 1), ENT_QUOTES, 'UTF-8'); ?>">Next</a>
    <?php } else { ?>
      <span class="disabled">Next</span>
    <?php } ?>
  </nav>
  <?php } ?>
</div>
