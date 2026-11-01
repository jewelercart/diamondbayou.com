<?php
$ringPrice = isset($ringdetails['price']) ? (float) $ringdetails['price'] : 0;
if ($addoption === 'addtoring') {
    if (strtolower((string) $metaltype) === 'yellowgold' && isset($ringdetails['yellow_gold_price'])) $ringPrice = (float) $ringdetails['yellow_gold_price'];
    if (strtolower((string) $metaltype) === 'whitegold' && isset($ringdetails['white_gold_price'])) $ringPrice = (float) $ringdetails['white_gold_price'];
}
$centerPrice = isset($diamonddetails['price']) ? (float) $diamonddetails['price'] : 0;
$sideOnePrice = isset($side1['price']) ? (float) $side1['price'] : 0;
$sideTwoPrice = isset($side2['price']) ? (float) $side2['price'] : 0;
$totalprice = $centerPrice + $ringPrice + ($addoption === 'tothreestone' ? $sideOnePrice + $sideTwoPrice : 0);

$shapeImageUrl = function ($row) {
    $shape = strtolower(trim(isset($row['shape']) ? (string) $row['shape'] : ''));
    $codes = array('b'=>'round', 'pr'=>'princess', 'c'=>'cushion', 'r'=>'radiant', 'e'=>'emerald', 'p'=>'pear', 'o'=>'oval', 'as'=>'asscher', 'm'=>'marquise', 'h'=>'heart');
    if (isset($codes[$shape])) $shape = $codes[$shape];
    $shape = preg_replace('/[^a-z]+/', '', $shape);
    if ($shape === '') $shape = 'round';
    return config_item('base_url').'images/shapes_images/'.$shape.'.jpg';
};
$imageUrl = function ($row, $isRing = false) use ($shapeImageUrl) {
    $keys = $isRing ? array('small_image', 'big_image', 'default_image_url', 'image_url', 'image') : array('image_url', 'image', 'small_image');
    foreach ($keys as $key) {
        if (empty($row[$key])) continue;
        $value = trim((string) $row[$key]);
        if (!$isRing && stripos($value, 'cheapengagementrings.xyz') !== false) continue;
        if (preg_match('~^(?:https?:)?//|^data:~i', $value)) return $value;
        return $isRing ? config_item('base_url').'images/rings/'.ltrim($value, '/') : config_item('base_url').ltrim($value, '/');
    }
    if (!$isRing) return $shapeImageUrl($row);
    return config_item('base_url').'img/page_img/no_image.jpg';
};
$ringImage = $imageUrl(is_array($ringdetails) ? $ringdetails : array(), true);
$centerImage = $imageUrl(is_array($diamonddetails) ? $diamonddetails : array());
$sideOneImage = $imageUrl(is_array($side1) ? $side1 : array());
$sideTwoImage = $imageUrl(is_array($side2) ? $side2 : array());
$centerShapeCodes = array('B'=>'Round', 'PR'=>'Princess', 'C'=>'Cushion', 'R'=>'Radiant', 'E'=>'Emerald', 'P'=>'Pear', 'O'=>'Oval', 'AS'=>'Asscher', 'M'=>'Marquise', 'H'=>'Heart');
$centerShapeRaw = isset($diamonddetails['shape']) ? trim((string)$diamonddetails['shape']) : '';
$centerShape = isset($centerShapeCodes[strtoupper($centerShapeRaw)]) ? $centerShapeCodes[strtoupper($centerShapeRaw)] : ucfirst(strtolower($centerShapeRaw));
$centerCut = isset($diamonddetails['cut']) ? trim((string)$diamonddetails['cut']) : '';
if (in_array(strtoupper($centerCut), array('', '0', 'N/A', 'NA', 'NONE', 'NULL', '-'), true)) $centerCut = 'N/A';
$ringName = !empty($ringdetails['name']) ? $ringdetails['name'] : (!empty($ringdetails['description']) ? $ringdetails['description'] : 'Three-Stone Ring Setting');
$cartArgs = array((string)$addoption, (string)$lotno, $sidestone1 ?: false, $sidestone2 ?: false, (string)$stockno, (string)$totalprice, (string)$dsize, (string)$metaltype, false);
?>
<style>
.ring-review{width:min(1120px,calc(100% - 32px));margin:30px auto;padding:26px;border:1px solid #dfe5ea;border-radius:6px;background:#fff;color:#102e50}.ring-review *{box-sizing:border-box}.ring-review h1{margin:0 0 22px;color:#102e50;font:600 30px/1.2 Arial,sans-serif}
.builder-steps{display:grid;grid-template-columns:repeat(4,1fr);margin-bottom:30px;border:1px solid #d9e0e6;border-radius:5px;overflow:hidden;background:#f4f6f8}.builder-steps--three{grid-template-columns:repeat(3,1fr)}.builder-step{position:relative;padding:15px 12px 15px 42px;border-right:1px solid #d9e0e6;color:#536273;font:600 14px/1.2 Arial,sans-serif}.builder-step:last-child{border-right:0}.builder-step:before{position:absolute;left:13px;top:10px;width:23px;height:23px;border-radius:50%;background:#627487;color:#fff;text-align:center;line-height:23px;content:attr(data-step)}.builder-step.is-complete:before{content:'\2713';background:#2f7652}.builder-step.is-active{background:#102e50;color:#fff}.builder-step.is-active:before{background:#fff;color:#102e50}
.ring-review__layout{display:grid;grid-template-columns:minmax(300px,1fr) minmax(320px,1fr);gap:34px}.ring-review__hero{min-height:390px;padding:20px;border:1px solid #e2e7eb;border-radius:6px;display:flex;align-items:center;justify-content:center}.ring-review__hero img{display:block;width:100%;height:350px;object-fit:contain}.ring-review__name{margin:0 0 8px;font:600 24px/1.3 Arial,sans-serif;color:#102e50}.ring-review__sku{color:#697887}.ring-review__price{margin:18px 0;font:700 28px/1 Arial,sans-serif;color:#102e50}
.ring-review__parts{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:20px 0}.ring-part{padding:10px;border:1px solid #e2e7eb;border-radius:5px;text-align:center}.ring-part img{width:100%;height:90px;object-fit:contain}.ring-part strong{display:block;margin-top:6px;font-size:12px}.ring-review__facts{display:grid;grid-template-columns:1fr 1fr;margin:18px 0;border-top:1px solid #e2e7eb}.ring-review__fact{padding:11px 5px;border-bottom:1px solid #e2e7eb}.ring-review__fact span{display:block;color:#697887;font-size:12px;text-transform:uppercase}.ring-review__fact strong{display:block;margin-top:3px}.ring-review__cart{display:block;width:100%;padding:15px;border-radius:4px;background:#102e50;color:#fff!important;text-align:center;font:600 16px/1 Arial,sans-serif;text-decoration:none}.ring-review__note{margin:12px 0 0;color:#697887;font-size:13px;text-align:center}
@media(max-width:760px){.builder-steps{grid-template-columns:1fr 1fr}.ring-review__layout{grid-template-columns:1fr}.ring-review__parts{grid-template-columns:repeat(3,1fr)}.ring-review__hero{min-height:280px}.ring-review__hero img{height:260px}}
.ring-review__parts--center-only{grid-template-columns:120px}
</style>
<main class="ring-review">
 <h1>Review Your Complete Ring</h1>
 <?php if ($addoption === 'tothreestone') { ?><div class="builder-steps builder-steps--three" aria-label="Three-stone ring builder progress"><div class="builder-step is-complete" data-step="1">Setting Selected</div><div class="builder-step is-complete" data-step="2"><?php echo !empty($included_sides) ? 'Center Diamond Selected' : 'Center Diamond &amp; Matched Side Diamonds'; ?></div><div class="builder-step is-active" data-step="3" aria-current="step">Review Complete Ring</div></div><?php } else { ?><div class="builder-steps" aria-label="Ring builder progress"><div class="builder-step is-complete" data-step="1">Center Diamond</div><div class="builder-step is-complete" data-step="2">Setting Selected</div><div class="builder-step is-active" data-step="3" aria-current="step">Add to Cart</div></div><?php } ?>
 <div class="ring-review__layout">
  <div class="ring-review__hero"><img src="<?php echo htmlspecialchars($ringImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($ringName, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo config_item('base_url'); ?>img/page_img/no_image.jpg';"></div>
  <section>
   <h2 class="ring-review__name"><?php echo htmlspecialchars($ringName, ENT_QUOTES, 'UTF-8'); ?></h2><div class="ring-review__sku">Setting: <?php echo htmlspecialchars((string)$stockno, ENT_QUOTES, 'UTF-8'); ?></div><div class="ring-review__price">Total: $<?php echo number_format($totalprice, 2); ?></div>
   <?php if (!empty($three_stone_quality)) { ?><p class="ring-review__note">Setting quality: <?php echo htmlspecialchars($three_stone_quality, ENT_QUOTES, 'UTF-8'); ?><?php echo $three_stone_quality === 'VS1-VS2 (F-G)' ? ' (+$800)' : ''; ?></p><?php } ?>
   <div class="ring-review__parts<?php echo !empty($included_sides) ? ' ring-review__parts--center-only' : ''; ?>">
     <div class="ring-part"><img src="<?php echo htmlspecialchars($centerImage, ENT_QUOTES, 'UTF-8'); ?>" alt="Center diamond" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($shapeImageUrl($diamonddetails), ENT_QUOTES, 'UTF-8'); ?>';"><strong>Center Diamond</strong></div>
     <?php if ($addoption === 'tothreestone' && empty($included_sides)) { ?>
       <div class="ring-part"><img src="<?php echo htmlspecialchars($sideOneImage, ENT_QUOTES, 'UTF-8'); ?>" alt="First side diamond" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($shapeImageUrl($side1), ENT_QUOTES, 'UTF-8'); ?>';"><strong>Side Diamond 1</strong></div>
       <div class="ring-part"><img src="<?php echo htmlspecialchars($sideTwoImage, ENT_QUOTES, 'UTF-8'); ?>" alt="Second side diamond" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($shapeImageUrl($side2), ENT_QUOTES, 'UTF-8'); ?>';"><strong>Side Diamond 2</strong></div>
     <?php } ?>
   </div>
   <div class="ring-review__facts"><div class="ring-review__fact"><span>Metal</span><strong><?php echo htmlspecialchars((string)($metaltype ?: '14K'), ENT_QUOTES, 'UTF-8'); ?></strong></div><div class="ring-review__fact"><span>Ring Size</span><strong><?php echo htmlspecialchars((string)($dsize ?: '7'), ENT_QUOTES, 'UTF-8'); ?></strong></div><div class="ring-review__fact"><span>Center Carat</span><strong><?php echo htmlspecialchars(isset($diamonddetails['carat']) ? (string)$diamonddetails['carat'] : '—', ENT_QUOTES, 'UTF-8'); ?></strong></div><div class="ring-review__fact"><span>Style</span><strong><?php echo htmlspecialchars(isset($ringdetails['style']) ? (string)$ringdetails['style'] : 'Three Stone', ENT_QUOTES, 'UTF-8'); ?></strong></div></div>
   <?php if (!empty($included_sides)) { ?>
     <div class="ring-review__facts" aria-label="Diamond details">
       <div class="ring-review__fact"><span>Center diamond</span><strong><?php echo htmlspecialchars((string)$lotno, ENT_QUOTES, 'UTF-8'); ?></strong></div>
       <div class="ring-review__fact"><span>Center shape</span><strong><?php echo htmlspecialchars($centerShape, ENT_QUOTES, 'UTF-8'); ?></strong></div>
       <div class="ring-review__fact"><span>Center color / clarity</span><strong><?php echo htmlspecialchars((string)(isset($diamonddetails['color']) ? $diamonddetails['color'] : 'N/A') . ' / ' . (string)(isset($diamonddetails['clarity']) ? $diamonddetails['clarity'] : 'N/A'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
       <div class="ring-review__fact"><span>Center cut / report</span><strong><?php echo htmlspecialchars($centerCut . ' / ' . (isset($diamonddetails['Cert']) ? (string)$diamonddetails['Cert'] : 'N/A'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
       <div class="ring-review__fact"><span>Included side stones</span><strong><?php echo (int)$included_sides['display_count']; ?></strong></div>
       <div class="ring-review__fact"><span>Total diamond weight in setting</span><strong><?php echo htmlspecialchars($included_sides['total_label'], ENT_QUOTES, 'UTF-8'); ?> ct</strong></div>
     </div>
   <?php } ?>
   <a class="ring-review__cart" href="#" onclick='addtocart(<?php echo implode(',', array_map('json_encode', $cartArgs)); ?>);return false;'>Add Complete Ring to Cart</a><p class="ring-review__note"><?php echo !empty($included_sides) ? 'The setting already includes its side diamonds; only the center diamond is added separately.' : 'The setting, center diamond and both side diamonds will be added together.'; ?></p>
  </section>
 </div>
</main>
