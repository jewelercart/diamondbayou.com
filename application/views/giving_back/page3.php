<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ===== Giving Back: Pick Your Stand ===== -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-copy">
      <span class="eyebrow">Bling for a Cause</span>
      <h1 class="hero-title">Pick Your <strong>Stand</strong></h1>
      <p class="hero-lede">What Matters to You?</p>
      <p class="hero-text">Jewelry tells people something about who you love. Now it can say something about what you stand for. Choose a cause below.</p>
    </div>
    <div class="hero-photo photo photo-top" style="background-image:url('<?= base_url('assets/giving_back/img/stand-hero.jpg') ?>')" role="img" aria-label="Woman wearing a gold pendant and tassel earrings"></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="stand-grid">
      <article class="stand-card" id="clean-water">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-clean-water.jpg') ?>')" role="img" aria-label="Hands holding the globe"></div>
        <div class="cause-card-body">
          <span class="badge"><svg class="icon"><use href="#i-drop"/></svg></span>
          <h3>Clean Water</h3>
          <p>Safe water. Healthier lives.</p>
          <button class="btn btn-copper btn-sm" type="button" data-stand="clean-water" data-label="Clean Water" aria-pressed="false">This Is My Stand <svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </article>
      <article class="stand-card" id="clean-air">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-clean-air.jpg') ?>')" role="img" aria-label="Workers installing solar panels"></div>
        <div class="cause-card-body">
          <span class="badge badge-copper"><svg class="icon"><use href="#i-wind"/></svg></span>
          <h3>Clean Air</h3>
          <p>Cleaner skies for every breath.</p>
          <button class="btn btn-copper btn-sm" type="button" data-stand="clean-air" data-label="Clean Air" aria-pressed="false">This Is My Stand <svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </article>
      <article class="stand-card" id="education">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-education.jpg') ?>')" role="img" aria-label="Smiling graduate"></div>
        <div class="cause-card-body">
          <span class="badge"><svg class="icon"><use href="#i-book"/></svg></span>
          <h3>Education</h3>
          <p>Open doors. Create opportunity.</p>
          <button class="btn btn-copper btn-sm" type="button" data-stand="education" data-label="Education" aria-pressed="false">This Is My Stand <svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </article>
      <article class="stand-card" id="poverty">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-poverty.jpg') ?>')" role="img" aria-label="Family embracing"></div>
        <div class="cause-card-body">
          <span class="badge"><svg class="icon"><use href="#i-house"/></svg></span>
          <h3>Poverty</h3>
          <p>Break the cycle. Build stability.</p>
          <button class="btn btn-copper btn-sm" type="button" data-stand="poverty" data-label="Poverty" aria-pressed="false">This Is My Stand <svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </article>
      <article class="stand-card" id="hunger">
        <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/cause-hunger.jpg') ?>')" role="img" aria-label="Children smiling together"></div>
        <div class="cause-card-body">
          <span class="badge badge-copper"><svg class="icon"><use href="#i-bowl"/></svg></span>
          <h3>Hunger</h3>
          <p>Put nourishing meals on every table.</p>
          <button class="btn btn-copper btn-sm" type="button" data-stand="hunger" data-label="Hunger" aria-pressed="false">This Is My Stand <svg class="icon"><use href="#i-arrow"/></svg></button>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="bling-banner" id="pick-your-bling">
  <div class="photo" style="background-image:url('<?= base_url('assets/giving_back/img/ring-closeup.jpg') ?>')" role="img" aria-label="diamond ring close-up"></div>
  <div class="bling-copy">
    <h2>You Picked Your Stand.<br>Now Pick Your Bling.</h2>
    <p>Browse our collections and every order will support the cause you've chosen.</p>
    <div class="chosen-cause" role="status" aria-live="polite">
      <svg class="icon"><use href="#i-check"/></svg> Your stand: <span class="chosen-cause-name"></span>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="category-row">
      <a class="category" data-shop-link href="<?= site_url('shop/engagement') ?>"><svg class="icon"><use href="#i-ring"/></svg><h3>Engagement Rings</h3><span>Shop Now <svg class="icon"><use href="#i-arrow"/></svg></span></a>
      <a class="category" data-shop-link href="<?= site_url('shop/diamonds') ?>"><svg class="icon"><use href="#i-diamond"/></svg><h3>Diamonds</h3><span>Shop Now <svg class="icon"><use href="#i-arrow"/></svg></span></a>
      <a class="category" data-shop-link href="<?= site_url('shop/pendants') ?>"><svg class="icon"><use href="#i-pendant"/></svg><h3>Pendants</h3><span>Shop Now <svg class="icon"><use href="#i-arrow"/></svg></span></a>
      <a class="category" data-shop-link href="<?= site_url('shop/chains') ?>"><svg class="icon"><use href="#i-chain"/></svg><h3>Chains</h3><span>Shop Now <svg class="icon"><use href="#i-arrow"/></svg></span></a>
      <a class="category" data-shop-link href="<?= site_url('shop/bracelets') ?>"><svg class="icon"><use href="#i-bracelet"/></svg><h3>Bracelets</h3><span>Shop Now <svg class="icon"><use href="#i-arrow"/></svg></span></a>
      <a class="category" data-shop-link href="<?= site_url('shop/earrings') ?>"><svg class="icon"><use href="#i-earrings"/></svg><h3>Earrings</h3><span>Shop Now <svg class="icon"><use href="#i-arrow"/></svg></span></a>
    </div>
  </div>
</section>
