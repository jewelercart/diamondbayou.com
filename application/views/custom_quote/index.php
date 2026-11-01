<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ===== Custom Jewelry: 7-step request ===== -->
<section class="hero hero--compact">
  <div class="wrap hero-compact-inner">
    <span class="eyebrow">Custom Jewelry</span>
    <h1 class="hero-title">Design Your <strong>Dream Piece</strong></h1>
    <p class="hero-lede">Your story, handcrafted in diamonds and gold.</p>
    <p class="hero-meta"><svg class="icon"><use href="#i-pin"/></svg> Atlanta Based &middot; Sourced from New York's Diamond District</p>
  </div>
</section>

<section class="section quote-section">
  <div class="wrap quote-layout">
    <div class="quote-main">
      <ol class="qprog" aria-label="Progress">
      <li class="qprog-step" data-step="1"><span class="qprog-dot">1</span><span class="qprog-label">Occasion</span></li>
      <li class="qprog-step" data-step="2"><span class="qprog-dot">2</span><span class="qprog-label">Piece</span></li>
      <li class="qprog-step" data-step="3"><span class="qprog-dot">3</span><span class="qprog-label">Metal</span></li>
      <li class="qprog-step" data-step="4"><span class="qprog-dot">4</span><span class="qprog-label">Stones</span></li>
      <li class="qprog-step" data-step="5"><span class="qprog-dot">5</span><span class="qprog-label">Your Vision</span></li>
      <li class="qprog-step" data-step="6"><span class="qprog-dot">6</span><span class="qprog-label">Budget</span></li>
      <li class="qprog-step" data-step="7"><span class="qprog-dot">7</span><span class="qprog-label">Contact</span></li>
      </ol>
      <div class="qprog-bar" aria-hidden="true"><span></span></div>

      <form class="qform" id="custom-quote" method="post" action="<?= site_url('design-your-dream-piece/submit') ?>" enctype="multipart/form-data" data-endpoint="<?= site_url('design-your-dream-piece/submit') ?>" novalidate>
        <?php if ($this->config->item('csrf_protection')): ?><input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>"><?php endif; ?>
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

        <fieldset class="qstep" data-step="1">
          <legend class="qstep-head"><span class="qstep-num">Step 1 of 7</span><span class="qstep-title">What's the occasion?</span></legend>
          <p class="qstep-sub">Every custom piece starts with a moment. What are we celebrating?</p>
<div class="opt-grid" role="radiogroup">
  <label class="opt"><input type="radio" name="occasion" value="Engagement" required><span class="opt-card"><svg class="opt-icon"><use href="#i-ring"/></svg><span class="opt-label">Engagement</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Wedding" required><span class="opt-card"><svg class="opt-icon"><use href="#i-bands"/></svg><span class="opt-label">Wedding</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Anniversary" required><span class="opt-card"><svg class="opt-icon"><use href="#i-heart"/></svg><span class="opt-label">Anniversary</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Birthday" required><span class="opt-card"><svg class="opt-icon"><use href="#i-cake"/></svg><span class="opt-label">Birthday</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Holiday" required><span class="opt-card"><svg class="opt-icon"><use href="#i-gift"/></svg><span class="opt-label">Holiday</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Family Heirloom" required><span class="opt-card"><svg class="opt-icon"><use href="#i-key"/></svg><span class="opt-label">Family Heirloom</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Personal" required><span class="opt-card"><svg class="opt-icon"><use href="#i-sparkle"/></svg><span class="opt-label">Just for Me</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Commemorate" required><span class="opt-card"><svg class="opt-icon"><use href="#i-medal"/></svg><span class="opt-label">Commemorate</span></span></label>
  <label class="opt"><input type="radio" name="occasion" value="Other" required><span class="opt-card"><svg class="opt-icon"><use href="#i-dots"/></svg><span class="opt-label">Other</span></span></label>
</div>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <fieldset class="qstep" data-step="2" hidden>
          <legend class="qstep-head"><span class="qstep-num">Step 2 of 7</span><span class="qstep-title">What would you like us to create?</span></legend>
          <p class="qstep-sub">Choose the type of piece. You can describe the details in step 5.</p>
