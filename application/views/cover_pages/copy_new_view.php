<!doctype html>
<html lang="en">
<head>
  <?php include('include/head.php'); ?>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?=base_url()?>assets_new_home/css/diamond-bayou-2026.css?v=22">
</head>
<body class="db-home">
<?php
$nav = [
 'Engagement' => [
  ['Design Your Own Ring', base_url('engagement/engagement_ring_settings/0/addtoring#paginat_st')],
  ['Engagement Rings', base_url('diamonds/engagement-rings/halo-style')],
  ['Wedding Bands', base_url('diamonds/all-jewelry/9999/Bands')],
  ['Overnight Mountings', base_url('diamonds/overnight-mounting')]
 ],
 'Shop by Style' => [
  ['Halo Rings', base_url('diamonds/engagement-rings/halo-style')],
  ['Oval Diamond', base_url('loose-diamonds.html')],
  ['Three Stone', base_url('jewelry/buildthree_stonesring')],
  ['Emerald Cut', base_url('loose-diamonds.html')],
  ['Solitaire', base_url('engagement/engagement_ring_settings/0/addtoring#paginat_st')]
 ],
 'Loose Diamonds' => [
  ['Natural Diamonds', base_url('diamonds/natural-diamonds-search/')],
  ['Lab Diamonds', base_url('diamonds/lab-diamonds-search/')],
  ['Colored Diamonds', base_url('diamonds/color-diamonds-search')],
  ['Lab Colored Diamonds', base_url('diamonds/color-labs-diamonds-search')]
 ],
 'Lab Jewelry' => [
  ['Lab Diamond Rings', base_url('diamonds/all-jewelry/9999/Rings')],
  ['Lab Diamond Earrings', base_url('diamonds/all-jewelry/9999/Earrings')],
  ['Lab Diamond Necklaces', base_url('diamonds/all-jewelry/9999/Necklaces')],
  ['Lab Diamond Bracelets', base_url('diamonds/all-jewelry/9999/Bracelets')]
 ],
 'Our Collections' => [
  ['Lab Jewelry', base_url('fine-jewelry.html')],
  ['Overnight Mountings', base_url('diamonds/overnight-mounting')],
  ['Loose Diamonds', base_url('loose-diamonds.html')],
  ['Urban Jewelry', base_url('diamonds/jwellery_men')],
  ['Richard Cannon', base_url('fine-jewelry.html')]
 ],
 'Giving Back' => [
  ['Bling for a Cause', base_url('bling-for-a-cause')],
  ['Our Impact', base_url('bling-for-a-cause')],
  ['Pick Your Stand', base_url('bling-for-a-cause')]
 ]
];
?>
<div class="db-topbar"><span>Complimentary shipping &amp; insured delivery on every order</span><a href="tel:4044424876">(404) 442-4876</a></div>
<header class="db-header" id="dbHeader">
  <a class="db-logo" href="<?=base_url()?>"><img src="<?=base_url()?>assets_new_home/img/diamond-bayou-logo.png" alt="Diamond Bayou — Bling for a Cause"></a>
  <button class="db-menu-toggle" aria-label="Open menu" aria-expanded="false"><span></span><span></span></button>
  <nav class="db-nav" aria-label="Primary navigation">
    <?php foreach($nav as $label=>$items): ?>
      <div class="db-nav-item">
        <button class="db-nav-link" type="button"><?=htmlspecialchars($label)?><span>⌄</span></button>
        <div class="db-mega"><div class="db-mega-inner">
          <p class="db-eyebrow"><?=htmlspecialchars($label)?></p>
          <div class="db-mega-links">
          <?php foreach($items as $item): ?><a href="<?=$item[1]?>"><?=$item[0]?><span>→</span></a><?php endforeach; ?>
          </div>
        </div></div>
      </div>
    <?php endforeach; ?>
  </nav>
  <div class="db-actions"><a href="<?=base_url('search')?>" aria-label="Search">⌕</a><a href="<?=base_url('wishlist')?>" aria-label="Wishlist">♡</a><a href="<?=base_url('cart')?>" aria-label="Cart">□</a></div>
