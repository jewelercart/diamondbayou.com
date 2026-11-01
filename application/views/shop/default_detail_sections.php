<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Brand sections shared by Shop detail pages; product media/specs stay in the page above.
$asset = SITE_URL . 'assets_new_home/img/';
?>
<style>
.db-detail-sections { color:#152c44; }
.db-detail-sections * { box-sizing:border-box; }
.db-detail-sections .db-inner { max-width:1280px; margin:auto; padding:64px 24px; }
.db-detail-sections h2 { margin:0 0 12px; font-size:clamp(25px,3vw,39px); font-weight:500; line-height:1.15; }
.db-detail-sections h3 { margin:0 0 12px; font-size:clamp(20px,2vw,30px); font-weight:500; }
.db-detail-sections p { line-height:1.65; }
.db-detail-sections .db-center { text-align:center; }
.db-detail-sections .db-eyebrow { text-transform:uppercase; letter-spacing:.14em; font-size:12px; color:#32649a; }
.db-detail-sections .db-cta { min-height:330px; background:#f2f8fc url('<?php echo htmlspecialchars($asset . 'create-your-own-ring.png', ENT_QUOTES, 'UTF-8'); ?>') center/cover no-repeat; display:flex; align-items:center; }
.db-detail-sections .db-cta .db-inner { width:100%; }
.db-detail-sections .db-cta-copy { max-width:475px; padding:30px; background:rgba(255,255,255,.9); }
.db-detail-sections .db-actions { display:flex; flex-wrap:wrap; gap:10px; margin-top:24px; }
.db-detail-sections .db-actions a { text-decoration:none; border:1px solid #143e68; background:#143e68; color:#fff; padding:12px 20px; font-size:13px; text-transform:uppercase; }
.db-detail-sections .db-actions a + a { background:#fff; color:#143e68; }
.db-detail-sections .db-feature { display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:center; margin:44px 0; }
.db-detail-sections .db-feature:nth-of-type(even) img { order:2; }
.db-detail-sections .db-feature img { width:100%; max-height:390px; object-fit:cover; }
.db-detail-sections .db-feature p { max-width:560px; margin:0; }
.db-detail-sections .db-gallery { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-top:28px; }
.db-detail-sections .db-gallery img { width:100%; height:240px; object-fit:cover; }
.db-detail-sections .db-reviews { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-top:28px; text-align:left; }
.db-detail-sections .db-review { background:#f7f9fb; border:1px solid #e7ebef; }
.db-detail-sections .db-review img { display:block; width:100%; height:220px; object-fit:cover; }
.db-detail-sections .db-review blockquote { margin:0; padding:20px; font-size:14px; line-height:1.6; }
.db-detail-sections .db-review strong { display:block; padding:0 20px 20px; font-size:13px; }
.db-detail-sections .db-benefits { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; text-align:center; }
.db-detail-sections .db-benefits img { width:54px; height:54px; object-fit:contain; display:block; margin:0 auto 15px; }
.db-detail-sections .db-benefits span { font-size:14px; }
@media(max-width:760px) { .db-detail-sections .db-feature { grid-template-columns:1fr; gap:20px; } .db-detail-sections .db-feature:nth-of-type(even) img { order:0; } .db-detail-sections .db-gallery { grid-template-columns:repeat(2,1fr); } .db-detail-sections .db-gallery img { height:160px; } .db-detail-sections .db-reviews { grid-template-columns:1fr; } .db-detail-sections .db-benefits { grid-template-columns:repeat(2,1fr); } }
</style>
<div class="db-detail-sections">
  <section class="db-cta">
    <div class="db-inner"><div class="db-cta-copy">
      <span class="db-eyebrow">Diamond Bayou</span>
      <h2>Create Your Own Ring</h2>
      <p>Find a setting and diamond that suit your style, then bring your design to life with our team.</p>
      <div class="db-actions">
        <a href="<?php echo htmlspecialchars(SITE_URL . 'engagement/engagement_ring_settings/0/addtoring#paginat_st', ENT_QUOTES, 'UTF-8'); ?>">Shop Settings</a>
        <a href="<?php echo htmlspecialchars(SITE_URL . 'loose-diamonds.html', ENT_QUOTES, 'UTF-8'); ?>">Shop Diamonds</a>
      </div>
    </div></div>
  </section>

  <section class="db-inner">
    <div class="db-center"><span class="db-eyebrow">Our values</span><h2>Diamond Bayou Mission</h2></div>
    <div class="db-feature">
      <img src="<?php echo htmlspecialchars($asset . 'mission1.JPG', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Diamond Bayou jewelry">
      <div><h3>Beyond Conflict Free</h3><span class="db-eyebrow">Setting a higher ethical standard</span><p>We work to source diamonds with care for people and the environment, and seek partners who share those standards.</p></div>
    </div>
    <div class="db-feature">
      <img src="<?php echo htmlspecialchars($asset . 'mission2.JPG', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Precious metal jewelry">
      <div><h3>Recycled Precious Metals</h3><span class="db-eyebrow">Responsibly sourced</span><p>We value recycled precious metals and responsible sourcing throughout the jewelry-making process.</p></div>
    </div>
    <div class="db-feature">
      <img src="<?php echo htmlspecialchars($asset . 'mission3.JPG', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Giving back">
      <div><h3>Giving Back</h3><span class="db-eyebrow">Support for causes that matter</span><p>Every order helps support the charitable work at the heart of Diamond Bayou.</p></div>
    </div>
  </section>

  <section class="db-inner db-center">
    <span class="db-eyebrow">Customer stories</span><h2>People's Choice</h2>
    <p>See the moments our customers have shared.</p>
    <div class="db-reviews">
      <div class="db-review"><img src="<?php echo htmlspecialchars($asset . 'people-choice1-1.png', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Customer engagement ring"><blockquote>The customer service was exceptional, and the engagement ring exceeded our expectations.</blockquote><strong>Emily &amp; Robert</strong></div>
      <div class="db-review"><img src="<?php echo htmlspecialchars($asset . 'people-choice2-1.jpg', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Customer ring"><blockquote>The quality and brilliance of the diamond are unmatched. We couldn't be happier.</blockquote><strong>Diamond Bayou customer</strong></div>
      <div class="db-review"><img src="<?php echo htmlspecialchars($asset . 'people-choice3-1.jpg', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Customer jewelry"><blockquote>We found the perfect ring that fit our budget and style.</blockquote><strong>Diamond Bayou customer</strong></div>
    </div>
  </section>

  <section class="db-inner db-center">
    <span class="db-eyebrow">Diamond Bayou</span><h2>Sparkle or It Didn't Happen</h2>
    <p>See the moments and jewelry our community loves to share.</p>
    <div class="db-gallery">
      <?php foreach (array('sparkle-happen01.png', 'sparkle-happen02.png', 'sparkle-happen03.png', 'sparkle-happen04.png') as $file) { ?>
        <img src="<?php echo htmlspecialchars($asset . $file, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="Diamond Bayou customer moment">
      <?php } ?>
    </div>
  </section>

  <section class="db-inner db-center">
    <h2>Experience Diamond Bayou</h2>
    <p>Personal service to help you find your piece of jewelry.</p>
    <div class="db-benefits">
      <div><img src="<?php echo htmlspecialchars($asset . 'icone/express-delivery1.svg', ENT_QUOTES, 'UTF-8'); ?>" alt=""><span>Free Delivery</span></div>
      <div><img src="<?php echo htmlspecialchars($asset . 'icone/life-time-warranty.svg', ENT_QUOTES, 'UTF-8'); ?>" alt=""><span>Lifetime Warranty</span></div>
      <div><img src="<?php echo htmlspecialchars($asset . 'icone/express-delivery-ring.svg', ENT_QUOTES, 'UTF-8'); ?>" alt=""><span>Ring Sizing Support</span></div>
      <div><img src="<?php echo htmlspecialchars($asset . 'icone/certified.svg', ENT_QUOTES, 'UTF-8'); ?>" alt=""><span>Certified Diamonds</span></div>
    </div>
  </section>
</div>
