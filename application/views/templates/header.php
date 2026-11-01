<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape(isset($title) ? $title : 'Diamond Bayou') ?> | Diamond Bayou</title>
  <meta name="description" content="Bling for a Cause — every Diamond Bayou purchase gives back to a cause you choose.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&display=swap">
  <!-- Brand body font (Neo Sans) from Adobe Fonts — replace XXXXXXX with your kit ID:
  <link rel="stylesheet" href="https://use.typekit.net/XXXXXXX.css"> -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- Icon sprite -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
  <!-- Diamond Bayou logo symbol (circle, diamond, bayou wave) -->
  <symbol id="i-logo" viewBox="0 0 48 48">
    <path d="M9.5 33.5A17 17 0 1 1 38.5 33.5" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
    <path d="M8 34.5c6-2.2 11-2.4 16-2.2s10 .5 16-1" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
    <path d="M24 9.5 30.5 21 24 32.5 17.5 21Z" fill="currentColor" stroke="none"/>
    <path d="M12.5 39.5c5.5-1.5 10.5-1.6 23-.6-3.5 3.3-7.5 4.6-11.5 4.6s-8-1.4-11.5-4Z" fill="currentColor" stroke="none"/>
  </symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 20.5s-8-4.9-8-11A4.5 4.5 0 0 1 12 6.8 4.5 4.5 0 0 1 20 9.5c0 6.1-8 11-8 11Z"/></symbol>
  <symbol id="i-wish" viewBox="0 0 24 24"><path d="M12 20.5s-8-4.9-8-11A4.5 4.5 0 0 1 12 6.8 4.5 4.5 0 0 1 20 9.5c0 6.1-8 11-8 11Z"/><path d="m12 9.5 1.8 2L12 13.5l-1.8-2Z"/></symbol>
  <symbol id="i-cart" viewBox="0 0 24 24"><path d="M3 4h2.5l2.2 11h10.6L20.5 7H6.3"/><circle cx="9" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.7 2.7L16 9.8"/></symbol>
  <!-- Cause icons -->
  <symbol id="i-book" viewBox="0 0 48 48"><path d="M24 12c-5-3.5-11-4-18-3v27c7-1 13-.5 18 3 5-3.5 11-4 18-3V9c-7-1-13-.5-18 3Z"/><path d="M24 12v27"/><path d="M10 15.5c4-.4 7.5 0 10 1.2M10 21.5c4-.4 7.5 0 10 1.2M28 16.7c2.5-1.2 6-1.6 10-1.2M28 22.7c2.5-1.2 6-1.6 10-1.2"/></symbol>
  <symbol id="i-people" viewBox="0 0 48 48"><circle cx="24" cy="13" r="5"/><circle cx="11" cy="18" r="4"/><circle cx="37" cy="18" r="4"/><path d="M15 38v-6a9 9 0 0 1 18 0v6Z"/><path d="M4 38v-5a7 7 0 0 1 11-5.7M44 38v-5a7 7 0 0 0-11-5.7"/></symbol>
  <symbol id="i-house" viewBox="0 0 48 48"><path d="M6 22 24 7l18 15"/><path d="M11 18v22h26V18"/><path d="M24 34s-6-3.5-6-7.6a3.2 3.2 0 0 1 6-1.6 3.2 3.2 0 0 1 6 1.6c0 4.1-6 7.6-6 7.6Z"/><path d="M33 7v6"/></symbol>
  <symbol id="i-health" viewBox="0 0 48 48"><path d="M24 41S6 30.5 6 18a9.5 9.5 0 0 1 18-4.3A9.5 9.5 0 0 1 42 18c0 12.5-18 23-18 23Z"/><path d="M12 23h7l2.5-5 4 10 2.5-5h8"/></symbol>
  <symbol id="i-sprout" viewBox="0 0 48 48"><path d="M24 42V24"/><path d="M24 26c0-9-6-15-17-15 0 10 6 15 17 15Z"/><path d="M24 22c0-8 5-13 16-13 0 9-6 13-16 13Z"/><path d="M14 42h20"/></symbol>
  <symbol id="i-drop" viewBox="0 0 48 48"><path d="M24 5s-13 15-13 25a13 13 0 0 0 26 0C37 20 24 5 24 5Z"/><path d="M17 31a7 7 0 0 0 7 7"/></symbol>
  <symbol id="i-wind" viewBox="0 0 48 48"><path d="M5 18h24a5.5 5.5 0 1 0-5.5-5.5"/><path d="M5 26h32a5.5 5.5 0 1 1-5.5 5.5"/><path d="M5 34h14a4.5 4.5 0 1 1-4.5 4.5"/></symbol>
  <symbol id="i-bowl" viewBox="0 0 48 48"><path d="M5 24h38c0 9.5-8.5 16-19 16S5 33.5 5 24Z"/><path d="M17 42h14"/><path d="M18 18c-2-3 2-5 0-9M25 18c-2-3 2-5 0-9M32 18c-2-3 2-5 0-9"/></symbol>
  <!-- Custom quote icons -->
  <symbol id="i-bands" viewBox="0 0 48 48"><ellipse cx="18" cy="26" rx="11" ry="12"/><ellipse cx="18" cy="26" rx="8" ry="9"/><ellipse cx="30" cy="22" rx="11" ry="12"/><ellipse cx="30" cy="22" rx="8" ry="9"/></symbol>
  <symbol id="i-cake" viewBox="0 0 48 48"><path d="M8 42h32V26H8Z"/><path d="M8 32c3 2 5 2 8 0s5-2 8 0 5 2 8 0 5-2 8 0"/><path d="M16 26v-6M24 26v-6M32 26v-6"/><path d="M16 16c-1.5-2 0-3.5 0-5 1 1.5 2 3 0 5ZM24 16c-1.5-2 0-3.5 0-5 1 1.5 2 3 0 5ZM32 16c-1.5-2 0-3.5 0-5 1 1.5 2 3 0 5Z"/></symbol>
  <symbol id="i-gift" viewBox="0 0 48 48"><path d="M8 20h32v8H8ZM11 28h26v14H11Z"/><path d="M24 20v22"/><path d="M24 20c-3-6-11-9-11-3s11 3 11 3Zm0 0c3-6 11-9 11-3s-11 3-11 3Z"/></symbol>
  <symbol id="i-key" viewBox="0 0 48 48"><circle cx="15" cy="15" r="8"/><circle cx="15" cy="15" r="3"/><path d="m21 21 20 20M33 33l-4 4M38 38l-4 4"/></symbol>
  <symbol id="i-sparkle" viewBox="0 0 48 48"><path d="M22 6c1.5 9 5 12.5 14 14-9 1.5-12.5 5-14 14-1.5-9-5-12.5-14-14 9-1.5 12.5-5 14-14Z"/><path d="M37 30c.7 3.5 2 4.8 5.5 5.5-3.5.7-4.8 2-5.5 5.5-.7-3.5-2-4.8-5.5-5.5 3.5-.7 4.8-2 5.5-5.5Z"/></symbol>
  <symbol id="i-medal" viewBox="0 0 48 48"><path d="M16 5l6 14M32 5l-6 14"/><circle cx="24" cy="30" r="12"/><path d="m24 23 2.2 4.5 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5-3.6-3.5 5-.7Z"/></symbol>
  <symbol id="i-dots" viewBox="0 0 48 48"><circle cx="24" cy="24" r="18"/><circle cx="16" cy="24" r="1.5" fill="currentColor"/><circle cx="24" cy="24" r="1.5" fill="currentColor"/><circle cx="32" cy="24" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-lab" viewBox="0 0 48 48"><path d="M19 5h10M20 5v13L9 38a3 3 0 0 0 2.6 4.5h24.8A3 3 0 0 0 39 38L28 18V5"/><path d="M14 30h20"/><path d="m24 34 2.5 3-2.5 3-2.5-3Z"/></symbol>
  <symbol id="i-gem" viewBox="0 0 48 48"><path d="M16 7h16l9 12-17 22L7 19Z"/><path d="M7 19h34M16 7l8 12 8-12M24 19v22"/></symbol>
  <symbol id="i-none" viewBox="0 0 48 48"><circle cx="24" cy="24" r="17"/><path d="m12 36 24-24"/></symbol>
  <symbol id="i-question" viewBox="0 0 48 48"><circle cx="24" cy="24" r="18"/><path d="M18.5 19a5.5 5.5 0 1 1 7.5 5.1c-1.3.6-2 1.6-2 3v1.4"/><circle cx="24" cy="34" r="1" fill="currentColor"/></symbol>
  <symbol id="i-upload" viewBox="0 0 48 48"><path d="M24 30V8M15 17l9-9 9 9"/><path d="M8 30v8a4 4 0 0 0 4 4h24a4 4 0 0 0 4-4v-8"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></symbol>
  <symbol id="i-text" viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4Z"/><path d="M8 9.5h8M8 12.5h5"/></symbol>
  <symbol id="i-video" viewBox="0 0 24 24"><rect x="3" y="6" width="12" height="12" rx="2"/><path d="m15 10 6-3v10l-6-3"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
  <symbol id="i-back" viewBox="0 0 24 24"><path d="M20 12H5M11 6l-6 6 6 6"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/></symbol>
  <symbol id="i-orders" viewBox="0 0 48 48"><path d="M12 6h18l8 8v28H12Z"/><path d="M30 6v8h8"/><path d="M18 22h14M18 28h14M18 34h9"/><path d="M8 12v34h24"/></symbol>
  <!-- Jewelry category icons -->
  <symbol id="i-ring" viewBox="0 0 48 48"><circle cx="24" cy="30" r="12"/><circle cx="24" cy="30" r="9"/><path d="M19 13h10l3 4-8 5-8-5Z"/><path d="M16 17h16M22 13l2 9 2-9"/></symbol>
  <symbol id="i-diamond" viewBox="0 0 48 48"><path d="M14 10h20l9 11-19 19L5 21Z"/><path d="M5 21h38M19 10l-4 11 9 19 9-19-4-11M24 10l-5 11M24 10l5 11"/></symbol>
  <symbol id="i-pendant" viewBox="0 0 48 48"><path d="M7 5c3 10 9 17 17 17S38 15 41 5"/><circle cx="24" cy="25" r="3"/><path d="M24 28 32 34 24 44 16 34Z"/><path d="M16 34h16"/></symbol>
  <symbol id="i-chain" viewBox="0 0 48 48"><path d="M8 8c2 16 8 30 16 34 8-4 14-18 16-34"/><path d="M9.5 15l3 .5M11 22l3 .3M13.5 29l3-.4M17 35l2.6-1.2M38.5 15l-3 .5M37 22l-3 .3M34.5 29l-3-.4M31 35l-2.6-1.2"/></symbol>
  <symbol id="i-bracelet" viewBox="0 0 48 48"><ellipse cx="24" cy="26" rx="19" ry="11"/><ellipse cx="24" cy="26" rx="15" ry="7.5"/><path d="M13 17l2 3M20 15l.8 3.5M28 15l-.8 3.5M35 17l-2 3"/></symbol>
  <symbol id="i-earrings" viewBox="0 0 48 48"><circle cx="14" cy="9" r="2"/><circle cx="34" cy="9" r="2"/><circle cx="14" cy="27" r="9"/><circle cx="34" cy="27" r="9"/><path d="M14 22.5 17 27l-3 4.5-3-4.5ZM34 22.5 37 27l-3 4.5-3-4.5Z"/><path d="M14 11v7M34 11v7"/></symbol>
  <!-- Social -->
  <symbol id="i-instagram" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/></symbol>
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M14 21v-8h3l.5-3.5H14V7.6c0-1 .4-1.6 1.7-1.6H18V3a19 19 0 0 0-2.8-.2c-2.9 0-4.7 1.7-4.7 4.8v2.9H7.5V13h3v8"/></symbol>
  <symbol id="i-youtube" viewBox="0 0 24 24"><rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3Z" fill="currentColor"/></symbol>
  <symbol id="i-tiktok" viewBox="0 0 24 24"><path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.4 2.8 2.2 4.5 5 4.8"/></symbol>
  <symbol id="i-pinterest" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M10.8 8.5c3.6-1.2 6 .9 5 3.8-.8 2.3-3.3 2.8-4.3 1.2M11.8 10.5 9.5 20"/></symbol>
