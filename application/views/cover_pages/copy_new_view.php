<!doctype html>
<html lang="en">
<head>
  <?php include('include/head.php'); ?>
  <!-- Meta Pixel Code -->
  <script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '1106864662081347');
  fbq('track', 'PageView');
  </script>
  <!-- End Meta Pixel Code -->
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="preload" as="image" href="<?=base_url()?>assets_new_home/img/approved-hero.webp" fetchpriority="high">
  <link rel="stylesheet" href="<?=base_url()?>assets_new_home/css/diamond-bayou-2026.css?v=30">
  <style>
    .db-topbar { min-height: 54px; height: auto; }
    .db-topbar-contact { display: flex; flex-direction: column; align-items: flex-end; gap: 2px; line-height: 1.25; }
    .db-topbar-contact a { color: #fff; text-transform: none; }
    .db-topbar-contact a:hover { text-decoration: underline; }
    @media (max-width: 600px) {
      .db-topbar { padding: 6px 18px; gap: 12px; }
      .db-topbar-contact { flex: 0 0 auto; font-size: 9px; }
      .db-topbar .db-topbar-contact a { display: block; }
    }
    /* Critical mega-menu layout stays inline so stale CDN/browser CSS cannot
       expand promotional photography to its full source dimensions. */
    .db-mega-body.has-promos {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) minmax(340px, 400px) !important;
      gap: 32px !important;
      align-items: start !important;
    }
    .db-mega-body.has-promos > .db-mega-links { min-width: 0 !important; }
    .db-mega-promos {
      display: grid !important;
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 14px !important;
      align-items: start !important;
      min-width: 0 !important;
    }
    .db-mega-promo {
      display: block !important;
      min-width: 0 !important;
      overflow: hidden !important;
    }
    .db-mega-promo img {
      display: block !important;
      width: 100% !important;
      max-width: 100% !important;
      height: 170px !important;
      margin: 0 !important;
      object-fit: cover !important;
      object-position: center !important;
      background: #F5EFE8 !important;
    }
    .db-mega-promo strong {
      display: block !important;
      margin-top: 8px !important;
      color: #0D1627 !important;
      font-size: 9px !important;
      line-height: 1.35 !important;
      font-weight: 600 !important;
      letter-spacing: .06em !important;
      text-transform: uppercase !important;
    }
    @media (max-width: 980px) {
      .db-mega-body.has-promos { display: block !important; }
      .db-mega-promos { margin: 18px 0 8px !important; }
      .db-mega-promo img { height: 150px !important; }
    }
  </style>
