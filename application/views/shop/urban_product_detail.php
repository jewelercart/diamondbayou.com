<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Internal product detail page for a single Urban Jewelry item — keeps
 * customers on-site (see Shop::urban_jewelry_details()).
 */
$p = isset($product) ? $product : array();
$placeholder = base_url('product-image-unavailable.svg');
$title = !empty($p['name']) ? $p['name'] : 'Diamond Bayou Originals';
$gallery = !empty($p['gallery']) ? $p['gallery'] : array();
$main_img = !empty($p['image']) ? $p['image'] : (!empty($gallery) ? $gallery[0] : $placeholder);
if (empty($gallery)) { $gallery = array($main_img); }
$gallery = array_slice(array_values(array_unique($gallery)), 0, 3);
$video = !empty($p['video']) ? trim((string) $p['video']) : '';
$video_is_embed = $video !== '' && preg_match('#(?:youtube\.com|youtu\.be|vimeo\.com)#i', $video);
$video_embed = $video;
if (preg_match('#youtu\.be/([^?&/]+)#i', $video, $m)) { $video_embed = 'https://www.youtube.com/embed/' . $m[1]; }
if (preg_match('#youtube\.com/watch\?v=([^&]+)#i', $video, $m)) { $video_embed = 'https://www.youtube.com/embed/' . $m[1]; }
$price_raw = isset($p['price']) ? preg_replace('/[^0-9.]/', '', (string) $p['price']) : '';
$price_num = ($price_raw !== '' && is_numeric($price_raw)) ? (float) $price_raw : 0;
$price_variations = !empty($p['price_variations']) && is_array($p['price_variations']) ? $p['price_variations'] : array();
$site_email = defined('SITE_EMAIL') ? SITE_EMAIL : 'orders@godstonediamonds.com';
$site_phone = defined('CONTACT_NO') ? CONTACT_NO : '+1 404 442 4876';
$site_phone_tel = preg_replace('/[^0-9+]/', '', $site_phone);
$store_tz = new DateTimeZone('America/New_York');
$delivery_start = new DateTime('today', $store_tz);
$delivery_end = new DateTime('today', $store_tz);
$delivery_start->modify('+21 days');
$delivery_end->modify('+28 days');
$delivery_range = $delivery_start->format('F') === $delivery_end->format('F')
    ? $delivery_start->format('F j') . '-' . $delivery_end->format('j')
    : $delivery_start->format('F j') . '-' . $delivery_end->format('F j');

