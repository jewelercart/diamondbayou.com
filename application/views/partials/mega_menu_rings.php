<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Rings mega-menu — links from application/config/mega_menu.php
 */
$CI =& get_instance();
$CI->load->helper(array('url', 'menu'));
$CI->config->load('mega_menu', true);
$mm = $CI->config->item('mega_menu', 'mega_menu');
$rings = (!empty($mm['rings']) && is_array($mm['rings'])) ? $mm['rings'] : array();
$rings_url = !empty($rings['url']) ? base_url($rings['url']) : base_url('shop/rings');
$h3 = 'style="font-size:14px;    font-weight:bold;    line-height: 20px;    margin-bottom: 10px;margin-top:10px;    text-transform: uppercase;"';

$cols = !empty($rings['columns']) ? $rings['columns'] : array();
$style_items = isset($cols['Shop by Style']) ? $cols['Shop by Style'] : array();
$shape_items = isset($cols['Shop by Shape']) ? $cols['Shop by Shape'] : array();
$collection_items = isset($cols['Shop by Collection']) ? $cols['Shop by Collection'] : array();
$metal_items = isset($cols['Shop by Metal']) ? $cols['Shop by Metal'] : array();
$shop_all_items = isset($cols['Shop All']) ? $cols['Shop All'] : array();
?>
<li class="drodwon-list"> <a href="<?php echo htmlspecialchars($rings_url, ENT_QUOTES, 'UTF-8'); ?>"><span class="text">Rings <i class="bi bi-chevron-down"></i></span></a>
					<div class="mega-menu">

  <!-- LEFT CONTENT -->
  <div class="mega-left">
     <div class="mm-cards">
          <ul class="list-m">
            <li>  <h3 <?php echo $h3; ?>>Shop by Style</h3></li>
          </ul>
          <ul class="list-m" style="column-count:2">
<?php foreach ($style_items as $item) {
    $href = !empty($item['url']) ? base_url($item['url']) : $rings_url;
    $label = isset($item['label']) ? $item['label'] : '';
?>
            <li> <a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"> <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span> </a> </li>
<?php } ?>
          </ul>
          <ul class="list-m">
            <li>  <h3 <?php echo $h3; ?>>Shop by Shape</h3></li>
          </ul>
          <ul class="list-m" style="column-count:2">
<?php foreach ($shape_items as $item) {
    $href = !empty($item['url']) ? base_url($item['url']) : $rings_url;
    $label = isset($item['label']) ? $item['label'] : '';
?>
            <li> <a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"> <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span> </a> </li>
<?php } ?>
          </ul>
        </div>

        <div class="mm-cards">
          <ul class="list-m">
            <li>  <h3 <?php echo $h3; ?>>Shop by Collection</h3></li>
<?php foreach ($collection_items as $item) {
    $href = !empty($item['url']) ? base_url($item['url']) : $rings_url;
    $label = isset($item['label']) ? $item['label'] : '';
?>
            <li> <a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"> <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span> </a> </li>
<?php } ?>
          </ul>
          <ul class="list-m">
            <li>  <h3 <?php echo $h3; ?>>Shop by Metal</h3></li>
<?php foreach ($metal_items as $item) {
    $href = !empty($item['url']) ? base_url($item['url']) : $rings_url;
    $label = isset($item['label']) ? $item['label'] : '';
?>
            <li> <a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"> <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span> </a> </li>
<?php } ?>
          </ul>
          <ul class="list-m">
            <li>  <h3 <?php echo $h3; ?>>Shop All</h3></li>
<?php foreach ($shop_all_items as $item) {
    $href = !empty($item['url']) ? base_url($item['url']) : $rings_url;
    $label = isset($item['label']) ? $item['label'] : '';
?>
            <li> <a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"> <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span> </a> </li>
<?php } ?>
          </ul>
        </div>

  </div>

  <!-- RIGHT IMAGES -->
  <div class="mega-right">
    <div class="mm-cards">
          <img src="https://www.diamondbayou.com/images/women.jpeg" class="mega-right-thumb" alt="Women">
          <p class="fw-semibold small">Women</p>
        </div>
        <div class="mm-cards">
          <img src="https://www.diamondbayou.com/images/men.jpeg" class="mega-right-thumb" alt="Men">
          <p class="fw-semibold small">Men</p>
        </div>
  </div>

</div>
    </li>