<div class="opt-grid" role="radiogroup">
  <label class="opt"><input type="radio" name="piece_type" value="Engagement Ring" required><span class="opt-card"><svg class="opt-icon"><use href="#i-ring"/></svg><span class="opt-label">Engagement Ring</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Wedding Band" required><span class="opt-card"><svg class="opt-icon"><use href="#i-bands"/></svg><span class="opt-label">Wedding Band</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Fashion Ring" required><span class="opt-card"><svg class="opt-icon"><use href="#i-gem"/></svg><span class="opt-label">Fashion Ring</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Necklace / Pendant" required><span class="opt-card"><svg class="opt-icon"><use href="#i-pendant"/></svg><span class="opt-label">Necklace or Pendant</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Earrings" required><span class="opt-card"><svg class="opt-icon"><use href="#i-earrings"/></svg><span class="opt-label">Earrings</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Bracelet" required><span class="opt-card"><svg class="opt-icon"><use href="#i-bracelet"/></svg><span class="opt-label">Bracelet</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Chain" required><span class="opt-card"><svg class="opt-icon"><use href="#i-chain"/></svg><span class="opt-label">Chain</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Redesign My Jewelry" required><span class="opt-card"><svg class="opt-icon"><use href="#i-key"/></svg><span class="opt-label">Redesign My Jewelry</span><span class="opt-sub">Remake a piece you own</span></span></label>
  <label class="opt"><input type="radio" name="piece_type" value="Something Else" required><span class="opt-card"><svg class="opt-icon"><use href="#i-sparkle"/></svg><span class="opt-label">Something Else</span></span></label>
</div>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <fieldset class="qstep" data-step="3" hidden>
          <legend class="qstep-head"><span class="qstep-num">Step 3 of 7</span><span class="qstep-title">Choose your metal</span></legend>
          <p class="qstep-sub">Not sure? Pick &ldquo;Help Me Choose&rdquo; and our designers will guide you.</p>
<div class="opt-grid opt-grid--3" role="radiogroup">
  <label class="opt"><input type="radio" name="metal" value="Yellow Gold" required><span class="opt-card"><span class="swatch" style="background:linear-gradient(135deg,#F3D98B,#C08F2E)"></span><span class="opt-label">Yellow Gold</span></span></label>
  <label class="opt"><input type="radio" name="metal" value="White Gold" required><span class="opt-card"><span class="swatch" style="background:linear-gradient(135deg,#FAFAF8,#C4C6C9)"></span><span class="opt-label">White Gold</span></span></label>
  <label class="opt"><input type="radio" name="metal" value="Rose Gold" required><span class="opt-card"><span class="swatch" style="background:linear-gradient(135deg,#F6CDB6,#B9765A)"></span><span class="opt-label">Rose Gold</span></span></label>
  <label class="opt"><input type="radio" name="metal" value="Platinum" required><span class="opt-card"><span class="swatch" style="background:linear-gradient(135deg,#EEEDEB,#9FA2A6)"></span><span class="opt-label">Platinum</span><span class="opt-sub">Most durable</span></span></label>
  <label class="opt"><input type="radio" name="metal" value="Two-Tone" required><span class="opt-card"><span class="swatch swatch--split"></span><span class="opt-label">Two-Tone / Mixed</span></span></label>
  <label class="opt"><input type="radio" name="metal" value="Not sure" required><span class="opt-card"><svg class="opt-icon"><use href="#i-question"/></svg><span class="opt-label">Help Me Choose</span></span></label>
</div>
          <div class="qfield qfield--karat" data-show-when="metal:Yellow Gold,White Gold,Rose Gold,Two-Tone">
            <span class="qlabel">Gold karat</span>
<div class="chip-row" role="radiogroup">
  <label class="chip"><input type="radio" name="karat" value="10K"><span>10K</span></label>
  <label class="chip"><input type="radio" name="karat" value="14K"><span>14K</span></label>
  <label class="chip"><input type="radio" name="karat" value="18K"><span>18K</span></label>
  <label class="chip"><input type="radio" name="karat" value="Not sure"><span>Not sure</span></label>