$specs = array();
if (!empty($p['sku']))            { $specs['SKU'] = $p['sku']; }
if (!empty($p['category']))       { $specs['Category'] = $p['category']; }
if (!empty($p['style']))          { $specs['Style'] = $p['style']; }
if (!empty($p['brand']))          { $specs['Brand'] = $p['brand']; }
if (!empty($p['gender']))         { $specs['Gender'] = $p['gender']; }
if (!empty($p['karat']))          { $specs['Karat / Purity'] = $p['karat']; }
if (!empty($p['metal_color']))    { $specs['Metal Color'] = $p['metal_color']; }
if (!empty($p['metal_tier']))     { $specs['Metal Tier'] = $p['metal_tier']; }
if (!empty($p['metal_weight_g'])) { $specs['Metal Weight'] = $p['metal_weight_g'] . ' g'; }
if (!empty($p['stone_type']))     { $specs['Stone Type'] = $p['stone_type']; }
if (!empty($p['stone_shape']))    { $specs['Stone Shape'] = $p['stone_shape']; }
if (!empty($p['stone_color']))    { $specs['Stone Color'] = $p['stone_color']; }
if (!empty($p['stone_clarity']))  { $specs['Stone Clarity'] = $p['stone_clarity']; }
if (!empty($p['stone_cut']))      { $specs['Stone Cut'] = $p['stone_cut']; }
if (!empty($p['stone_setting']))  { $specs['Stone Setting'] = $p['stone_setting']; }
if (!empty($p['stone_weight_ct'])) { $specs['Stone Weight'] = $p['stone_weight_ct'] . ' ct'; }
if (!empty($p['width_mm']))       { $specs['Width'] = $p['width_mm']; }
if (!empty($p['length_range']))   { $specs['Length'] = $p['length_range']; }
if (!empty($p['dimensions']))     { $specs['Dimensions'] = $p['dimensions']; }
?>
<style>
.upd-wrap { --ink:#0a2b49; --muted:#6b7280; --line:#e6e8eb; padding: 28px clamp(16px,3vw,28px) 60px; max-width: 1440px; margin: 0 auto; }
.upd-back { display:inline-block; margin-bottom: 18px; font-size: 13px; color: var(--muted); text-decoration:none; }
.upd-back:hover { color: var(--ink); }
.upd-grid { display:grid; grid-template-columns: minmax(0,2fr) minmax(300px,1fr); gap: 36px; }
@media (max-width: 820px) { .upd-grid { grid-template-columns: 1fr; } }
.upd-main-img { width:100%; aspect-ratio:1/1; object-fit:cover; border:1px solid var(--line); background:#fff; }
.upd-media-grid { display:grid; grid-template-columns:minmax(0,2fr) minmax(100px,1fr); grid-template-rows:repeat(3,1fr); gap:8px; }
.upd-media-grid .upd-main-img, .upd-main-video { grid-column:1; grid-row:1 / 4; width:100%; height:100%; min-height:360px; aspect-ratio:1/1; object-fit:contain; border:1px solid var(--line); background:#fff; }
.upd-media-grid .upd-thumb { width:100%; height:100%; min-height:110px; max-height:180px; object-fit:contain; border:1px solid var(--line); background:#fff; cursor:zoom-in; }
.upd-thumbs { display:flex; gap:8px; margin-top:10px; flex-wrap:wrap; }
.upd-thumbs img { width:72px; height:72px; object-fit:cover; border:1px solid var(--line); cursor:pointer; }
.upd-thumbs img.active { border-color:var(--ink); border-width:2px; }
.upd-title { font-size:24px; font-weight:600; color:var(--ink); margin:0 0 6px; }
.upd-sku { color:var(--muted); font-size:13px; margin:0 0 18px; }
.upd-price { font-size:28px; font-weight:700; color:var(--ink); margin-bottom: 20px; }
.upd-price small { display:block; font-size:12px; font-weight:500; color:var(--muted); }
.upd-shipping { margin:-8px 0 20px; padding:10px 12px; border-left:3px solid var(--ink); background:#f7f9fb; color:var(--ink); font-size:13px; }
.upd-option-label { display:block; margin:0 0 7px; color:var(--ink); font-size:12px; font-weight:700; text-transform:uppercase; }
.upd-option-select { width:100%; margin:0 0 20px; padding:12px 38px 12px 12px; border:1px solid #aeb8c2; background:#fff; color:var(--ink); font-size:14px; }
.upd-specs { border-top:1px solid var(--line); margin-top: 10px; }
.upd-specs .row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid var(--line); font-size:14px; }
.upd-specs .row span:first-child { color:var(--muted); text-transform:uppercase; font-size:11px; letter-spacing:.03em; }
.upd-contact { display:flex; gap:10px; margin-top: 24px; }
.upd-contact a { flex:1; text-align:center; padding:12px; border:1px solid var(--ink); text-decoration:none; font-size:13px; font-weight:600; color:var(--ink); }
.upd-contact a.primary { background:var(--ink); color:#fff; }
.upd-addcart { display:block; width:100%; padding:14px; border:0; background:#0a1e3d; color:#fff; text-align:center; text-decoration:none; font-size:14px; font-weight:700; letter-spacing:.02em; cursor:pointer; }
.upd-addcart:hover { background:var(--ink); color:#fff; }
.upd-main-img { cursor: zoom-in; }
.upd-modal { display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.85); }
.upd-modal.is-open { display:flex; align-items:center; justify-content:center; }
.upd-modal img { max-width:90vw; max-height:90vh; object-fit:contain; }
.upd-modal-close { position:absolute; top:20px; right:30px; color:#fff; font-size:38px; line-height:1; font-weight:300; cursor:pointer; background:none; border:0; }
</style>

<script>
    window.addcartsubmit = function(pageURL){
        var form = document.getElementById('updForm1');
        if (form) {
            form.action = pageURL;
            form.submit();
        } else {
            window.location.href = pageURL;
        }
    }
    window.updOpenImageModal = function(src){
        var modal = document.getElementById('updImageModal');
        var img = document.getElementById('updModalImg');
        if (!modal || !img) { return; }
        img.src = src;
        modal.classList.add('is-open');
    }
    window.updCloseImageModal = function(){
        var modal = document.getElementById('updImageModal');
        if (modal) { modal.classList.remove('is-open'); }
    }
    window.updChangePrice = function(select){
        var option = select.options[select.selectedIndex];
        var price = parseFloat(option.getAttribute('data-price') || '0');
        var label = option.getAttribute('data-label') || '';
        var priceNode = document.getElementById('updPriceValue');
        var basisNode = document.getElementById('updPriceBasis');
        var form = document.getElementById('updForm1');
        if (priceNode && price > 0) {
            priceNode.textContent = '$' + price.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        if (basisNode) { basisNode.textContent = label; }
        if (form && price > 0) {
            form.elements.price.value = price.toFixed(2) + ',normal';
            form.elements.main_price.value = price.toFixed(2);
        }
    }
</script>

<div class="upd-wrap">
  <nav aria-label="Breadcrumb" class="upd-back"><a href="<?php echo htmlspecialchars(SITE_URL, ENT_QUOTES, 'UTF-8'); ?>">Home</a> / <a href="<?php echo htmlspecialchars($back_url, ENT_QUOTES, 'UTF-8'); ?>">Urban Jewelry</a> / <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></nav>

  <form name="updForm1" id="updForm1" method="post" action="<?php echo htmlspecialchars(SITE_URL . 'jewelleries/addtoshoppingcart'); ?>" style="display:none;">
    <input type="hidden" name="price" value="<?php echo number_format($price_num, 2, '.', ''); ?>,normal">
    <input type="hidden" name="main_price" value="<?php echo number_format($price_num, 2, '.', ''); ?>">
    <input type="hidden" name="vender" value="urban_jewelry">
    <input type="hidden" name="vendors_name" value="Diamond Bayou Originals">
    <input type="hidden" name="vendor_number" value="">
    <input type="hidden" name="url" value="<?php echo htmlspecialchars($main_img, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="prodname" value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="prid" value="<?php echo isset($p['id']) ? (int) $p['id'] : 0; ?>">
    <input type="hidden" name="item_type" value="<?php echo htmlspecialchars(isset($p['category']) ? $p['category'] : '', ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="txt_addoption" value="addjewelry">
    <input type="hidden" name="table_name" value="urban_jewelry">
    <input type="hidden" name="item_title" value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="item_url" value="<?php echo htmlspecialchars(current_url(), ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="product_type" value="<?php echo htmlspecialchars(isset($p['category']) ? $p['category'] : '', ENT_QUOTES, 'UTF-8'); ?>">
  </form>

  <div class="upd-grid">
    <div class="upd-media-grid">
      <?php if ($video !== '') { ?>
        <?php if ($video_is_embed) { ?>
          <iframe class="upd-main-video" src="<?php echo htmlspecialchars($video_embed, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?> video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
        <?php } else { ?>
          <video class="upd-main-video" controls autoplay muted loop playsinline preload="metadata" poster="<?php echo htmlspecialchars($main_img, ENT_QUOTES, 'UTF-8'); ?>"><source src="<?php echo htmlspecialchars($video, ENT_QUOTES, 'UTF-8'); ?>"></video>
        <?php } ?>
        <?php foreach ($gallery as $gurl) { ?>
          <img class="upd-thumb" src="<?php echo htmlspecialchars($gurl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" onclick="updOpenImageModal(this.src)" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';" />
        <?php } ?>
      <?php } else { ?>
        <img class="upd-main-img" id="updMainImg" src="<?php echo htmlspecialchars($main_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" onclick="updOpenImageModal(this.src)" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';" />
        <?php foreach (array_slice($gallery, 1) as $gurl) { ?>
          <img class="upd-thumb" src="<?php echo htmlspecialchars($gurl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" onclick="updOpenImageModal(this.src)" onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>';" />
        <?php } ?>
      <?php } ?>
    </div>

    <div>
      <h1 class="upd-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="upd-sku">SKU: <?php echo htmlspecialchars(isset($p['sku']) ? $p['sku'] : '', ENT_QUOTES, 'UTF-8'); ?></p>

      <?php if (!empty($price_variations)) { ?>
        <label class="upd-option-label" for="updPriceVariation">Choose metal / stone variation</label>
        <select class="upd-option-select" id="updPriceVariation" onchange="updChangePrice(this)">
          <?php foreach ($price_variations as $variation) {
              $variation_metal = isset($variation['metal']) ? trim((string) $variation['metal']) : '';
              $variation_stone = isset($variation['stone']) ? trim((string) $variation['stone']) : '';
              $variation_price = isset($variation['price']) ? (float) $variation['price'] : 0;
              $variation_label = $variation_metal . ($variation_stone !== '' ? ' / ' . $variation_stone : '');
              $is_default = $variation_metal === (isset($p['default_metal_option']) ? $p['default_metal_option'] : '')
                  && $variation_stone === (isset($p['default_stone_type']) ? $p['default_stone_type'] : '');
          ?>
            <option value="<?php echo htmlspecialchars($variation_label, ENT_QUOTES, 'UTF-8'); ?>" data-label="<?php echo htmlspecialchars($variation_label, ENT_QUOTES, 'UTF-8'); ?>" data-price="<?php echo htmlspecialchars((string) $variation_price, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $is_default ? ' selected' : ''; ?>><?php echo htmlspecialchars($variation_label, ENT_QUOTES, 'UTF-8'); ?> — $<?php echo number_format($variation_price, 2, '.', ','); ?></option>
          <?php } ?>
        </select>
      <?php } ?>

      <div class="upd-price">
        <?php if ($price_num > 0) { ?>
          <span id="updPriceValue">$<?php echo number_format($price_num, 2, '.', ','); ?></span>
          <small>Retail Price<?php if (!empty($p['price_basis'])) { ?> · <span id="updPriceBasis"><?php echo htmlspecialchars($p['price_basis'], ENT_QUOTES, 'UTF-8'); ?></span><?php } ?></small>
        <?php } else { ?>
          Price on request
        <?php } ?>
      </div>

      <div class="upd-shipping"><strong>Order by 5 PM EST Today for Estimated Delivery <?php echo htmlspecialchars($delivery_range, ENT_QUOTES, 'UTF-8'); ?>.</strong><br>Each piece is exclusively made to order.</div>

      <?php $this->load->view('shop/family_variants', array('family_variants' => isset($family_variants) ? $family_variants : array())); ?>

      <h2 id="product-details" style="font-size:18px;margin:24px 0 8px;">Product Details</h2>
      <div class="upd-specs">
        <?php foreach ($specs as $label => $val) { ?>
          <div class="row"><span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span><span><?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?></span></div>
        <?php } ?>
      </div>

      <?php if ($price_num > 0) { ?>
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
    </div>
  </div>

  <div class="upd-modal" id="updImageModal" onclick="if(event.target===this){updCloseImageModal();}">
    <button type="button" class="upd-modal-close" onclick="updCloseImageModal()" aria-label="Close">&times;</button>
    <img id="updModalImg" src="" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" />
  </div>
</div>
<?php $this->load->view('shop/related_products', array('related_products' => isset($related_products) ? $related_products : array())); ?>
<?php $this->load->view('shop/default_detail_sections'); ?>
