/* ============================================================
   NexusTheme — main.js (هستهٔ رابط کاربری قالب NEXSU)
   ------------------------------------------------------------
   • زبان طراحی: nx-* (دارک بومی + تم روشن با [data-theme=light])
   • تمام اتصال‌های عناصر داخل nxBindUI هستند؛ بعد از هر ناوبری
     SPA با window.nxReinit() دوباره اجرا می‌شود.
   • اتصال‌های سطح document/window فقط یک‌بار با گارد ثبت می‌شوند.
   • منابع: قالب nexsu-html-template v1.2.0 — با حذف ویجت‌های
     دموی صرف و افزودن موتور reinit برای فروشگاه.
   ============================================================ */
(function () {
  'use strict';

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };
  var money = function (n) { return fa(String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '،')); };
  window.nxFa = fa;
  window.nxMoney = money;

  /* ---------------- Boot preloader ---------------- */
  function bootHide() {
    var boot = $('.nx-boot');
    if (boot) setTimeout(function () { boot.classList.add('done'); }, 700);
  }

  /* ---------------- Theme (dark default) + accent ---------------- */
  try {
    var savedTheme = localStorage.getItem('nx-theme');
    if (savedTheme) document.documentElement.setAttribute('data-theme', savedTheme);
    var savedAccent = localStorage.getItem('nx-accent');
    if (savedAccent) document.documentElement.setAttribute('data-accent', savedAccent);
  } catch (e) {}

  var ACCENTS = {
    volt:    { p: '#c8ff2e', dim: 'rgba(200,255,46,.14)' },
    magenta: { p: '#ff2d78', dim: 'rgba(255,45,120,.14)' },
    cyan:    { p: '#38e1ff', dim: 'rgba(56,225,255,.13)' },
    amber:   { p: '#ffb020', dim: 'rgba(255,176,32,.15)' },
    red:     { p: '#ff4757', dim: 'rgba(255,71,87,.14)' }
  };
  function applyAccent(name) {
    var a = ACCENTS[name]; if (!a) return;
    var root = document.documentElement;
    root.setAttribute('data-accent', name);
    root.style.setProperty('--volt', a.p);
    root.style.setProperty('--volt-dim', a.dim);
    $$('[data-accent-dot]').forEach(function (d) { d.classList.toggle('is-on', d.getAttribute('data-accent-dot') === name); });
  }
  window.nxApplyAccent = applyAccent;

  /* ---------------- Toasts (سراسری — قرارداد جلسات قدیمی: window.nxToast) ---------------- */
  function ensureToasts() {
    if ($('#nxToasts')) return;
    var box = document.createElement('div');
    box.id = 'nxToasts';
    box.style.cssText = 'position:fixed;bottom:18px;inset-inline-start:18px;z-index:9999;display:flex;flex-direction:column;gap:10px;max-width:min(92vw,360px)';
    document.body.appendChild(box);
  }
  window.nxToast = function (msg, type, sub) {
    ensureToasts();
    var box = $('#nxToasts');
    var el = document.createElement('div');
    var c = type === 'ok' ? 'var(--green)' : type === 'error' ? 'var(--red,#ff4757)' : type === 'warn' ? 'var(--amber)' : 'var(--cyan)';
    el.style.cssText = 'background:var(--surface-3);border:1px solid var(--line-2);border-inline-start:3px solid ' + c + ';border-radius:12px;padding:11px 14px;box-shadow:var(--shadow);opacity:0;transform:translateY(8px);transition:all .25s';
    el.innerHTML = '<b style="font-size:13px">' + msg + '</b>' + (sub ? '<div style="font-size:11.5px;color:var(--text-2);margin-top:3px">' + sub + '</div>' : '');
    box.appendChild(el);
    requestAnimationFrame(function () { el.style.opacity = 1; el.style.transform = 'translateY(0)'; });
    setTimeout(function () { el.style.opacity = 0; el.style.transform = 'translateY(8px)'; setTimeout(function () { el.remove(); }, 320); }, 3400);
  };
  function toast(m, t, s) { window.nxToast(m, t, s); }

  /* ---------------- Overlay system (modal / drawer / search / lightbox) ---------------- */
  function openOverlay(sel) {
    var ov = typeof sel === 'string' ? $(sel) : sel; if (!ov) return;
    ov.classList.add('is-open'); document.body.style.overflow = 'hidden';
  }
  function closeOverlay(ov) {
    ov.classList.remove('is-open');
    if (!$('.nx-modal.is-open,.nx-drawer.is-open,.nx-search-overlay.is-open,.nx-lightbox.is-open')) document.body.style.overflow = '';
  }
  window.nxOpenOverlay = openOverlay;
  window.nxCloseOverlay = closeOverlay;

  /* اتصال‌های یک‌بارِ سراسری */
  if (!window.__nxGlobalBound) {
    window.__nxGlobalBound = true;

    window.addEventListener('scroll', function () {
      var header = $('.nx-header');
      if (header) header.classList.toggle('is-scrolled', window.scrollY > 8);
      var top = $('.nx-fab--top');
      if (top) top.classList.toggle('is-shown', window.scrollY > 600);
    }, { passive: true });

    document.addEventListener('click', function (e) {
      /* بستن پاپ رنگ‌بندی با کلیک بیرون */
      if (!e.target.closest('[data-accent-toggle]')) {
        $$('.nx-accent-pop.is-open').forEach(function (pop) { pop.classList.remove('is-open'); });
      }
      /* بستن مگامنو با کلیک بیرون */
      if (!e.target.closest('[data-mega]')) {
        $$('.nx-nav > li.is-open').forEach(function (li) { li.classList.remove('is-open'); });
      }
      /* کلیک روی پس‌زمینهٔ اورلی‌ها */
      if (e.target.classList && (e.target.classList.contains('nx-modal') || e.target.classList.contains('nx-drawer') || e.target.classList.contains('nx-search-overlay'))) {
        closeOverlay(e.target);
      }
      /* hotspots */
      var hs = e.target.closest('.nx-hotspot');
      if (hs) {
        var wasOpen = hs.classList.contains('is-open');
        $$('.nx-hotspot.is-open').forEach(function (h) { h.classList.remove('is-open'); });
        if (!wasOpen) hs.classList.add('is-open');
      } else if (!e.target.closest('.nx-hotspot-tip')) {
        $$('.nx-hotspot.is-open').forEach(function (h) { h.classList.remove('is-open'); });
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        $$('.nx-modal.is-open,.nx-drawer.is-open,.nx-search-overlay.is-open,.nx-lightbox.is-open').forEach(closeOverlay);
        $$('.nx-nav > li.is-open').forEach(function (li) { li.classList.remove('is-open'); });
      }
      if (e.key === '/' && !/input|textarea|select/i.test((document.activeElement || {}).tagName || '')) {
        var inp = $('#nxSearch input');
        if (inp) { e.preventDefault(); openOverlay($('#nxSearch')); setTimeout(function () { inp.focus(); }, 250); }
      }
    });

    /* مگامنو: بستن با کلیک روی لینکِ خود li در لمس */
    document.addEventListener('click', function (e) {
      var megaLink = e.target.closest('.nx-nav > li[data-mega] > a');
      if (megaLink && window.matchMedia('(hover: none)').matches) {
        e.preventDefault();
        megaLink.parentElement.classList.toggle('is-open');
      }
    });
  }

  /* ============================================================
     اتصال‌های عناصر — با هر ناوبری SPA دوباره اجرا می‌شود
     ============================================================ */
  function nxBindUI() {
    bootHide();

    /* toggle تم و رنگ‌بندی */
    $$('[data-theme-toggle]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', cur);
        try { localStorage.setItem('nx-theme', cur); } catch (e) {}
      });
    });
    $$('[data-accent-dot]').forEach(function (dot) {
      if (dot.__nxBound) return; dot.__nxBound = true;
      dot.addEventListener('click', function () {
        applyAccent(dot.getAttribute('data-accent-dot'));
        try { localStorage.setItem('nx-accent', dot.getAttribute('data-accent-dot')); } catch (e) {}
      });
    });
    $$('[data-accent-toggle]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var pop = btn.parentElement.querySelector('.nx-accent-pop');
        if (pop) pop.classList.toggle('is-open');
      });
    });

    /* مگامنو hover-intent */
    $$('.nx-nav > li[data-mega]').forEach(function (li) {
      if (li.__nxBound) return; li.__nxBound = true;
      var t;
      li.addEventListener('mouseenter', function () {
        clearTimeout(t);
        t = setTimeout(function () {
          $$('.nx-nav > li.is-open').forEach(function (o) { if (o !== li) o.classList.remove('is-open'); });
          li.classList.add('is-open');
        }, 90);
      });
      li.addEventListener('mouseleave', function () {
        clearTimeout(t);
        t = setTimeout(function () { li.classList.remove('is-open'); }, 260);
      });
    });

    /* ریل‌های درگ‌پذیر — فاز ۱۰: ماوس با Pointer Events (قطع کامل درگ بومی
       تصویرها) + تاچ با اسکرول بومی مرورگر؛ نوار عمودی صفحه مختل نمی‌شود */
    $$('.nx-rail').forEach(function (rail) {
      if (rail.__nxBound) return; rail.__nxBound = true;
      var isDown = false, startX = 0, startScroll = 0, moved = 0, dragging = false;
      function down(x) { isDown = true; dragging = false; moved = 0; startX = x; startScroll = rail.scrollLeft; rail.classList.add('is-drag'); }
      function move(x) {
        if (!isDown) return;
        var dx = x - startX; moved = Math.abs(dx);
        if (moved > 6) dragging = true;
        if (dragging) rail.scrollLeft = startScroll - dx;
      }
      function up() {
        if (!isDown) return;
        isDown = false;
        rail.classList.remove('is-drag');
        if (dragging) {
          rail.dataset.dragged = '1';
          setTimeout(function () { delete rail.dataset.dragged; }, 80);
        }
      }

      /* درگ بومی تصویر/متن هرگز شروع نشود — ریشهٔ «درگ ماوس کار نمی‌کند» */
      rail.addEventListener('dragstart', function (e) { e.preventDefault(); });
      Array.prototype.forEach.call(rail.querySelectorAll('img'), function (img) { img.draggable = false; });

      /* ماوس: Pointer Events با capture — درگ حتی وقتی نشانگر بیرون ریل می‌رود ادامه دارد */
      rail.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'touch') return; /* تاچ = اسکرول بومی */
        if (e.button !== 0) return;
        down(e.clientX);
        e.preventDefault();
        try { rail.setPointerCapture(e.pointerId); } catch (err) { /* noop */ }
      });
      rail.addEventListener('pointermove', function (e) {
        if (e.pointerType === 'touch') return;
        move(e.clientX);
      });
      ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(function (ev) {
        rail.addEventListener(ev, function (e) {
          if (e.type === 'pointerup' && e.pointerType === 'touch') return;
          up();
        });
      });

      /* تاچ: فقط وضعیت را نگه می‌داریم — اسکرول افقی را خود مرورگر انجام می‌دهد */
      rail.addEventListener('touchstart', function () { rail.classList.add('is-drag'); }, { passive: true });
      rail.addEventListener('touchend', function () { rail.classList.remove('is-drag'); }, { passive: true });

      rail.addEventListener('click', function (e) { if (rail.dataset.dragged) { e.preventDefault(); e.stopPropagation(); } }, true);
    });

    /* فلش‌های ریل */
    $$('[data-rail-prev],[data-rail-next]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        var rail = document.getElementById(btn.getAttribute('data-rail-prev') || btn.getAttribute('data-rail-next'));
        if (!rail) return;
        var step = rail.clientWidth * 0.75;
        rail.scrollBy({ left: btn.hasAttribute('data-rail-prev') ? step : -step, behavior: 'smooth' });
      });
    });

    /* ظهور تدریجی + شمارنده‌ها — فاز ۶: پرچم مستقل __nxReveal/__nxCount تا با
       حلقهٔ درگ ریل‌ها (که __nxBound را روی همان .nx-rail[data-reveal] ست
       می‌کند) تداخل نکند؛ با پرچم مشترک، ریل هرگز observe نمی‌شد و برای
       همیشه opacity:0 می‌ماند (ریشهٔ «nx05 کلاً نمایش داده نمی‌شود» و
       «nx07 انیمیشن ندارد») */
    $$('[data-reveal]').forEach(function (el) {
      if (el.__nxReveal) return; el.__nxReveal = true;
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
        });
      }, { threshold: .12, rootMargin: '0px 0px -30px' });
      io.observe(el);
    });
    $$('[data-count]').forEach(function (el) {
      if (el.__nxCount) return; el.__nxCount = true;
      var cio = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (!en.isIntersecting) return;
          cio.unobserve(en.target);
          var target = parseInt(en.target.getAttribute('data-count'), 10) || 0, cur = 0, dur = 1600, t0 = null;
          function step(ts) {
            if (!t0) t0 = ts;
            var p = Math.min((ts - t0) / dur, 1);
            cur = Math.floor(target * (1 - Math.pow(1 - p, 3)));
            en.target.textContent = fa(cur.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
            if (p < 1) requestAnimationFrame(step);
          }
          requestAnimationFrame(step);
        });
      }, { threshold: .4 });
      cio.observe(el);
    });

    /* شمارش معکوس — قرارداد: [data-countdown="ISO"] با خانه‌های data-cd-d/h/m/s
       یا قرارداد قدیمی فروشگاه: data-countdown = ثانیهٔ عددی با فرزندان .cd-h/.cd-m/.cd-s */
    $$('[data-countdown]').forEach(function (box) {
      if (box.__nxBound) return; box.__nxBound = true;
      var raw = box.getAttribute('data-countdown');
      var end = new Date(raw).getTime();
      if (isNaN(end)) end = Date.now() + (parseInt(raw, 10) || 0) * 1000;
      if (isNaN(end) || end < Date.now()) end = Date.now() + 1000 * 60 * 60 * 26;
      var cells = {
        d: box.querySelector('[data-cd-d]') || box.querySelector('.cd-d'),
        h: box.querySelector('[data-cd-h]') || box.querySelector('.cd-h'),
        m: box.querySelector('[data-cd-m]') || box.querySelector('.cd-m'),
        s: box.querySelector('[data-cd-s]') || box.querySelector('.cd-s')
      };
      function pad(n) { return n < 10 ? '0' + n : '' + n; }
      function tick() {
        var diff = Math.max(end - Date.now(), 0);
        var d = Math.floor(diff / 864e5), h = Math.floor(diff / 36e5) % 24, m = Math.floor(diff / 6e4) % 60, s = Math.floor(diff / 1e3) % 60;
        if (cells.d) cells.d.textContent = fa(pad(d));
        if (cells.h) cells.h.textContent = fa(pad(h));
        if (cells.m) cells.m.textContent = fa(pad(m));
        if (cells.s) cells.s.textContent = fa(pad(s));
      }
      tick(); setInterval(tick, 1000);
    });

    /* تیلت سه‌بعدی */
    if (window.matchMedia('(hover:hover)').matches) {
      $$('[data-tilt]').forEach(function (card) {
        if (card.__nxBound) return; card.__nxBound = true;
        var strength = parseInt(card.getAttribute('data-tilt'), 10) || 10;
        card.addEventListener('mousemove', function (e) {
          var r = card.getBoundingClientRect();
          var x = (e.clientX - r.left) / r.width - .5;
          var y = (e.clientY - r.top) / r.height - .5;
          card.style.transform = 'perspective(900px) rotateX(' + (-y * strength) + 'deg) rotateY(' + (x * strength) + 'deg) translateY(-4px)';
        });
        card.addEventListener('mouseleave', function () { card.style.transform = ''; });
      });
    }

    /* دکمه‌های اورلی */
    $$('[data-modal-open]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function (e) { e.preventDefault(); openOverlay('#' + btn.getAttribute('data-modal-open')); });
    });
    $$('[data-drawer-open]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function (e) { e.preventDefault(); openOverlay('#' + btn.getAttribute('data-drawer-open')); });
    });
    $$('[data-search-open]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        var ov = $('#nxSearch'); if (!ov) return;
        openOverlay(ov);
        var inp = ov.querySelector('input'); if (inp) setTimeout(function () { inp.focus(); }, 250);
      });
    });
    $$('[data-overlay-close]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        var ov = btn.closest('.nx-modal,.nx-drawer,.nx-search-overlay,.nx-lightbox');
        if (ov) closeOverlay(ov);
      });
    });

    /* آکاردئون */
    $$('[data-acc] .nx-acc-btn').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        var acc = btn.closest('.nx-acc');
        var body = acc.querySelector('.nx-acc-body');
        var open = acc.classList.contains('is-open');
        if (open) { body.style.maxHeight = '0'; acc.classList.remove('is-open'); }
        else { body.style.maxHeight = body.scrollHeight + 'px'; acc.classList.add('is-open'); }
      });
    });
    $$('.nx-acc-btn').forEach(function (btn) {
      if (btn.closest('[data-acc]') || btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        var acc = btn.closest('.nx-acc');
        if (!acc) return;
        var body = acc.querySelector('.nx-acc-body');
        var open = acc.classList.contains('is-open');
        if (open) { body.style.maxHeight = '0'; acc.classList.remove('is-open'); }
        else { body.style.maxHeight = body.scrollHeight + 'px'; acc.classList.add('is-open'); }
      });
    });

    /* تب‌ها (+ اسکرول به بخش) */
    $$('[data-tabs]').forEach(function (wrap) {
      if (wrap.__nxBound) return; wrap.__nxBound = true;
      $$('button[data-tab], .nx-tabs button', wrap).forEach(function (btn) {
        if (btn.__nxBound) return; btn.__nxBound = true;
        btn.addEventListener('click', function () {
          var group = wrap.getAttribute('data-tabs');
          $$('[data-tabs="' + group + '"] button[data-tab],[data-tabs="' + group + '"] [data-tab]').forEach(function (b) { b.classList.remove('is-on'); });
          btn.classList.add('is-on');
          var target = btn.getAttribute('data-tab');
          if (target && document.getElementById(target)) {
            var sec = document.getElementById(target);
            window.scrollTo({ top: sec.getBoundingClientRect().top + window.scrollY - 84, behavior: 'smooth' });
          }
          var panes = $$('[data-pane="' + group + '"] > *');
          if (target && panes.length) {
            panes.forEach(function (p) { p.style.display = 'none'; });
            var pane = document.getElementById(target); if (pane) pane.style.display = '';
          }
        });
      });
    });

    /* گالری + لایت‌باکس */
    $$('[data-gallery]').forEach(function (g) {
      if (g.__nxBound) return; g.__nxBound = true;
      var main = g.querySelector('.nx-gallery-main img');
      var thumbs = $$('.nx-gallery-thumb', g);
      thumbs.forEach(function (t) {
        t.addEventListener('click', function () {
          thumbs.forEach(function (x) { x.classList.remove('is-on'); });
          t.classList.add('is-on');
          var src = t.getAttribute('data-src') || (t.querySelector('img') || {}).getAttribute('src');
          if (main && src) { main.style.opacity = 0; setTimeout(function () { main.src = src; main.style.opacity = 1; }, 180); }
        });
      });
      var more = g.querySelector('[data-gallery-more]');
      var lb = $('#nxLightbox');
      if (lb) {
        var lbImg = lb.querySelector('.nx-lightbox-img');
        var lbCount = lb.querySelector('.nx-lightbox-count');
        var list = thumbs.map(function (t) { return t.getAttribute('data-src') || (t.querySelector('img') || {}).getAttribute('src'); });
        function idxOfMain() {
          var on = thumbs.findIndex(function (t) { return t.classList.contains('is-on'); });
          return on < 0 ? 0 : on;
        }
        window.__nxLbShow = function (i) {
          var idx = (i + list.length) % list.length;
          if (lbImg && list[idx]) lbImg.src = list[idx];
          if (lbCount) lbCount.textContent = fa(idx + 1) + ' / ' + fa(list.length);
          return idx;
        };
        if (main) main.addEventListener('click', function () { open(idxOfMain()); });
        if (more) more.addEventListener('click', function () { open(idxOfMain()); });
        function open(i) { window.__nxLbShow(i); openOverlay(lb); }
        var prev = lb.querySelector('[data-lb-prev]'), next = lb.querySelector('[data-lb-next]');
        if (prev) prev.addEventListener('click', function () { window.__nxLbShow((window.__nxLbIdx || 0) - 1); });
        if (next) next.addEventListener('click', function () { window.__nxLbShow((window.__nxLbIdx || 0) + 1); });
      }
    });

    /* فیلد نظر: سوییچ دو فرم */
    $$('[data-comment-form-toggle]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        $$('[data-comment-form-toggle]').forEach(function (b) { b.classList.remove('is-on'); });
        btn.classList.add('is-on');
        var f1 = $('#commentFormReview'), f2 = $('#commentFormQuestion');
        if (f1) f1.style.display = btn.getAttribute('data-comment-form-toggle') === 'review' ? '' : 'none';
        if (f2) f2.style.display = btn.getAttribute('data-comment-form-toggle') === 'question' ? '' : 'none';
      });
    });

    /* رای مفید بودن */
    $$('.nx-vote').forEach(function (v) {
      if (v.__nxBound) return; v.__nxBound = true;
      v.addEventListener('click', function (e) {
        e.preventDefault();
        v.classList.toggle('is-on');
        var n = v.querySelector('span');
        if (n) {
          var val = parseInt(n.textContent.replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); }), 10) || 0;
          n.textContent = fa(val + (v.classList.contains('is-on') ? 1 : -1));
        }
      });
    });

    /* استپر تعداد */
    $$('[data-qty-plus],[data-qty-minus]').forEach(function (q) {
      if (q.__nxBound) return; q.__nxBound = true;
      q.addEventListener('click', function () {
        var box = q.closest('.nx-qty');
        if (!box) return;
        var span = box.querySelector('span');
        var input = box.querySelector('input');
        if (input) {
          var val2 = parseInt(input.value, 10) || 1;
          val2 += q.hasAttribute('data-qty-plus') ? 1 : -1;
          if (val2 < 1) val2 = 1;
          input.value = val2;
          input.dispatchEvent(new Event('change', { bubbles: true }));
          return;
        }
        var val = parseInt((span.textContent || '1').replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); }), 10) || 1;
        val += q.hasAttribute('data-qty-plus') ? 1 : -1;
        if (val < 1) val = 1;
        span.textContent = fa(val);
      });
    });

    /* بازگشت به بالا */
    var topBtn = $('.nx-fab--top');
    if (topBtn && !topBtn.__nxBound) {
      topBtn.__nxBound = true;
      topBtn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    }

    /* جستجو: جستجوهای اخیر + چیپ‌های داغ */
    (function () {
      var ov = $('#nxSearch'); if (!ov || ov.__nxBound) return;
      ov.__nxBound = true;
      var inp = ov.querySelector('input');
      var recentWrap = ov.querySelector('[data-search-recent]');
      var KEY = 'nx-recent-search';
      function getRecent() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
      function addRecent(q) {
        if (!q) return;
        var list = getRecent().filter(function (x) { return x !== q; });
        list.unshift(q); list = list.slice(0, 6);
        try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {}
        renderRecent();
      }
      window.nxAddRecentSearch = addRecent;
      function renderRecent() {
        if (!recentWrap) return;
        var list = getRecent();
        recentWrap.innerHTML = list.length
          ? list.map(function (q) { return '<button class="nx-chip" data-recent-q="' + q.replace(/"/g, '&quot;') + '"><svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>' + q + '</button>'; }).join('')
          : '<span class="text-muted" style="font-size:12px">هنوز جست‌وجویی ثبت نشده است</span>';
      }
      renderRecent();
      ov.addEventListener('click', function (e) {
        var chip = e.target.closest('[data-recent-q]');
        if (chip && inp) { inp.value = chip.getAttribute('data-recent-q'); inp.focus(); }
      });
      ov.querySelectorAll('[data-search-tag]').forEach(function (chip) {
        if (chip.__nxBound) return; chip.__nxBound = true;
        chip.addEventListener('click', function () { if (inp) { inp.value = chip.textContent.trim(); inp.focus(); } });
      });
    })();

    /* تیکر‌های مارکی (تکرار محتوا برای حلقهٔ بی‌پایان) */
    $$('.nx-marquee-track,.nx-ticker-track').forEach(function (t) {
      if (!t.getAttribute('data-duped')) { t.innerHTML += t.innerHTML; t.setAttribute('data-duped', '1'); }
    });
  }

  /* بازسازی برای SPA — موتور nx-spa.js این تابع را بعد از هر ناوبری صدا می‌زند */
  window.nxReinit = nxBindUI;
  window.nxReinitExtra = null; /* پکیج‌ها/گروه‌ها می‌توانند قلاب اضافه ثبت کنند */

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', nxBindUI);
  } else {
    nxBindUI();
  }
  document.addEventListener('nexus:navigated', function () {
    requestAnimationFrame(function () {
      nxBindUI();
      if (typeof window.nxReinitExtra === 'function') { try { window.nxReinitExtra(); } catch (e) { /* noop */ } }
    });
  });
})();
