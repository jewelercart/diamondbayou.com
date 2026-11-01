<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ===== Custom Jewelry: service landing page ===== -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-copy">
      <span class="eyebrow">Custom Jewelry &middot; Atlanta</span>
      <h1 class="hero-title">Made for <strong>Your Story</strong></h1>
      <p class="hero-lede">Custom engagement rings and fine jewelry, designed with you and crafted just for you.</p>
      <p class="hero-text">You bring the idea: a sketch, a photo, a feeling, or grandma's old ring. We bring diamonds from New York's Diamond District and the craft to turn it into something no one else in the world is wearing.</p>
      <div class="hero-actions">
        <a class="btn btn-copper" href="<?= site_url('design-your-dream-piece') ?>">Start Your Design Now <svg class="icon"><use href="#i-arrow"/></svg></a>
        <a class="btn btn-outline" href="#how-it-works">See How It Works</a>
      </div>
      <p class="hero-note">No obligation &middot; Takes just a few minutes</p>
    </div>
    <div class="hero-photo hero-photo--soft photo" style="background-image:url('<?= base_url('assets/custom_design/img/custom-hero-rings.jpg') ?>')" role="img" aria-label="Hand wearing five diamond engagement rings in oval, radiant, pear and cushion cuts"></div>
  </div>
</section>

<section class="trust-bar" aria-label="Why Diamond Bayou">
  <div class="wrap">
    <div class="trust-item"><svg class="icon"><use href="#i-pin"/></svg><span><strong>Atlanta Based</strong>Local, personal service</span></div>
    <div class="trust-item"><svg class="icon"><use href="#i-diamond"/></svg><span><strong>NYC Diamond District</strong>Where our stones are sourced</span></div>
    <div class="trust-item"><svg class="icon"><use href="#i-shield"/></svg><span><strong>No Middleman</strong>From the maker straight to you</span></div>
    <div class="trust-item"><svg class="icon"><use href="#i-heart"/></svg><span><strong>Bling for a Cause</strong>Every piece gives back</span></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">What We Create</span>
      <h2 class="section-title">If You Can Dream It, We Can Make It</h2>
      <hr class="rule">
      <p class="section-sub">From the ring that starts forever to the pendant that tells your story.</p>
    </div>
    <div class="create-grid">
      <a class="create-card" href="<?= site_url('design-your-dream-piece') ?>?piece=Engagement%20Ring">
        <svg class="icon"><use href="#i-ring"/></svg>
        <h3>Engagement Rings</h3>
        <p>Choose every detail, from the center stone's shape to the band, so the ring is as unique as your love story.</p>
        <span class="create-link">Start this design <svg class="icon"><use href="#i-arrow"/></svg></span>
      </a>
      <a class="create-card" href="<?= site_url('design-your-dream-piece') ?>?piece=Wedding%20Band">
        <svg class="icon"><use href="#i-bands"/></svg>
        <h3>Wedding Bands</h3>
        <p>Bands that fit your engagement ring perfectly, or matching sets made for the two of you.</p>
        <span class="create-link">Start this design <svg class="icon"><use href="#i-arrow"/></svg></span>
      </a>
      <a class="create-card" href="<?= site_url('design-your-dream-piece') ?>?piece=Necklace%20%2F%20Pendant">
        <svg class="icon"><use href="#i-pendant"/></svg>
        <h3>Pendants &amp; Necklaces</h3>
        <p>Initials, names, symbols, logos or a piece that marks a milestone, in gold and diamonds.</p>
        <span class="create-link">Start this design <svg class="icon"><use href="#i-arrow"/></svg></span>
      </a>
      <a class="create-card" href="<?= site_url('design-your-dream-piece') ?>?piece=Earrings">
        <svg class="icon"><use href="#i-earrings"/></svg>
        <h3>Earrings</h3>
        <p>Studs, hoops and drops, designed to match your style or complete a set.</p>
        <span class="create-link">Start this design <svg class="icon"><use href="#i-arrow"/></svg></span>
      </a>
      <a class="create-card" href="<?= site_url('design-your-dream-piece') ?>?piece=Bracelet">
        <svg class="icon"><use href="#i-bracelet"/></svg>
        <h3>Bracelets &amp; Chains</h3>
        <p>Tennis bracelets, cuban links and custom chains, built to the length, weight and sparkle you want.</p>
        <span class="create-link">Start this design <svg class="icon"><use href="#i-arrow"/></svg></span>
      </a>
      <a class="create-card" href="<?= site_url('design-your-dream-piece') ?>?piece=Redesign%20My%20Jewelry">
        <svg class="icon"><use href="#i-key"/></svg>
        <h3>Heirloom Redesign</h3>
        <p>Give a family piece new life. Tell us about the jewelry you have and what you'd love it to become.</p>
        <span class="create-link">Start this design <svg class="icon"><use href="#i-arrow"/></svg></span>
      </a>
    </div>
  </div>
