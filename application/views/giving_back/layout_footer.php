<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
</main>

<footer class="site-footer">
  <div class="wrap">
    <div class="footer-top">
      <div aria-hidden="true"></div>
      <a class="logo" href="<?= site_url('') ?>" aria-label="Diamond Bayou home">
        <svg class="logo-mark" aria-hidden="true"><use href="#i-logo"/></svg>
        <span class="logo-text">
          <span class="logo-name">Diamond Bayou</span>
          <span class="logo-tag">BLING FOR A CAUSE</span>
        </span>
      </a>
      <div class="social">
        <a href="#" aria-label="Instagram"><svg class="icon"><use href="#i-instagram"/></svg></a>
        <a href="#" aria-label="Facebook"><svg class="icon"><use href="#i-facebook"/></svg></a>
        <a href="#" aria-label="YouTube"><svg class="icon"><use href="#i-youtube"/></svg></a>
        <a href="#" aria-label="TikTok"><svg class="icon"><use href="#i-tiktok"/></svg></a>
        <a href="#" aria-label="Pinterest"><svg class="icon"><use href="#i-pinterest"/></svg></a>
      </div>
    </div>
    <div class="footer-sub">Atlanta Based &middot; Sourced from New York's Diamond District</div>
    <nav class="footer-nav" aria-label="Footer">
      <ul>
        <li><a href="<?= site_url('shop/engagement') ?>">Engagement</a></li>
        <li><a href="<?= site_url('diamonds/natural-diamonds-search') ?>">Diamonds</a></li>
        <li><a href="<?= site_url('shop/rings') ?>">Jewelry</a></li>
        <li><a href="<?= site_url('engagement/search') ?>">Custom</a></li>
        <li><a href="<?= site_url('shop/lab-jewelry') ?>">Lab Grown</a></li>
        <li><a href="<?= site_url('diamonds/natural-diamonds-search') ?>">Natural</a></li>
        <li><a href="<?= site_url('affiliate') ?>">Brands</a></li>
        <li><a href="<?= site_url('custom-jewelry') ?>">Start Your Design</a></li>
        <li><a class="is-active" href="<?= site_url('giving-back') ?>">Giving Back</a></li>
        <li><a href="<?= site_url('shop/our-collections') ?>">Our Collections</a></li>
      </ul>
    </nav>
    <p class="footer-legal">&copy; <span data-year>2026</span> Diamond Bayou. Every purchase gives back.</p>
  </div>
</footer>

<script src="<?= base_url('assets/giving_back/js/main.js') ?>"></script>
</body>
</html>
