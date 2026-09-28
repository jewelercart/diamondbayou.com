<?php defined('BASEPATH') OR exit('No direct script access allowed');
$family_items = isset($family_variants) && is_array($family_variants) ? $family_variants : array();
if (!empty($family_items)) { ?>
<section class="family-variants" aria-labelledby="family-variants-title">
  <h2 id="family-variants-title">Available Variations</h2>
  <p class="family-variants-intro"><?php echo count($family_items); ?> options belong to this product family. Select one to view its exact image, specifications and price.</p>
  <div class="family-variants-grid">
    <?php foreach ($family_items as $variant) {
      $variant_image = !empty($variant['image']) ? $variant['image'] : (defined('SITE_URL') ? SITE_URL . 'images/no-image.png' : base_url('images/no-image.png'));
      $variant_price = isset($variant['price']) ? (float) preg_replace('/[^0-9.]/', '', (string) $variant['price']) : 0;
      $variant_label = !empty($variant['variant_label']) ? $variant['variant_label'] : (!empty($variant['sku']) ? $variant['sku'] : 'View option');
    ?>
      <a class="family-variant<?php echo !empty($variant['is_selected']) ? ' is-selected' : ''; ?>" href="<?php echo htmlspecialchars($variant['detail_url'], ENT_QUOTES, 'UTF-8'); ?>">
        <img src="<?php echo htmlspecialchars($variant_image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($variant_label, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
        <span class="family-variant-label"><?php echo htmlspecialchars($variant_label, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php if (!empty($variant['sku'])) { ?><small>SKU: <?php echo htmlspecialchars($variant['sku'], ENT_QUOTES, 'UTF-8'); ?></small><?php } ?>
        <strong><?php echo $variant_price > 0 ? '$' . number_format($variant_price, 2, '.', ',') : 'Price on request'; ?></strong>
      </a>
    <?php } ?>
  </div>
</section>
<style>
.family-variants{margin:24px 0;border-top:1px solid #e6e8eb;padding-top:20px}.family-variants h2{font-size:18px;margin:0 0 4px;color:#0a2b49}.family-variants-intro{font-size:13px;color:#6b7280;margin:0 0 14px}.family-variants-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;max-height:440px;overflow:auto;padding:2px}.family-variant{display:flex;flex-direction:column;gap:5px;border:1px solid #e6e8eb;padding:9px;color:#0a2b49;text-decoration:none;background:#fff}.family-variant:hover,.family-variant.is-selected{border-color:#0a2b49;box-shadow:0 0 0 1px #0a2b49}.family-variant img{width:100%;height:92px;object-fit:contain;background:#fff}.family-variant-label{font-size:12px;font-weight:600;line-height:1.3}.family-variant small{font-size:10px;color:#6b7280}.family-variant strong{font-size:13px}
</style>
<?php } ?>