</section>

<section class="section" id="real-custom-work" style="background:var(--cream);">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">Real Work, Real Clients</span>
      <h2 class="section-title">A Look At What We've Made</h2>
      <hr class="rule">
      <p class="section-sub">From a tribute piece for a rising artist's family to the engagement rings that started forever.</p>
    </div>

    <div style="max-width:900px;margin:0 auto 56px;">
      <p style="text-align:center;font-size:14px;color:var(--ink);opacity:0.7;margin-bottom:20px;">
        This custom pendant was designed for a family member of a rising hip-hop artist &mdash; from the
        client's own reference photo to a fully rendered, diamond-encrusted final design.
      </p>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;">
        <figure style="margin:0;">
          <img loading="lazy" src="<?= base_url('assets/custom_design/img/custom-memorial-reference.jpg') ?>" alt="Reference photo used for a custom memorial pendant design" style="width:100%;height:auto;border-radius:8px;">
          <figcaption style="text-align:center;font-size:12.5px;margin-top:10px;color:var(--ink);opacity:0.65;">The reference photo</figcaption>
        </figure>
        <figure style="margin:0;">
          <img loading="lazy" src="<?= base_url('assets/custom_design/img/custom-memorial-render.jpg') ?>" alt="Finished CAD render of a custom diamond memorial pendant" style="width:100%;height:auto;border-radius:8px;">
          <figcaption style="text-align:center;font-size:12.5px;margin-top:10px;color:var(--ink);opacity:0.65;">The finished design</figcaption>
        </figure>
      </div>
    </div>

    <div style="max-width:1100px;margin:0 auto;">
      <p style="text-align:center;font-size:14px;color:var(--ink);opacity:0.7;margin-bottom:20px;">
        A few of the engagement rings we've had the privilege of setting.
      </p>
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;">
        <img loading="lazy" src="<?= base_url('assets/custom_design/img/engagement-round-halo.jpg') ?>" alt="Round brilliant diamond halo engagement ring" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;">
        <img loading="lazy" src="<?= base_url('assets/custom_design/img/engagement-oval-halo.jpg') ?>" alt="Oval diamond halo engagement ring held near flowers" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;">
        <img loading="lazy" src="<?= base_url('assets/custom_design/img/engagement-emerald-three-stone.jpg') ?>" alt="Emerald cut diamond three-stone engagement ring" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;">
        <img loading="lazy" src="<?= base_url('assets/custom_design/img/engagement-cushion-solitaire.jpg') ?>" alt="Cushion cut diamond solitaire engagement ring close-up" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;">
      </div>
    </div>
  </div>
</section>

<section class="section how-section" id="how-it-works">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">How It Works</span>
      <h2 class="section-title">From Idea to Heirloom in Four Steps</h2>
      <hr class="rule">
      <p class="section-sub">No design experience needed. Just tell us what you love.</p>
    </div>
    <ol class="how-steps">
      <li>
        <span class="how-num">1</span>
        <h3>Share Your Vision</h3>
        <p>Answer a few quick questions about the occasion, metal, stones and budget. Add photos or sketches if you have them.</p>
      </li>
      <li>
        <span class="how-num">2</span>
        <h3>Design Together</h3>
        <p>A Diamond Bayou designer reviews your ideas, suggests the best stones for your budget and refines the details with you.</p>
      </li>
      <li>
        <span class="how-num">3</span>
        <h3>Approve Your Quote</h3>
        <p>You get a clear quote for your one-of-a-kind piece. Nothing is made until you love it and say yes.</p>
      </li>
      <li>
        <span class="how-num">4</span>
        <h3>We Craft It, You Give Back</h3>
        <p>Your piece is made just for you, and part of your order supports the cause you choose.</p>
      </li>
    </ol>
    <div class="center-cta">
      <a class="btn btn-copper" href="<?= site_url('design-your-dream-piece') ?>">Start Your Design Now <svg class="icon"><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</section>

