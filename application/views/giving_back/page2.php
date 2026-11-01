<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ===== Giving Back: Our Goals ===== -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-copy">
      <span class="eyebrow">Bling for a Cause</span>
      <h1 class="hero-title">Our <strong>Goals</strong></h1>
      <p class="hero-lede">Measure the Sparkle<br>by What It Will Change.</p>
      <p class="hero-text">Bling for a Cause was created around a simple belief: jewelry can commemorate life's biggest moments while helping create opportunities for others. We're just getting started, and here's what we're working toward.</p>
    </div>
    <div class="hero-photo photo" style="background-image:url('<?= base_url('assets/giving_back/img/impact-hands.jpg') ?>')" role="img" aria-label="rings held in an open hand"></div>
  </div>
</section>

<section class="impact-stats" aria-label="Our goals at a glance">
  <div class="wrap">
    <div class="impact-stat"><div class="stat-num">$250,000</div><div class="stat-label">Fundraising Goal</div></div>
    <div class="impact-stat"><div class="stat-num">12</div><div class="stat-label">Partner Organizations Goal</div></div>
    <div class="impact-stat"><div class="stat-num">8,500</div><div class="stat-label">Orders Giving Back Goal</div></div>
    <div class="impact-stat"><div class="stat-num">5</div><div class="stat-label">Causes</div></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <h2 class="section-title">The Five Causes We Support</h2>
      <hr class="rule">
      <p class="section-sub">Real people. Real communities. Real change.</p>
    </div>
    <div class="card-grid-5">
      <article class="cause-card">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-clean-water.jpg') ?>')" role="img" aria-label="Hands holding the globe"></div>
        <div class="cause-card-body">
          <span class="badge"><svg class="icon"><use href="#i-drop"/></svg></span>
          <h3>Clean Water</h3>
          <p>Safe water.<br>Healthier lives.</p>
          <a class="btn btn-ghost" href="<?= site_url('giving-back/pick-your-stand') ?>#clean-water">Learn More <svg class="icon"><use href="#i-arrow"/></svg></a>
        </div>
      </article>
      <article class="cause-card">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-clean-air.jpg') ?>')" role="img" aria-label="Workers installing solar panels"></div>
        <div class="cause-card-body">
          <span class="badge badge-copper"><svg class="icon"><use href="#i-wind"/></svg></span>
          <h3>Clean Air</h3>
          <p>Cleaner skies for every breath.</p>
          <a class="btn btn-ghost" href="<?= site_url('giving-back/pick-your-stand') ?>#clean-air">Learn More <svg class="icon"><use href="#i-arrow"/></svg></a>
        </div>
      </article>
      <article class="cause-card">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-education.jpg') ?>')" role="img" aria-label="Smiling graduate"></div>
        <div class="cause-card-body">
          <span class="badge"><svg class="icon"><use href="#i-book"/></svg></span>
          <h3>Education</h3>
          <p>Open doors.<br>Create opportunity.</p>
          <a class="btn btn-ghost" href="<?= site_url('giving-back/pick-your-stand') ?>#education">Learn More <svg class="icon"><use href="#i-arrow"/></svg></a>
        </div>
      </article>
      <article class="cause-card">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-poverty.jpg') ?>')" role="img" aria-label="Family embracing"></div>
        <div class="cause-card-body">
          <span class="badge"><svg class="icon"><use href="#i-house"/></svg></span>
          <h3>Poverty</h3>
          <p>Break the cycle.<br>Build stability.</p>
          <a class="btn btn-ghost" href="<?= site_url('giving-back/pick-your-stand') ?>#poverty">Learn More <svg class="icon"><use href="#i-arrow"/></svg></a>
        </div>
      </article>
      <article class="cause-card">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-hunger.jpg') ?>')" role="img" aria-label="Children smiling together"></div>
        <div class="cause-card-body">
          <span class="badge badge-copper"><svg class="icon"><use href="#i-bowl"/></svg></span>
          <h3>Hunger</h3>
          <p>Put nourishing meals on every table.</p>
          <a class="btn btn-ghost" href="<?= site_url('giving-back/pick-your-stand') ?>#hunger">Learn More <svg class="icon"><use href="#i-arrow"/></svg></a>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="wrap">
    <div class="section-head">
      <h2 class="section-title">Where Your Support Will Go</h2>
      <hr class="rule">
      <p class="section-sub">Our fundraising goal for each cause, and what it will help accomplish.</p>
    </div>
    <div class="table-wrap">
      <table class="support-table goals-table">
        <thead>
          <tr><th>Cause</th><th class="amount">Goal</th><th>What It Will Accomplish</th><th>Progress</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><span class="goal-cause"><svg class="icon"><use href="#i-drop"/></svg>Clean Water</span></td>
            <td class="amount">$50,000</td>
            <td>Help fund water filters, well repairs and safe drinking water for communities that go without.</td>
            <td><div class="progress" role="progressbar" aria-label="Clean Water progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="21"><span style="width:21%"></span></div><div class="progress-label">$10,500 raised &middot; 21%</div></td>
          </tr>
          <tr>
            <td><span class="goal-cause"><svg class="icon"><use href="#i-wind"/></svg>Clean Air</span></td>
            <td class="amount">$50,000</td>
            <td>Support tree planting and clean-energy projects that bring cleaner air to local neighborhoods.</td>
            <td><div class="progress" role="progressbar" aria-label="Clean Air progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="22"><span style="width:22%"></span></div><div class="progress-label">$11,000 raised &middot; 22%</div></td>
          </tr>
          <tr>
            <td><span class="goal-cause"><svg class="icon"><use href="#i-book"/></svg>Education</span></td>
            <td class="amount">$50,000</td>
            <td>Provide scholarships, school supplies and tutoring so more students can reach their goals.</td>
            <td><div class="progress" role="progressbar" aria-label="Education progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="25"><span style="width:25%"></span></div><div class="progress-label">$12,500 raised &middot; 25%</div></td>
          </tr>
          <tr>
            <td><span class="goal-cause"><svg class="icon"><use href="#i-house"/></svg>Poverty</span></td>
            <td class="amount">$50,000</td>
            <td>Back job training and emergency assistance that help families build lasting stability.</td>
            <td><div class="progress" role="progressbar" aria-label="Poverty progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="19"><span style="width:19%"></span></div><div class="progress-label">$9,300 raised &middot; 19%</div></td>
          </tr>
          <tr>
            <td><span class="goal-cause"><svg class="icon"><use href="#i-bowl"/></svg>Hunger</span></td>
            <td class="amount">$50,000</td>
            <td>Stock local food banks and fund nourishing meals for families and children.</td>
            <td><div class="progress" role="progressbar" aria-label="Hunger progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="28"><span style="width:28%"></span></div><div class="progress-label">$14,200 raised &middot; 28%</div></td>
          </tr>
        </tbody>
        <tfoot>
          <tr><td>Total</td><td class="amount">$250,000</td><td></td><td>$57,500 raised &middot; 23%</td></tr>
        </tfoot>
      </table>
    </div>
    <p class="table-note">We're just getting started. Progress will be updated here as orders give back.</p>
  </div>
</section>

<section class="city-banner">
  <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/together.jpg') ?>')" role="img" aria-label="couple holding hands"></div>
  <div class="wrap">
    <h2>Atlanta Rooted.<br>New York Sourced.<br>Greater Together.</h2>
    <p>Luxury jewelry for a brighter tomorrow.</p>
    <a class="btn btn-copper" href="<?= site_url('shop/rings') ?>">Shop with Purpose <svg class="icon"><use href="#i-arrow"/></svg></a>
  </div>
</section>