</div>
          </div>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <fieldset class="qstep" data-step="4" hidden>
          <legend class="qstep-head"><span class="qstep-num">Step 4 of 7</span><span class="qstep-title">Choose your stones</span></legend>
          <p class="qstep-sub">Natural and lab-grown diamonds, sourced from New York's Diamond District.</p>
<div class="opt-grid opt-grid--3" role="radiogroup">
  <label class="opt"><input type="radio" name="stone_type" value="Natural Diamond" required><span class="opt-card"><svg class="opt-icon"><use href="#i-diamond"/></svg><span class="opt-label">Natural Diamond</span></span></label>
  <label class="opt"><input type="radio" name="stone_type" value="Lab-Grown Diamond" required><span class="opt-card"><svg class="opt-icon"><use href="#i-lab"/></svg><span class="opt-label">Lab-Grown Diamond</span></span></label>
  <label class="opt"><input type="radio" name="stone_type" value="Colored Gemstone" required><span class="opt-card"><svg class="opt-icon"><use href="#i-gem"/></svg><span class="opt-label">Colored Gemstone</span><span class="opt-sub">Sapphire, emerald, ruby…</span></span></label>
  <label class="opt"><input type="radio" name="stone_type" value="Moissanite" required><span class="opt-card"><svg class="opt-icon"><use href="#i-sparkle"/></svg><span class="opt-label">Moissanite</span></span></label>
  <label class="opt"><input type="radio" name="stone_type" value="No Stones" required><span class="opt-card"><svg class="opt-icon"><use href="#i-none"/></svg><span class="opt-label">No Stones</span><span class="opt-sub">Metal only</span></span></label>
  <label class="opt"><input type="radio" name="stone_type" value="Not sure" required><span class="opt-card"><svg class="opt-icon"><use href="#i-question"/></svg><span class="opt-label">Help Me Choose</span></span></label>
</div>
          <div class="qfield" data-show-when="stone_type:Natural Diamond,Lab-Grown Diamond,Colored Gemstone,Moissanite,Not sure">
            <span class="qlabel">Center stone shape</span>
<div class="opt-grid opt-grid--shapes" role="radiogroup">
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Round"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><circle cx="20" cy="20" r="15"/><circle cx="20" cy="20" r="7"/><path d="M20 5v8M20 27v8M5 20h8M27 20h8M9.4 9.4l5.6 5.6M25 25l5.6 5.6M30.6 9.4 25 15M15 25l-5.6 5.6"/></svg><span class="opt-label">Round</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Oval"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><ellipse cx="20" cy="20" rx="11" ry="16"/><ellipse cx="20" cy="20" rx="5" ry="8"/><path d="M20 4v8M20 28v8M9 20h6M25 20h6"/></svg><span class="opt-label">Oval</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Emerald"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><path d="M13 4h14l5 5v22l-5 5H13l-5-5V9Z"/><path d="M15 9h10l2 2v18l-2 2H15l-2-2V11Z"/></svg><span class="opt-label">Emerald</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Princess"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><rect x="6" y="6" width="28" height="28"/><path d="M6 6l28 28M34 6 6 34"/><rect x="13" y="13" width="14" height="14"/></svg><span class="opt-label">Princess</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Cushion"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><rect x="6" y="6" width="28" height="28" rx="8"/><rect x="13" y="13" width="14" height="14" rx="4"/><path d="M8 8l5 5M32 8l-5 5M8 32l5-5M32 32l-5-5"/></svg><span class="opt-label">Cushion</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Pear"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><path d="M20 4c6 8 12 14 12 21a12 12 0 0 1-24 0c0-7 6-13 12-21Z"/><path d="M20 12c3 5 6 9 6 13a6 6 0 0 1-12 0c0-4 3-8 6-13Z"/></svg><span class="opt-label">Pear</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Marquise"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><path d="M20 3c9 8 11 13 11 17s-2 9-11 17C11 29 9 24 9 20s2-9 11-17Z"/><path d="M20 11c4 4 5 6.5 5 9s-1 5-5 9c-4-4-5-6.5-5-9s1-5 5-9Z"/></svg><span class="opt-label">Marquise</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Radiant"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><path d="M12 4h16l4 4v24l-4 4H12l-4-4V8Z"/><path d="M8 8l24 24M32 8 8 32"/></svg><span class="opt-label">Radiant</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Asscher"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><path d="M13 6h14l7 7v14l-7 7H13l-7-7V13Z"/><path d="M15.5 11h9l4.5 4.5v9L24.5 29h-9L11 24.5v-9Z"/></svg><span class="opt-label">Asscher</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Heart"><span class="opt-card"><svg class="opt-icon" viewBox="0 0 40 40"><path d="M20 34S5 25 5 14.5A7.5 7.5 0 0 1 20 11a7.5 7.5 0 0 1 15 3.5C35 25 20 34 20 34Z"/><path d="M20 27s-7-4.5-7-9.5A3.5 3.5 0 0 1 20 16a3.5 3.5 0 0 1 7 1.5c0 5-7 9.5-7 9.5Z"/></svg><span class="opt-label">Heart</span></span></label>
  <label class="opt opt--sm"><input type="radio" name="stone_shape" value="Not sure"><span class="opt-card"><svg class="opt-icon"><use href="#i-question"/></svg><span class="opt-label">Not sure</span></span></label>