</header>
<main>
<section class="db-hero" style="background-image:url('<?=base_url()?>assets_new_home/img/approved-hero.jpg')">
 <div class="db-hero-copy"><p class="db-kicker">Handcrafted to your story</p><h1>Design Your Own<br>Engagement Ring</h1><p>Bring your love to life with a handcrafted design suited to your relationship, your budget, and your style — every detail poured over by hand.</p><a class="db-btn db-btn-light" href="<?=base_url('engagement/engagement_ring_settings/0/addtoring#paginat_st')?>">Start Designing <span>→</span></a><small>Diamond Bayou&nbsp;&nbsp;—&nbsp;&nbsp;New Orleans</small></div>
</section>
<section class="db-cause-banner" aria-label="Bling for a Cause" style="background-image:url('<?=base_url()?>assets_new_home/img/cause-clean-hd.jpg')"><div><h2>Bling for a Cause</h2><p>Beauty today. A brighter tomorrow.</p></div></section>
<?php
$styles=[['Halo Rings','diamonds/engagement-rings/halo-style','style-1.jpg'],['Oval Diamond','loose-diamonds.html','style-2.jpg'],['Three Stone','jewelry/buildthree_stonesring','style-3.jpg'],['Emerald Cut','loose-diamonds.html','style-4.jpg'],['Solitaire','engagement/engagement_ring_settings/0/addtoring#paginat_st','style-5.jpg']];
$diamonds=[['Round','diamond-shape-1.jpg'],['Oval','diamond-shape-2.jpg'],['Emerald','diamond-shape-3.jpg'],['Pear','diamond-shape-4.jpg'],['Cushion','diamond-shape-5.jpg']];
?>
<section class="db-section db-styles"><div class="db-section-head"><div><h2>Shop by Style</h2><p>Every silhouette, from the quietly classic to the boldly extraordinary.</p></div><a href="<?=base_url('engagement-ring.html')?>">Explore all styles →</a></div><div class="db-five">
<?php foreach($styles as $s): ?><a class="db-tile" href="<?=base_url($s[1])?>"><div class="db-product-img"><img src="<?=base_url()?>assets_new_home/img/<?=$s[2]?>?v=2" alt="<?=$s[0]?>"></div><strong><?=$s[0]?></strong><span>→</span></a><?php endforeach; ?>
</div></section>
<section class="db-section db-soft"><div class="db-section-head"><div><h2>Shop Diamonds</h2><p>Explore five sought-after diamond shapes, selected for brilliance and beauty.</p></div><a href="<?=base_url('loose-diamonds.html')?>">Explore all diamonds →</a></div><div class="db-five db-diamonds">
<?php foreach($diamonds as $d): ?><a class="db-tile" href="<?=base_url('loose-diamonds.html')?>"><div class="db-diamond-shape"><img src="<?=base_url()?>assets_new_home/img/<?=$d[1]?>?v=2" alt="<?=$d[0]?> diamond"></div><strong><?=$d[0]?></strong><span>→</span></a><?php endforeach; ?>
</div></section>
<section class="db-section db-lab"><div class="db-section-head"><div><h2>Shop Lab Jewelry</h2><p>Exceptional brilliance. A more sustainable tomorrow.</p></div><a href="<?=base_url('fine-jewelry.html')?>">Explore all lab jewelry →</a></div><div class="db-five">
<?php $lab=[['Lab Diamond Rings','lab-diamond-ring.png','diamonds/all-jewelry/9999/Rings'],['Lab Diamond Earrings','lab-2.jpg','diamonds/all-jewelry/9999/Earrings'],['Lab Diamond Necklaces','lab-3.jpg','diamonds/all-jewelry/9999/Necklaces'],['Lab Diamond Bracelets','lab-4.jpg','diamonds/all-jewelry/9999/Bracelets'],['Lab Diamond Pendants','lab-5.jpg','diamonds/all-jewelry/9999/Necklaces']]; foreach($lab as $x): ?><a class="db-tile" href="<?=base_url($x[2])?>"><div class="db-product-img"><img src="<?=strpos($x[1],'lab-diamond')===0?base_url().'assets_new_home/img/'.$x[1]:base_url().'assets_new_home/img/'.$x[1]?>" alt="<?=$x[0]?>"></div><strong><?=$x[0]?></strong><span>→</span></a><?php endforeach; ?>
</div></section>
<section class="db-section db-collections"><div class="db-section-head"><div><h2>Our Collections</h2><p>Five trusted sources, curated into one collection — so every piece meets the same standard.</p></div><a href="<?=base_url('fine-jewelry.html')?>">Explore all collections →</a></div><div class="db-four">
<?php $cols=[['Lab Jewelry','collection-1.jpg','fine-jewelry.html'],['Overnight Mountings','collection-2.jpg','diamonds/overnight-mounting'],['Loose Diamonds','collection-3.jpg','loose-diamonds.html'],['Urban Jewelry','trending-now01.png','diamonds/jwellery_men']]; foreach($cols as $c): ?><a class="db-card" href="<?=base_url($c[2])?>"><img src="<?=base_url()?>assets_new_home/img/<?=$c[1]?>" alt="<?=$c[0]?>"><h3><?=$c[0]?></h3><p>Curated with care, quality and unmistakable Diamond Bayou character.</p><span>Shop <?=$c[0]?> →</span></a><?php endforeach; ?>
</div></section>
<section class="db-split"><div class="db-split-img" style="background-image:url('<?=base_url()?>assets_new_home/img/approved-loose-diamond.jpg')"></div><div class="db-split-copy"><p class="db-kicker clay">Certified &amp; Curated</p><h2>Loose Diamonds</h2><p>Every stone is independently certified — choose your center diamond first, then bring it to life in a setting from any of our collections.</p><ul><li>Natural, Round to Fancy Shapes <span>IGI &amp; GIA Certified</span></li><li>Lab Grown, Every Clarity <span>Independently Graded</span></li><li>Natural &amp; Lab Fancy Color <span>Rare, By Request</span></li></ul><a class="db-btn" href="<?=base_url('loose-diamonds.html')?>">Browse Loose Diamonds →</a></div></section>
<section class="db-impact" id="impact" style="background-image:url('<?=base_url()?>assets_new_home/img/impact-clean-hd.jpg')"><div><p class="db-kicker">Bling for a Cause</p><h2>Stand for Tomorrow</h2><p>Pick your style. Pick your stand. With every Diamond Bayou piece, you choose the cause your purchase supports.</p><a class="db-btn db-btn-light" href="<?=base_url('bling-for-a-cause')?>">Our Impact →</a></div><div class="db-stats"><div><b>780M</b><span>people without access to safe water</span></div><div><b>5</b><span>causes to choose from</span></div><div><b>100%</b><span>of your chosen cause allocation directed by you</span></div></div></section>
<section class="db-services"><div>◇<b>Certified Diamonds</b><span>Every stone independently graded</span></div><div>▱<b>Insured Shipping</b><span>Complimentary on every order</span></div><div>✧<b>Handcrafted With Care</b><span>Every detail finished by hand</span></div><div>♡<b>Giving Back</b><span>Every purchase supports a cause</span></div></section>
<section class="db-newsletter">
  <img class="db-newsletter-tree db-newsletter-tree-left" src="<?=base_url()?>assets_new_home/img/newsletter-left-palms.jpg" alt="Palm trees at sunset">
  <div class="db-newsletter-content">
    <p class="db-kicker">Be part of a brighter tomorrow</p>
    <h2>Join the Diamond Bayou Circle</h2>
    <p>New arrivals, styling notes, and a first look at every collection.</p>
    <form action="<?=base_url('newsletter/subscribe')?>" method="post"><input type="email" name="email" placeholder="Your email address" required><button>Subscribe →</button></form>
  </div>
  <img class="db-newsletter-tree db-newsletter-tree-right" src="<?=base_url()?>assets_new_home/img/newsletter-right-palms.jpg" alt="Palm trees at sunset">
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
    <img src="<?=base_url()?>assets_new_home/img/diamond-bayou-logo.png" alt="Diamond Bayou">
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
  <div><h4>Customer Care</h4><a href="tel:4044424876">(404) 442-4876</a><a href="<?=base_url('shipping')?>">Shipping &amp; Delivery</a><a href="<?=base_url('returns')?>">Returns &amp; Exchanges</a><a href="<?=base_url('engagement/engagement_ring_settings/0/addtoring#paginat_st')?>">Design Your Own</a><a href="<?=base_url('bling-for-a-cause')?>">Bling for a Cause</a><a href="<?=base_url('faq')?>">FAQs</a><a href="<?=base_url('my-account')?>">My Account</a></div>
  <div class="db-footer-bottom">© <?=date('Y')?> Diamond Bayou. All rights reserved.<span>New Orleans — Bling for a Cause</span></div>
</footer>
<script src="<?=base_url()?>assets_new_home/js/diamond-bayou-2026.js?v=4"></script>
</body></html>