</head>
<body class="db-home">
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1106864662081347&amp;ev=PageView&amp;noscript=1"
alt="" /></noscript>
<?php
$db_menu_ci =& get_instance();
$db_menu_ci->load->helper('menu');
$nav = [
 'Engagement' => [
  'Build Your Own' => [
   ['Build Your Own Ring', base_url('engagement/search')],
   ['Build Your Own Earring', base_url('jewelry/build_earings')],
   ['Build Your Own Three Stone Ring', base_url('jewelry/buildthree_stonesring')],
   ['Build Your Own Pendant', base_url('jewelry/buildiamond_pendant')]
  ],
  'Shop by Style' => [
   ['Solitaire', base_url('shop/engagement/natural-style/solitaire')],
   ['Halo', base_url('shop/engagement/natural-style/halo')],
   ['Vintage', base_url('shop/engagement/natural-style/vintage')],
   ['Three Stone', base_url('shop/engagement/natural-style/three-stone')],
   ['Bezel Set', base_url('shop/engagement/natural-style/bezel-set')],
   ['Eternity', base_url('shop/engagement/natural-style/eternity')]
  ],
  'Shop by Shape' => [
   ['Round', base_url('shop/diamonds/shape/round')],
   ['Oval', base_url('shop/diamonds/shape/oval')],
   ['Emerald', base_url('shop/diamonds/shape/emerald')],
   ['Pear', base_url('shop/diamonds/shape/pear')],
   ['Marquise', base_url('shop/diamonds/shape/marquise')],
   ['Cushion', base_url('shop/diamonds/shape/cushion')],
   ['Radiant', base_url('shop/diamonds/shape/radiant')],
   ['Princess', base_url('shop/diamonds/shape/princess')]
  ],
  'Wedding & Bands' => [
   ['Wedding Bands', base_url('shop/our-collections/mountings/wedding-bands')],
   ['Complete Bands', base_url('shop/our-collections/mountings/complete-bands')],
   ['Anniversary - Lab', base_url('shop/lab-jewelry/rings-style/anniversary')],
   ['Eternity - Lab', base_url('shop/lab-jewelry/rings-style/eternity')],
   ['Stackable - Lab', base_url('shop/lab-jewelry/rings-style/stackable')]
  ]
 ],
 'Shop by Style' => [
  'Rings' => [
   ['Diamond Rings', base_url('shop/our-collections/fine/rings')],
   ['Round Rings', base_url('shop/our-collections/fine-ring-shape/round')],
   ['Princess Rings', base_url('shop/our-collections/fine-ring-shape/princess')],
   ['Prong Set Rings', base_url('shop/our-collections/fine-ring-setting/prong')],
   ['Bezel Set Rings', base_url('shop/our-collections/fine-ring-setting/bezel')]
  ],
  'Earrings' => [
   ['All Earrings', base_url('shop/our-collections/fine/earrings')],
   ['Round Earrings', base_url('shop/our-collections/fine-earring-shape/round')],
   ['Oval Earrings', base_url('shop/our-collections/fine-earring-shape/oval')],
   ['Hoops', base_url('shop/our-collections/fine-earring-backing/endless-hoop')],
   ['Screw Back', base_url('shop/our-collections/fine-earring-backing/screw-back')]
  ],
  'Necklaces' => [
   ['All Necklaces', base_url('shop/our-collections/fine/necklaces')],
   ['Cable Necklaces', base_url('shop/our-collections/fine-necklace-chain/cable')],
   ['Rope Necklaces', base_url('shop/our-collections/fine-necklace-chain/rope')]
  ],
  'Pendants' => [
   ['All Pendants', base_url('shop/our-collections/fine/pendants')],
   ['Round Pendants', base_url('shop/our-collections/fine-pendant-shape/round')]
  ],
  'Bracelets' => [
   ['All Bracelets', base_url('shop/our-collections/fine/bracelets')],
   ['Curb Bracelets', base_url('shop/our-collections/fine-bracelet-chain/curb')],
   ['Rope Bracelets', base_url('shop/our-collections/fine-bracelet-chain/rope')]
  ],
  'Chains' => [
   ['All Chains', base_url('shop/our-collections/fine/chains')],
   ['Miami Cuban', base_url('shop/our-collections/fine-chain-style/miami-cuban')],
   ['Figaro', base_url('shop/our-collections/fine-chain-style/figaro')]
  ]
 ],
 'Loose Diamonds' => [
  'Natural Diamonds' => [
   ['Round', base_url('diamonds/natural-diamonds-search/shape-round'), 'shape-round'],
   ['Princess', base_url('diamonds/natural-diamonds-search/shape-princess'), 'shape-princess'],
   ['Cushion', base_url('diamonds/natural-diamonds-search/shape-cushion'), 'shape-cushion'],
   ['Emerald', base_url('diamonds/natural-diamonds-search/shape-emerald'), 'shape-emerald'],
   ['Pear', base_url('diamonds/natural-diamonds-search/shape-pear'), 'shape-pear'],
   ['Oval', base_url('diamonds/natural-diamonds-search/shape-oval'), 'shape-oval'],
   ['Radiant', base_url('diamonds/natural-diamonds-search/shape-radiant'), 'shape-radiant'],
   ['Asscher', base_url('diamonds/natural-diamonds-search/shape-asscher'), 'shape-asscher'],
   ['Marquise', base_url('diamonds/natural-diamonds-search/shape-marquise'), 'shape-marquise'],
   ['Heart', base_url('diamonds/natural-diamonds-search/shape-heart'), 'shape-heart']
  ],
  'Lab Diamonds' => [
   ['Round', base_url('diamonds/natural-diamonds-search/lab-shape-round'), 'shape-round'],
   ['Princess', base_url('diamonds/natural-diamonds-search/lab-shape-princess'), 'shape-princess'],
   ['Cushion', base_url('diamonds/natural-diamonds-search/lab-shape-cushion'), 'shape-cushion'],
   ['Emerald', base_url('diamonds/natural-diamonds-search/lab-shape-emerald'), 'shape-emerald'],
   ['Pear', base_url('diamonds/natural-diamonds-search/lab-shape-pear'), 'shape-pear'],
   ['Oval', base_url('diamonds/natural-diamonds-search/lab-shape-oval'), 'shape-oval'],
   ['Radiant', base_url('diamonds/natural-diamonds-search/lab-shape-radiant'), 'shape-radiant'],
   ['Asscher', base_url('diamonds/natural-diamonds-search/lab-shape-asscher'), 'shape-asscher'],
   ['Marquise', base_url('diamonds/natural-diamonds-search/lab-shape-marquise'), 'shape-marquise'],
   ['Heart', base_url('diamonds/natural-diamonds-search/lab-shape-heart'), 'shape-heart']
  ],
  'Fancy Color Diamonds' => [
   ['Yellow', base_url('diamonds/natural-diamonds-search/colored-yellow'), 'color-yellow'],
   ['Pink', base_url('diamonds/natural-diamonds-search/colored-pink'), 'color-pink'],
   ['Purple', base_url('diamonds/natural-diamonds-search/colored-purple'), 'color-purple'],
   ['Blue', base_url('diamonds/natural-diamonds-search/colored-blue'), 'color-blue'],
   ['Green', base_url('diamonds/natural-diamonds-search/colored-green'), 'color-green'],
   ['Orange', base_url('diamonds/natural-diamonds-search/colored-orange'), 'color-orange'],
   ['Brown', base_url('diamonds/natural-diamonds-search/colored-brown'), 'color-brown'],
   ['Black', base_url('diamonds/natural-diamonds-search/colored-black'), 'color-black']
  ],
  'Lab Fancy Color' => [
   ['Yellow', base_url('diamonds/natural-diamonds-search/lab-colored-yellow'), 'color-yellow'],
   ['Pink', base_url('diamonds/natural-diamonds-search/lab-colored-pink'), 'color-pink'],
   ['Purple', base_url('diamonds/natural-diamonds-search/lab-colored-purple'), 'color-purple'],
   ['Blue', base_url('diamonds/natural-diamonds-search/lab-colored-blue'), 'color-blue'],
   ['Green', base_url('diamonds/natural-diamonds-search/lab-colored-green'), 'color-green'],
   ['Orange', base_url('diamonds/natural-diamonds-search/lab-colored-orange'), 'color-orange'],
   ['Brown', base_url('diamonds/natural-diamonds-search/lab-colored-brown'), 'color-brown'],
   ['Black', base_url('diamonds/natural-diamonds-search/lab-colored-black'), 'color-black']
  ]
 ],
 'Lab Jewelry' => [
  'Lab Rings' => [
   ['All Lab Rings', base_url('shop/lab-jewelry/category/rings')],
   ['Solitaire', base_url('shop/lab-jewelry/rings-style/solitaire')],
   ['Three Stone', base_url('shop/lab-jewelry/rings-style/three-stone')],
   ['Hidden Halo', base_url('shop/lab-jewelry/rings-style/hidden-halo')],
   ['Side Stone', base_url('shop/lab-jewelry/rings-style/side-stone')],
   ['Toi Et Moi', base_url('shop/lab-jewelry/rings-style/toi-et-moi')]
  ],
  'Lab Earrings' => [
   ['All Lab Earrings', base_url('shop/lab-jewelry/category/earrings')],
   ['Solitaire', base_url('shop/lab-jewelry/earrings-style/solitaire')],
   ['Fancy Shape', base_url('shop/lab-jewelry/earrings-style/fancy-shape')],
   ['Hoops', base_url('shop/lab-jewelry/earrings-style/hoops')],
   ['Drop', base_url('shop/lab-jewelry/earrings-style/drop')],
   ['Cluster', base_url('shop/lab-jewelry/earrings-style/cluster')]
  ],
  'Lab Pendants' => [
   ['All Lab Pendants', base_url('shop/lab-jewelry/category/pendants')],
   ['Solitaire', base_url('shop/lab-jewelry/pendants-style/solitaire')],
   ['Cross', base_url('shop/lab-jewelry/pendants-style/cross')],
   ['Fancy Shape', base_url('shop/lab-jewelry/pendants-style/fancy-shape')],
   ['Heart', base_url('shop/lab-jewelry/pendants-style/heart')]
  ],
  'Lab Bracelets & Necklaces' => [
   ['All Lab Bracelets', base_url('shop/lab-jewelry/category/bracelets')],
   ['Tennis Bracelets', base_url('shop/lab-jewelry/bracelets-style/tennis')],
   ['Paper Clip Bracelets', base_url('shop/lab-jewelry/bracelets-style/paper-clip')],
   ['All Lab Necklaces', base_url('shop/lab-jewelry/category/chains')],
   ['Tennis Necklaces', base_url('shop/lab-jewelry/necklaces-style/tennis')],
   ['Diamond By Yard', base_url('shop/lab-jewelry/necklaces-style/diamond-by-yard')]
  ]
 ],
 'Our Collections' => [
  'Urban Jewelry' => [
   ['Religious Pendants', base_url('shop/our-collections/urban/religious-pendants')],
   ['Jesus Pendants', base_url('shop/our-collections/urban/jesus-pendants')],
   ['Cross Pendants', base_url('shop/our-collections/urban/cross-pendants')],
   ['Cuban Chains', base_url('shop/our-collections/urban/cuban-chains')],
   ['Diamond Chains', base_url('shop/our-collections/urban/diamond-chains')],
   ["Men's Diamond Rings", base_url('diamonds/jwellery_men')]
  ],
  'Fine Jewelry' => [
   ['Rings', base_url('shop/our-collections/fine/rings')],
   ['Earrings', base_url('shop/our-collections/fine/earrings')],
   ['Necklaces', base_url('shop/our-collections/fine/necklaces')],
   ['Pendants', base_url('shop/our-collections/fine/pendants')],
   ['Bracelets', base_url('shop/our-collections/fine/bracelets')],
   ['Chains', base_url('shop/our-collections/fine/chains')]
  ],
  'Mountings & Settings' => [
   ['Engagement Rings', base_url('shop/our-collections/mountings/engagement-rings')],
   ['Wedding Bands', base_url('shop/our-collections/mountings/wedding-bands')],
   ['Complete Bands', base_url('shop/our-collections/mountings/complete-bands')],
   ['Two-Stone Jewelry', base_url('shop/our-collections/mountings/two-stone-jewelry')]
  ]
 ],
 /* 'Learn' => base_url('learn.html'), */
 /* 'FAQ' => base_url('faq.html'), */
 'Start Your Design' => base_url('custom-jewelry'),
 'Giving Back' => [
  ['Bling for a Cause', base_url('giving-back')],
  ['Our Impact', base_url('giving-back/impact')],
  ['Pick Your Stand', base_url('giving-back/pick-your-stand')]
 ],
 'About' => base_url('about')
 ];
