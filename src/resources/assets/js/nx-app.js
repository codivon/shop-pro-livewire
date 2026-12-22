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
  /* فاز ۲۵ — فلوئوت زیرشاخه‌های سطح ۳ مگامنو «همه دسته‌بندی‌ها»
     ----------------------------------------------------------------
     پنل مگا (nx-mega/nx-mega-cols) height ثابت + overflow برش دارد،
     پس پاپ‌اُور سطح ۳ بیرونِ درخت با position:fixed ساخته می‌شود:
     با هاور (یا فوکوس کیبورد) روی li.nx-has-fly محتوای مخفی nx-fly-src
     داخلش کلون و کنار همان آیتم جاگذاری می‌شود (RTL: سمت چپِ آیتم؛
     اگر جا نبود برمی‌گردد سمت راست). بستن با تأخیر برای عبور ماوس. */
  function bindCategoryFly() {
    var pop = $('#nxFlyPop');
    if (!pop || pop.__nxfly) return;
    pop.__nxfly = true;
    var current = null, hideT = null;

    function hide() {
      clearTimeout(hideT); hideT = null; current = null;
      pop.classList.remove('is-on');
      pop.setAttribute('aria-hidden', 'true');
    }
    function show(li) {
      var src = li.querySelector('.nx-fly-src');
      if (!src) { hide(); return; }
      pop.innerHTML = src.innerHTML;
      pop.style.visibility = 'hidden';
      pop.classList.add('is-on');
      pop.removeAttribute('aria-hidden');
      var r = li.getBoundingClientRect();
      var pw = pop.offsetWidth, ph = pop.offsetHeight, pad = 12;
      var x = r.left - pw - 10; /* RTL: چپِ آیتم — به سمت داخل پنل مگا */
      if (x < pad) x = Math.min(r.right + 10, window.innerWidth - pw - pad);
      if (x < pad) x = pad;
      var y = Math.max(pad, Math.min(r.top - 6, window.innerHeight - ph - pad));
      pop.style.left = Math.round(x) + 'px';
      pop.style.top = Math.round(y) + 'px';
      pop.style.visibility = '';
    }
    function enter(li) {
      clearTimeout(hideT);
      if (current !== li) { current = li; show(li); }
    }
    document.addEventListener('mouseover', function (e) {
      if (e.target.closest('#nxFlyPop')) { clearTimeout(hideT); return; }
      var li = e.target.closest('.nx-mega-group li.nx-has-fly');
      if (li) {
        enter(li);
      } else if (current) {
        clearTimeout(hideT);
        hideT = setTimeout(hide, 160);
      }
    });
    /* کیبورد — فوکوس هم فلوئوت را باز می‌کند */
    document.addEventListener('focusin', function (e) {
      var li = e.target.closest('.nx-mega-group li.nx-has-fly');
      if (li) enter(li);
    });
    document.addEventListener('focusout', function (e) {
      if (current && !current.contains(e.relatedTarget) && !pop.contains(e.relatedTarget)) hide();
    });
    window.addEventListener('scroll', function () { if (current) hide(); }, { passive: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { bindSuggest(); bindSearchSlider(); bindCategoryFly(); });
  } else {
    bindSuggest(); bindSearchSlider(); bindCategoryFly();
  }
  document.addEventListener('nexus:navigated', function () {
    requestAnimationFrame(function () { bindSuggest(); bindSearchSlider(); bindCategoryFly(); });
  });
})();
