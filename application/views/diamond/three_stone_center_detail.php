<?php defined('BASEPATH') OR exit('No direct script access allowed');
$stone = is_array($diamond) ? $diamond : array();
$shapeCodes = array('B'=>'Round','PR'=>'Princess','R'=>'Radiant','E'=>'Emerald','AS'=>'Asscher','O'=>'Oval','M'=>'Marquise','P'=>'Pear','H'=>'Heart','C'=>'Cushion');
$rawShape = isset($stone['shape']) ? trim((string) $stone['shape']) : '';
$shape = isset($shapeCodes[$rawShape]) ? $shapeCodes[$rawShape] : ucfirst(strtolower($rawShape));
$shapeImages = array('Round','Princess','Cushion','Radiant','Emerald','Pear','Oval','Asscher','Heart','Marquise');
$fallback = config_item('base_url').'images/shapes_images/'.(in_array($shape, $shapeImages, true) ? strtolower($shape) : 'round').'.jpg';
$sourceImage = '';
foreach (array('image_url','actual_image','image') as $imageKey) {
    if (!empty($stone[$imageKey])) { $sourceImage = trim((string) $stone[$imageKey]); break; }
}
$image = $fallback;
if ($sourceImage !== '') {
    if (preg_match('#^https?://#i', $sourceImage)) $image = $sourceImage;
    elseif (strpos($sourceImage, '//') === 0) $image = 'https:'.$sourceImage;
    elseif (strpos($sourceImage, '/') === 0) $image = rtrim(config_item('base_url'), '/').$sourceImage;
    elseif (preg_match('#^[a-z0-9.-]+\.[a-z]{2,}/#i', $sourceImage)) $image = 'https://'.$sourceImage;
}
$carat = isset($stone['carat']) ? (float) $stone['carat'] : 0;
$price = isset($stone['price']) ? (float) $stone['price'] : 0;
$cutGrade = isset($stone['cut']) ? trim((string)$stone['cut']) : '';
if (preg_match('/^(?:N\\/A|NA|NONE|NULL|0|-)$/i', $cutGrade)) $cutGrade = '';
$cutDisplay = $cutGrade !== '' ? $cutGrade : 'N/A';
$sideIndividualWeight = !empty($included_side_diamonds['supplier_individual_weight'])
    ? rtrim(rtrim(number_format((float) $included_side_diamonds['supplier_individual_weight'], 3, '.', ''), '0'), '.') . ' ct'
    : 'Not individually supplied';
