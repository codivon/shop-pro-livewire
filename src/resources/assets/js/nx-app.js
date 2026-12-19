/* ============================================================
   NexusTheme — nx-app.js (چسبِ فروشگاه به هستهٔ NEXSU)
   ------------------------------------------------------------
   • جستجوی زندهٔ اورلی (front.products.suggest) با مارک‌آپ nx
   • شمارندهٔ سبد سراسری (بج‌های [data-cart-count])
   • لایت‌باکس عمومی (nxLightboxOpen) برای صفحات محصول
   • کمکی‌های AJAX با CSRF
   ============================================================ */
(function () {
  'use strict';

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };

  function endpoints() {
    var meta = function (n) { var m = document.querySelector('meta[name="' + n + '"]'); return m ? m.getAttribute('content') : ''; };
    return {
      suggest: meta('nexus-suggest'),
      search: meta('nexus-search'),
      login: meta('nexus-login')
    };
  }
  window.nxEndpoints = endpoints;

  window.nxSetCartCount = function (n) {
    $$('[data-cart-count]').forEach(function (b) {
      b.textContent = fa(n);
      b.style.display = n > 0 ? 'grid' : 'none';
    });
  };

  window.nxLightboxOpen = function (src, title) {
    var lb = $('#nxLightbox');
    if (!lb) return;
    var img = lb.querySelector('.nx-lightbox-img');
    if (img && src) img.src = src;
    var cap = lb.querySelector('.nx-lightbox-cap');
    if (cap && title) cap.textContent = title;
    /* فاز ۱۳ — اورلی بسته با display:none پنهان می‌شود؛ قبل از بازکردن برگردانده شود */
    if (lb.__nxHideTimer) { clearTimeout(lb.__nxHideTimer); lb.__nxHideTimer = null; }
    if (lb.style.display === 'none') lb.style.display = '';
    requestAnimationFrame(function () { lb.classList.add('is-open'); });
    document.body.style.overflow = 'hidden';
  };

  window.nxHeaders = function () {
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : ''
    };
  };

  /* ---------------- جستجوی زندهٔ اورلی ---------------- */
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function renderResults(data) {
    var box = $('#nxSuggestResults');
    if (!box) return;
    var html = '';

    if (data.products && data.products.length) {
      html += '<div class="nx-search-sec"><b>محصولات</b>';
      data.products.forEach(function (p) {
        html += '<a href="' + esc(p.url) + '" class="nx-search-item">' +
          '<img src="' + esc(p.image || '/no-image-product.svg') + '" alt="" loading="lazy">' +
          '<div style="flex:1"><b>' + esc(p.title) + '</b>' +
          (p.context ? '<span>' + esc(p.context) + '</span>' : '') + '</div>' +
          '<svg width="14" height="14" style="color:var(--muted);transform:scaleX(-1)"><use href="#i-chev-left"/></svg></a>';
      });
      if (data.all) {
        html += '<a href="' + esc(data.all) + '" class="nx-search-item" style="justify-content:center;color:var(--volt);font-weight:700">مشاهدهٔ همهٔ نتایج</a>';
      }
      html += '</div>';
    }

    if (data.categories && data.categories.length) {
      html += '<div class="nx-search-sec"><b>دسته‌بندی‌ها</b><div class="nx-search-tags">';
      data.categories.forEach(function (c) {
        html += '<a href="' + esc(c.url) + '" class="nx-chip">' + esc(c.title) + '</a>';
      });
      html += '</div></div>';
    }

    if (data.brands && data.brands.length) {
      html += '<div class="nx-search-sec"><b>برندها</b><div class="nx-search-tags">';
      data.brands.forEach(function (b) {
        html += '<a href="' + esc(b.url) + '" class="nx-chip">' + esc(b.name) + '</a>';
      });
      html += '</div></div>';
    }

    if (data.popular && data.popular.length) {
      html += '<div class="nx-search-sec"><b>جستجوهای پرطرفدار</b><div class="nx-search-tags">';
      data.popular.forEach(function (w) {
        html += '<button class="nx-chip" data-search-tag>' + esc(w) + '</button>';
      });
      html += '</div></div>';
    }

    box.innerHTML = html;
    box.style.display = html ? '' : 'none';
    /* چیپ‌های تازه‌ساخته را به هسته وصل کن */
    if (window.nxReinit) window.nxReinit();
  }

  var timer = null, lastQ = '';
  function bindSuggest() {
    var ov = $('#nxSearch');
    if (!ov || ov.__nxsuggest) return;
    ov.__nxsuggest = true;
    var inp = ov.querySelector('input');
    if (!inp) return;
    inp.addEventListener('input', function () {
      var q = inp.value.trim();
      clearTimeout(timer);
      if (q.length < 2) {
        lastQ = '';
        var box = $('#nxSuggestResults');
        if (box) { box.style.display = 'none'; box.innerHTML = ''; }
        return;
      }
      timer = setTimeout(function () {
        if (q === lastQ) return;
        lastQ = q;
        var url = endpoints().suggest + '?q=' + encodeURIComponent(q);
        fetch(url, { headers: { 'Accept': 'application/json' } })
          .then(function (r) { return r.json(); })
          .then(renderResults)
          .catch(function () { /* بی‌صدا */ });
      }, 260);
    });
    /* ثبت جستجو در «اخیر» هنگام سابمیت فرم */
    var form = inp.closest('form');
    if (form) form.addEventListener('submit', function () {
      var q = inp.value.trim();
      if (q && window.nxAddRecentSearch) window.nxAddRecentSearch(q);
    });
  }

  /* فاز ۱۲ — اسلایدر تصاویر مودال جستجو (گروه search_sliders پنل اسلایدرها) */
  function bindSearchSlider() {
    $$('.nx-search-slider').forEach(function (box) {
      if (box.__nxssearch) return; box.__nxssearch = true;
      var slides = $$('.nx-search-slide', box);
      var dots = $$('[data-search-slide-dot]', box);
      if (slides.length < 2) return;
      var idx = 0, timer = null;
      function go(i) {
        idx = (i + slides.length) % slides.length;
        slides.forEach(function (s, k) { s.classList.toggle('is-on', k === idx); });
        dots.forEach(function (dt, k) { dt.classList.toggle('is-on', k === idx); });
      }
      function play() { stop(); timer = setInterval(function () { go(idx + 1); }, 4000); }
      function stop() { if (timer) { clearInterval(timer); timer = null; } }
      dots.forEach(function (dt, k) {
        dt.addEventListener('click', function () { go(k); play(); });
      });
      box.addEventListener('mouseenter', stop);
      box.addEventListener('mouseleave', play);
      play();
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { bindSuggest(); bindSearchSlider(); });
  } else {
    bindSuggest(); bindSearchSlider();
  }
  document.addEventListener('nexus:navigated', function () {
    requestAnimationFrame(function () { bindSuggest(); bindSearchSlider(); });
  });
})();

