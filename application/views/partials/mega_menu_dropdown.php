<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Generic mega-menu renderer from config/mega_menu.php
 * Required: $mm_key  e.g. 'rings', 'necklaces', 'clearance'
 */
if (empty($mm_key)) {
    return;
}

$CI =& get_instance();
$CI->load->helper(array('url', 'menu'));
$CI->config->load('mega_menu', true);
$mm_all = $CI->config->item('mega_menu', 'mega_menu');
$menu = (!empty($mm_all[$mm_key]) && is_array($mm_all[$mm_key])) ? $mm_all[$mm_key] : null;
if (!$menu) {
    return;
}

$label   = isset($menu['label']) ? $menu['label'] : ucfirst($mm_key);
$top_url = !empty($menu['url']) ? base_url($menu['url']) : base_url('shop/' . $mm_key);
$columns = !empty($menu['columns']) ? $menu['columns'] : array();
$cards   = !empty($menu['cards']) ? $menu['cards'] : array(array_keys($columns));
$two_col = !empty($menu['two_col']) ? $menu['two_col'] : array();
$promo   = !empty($menu['promo']) ? $menu['promo'] : array();
$left3   = !empty($menu['mega_left_3']);
$left4   = !empty($menu['mega_left_4']);
$layout  = !empty($menu['layout']) ? $menu['layout'] : '';
$h3 = 'style="font-size:14px; font-weight:bold; line-height:20px; margin-bottom:10px; margin-top:10px; text-transform:uppercase;"';

if (!function_exists('mm_render_item')) {
    function mm_render_item($item)
    {
        $label = isset($item['label']) ? $item['label'] : '';
        $note  = isset($item['note']) ? $item['note'] : '';
        $icon  = isset($item['icon']) ? $item['icon'] : '';
        $text_only = !empty($item['text_only']);
        if ($text_only) {
            echo '            <li style="white-space:normal!important;max-width:340px;line-height:1.45!important;padding:6px 0!important;">'
                . '<span style="font-size:13px;color:#444;white-space:normal;">'
                . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
                . '</span></li>' . "\n";
            return;
        }
        // base_url() naively prepends this site's domain even to a full
        // http(s):// URL - pass absolute links (e.g. external builder tools
        // that only exist on the live production domain) through as-is.
        if (!empty($item['url']) && preg_match('#^https?://#i', $item['url'])) {
            $href = $item['url'];
        } else {
            $href = !empty($item['url']) ? base_url($item['url']) : '#';
        }
        $note_html = '';
        if ($note !== '') {
            $note_html = '<br><small style="color:#888;font-size:11px;font-weight:400;">'
                . htmlspecialchars($note, ENT_QUOTES, 'UTF-8') . '</small>';
        }
        $li_style = $note !== ''
            ? ' style="white-space:normal!important;max-width:380px;"'
            : '';
        $a_style = $note !== '' ? ' style="white-space:normal!important;"' : '';
        $icon_html = $icon !== '' && function_exists('diamond_menu_icon') ? diamond_menu_icon($icon) : '';
        echo '            <li' . $li_style . '> <a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"' . $a_style . '> ' . $icon_html . '<span>'
            . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
            . '</span>' . $note_html . ' </a> </li>' . "\n";
    }
}

if (!function_exists('mm_render_section')) {
    function mm_render_section($title, $items, $two_col, $h3)
    {
        $is_two = in_array($title, $two_col, true);
        echo '          <ul class="list-m">' . "\n";
        echo '            <li>  <h3 ' . $h3 . '>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h3></li>' . "\n";
        if (!$is_two) {
            foreach ($items as $item) {
                mm_render_item($item);
            }
            echo '          </ul>' . "\n";
            return;
        }
        echo '          </ul>' . "\n";
        echo '          <ul class="list-m" style="column-count:2;column-gap:28px;">' . "\n";
        foreach ($items as $item) {
            mm_render_item($item);
        }
        echo '          </ul>' . "\n";
    }
}
?>
<?php $mm_no_click = in_array($mm_key, array('shop-by-style', 'diamonds', 'our-collections'), true); ?>
<li class="drodwon-list mega-menu-<?php echo htmlspecialchars($mm_key, ENT_QUOTES, 'UTF-8'); ?>"> <a href="<?php echo $mm_no_click ? '#' : htmlspecialchars($top_url, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $mm_no_click ? ' onclick="return false;"' : ''; ?>><span class="text"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?> <i class="bi bi-chevron-down"></i></span></a>
					<div class="mega-menu">

