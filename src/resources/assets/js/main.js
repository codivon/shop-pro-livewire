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
  /* فاز ۱۳ — اورلی بسته باید واقعاً غیرقابل‌تعامل باشد:
     visibility:hidden از CSS کافی نیست (کش کهنهٔ SW یا قاعدهٔ لودنشده =
     تصویر اسلایدر جستجو با درگ وسط صفحه گرفته می‌شد). اکنون پس از پایان
     ترنزیشن بسته‌شدن display:none می‌شود و هنگام بازشدن برمی‌گردد. */
  var OVERLAY_CLOSE_MS = 320;
  function hardHide(ov) {
    if (ov && !ov.classList.contains('is-open')) ov.style.display = 'none';
  }
  function openOverlay(sel) {
    var ov = typeof sel === 'string' ? $(sel) : sel; if (!ov) return;
    if (ov.__nxHideTimer) { clearTimeout(ov.__nxHideTimer); ov.__nxHideTimer = null; }
    if (ov.style.display === 'none') ov.style.display = '';
    /* یک فریم صبر تا display قبل از ترنزیشن اعمال شود */
    requestAnimationFrame(function () { ov.classList.add('is-open'); });
    document.body.style.overflow = 'hidden';
    /* فاز ۲۹ — ویجت شناور پشتیبانی روی منوی موبایل نباید دیده شود */
    if (ov.id === 'nxMobileNav') document.body.classList.add('nx-fw-hide');
  }
  function closeOverlay(ov) {
    ov.classList.remove('is-open');
    if (ov.__nxHideTimer) clearTimeout(ov.__nxHideTimer);
    ov.__nxHideTimer = setTimeout(function () { hardHide(ov); ov.__nxHideTimer = null; }, OVERLAY_CLOSE_MS);
    if (!$('.nx-modal.is-open,.nx-drawer.is-open,.nx-search-overlay.is-open,.nx-lightbox.is-open')) document.body.style.overflow = '';
    /* فاز ۲۹ — با بسته شدن منوی موبایل، ویجت شناور برمی‌گردد */
    document.body.classList.remove('nx-fw-hide');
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

    /* فاز ۱۳ — اورلی‌های بستهٔ ابتدای لود بلافاصله display:none می‌شوند
       (حتی اگر CSS قالب هنوز لود/پارس نشده باشد، تصویر اسلایدر جستجو و
       محتوای مودال‌ها هیچ‌جا قابل درگ/کلیک نیست — ریشهٔ «درگ وسط صفحه،
       تصویر اسلایدر جستجو درگ می‌شود») */
    $$('.nx-modal,.nx-drawer,.nx-search-overlay,.nx-lightbox').forEach(hardHide);

    /* فاز ۱۳ — درگ بومی تصویر داخل اورلی‌های بسته به‌هیچ‌عنوان شروع نمی‌شود */
    document.addEventListener('dragstart', function (e) {
      var img = e.target && e.target.closest ? e.target.closest('img') : null;
      if (!img) return;
      var ov = img.closest('.nx-modal,.nx-drawer,.nx-search-overlay,.nx-lightbox');
      if (ov && !ov.classList.contains('is-open')) { e.preventDefault(); return; }
      /* تصویرهای ریل/اسلایدر تم هم هرگز درگ بومی نمی‌گیرند (درگِ خودِ ریل باید کار کند) */
      if (img.closest('.nx-rail,.nx-search-slider,.nx-gallery,.nx-hv-track,[data-nx-rail]')) e.preventDefault();
    }, true);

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

    /* فاز ۱۴ — بعد از هر ناوبری SPA هم اورلی‌های بسته display:none می‌شوند؛
       DOM تازهٔ سرور inline display ندارد (فقط visibility:hidden از CSS) و
       حلقهٔ یک‌بارهٔ پایین دیگر اجرا نمی‌شود — ریشهٔ «بعد از جابه‌جایی،
       اورلی جستجو وسط صفحه می‌نشیند و مزاحم است» */
    $$('.nx-modal,.nx-drawer,.nx-search-overlay,.nx-lightbox').forEach(function (ov) {
      if (!ov.classList.contains('is-open')) hardHide(ov);
    });

    /* toggle تم و رنگ‌بندی — کوکی هم نوشته می‌شود تا بعد از ناوبری SPA،
       سرور همان تم/رنگ را در data-theme/data-accent رندر کند (ریشهٔ
       «تم بعد از رفتن به صفحهٔ دیگر تغییر می‌کند» — localStorage فقط
       در لود کامل خوانده می‌شد) */
    $$('[data-theme-toggle]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function () {
        var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', cur);
        try { localStorage.setItem('nx-theme', cur); } catch (e) {}
        try { document.cookie = 'nx-theme=' + cur + ';path=/;max-age=31536000;SameSite=Lax'; } catch (e) {}
      });
    });
    $$('[data-accent-dot]').forEach(function (dot) {
      if (dot.__nxBound) return; dot.__nxBound = true;
      dot.addEventListener('click', function () {
        var acc = dot.getAttribute('data-accent-dot');
        applyAccent(acc);
        try { localStorage.setItem('nx-accent', acc); } catch (e) {}
        try { document.cookie = 'nx-accent=' + acc + ';path=/;max-age=31536000;SameSite=Lax'; } catch (e) {}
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
          /* فاز ۱۲ — ضدبیرون‌زدگی: پنل بازشده هرگز از ویوپورت بیرون نزند */
          var mega = li.querySelector('.nx-mega');
          if (mega) {
            mega.style.removeProperty('left'); mega.style.removeProperty('right');
            var r = mega.getBoundingClientRect(), vw = window.innerWidth, pad = 12;
            if (r.left < pad) { mega.style.left = (parseInt(getComputedStyle(mega).left, 10) || 0) + (pad - r.left) + 'px'; }
            else if (r.right > vw - pad) { mega.style.right = ((parseInt(getComputedStyle(mega).right, 10) || 0) + (r.right - (vw - pad))) + 'px'; }
          }
        }, 90);
      });
      li.addEventListener('mouseleave', function () {
        clearTimeout(t);
        t = setTimeout(function () { li.classList.remove('is-open'); }, 260);
      });
    });

    /* ریل‌های درگ‌پذیر — فاز ۱۲: درگ ماوس با capture تنبل (فقط پس از
       حرکت واقعی >6px) — ریشهٔ «کلیک روی کارت محصول به تک‌صفحه نمی‌رود»
       این بود که setPointerCapture در لحظهٔ pointerdown روی ریل انجام
       می‌شد و طبق spec، clickِ بعدی به خود ریل RETARGET می‌شد و هرگز به
       <a> داخل کارت نمی‌رسید (کلیکِ همهٔ کارت‌ها/دکمه‌های داخل ریل‌ها
       بی‌اثر بود). اکنون: بدون capture و بدون preventDefault در پایین —
       کلیک سالم به لینک می‌رسد؛ capture فقط وقتی درگ واقعی شروع شود —
       که در آن حالت click به ریل بازمی‌گردد (همان جایی که با
       data-dragged سرکوب می‌شود) و پرش ناوبری رخ نمی‌دهد. */
    $$('.nx-rail').forEach(function (rail) {
      if (rail.__nxBound) return; rail.__nxBound = true;
      var isDown = false, startX = 0, startScroll = 0, moved = 0, dragging = false, captured = false, pointerId = null;
      /* فاز ۱۲ — کلاس is-drag هرگز در لحظهٔ pointerdown اضافه نمی‌شود!
         ریشهٔ واقعی «کلیک روی کارت محصول به تک‌صفحه نمی‌رود»: CSS قاعدهٔ
         .nx-rail.is-drag * {pointer-events:none} دارد؛ is-dragِ زودهنگام
         یعنی در لحظهٔ pointerup/click هیچ فرزندی (img/a) hit-test نمی‌شود
         و click به خود ریل می‌خورد ⇒ لینک هرگز فعال نمی‌شد. اکنون is-drag
         فقط با درگ واقعی (>6px) اضافه می‌شود — کلیک سالم به لینک می‌رسد
         و پایان درگ هم با data-dragged سرکوب می‌شود. */
      function down(x, id) { isDown = true; dragging = false; captured = false; moved = 0; startX = x; startScroll = rail.scrollLeft; pointerId = id; }
      function startDrag() {
        if (dragging) return;
        dragging = true;
        rail.classList.add('is-drag');
        if (!captured && pointerId !== null) {
          try { rail.setPointerCapture(pointerId); captured = true; } catch (err) { /* noop */ }
        }
      }
      function move(x) {
        if (!isDown) return;
        moved = Math.abs(x - startX);
        if (moved > 6) startDrag();
        if (dragging) rail.scrollLeft = startScroll - (x - startX);
      }
      function up() {
        if (!isDown) return;
        isDown = false;
        rail.classList.remove('is-drag');
        if (captured) { try { rail.releasePointerCapture(pointerId); } catch (err) { /* noop */ } }
        if (dragging) {
          rail.dataset.dragged = '1';
          setTimeout(function () { delete rail.dataset.dragged; }, 80);
        }
      }

      /* درگ بومی تصویر/متن هرگز شروع نشود — ریشهٔ «درگ ماوس کار نمی‌کند» */
      rail.addEventListener('dragstart', function (e) { e.preventDefault(); });
      Array.prototype.forEach.call(rail.querySelectorAll('img'), function (img) { img.draggable = false; });

      /* ماوس: Pointer Events — بدون capture و بدون is-drag در لحظهٔ پایین */
      rail.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'touch') return; /* تاچ = اسکرول بومی */
        if (e.button !== 0) return;
        down(e.clientX, e.pointerId);
      });
      rail.addEventListener('pointermove', function (e) {
        if (e.pointerType === 'touch') return;
        move(e.clientX);
        if (dragging) e.preventDefault(); /* حین درگ واقعی: انتخاب متن خاموش */
      });
      ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(function (ev) {
        rail.addEventListener(ev, function (e) {
          if (e.type === 'pointerup' && e.pointerType === 'touch') return;
          up();
        });
      });

      /* تاچ: is-drag فقط وقتی انگشت واقعاً حرکت کرد (سوایپ) — تپ سالم
         هرگز is-drag نمی‌گیرد تا کلیک/تپ به لینک برسد؛ اسکرول افقی را
         خود مرورگر انجام می‌دهد و اسنپ با درگ واقعی خاموش می‌شود */
      rail.addEventListener('touchmove', function () { startDrag(); }, { passive: true });
      rail.addEventListener('touchend', function () { rail.classList.remove('is-drag'); }, { passive: true });
      rail.addEventListener('touchcancel', function () { rail.classList.remove('is-drag'); }, { passive: true });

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

    /* فاز ۲۸ — منوی موبایل: آکاردئون «+» بازگشتی (دسته‌ها + منوهای پنل).
       ریشهٔ «زیرمنوها/دسته‌بندی‌های فرزند در حالت گوشی باز نمی‌شوند»: هر
       گره‌ای که فرزند دارد دکمهٔ + دارد و با کلیک، بدنهٔ زیرشاخهٔ همان گره
       باز می‌شود (تا آخرین فرزند). لینکِ عنوان همیشه به مقصدش می‌رود؛ فقط
       اگر گره مقصد نداشت (#)، کلیک روی عنوان هم نقش تاگل را می‌گیرد. */
    function nxMnavAccToggle(cat, btn) {
      if (!cat) return;
      var open = !cat.classList.contains('is-open');
      cat.classList.toggle('is-open', open);
      if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (!open) return;
      /* بازشدن باید دیده شود: پنل طوری اسکرول می‌شود که سرستونِ گره در دید بماند */
      var panel = cat.closest('.nx-modal-panel');
      var row = cat.querySelector(':scope > .nx-mnav-cat-row');
      if (!panel || !row) return;
      requestAnimationFrame(function () {
        var rr = row.getBoundingClientRect(), pr = panel.getBoundingClientRect();
        if (rr.bottom > pr.bottom - 8) {
          panel.scrollBy({ top: (rr.bottom - pr.bottom) + 28, behavior: 'smooth' });
        }
      });
    }
    $$('#nxMobileNav [data-nx-acc-btn]').forEach(function (btn) {
      if (btn.__nxBound) return; btn.__nxBound = true;
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        nxMnavAccToggle(btn.closest('.nx-mnav-cat'), btn);
      });
    });
    $$('#nxMobileNav .nx-mnav-nolink > .nx-mnav-cat-row > .nx-mnav-cat-link').forEach(function (a) {
      if (a.__nxBound) return; a.__nxBound = true;
      a.addEventListener('click', function (e) {
        e.preventDefault();
        nxMnavAccToggle(a.closest('.nx-mnav-cat'), a.parentElement.querySelector('.nx-mnav-plus'));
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

    /* گالری + لایت‌باکس — فاز ۱۳ (بازطراحی طبق درخواست کاربر):
       • فلش قبلی/بعدی روی تصویر اصلی حذف شد
       • ریل بندنگاشت فقط ۴ تصویر اول؛ آخرین تصویرِ قابل‌مشاهده برچسب
         «N تصویر» (شمارش کل) دارد که گالری کامل را باز می‌کند (دکمهٔ بزرگ‌نمایی هم)
       • لایت‌باکس = فهرست کامل NX_GALLERY + نوار بندنگاشت پایین با حالت فعال */
    $$('[data-gallery]').forEach(function (g) {
      if (g.__nxBound) return; g.__nxBound = true;
      var main = g.querySelector('.nx-gallery-main img');
      var thumbs = $$('.nx-gallery-thumb', g);
      var more = g.querySelector('[data-gallery-more]');
      /* فهرست کامل گالری — از NX_GALLERY (تا «+N» همهٔ تصاویر را باز کند) */
      var fullList = (window.NX_GALLERY && window.NX_GALLERY.official && window.NX_GALLERY.official.length)
        ? window.NX_GALLERY.official.map(function (s) { return s.src; })
        : thumbs.map(function (t) { return t.getAttribute('data-src') || (t.querySelector('img') || {}).getAttribute('src'); });
      /* تصویرِ هر بندنگاشتِ ریل با ایندکس واقعی خودش در فهرست کامل جفت است */
      var railSrcs = thumbs.map(function (t) { return t.getAttribute('data-src'); });
      function idxOfSrc(src) {
        var i = fullList.indexOf(src);
        return i < 0 ? 0 : i;
      }
      function railIndexOfMain() {
        var on = thumbs.findIndex(function (t) { return t.classList.contains('is-on'); });
        if (on < 0) return 0;
        return Math.max(0, idxOfSrc(railSrcs[on]));
      }
      function show(idx) {
        idx = (idx + railSrcs.length) % railSrcs.length;
        thumbs.forEach(function (x, i) { x.classList.toggle('is-on', i === idx); });
        var src = railSrcs[idx];
        if (main && src) { main.style.opacity = 0; setTimeout(function () { main.src = src; main.style.opacity = 1; }, 140); }
        g.__nxGalIdx = idx;
      }
      thumbs.forEach(function (t, i) {
        t.addEventListener('click', function (e) {
          /* کلیک روی برچسب «+N تصویر» = بازکردن گالری کامل، نه سوییچ تصویر */
          if (e.target.closest && e.target.closest('.nx-gallery-thumb-more')) {
            e.preventDefault(); e.stopPropagation();
            openGallery(i);
            return;
          }
          show(i);
        });
      });
      /* فاز ۱۳ — «openGallery» در سطح خود callback تعریف می‌شود؛ نام open
         در اسکوپ بیرونی به window.open می‌رسید و کلیکِ «+N تصویر» به‌جای
         بازکردن گالری به /product/{index} ناوبری می‌کرد! */
      function openGallery(i) {
        var lb = $('#nxLightbox');
        if (!lb) return;
        var lbImg = lb.querySelector('.nx-lightbox-img');
        var lbCount = lb.querySelector('.nx-lightbox-count');
        var lbThumbs = $$('[data-lb-thumb]', lb);
        window.__nxLbShow = function (i2) {
          var idx = (i2 + fullList.length) % fullList.length;
          if (lbImg && fullList[idx]) lbImg.src = fullList[idx];
          if (lbCount) lbCount.textContent = fa(idx + 1) + ' / ' + fa(fullList.length);
          lbThumbs.forEach(function (t, k) { t.classList.toggle('is-on', Number(t.getAttribute('data-lb-thumb')) === idx); });
          var on = lb.querySelector('.nx-lightbox-thumb.is-on');
          if (on && on.scrollIntoView) on.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
          window.__nxLbIdx = idx;
          return idx;
        };
        if (!lb.__nxBound) {
          lb.__nxBound = true;
          var prev = lb.querySelector('[data-lb-prev]'), next = lb.querySelector('[data-lb-next]');
          if (prev) prev.addEventListener('click', function () { window.__nxLbShow((window.__nxLbIdx || 0) - 1); });
          if (next) next.addEventListener('click', function () { window.__nxLbShow((window.__nxLbIdx || 0) + 1); });
          lbThumbs.forEach(function (t) {
            t.addEventListener('click', function () { window.__nxLbShow(Number(t.getAttribute('data-lb-thumb'))); });
          });
        }
        window.__nxLbIdx = i;
        window.__nxLbShow(i);
        openOverlay(lb);
      }
      window.nxGalleryOpen = openGallery;

      if (more) more.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); openGallery(railIndexOfMain()); });
      if (main) main.addEventListener('click', function () { openGallery(railIndexOfMain()); });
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