$navUrls = [
 'Engagement' => base_url('engagement-ring.html'),
 'Shop by Style' => base_url('fine-jewelry.html'),
 'Loose Diamonds' => base_url('loose-diamonds.html'),
 'Lab Jewelry' => base_url('shop/lab-jewelry'),
 'Our Collections' => base_url('wedding-rings.html'),
 'Giving Back' => base_url('giving-back')
];
$navPromos = [
 'Engagement' => [
  [base_url('images/Engagement_big.0e61d.jpg'), 'Top Engagement Rings', base_url('shop/engagement')],
  [base_url('images/CreativeStudio_big.6130a.jpg'), 'Creative Studio', base_url('custom-jewelry')]
 ],
 'Shop by Style' => [
  ['https://ecommo--ion.bluenile.com/bn-main/BangleBracelets_big.576d2.jpg', 'Bangle Bracelets', base_url('shop/bracelets/style/bangle')],
  ['https://ecommo--ion.bluenile.com/bn-main/MiniTennis_big.db0c2.jpg', 'Mini Half Tennis Bracelet', base_url('shop/bracelets/style/tennis')]
 ],
 'Loose Diamonds' => [
  [base_url('images/DYOEngagement_big.459d4.jpg'), 'Design Your Own', base_url('engagement-ring.html')],
  [base_url('images/GIADiamonds_big.c1294.jpg'), 'Loose Diamonds', base_url('diamonds/natural-diamonds-search/')]
 ],
 'Lab Jewelry' => [
  ['https://webassests.s3.us-east-1.amazonaws.com/images/zoom/SJR60347EMPE-W-1.jpg', 'Lab Grown Rings', base_url('shop/lab-jewelry/category/rings')],
  ['https://webassests.s3.us-east-1.amazonaws.com/images/zoom/SJE32206/SJE32206-W-1.jpg', 'Lab Grown Earrings', base_url('shop/lab-jewelry/category/earrings')]
 ],
 'Our Collections' => [
  [base_url('images/pendents.jpeg'), 'New Arrivals', base_url('shop/our-collections')],
  [base_url('images/p2.jpeg'), 'Custom Pieces', base_url('custom-jewelry')]
 ],
 'Giving Back' => [
  [base_url('images/giving-back-menu-1-bling-for-a-cause.jpg'), 'Bling for a Cause', base_url('giving-back')],
  [base_url('images/giving-back-menu-2-pick-your-stand.jpg'), 'Pick Your Stand', base_url('giving-back/pick-your-stand')]
 ]
];
?>
<div class="db-topbar"><span>Complimentary shipping &amp; insured delivery on every order</span><div class="db-topbar-contact"><a href="tel:4044424876">(404) 442-4876</a><a href="mailto:hello@diamondbayou.com">hello@diamondbayou.com</a></div></div>
<header class="db-header" id="dbHeader">
  <a class="db-logo" href="<?=base_url()?>"><img src="<?=base_url()?>assets_new_home/img/diamond-bayou-logo.webp" alt="Diamond Bayou — Bling for a Cause" width="165" height="93" fetchpriority="high"></a>
  <button class="db-menu-toggle" aria-label="Open menu" aria-expanded="false"><span></span><span></span></button>
  <nav class="db-nav" aria-label="Primary navigation">
    <?php foreach($nav as $label=>$items): ?>
      <div class="db-nav-item">
        <?php if(is_string($items)): ?>
        <a class="db-nav-link" href="<?=htmlspecialchars($items,ENT_QUOTES,'UTF-8')?>"><?=htmlspecialchars($label,ENT_QUOTES,'UTF-8')?></a>
        <?php else: ?>
        <?php $noClick = in_array($label, array('Engagement', 'Shop by Style', 'Loose Diamonds', 'Our Collections'), true); ?>
        <a class="db-nav-link" href="<?=$noClick ? '#' : htmlspecialchars($navUrls[$label],ENT_QUOTES,'UTF-8')?>"<?=$noClick ? ' onclick="return false;"' : ''?>><?=htmlspecialchars($label,ENT_QUOTES,'UTF-8')?></a>
        <button class="db-nav-toggle" type="button" aria-label="Open <?=htmlspecialchars($label,ENT_QUOTES,'UTF-8')?> menu" aria-expanded="false"><span aria-hidden="true"></span></button>
        <div class="db-mega"><div class="db-mega-inner">
          <p class="db-eyebrow"><?=htmlspecialchars($label)?></p>
          <div class="db-mega-body<?=!empty($navPromos[$label])?' has-promos':''?>">
          <div class="db-mega-links<?=isset($items[0])?'':' db-mega-groups db-mega-groups-'.count($items)?>">
          <?php if(isset($items[0])): ?>
            <?php foreach($items as $item): ?><a href="<?=htmlspecialchars($item[1],ENT_QUOTES,'UTF-8')?>"><?=isset($item[2]) ? diamond_menu_icon($item[2]) : ''?><span class="db-mega-label"><?=htmlspecialchars($item[0],ENT_QUOTES,'UTF-8')?></span><span class="db-mega-arrow">→</span></a><?php endforeach; ?>
          <?php else: ?>
            <?php foreach($items as $group_label=>$group_items): ?><div class="db-mega-group"><h3><?=htmlspecialchars($group_label,ENT_QUOTES,'UTF-8')?></h3><?php foreach($group_items as $item): ?><a href="<?=htmlspecialchars($item[1],ENT_QUOTES,'UTF-8')?>"><?=isset($item[2]) ? diamond_menu_icon($item[2]) : ''?><span class="db-mega-label"><?=htmlspecialchars($item[0],ENT_QUOTES,'UTF-8')?></span><span class="db-mega-arrow">→</span></a><?php endforeach; ?></div><?php endforeach; ?>
          <?php endif; ?>
          </div>
          <?php if(!empty($navPromos[$label])): ?>
          <div class="db-mega-promos">
            <?php foreach($navPromos[$label] as $promo): ?>
            <a class="db-mega-promo" href="<?=htmlspecialchars($promo[2],ENT_QUOTES,'UTF-8')?>">
              <img src="<?=htmlspecialchars($promo[0],ENT_QUOTES,'UTF-8')?>" alt="<?=htmlspecialchars($promo[1],ENT_QUOTES,'UTF-8')?>" loading="lazy">
              <strong><?=htmlspecialchars($promo[1],ENT_QUOTES,'UTF-8')?></strong>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          </div>
        </div></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </nav>
  <div class="db-actions"><a href="<?=base_url('search')?>" aria-label="Search">⌕</a><a href="<?=base_url($this->session->userdata('user') ? 'account' : 'account/membersignin')?>" aria-label="Account" title="Account"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="vertical-align:-3px"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></a><a href="<?=base_url('wishlist')?>" aria-label="Wishlist">♡</a><a href="<?=base_url('addtocart')?>" aria-label="Cart">□</a></div>