$specs = array(
    'Stock Number' => 'lot', 'Carat Weight' => 'carat', 'Shape' => 'shape',
    'Cut' => 'cut', 'Color' => 'color', 'Clarity' => 'clarity',
    'Certificate' => 'Cert', 'Polish' => 'Polish', 'Symmetry' => 'Sym',
    'Fluorescence' => 'Flour', 'Depth' => 'Depth', 'Table' => 'TablePercent',
    'Measurements' => 'Meas'
);
?>
<style>
.ts-center{max-width:1140px;margin:40px auto 65px;padding:0 20px;color:#102e50;font:15px/1.5 Arial,Helvetica,sans-serif}
.ts-center *{box-sizing:border-box}
.ts-center h1{font-size:31px;line-height:1.2;color:#102e50;margin:0 0 8px;font-weight:700}
.ts-center__intro{color:#526272;margin:0 0 25px}
.ts-center__steps{display:grid;grid-template-columns:repeat(3,1fr);border:1px solid #d8e0e8;margin:0 0 26px}
.ts-center__steps span{padding:10px;border-right:1px solid #d8e0e8;background:#f4f7fa;color:#506172;font-weight:600}
.ts-center__steps span:last-child{border:0}
.ts-center__steps span:first-child{background:#102e50;color:#fff}
.ts-center__hero{display:grid;grid-template-columns:minmax(260px,42%) 1fr;gap:35px;align-items:start;background:#fbf5f5;border:1px solid #e8dede;padding:25px}
.ts-center__image{width:100%;max-height:420px;object-fit:contain;background:#fff;border:1px solid #eee}
.ts-center__image-note{font-size:12px;color:#687787;margin:7px 0 0}
.ts-center__eyebrow{text-transform:uppercase;letter-spacing:.08em;color:#a66c60;font-size:12px;font-weight:700;margin:0 0 8px}
.ts-center__hero h2{font-size:27px;color:#102e50;margin:0 0 12px;line-height:1.25}
.ts-center__description{color:#526272;margin:0 0 18px}
.ts-center__price{font-size:27px;font-weight:700;color:#102e50;margin:0 0 18px}
.ts-center__quick{width:100%;border-collapse:collapse;margin:0 0 23px}
.ts-center__quick th,.ts-center__quick td{padding:9px 7px;border-bottom:1px solid #d8dce0;text-align:left;vertical-align:top}
.ts-center__quick th{font-weight:600;color:#617185;width:35%}
.ts-center__buttons{display:flex;flex-wrap:wrap;gap:10px}
.ts-center__button{display:inline-block;padding:12px 18px;text-decoration:none!important;font-weight:700;border-radius:3px}
.ts-center__buttons a.ts-center__button,
.ts-center__buttons a.ts-center__button:visited,
.ts-center__buttons a.ts-center__button:hover,
.ts-center__buttons a.ts-center__button:focus{background:#102e50!important;color:#fff!important;text-shadow:none!important;opacity:1!important}
.ts-center__details{margin-top:34px}
.ts-center__details h2{font-size:23px;color:#102e50;margin:0 0 14px}
.ts-center__grid{display:grid;grid-template-columns:repeat(2,1fr);gap:0 28px}
.ts-center__spec{display:flex;justify-content:space-between;gap:12px;padding:10px 2px;border-bottom:1px solid #dce1e6}
.ts-center__spec span:first-child{color:#617185}
.ts-center__spec span:last-child{font-weight:600;text-align:right;overflow-wrap:anywhere}
.ts-center__note{font-size:13px;color:#687787;margin:12px 0}
.ts-center__report{padding:16px 4px;margin-top:8px;border-top:1px solid #dccdcd;color:#38485b}
.ts-center__report strong{display:block;margin-bottom:5px;color:#102e50}
.ts-center__included{margin:20px 0;padding:16px;border:1px solid #d8e0e8;background:#f4f7fa}
.ts-center__included h3{margin:0 0 12px;color:#102e50;font-size:17px}
.ts-center__side-table{width:100%;border-collapse:collapse;background:#fff}
.ts-center__side-table th,.ts-center__side-table td{width:50%;padding:8px 10px;border:1px solid #d8e0e8;text-align:left;vertical-align:top}
.ts-center__side-table th{color:#102e50;background:#e9eff5}
.ts-center__side-table td{font-size:13px;color:#526272}
.ts-center__side-weight{margin:12px 0 0;font-weight:700;color:#102e50}
.ts-center__side-note{margin:5px 0 0;font-size:12px;color:#617185}
.ts-center__next{margin:28px 0;padding:17px 20px;background:#f4f7fa;border-left:4px solid #102e50;color:#354b62}
.ts-center__next strong{color:#102e50}
.ts-center__hero{grid-template-columns:minmax(260px,34%) 1fr;gap:30px}
.ts-center__image{display:block;aspect-ratio:1;max-height:none;object-fit:contain}
.ts-center__hero h2{font-weight:500;color:#151515}
.ts-center__eyebrow{color:#a51f2c}
.ts-center__quick{margin-bottom:20px}
.ts-center__button{background:#102e50;min-width:255px;text-align:center}
.ts-center__button--change{min-width:0}
@media(max-width:750px){.ts-center__hero,.ts-center__grid{grid-template-columns:1fr}.ts-center__steps{grid-template-columns:repeat(2,1fr)}.ts-center h1{font-size:25px}}
</style>
<section class="ts-center">
    <h1>Center Diamond Details</h1>
    <p class="ts-center__intro"><?php echo !empty($included_side_diamonds) ? 'Review your center diamond. The ' . (int)$included_side_diamonds['display_count'] . ' side stones are already included in your selected setting.' : 'Review your center diamond, then choose a matching side-diamond pair for your three-stone ring.'; ?></p>
    <div class="ts-center__steps" aria-label="Three-stone ring builder progress"><span>1. Choose a Setting</span><span>2. Choose a Diamond</span><span>3. <?php echo !empty($included_side_diamonds) ? 'Review Ring' : 'Choose Side Stones'; ?></span></div>
    <?php if (!empty($pair_error)) { ?><p class="ts-center__next" role="alert"><?php echo htmlspecialchars($pair_error, ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
    <div class="ts-center__hero">
        <div><img class="ts-center__image" src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8'); ?>';" alt="<?php echo htmlspecialchars($shape, ENT_QUOTES, 'UTF-8'); ?> diamond"><p class="ts-center__image-note"><?php echo $image === $fallback ? 'Shape illustration; an image of this individual diamond was not supplied.' : 'Image supplied for this diamond. If unavailable, a shape illustration is shown.'; ?></p><div class="ts-center__report"><strong>Diamond Grading Report</strong><?php echo !empty($stone['Cert']) ? 'Report: '.htmlspecialchars((string) $stone['Cert'], ENT_QUOTES, 'UTF-8').'. ' : ''; ?>The available grading details are listed below.<?php if (!empty($stone['certimage'])) { ?> <a href="<?php echo htmlspecialchars((string) $stone['certimage'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">View report</a><?php } ?></div></div>
        <div>
            <p class="ts-center__eyebrow">Selected Center Diamond</p>
            <h2><?php echo number_format($carat, 2); ?>-Carat <?php echo htmlspecialchars($shape, ENT_QUOTES, 'UTF-8'); ?> Diamond</h2>
            <p class="ts-center__description"><?php echo number_format($carat, 2); ?>-carat <?php echo htmlspecialchars(strtolower($shape), ENT_QUOTES, 'UTF-8'); ?> diamond<?php echo !empty($stone['Cert']) ? ' with a '.htmlspecialchars((string) $stone['Cert'], ENT_QUOTES, 'UTF-8').' grading report' : ''; ?>. <?php echo !empty($included_side_diamonds) ? 'The ' . (int)$included_side_diamonds['display_count'] . ' side stones come with the setting; select this center stone to review the complete ring.' : 'Select it to compare and choose matching side-diamond pairs.'; ?></p>
            <p class="ts-center__eyebrow">SKU #<?php echo htmlspecialchars(isset($stone['lot']) ? (string) $stone['lot'] : '', ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="ts-center__price">$<?php echo number_format($price, 2); ?></p>
            <table class="ts-center__quick"><tbody>
                <tr><th>Measurements</th><td><?php echo !empty($stone['Meas']) ? htmlspecialchars((string) $stone['Meas'], ENT_QUOTES, 'UTF-8') : 'Not provided'; ?></td></tr>
                <tr><th>Report</th><td><?php echo !empty($stone['Cert']) ? htmlspecialchars((string) $stone['Cert'], ENT_QUOTES, 'UTF-8') : 'Not provided'; ?></td></tr>
                <tr><th>Carat</th><td><?php echo number_format($carat, 3); ?></td></tr>
                <tr><th>Shape</th><td><?php echo htmlspecialchars($shape, ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><th>Color</th><td><?php echo !empty($stone['color']) ? htmlspecialchars((string) $stone['color'], ENT_QUOTES, 'UTF-8') : 'Not provided'; ?></td></tr>
                <tr><th>Clarity</th><td><?php echo !empty($stone['clarity']) ? htmlspecialchars((string) $stone['clarity'], ENT_QUOTES, 'UTF-8') : 'Not provided'; ?></td></tr>
                <tr><th>Cut</th><td><?php echo htmlspecialchars($cutDisplay, ENT_QUOTES, 'UTF-8'); ?></td></tr>
            </tbody></table>
            <?php if (!empty($included_side_diamonds) && (int)$included_side_diamonds['count'] === 2) { ?>
            <section class="ts-center__included" aria-label="Side diamonds included with setting">
                <h3>Two Side Diamonds Included With This Ring</h3>
                <table class="ts-center__side-table" aria-label="Included side diamond details">
                    <thead><tr><th scope="col">Side Diamond 1</th><th scope="col">Side Diamond 2</th></tr></thead>
                    <tbody><tr><td>Diamond included with setting</td><td>Diamond included with setting</td></tr>
                    <tr><td>Carat weight: <?php echo htmlspecialchars($sideIndividualWeight, ENT_QUOTES, 'UTF-8'); ?></td><td>Carat weight: <?php echo htmlspecialchars($sideIndividualWeight, ENT_QUOTES, 'UTF-8'); ?></td></tr></tbody>
                </table>
                <p class="ts-center__side-weight">Total diamond weight: <?php echo $included_side_diamonds['total_label']; ?> ct</p>
            </section>
            <?php } ?>
            <div class="ts-center__buttons"><?php if (empty($included_side_diamonds) || !empty($center_compatible)) { ?><a class="ts-center__button" href="<?php echo htmlspecialchars($side_stone_url, ENT_QUOTES, 'UTF-8'); ?>">Select This Diamond</a><?php } ?><a class="ts-center__button ts-center__button--change" href="<?php echo htmlspecialchars($back_to_diamonds_url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo !empty($included_side_diamonds) && empty($center_compatible) ? 'Find a Compatible Center Diamond' : 'Change Diamond'; ?></a></div>
        </div>
    </div>
    <div class="ts-center__next"><strong>Next:</strong> <?php echo !empty($included_side_diamonds) ? 'review the complete ring with its included side diamonds, then add it to your cart.' : 'choose a matching pair of side diamonds, review the complete ring, then add it to your cart.'; ?></div>
    <div class="ts-center__details"><h2>Diamond Details</h2><div class="ts-center__grid">
        <?php foreach ($specs as $label => $key) { $value = isset($stone[$key]) ? trim((string) $stone[$key]) : ''; if ($key === 'shape') $value = $shape; if ($key === 'carat') $value = number_format($carat, 3); if ($key === 'cut') $value = $cutDisplay; ?>
            <div class="ts-center__spec"><span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span><span><?php echo $value !== '' ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8').(in_array($key, array('Depth','TablePercent'), true) ? '%' : '') : 'Not provided'; ?></span></div>
        <?php } ?>
    </div><p class="ts-center__note">Details marked “Not provided” are absent from the diamond supplier record; no grading values have been estimated.</p></div>
</section>