</div>
          </div>
          <div class="qfield" data-show-when="stone_type:Natural Diamond,Lab-Grown Diamond,Colored Gemstone,Moissanite,Not sure">
            <span class="qlabel">Approximate size (carat)</span>
<div class="chip-row" role="radiogroup">
  <label class="chip"><input type="radio" name="carat" value="Under 0.5 ct"><span>Under 0.5</span></label>
  <label class="chip"><input type="radio" name="carat" value="0.5 – 1 ct"><span>0.5 – 1</span></label>
  <label class="chip"><input type="radio" name="carat" value="1 – 1.5 ct"><span>1 – 1.5</span></label>
  <label class="chip"><input type="radio" name="carat" value="1.5 – 2 ct"><span>1.5 – 2</span></label>
  <label class="chip"><input type="radio" name="carat" value="2 – 3 ct"><span>2 – 3</span></label>
  <label class="chip"><input type="radio" name="carat" value="3+ ct"><span>3+</span></label>
  <label class="chip"><input type="radio" name="carat" value="Not sure"><span>Not sure</span></label>
</div>
          </div>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <fieldset class="qstep" data-step="5" hidden>
          <legend class="qstep-head"><span class="qstep-num">Step 5 of 7</span><span class="qstep-title">Share your vision</span></legend>
          <p class="qstep-sub">Describe it in your own words and add any photos, sketches or screenshots you love.</p>
          <div class="qfield">
            <label class="qlabel" for="q-desc">Describe your dream piece</label>
            <textarea id="q-desc" name="description" rows="5" maxlength="2000" placeholder="Tell us the style, details you love, who it's for, and any story behind it. e.g. 'A vintage-inspired oval halo with a hidden sapphire, thin pavé band.'"></textarea>
            <span class="qhint"><span data-count>0</span>/2000</span>
          </div>
          <div class="qfield">
            <span class="qlabel">Inspiration photos <span class="qopt">(optional, up to 5)</span></span>
            <label class="dropzone" for="q-files">
              <svg class="icon"><use href="#i-upload"/></svg>
              <span><strong>Upload photos or sketches</strong><br>Drag &amp; drop or tap to browse · JPG, PNG, WEBP or PDF · 10 MB max each</span>
            </label>
            <input id="q-files" class="sr-only" type="file" name="inspiration[]" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf" multiple>
            <ul class="thumbs" aria-live="polite"></ul>
          </div>
          <div class="qrow">
            <div class="qfield" data-show-when="piece_type:Engagement Ring,Wedding Band,Fashion Ring">
              <label class="qlabel" for="q-size">Ring size</label>
              <select id="q-size" name="ring_size">
                <option value="">Select size</option>
                <option>Not sure</option>
                <option>3</option>
                <option>3.5</option>
                <option>4</option>
                <option>4.5</option>
                <option>5</option>
                <option>5.5</option>
                <option>6</option>
                <option>6.5</option>
                <option>7</option>
                <option>7.5</option>
                <option>8</option>
                <option>8.5</option>
                <option>9</option>
                <option>9.5</option>
                <option>10</option>
                <option>10.5</option>
                <option>11</option>
                <option>11.5</option>
                <option>12</option>
                <option>12.5</option>
                <option>13</option>
              </select>
            </div>
            <div class="qfield">
              <label class="qlabel" for="q-engrave">Engraving <span class="qopt">(optional)</span></label>
              <input id="q-engrave" name="engraving" type="text" maxlength="40" placeholder="e.g. Forever &amp; Always">
            </div>
          </div>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <fieldset class="qstep" data-step="6" hidden>
          <legend class="qstep-head"><span class="qstep-num">Step 6 of 7</span><span class="qstep-title">Budget &amp; timeline</span></legend>
          <p class="qstep-sub">This helps us recommend the right stones and materials. There's no obligation.</p>
          <div class="qfield">
            <span class="qlabel">Budget</span>