<section class="split">
  <div class="photo-duo">
    <figure>
      <img src="<?= base_url('assets/custom_design/img/custom-pendant-jesus.jpg') ?>" alt="Custom yellow gold and diamond Jesus piece pendant" loading="lazy">
      <figcaption>Custom Pendant</figcaption>
    </figure>
    <figure>
      <img src="<?= base_url('assets/custom_design/img/custom-ring-cushion.jpg') ?>" alt="Cushion cut diamond engagement ring with pavé band" loading="lazy">
      <figcaption>Custom Engagement Ring</figcaption>
    </figure>
  </div>
  <div class="split-copy">
    <span class="eyebrow">Why Diamond Bayou</span>
    <h2>Luxury Without<br>the Middleman</h2>
    <hr class="rule">
    <ul class="why-list">
      <li><svg class="icon"><use href="#i-diamond"/></svg><span><strong>Sourced from New York's Diamond District.</strong> Access to a wide selection of diamonds and gemstones to match your vision and budget.</span></li>
      <li><svg class="icon"><use href="#i-shield"/></svg><span><strong>Direct from the maker.</strong> We skip the middleman, so more of your budget goes into the piece itself.</span></li>
      <li><svg class="icon"><use href="#i-lab"/></svg><span><strong>Natural or lab-grown, your choice.</strong> We'll explain the difference honestly and help you choose what's right for you.</span></li>
      <li><svg class="icon"><use href="#i-sparkle"/></svg><span><strong>Truly one of a kind.</strong> Every custom piece is made for you, not pulled from a shelf.</span></li>
    </ul>
    <a class="btn btn-copper" href="<?= site_url('design-your-dream-piece') ?>">Start Your Design Now <svg class="icon"><use href="#i-arrow"/></svg></a>
  </div>
</section>

<section class="section inspire-section">
  <div class="wrap inspire-inner">
    <div class="inspire-copy">
      <span class="eyebrow">Bring Your Inspiration</span>
      <h2 class="section-title" style="text-align:left">Start With What You Love</h2>
      <hr class="rule">
      <p>A screenshot you saved, a Pinterest board, a sketch on a napkin, or just a feeling. Every idea is a great place to start.</p>
      <p>Upload your photos when you start your design, and describe it in your own words. We'll take it from there and make sure every detail feels like you.</p>
      <ul class="check-list">
        <li>Upload up to 5 photos or sketches</li>
        <li>Pick your metal, stone, shape and size</li>
        <li>Set a budget that works for you</li>
        <li>Choose how we contact you: email, phone, text or video</li>
      </ul>
    </div>
    <div class="inspire-photo photo" style="background-image:url('<?= base_url('assets/custom_design/img/custom-inspiration.jpg') ?>')" role="img" aria-label="Hand wearing delicate gold rings"></div>
  </div>
</section>

<section class="cause-band">
  <div class="photo" style="background-image:url('<?= base_url('assets/custom_design/img/custom-heirloom.jpg') ?>')" role="img" aria-label="Hand with engagement ring resting on a partner's shoulder"></div>
  <div class="wrap">
    <span class="eyebrow">Bling for a Cause</span>
    <h2>Your Dream Piece<br>Does Good, Too</h2>
    <p>Every custom piece gives back. Choose Clean Water, Clean Air, Education, Poverty or Hunger, and 2.5% of your order goes to that cause.</p>
    <a class="btn btn-outline" href="<?= site_url('giving-back') ?>">Learn About Giving Back <svg class="icon"><use href="#i-arrow"/></svg></a>
  </div>
</section>

<section class="section">
  <div class="wrap faq-wrap">
    <div class="section-head">
      <span class="eyebrow">Questions</span>
      <h2 class="section-title">Custom Jewelry FAQ</h2>
      <hr class="rule">
    </div>
    <div class="faq">
      <details>
        <summary>Does it cost anything to start a design?</summary>
        <p>No. Sharing your ideas and getting a quote is free, with no obligation. You only move forward if you love the design and the price.</p>
      </details>
      <details>
        <summary>I don't have a design yet. Can I still start?</summary>
        <p>Absolutely. Most people start with just an idea or a photo they like. Our designers help with the rest, including the stone, shape, metal and details.</p>
      </details>
      <details>
        <summary>Can you redesign a piece I already own?</summary>
        <p>Yes. Choose &ldquo;Redesign My Jewelry&rdquo; when you start your design, and tell us about the piece you have and what you'd like it to become.</p>
      </details>
      <details>
        <summary>Do you offer natural and lab-grown diamonds?</summary>
        <p>Yes, both. We'll walk you through the differences in look, value and price so you can choose with confidence.</p>
      </details>
      <details>
        <summary>What budget do I need?</summary>
        <p>Custom doesn't have to mean out of reach. Tell us your budget, and we'll recommend stones and materials that get you the most beautiful piece for it.</p>
      </details>
      <details>
        <summary>How long does a custom piece take?</summary>
        <p>It depends on the design. If you have a date in mind, like a proposal, anniversary or birthday, add it when you start your design and we'll tell you what's possible.</p>
      </details>
    </div>
  </div>
</section>

<section class="final-cta">
  <div class="wrap">
    <h2>Your Dream Piece Starts With One Click</h2>
    <p class="final-sub">Tell us your idea today. It takes just a few minutes, and there's no obligation.</p>
    <a class="btn btn-copper btn-lg" href="<?= site_url('design-your-dream-piece') ?>">Start Your Design Now <svg class="icon"><use href="#i-arrow"/></svg></a>
    <p class="final-meta"><svg class="icon"><use href="#i-pin"/></svg> Atlanta Based &middot; Sourced from New York's Diamond District</p>
  </div>
</section>
