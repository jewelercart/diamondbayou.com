<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
.reseller-manufacturer { max-width: 1440px; margin: 0 auto; padding: 24px 20px 48px; }
.reseller-manufacturer__nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
.reseller-manufacturer__nav a { color: #0a2b49; border: 1px solid #d8e0e8; border-radius: 999px; padding: 10px 18px; text-decoration: none; }
.reseller-manufacturer__nav a[aria-current="page"] { background: #0a2b49; color: white; }
.reseller-manufacturer__layout { display: block; }
.reseller-manufacturer__layout .shop-pl-wrap { min-width: 0; }
.reseller-manufacturer__filters { border: 1px solid #d8e0e8; padding: 18px; margin-bottom: 20px; background: #fff; }
.reseller-manufacturer__filters h2 { font-size: 20px; margin: 0 0 14px; }
.reseller-manufacturer__pills { display:flex; flex-wrap:wrap; gap:10px; align-items:end; }
.reseller-manufacturer__filters label { display: grid; gap: 5px; font-size: 12px; font-weight: 600; color:#0a2b49; }
.reseller-manufacturer__filters input, .reseller-manufacturer__filters select { min-width:150px; padding: 10px 14px; border: 1px solid #aeb8c2; border-radius:999px; background:#fff; }
.reseller-manufacturer__filters button, .reseller-manufacturer__reset { padding: 11px 18px; background: #0a2b49; color: #fff; border: 0; border-radius:999px; cursor: pointer; text-decoration:none; font-size:14px; }
@media (max-width: 800px) { .reseller-manufacturer__layout { grid-template-columns: 1fr; } .reseller-manufacturer__filters { grid-row: 1; position: static; } }
</style>
<div class="reseller-manufacturer">
  <nav class="reseller-manufacturer__nav" aria-label="Manufacturers">
    <a href="<?= htmlspecialchars(site_url('affiliate'), ENT_QUOTES, 'UTF-8') ?>">All types</a>
    <?php foreach (array('overnight' => 'Diamond Jewelry', 'lab-jewelry' => 'Lab Jewelry', 'urban-jewelry' => 'Urban Jewelry', 'richard-cannon' => 'Jewelry') as $slug => $name) { ?>
      <a href="<?= htmlspecialchars(site_url('affiliate/manufacturer/' . ($slug === 'overnight' ? 'diamond-jewelry' : ($slug === 'richard-cannon' ? 'jewelry' : $slug))), ENT_QUOTES, 'UTF-8') ?>"<?= $manufacturer_slug === $slug ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></a>
    <?php } ?>
  </nav>
  <div class="reseller-manufacturer__layout">
    <aside class="reseller-manufacturer__filters">
      <h2>Filter <?= htmlspecialchars($manufacturer_name, ENT_QUOTES, 'UTF-8') ?></h2>
        <?php $manufacturer_form_path = !empty($manufacturer_listing_path) ? $manufacturer_listing_path : 'affiliate/manufacturer/' . $manufacturer_slug; ?>
        <form action="<?= htmlspecialchars(site_url($manufacturer_form_path), ENT_QUOTES, 'UTF-8') ?>" method="get">
          <div class="reseller-manufacturer__pills">
            <label>Category<select name="category" onchange="this.form.submit()"><option value="">All categories</option><?php foreach ($manufacturer_categories as $option) { ?><option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"<?= $manufacturer_category === $option ? ' selected' : '' ?>><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></option><?php } ?></select></label>
            <?php foreach ($manufacturer_facets as $facet) { if (!empty($facet['multi'])) { continue; } ?>
              <label><?= htmlspecialchars($facet['label'], ENT_QUOTES, 'UTF-8') ?><select name="facet[<?= htmlspecialchars($facet['key'], ENT_QUOTES, 'UTF-8') ?>]"><option value="">All</option><?php foreach ($facet['options'] as $option) { ?><option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"<?= $facet['value'] === $option ? ' selected' : '' ?>><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></option><?php } ?></select></label>
            <?php } ?>
            <?php if ($price_filter_available) { ?>
              <label>Min price ($)<input type="number" name="min_price" min="0" step="1" value="<?= $min_price !== null ? htmlspecialchars((string) $min_price, ENT_QUOTES, 'UTF-8') : '' ?>"></label>
              <label>Max price ($)<input type="number" name="max_price" min="0" step="1" value="<?= $max_price !== null ? htmlspecialchars((string) $max_price, ENT_QUOTES, 'UTF-8') : '' ?>"></label>
            <?php } ?>
            <button type="submit">Apply filters</button>
            <a class="reseller-manufacturer__reset" href="<?= htmlspecialchars(site_url($manufacturer_form_path), ENT_QUOTES, 'UTF-8') ?>">Reset</a>
          </div>
        </form>
    </aside>
    <main><?= $manufacturer_grid ?></main>
  </div>
</div>