<div class="chip-row" role="radiogroup">
  <label class="chip"><input type="radio" name="budget" value="Under $1,500"><span>Under $1,500</span></label>
  <label class="chip"><input type="radio" name="budget" value="$1,500 – $3,000"><span>$1,500 – $3,000</span></label>
  <label class="chip"><input type="radio" name="budget" value="$3,000 – $5,000"><span>$3,000 – $5,000</span></label>
  <label class="chip"><input type="radio" name="budget" value="$5,000 – $10,000"><span>$5,000 – $10,000</span></label>
  <label class="chip"><input type="radio" name="budget" value="$10,000 – $20,000"><span>$10,000 – $20,000</span></label>
  <label class="chip"><input type="radio" name="budget" value="$20,000+"><span>$20,000+</span></label>
  <label class="chip"><input type="radio" name="budget" value="Not sure yet"><span>Not sure yet</span></label>
</div>
          </div>
          <div class="qfield">
            <span class="qlabel">When do you need it?</span>
<div class="chip-row" role="radiogroup">
  <label class="chip"><input type="radio" name="timeline" value="No rush"><span>No rush</span></label>
  <label class="chip"><input type="radio" name="timeline" value="Within 1 month"><span>Within 1 month</span></label>
  <label class="chip"><input type="radio" name="timeline" value="1 – 2 months"><span>1 – 2 months</span></label>
  <label class="chip"><input type="radio" name="timeline" value="2 – 3 months"><span>2 – 3 months</span></label>
  <label class="chip"><input type="radio" name="timeline" value="By a specific date"><span>By a specific date</span></label>
</div>
          </div>
          <div class="qfield" data-show-when="timeline:By a specific date">
            <label class="qlabel" for="q-date">Needed by</label>
            <input id="q-date" name="needed_by" type="date">
          </div>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <fieldset class="qstep" data-step="7" hidden>
          <legend class="qstep-head"><span class="qstep-num">Step 7 of 7</span><span class="qstep-title">Where should we send your design?</span></legend>
          <p class="qstep-sub">A Diamond Bayou designer will review your request and reach out with next steps and a quote.</p>
          <div class="qrow">
            <div class="qfield"><label class="qlabel" for="q-first">First name</label><input id="q-first" name="first_name" type="text" autocomplete="given-name" maxlength="60"></div>
            <div class="qfield"><label class="qlabel" for="q-last">Last name <span class="qopt">(optional)</span></label><input id="q-last" name="last_name" type="text" autocomplete="family-name" maxlength="60"></div>
          </div>
          <div class="qrow">
            <div class="qfield"><label class="qlabel" for="q-email">Email</label><input id="q-email" name="email" type="email" autocomplete="email" maxlength="120"></div>
            <div class="qfield"><label class="qlabel" for="q-phone">Phone <span class="qopt" data-phone-opt>(optional)</span></label><input id="q-phone" name="phone" type="tel" autocomplete="tel" maxlength="30"></div>
          </div>
          <div class="qfield">
            <span class="qlabel">Best way to reach you</span>
            <div class="chip-row" role="radiogroup">
              <label class="chip"><input type="radio" name="contact_method" value="Email" checked><span><svg class="icon"><use href="#i-mail"/></svg>Email</span></label>
              <label class="chip"><input type="radio" name="contact_method" value="Phone call"><span><svg class="icon"><use href="#i-phone"/></svg>Phone call</span></label>
              <label class="chip"><input type="radio" name="contact_method" value="Text"><span><svg class="icon"><use href="#i-text"/></svg>Text</span></label>
              <label class="chip"><input type="radio" name="contact_method" value="Video consultation"><span><svg class="icon"><use href="#i-video"/></svg>Video consultation</span></label>
            </div>
          </div>
          <div class="qfield">
            <span class="qlabel">Bling for a Cause: your piece will support</span>
