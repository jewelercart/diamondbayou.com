<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
.reseller-manufacturer { max-width: 1440px; margin: 0 auto; padding: 24px 20px 48px; }
.reseller-manufacturer__nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
.reseller-manufacturer__nav a { color: #0a2b49; border: 1px solid #d8e0e8; padding: 8px 12px; text-decoration: none; }
.reseller-manufacturer__nav a[aria-current="page"] { background: #0a2b49; color: white; }
.reseller-manufacturer__layout { display: grid; grid-template-columns: minmax(0, 1fr) 240px; gap: 24px; align-items: start; }
.reseller-manufacturer__layout .shop-pl-wrap { min-width: 0; }
.reseller-manufacturer__filters { position: sticky; top: 20px; border: 1px solid #d8e0e8; padding: 20px; background: #fff; }
.reseller-manufacturer__filters h2 { font-size: 20px; margin: 0 0 14px; }
.reseller-manufacturer__filters label { display: block; margin: 12px 0; font-size: 14px; }
.reseller-manufacturer__filters input { display: block; width: 100%; padding: 9px; border: 1px solid #aeb8c2; }
.reseller-manufacturer__filters button { width: 100%; padding: 10px; background: #0a2b49; color: #fff; border: 0; cursor: pointer; }
@media (max-width: 800px) { .reseller-manufacturer__layout { grid-template-columns: 1fr; } .reseller-manufacturer__filters { grid-row: 1; position: static; } }
</style>
<div class="reseller-manufacturer">
  <nav class="reseller-manufacturer__nav" aria-label="Manufacturers">
    <a href="<?= htmlspecialchars(site_url('affiliate'), ENT_QUOTES, 'UTF-8') ?>">All types</a>
    <?php foreach (array('overnight' => 'Overnight', 'lab-jewelry' => 'Lab Jewelry', 'urban-jewelry' => 'Urban Jewelry', 'richard-cannon' => 'Richard Cannon') as $slug => $name) { ?>
      <a href="<?= htmlspecialchars(site_url('affiliate/manufacturer/' . $slug), ENT_QUOTES, 'UTF-8') ?>"<?= $manufacturer_slug === $slug ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a>
    <?php } ?>
  </nav>
  <div class="reseller-manufacturer__layout">
    <main><?= $manufacturer_grid ?></main>
    <aside class="reseller-manufacturer__filters">
      <h2>Filter by price</h2>
      <?php if ($price_filter_available) { ?>
        <form action="<?= htmlspecialchars(site_url('affiliate/manufacturer/' . $manufacturer_slug), ENT_QUOTES, 'UTF-8') ?>" method="get">
          <label>Minimum price ($)<input type="number" name="min_price" min="0" step="1" value="<?= $min_price !== null ? htmlspecialchars((string) $min_price, ENT_QUOTES, 'UTF-8') : '' ?>"></label>
          <label>Maximum price ($)<input type="number" name="max_price" min="0" step="1" value="<?= $max_price !== null ? htmlspecialchars((string) $max_price, ENT_QUOTES, 'UTF-8') : '' ?>"></label>
          <button type="submit">Apply price</button>
        </form>
      <?php } else { ?>
        <p>Price filtering is unavailable for this manufacturer.</p>
      <?php } ?>
    </aside>
  </div>
</div>