/* ═══════════════════════════════════════════════════════════════════════════
   فاز ۱۸ — سقفِ ارتفاع پنل‌های چت شناور ثالث (پکیج «هوش مصنوعی» و موارد مشابه)
   ---------------------------------------------------------------------------
   گزارش کاربر: روی مانیتورهای کوچک، پنل «چت هوشمند» شناور از بالای صفحه
   بیرون می‌زند و همه‌چیز فشرده/نامرئی می‌شود. کدِ خودِ پکیج در دسترس تم نیست،
   پس این شیمِ تم با «شناسایی امضایی» عمل می‌کند:
     ۱) المانِ position:fixed/absolute با ارتفاع بلند (۲۲۰px+) که
     ۲) یا متنِ امضای چت دارد (چت هوشمند / دستیار هوشمند / «پاسخ‌ها توسط
        هوش مصنوعی») یا اینپوت/تکست‌اریا با placeholder امضای پیام.
   سپس روی همان المان:
     • max-height = فاصلهٔ پنل تا پایین ویوپورت − ۱۲px ⇒ پنل «نسبت به
       مانیتور» اندازه می‌گیرد و هرگز از بالای صفحه بیرون نمی‌زند؛
     • overflow داخلی + فرزندانِ لیست/بدنهٔ پیام هم اسکرول می‌گیرند؛
     • با resize/orientationchange دوباره کالیبره می‌شود و با SPA (مورف
       لایووایر) زنده می‌ماند — چون این ماژول فقط یک‌بار در لود کامل اجرا
       می‌شود و ناظر MutationObserver دارد.
   امضاها عمداً محدودند تا هرگز ویجت‌های خودِ تم (fw-panel، اورلی جستجو،
   مودال فیلتر و…) را نگیرد؛ المان‌های ردشدهٔ «نمایان» یک‌بار علامت می‌خورند
   تا پویش ارزان بماند؛ المان‌های مخفی بدون علامت می‌مانند تا بعد از بازشدن
   ارزیابی شوند. */