<div class="chip-row" role="radiogroup">
  <label class="chip"><input type="radio" name="cause" value="clean-water"><span>Clean Water</span></label>
  <label class="chip"><input type="radio" name="cause" value="clean-air"><span>Clean Air</span></label>
  <label class="chip"><input type="radio" name="cause" value="education"><span>Education</span></label>
  <label class="chip"><input type="radio" name="cause" value="poverty"><span>Poverty</span></label>
  <label class="chip"><input type="radio" name="cause" value="hunger"><span>Hunger</span></label>
</div>
          </div>
          <div class="qfield">
            <label class="qlabel" for="q-heard">How did you hear about us? <span class="qopt">(optional)</span></label>
            <select id="q-heard" name="heard_about">
              <option value="">Select one</option><option>Google</option><option>Instagram</option><option>TikTok</option><option>Facebook</option><option>Friend or family</option><option>Returning customer</option><option>Other</option>
            </select>
          </div>
          <label class="qcheck"><input type="checkbox" name="sms_optin" value="yes"><span>Text me updates about my design. Msg &amp; data rates may apply. Reply STOP to opt out.</span></label>
          <p class="qerror" role="alert" hidden></p>
        </fieldset>

        <div class="qnav">
          <button type="button" class="btn btn-ghost qback" hidden><svg class="icon"><use href="#i-back"/></svg> Back</button>
          <button type="button" class="btn btn-copper qnext">Continue <svg class="icon"><use href="#i-arrow"/></svg></button>
          <button type="submit" class="btn btn-copper qsubmit" hidden>Request My Custom Quote <svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </form>

      <div class="qdone" hidden tabindex="-1">
        <svg class="qdone-icon"><use href="#i-check"/></svg>
        <h2>Thank you<span data-done-name></span>! Your design request is in.</h2>
        <p>A Diamond Bayou designer will review your ideas and reach out by <strong data-done-method>email</strong> to talk through the details and your quote.</p>
        <ol class="qnext-steps">
          <li><strong>We review your vision</strong><span>Our designers study your details and inspiration.</span></li>
          <li><strong>We talk it through</strong><span>We'll refine the design with you and send your quote.</span></li>
          <li><strong>We craft your piece</strong><span>Once you approve, your piece is made, and it gives back to <span data-done-cause>your cause</span>.</span></li>
        </ol>
        <a class="btn btn-copper" href="<?= site_url('jewelry') ?>">Browse Our Collections <svg class="icon"><use href="#i-arrow"/></svg></a>
      </div>
    </div>

    <aside class="quote-side" aria-label="Your design so far">
      <div class="qsummary">
        <h2 class="qsummary-title">Your Design</h2>
        <dl class="qsummary-list"></dl>
        <p class="qsummary-empty">Your choices will appear here as you go.</p>
      </div>
      <ul class="qtrust">
        <li><svg class="icon"><use href="#i-pin"/></svg><span><strong>Atlanta based</strong>Sourced from New York's Diamond District</span></li>
        <li><svg class="icon"><use href="#i-shield"/></svg><span><strong>No obligation</strong>Share your ideas and get a quote. You decide.</span></li>
        <li><svg class="icon"><use href="#i-heart"/></svg><span><strong>Bling for a Cause</strong>Every piece gives back to a cause you choose</span></li>
      </ul>
    </aside>
  </div>
</section>

<script src="<?= base_url('assets/custom_design/js/custom-quote.js') ?>"></script>
