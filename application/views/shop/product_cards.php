<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Product card <li> items — shared partial so both the full page render and
 * the infinite-scroll AJAX endpoint (Shop::index with ajax=1) produce
 * identical markup. Expects $products, $placeholder, $fallback_title.
 *
 * Every card gets the hover-detail overlay — same feature as the
 * diamonds/all-jewelry reference page's product card popup (image gallery,
 * View More Details, Email/Call us, Product Details accordion) — adapted
 * to a self-contained full-card overlay rather than the reference's
 * absolutely-positioned flyout, since that positioning (start-75) doesn't
 * behave predictably inside a responsive CSS grid. Fields that don't exist
 * for a given source (gallery, detail_url, karat, stone_type, ...) just
 * don't render - each is already individually optional below.
 */
$site_email = defined('SITE_EMAIL') ? SITE_EMAIL : 'orders@godstonediamonds.com';
$site_phone = defined('CONTACT_NO') ? CONTACT_NO : '+1 404 442 4876';
$site_phone_tel = preg_replace('/[^0-9+]/', '', $site_phone);

foreach ($products as $p) {
    $has_product_image = !empty($p['image']);
    $img = $has_product_image ? $p['image'] : '';
    $image_fallback = !empty($p['image_fallback']) ? $p['image_fallback'] : $placeholder;
    $price_raw = isset($p['price']) ? preg_replace('/[^0-9.]/', '', (string) $p['price']) : '';
    $price_num = ($price_raw !== '' && is_numeric($price_raw)) ? (float) $price_raw : 0;
    $title = $p['name'] !== '' ? $p['name'] : $fallback_title;
    $card_url = !empty($p['detail_url']) ? (string) $p['detail_url'] : '';
    $acc_id = 'ujDetail-' . preg_replace('/[^a-zA-Z0-9]/', '', (string) (isset($p['id']) ? $p['id'] : uniqid()) . '-' . (isset($p['source']) ? $p['source'] : ''));
?>
<li>
  <article class="sr-card sr-card--hoverable">
      <div class="sr-card__icons">
        <button type="button" class="sr-icon-btn sr-wishlist-btn" aria-label="Save to wishlist" onclick="this.classList.toggle('is-active')">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7.5-4.6-10-9.3C.4 8 2 4.5 5.6 4a5 5 0 0 1 6.4 2.3A5 5 0 0 1 18.4 4C22 4.5 23.6 8 22 11.7 19.5 16.4 12 21 12 21Z" stroke="currentColor" stroke-width="1.6"/></svg>
        </button>
        <button type="button" class="sr-icon-btn" aria-label="Share"
                onclick="if(navigator.share){navigator.share({title:<?php echo htmlspecialchars(json_encode($title), ENT_QUOTES, 'UTF-8'); ?>,url:<?php echo htmlspecialchars(json_encode(isset($p['detail_url']) ? $p['detail_url'] : ''), ENT_QUOTES, 'UTF-8'); ?>});}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="18" cy="5" r="2.4" stroke="currentColor" stroke-width="1.6"/><circle cx="6" cy="12" r="2.4" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="19" r="2.4" stroke="currentColor" stroke-width="1.6"/><path d="M8.1 10.8 15.9 6.6M8.1 13.2l7.8 4.2" stroke="currentColor" stroke-width="1.6"/></svg>
        </button>
      </div>

    <?php if ($has_product_image) { ?>
    <div class="sr-card__media">
      <?php if ($card_url !== '') { ?><a class="sr-card__link" href="<?php echo htmlspecialchars($card_url, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"><?php } ?>
      <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
           alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
           loading="lazy"
           onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($image_fallback, ENT_QUOTES, 'UTF-8'); ?>';" />
      <?php if ($card_url !== '') { ?></a><?php } ?>
    </div>
    <?php } ?>
    <div class="sr-card__body">
      <h2 class="sr-card__title"><?php if ($card_url !== '') { ?><a href="<?php echo htmlspecialchars($card_url, ENT_QUOTES, 'UTF-8'); ?>"><?php } ?><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?><?php if ($card_url !== '') { ?></a><?php } ?></h2>
      <p class="sr-card__sku"><span>SKU:</span> <?php echo htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8'); ?></p>
      <?php if (!empty($p['note'])) { ?><div class="sr-card__note" style="font-size:12px;color:#8a5a00;margin:4px 0 0;"><?php echo htmlspecialchars($p['note'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
      <div class="sr-card__meta">
        <div class="sr-card__price">
          <?php if ($price_num > 0) { ?>
            $<?php echo number_format($price_num, 2, '.', ','); ?>
            <small>Retail Price</small>
          <?php } else { ?>
            &nbsp;<small>Price on request</small>
          <?php } ?>
        </div>
        <?php if (!empty($p['source_label'])) { ?>
          <div class="sr-card__source"><?php echo htmlspecialchars($p['source_label'], ENT_QUOTES, 'UTF-8'); ?></div>
        <?php } ?>
      </div>
    </div>

    <?php
        $gallery = !empty($p['gallery']) ? array_slice(array_values(array_unique($p['gallery'])), 0, 3) : array();
        $video = !empty($p['video']) ? trim((string) $p['video']) : '';
        $video_is_embed = $video !== '' && preg_match('#(?:youtube\.com|youtu\.be|vimeo\.com)#i', $video);
        $video_embed = $video;
        if (preg_match('#youtu\.be/([^?&/]+)#i', $video, $m)) { $video_embed = 'https://www.youtube.com/embed/' . $m[1]; }
        if (preg_match('#youtube\.com/watch\?v=([^&]+)#i', $video, $m)) { $video_embed = 'https://www.youtube.com/embed/' . $m[1]; }
        if (preg_match('#vimeo\.com/(?:video/)?([0-9]+)#i', $video, $m)) { $video_embed = 'https://player.vimeo.com/video/' . $m[1]; }
    ?>
    <div class="sr-card__overlay">
      <button type="button" class="sr-overlay-close" aria-label="Close">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6 6 18" stroke="#080908" stroke-width="2" stroke-linecap="round"/></svg>
      </button>

      <?php if ($video !== '' || !empty($gallery)) { ?>
      <div class="sr-overlay-gallery<?php echo $video !== '' ? ' has-video' : ''; ?>">
        <?php if ($video !== '') { ?>
          <?php if ($video_is_embed) { ?>
            <iframe class="sr-overlay-gallery__main" src="<?php echo htmlspecialchars($video_embed, ENT_QUOTES, 'UTF-8'); ?>" title="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?> video" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
          <?php } else { ?>
            <video class="sr-overlay-gallery__main" controls muted loop playsinline preload="metadata" poster="<?php echo htmlspecialchars(isset($gallery[0]) ? $gallery[0] : '', ENT_QUOTES, 'UTF-8'); ?>">
              <source src="<?php echo htmlspecialchars($video, ENT_QUOTES, 'UTF-8'); ?>">
            </video>
          <?php } ?>
          <?php foreach ($gallery as $gurl) { ?>
            <img src="<?php echo htmlspecialchars($gurl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"
                 class="sr-overlay-gallery__thumb"
                 onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($image_fallback, ENT_QUOTES, 'UTF-8'); ?>';" />
          <?php } ?>
        <?php } else { ?>
          <?php foreach ($gallery as $gi => $gurl) { ?>
            <img src="<?php echo htmlspecialchars($gurl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"
                 class="<?php echo $gi === 0 ? 'sr-overlay-gallery__main' : 'sr-overlay-gallery__thumb'; ?>"
                 onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($image_fallback, ENT_QUOTES, 'UTF-8'); ?>';" />
          <?php } ?>
        <?php } ?>
      </div>
      <?php } ?>

      <?php if (!empty($p['detail_url'])) { ?>
      <div class="sr-overlay-actions">
        <a href="<?php echo htmlspecialchars($p['detail_url'], ENT_QUOTES, 'UTF-8'); ?>" class="sr-overlay-btn sr-overlay-btn--primary">View More Details</a>
      </div>
      <?php } ?>

      <div class="sr-overlay-contact">
        <a class="sr-overlay-contact__item" href="mailto:<?php echo htmlspecialchars($site_email, ENT_QUOTES, 'UTF-8'); ?>">
          <svg width="16" height="15" viewBox="0 0 22 20" fill="none"><path d="M0.76 4l6.9 3.9c2.55 1.44 3.63 1.44 6.17 0L20.76 4M0.77 11.48c.07 3.06.1 4.6 1.23 5.73 1.13 1.14 2.7 1.18 5.85 1.25 1.94.05 3.87.05 5.8 0 3.15-.08 4.72-.12 5.86-1.25 1.13-1.14 1.16-2.67 1.22-5.73.02-.99.02-1.97 0-2.95-.06-3.07-.1-4.6-1.23-5.73-1.13-1.14-2.7-1.18-5.85-1.26a99 99 0 0 0-5.8 0c-3.15.08-4.72.12-5.86 1.26C.87 3.93.84 5.46.77 8.52c-.02.98-.02 1.96 0 2.95Z" stroke="#141B34" stroke-width="1.4"/></svg>
          Email Us
        </a>
        <?php if ($site_phone !== '') { ?>
        <a class="sr-overlay-contact__item" href="tel:<?php echo htmlspecialchars($site_phone_tel, ENT_QUOTES, 'UTF-8'); ?>">
          <svg width="15" height="15" viewBox="0 0 20 20" fill="none"><path d="M7.4 3.7 7 2.8c-.26-.6-.4-.9-.6-1.1-.24-.29-.56-.5-.92-.6C5.2 1 4.88 1 4.23 1c-.95 0-1.42 0-1.82.18-.47.22-.89.68-1.06 1.17-.14.42-.1.84.06 1.69.87 9.06 5.83 14 14.88 14.88.85.08 1.27.12 1.69-.02.49-.17.95-.6 1.16-1.06.19-.4.19-.87.19-1.82 0-.65 0-.97-.09-1.26-.11-.36-.32-.68-.6-.92-.23-.2-.53-.33-1.12-.6l-.9-.4c-.65-.3-.97-.44-1.3-.47-.31-.03-.63.01-.92.13-.3.11-.57.34-1.11.79-.54.45-.81.67-1.13.79-.3.11-.68.15-.99.1-.35-.05-.6-.2-1.13-.48-1.65-.88-2.55-1.79-3.43-3.43-.28-.53-.42-.8-.47-1.14-.05-.31-.01-.7.1-.99.12-.29.35-.56.8-1.09.44-.54.67-.81.79-1.12.11-.29.15-.6.12-.91-.03-.32-.17-.65-.45-1.29Z" stroke="#141B34" stroke-width="1.4"/></svg>
          <?php echo htmlspecialchars($site_phone, ENT_QUOTES, 'UTF-8'); ?>
        </a>
        <?php } ?>
      </div>

      <div class="sr-overlay-details">
        <button class="sr-overlay-details__toggle" type="button" aria-controls="<?php echo $acc_id; ?>" aria-expanded="true">
          Product Details
        </button>
        <div id="<?php echo $acc_id; ?>">
          <div class="sr-overlay-details__grid">
            <div><span>SKU</span><?php echo htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div><span>Price</span><?php echo $price_num > 0 ? ('$' . number_format($price_num, 2)) : 'On request'; ?></div>
            <?php if (!empty($p['category'])) { ?><div><span>Category</span><?php echo htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['style'])) { ?><div><span>Style</span><?php echo htmlspecialchars($p['style'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['brand'])) { ?><div><span>Brand</span><?php echo htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['gender'])) { ?><div><span>Gender</span><?php echo htmlspecialchars($p['gender'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['karat'])) { ?><div><span>Karat</span><?php echo htmlspecialchars($p['karat'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['metal_color'])) { ?><div><span>Metal Color</span><?php echo htmlspecialchars($p['metal_color'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['metal_tier'])) { ?><div><span>Metal Tier</span><?php echo htmlspecialchars($p['metal_tier'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['metal_weight_g'])) { ?><div><span>Metal Weight</span><?php echo htmlspecialchars($p['metal_weight_g'], ENT_QUOTES, 'UTF-8'); ?> g</div><?php } ?>
            <?php if (!empty($p['stone_type'])) { ?><div><span>Stone Type</span><?php echo htmlspecialchars($p['stone_type'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['stone_shape'])) { ?><div><span>Stone Shape</span><?php echo htmlspecialchars($p['stone_shape'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['stone_color'])) { ?><div><span>Stone Color</span><?php echo htmlspecialchars($p['stone_color'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['stone_clarity'])) { ?><div><span>Stone Clarity</span><?php echo htmlspecialchars($p['stone_clarity'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['stone_cut'])) { ?><div><span>Stone Cut</span><?php echo htmlspecialchars($p['stone_cut'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['stone_setting'])) { ?><div><span>Stone Setting</span><?php echo htmlspecialchars($p['stone_setting'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['stone_weight_ct'])) { ?><div><span>Stone Weight</span><?php echo htmlspecialchars($p['stone_weight_ct'], ENT_QUOTES, 'UTF-8'); ?> ct</div><?php } ?>
            <?php if (!empty($p['width_mm'])) { ?><div><span>Width</span><?php echo htmlspecialchars($p['width_mm'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['length_range'])) { ?><div><span>Length</span><?php echo htmlspecialchars($p['length_range'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['dimensions'])) { ?><div><span>Dimensions</span><?php echo htmlspecialchars($p['dimensions'], ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <?php if (!empty($p['detail_specs'])) { foreach ($p['detail_specs'] as $spec_label => $spec_value) { ?>
              <div><span><?php echo htmlspecialchars($spec_label, ENT_QUOTES, 'UTF-8'); ?></span><?php echo htmlspecialchars($spec_value, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } } ?>
          </div>
        </div>
      </div>
    </div>
  </article>
</li>
<?php } ?>