<?php if ($layout === 'clearance') {
    $shop_items = isset($columns['Shop Clearance']) ? $columns['Shop Clearance'] : array();
    $rule_items = isset($columns['Clearance Rule']) ? $columns['Clearance Rule'] : array();
    $all_items  = isset($columns['Shop All']) ? $columns['Shop All'] : array();
?>
  <div class="mega-left" style="display:block!important;">
     <div class="mm-cards" style="max-width:100%!important;">
          <ul class="list-m">
            <li>  <h3 <?php echo $h3; ?>>Shop Clearance</h3></li>
          </ul>
          <ul class="list-m" style="column-count:2;column-gap:36px;">
<?php foreach ($shop_items as $item) { mm_render_item($item); } ?>
          </ul>
          <div style="display:flex;gap:48px;align-items:flex-start;margin-top:18px;flex-wrap:wrap;">
            <div style="flex:1;min-width:240px;max-width:360px;">
              <ul class="list-m">
                <li>  <h3 <?php echo $h3; ?>>Clearance Rule</h3></li>
<?php foreach ($rule_items as $item) { mm_render_item($item); } ?>
              </ul>
            </div>
            <div style="flex:1;min-width:240px;max-width:360px;">
              <ul class="list-m">
                <li>  <h3 <?php echo $h3; ?>>Shop All</h3></li>
<?php foreach ($all_items as $item) { mm_render_item($item); } ?>
              </ul>
            </div>
          </div>
        </div>
  </div>
<?php } else { ?>
  <div class="mega-left<?php echo $left3 ? ' mega-left-3' : ''; ?><?php echo $left4 ? ' mega-left-4' : ''; ?>">
<?php foreach ($cards as $card_titles) { ?>
        <div class="mm-cards">
<?php
    foreach ($card_titles as $title) {
        if (empty($columns[$title])) {
            continue;
        }
        mm_render_section($title, $columns[$title], $two_col, $h3);
    }
?>
        </div>
<?php } ?>
  </div>
<?php } ?>

<?php if (!empty($promo)) { ?>
  <div class="mega-right">
<?php foreach ($promo as $p) {
    $img = isset($p['img']) ? $p['img'] : '';
    $cap = isset($p['cap']) ? $p['cap'] : '';
    $img_src = preg_match('#^(?:https?:)?//#i', $img) ? $img : base_url(ltrim($img, '/'));
    $promo_url = isset($p['url']) ? $p['url'] : '';
    if ($promo_url !== '' && !preg_match('#^(?:https?:)?//#i', $promo_url)) {
        $promo_url = base_url(ltrim($promo_url, '/'));
    }
?>
    <div class="mm-cards">
<?php if ($promo_url !== '') { ?>
      <a href="<?php echo htmlspecialchars($promo_url, ENT_QUOTES, 'UTF-8'); ?>">
<?php } ?>
          <img src="<?php echo htmlspecialchars($img_src, ENT_QUOTES, 'UTF-8'); ?>" class="mega-right-thumb" alt="<?php echo htmlspecialchars($cap, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
          <p class="fw-semibold small"><?php echo htmlspecialchars($cap, ENT_QUOTES, 'UTF-8'); ?></p>
<?php if ($promo_url !== '') { ?>
      </a>
<?php } ?>
        </div>
<?php } ?>
  </div>
<?php } ?>

</div>
    </li>
