/* Diamond Bayou — Custom Jewelry 7-step request */
(function () {
  var form = document.getElementById('custom-quote');
  if (!form) return;

  var TOTAL = 7, current = 1;
  var steps = form.querySelectorAll('.qstep');
  var dots = document.querySelectorAll('.qprog-step');
  var bar = document.querySelector('.qprog-bar span');
  var btnBack = form.querySelector('.qback'), btnNext = form.querySelector('.qnext'), btnSubmit = form.querySelector('.qsubmit');
  var summary = document.querySelector('.qsummary-list'), summaryEmpty = document.querySelector('.qsummary-empty');
  var DRAFT = 'db_custom_quote_draft';
  var MAX_FILES = 5, MAX_BYTES = 10 * 1024 * 1024;
  var OK_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
  var files = [];

  function $(sel, root) { return (root || form).querySelector(sel); }
  function val(name) {
    var els = form.elements[name]; if (!els) return '';
    if (els.type === 'checkbox') return els.checked ? els.value : '';
    if (els.length !== undefined && els.tagName !== 'SELECT') {
      for (var i = 0; i < els.length; i++) if (els[i].checked) return els[i].value;
      return '';
    }
    return (els.value || '').trim();
  }
  function labelFor(name) {
    var c = form.querySelector('input[name="' + name + '"]:checked');
    if (!c) return val(name);
    var l = c.parentNode.querySelector('.opt-label') || c.parentNode.querySelector('span');
    return l ? l.textContent.trim() : c.value;
  }
  function stepEl(n) { return form.querySelector('.qstep[data-step="' + n + '"]'); }

  /* ---------- conditional fields ---------- */
  function applyConditions() {
    form.querySelectorAll('[data-show-when]').forEach(function (el) {
      var parts = el.getAttribute('data-show-when').split(':');
      var show = parts[1].split(',').indexOf(val(parts[0])) !== -1;
      el.hidden = !show;
      if (!show) el.querySelectorAll('input,select').forEach(function (i) {
        if (i.type === 'radio' || i.type === 'checkbox') i.checked = false; else i.value = '';
      });
    });
    var needPhone = ['Phone call', 'Text', 'Video consultation'].indexOf(val('contact_method')) !== -1;
    var po = document.querySelector('[data-phone-opt]'); if (po) po.hidden = needPhone;
  }

  /* ---------- validation ---------- */
  function validate(n) {
    var err = '', focusEl = null;
    function need(name, msg) { if (!err && !val(name)) { err = msg; focusEl = form.querySelector('[name="' + name + '"]'); } }
    if (n === 1) need('occasion', 'Please choose an occasion to continue.');
    if (n === 2) need('piece_type', 'Please choose the type of piece.');
    if (n === 3) need('metal', 'Please choose a metal, or pick “Help Me Choose.”');
    if (n === 4) {
      need('stone_type', 'Please choose a stone option.');
      if (!err && val('stone_type') !== 'No Stones') need('stone_shape', 'Please choose a stone shape, or pick “Not sure.”');
    }
    if (n === 5) {
      if (val('description').length < 10 && files.length === 0) {
        err = 'Tell us a little about your idea (at least a sentence) or upload an inspiration photo.';
        focusEl = $('#q-desc');
      }
    }
    if (n === 6) {
      need('budget', 'Please choose a budget range.');
      need('timeline', 'Please tell us when you need it.');
      if (!err && val('timeline') === 'By a specific date') need('needed_by', 'Please choose the date you need it by.');
    }
    if (n === 7) {
      need('first_name', 'Please enter your first name.');
      if (!err && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val('email'))) { err = 'Please enter a valid email address.'; focusEl = $('#q-email'); }
      if (!err && ['Phone call', 'Text', 'Video consultation'].indexOf(val('contact_method')) !== -1 && val('phone').replace(/\D/g, '').length < 10) {
        err = 'Please add a phone number so we can reach you by ' + val('contact_method').toLowerCase() + '.'; focusEl = $('#q-phone');
      }
    }
    var box = stepEl(n).querySelector('.qerror');
    form.querySelectorAll('.is-invalid').forEach(function (e) { e.classList.remove('is-invalid'); });
    if (err) {
      box.textContent = err; box.hidden = false;
      if (focusEl) {
        if (focusEl.tagName !== 'INPUT' || (focusEl.type !== 'radio')) focusEl.classList.add('is-invalid');
        focusEl.focus({ preventScroll: false });
      }
      return false;
    }
    box.hidden = true; return true;
  }

  /* ---------- navigation ---------- */
  function go(n, opts) {
    current = Math.max(1, Math.min(TOTAL, n));
    steps.forEach(function (s) {
      var on = +s.dataset.step === current;
      s.hidden = !on;
      if (on) { s.classList.remove('is-entering'); void s.offsetWidth; s.classList.add('is-entering'); }
    });
    dots.forEach(function (d) {
      var k = +d.dataset.step;
      d.classList.toggle('is-current', k === current);
      d.classList.toggle('is-done', k < current);
      if (k === current) d.setAttribute('aria-current', 'step'); else d.removeAttribute('aria-current');
    });
    bar.style.width = (current / TOTAL * 100) + '%';
    btnBack.hidden = current === 1;
    btnNext.hidden = current === TOTAL;
    btnSubmit.hidden = current !== TOTAL;
    if (!opts || !opts.silent) {
      var top = document.querySelector('.qprog').getBoundingClientRect().top + window.pageYOffset - 20;
      if (window.pageYOffset > top) window.scrollTo({ top: top, behavior: 'smooth' });
      var first = stepEl(current).querySelector('.qstep-title'); if (first) { first.setAttribute('tabindex', '-1'); first.focus({ preventScroll: true }); }
    }
    saveDraft();
  }
  btnNext.addEventListener('click', function () { if (validate(current)) go(current + 1); });
  btnBack.addEventListener('click', function () { go(current - 1); });

  // Auto-advance on the single-choice first two steps
  ['occasion', 'piece_type'].forEach(function (name) {
    form.querySelectorAll('input[name="' + name + '"]').forEach(function (r) {
      r.addEventListener('click', function () {
        var n = current; setTimeout(function () { if (current === n && validate(n)) go(n + 1); }, 280);
      });
    });
  });

  /* ---------- summary ---------- */
  var SUMMARY = [
    [1, 'Occasion', function () { return labelFor('occasion'); }],
    [2, 'Piece', function () { return labelFor('piece_type'); }],
    [3, 'Metal', function () { var m = labelFor('metal'); var k = val('karat'); return m ? (k && k !== 'Not sure' ? k + ' ' : '') + m : ''; }],
    [4, 'Stones', function () {
      var t = labelFor('stone_type'); if (!t) return '';
      var bits = [t]; if (val('stone_shape')) bits.push(val('stone_shape')); if (val('carat')) bits.push(val('carat'));
      return bits.join(' · ');
    }],
    [5, 'Your vision', function () {
      var d = val('description'), out = d ? (d.length > 60 ? d.slice(0, 60) + '…' : d) : '';
      if (files.length) out += (out ? ' · ' : '') + files.length + ' photo' + (files.length > 1 ? 's' : '');
      if (val('ring_size')) out += (out ? ' · ' : '') + 'Size ' + val('ring_size');
      return out;
    }],
    [6, 'Budget & timing', function () {
      var b = val('budget'), t = val('timeline'); if (t === 'By a specific date' && val('needed_by')) {
        var dd = new Date(val('needed_by') + 'T12:00:00');
        t = 'By ' + (isNaN(dd) ? val('needed_by') : dd.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }));
      }
      return [b, t].filter(Boolean).join(' · ');
    }],
    [7, 'Gives back to', function () { return labelFor('cause'); }]
  ];
  function renderSummary() {
    var html = '';
    SUMMARY.forEach(function (row) {
      var v = row[2](); if (!v) return;
      html += '<div><dt>' + row[1] + '</dt><dd></dd><button type="button" data-goto="' + row[0] + '">Edit</button></div>';
    });
    summary.innerHTML = html;
    var i = 0;
    SUMMARY.forEach(function (row) { var v = row[2](); if (!v) return; summary.querySelectorAll('dd')[i++].textContent = v; });
    summaryEmpty.hidden = !!html;
  }
  summary.addEventListener('click', function (e) {
    var b = e.target.closest('[data-goto]'); if (!b) return;
    var target = +b.dataset.goto;
    // only allow jumping back, or forward through valid steps
    for (var k = 1; k < target; k++) if (!validate(k)) { go(k); return; }
    go(target);
  });

  /* ---------- uploads ---------- */
  var input = $('#q-files'), thumbs = $('.thumbs'), drop = $('.dropzone');
  function syncInput() {
    try { var dt = new DataTransfer(); files.forEach(function (f) { dt.items.add(f); }); input.files = dt.files; } catch (e) {}
  }
  function addFiles(list) {
    var msg = '';
    Array.prototype.forEach.call(list, function (f) {
      if (files.length >= MAX_FILES) { msg = 'You can upload up to ' + MAX_FILES + ' files.'; return; }
      if (OK_TYPES.indexOf(f.type) === -1) { msg = '“' + f.name + '” isn’t a JPG, PNG, WEBP or PDF.'; return; }
      if (f.size > MAX_BYTES) { msg = '“' + f.name + '” is over 10 MB.'; return; }
      files.push(f);
    });
    syncInput(); drawThumbs(); renderSummary();
    var box = stepEl(5).querySelector('.qerror');
    if (msg) { box.textContent = msg; box.hidden = false; } else box.hidden = true;
  }
  function drawThumbs() {
    thumbs.innerHTML = '';
    files.forEach(function (f, i) {
      var li = document.createElement('li');
      if (f.type.indexOf('image/') === 0) { var img = document.createElement('img'); img.alt = f.name; img.src = URL.createObjectURL(f); li.appendChild(img); }
      else li.textContent = 'PDF';
      var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Remove ' + f.name);
      b.innerHTML = '<svg class="icon"><use href="#i-close"/></svg>';
      b.addEventListener('click', function () { files.splice(i, 1); syncInput(); drawThumbs(); renderSummary(); });
      li.appendChild(b); thumbs.appendChild(li);
    });
  }
  input.addEventListener('change', function () { var l = Array.prototype.slice.call(input.files); addFiles(l); });
  ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
  ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); }); });
  drop.addEventListener('drop', function (e) { if (e.dataTransfer && e.dataTransfer.files) addFiles(e.dataTransfer.files); });

  /* ---------- description counter ---------- */
  var desc = $('#q-desc'), count = form.querySelector('[data-count]');
  desc.addEventListener('input', function () { count.textContent = desc.value.length; });

  /* ---------- draft (per browser) ---------- */
  function saveDraft() {
    try {
      var data = { step: current };
      Array.prototype.forEach.call(form.elements, function (el) {
        if (!el.name || el.type === 'file' || el.type === 'hidden' || el.name === 'website') return;
        if (el.type === 'radio' || el.type === 'checkbox') { if (el.checked) data[el.name] = el.value; }
        else if (el.value) data[el.name] = el.value;
      });
      localStorage.setItem(DRAFT, JSON.stringify(data));
    } catch (e) {}
  }
  function loadDraft() {
    try {
      var data = JSON.parse(localStorage.getItem(DRAFT) || 'null'); if (!data) return 1;
      Object.keys(data).forEach(function (k) {
        if (k === 'step') return;
        var els = form.querySelectorAll('[name="' + k + '"]');
        els.forEach(function (el) {
          if (el.type === 'radio' || el.type === 'checkbox') el.checked = el.value === data[k];
          else el.value = data[k];
        });
      });
      return data.step || 1;
    } catch (e) { return 1; }
  }

  /* ---------- cause pre-select (from Pick Your Stand / checkout) ---------- */
  try {
    var c = localStorage.getItem('db_cause');
    if (c && !val('cause')) { var r = form.querySelector('input[name="cause"][value="' + c + '"]'); if (r) r.checked = true; }
  } catch (e) {}

  form.addEventListener('change', function (e) {
    applyConditions(); renderSummary(); saveDraft();
    if (e.target.name === 'cause') { try { localStorage.setItem('db_cause', e.target.value); } catch (er) {} }
    // Text fields fire "change" on blur (mid-tap on the next control); only clear errors here for
    // click-driven controls so the layout never shifts under the shopper's finger.
    if (/^(radio|checkbox|file|select-one|date)$/.test(e.target.type)) clearError(e.target);
  });
  form.addEventListener('input', function (e) {
    if (/^(text|email|tel|textarea)$/.test(e.target.type)) { clearError(e.target); renderSummary(); saveDraft(); }
  });
  function clearError(el) {
    var box = stepEl(current).querySelector('.qerror'); if (!box.hidden) box.hidden = true;
    if (el && el.classList) el.classList.remove('is-invalid');
  }
  form.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && current < TOTAL) { e.preventDefault(); btnNext.click(); }
  });

  /* ---------- submit ---------- */
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    for (var k = 1; k <= TOTAL; k++) if (!validate(k)) { go(k); return; }
    btnSubmit.disabled = true; btnSubmit.firstChild.textContent = 'Sending… ';
    var endpoint = form.getAttribute('data-endpoint');
    var done = function () {
      try { localStorage.removeItem(DRAFT); } catch (e) {}
      var box = document.querySelector('.qdone');
      box.querySelector('[data-done-name]').textContent = val('first_name') ? ', ' + val('first_name') : '';
      box.querySelector('[data-done-method]').textContent = val('contact_method').toLowerCase().replace('video consultation', 'video call');
      box.querySelector('[data-done-cause]').textContent = labelFor('cause') || 'the cause you choose';
      form.hidden = true; document.querySelector('.quote-layout').classList.add('is-submitted'); document.querySelector('.qprog').hidden = true; document.querySelector('.qprog-bar').hidden = true;
      box.hidden = false; box.focus();
      window.scrollTo({ top: box.getBoundingClientRect().top + window.pageYOffset - 120, behavior: 'smooth' });
    };
    var fail = function (msg) {
      btnSubmit.disabled = false; btnSubmit.firstChild.textContent = 'Request My Custom Quote ';
      var box = stepEl(TOTAL).querySelector('.qerror');
      box.textContent = msg || 'Something went wrong sending your request. Please try again, or call us.'; box.hidden = false;
    };
    if (!endpoint) { setTimeout(done, 600); return; } // static preview: no server
    var fd = new FormData(form);
    fd.delete('inspiration[]'); files.forEach(function (f) { fd.append('inspiration[]', f, f.name); });
    fetch(endpoint, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { return { ok: r.ok }; }); })
      .then(function (j) { if (j && j.ok) done(); else fail(j && j.message); })
      .catch(function () { fail(); });
  });

  /* ---------- init ---------- */
  var startAt = loadDraft();
  // Pre-select from links like ?piece=Engagement%20Ring or ?occasion=Anniversary (landing page cards)
  try {
    var qs = new URLSearchParams(location.search);
    [['piece', 'piece_type'], ['occasion', 'occasion']].forEach(function (pair) {
      var v = qs.get(pair[0]); if (!v) return;
      var r = form.querySelector('input[name="' + pair[1] + '"][value="' + v.replace(/"/g, '') + '"]');
      if (r) { r.checked = true; if (startAt > 2) startAt = 1; }
    });
  } catch (e) {}
  applyConditions(); renderSummary();
  count.textContent = desc.value.length;
  go(startAt, { silent: true });
})();