</header>
<main>
<section class="db-hero" style="background-image:url('<?=base_url()?>assets_new_home/img/approved-hero.webp')">
 <div class="db-hero-copy"><p class="db-kicker">Handcrafted to your story</p><h1>Design Your Own<br>Engagement Ring</h1><p>Bring your love to life with a handcrafted design suited to your relationship, your budget, and your style — every detail poured over by hand.</p><a class="db-btn db-btn-light" href="<?=base_url('engagement/engagement_ring_settings/0/addtoring#paginat_st')?>">Start Designing <span>→</span></a><small>DIAMOND BAYOU<br>ATLANTA BASED &bull; SOURCED FROM NEW YORK CITY'S DIAMOND DISTRICT<br><span style="text-transform:none">22 years in the diamond business(we are diamond dealers, jewelry manufactures and diamond jewelry designers)</span><br>Bling for a Cause</small></div>
</section>
<section class="db-cause-banner" aria-label="Bling for a Cause" style="background-image:url('<?=base_url()?>assets_new_home/img/cause-clean-hd.webp')"><div><h2>Bling for a Cause</h2><p>Beauty today. A brighter tomorrow.</p></div></section>
<?php
$styles=[['Halo Rings','affiliate/manufacturer/diamond-jewelry?category=Rings&facet%5Bring_type%5D=Halo+Collection&facet%5Bstyle%5D=&facet%5Bmetal_type%5D=&facet%5Bmetal_color%5D=&facet%5Bfinish_level%5D=&facet%5Bcenter_shape%5D=&facet%5Bgemstone_type%5D=&facet%5Bring_size%5D=&facet%5Bdiamond_weight%5D=&min_price=&max_price=','style-1.webp'],['Oval Diamond','affiliate/manufacturer/diamond-jewelry?category=Rings&facet%5Bring_type%5D=Engagement+Rings&facet%5Bstyle%5D=&facet%5Bmetal_type%5D=&facet%5Bmetal_color%5D=&facet%5Bfinish_level%5D=&facet%5Bcenter_shape%5D=OVAL&facet%5Bgemstone_type%5D=&facet%5Bring_size%5D=&facet%5Bdiamond_weight%5D=&min_price=&max_price=','style-2.webp'],['Three Stone','jewelry/buildthree_stonesring','style-3.webp'],['Emerald Cut','affiliate/manufacturer/diamond-jewelry?category=Rings&facet%5Bring_type%5D=Engagement+Rings&facet%5Bstyle%5D=&facet%5Bmetal_type%5D=&facet%5Bmetal_color%5D=&facet%5Bfinish_level%5D=&facet%5Bcenter_shape%5D=EMERALD&facet%5Bgemstone_type%5D=&facet%5Bring_size%5D=&facet%5Bdiamond_weight%5D=&min_price=&max_price=','style-4.webp'],['Solitaire','affiliate/manufacturer/diamond-jewelry?category=Rings&facet%5Bring_type%5D=Engagement+Rings&facet%5Bstyle%5D=Solitaires+Plus&facet%5Bmetal_type%5D=&facet%5Bmetal_color%5D=&facet%5Bfinish_level%5D=&facet%5Bcenter_shape%5D=&facet%5Bgemstone_type%5D=&facet%5Bring_size%5D=&facet%5Bdiamond_weight%5D=&min_price=&max_price=','style-5.webp']];
$diamonds=[['Round','diamond-shape-1.webp'],['Oval','diamond-shape-2.webp'],['Emerald','diamond-shape-3.webp'],['Pear','diamond-shape-4.webp'],['Cushion','diamond-shape-5.webp']];
?>
<section class="db-section db-styles"><div class="db-section-head"><div><h2>Shop by Style</h2><p>Every silhouette, from the quietly classic to the boldly extraordinary.</p></div><a href="<?=base_url('affiliate/manufacturer/diamond-jewelry?category=Rings')?>">Explore all styles →</a></div><div class="db-five">
<?php foreach($styles as $s): ?><a class="db-tile" href="<?=base_url($s[1])?>"><div class="db-product-img"><img src="<?=base_url()?>assets_new_home/img/<?=$s[2]?>?v=2" alt="<?=$s[0]?>" loading="lazy" decoding="async"></div><strong><?=$s[0]?></strong><span>→</span></a><?php endforeach; ?>
</div></section>
<section class="db-section db-soft"><div class="db-section-head"><div><h2>Shop Diamonds</h2><p>Explore five sought-after diamond shapes, selected for brilliance and beauty.</p></div><a href="<?=base_url('diamonds/natural-diamonds-search/shape-round')?>">Explore all diamonds →</a></div><div class="db-five db-diamonds">
<?php foreach($diamonds as $d): ?><a class="db-tile" href="<?=base_url('diamonds/natural-diamonds-search/shape-round')?>"><div class="db-diamond-shape"><img src="<?=base_url()?>assets_new_home/img/<?=$d[1]?>?v=2" alt="<?=$d[0]?> diamond" loading="lazy" decoding="async"></div><strong><?=$d[0]?></strong><span>→</span></a><?php endforeach; ?>
</div></section>
<section class="db-section db-lab"><div class="db-section-head"><div><h2>Shop Lab Jewelry</h2><p>Exceptional brilliance. A more sustainable tomorrow.</p></div><a href="<?=base_url('shop/lab-jewelry/category/rings')?>">Explore all lab jewelry →</a></div><div class="db-five">
<?php $lab=[['Lab Diamond Rings','lab-diamond-ring.webp','shop/lab-jewelry/category/rings'],['Lab Diamond Earrings','lab-2.webp','shop/lab-jewelry/category/earrings'],['Lab Diamond Necklaces','lab-3.webp','shop/lab-jewelry/category/chains'],['Lab Diamond Bracelets','lab-4.webp','shop/lab-jewelry/category/bracelets'],['Lab Diamond Pendants','lab-5.webp','shop/lab-jewelry/category/pendants']]; foreach($lab as $x): ?><a class="db-tile" href="<?=base_url($x[2])?>"><div class="db-product-img"><img src="<?=strpos($x[1],'lab-diamond')===0?base_url().'assets_new_home/img/'.$x[1]:base_url().'assets_new_home/img/'.$x[1]?>" alt="<?=$x[0]?>" loading="lazy" decoding="async"></div><strong><?=$x[0]?></strong><span>→</span></a><?php endforeach; ?>
</div></section>
<section class="db-section db-collections"><div class="db-section-head"><div><h2>Our Collections</h2><p>Five trusted sources, curated into one collection — so every piece meets the same standard.</p></div><a href="<?=base_url('fine-jewelry.html')?>">Explore all collections →</a></div><div class="db-four">
<?php $cols=[['Lab Jewelry','collection-1.webp','shop/lab-jewelry/category/rings'],['Diamond Jewelry','collection-2.webp','affiliate/manufacturer/diamond-jewelry'],['Loose Diamonds','collection-3.webp','diamonds/natural-diamonds-search/shape-round'],['Urban Jewelry','trending-now01.webp','shop/our-collections/urban/jesus-pendants']]; foreach($cols as $c): ?><a class="db-card" href="<?=base_url($c[2])?>"><img src="<?=base_url()?>assets_new_home/img/<?=$c[1]?>" alt="<?=$c[0]?>" loading="lazy" decoding="async"><h3><?=$c[0]?></h3><p>Curated with care, quality and unmistakable Diamond Bayou character.</p><span>Shop <?=$c[0]?> →</span></a><?php endforeach; ?>
</div></section>
<section class="db-split"><div class="db-split-img" style="background-image:url('<?=base_url()?>assets_new_home/img/approved-loose-diamond.webp')"></div><div class="db-split-copy"><p class="db-kicker clay">Certified &amp; Curated</p><h2>Loose Diamonds</h2><p>Every stone is independently certified — choose your center diamond first, then bring it to life in a setting from any of our collections.</p><ul><li>Natural, Round to Fancy Shapes <span>IGI &amp; GIA Certified</span></li><li>Lab Grown, Every Clarity <span>Independently Graded</span></li><li>Natural &amp; Lab Fancy Color <span>Rare, By Request</span></li></ul><a class="db-btn" href="<?=base_url('loose-diamonds.html')?>">Browse Loose Diamonds →</a></div></section>
<section class="db-impact" id="impact" style="background-image:url('<?=base_url()?>assets_new_home/img/impact-clean-hd.webp')"><div><p class="db-kicker">Bling for a Cause</p><h2>Stand for Tomorrow</h2><p>Pick your style. Pick your stand. With every Diamond Bayou piece, you choose the cause your purchase supports.</p><a class="db-btn db-btn-light" href="<?=base_url('giving-back/impact')?>">Our Impact →</a></div><div class="db-stats"><div><b>780M</b><span>people without access to safe water</span></div><div><b>5</b><span>causes to choose from</span></div><div><b>100%</b><span>of your chosen cause allocation directed by you</span></div></div></section>
<section class="db-services"><div>◇<b>Certified Diamonds</b><span>Every stone independently graded</span></div><div>▱<b>Insured Shipping</b><span>Complimentary on every order</span></div><div>✧<b>Handcrafted With Care</b><span>Every detail finished by hand</span></div><div>♡<b>Giving Back</b><span>Every purchase supports a cause</span></div></section>
<section class="db-newsletter">
  <img class="db-newsletter-tree db-newsletter-tree-left" src="<?=base_url()?>assets_new_home/img/newsletter-left-palms.webp" alt="Palm trees at sunset" loading="lazy" decoding="async">
  <div class="db-newsletter-content">
    <p class="db-kicker">Be part of a brighter tomorrow</p>
    <h2>Join the Diamond Bayou Circle</h2>
    <p>New arrivals, styling notes, and a first look at every collection.</p>
    <form action="<?=base_url('newsletter/subscribe')?>" method="post"><input type="email" name="email" placeholder="Your email address" required><button>Subscribe →</button></form>
  </div>
  <img class="db-newsletter-tree db-newsletter-tree-right" src="<?=base_url()?>assets_new_home/img/newsletter-right-palms.webp" alt="Palm trees at sunset" loading="lazy" decoding="async">
