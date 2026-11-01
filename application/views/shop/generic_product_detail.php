<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Shared shop product detail layout for Richard Cannon, Stuller, Diamonds
 * and Lab Jewelry. Keep source-specific specifications and media dynamic.
 */
$p = isset($product) ? $product : array();
$placeholder = base_url('product-image-unavailable.svg');
$title = !empty($p['name']) ? $p['name'] : 'Diamond Bayou';
$gallery = !empty($p['gallery']) ? array_slice(array_values(array_unique($p['gallery'])), 0, 3) : array();
$main_img = !empty($p['image']) ? $p['image'] : (!empty($gallery) ? $gallery[0] : $placeholder);
if (empty($gallery)) { $gallery = array($main_img); }
$video = !empty($p['video']) ? trim((string) $p['video']) : '';
$video_is_embed = $video !== '' && preg_match('#(?:youtube\.com|youtu\.be|vimeo\.com)#i', $video);
$video_embed = $video;
if (preg_match('#youtu\.be/([^?&/]+)#i', $video, $m)) { $video_embed = 'https://www.youtube.com/embed/' . $m[1]; }
if (preg_match('#youtube\.com/watch\?v=([^&]+)#i', $video, $m)) { $video_embed = 'https://www.youtube.com/embed/' . $m[1]; }
if (preg_match('#vimeo\.com/(?:video/)?([0-9]+)#i', $video, $m)) { $video_embed = 'https://player.vimeo.com/video/' . $m[1]; }
if ($video_is_embed) {
    $video_separator = strpos($video_embed, '?') === false ? '?' : '&';
    if (preg_match('#(?:youtube\.com|youtu\.be)#i', $video_embed)) {
        $video_embed .= $video_separator . 'autoplay=1&mute=1&loop=1';
    } elseif (preg_match('#vimeo\.com#i', $video_embed)) {
        $video_embed .= $video_separator . 'autoplay=1&muted=1&loop=1';
    }
}
$price_raw = isset($p['price']) ? preg_replace('/[^0-9.]/', '', (string) $p['price']) : '';
$price_num = ($price_raw !== '' && is_numeric($price_raw)) ? (float) $price_raw : 0;
$site_email = defined('SITE_EMAIL') ? SITE_EMAIL : 'orders@godstonediamonds.com';
$site_phone = defined('CONTACT_NO') ? CONTACT_NO : '+1 404 442 4876';
$site_phone_tel = preg_replace('/[^0-9+]/', '', $site_phone);
$specs = !empty($p['detail_specs']) ? $p['detail_specs'] : array();
$detail_category = !empty($p['detail_category']) ? $p['detail_category'] : 'rings';
$detail_category_label = ucwords(str_replace('-', ' ', $detail_category));
$builder_mode = isset($builder_mode) ? $builder_mode : '';
$builder_mounting = isset($builder_mounting) ? $builder_mounting : false;
$builder_finger_sizes = isset($builder_finger_sizes) ? $builder_finger_sizes : array();
$builder_default_size = isset($builder_default_size) ? $builder_default_size : '7';
$builder_color_variants = isset($builder_color_variants) ? $builder_color_variants : array();
$builder_selected_color = isset($builder_selected_color) ? $builder_selected_color : '';
$builder_color_videos = isset($builder_color_videos) ? $builder_color_videos : array();
$shipping_notice = '';
$shipping_notice_detail = '';
if (in_array($source, array('overnight', 'richard_cannon', 'lab'), true)) {
    $store_tz = new DateTimeZone('America/New_York');
    $delivery_start = new DateTime('today', $store_tz);
    $delivery_end = new DateTime('today', $store_tz);
    $delivery_start->modify('+21 days');
    $delivery_end->modify('+28 days');
    $delivery_range = $delivery_start->format('F') === $delivery_end->format('F')
        ? $delivery_start->format('F j') . '-' . $delivery_end->format('j')
        : $delivery_start->format('F j') . '-' . $delivery_end->format('F j');
    $shipping_notice = 'Order by 5 PM EST Today for Estimated Delivery ' . $delivery_range . '.';
    $shipping_notice_detail = 'Each piece is exclusively made to order.';
}
?>
<style>
.upd-wrap { --ink:#0D1627; --muted:rgba(8, 9, 8, 0.62); --line:rgba(13, 22, 39, 0.14); padding: 28px clamp(16px,3vw,28px) 60px; max-width: 1440px; margin: 0 auto; }
.upd-back { display:inline-block; margin-bottom: 18px; font-size: 13px; color: var(--muted); text-decoration:none; }
.upd-back:hover { color: var(--ink); }
.upd-grid { display:grid; grid-template-columns: minmax(0,2fr) minmax(300px,1fr); gap: 36px; align-items:start; }
@media (max-width: 820px) { .upd-grid { grid-template-columns: 1fr; } }
.upd-media-grid { display:grid; grid-template-columns:minmax(0,4fr) minmax(110px,1fr); grid-template-rows:repeat(3,minmax(0,1fr)) auto; gap:12px; }
.upd-main-img, .upd-main-video { grid-column:1; grid-row:1 / span 3; width:100%; height:520px; object-fit:contain; border:1px solid var(--line); background:#fff; }
.upd-main-img { cursor:zoom-in; }
.upd-media-thumb { grid-column:2; width:100%; height:100%; min-height:0; object-fit:contain; border:1px solid var(--line); background:#fff; cursor:zoom-in; }
.upd-video-links { grid-column:1; grid-row:4; display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:8px; }
.upd-video-link { display:flex; align-items:center; justify-content:center; gap:7px; min-height:46px; padding:9px 7px; border:1px solid var(--ink); background:#fff; color:var(--ink); font-size:12px; font-weight:700; cursor:pointer; }
.upd-video-link:hover, .upd-video-link.is-active { background:var(--ink); color:#fff; }
.upd-video-play { font-size:15px; line-height:1; }
@media (max-width:820px) { .upd-media-grid { grid-template-columns:repeat(2,minmax(0,1fr)); grid-template-rows:auto; } .upd-main-img, .upd-main-video { grid-column:1 / -1; grid-row:auto; height:380px; } .upd-media-thumb { grid-column:auto; height:180px; } .upd-video-links { grid-column:1 / -1; grid-row:auto; } }
.upd-title { font-size:24px; font-weight:600; color:var(--ink); margin:0 0 6px; }
.upd-category { color:var(--muted); font-size:13px; letter-spacing:.05em; text-transform:uppercase; margin-bottom:10px; }
.upd-sku { color:var(--muted); font-size:13px; margin:0 0 18px; }
.upd-source { display:inline-block; font-size:11px; text-transform:uppercase; letter-spacing:.04em; color:var(--muted); border:1px solid var(--line); padding:3px 8px; margin-bottom:12px; }
.upd-price { font-family: var(--font-family); font-size:28px; font-weight:700; color:var(--ink); margin-bottom: 20px; }
.upd-price small { display:block; font-size:12px; font-weight:500; color:var(--muted); }
.upd-shipping { margin:-8px 0 20px; padding:10px 12px; border-left:3px solid var(--ink); background:#f7f9fb; color:var(--ink); font-size:13px; }
.upd-metal-picker { margin:16px 0; }
.upd-metal-picker label { display:block; margin-bottom:6px; color:var(--ink); font-size:12px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
.upd-metal-picker select { width:100%; padding:12px 36px 12px 12px; border:1px solid rgba(13, 22, 39, 0.28); background:#fff; color:var(--ink); font-size:14px; }
.upd-specs { border-top:1px solid var(--line); margin: 10px 0 24px; }
.upd-specs .row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid var(--line); font-size:14px; gap: 16px; }
.upd-specs .row span:first-child { color:var(--muted); text-transform:uppercase; font-size:11px; letter-spacing:.03em; flex: 0 0 auto; }
.upd-specs .row span:last-child { text-align:right; }
.upd-contact { display:flex; gap:10px; margin:10px 0 18px; }
.upd-contact a { flex:1; text-align:center; padding:12px; border:1px solid var(--ink); text-decoration:none; font-size:13px; font-weight:600; color:var(--ink); }
.upd-contact a.primary { background:var(--ink); color:#fff; }
.upd-addcart { display:block; width:100%; padding:14px; border:0; background:#0D1627; color:#fff; text-align:center; text-decoration:none; font-size:14px; font-weight:700; letter-spacing:.02em; cursor:pointer; }
.upd-addcart:hover { background:#104F81; color:#fff; }
.upd-care { margin:24px 0 0; padding:0; list-style:none; color:rgba(8, 9, 8, 0.78); font-size:13px; }
.upd-care li { padding:10px 0; border-bottom:1px solid var(--line); }
.upd-care li::before { content:'✓'; color:#104F81; margin-right:10px; }
.upd-modal { display:none; position:fixed; inset:0; z-index:9999; background:rgba(13, 22, 39, 0.85); }
.upd-modal.is-open { display:flex; align-items:center; justify-content:center; }
.upd-modal img { max-width:90vw; max-height:90vh; object-fit:contain; }
.upd-modal-close { position:absolute; top:20px; right:30px; color:#fff; font-size:38px; line-height:1; font-weight:300; cursor:pointer; background:none; border:0; }
</style>

<script>
    window.addcartsubmit = function(pageURL){
        var form = document.getElementById('gpdForm1');
        if (form) {
            form.action = pageURL;
            form.submit();
        } else {
            window.location.href = pageURL;
        }
    }
    window.gpdOpenImageModal = function(src){
        var modal = document.getElementById('gpdImageModal');
        var img = document.getElementById('gpdModalImg');
        if (!modal || !img) { return; }
        img.src = src;
        modal.classList.add('is-open');
    }
    window.gpdCloseImageModal = function(){
        var modal = document.getElementById('gpdImageModal');
        if (modal) { modal.classList.remove('is-open'); }
    }
    window.gpdSelectMetal = function(select){
        var option = select.options[select.selectedIndex];
        if (!option) { return; }
        var price = parseFloat(option.getAttribute('data-price') || '0');
        var priceText = document.getElementById('gpdPriceValue');
        var skuText = document.getElementById('gpdSkuValue');
        var mainImg = document.getElementById('gpdMainImg');
        var form = document.getElementById('gpdForm1');
        if (priceText) {
            priceText.textContent = price > 0 ? '$' + price.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}) : 'Price on request';
        }
        if (skuText) { skuText.textContent = option.getAttribute('data-sku') || ''; }
        if (mainImg && option.getAttribute('data-image')) { mainImg.src = option.getAttribute('data-image'); }
        if (form) {
            var values = {
                price: price.toFixed(2) + ',normal',
                main_price: price.toFixed(2),
                prid: option.getAttribute('data-id') || '',
                url: option.getAttribute('data-image') || '',
                prodname: option.getAttribute('data-name') || '',
                item_title: option.getAttribute('data-name') || '',
                item_url: option.getAttribute('data-url') || window.location.href
            };
            Object.keys(values).forEach(function(name){
                var input = form.querySelector('[name="' + name + '"]');
                if (input) { input.value = values[name]; }
            });
        }
    }
    window.gpdSelectBuilderMetal = function(select){
        var option = select.options[select.selectedIndex];
        var form = document.getElementById('gpdBuilderForm');
        var priceText = document.getElementById('gpdPriceValue');
        if (!option || !form) { return; }
        form.querySelector('[name="builder_metal"]').value = option.value;
        var price = parseFloat(option.getAttribute('data-price') || '0');
        var quality = document.getElementById('gpdBuilderQuality');
        if (quality && quality.value === 'vs1_vs2') { price += 800; }
        if (priceText) { priceText.textContent = '$' + price.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}); }
    }
    window.gpdSelectBuilderQuality = function(){
        var metal = document.getElementById('gpdBuilderMetal');
        if (metal) { window.gpdSelectBuilderMetal(metal); }
    }
    document.addEventListener('DOMContentLoaded', window.gpdSelectBuilderQuality);
    window.gpdSelectBuilderColor = function(select){
        var option = select.options[select.selectedIndex];
        if (!option || !option.value) { return; }
        window.location.href = option.value;
    }
    window.gpdPlayColorVideo = function(button){
        var url = button.getAttribute('data-video') || '';
        if (!url) { return; }
        var video = document.getElementById('gpdMainVideo');
        var source = document.getElementById('gpdMainVideoSource');
        if (video && source) {
            source.src = url;
            video.load();
            var playPromise = video.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(function(){});
            }
        }
        document.querySelectorAll('.upd-video-link').forEach(function(item){
            var active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        var color = button.getAttribute('data-color') || 'white';
        var hiddenColor = document.querySelector('#gpdBuilderForm [name="builder_color"]');
        if (hiddenColor) { hiddenColor.value = color; }
    }
</script>

<div class="upd-wrap">
  <nav aria-label="Breadcrumb" class="upd-back"><a href="<?php echo htmlspecialchars(SITE_URL, ENT_QUOTES, 'UTF-8'); ?>">Home</a> / <a href="<?php echo htmlspecialchars($back_url, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(isset($back_label) ? $back_label : $detail_category_label, ENT_QUOTES, 'UTF-8'); ?></a> / <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></nav>

  <form name="gpdForm1" id="gpdForm1" method="post" action="<?php echo htmlspecialchars(SITE_URL . 'jewelleries/addtoshoppingcart'); ?>" style="display:none;">
    <input type="hidden" name="price" value="<?php echo number_format($price_num, 2, '.', ''); ?>,normal">
    <input type="hidden" name="main_price" value="<?php echo number_format($price_num, 2, '.', ''); ?>">
    <input type="hidden" name="vender" value="<?php echo htmlspecialchars($source, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="vendors_name" value="<?php echo htmlspecialchars(isset($p['source_label']) ? $p['source_label'] : '', ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="vendor_number" value="">
    <input type="hidden" name="url" value="<?php echo htmlspecialchars($main_img, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="prodname" value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="prid" value="<?php echo isset($p['id']) ? (int) $p['id'] : 0; ?>">
    <input type="hidden" name="item_type" value="<?php echo htmlspecialchars($detail_category, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="txt_addoption" value="addjewelry">
    <input type="hidden" name="table_name" value="<?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="item_title" value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="item_url" value="<?php echo htmlspecialchars(current_url(), ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="product_type" value="<?php echo htmlspecialchars($detail_category_label, ENT_QUOTES, 'UTF-8'); ?>">
  </form>

  <div class="upd-grid">
    <div class="upd-media-grid">
      <?php if ($video !== '') { ?>
        <?php if ($video_is_embed) { ?>
          <iframe class="upd-main-video" id="gpdMainVideoFrame" src="<?php echo htmlspecialchars($video_embed, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?> video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
        <?php } else { ?>
          <video class="upd-main-video" id="gpdMainVideo" controls autoplay muted loop playsinline preload="metadata" poster="<?php echo htmlspecialchars($main_img, ENT_QUOTES, 'UTF-8'); ?>">
            <source id="gpdMainVideoSource" src="<?php echo htmlspecialchars($video, ENT_QUOTES, 'UTF-8'); ?>">
          </video>
        <?php } ?>
        <?php foreach ($gallery as $gurl) { ?>
          <img class="upd-media-thumb" src="<?php echo htmlspecialchars($gurl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" onclick="gpdOpenImageModal(this.src)" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';">
        <?php } ?>
        <?php if (!$video_is_embed && !empty($builder_color_videos)) {
          $video_labels = array('white' => 'White Gold', 'yellow' => 'Yellow Gold', 'rose' => 'Rose Gold');
        ?>
          <div class="upd-video-links" aria-label="Choose product color video">
            <?php foreach ($video_labels as $video_color => $video_label) {
              if (empty($builder_color_videos[$video_color])) continue;
              $video_active = ($builder_selected_color !== '' ? $builder_selected_color : 'white') === $video_color;
            ?>
              <button type="button" class="upd-video-link<?php echo $video_active ? ' is-active' : ''; ?>" data-color="<?php echo htmlspecialchars($video_color, ENT_QUOTES, 'UTF-8'); ?>" data-video="<?php echo htmlspecialchars($builder_color_videos[$video_color], ENT_QUOTES, 'UTF-8'); ?>" aria-pressed="<?php echo $video_active ? 'true' : 'false'; ?>" onclick="gpdPlayColorVideo(this)"><span class="upd-video-play" aria-hidden="true">&#9654;</span><span><?php echo htmlspecialchars($video_label, ENT_QUOTES, 'UTF-8'); ?> Video</span></button>
            <?php } ?>
          </div>
        <?php } ?>
      <?php } else { ?>
        <img class="upd-main-img" id="gpdMainImg" src="<?php echo htmlspecialchars($main_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" onclick="gpdOpenImageModal(this.src)" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';">
        <?php foreach (array_slice($gallery, 1, 2) as $gurl) { ?>
          <img class="upd-media-thumb" src="<?php echo htmlspecialchars($gurl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" onclick="gpdOpenImageModal(this.src)" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';">
        <?php } ?>
      <?php } ?>
    </div>

    <div>
      <div class="upd-category"><?php echo htmlspecialchars($detail_category_label, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php if (!empty($p['source_label'])) { ?>
        <div class="upd-source"><?php echo htmlspecialchars($p['source_label'], ENT_QUOTES, 'UTF-8'); ?></div>
      <?php } ?>
      <h1 class="upd-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="upd-sku">SKU: <span id="gpdSkuValue"><?php echo htmlspecialchars(isset($p['sku']) ? $p['sku'] : '', ENT_QUOTES, 'UTF-8'); ?></span></p>
      <?php if (!empty($p['note'])) { ?><p class="upd-note" style="margin:4px 0 10px;color:#8a5a00;font-weight:600;"><?php echo htmlspecialchars($p['note'], ENT_QUOTES, 'UTF-8'); ?></p><?php } ?>
      <?php if (!empty($builder_included_sides)) { ?><p class="upd-note" style="margin:6px 0 14px;color:#102e50;font-weight:600;">This setting includes <?php echo (int)$builder_included_sides['display_count']; ?> side stones<?php echo $builder_included_sides['total'] > 0 ? ' ('.$builder_included_sides['total_label'].' ct total)' : ''; ?>. Choose only a center diamond<?php echo $builder_included_sides['center_min'] !== null ? ', '.number_format($builder_included_sides['center_min'], 2).'–'.number_format($builder_included_sides['center_max'], 2).' ct' : ''; ?>; no separate side-stone pair is needed.</p><?php } ?>

      <?php if ($builder_mounting) { ?>
        <?php
          $ring_builder_shape = strtolower(trim((string) $this->input->get('builder_shape', true)));
          $setting_center_shape = strtolower(trim((string) $builder_mounting['supported_shape']));
          if ($builder_mode === 'ring' && in_array($setting_center_shape, array('round','princess','cushion','radiant','emerald','pear','oval','asscher','marquise','heart'), true)) {
              $ring_builder_shape = $setting_center_shape;
          }
        ?>
        <form id="gpdBuilderForm" method="post" action="<?php echo htmlspecialchars(SITE_URL . 'engagement/select_overnight_setting/' . (int) $builder_mounting['id'] . '/' . ($builder_mode === 'three' ? 'three' : 'ring') . ($builder_mode === 'ring' && $ring_builder_shape !== '' ? '?builder_shape=' . rawurlencode($ring_builder_shape) : ''), ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="builder_metal" value="14k">
          <input type="hidden" name="builder_color" value="<?php echo htmlspecialchars($builder_selected_color !== '' ? $builder_selected_color : 'white', ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="builder_variant_id" value="<?php echo (int) $builder_mounting['id']; ?>">
          <?php if ($builder_mode === 'ring') { ?>
            <input type="hidden" name="builder_shape" value="<?php echo htmlspecialchars($ring_builder_shape, ENT_QUOTES, 'UTF-8'); ?>">
          <?php } ?>
          <?php if ($builder_mode === 'three') {
              $chosen_builder_shape = strtolower(trim((string) $this->input->get('builder_shape', true)));
              if ($chosen_builder_shape === '') {
                  $mounting_shape = strtolower(trim((string) $builder_mounting['supported_shape']));
                  if (in_array($mounting_shape, array('round','princess','cushion','radiant','emerald','pear','oval','asscher','marquise','heart'), true)) {
                      $chosen_builder_shape = $mounting_shape;
                  }
              }
              $is_combination_setting = $chosen_builder_shape === 'combination'
                  || ($chosen_builder_shape === '' && (
                      strpos(strtolower((string) $builder_mounting['supported_shape']), 'multi-shape') !== false
                      || strpos(strtolower((string) $builder_mounting['supported_shape']), 'any shape') !== false));
              if ($is_combination_setting) { ?>
                <div class="upd-metal-picker">
                  <label for="gpdBuilderShape">Choose Center Diamond Shape</label>
                  <select id="gpdBuilderShape" name="builder_shape" required>
                    <option value="">Select a shape</option>
                    <?php foreach (array('round'=>'Round','princess'=>'Princess','cushion'=>'Cushion','radiant'=>'Radiant','emerald'=>'Emerald','pear'=>'Pear','oval'=>'Oval','asscher'=>'Asscher','marquise'=>'Marquise','heart'=>'Heart') as $shape_value => $shape_label) { ?>
                      <option value="<?php echo $shape_value; ?>"><?php echo $shape_label; ?></option>
                    <?php } ?>
                  </select>
                </div>
              <?php } else { ?>
                <input type="hidden" name="builder_shape" value="<?php echo htmlspecialchars($chosen_builder_shape, ENT_QUOTES, 'UTF-8'); ?>">
              <?php }
          } ?>
          <?php if (!empty($builder_color_variants)) { ?>
          <div class="upd-metal-picker">
            <label for="gpdBuilderColor">Choose Color</label>
            <select id="gpdBuilderColor" onchange="gpdSelectBuilderColor(this)">
              <?php
              $color_labels = array('white' => 'White Gold', 'yellow' => 'Yellow Gold', 'rose' => 'Rose Gold');
              foreach ($color_labels as $color_key => $color_label) {
                  if (empty($builder_color_variants[$color_key])) continue;
                  $color_variant = $builder_color_variants[$color_key];
                  $color_url = SITE_URL.'shop/product_details/diamond-jewelry/'.(int) $color_variant['id']
                      .'?builder='.rawurlencode($builder_mode).'&color='.rawurlencode($color_key)
                      .($builder_mode === 'three' && $chosen_builder_shape !== '' ? '&builder_shape='.rawurlencode($chosen_builder_shape) : '')
                      .($builder_mode === 'ring' && $ring_builder_shape !== '' ? '&builder_shape='.rawurlencode($ring_builder_shape) : '');
              ?>
                <option value="<?php echo htmlspecialchars($color_url, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $builder_selected_color === $color_key ? ' selected' : ''; ?>><?php echo htmlspecialchars($color_label, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php } ?>
            </select>
          </div>
          <?php } ?>
          <div class="upd-metal-picker">
            <label for="gpdBuilderMetal">Choose Metal / Price</label>
            <select id="gpdBuilderMetal" onchange="gpdSelectBuilderMetal(this)">
              <option value="10k" data-price="<?php echo number_format((float) $builder_mounting['price_10k'], 2, '.', ''); ?>">10K Gold — $<?php echo number_format((float) $builder_mounting['price_10k'], 2); ?></option>
              <option value="14k" selected data-price="<?php echo number_format((float) $builder_mounting['price_14k'], 2, '.', ''); ?>">14K Gold — $<?php echo number_format((float) $builder_mounting['price_14k'], 2); ?></option>
              <option value="18k" data-price="<?php echo number_format((float) $builder_mounting['price_18k'], 2, '.', ''); ?>">18K Gold — $<?php echo number_format((float) $builder_mounting['price_18k'], 2); ?></option>
              <option value="platinum" data-price="<?php echo number_format((float) $builder_mounting['price_platinum'], 2, '.', ''); ?>">Platinum — $<?php echo number_format((float) $builder_mounting['price_platinum'], 2); ?></option>
            </select>
          </div>
          <?php if ($builder_mode === 'three') { ?>
          <div class="upd-metal-picker">
            <label for="gpdBuilderQuality">Diamond Quality</label>
            <select id="gpdBuilderQuality" name="builder_quality" onchange="gpdSelectBuilderQuality()">
              <option value="si1_si2" selected>Good — SI1-SI2 (G-H)</option>
              <option value="vs1_vs2">Very Good — VS1-VS2 (F-G), +$800</option>
            </select>
          </div>
          <?php } ?>
          <div class="upd-metal-picker">
            <label for="gpdBuilderFingerSize">Choose Finger Size</label>
            <select id="gpdBuilderFingerSize" name="builder_ring_size" required>
              <?php foreach ($builder_finger_sizes as $finger_size) { ?>
                <option value="<?php echo htmlspecialchars($finger_size, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $finger_size === $builder_default_size ? ' selected' : ''; ?>><?php echo htmlspecialchars($finger_size, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php } ?>
            </select>
          </div>
        </form>
      <?php } ?>

      <?php if (!$builder_mounting && $source === 'overnight' && !empty($builder_color_variants)) { ?>
        <div class="upd-metal-picker">
          <label for="gpdOvernightColor">Choose Color</label>
          <select id="gpdOvernightColor" onchange="gpdSelectBuilderColor(this)">
            <?php
            $color_labels = array('white' => 'White Gold', 'yellow' => 'Yellow Gold', 'rose' => 'Rose Gold');
            foreach ($color_labels as $color_key => $color_label) {
                if (empty($builder_color_variants[$color_key])) continue;
                $color_variant = $builder_color_variants[$color_key];
                $color_variant_id = !empty($color_variant['id']) ? (int) $color_variant['id'] : (int) $p['id'];
                $color_url = SITE_URL.'shop/product_details/diamond-jewelry/'.$color_variant_id
                    .'?color='.rawurlencode($color_key);
            ?>
              <option value="<?php echo htmlspecialchars($color_url, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $builder_selected_color === $color_key ? ' selected' : ''; ?>><?php echo htmlspecialchars($color_label, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php } ?>
          </select>
        </div>
      <?php } ?>

      <?php if (!$builder_mounting && in_array($source, array('lab', 'overnight'), true) && !empty($family_variants)) { ?>
        <div class="upd-metal-picker">
          <label for="gpdMetalOption">Choose Metal / Variation</label>
          <select id="gpdMetalOption" onchange="gpdSelectMetal(this)">
            <?php foreach ($family_variants as $variant) {
              $vprice_raw = isset($variant['price']) ? preg_replace('/[^0-9.]/', '', (string) $variant['price']) : '';
              $vprice = ($vprice_raw !== '' && is_numeric($vprice_raw)) ? (float) $vprice_raw : 0;
              $vlabel = !empty($variant['variant_label']) ? $variant['variant_label'] : (!empty($variant['sku']) ? $variant['sku'] : 'Variation');
            ?>
              <option
                value="<?php echo isset($variant['id']) ? (int) $variant['id'] : 0; ?>"
                data-id="<?php echo isset($variant['id']) ? (int) $variant['id'] : 0; ?>"
                data-price="<?php echo number_format($vprice, 2, '.', ''); ?>"
                data-sku="<?php echo htmlspecialchars(isset($variant['sku']) ? $variant['sku'] : '', ENT_QUOTES, 'UTF-8'); ?>"
                data-name="<?php echo htmlspecialchars(isset($variant['name']) ? $variant['name'] : $title, ENT_QUOTES, 'UTF-8'); ?>"
                data-image="<?php echo htmlspecialchars(isset($variant['image']) ? $variant['image'] : '', ENT_QUOTES, 'UTF-8'); ?>"
                data-url="<?php echo htmlspecialchars(isset($variant['detail_url']) ? $variant['detail_url'] : '', ENT_QUOTES, 'UTF-8'); ?>"
                <?php echo !empty($variant['is_selected']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($vlabel, ENT_QUOTES, 'UTF-8'); ?> — $<?php echo number_format($vprice, 2, '.', ','); ?></option>
            <?php } ?>
          </select>
        </div>
      <?php } ?>

      <div class="upd-price">
        <?php if ($price_num > 0) { ?>
          <span id="gpdPriceValue">$<?php echo number_format($price_num, 2, '.', ','); ?></span>
          <small>Retail Price</small>
        <?php } else { ?>
          <span id="gpdPriceValue">Price on request</span>
        <?php } ?>
      </div>

      <?php if ($shipping_notice !== '') { ?>
        <div class="upd-shipping"><strong><?php echo htmlspecialchars($shipping_notice, ENT_QUOTES, 'UTF-8'); ?></strong><?php if ($shipping_notice_detail !== '') { ?><br><?php echo htmlspecialchars($shipping_notice_detail, ENT_QUOTES, 'UTF-8'); ?><?php } ?></div>
      <?php } ?>

      <?php if (!$builder_mounting) { $this->load->view('shop/family_variants', array('family_variants' => isset($family_variants) ? $family_variants : array())); } ?>

      <h2 id="product-details" style="font-size:18px;color:var(--ink);margin:18px 0 8px;">Product Details</h2>

      <?php if ($builder_mounting) { ?>
        <button type="submit" form="gpdBuilderForm" class="upd-addcart"><?php echo $builder_mode === 'three' ? 'Select Three-Stone Setting' : 'Select This Setting'; ?></button>
      <?php } elseif ($price_num > 0) { ?>
        <a href="#" class="upd-addcart" rel="nofollow" onclick="addcartsubmit('<?php echo htmlspecialchars(SITE_URL . 'jewelleries/addtoshoppingcart', ENT_QUOTES, 'UTF-8'); ?>');return false;">Add To Cart</a>
      <?php } else { ?>
        <a class="upd-addcart" href="mailto:<?php echo htmlspecialchars($site_email, ENT_QUOTES, 'UTF-8'); ?>?subject=<?php echo rawurlencode('Price request: ' . $title); ?>">Request Price</a>
      <?php } ?>

      <div class="upd-contact">
        <a href="mailto:<?php echo htmlspecialchars($site_email, ENT_QUOTES, 'UTF-8'); ?>" class="primary">Email Us</a>
        <?php if ($site_phone !== '') { ?>
          <a href="tel:<?php echo htmlspecialchars($site_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($site_phone, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php } ?>
      </div>

      <div class="upd-specs">
        <?php if (empty($specs)) { ?><div class="row"><span>Product</span><span><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span></div><?php } ?>
        <?php foreach ($specs as $label => $val) { ?>
          <div class="row"><span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span><span><?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?></span></div>
        <?php } ?>
      </div>
      <ul class="upd-care" aria-label="Shopping support">
        <li>Questions about this piece? Call or email our team.</li>
        <li>Review shipping and returns before checkout.</li>
      </ul>
    </div>
  </div>

  <div class="upd-modal" id="gpdImageModal" onclick="if(event.target===this){gpdCloseImageModal();}">
    <button type="button" class="upd-modal-close" onclick="gpdCloseImageModal()" aria-label="Close">&times;</button>
    <img id="gpdModalImg" src="" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" />
  </div>
</div>
<?php $this->load->view('shop/related_products', array('related_products' => isset($related_products) ? $related_products : array())); ?>
<?php $this->load->view('shop/default_detail_sections'); ?>
