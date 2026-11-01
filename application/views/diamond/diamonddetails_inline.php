<?php defined('BASEPATH') OR exit('No direct script access allowed');
$diamond = is_array($details) ? $details : array();
$shapeCodes = array('B'=>'Round','PR'=>'Princess','R'=>'Radiant','E'=>'Emerald','AS'=>'Asscher','O'=>'Oval','M'=>'Marquise','P'=>'Pear','H'=>'Heart','C'=>'Cushion');
$rawShape = isset($diamond['shape']) ? trim((string)$diamond['shape']) : '';
$shape = isset($shapeCodes[$rawShape]) ? $shapeCodes[$rawShape] : ucfirst(strtolower($rawShape));
$carat = isset($diamond['carat']) ? (float)$diamond['carat'] : 0;
$price = isset($diamond['price']) && (float)$diamond['price'] > 0 ? (float)$diamond['price'] : ((isset($diamond['pricepercrt']) ? (float)$diamond['pricepercrt'] : 0) * $carat);
$cutGrade = isset($diamond['cut']) ? trim((string)$diamond['cut']) : '';
if (preg_match('/^(?:N\\/A|NA|NONE|NULL|0|-)$/i', $cutGrade)) $cutGrade = '';
$isGiaFancy = strtoupper(trim(isset($diamond['Cert']) ? (string)$diamond['Cert'] : '')) === 'GIA' && $shape !== 'Round';
$cutDisplay = $cutGrade !== '' ? htmlspecialchars($cutGrade, ENT_QUOTES, 'UTF-8') : 'N/A';
$shapeImages = array('Round','Princess','Cushion','Radiant','Emerald','Pear','Oval','Asscher','Heart','Marquise');
$fallback = config_item('base_url').'images/shapes_images/'.(in_array($shape, $shapeImages, true) ? strtolower($shape) : 'round').'.jpg';
$sourceImage = '';
foreach (array('image_url','actual_image','image') as $imageKey) {
    if (!empty($diamond[$imageKey])) { $sourceImage = trim((string)$diamond[$imageKey]); break; }
}
$image = $fallback;
if ($sourceImage !== '') {
    if (preg_match('#^https?://#i', $sourceImage)) $image = $sourceImage;
    elseif (strpos($sourceImage, '//') === 0) $image = 'https:'.$sourceImage;
    elseif (strpos($sourceImage, '/') === 0) $image = rtrim(config_item('base_url'), '/').$sourceImage;
    elseif (preg_match('#^[a-z0-9.-]+\.[a-z]{2,}/#i', $sourceImage)) $image = 'https://'.$sourceImage;
}
$missingSpecs = false;
foreach (array('cut','color','Depth','TablePercent','Polish','Sym','Flour') as $spec) {
    if (!isset($diamond[$spec]) || trim((string)$diamond[$spec]) === '') $missingSpecs = true;
}
function inline_diamond_value($diamond, $key, $suffix = '') {
    if (!isset($diamond[$key]) || trim((string)$diamond[$key]) === '') return '&mdash;';
    return htmlspecialchars((string)$diamond[$key], ENT_QUOTES, 'UTF-8').$suffix;
}
$nexturl = htmlspecialchars($nexturl, ENT_QUOTES, 'UTF-8');
?>
<style>
.inline-diamond-card{font:13px/1.4 Arial,Helvetica,sans-serif;color:#252525;background:#fcf5f5;border:1px solid #eadede;padding:14px;box-sizing:border-box}
.inline-diamond-card *{box-sizing:border-box}
.inline-diamond-card__heading{font-size:16px;font-weight:400;text-transform:uppercase;color:#333;margin:0 0 12px}
.inline-diamond-card__image{display:block;width:100%;max-width:230px;max-height:230px;object-fit:contain;margin:0 auto 14px;background:#fff}
.inline-diamond-card__toolbar{display:flex;justify-content:space-between;gap:6px;margin:0 0 13px}
.inline-diamond-card__button{display:inline-block;background:#171717;color:#fff!important;text-decoration:none!important;border:0;padding:8px 10px;font:bold 11px Arial,Helvetica,sans-serif;cursor:pointer;text-align:center}
.inline-diamond-card__button:hover{background:#a51f2c;color:#fff!important}
.inline-diamond-card__name{font-size:15px;font-weight:400;margin:0 0 9px}
.inline-diamond-card__price-row{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:12px 0}
.inline-diamond-card__price{font-size:19px;font-weight:700}
.inline-diamond-card__section{font-size:15px;margin:16px 0 6px;border-bottom:1px solid #b6aaa9;padding-bottom:5px}
.inline-diamond-card__specs{width:100%;border-collapse:collapse;font-size:12px}
.inline-diamond-card__specs td{border-bottom:1px solid #c8bebe;padding:5px 2px;vertical-align:top}
.inline-diamond-card__specs td:last-child{text-align:right;font-weight:600;overflow-wrap:anywhere}
.inline-diamond-card__certificate{display:block;margin:14px 0;text-align:center;color:#a51f2c;font-weight:600}
.inline-diamond-card__footer{display:flex;justify-content:flex-end;gap:6px;margin-top:15px}
.inline-diamond-card__note{font-size:11px;color:#625f5f;margin:8px 0 0}
</style>
<section class="inline-diamond-card" aria-live="polite">
    <h2 class="inline-diamond-card__heading">Diamond Detail</h2>
    <img class="inline-diamond-card__image" src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8'); ?>';" alt="<?php echo htmlspecialchars($shape, ENT_QUOTES, 'UTF-8'); ?> diamond">
    <div class="inline-diamond-card__toolbar"><button type="button" class="inline-diamond-card__button" id="three-stone-close-detail">&lsaquo; Close Details</button><a class="inline-diamond-card__button" href="<?php echo $nexturl; ?>">More Details &rsaquo;</a></div>
    <h3 class="inline-diamond-card__name"><?php echo number_format($carat, 2); ?> Carat <?php echo htmlspecialchars($shape, ENT_QUOTES, 'UTF-8'); ?> Diamond</h3>
    <div class="inline-diamond-card__price-row"><span class="inline-diamond-card__price">$<?php echo number_format($price, 0); ?></span><a class="inline-diamond-card__button" href="<?php echo $nexturl; ?>">Add This Diamond &rsaquo;</a></div>
    <h4 class="inline-diamond-card__section">Summary</h4>
    <?php if ($cutGrade === '') { ?><p class="inline-diamond-card__note"><?php echo $isGiaFancy ? 'GIA does not issue an overall cut grade for this shape; polish and symmetry are shown separately.' : 'The supplier has not provided an overall cut grade for this diamond.'; ?></p><?php } ?>
    <?php if ($missingSpecs) { ?><p class="inline-diamond-card__note">A dash means the supplier has not provided that specification for this diamond.</p><?php } ?>
    <table class="inline-diamond-card__specs"><tbody>
        <tr><td>Stock Number</td><td><?php echo inline_diamond_value($diamond, 'lot'); ?></td></tr>
        <tr><td>Retail Price</td><td>$<?php echo number_format($price, 0); ?></td></tr>
        <tr><td>Price Per Carat</td><td><?php echo isset($diamond['pricepercrt']) && is_numeric($diamond['pricepercrt']) ? '$'.number_format((float)$diamond['pricepercrt'], 0) : '&mdash;'; ?></td></tr>
        <tr><td>Carat Weight</td><td><?php echo number_format($carat, 2); ?></td></tr>
        <tr><td>Shape</td><td><?php echo htmlspecialchars($shape, ENT_QUOTES, 'UTF-8'); ?></td></tr>
        <tr><td>Cut</td><td><?php echo $cutDisplay; ?></td></tr>
        <tr><td>Color</td><td><?php echo inline_diamond_value($diamond, 'color'); ?></td></tr>
        <tr><td>Clarity</td><td><?php echo inline_diamond_value($diamond, 'clarity'); ?></td></tr>
        <tr><td>Depth</td><td><?php echo inline_diamond_value($diamond, 'Depth', '%'); ?></td></tr>
        <tr><td>Table</td><td><?php echo inline_diamond_value($diamond, 'TablePercent', '%'); ?></td></tr>
        <tr><td>Polish</td><td><?php echo inline_diamond_value($diamond, 'Polish'); ?></td></tr>
        <tr><td>Symmetry</td><td><?php echo inline_diamond_value($diamond, 'Sym'); ?></td></tr>
        <tr><td>Fluorescence</td><td><?php echo inline_diamond_value($diamond, 'Flour'); ?></td></tr>
        <tr><td>Measurements</td><td><?php echo inline_diamond_value($diamond, 'Meas'); ?></td></tr>
        <tr><td>Certificate</td><td><?php echo inline_diamond_value($diamond, 'Cert'); ?></td></tr>
    </tbody></table>
    <?php if (!empty($diamond['certimage'])) { ?><a class="inline-diamond-card__certificate" href="<?php echo htmlspecialchars($diamond['certimage'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View Diamond Grading Report</a><?php } ?>
    <div class="inline-diamond-card__footer"><a class="inline-diamond-card__button" href="<?php echo $nexturl; ?>">Add This Diamond &rsaquo;</a><a class="inline-diamond-card__button" href="<?php echo $nexturl; ?>">More Details &rsaquo;</a></div>
</section>
