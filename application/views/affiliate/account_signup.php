<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-BVZP6XRWLC"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-BVZP6XRWLC');
  </script>
  <title>Diamond Bayou Reseller Landing Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    :root {
      --bg-dark: #050509;
      --bg-section: #06060b;
      --gold: #ffd966;
      --gold-deep: #f5b800;
      --text-muted: #d3d3d3;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 0;
      background: var(--bg-dark);
      color: #ffffff;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }
    .db-landing { background: var(--bg-dark); color:#fff; }
    .db-section { padding: 80px 20px; }
    .db-container { max-width: 1120px; margin: 0 auto; }
    .db-center { text-align:center; }

    /* HERO */
    .db-hero {
      background: radial-gradient(circle at top, #1c1c26 0%, #050509 55%, #000000 100%);
      padding: 110px 20px 110px;
      text-align: center;
    }
    .db-tagline {
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: var(--gold);
      margin-bottom: 10px;
    }
    .db-hero h1 {
      font-size: 42px;
      font-weight: 800;
      margin: 0 0 8px;
    }
    .db-hero h2 {
      font-size: 22px;
      font-weight: 500;
      margin: 0 0 18px;
      color: #f0f0f0;
    }
    .db-hero-sub {
      font-size: 17px;
      max-width: 780px;
      margin: 0 auto 26px;
      color: var(--text-muted);
    }
    .db-call {
      margin-top: 14px;
      font-size: 14px;
      color: #d0d0d0;
    }
    .db-meta {
      margin-top: 10px;
      font-size: 13px;
      color: #bdbdbd;
    }
    .db-meta span {
      display: inline-block;
      margin: 0 4px;
      padding: 3px 9px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.16);
    }

    /* Buttons */
    .db-buttons {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 14px;
      margin: 6px 0 10px;
    }
    .db-btn {
      padding: 13px 30px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border: none;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .db-btn-gold {
      background: linear-gradient(135deg, var(--gold), var(--gold-deep));
      color: #000;
      box-shadow: 0 10px 30px rgba(255, 217, 102, 0.35);
    }
    .db-btn-gold:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 40px rgba(255, 217, 102, 0.5);
    }
    .db-btn-outline {
      background: transparent;
      color: #fff;
      border: 1px solid #fff;
    }
    .db-btn-outline:hover { background: #111; }

    /* Section titles */
    .db-section-title {
      font-size: 32px;
      font-weight: 800;
      margin-bottom: 10px;
      text-align: center;
    }
    .db-section-sub {
      font-size: 15px;
      color: var(--text-muted);
      max-width: 640px;
      margin: 0 auto 35px;
      text-align: center;
    }

    /* Grid + cards */
    .db-grid {
      display: grid;
      gap: 22px;
    }
    .db-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .db-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }

    .db-card {
      background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.05), rgba(10, 10, 16, 0.95));
      border-radius: 18px;
      padding: 18px 16px 20px;
      border: 1px solid rgba(255, 255, 255, 0.08);
      height: 100%;
    }
    .db-card-tag {
      font-size: 11px;
      color: var(--gold);
      text-transform: uppercase;
      letter-spacing: 1.6px;
      margin-bottom: 4px;
    }
    .db-card-title {
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 6px;
    }
    .db-card-text {
      font-size: 14px;
      color: #dedede;
      line-height: 1.6;
    }

    /* Two-column section */
    .db-two-col {
      display: grid;
      grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
      gap: 40px;
      align-items: flex-start;
    }
    .db-text {
      font-size: 15px;
      color: #d5d5d5;
      line-height: 1.7;
    }
    .db-list {
      list-style: none;
      padding: 0;
      margin: 18px 0 0;
    }
    .db-list li {
      position: relative;
      padding-left: 20px;
      margin-bottom: 8px;
      font-size: 14px;
    }
    .db-list li:before {
      content: "✦";
      position: absolute;
      left: 0;
      top: 0;
      font-size: 11px;
      color: var(--gold);
    }

    /* Preview box */
    .db-preview-box {
      background: radial-gradient(circle at top, #1b1b27 0%, #050509 65%);
      border-radius: 18px;
      padding: 22px 20px;
      border: 1px solid rgba(255, 255, 255, 0.09);
      box-shadow: 0 24px 50px rgba(0, 0, 0, 0.8);
    }
    .db-preview-label {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: var(--gold);
      margin-bottom: 4px;
    }
    .db-preview-title {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 4px;
    }
    .db-line {
      height: 1px;
      background: linear-gradient(90deg, rgba(255, 255, 255, 0.25), transparent);
      margin: 10px 0 16px;
    }
    .db-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin: 10px 0 14px;
    }
    .db-chip {
      font-size: 11px;
      padding: 4px 8px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.15);
      color: #eaeaea;
    }

    /* Highlight box */
    .db-highlight {
      margin-top: 22px;
      background: linear-gradient(125deg, rgba(255, 217, 102, 0.12), rgba(255, 255, 255, 0.03));
      border-radius: 18px;
      padding: 18px 16px;
      border: 1px solid rgba(255, 217, 102, 0.4);
      font-size: 13px;
    }
    .db-highlight strong { color: var(--gold); }

    /* Chip row */
    .db-chip-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 9px;
    }
    .db-chip-pill {
      font-size: 12px;
      padding: 7px 13px;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, 0.18);
      background: rgba(255, 255, 255, 0.03);
    }

    /* Causes */
    .db-causes {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 14px;
    }
    .db-cause {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 8px 16px;
      border-radius: 999px;
      background: rgba(0, 0, 0, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.16);
      font-size: 13px;
    }

    /* Steps */
    .db-steps {
      display: grid;
      gap: 16px;
      margin-top: 20px;
    }
    .db-step {
      display: flex;
      gap: 12px;
    }
    .db-step-num {
      width: 28px;
      height: 28px;
      border-radius: 999px;
      background: linear-gradient(135deg, var(--gold), var(--gold-deep));
      color: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: 800;
      box-shadow: 0 8px 20px rgba(255, 217, 102, 0.35);
      flex-shrink: 0;
    }
    .db-step-title {
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 2px;
    }
    .db-step-text {
      font-size: 13px;
      color: #e3e3e3;
    }

    /* Checklist */
    .db-checks {
      margin-top: 18px;
      font-size: 13px;
    }
    .db-check {
      display: flex;
      gap: 7px;
      margin-bottom: 6px;
      color: #eee;
    }

    /* FAQ */
    .db-faq {
      margin-top: 24px;
      max-width: 720px;
      margin-left: auto;
      margin-right: auto;
      text-align: left;
    }
    .db-faq-item {
      border-top: 1px solid rgba(255, 255, 255, 0.15);
      padding: 10px 0;
    }
    .db-faq-q {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 3px;
    }
    .db-faq-a {
      font-size: 13px;
      color: #d8d8d8;
      line-height: 1.6;
    }

    @media (max-width: 900px) {
      .db-hero h1 { font-size: 30px; }
      .db-two-col { grid-template-columns: minmax(0, 1fr); }
      .db-grid-3, .db-grid-4 { grid-template-columns: minmax(0, 1fr); }
    }
  </style>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="db-landing">

  <!-- HERO -->
  <section class="db-hero">
    <div class="db-container">
    <div class="row justify-content-center mb-4">
        <div class="col-md-4">
            <img class="img-fluid" src="<?php echo SITE_URL ?>assets_new_home/img/logo.svg">
        </div>
    </div>
      <div class="db-tagline">Hip-Hop Jeweler • Fine Jeweler • Diamond Dealer</div>
      <h1>Start Your Jewelry Empire With Diamond Bayou</h1>
      <h2>Build a 6-Figure Hip-Hop & Fine Jewelry Brand for Only $49.99/Month</h2>
      <p class="db-hero-sub">
        Position yourself as the plug for <strong>iced-out hip-hop pieces</strong>, <strong>elegant fine jewelry</strong>, and <strong>serious diamond buyers</strong> — without buying inventory or running a warehouse.
      </p>

      <div class="db-buttons">
        <a href="<?php echo SITE_URL; ?>affiliate/account_signup_form" target="_blank"  class="db-btn db-btn-gold">Become a Diamond Bayou Reseller</a>
        <a href="#preview" class="db-btn db-btn-outline">Preview Demo Store</a>
        <a href="#download-kit" class="db-btn db-btn-outline">Download Reseller Kit</a>
      </div>

      <div class="db-call">
        Call or Text 24/7: <strong><?php echo AFFILIATE_PHONE; ?></strong>
      </div>
      <div class="db-meta">
        <span>USA</span>
        <span>No Inventory</span>
        <span>No Shipping</span>
        <span>No Experience Needed</span>
      </div>
    </div>
  </section>
  <div class="container">
    <div class="row">
        <div class="col-md-4">
            <img class="img-fluid" src="<?php echo SITE_URL ?>assets_new_home/img/affiliate_3.jpg">
        </div>
        <div class="col-md-4">
            <img class="img-fluid" src="<?php echo SITE_URL ?>assets_new_home/img/affiliate_1.jpg">
        </div>
        <div class="col-md-4">
            <img class="img-fluid" src="<?php echo SITE_URL ?>assets_new_home/img/affiliate_2.jpg">
        </div>
    </div>
  </div>
  
  <!-- WHAT YOU GET -->
  <section class="db-section" id="features">
    <div class="db-container db-center">
      <h2 class="db-section-title">✨ What You Get for Only $49.99/Month</h2>
      <p class="db-section-sub">
        One platform that lets you play three lanes at once: hip-hop jeweler, fine jeweler, and trusted diamond dealer.
      </p>

      <div class="db-grid db-grid-3">
        <div class="db-card">
          <div class="db-card-tag">Hip-Hop Drip</div>
          <div class="db-card-title">Street Culture Storefront</div>
          <div class="db-card-text">
            Cuban links, Franco chains, iced Jesus pieces, custom pendants, grills, and bold statement rings — all built to move fast on TikTok, Instagram, and in the barbershop.
          </div>
        </div>
        <div class="db-card">
          <div class="db-card-tag">Fine Jewelry</div>
          <div class="db-card-title">Luxury Boutique Online</div>
          <div class="db-card-text">
            Engagement rings, tennis bracelets, solitaire studs, wedding bands, anniversary sets, and refined gold pieces that speak to executives, couples, and professionals.
          </div>
        </div>
        <div class="db-card">
          <div class="db-card-tag">Diamond Dealer</div>
          <div class="db-card-title">Serious Stones, Serious Buyers</div>
          <div class="db-card-text">
            Access to certified center stones, halo sets, and high-ticket diamond pieces that position you as the connect for upgrades, proposals, and investment-grade jewelry.
          </div>
        </div>
      </div>

      <div class="db-highlight">
        Your store comes <strong>fully built</strong>, preloaded with inventory, and ready to accept orders on day one. <strong>You promote. We fulfill. You collect the bag.</strong>
      </div>
    </div>
  </section>
  <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-3">
            <img class="img-fluid" src="<?php echo SITE_URL ?>assets_new_home/img/affiliate_4.jpg">
        </div>
        <div class="col-md-3">
            <img class="img-fluid mt-5" src="<?php echo SITE_URL ?>assets_new_home/img/affiliate_5.jpg">
        </div>
    </div>
    <h2 class="db-section-title mt-3" style="text-align:center;">Diamond Bayou made this piece in honor of Young Scooter for his Cousin BMAC</h2>
  </div>
  <!-- BECOME NEXT JEWELER + PREVIEW -->
  <section class="db-section" style="background:var(--bg-section);" id="preview">
    <div class="db-container db-two-col">
      <div>
        <h2 class="db-section-title" style="text-align:left;">🔥 Become the NEXT Big Hip-Hop & Fine Jeweler</h2>
        <p class="db-text">
          Dream of selling Cuban links, Jesus pieces, Franco chains, iced-out pendants, and celebrity-style custom drip — but don’t have thousands to invest?
        </p>
        <p class="db-text">
          Now you don’t have to. Diamond Bayou gives you access to <strong>20,000,000+ pieces of fine and hip-hop jewelry</strong>, plus diamond-ready designs, all ready to sell under <strong>your brand</strong>.
        </p>
        <p class="db-text">
          You promote. We fulfill. <strong>You collect the bag.</strong> This is how today’s online jewelers blow up — without ever stocking inventory.
        </p>
        <ul class="db-list">
          <li>Use your brand name, logo, and story.</li>
          <li>Offer both everyday drip and once-in-a-lifetime diamond moments.</li>
          <li>Run the whole operation from your phone and laptop.</li>
        </ul>
        <div class="db-highlight">
          <strong>No experience needed:</strong> if you can post content, talk to people, and share links, you can run this business.
        </div>
      </div>

      <div class="db-preview-box">
        <div class="db-preview-label">Demo Store Preview</div>
        <div class="db-preview-title">Your Brand • Your Drip • Our Diamonds</div>
        <div class="db-line"></div>
        <div class="db-card-text">
          Imagine a storefront where the homepage hero shows a flawless engagement ring, the next section shows iced Cuban sets, and the third section showcases “Diamond Dealer Picks of the Week.”
        </div>
        <div class="db-chips">
          <span class="db-chip">Cuban Links</span>
          <span class="db-chip">Halo Engagement Rings</span>
          <span class="db-chip">Jesus Pieces</span>
          <span class="db-chip">Loose Stone Upgrades</span>
        </div>
        <div class="db-card-text">
          Drop this link in your bio, in DMs, on flyers, and inside your content. We handle the manufacturing, shipping, and customer service behind the scenes.
        </div>
        <div class="db-buttons" style="justify-content:flex-start; margin-top:10px;">
          <a href="<?php echo SITE_URL; ?>affiliate/account_signup_form" target="_blank"  class="db-btn db-btn-gold" style="font-size:13px; padding:10px 22px;">Apply & Get Your Store</a>
          <a href="#preview" class="db-btn db-btn-outline" style="font-size:13px; padding:10px 22px;">Preview Demo Store</a>
        </div>
      </div>
    </div>
  </section>
 <div class="container">
   <div class="text-center">
      <iframe width="360" height="640"
          src="https://www.youtube.com/embed/HNSkAoYb5oU"
          title="YouTube video player"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen>
      </iframe>
   </div>
 </div>

  <!-- WHY IT SELLS -->
  <section class="db-section">
    <div class="db-container">
      <h2 class="db-section-title">💎 Why Your Store Will SELL FAST</h2>
      <p class="db-section-sub">
        You’re not guessing at what people want — you’re offering what they already search for: drip, elegance, and real diamonds.
      </p>

      <div class="db-grid db-grid-3">
        <div class="db-card">
          <div class="db-card-title">✨ Ice That Hits</div>
          <div class="db-card-text">
            Chains, pendants, rings, and watches that catch the light and stop crowds. These are the screenshots-and-“Where’d you get that?” pieces.
          </div>
        </div>
        <div class="db-card">
          <div class="db-card-title">✨ Red-Carpet Fine Jewelry</div>
          <div class="db-card-text">
            Timeless designs for proposals, anniversaries, and black-tie events. Think clean lines, clean stones, and heirloom-level quality.
          </div>
        </div>
        <div class="db-card">
          <div class="db-card-title">✨ Diamond Dealer Energy</div>
          <div class="db-card-text">
            High-ticket diamond looks — center stones, upgrades, and flex pieces — that position you as the trusted connect when it’s time to do something big.
          </div>
        </div>
      </div>

      <div class="db-highlight" style="margin-top:26px;">
        Collections that convert: <strong>Radiant Reflections • Timeless Treasures • Eternal Elegance • Custom Gold & Diamond Drip</strong> — plus <strong>25% off fast-delivery jewelry</strong>, a deal buyers LOVE.
      </div>
    </div>
  </section>
  <div class="container">
    <div class="text-center">
        <iframe width="360" height="640"
            src="https://www.youtube.com/embed/7IQwtLSoAOA"
            title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen>
        </iframe>
    </div>
  </div>
  <!-- WHO IT'S FOR -->
  <section class="db-section" style="background:var(--bg-section);">
    <div class="db-container db-center">
      <h2 class="db-section-title">⚡ Launch Your Jewelry Brand — No Experience Needed</h2>
      <p class="db-section-sub">
        No employees. No warehouse. No upfront inventory cost. Just pure marketing and pure profit potential.
      </p>
      <div class="db-chip-row">
        <span class="db-chip-pill">Hustlers</span>
        <span class="db-chip-pill">TikTok Sellers</span>
        <span class="db-chip-pill">Barbers & Stylists</span>
        <span class="db-chip-pill">Artists & Creators</span>
        <span class="db-chip-pill">Students</span>
        <span class="db-chip-pill">Side-Business Entrepreneurs</span>
        <span class="db-chip-pill">Future Diamond Dealers</span>
      </div>
      <div class="db-highlight">
        If you already have attention — online or offline — Diamond Bayou lets you turn that attention into <strong>hip-hop sales, fine jewelry clients, and diamond customers</strong>.
      </div>
    </div>
  </section>

  <!-- CAUSES -->
  <section class="db-section">
    <div class="db-container db-center">
      <h2 class="db-section-title">❤️ You Sell Drip — AND Make a Difference</h2>
      <p class="db-section-sub">
        Customers can choose a cause with every purchase. Your brand isn’t just selling jewelry — it’s doing good.
      </p>
      <div class="db-causes">
        <div class="db-cause"><span>🌍</span><strong>Clean Water</strong></div>
        <div class="db-cause"><span>⚖️</span><strong>Justice</strong></div>
        <div class="db-cause"><span>🟣</span><strong>Equality</strong></div>
      </div>
      <div class="db-highlight">
        This boosts trust, brand loyalty, and conversion rates — customers feel proud to buy from you.
      </div>
    </div>
  </section>

  <!-- WHAT YOU GET LIST / DOWNLOAD -->
  <section class="db-section" id="download-kit" style="background:var(--bg-section);">
    <div class="db-container db-center">
      <h2 class="db-section-title">🔥 Join Diamond Bayou Today & Start Selling in Minutes</h2>
      <p class="db-section-sub">
        When you sign up, you instantly receive:
      </p>

      <div class="db-grid db-grid-3">
        <div class="db-card">
          <div class="db-card-title">Your Business Infrastructure</div>
          <div class="db-card-text">
            ⭐ Full reseller eCommerce site<br/>
            ⭐ Jewelry & order dashboard<br/>
            ⭐ Weekly payouts
          </div>
        </div>
        <div class="db-card">
          <div class="db-card-title">Your Product Power</div>
          <div class="db-card-text">
            ⭐ Access to 20M+ products<br/>
            ⭐ Lifetime jewelry warranty<br/>
            ⭐ Free shipping on orders
          </div>
        </div>
        <div class="db-card">
          <div class="db-card-title">Your Marketing Toolbox</div>
          <div class="db-card-text">
            ⭐ 1-on-1 reseller support<br/>
            ⭐ Daily trending content ideas<br/>
            ⭐ Social media templates
          </div>
        </div>
      </div>

      <div class="db-highlight" style="margin-top:26px;">
        This is your chance to build <strong>real wealth</strong> selling high-quality drip, fine jewelry, and diamond pieces — without ever touching inventory.
      </div>

      <div class="db-buttons" style="margin-top:26px;">
        <!-- Replace href with your real PDF link -->
        <a href="#" class="db-btn db-btn-gold" download>Download Reseller Kit</a>
        <a href="<?php echo SITE_URL; ?>affiliate/account_signup_form" target="_blank"  class="db-btn db-btn-outline">Apply to Become a Reseller</a>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="db-section" style="background:#050509;" id="apply">
    <div class="db-container db-center">
      <h2 class="db-section-title">📲 Ready to Become the Next Big Jeweler & Diamond Dealer?</h2>
      <p class="db-section-sub">
        Call or text <strong><?php echo AFFILIATE_PHONE; ?></strong> or click below to apply and start building your Diamond Bayou empire.
      </p>

      <div class="db-buttons">
        <!-- Replace href with your real application URL -->
        <a href="<?php echo SITE_URL; ?>affiliate/account_signup_form" target="_blank" class="db-btn db-btn-gold">Become a Diamond Bayou Reseller</a>
        <a href="#preview" class="db-btn db-btn-outline">Preview Demo Store</a>
      </div>

      <div class="db-faq">
        <div class="db-faq-item">
          <div class="db-faq-q">Do I need experience to start?</div>
          <div class="db-faq-a">
            No. If you can post on social media or talk to people in real life, you can run this business. We give you templates, support, and a done-for-you store.
          </div>
        </div>
        <div class="db-faq-item">
          <div class="db-faq-q">Do I have to handle inventory or shipping?</div>
          <div class="db-faq-a">
            No. Diamond Bayou manages all inventory, shipping, returns, and customer service so you can focus on marketing and growth.
          </div>
        </div>
        <div class="db-faq-item">
          <div class="db-faq-q">How much can I make?</div>
          <div class="db-faq-a">
            There is no earnings cap. Your income depends on how much attention you generate and how well you convert that into sales.
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
</body>
</html>