(function () {
  'use strict';
  if (window.__nxchatclamp) { return; }
  window.__nxchatclamp = true;

  var SIG_TITLE = /چت\s*هوشمند|دستیار\s*هوشمند|پشتیبان\s*هوشمند|پاسخ[^.]{0,12}هوش\s*مصنوعی/;
  var SIG_INPUT = /پیام|message|سوال|سؤال|چت|chat|prompt/i;
  var GAP = 12;    /* فاصلهٔ امن از پایین ویوپورت */
  var MIN_H = 200; /* کف سقفِ اعمالی */
  var clamped = [];

  function isFloating(el) {
    var cs = getComputedStyle(el);
    return cs.position === 'fixed' || cs.position === 'absolute';
  }

  function chatSignature(el) {
    if (el.__nxcamp) { return false; }
    if (!isFloating(el)) { return false; }
    var r = el.getBoundingClientRect();
    if (r.height < 220 || r.width < 180) { return false; }
    var io = el.querySelector('input[type="text"], input:not([type]), input[type="search"], textarea');
    if (io && SIG_INPUT.test(io.getAttribute('placeholder') || '')) { return true; }
    if (SIG_TITLE.test((el.textContent || '').slice(0, 900))) { return true; }
    return false;
  }

  function clampInner(el) {
    var inner = el.querySelectorAll('[class*="message"],[class*="msg"],[class*="chat"],[class*="history"],[class*="conversation"],[class*="body"],[class*="list"]');
    for (var i = 0; i < inner.length; i++) {
      var k = inner[i];
      if (k === el || k.__nxcin) { continue; }
      k.__nxcin = true;
      k.style.setProperty('min-height', '0');
      k.style.setProperty('overflow-y', 'auto');
    }
  }

  function applyClamp(el) {
    var vh = window.innerHeight || document.documentElement.clientHeight;
    var cs = getComputedStyle(el);
    if (cs.display === 'none' || cs.visibility === 'hidden') { return; }
    var r = el.getBoundingClientRect();
    if (!r.height || !r.width) { return; }
    var bottomGap = Math.max(GAP, vh - r.bottom);
    var maxH = Math.max(MIN_H, vh - bottomGap - GAP);
    el.style.setProperty('max-height', maxH + 'px');
    el.style.setProperty('overflow-y', 'auto');
    el.style.setProperty('overflow-x', 'hidden');
    el.style.setProperty('overscroll-behavior', 'contain');
    if (el.__nxcamp !== 'on') { el.__nxcamp = 'on'; clamped.push(el); }
    clampInner(el);
  }

  /* پویش — المان‌های نمایانِ ردشده علامت می‌خورند؛ مخفی‌ها نه */
  function scan() {
    var els = document.querySelectorAll('div,section,aside');
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el.__nxcamp) { continue; }
      var cs = getComputedStyle(el);
      if (cs.display === 'none' || cs.visibility === 'hidden') { continue; }
      var r = el.getBoundingClientRect();
      if (!r.height) { continue; } /* مخفی/خارج از رندر — بدون علامت */
      if (chatSignature(el)) {
        applyClamp(el);
      } else {
        el.__nxcamp = 'no';
      }
    }
  }

  var tScan = null;
  function scheduleScan() {
    if (tScan) { return; }
    tScan = setTimeout(function () { tScan = null; scan(); }, 250);
  }
  var tRe = null;
  function recalc() {
    for (var i = 0; i < clamped.length; i++) {
      var el = clamped[i];
      if (el.isConnected) { applyClamp(el); }
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { setTimeout(scan, 400); });
  } else {
    setTimeout(scan, 400);
  }

  window.addEventListener('resize', function () {
    clearTimeout(tRe); tRe = setTimeout(function () { recalc(); scheduleScan(); }, 200);
  });
  window.addEventListener('orientationchange', function () {
    clearTimeout(tRe); tRe = setTimeout(function () { recalc(); scheduleScan(); }, 300);
  });

  /* ناظر DOM — پکیج‌ها پنل را با تأخیر تزریق می‌کنند؛ SPA هم این‌جا پوشش دارد */
  try {
    var mo = new MutationObserver(function () { scheduleScan(); });
    mo.observe(document.documentElement, { childList: true, subtree: true });
  } catch (e) { /* مرورگرهای خیلی قدیمی */ }

  /* پالسِ کم‌بسامد — تغییرات کلاسِ باز/بسته را هم می‌گیرد */
  setInterval(function () { scheduleScan(); }, 1200);

  document.addEventListener('nexus:navigated', function () { scheduleScan(); });
  document.addEventListener('livewire:navigated', function () { scheduleScan(); });
})();