</svg>

<header class="site-header">
  <div class="header-top">
    <div class="header-left">
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
        <svg class="icon"><use href="#i-menu"/></svg><span class="sr-only">Menu</span>
      </button>
    </div>
    <div class="logo-wrap">
      <a class="logo" href="<?= site_url('') ?>" aria-label="Diamond Bayou home">
        <svg class="logo-mark" aria-hidden="true"><use href="#i-logo"/></svg>
        <span class="logo-text">
          <span class="logo-name">Diamond Bayou</span>
          <span class="logo-tag">BLING FOR A CAUSE</span>
        </span>
      </a>
    </div>
    <div class="header-right">
      <form class="search" role="search" action="<?= site_url('search') ?>" method="get">
        <label class="sr-only" for="q">Search jewelry</label>
        <input id="q" name="q" type="search" placeholder="Search jewelry...">
        <button type="submit" aria-label="Search"><svg class="icon"><use href="#i-search"/></svg></button>
      </form>
      <div class="header-icons">
        <a href="<?= site_url(isset($this) && $this->session->userdata('user') ? 'account' : 'account/membersignin') ?>" aria-label="Account"><svg class="icon"><use href="#i-user"/></svg></a>
        <a href="<?= site_url('wishlist') ?>" aria-label="Wishlist"><svg class="icon"><use href="#i-wish"/></svg></a>
        <a href="<?= site_url('addtocart') ?>" aria-label="Cart"><svg class="icon"><use href="#i-cart"/></svg></a>
      </div>
    </div>
  </div>
  <div class="header-sub">Atlanta Based &middot; Sourced from New York's Diamond District</div>
  <nav class="main-nav" id="main-nav" aria-label="Main">
    <ul>
      <li><a href="<?= site_url('engagement') ?>">Engagement</a></li>
      <li><a href="<?= site_url('diamonds') ?>">Diamonds</a></li>
      <li><a href="<?= site_url('jewelry') ?>">Jewelry</a></li>
      <li><a <?= (isset($active) && $active === 'custom') ? 'class="is-active" aria-current="page"' : '' ?> href="<?= site_url('custom-jewelry') ?>">Custom</a></li>
      <li><a href="<?= site_url('lab-grown') ?>">Lab Grown</a></li>
      <li><a href="<?= site_url('natural') ?>">Natural</a></li>
      <li><a class="nav-brands" href="<?= site_url('brands') ?>">Brands</a></li>
      <li><a <?= (isset($active) && $active === 'giving') ? 'class="is-active" aria-current="page"' : '' ?> href="<?= site_url('giving-back') ?>">Giving Back</a></li>
      <li><a href="<?= site_url('collections') ?>">Our Collections</a></li>
    </ul>
  </nav>
</header>

<main>