</section>
</main>
<section class="db-testimonials" aria-labelledby="dbTestimonialsTitle">
  <div class="db-testimonials-head">
    <p class="db-kicker clay">Diamond Bayou Stories</p>
    <h2 id="dbTestimonialsTitle">Stories That Shine</h2>
    <p>Moments made personal, jewelry made to last.</p>
  </div>
  <div class="db-testimonial-grid">
    <article class="db-testimonial-card"><div class="db-stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>“The ring felt personal from the first conversation to the moment I opened the box.”</blockquote><p class="db-review-meta">Engagement Ring</p></article>
    <article class="db-testimonial-card"><div class="db-stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>“Beautiful craftsmanship, thoughtful service, and a piece I know I’ll wear for years.”</blockquote><p class="db-review-meta">Lab Diamond Jewelry</p></article>
    <article class="db-testimonial-card"><div class="db-stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>“The custom process was simple, refined, and completely focused on the details that mattered to us.”</blockquote><p class="db-review-meta">Custom Design</p></article>
  </div>
  <!-- Replace the sample testimonial copy above with verified customer reviews before production launch. -->
</section>

<footer class="db-footer">
  <div class="db-footer-brand">
    <img src="<?=base_url()?>assets_new_home/img/diamond-bayou-logo.webp" alt="Diamond Bayou" loading="lazy" decoding="async">
    <p>Fine diamond jewelry sourced with care,<br>set with intention, and given back with purpose.</p>
    <div class="db-socials" aria-label="Social media">
      <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
      <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
      <a href="#" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
      <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
    </div>
  </div>
  <div><h4>Shop</h4><a href="<?=base_url('engagement-ring.html')?>">Engagement Rings</a><a href="<?=base_url('diamonds/lab-diamonds-search/')?>">Lab Jewelry</a><a href="<?=base_url('loose-diamonds.html')?>">Loose Diamonds</a><a href="<?=base_url('diamonds/jwellery_men')?>">Urban Jewelry</a><a href="<?=base_url('diamonds/all-jewelry/9999/Necklaces')?>">Necklaces</a><a href="<?=base_url('diamonds/all-jewelry/9999/Earrings')?>">Earrings</a><a href="<?=base_url('diamonds/all-jewelry/9999/Pendants')?>">Pendants</a><a href="<?=base_url('diamonds/all-jewelry/9999/Bracelets')?>">Bracelets</a><a href="<?=base_url('diamonds/richard-cannon')?>">Richard Cannon</a></div>
  <div><h4>Our Company</h4><a href="<?=base_url('about-us')?>">Our Story</a><a href="<?=base_url('fine-jewelry.html')?>">Our Collections</a><a href="<?=base_url('bling-for-a-cause')?>">Giving Back</a><a href="<?=base_url('diamond-education')?>">Diamond Education</a><a href="<?=base_url('diamond-revolution')?>">Diamond Revolution</a><a href="<?=base_url('testimonials')?>">Reviews</a><a href="<?=base_url('blog')?>">News &amp; Blog</a><a href="<?=base_url('contact')?>">Contact Us</a></div>
  <div><h4>Customer Care</h4><a href="tel:4044424876">(404) 442-4876</a><a href="<?=base_url('shipping-services')?>">Shipping &amp; Delivery</a><a href="<?=base_url('return-and-exchanges')?>">Returns &amp; Exchanges</a><a href="<?=base_url('privacy-cookies')?>">Privacy Policy</a><a href="<?=base_url('terms-and-conditions')?>">Terms and Conditions</a><a href="<?=base_url('engagement/engagement_ring_settings/0/addtoring#paginat_st')?>">Design Your Own</a><a href="<?=base_url('bling-for-a-cause')?>">Bling for a Cause</a><a href="<?=base_url('faq')?>">FAQs</a><a href="<?=base_url('my-account')?>">My Account</a></div>
  <div class="db-footer-bottom">© <?=date('Y')?> Diamond Bayou. All rights reserved.<span>Atlanta Based &bull; Sourced from New York City's Diamond District</span></div>
</footer>
<script src="<?=base_url()?>assets_new_home/js/diamond-bayou-2026.js?v=5"></script>
</body></html>
