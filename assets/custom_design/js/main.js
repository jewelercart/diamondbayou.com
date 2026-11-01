/* Diamond Bayou — Giving Back pages */
(function () {
  // Mobile menu
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Photo slots: load background images; keep brand gradient + label if missing
  document.querySelectorAll('.photo[data-src]').forEach(function (el) {
    var img = new Image();
    img.onload = function () { el.style.backgroundImage = 'url("' + el.dataset.src + '")'; };
    img.onerror = function () { el.classList.add('is-missing'); };
    img.src = el.dataset.src;
  });

  // Footer year
  document.querySelectorAll('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

  // Page 3: Pick Your Stand
  var cards = document.querySelectorAll('.stand-card');
  if (!cards.length) return;
  var chosen = document.querySelector('.chosen-cause');
  var chosenName = document.querySelector('.chosen-cause-name');
  var shopLinks = document.querySelectorAll('[data-shop-link]');

  function select(card) {
    cards.forEach(function (c) {
      var on = c === card;
      c.classList.toggle('is-selected', on);
      var b = c.querySelector('[data-stand]');
      if (b) b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    var btn = card.querySelector('[data-stand]');
    var slug = btn.dataset.stand, label = btn.dataset.label;
    if (chosen) { chosenName.textContent = label; chosen.classList.add('is-visible'); }
    shopLinks.forEach(function (a) {
      var url = new URL(a.getAttribute('href'), window.location.href);
      url.searchParams.set('cause', slug);
      a.setAttribute('href', url.pathname + url.search);
    });
    try { localStorage.setItem('db_cause', slug); } catch (e) {}
  }

  cards.forEach(function (card) {
    var btn = card.querySelector('[data-stand]');
    btn.addEventListener('click', function () {
      select(card);
      var target = document.getElementById('pick-your-bling');
      if (target) target.scrollIntoView({ behavior: 'smooth' });
    });
  });

  // Restore previous choice
  try {
    var saved = localStorage.getItem('db_cause');
    if (saved) {
      var b = document.querySelector('[data-stand="' + saved + '"]');
      if (b) select(b.closest('.stand-card'));
    }
  } catch (e) {}
})();
