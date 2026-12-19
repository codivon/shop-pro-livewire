/* ============================================================
   NexusTheme — ویجت‌های تعاملی سکشن‌های NEXSU (nx-widgets.js)
   ------------------------------------------------------------
   رفتارهای بازپوسته‌سازی ویجت‌ها — پورت‌شده از assets/js/main.js
   قالب NEXSU با خواندن پیکربندی هر ویجت از JSON درون صفحه
   (data-nx-* = خروجی گزینه‌های ادمین). همهٔ اتصال‌ها با گارد
   __nxWBound و از طریق nxReinitExtra پس از هر ناوبری SPA دوباره
   اجرا می‌شوند.
   ============================================================ */
(function () {
  'use strict';

  function nxBindWidgets() {
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };
    var money = function (n) { return fa(String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ',')); };
    var toast = function (m, t, s) { if (window.nxToast) window.nxToast(m, t || 'info', s); };
    var isRTL = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl' ||
                (getComputedStyle(document.documentElement).direction === 'rtl');

    /* ---------- پارالاکس ماوس (data-parallax) — فاز ۱۴ بازنویسی کارایی ----------
       ریشهٔ «ویجت‌های اسکرول‌دار خیلی کند و لگ‌دار»: هندلر قبلی در هر
       mousemove کل صفحه را querySelectorAll می‌کرد و با نوشتن margin
       (layout-trigger) هر فریم reflow تمام صفحه می‌گرفت؛ اکنون:
       ۱) فهرست عناصر کش می‌شود ۲) به‌روزرسانی در rAF حداکثر یک‌بار در فریم
       ۳) به‌جای margin از transform (فقط compositor، بدون reflow) */
    if (window.matchMedia('(hover:hover)').matches) {
      var px = $$('[data-parallax]').filter(function (el) { return !el.__nxPx; });
      if (px.length) {
        px.forEach(function (el) { el.__nxPx = true; });
        if (!document.__nxPxBound) {
          document.__nxPxBound = true;
          var pxRaf = null, pxX = 0, pxY = 0, pxCached = null;
          document.addEventListener('mousemove', function (e) {
            pxX = e.clientX / window.innerWidth - .5;
            pxY = e.clientY / window.innerHeight - .5;
            if (pxRaf) return;
            pxRaf = requestAnimationFrame(function () {
              pxRaf = null;
              if (!pxCached || pxCached.__nxDirty) {
                pxCached = $$('[data-parallax]');
                pxCached.__nxDirty = false;
              }
              for (var i = 0; i < pxCached.length; i++) {
                var el = pxCached[i];
                if (!el.isConnected) continue;
                var depth = parseFloat(el.getAttribute('data-parallax')) || 20;
                el.style.transform = 'translate3d(' + (-pxX * depth) + 'px,' + (-pxY * depth) + 'px,0)';
              }
            });
          }, { passive: true });
        }
        /* عناصر تازهٔ SPA — فهرست کش‌شده دوباره ساخته شود */
        if (document.__nxPxList) document.__nxPxList.__nxDirty = true;
        document.__nxPxList = px;
      }
    }

    /* ---------- دکمه‌های مغناطیسی (data-magnetic) ---------- */
    if (window.matchMedia('(hover:hover)').matches) {
      $$('[data-magnetic]').forEach(function (btn) {
        if (btn.__nxWBound) return; btn.__nxWBound = true;
        btn.addEventListener('mousemove', function (e) {
          var r = btn.getBoundingClientRect();
          btn.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .18 + 'px,' + (e.clientY - r.top - r.height / 2) * .24 + 'px)';
        });
        btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
      });
    }

    /* ---------- دکمهٔ ثبت با پیام (data-toast) ---------- */
    $$('[data-add-cart][data-toast]').forEach(function (btn) {
      if (btn.__nxWBound) return; btn.__nxWBound = true;
      btn.addEventListener('click', function () {
        toast(btn.getAttribute('data-toast') || 'ثبت شد', 'ok', 'کارشناسان ما تماس می‌گیرند');
      });
    });

    /* نقاط داغ تصویر — در main.js سراسری هندل می‌شود (بدون دوباره‌سازی) */

    /* ---------- کوییز (data-quiz + data-nx-quiz) — فاز ۸ ---------- */
    $$('[data-quiz]').forEach(function (quiz) {
      if (quiz.__nxWBound) return; quiz.__nxWBound = true;
      var result = quiz.querySelector('[data-quiz-result]');
      var cfg = {};
      try { cfg = JSON.parse(quiz.getAttribute('data-nx-quiz') || '{}'); } catch (e) { cfg = {}; }
      var resMap = {};
      (cfg.options || []).forEach(function (o) { resMap[o.key] = o; });
      quiz.querySelectorAll('.nx-quiz-opt').forEach(function (opt) {
        opt.addEventListener('click', function () {
          quiz.querySelectorAll('.nx-quiz-opt').forEach(function (o) { o.classList.remove('is-on'); });
          opt.classList.add('is-on');
          var o = resMap[opt.getAttribute('data-quiz-opt')] || {};
          var raw = o.resText || o.res || '';
          /* عنوان نتیجه: فیلد اختصاصی صفحه یا تقسیم «!» متن قدیمی */
          var parts = raw.split('!');
          var vTitle = o.resTitle || (parts.length > 1 ? parts[0] + '!' : '');
          var vText = o.resTitle ? raw : (parts.length > 1 ? raw.slice(parts[0].length + 1).trim() : '');
          if (result) {
            var prodHtml = '';
            /* فاز ۱۰ — کالاهای پیشنهادی چندگانه (فیلد صفحه چندکالاست) */
            var nxProds = (o.prods && o.prods.length ? o.prods : (o.prod && o.prod.title ? [o.prod] : []));
            if (nxProds.length) {
              prodHtml = '<div style="display:grid;gap:8px;margin-top:12px">';
              nxProds.forEach(function (p) {
                if (!p || !p.title) return;
                prodHtml += '<a href="' + (p.link || '#') + '" class="nx-prod-chip">' +
                  (p.img ? '<img src="' + p.img + '" alt="" width="44" height="44" loading="lazy">' : '') +
                  '<div><b>' + p.title + '</b><span>' + (p.price ? 'قیمت امروز: ' + p.price + ' تومان' : 'مشاهدهٔ کالا') + '</span></div></a>';
              });
              prodHtml += '</div>';
            }
            var btnHtml = o.link ? '<div style="margin-top:10px"><a href="' + o.link + '" class="nx-btn nx-btn--primary nx-btn--sm">' + (o.linkText || 'مشاهدهٔ پیشنهادها') + '</a></div>' : '';
            result.innerHTML = (vTitle ? '<b class="volt">' + vTitle + '</b>' : '') +
              (vText ? '<p class="text-2" style="font-size:12.5px;margin-top:6px">' + vText + '</p>' : '') +
              prodHtml + btnHtml;
            result.style.display = 'block';
          }
        });
      });
    });

    /* ---------- آزمایشگاه FPS (nx-fps-lab + data-nx-fps) ---------- */
    $$('.nx-fps-lab').forEach(function (lab) {
      if (lab.__nxWBound) return; lab.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(lab.getAttribute('data-nx-fps') || '{}'); } catch (e) { cfg = {}; }
      var gpus = (cfg.gpus && cfg.gpus.length ? cfg.gpus : [{ data: [240, 165, 144, 112, 86] }, { data: [300, 210, 178, 140, 108] }]);
      var games = (cfg.games && cfg.games.length ? cfg.games : [{ name: '', factor: 1 }]);
      var curGpu = Math.max(0, Math.min(gpus.length - 1, parseInt(cfg.default, 10) || 0));
      var settings = { low: .55, mid: .75, high: 1, ultra: 1.25 };
      var qualityNames = { low: 'تنظیمات پایین', mid: 'تنظیمات متوسط', high: 'تنظیمات بالا', ultra: 'تنظیمات اولترا' };
      var curQ = 'high';
      var slider = lab.querySelector('.nx-fps-slider');
      var fill = lab.querySelector('.nx-fps-fill');
      var thumb = lab.querySelector('.nx-fps-thumb');
      var out = lab.querySelector('.nx-fps-value b');
      var sub = lab.querySelector('.nx-fps-value small');
      var gameEls = $$('[data-fps-game]', lab);
      function render(v) {
        v = Math.max(0, Math.min(100, v));
        if (fill) fill.style.width = v + '%';
        if (thumb) thumb.style.setProperty('--fps', v + '%');
        var base = gpus[curGpu] || gpus[0];
        var fps = Math.round((base.data || [])[4] + (((base.data || [])[0] - (base.data || [])[4]) * (v / 100) / settings[curQ]));
        if (out) out.textContent = fa(fps);
        gameEls.forEach(function (g, i) {
          var f = (games[i] && games[i].factor) || 1;
          g.querySelector('b').textContent = fa(Math.round(fps * f));
        });
        if (sub) sub.textContent = qualityNames[curQ] + ' | رزولوشن ۱۰۸۰p';
      }
      function fromEvent(e) {
        if (!slider) return;
        var r = slider.getBoundingClientRect();
        var cx = (e.touches ? e.touches[0].clientX : e.clientX);
        var x = isRTL ? (r.right - cx) : (cx - r.left);
        render((x / r.width) * 100);
      }
      var down = false;
      if (slider) {
        slider.addEventListener('mousedown', function (e) { down = true; fromEvent(e); });
        window.addEventListener('mousemove', function (e) { if (down) fromEvent(e); });
        window.addEventListener('mouseup', function () { down = false; });
        slider.addEventListener('touchstart', fromEvent, { passive: true });
        slider.addEventListener('touchmove', fromEvent, { passive: true });
      }
      $$('[data-fps-quality]', lab).forEach(function (q) {
        q.addEventListener('click', function () {
          $$('[data-fps-quality]', lab).forEach(function (x) { x.classList.remove('is-on'); });
          q.classList.add('is-on');
          curQ = q.getAttribute('data-fps-quality');
          render(parseFloat(thumb && thumb.style.getPropertyValue('--fps')) || 50);
        });
      });
      $$('[data-fps-gpu]', lab).forEach(function (b, i) {
        b.addEventListener('click', function () {
          $$('[data-fps-gpu]', lab).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on');
          curGpu = i;
          render(parseFloat(thumb && thumb.style.getPropertyValue('--fps')) || 50);
          /* فاز ۳ — لینک خرید کارت انتخابی از کالای واقعی فروشگاه
             فاز ۲۱ — اگر ادمین «لینک دکمهٔ خرید» را در تنظیمات ویجت ثابت
             کرده باشد (data-fps-static)، لینک با تعویض کارت بازنویسی نمی‌شود */
          var buy = $('#nxFpsBuyLink', lab) || $('[data-fps-buy]', lab);
          var g = (cfg.gpus || [])[i];
          if (buy && !buy.hasAttribute('data-fps-static') && g && g.link) buy.setAttribute('href', g.link);
        });
      });
      render(60);
    });

    /* ---------- مقایسهٔ کشیدنی (nx-rt-compare) ---------- */
    $$('.nx-rt-compare').forEach(function (cmp) {
      if (cmp.__nxWBound) return; cmp.__nxWBound = true;
      /* فاز ۶ — رفع «درگ خوب کار نمی‌کند و تصویر بلند می‌شود»: درگ بومی
         مرورگر روی <img> جریان mousemove را می‌شکند و شبح تصویر (عکسِ
         کشیده‌شده) دیده می‌شد؛ preventDefault روی mousedown/dragstart +
         تصاویر draggable=false در ویو → درگ صاف و بدون شبح. */
      function set(x) {
        var r = cmp.getBoundingClientRect();
        var v = (isRTL ? (r.right - x) : (x - r.left)) / r.width * 100;
        v = Math.max(6, Math.min(94, v));
        cmp.style.setProperty('--rt', v + '%');
      }
      var down = false;
      cmp.addEventListener('mousedown', function (e) { e.preventDefault(); down = true; set(e.clientX); });
      window.addEventListener('mousemove', function (e) { if (down) set(e.clientX); });
      window.addEventListener('mouseup', function () { down = false; });
      cmp.addEventListener('dragstart', function (e) { e.preventDefault(); });
      cmp.addEventListener('touchstart', function (e) { set(e.touches[0].clientX); }, { passive: true });
      cmp.addEventListener('touchmove', function (e) { set(e.touches[0].clientX); }, { passive: true });
    });

    /* ---------- پیشنهادگر (nx-genius + data-nx-genius) — فاز ۸ ---------- */
    $$('[data-genius]').forEach(function (gen) {
      if (gen.__nxWBound) return; gen.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(gen.getAttribute('data-nx-genius') || '{}'); } catch (e) { cfg = {}; }
      var gSel = { budget: null, use: null };
      var rigs = (cfg.rigs || []).map(function (r) { return r; });
      function gRender() {
        var box = $('.nx-genius-res', gen);
        if (!box || !gSel.budget || !gSel.use) return;
        box.innerHTML = '<span class="nx-typing"><i></i><i></i><i></i></span><p style="margin-top:10px;font-size:12px;color:var(--muted)">در حال تحلیل بهترین ترکیب...</p>';
        setTimeout(function () {
          var r = rigs.filter(function (x) { return String(x.budget) === String(gSel.budget) && String(x.use) === String(gSel.use); })[0];
          if (!r) { box.innerHTML = '<p style="font-size:12.5px;color:var(--muted)">برای این ترکیب پیشنهادی ثبت نشده است.</p>'; return; }
          var orderLink = r.link || (r.prod && r.prod.link) || (cfg.ctaLink || '/products');
          var prodHtml = '';
          if (r.prod && r.prod.title) {
            prodHtml = '<a href="' + (r.prod.link || orderLink) + '" class="nx-prod-chip" style="margin-top:12px">' +
              (r.prod.img ? '<img src="' + r.prod.img + '" alt="" width="44" height="44" loading="lazy">' : '') +
              '<div><b>' + r.prod.title + '</b><span>کالای همین پیشنهاد' + (r.prod.price ? ' — ' + r.prod.price + ' تومان' : '') + '</span></div></a>';
          }
          box.innerHTML = '<div class="nx-genius-rig">' +
            (r.badge ? '<span class="nx-genius-badge">' + r.badge + '</span>' : '') +
            '<b>' + r.name + '</b><span>' + (r.tag || '') + '</span>' +
            '<div class="nx-pcard-specs">' + (r.specs || []).map(function (x) { return '<span>' + x + '</span>'; }).join('') + '</div>' +
            '<div class="nx-genius-price">' + money(r.price || 0) + ' <small style="font-size:11px;color:var(--muted)">تومان</small></div>' +
            prodHtml +
            '<a href="' + orderLink + '" class="nx-btn nx-btn--primary nx-btn--sm" style="margin-top:12px">' + (cfg.ctaText || 'مشاهده و سفارش') + '</a></div>';
        }, 900);
      }
      $$('[data-genius-budget]', gen).forEach(function (b) {
        b.addEventListener('click', function () {
          $$('[data-genius-budget]', gen).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on'); gSel.budget = b.getAttribute('data-genius-budget'); gRender();
        });
      });
      $$('[data-genius-use]', gen).forEach(function (b) {
        b.addEventListener('click', function () {
          $$('[data-genius-use]', gen).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on'); gSel.use = b.getAttribute('data-genius-use'); gRender();
        });
      });
    });

    /* ---------- جعبه شانس (nx-loot + data-nx-loot) — فاز ۸ ----------
       منبع «صفحهٔ امکانات قالب»: جایزه فقط با POST front.nx-loot.claim
       سمت سرور با «انتخاب وزن‌دار» گرفته و ثبت می‌شود؛ هر بازدیدکننده
       در هر روز فقط یک‌بار (LootboxController). منبع کالا/دستی: مثل قبل
       انتخاب تصادفی سمت کاربر. */
    $$('[data-loot]').forEach(function (loot) {
      if (loot.__nxWBound) return; loot.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(loot.getAttribute('data-nx-loot') || '{}'); } catch (e) { cfg = {}; }
      var lootBox = $('.nx-loot-box', loot);
      if (!lootBox) return;
      var prizeBox = $('.nx-loot-prize', loot);
      var claimed = !!cfg.claimed;
      var claimedPrize = cfg.claimedPrize || null;

      function prizeHtml(z) {
        var inner = '<b style="font-size:13px;color:var(--muted)">جعبه باز شد و این جایزه‌ی توست:</b>' +
          '<div class="nx-genius-rig" style="margin-top:8px"><b>' + (z.n || '') + '</b><span>' + (z.s || '') + '</span>';
        if (z.type === 'product') {
          inner += '<div style="display:flex;align-items:center;gap:10px;margin-top:10px;flex-wrap:wrap">' +
            (z.img ? '<img src="' + z.img + '" alt="" width="52" height="52" loading="lazy" style="border-radius:12px;border:1px solid var(--line)">' : '') +
            (z.p ? '<div><b style="font-family:var(--font-display)">' + money(String(z.p)) + '</b> <small style="font-size:11px;color:var(--muted)">تومان</small></div>' : '') +
            '</div>';
        } else if (z.type === 'code' && z.code) {
          inner += '<div class="nx-loot-code"><code dir="ltr">' + z.code + '</code><button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-loot-copy>کپی کد</button></div>' +
            '<p style="font-size:11px;color:var(--muted);margin-top:6px">این کد را در سبد خرید وارد کن</p>';
        }
        var link = z.link || (z.type === 'product' ? (cfg.ctaLink || '/product/specials') : '');
        if (link) {
          inner += '<div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap"><a href="' + link + '" class="nx-btn nx-btn--primary nx-btn--sm">' +
            (z.type === 'product' ? 'مشاهده و خرید' : (cfg.ctaText || 'دریافت جایزه')) + '</a>';
          if (!claimed) inner += '<button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-loot-again>' + (cfg.againText || 'یک‌بار دیگر') + '</button>';
          inner += '</div>';
        }
        inner += '</div>';
        if (claimed) inner += '<p class="nx-loot-lock" style="font-size:11.5px;color:var(--amber);margin-top:10px"><svg width="12" height="12" style="vertical-align:-2px"><use href="#i-lock"/></svg> ' + (cfg.claimedText || 'امروز جایزه‌ات را گرفتی! فردا دوباره سر بزن.') + '</p>';
        return inner;
      }

      function bindPrize(z) {
        var cp = $('[data-loot-copy]', prizeBox);
        if (cp) cp.addEventListener('click', function () {
          var done = function () { toast('کد کپی شد', 'ok', 'در سبد خرید استفاده کن'); };
          if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(z.code || '').then(done, done);
          else done();
        });
        var again = $('[data-loot-again]', prizeBox);
        if (again) again.addEventListener('click', function () {
          /* با محدودیت روزانه، بازکردن دوباره = همان جایزهٔ امروز */
          loot.classList.remove('is-open');
          setTimeout(function () {
            loot.classList.add('is-open');
            prizeBox.innerHTML = prizeHtml(z);
            bindPrize(z);
          }, 350);
        });
      }

      function showPrize(z, isLocked) {
        if (isLocked) claimed = true;
        prizeBox.innerHTML = prizeHtml(z);
        bindPrize(z);
      }

      lootBox.addEventListener('click', function () {
        if (loot.classList.contains('is-open')) return;
        if (!prizeBox) return;

        /* منبع صفحهٔ امکانات قالب — جایزه از سرور با ثبت روزانه */
        if (cfg.source === 'page') {
          if (claimed && claimedPrize) { loot.classList.add('is-open'); showPrize(claimedPrize, true); return; }
          loot.classList.add('is-shake');
          setTimeout(function () {
            loot.classList.remove('is-shake');
            fetch(cfg.claimUrl, {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': cfg.csrf || '', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
              credentials: 'same-origin'
            }).then(function (r) { return r.json(); }).then(function (res) {
              loot.classList.add('is-open');
              if (res && res.ok && res.prize) {
                showPrize(res.prize, false);
                toast('جایزه گرفتی!', 'ok', res.prize.n || '');
              } else if (res && res.claimed && res.prize) {
                showPrize(res.prize, true);
                toast('امروز گرفتی', 'warn', 'فردا دوباره سر بزن');
              } else {
                prizeBox.innerHTML = '<p style="font-size:12.5px;color:var(--muted)">' + ((res && res.message) || 'فعلاً جعبه‌ای برای باز شدن نیست.') + '</p>';
              }
            }).catch(function () {
              loot.classList.remove('is-shake');
              prizeBox.innerHTML = '<p style="font-size:12.5px;color:var(--muted)">ارتباط برقرار نشد؛ دوباره تلاش کن.</p>';
            });
          }, 520);
          return;
        }

        /* منبع قدیمی — انتخاب تصادفی سمت کاربر (کالاهای فروشگاه / خطوط دستی) */
        var prizes = cfg.prizes || [];
        if (!prizes.length) return;
        loot.classList.add('is-shake');
        setTimeout(function () {
          loot.classList.remove('is-shake');
          loot.classList.add('is-open');
          var z = prizes[Math.floor(Math.random() * prizes.length)];
          prizeBox.innerHTML =
            '<b style="font-size:13px;color:var(--muted)">جعبه باز شد و این جایزه‌ی توست:</b>' +
            '<div class="nx-genius-rig" style="margin-top:8px"><b>' + z.n + '</b><span>' + (z.s || '') + '</span>' +
            (z.p ? '<div class="nx-genius-price" style="margin-top:8px">' + money(z.p || 0) + ' <small style="font-size:11px;color:var(--muted)">تومان</small></div>' : '') +
            '<div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap"><a href="' + (z.link || cfg.ctaLink || '/product/specials') + '" class="nx-btn nx-btn--primary nx-btn--sm">' + (z.type === 'product' ? 'مشاهده و خرید' : (cfg.ctaText || 'بردنش')) + '</a>' +
            '<button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-loot-again>' + (cfg.againText || 'یک‌بار دیگر') + '</button></div></div>';
          $('[data-loot-again]', prizeBox).addEventListener('click', function () {
            loot.classList.remove('is-open');
            prizeBox.innerHTML = '<p style="font-size:12.5px;color:var(--muted)">جعبه دوباره بسته شد. یک شانس دیگر؟</p>';
          });
        }, 520);
      });

      /* وضعیت «امروز گرفته» — مستقیم باز نشان داده می‌شود */
      if (claimed && claimedPrize) {
        loot.classList.add('is-open');
        showPrize(claimedPrize, true);
      }
    });

    /* ---------- نبض قیمت (nx-pulse + data-nx-pulse) — فاز ۸ ----------
       حالت چندکالا (صفحهٔ امکانات قالب): چیپ‌های [data-pulse-prod]
       بین کالاها جابه‌جا می‌شوند (عنوان/تصویر/قیمت واقعی هر کالا) و
       چیپ‌های [data-pulse-range] بازهٔ ۷/۳۰/۹۱ روز را عوض می‌کنند. */
    $$('[data-pulse]').forEach(function (pulse) {
      if (pulse.__nxWBound) return; pulse.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(pulse.getAttribute('data-nx-pulse') || '{}'); } catch (e) { cfg = {}; }
      var prods = cfg.products || [];
      var curProd = 0;
      var DATA = cfg.data || {};
      var lbl = cfg.labels || { '7': 'هفته گذشته', '30': 'ماه گذشته', '91': 'سه ماه' };
      var defaultRange = cfg.default || '30';
      if (!DATA[defaultRange]) defaultRange = Object.keys(DATA)[0];
      if (!defaultRange) return;
      var cur = { d: DATA[defaultRange], pts: [], w: 560, h: 150 };

      function dataFor(i) {
        if (prods[i] && prods[i].data && Object.keys(prods[i].data).length) return prods[i].data;
        return DATA;
      }

      function draw(range) {
        var d = dataFor(curProd)[range];
        if (!d) {
          /* بازهٔ درخواستی برای این کالا تاریخچه ندارد — نزدیک‌ترین بازه */
          var keys = Object.keys(dataFor(curProd));
          if (!keys.length) return;
          range = keys[keys.length - 1];
          d = dataFor(curProd)[range];
        }
        var w = 560, h = 150, min = Math.min.apply(null, d), max = Math.max.apply(null, d), pad = 8;
        var pts = d.map(function (v, i) {
          var t = i / (d.length - 1);
          var x = pad + (w - pad * 2) * (isRTL ? (1 - t) : t);
          var y = pad + (h - pad * 2) * (1 - (v - min) / (max - min || 1));
          return [x, y];
        });
        cur = { d: d, pts: pts, w: w, h: h };
        var line = pts.map(function (p) { return p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' ');
        var svg = $('.nx-pulse-svg', pulse);
        if (svg) {
          svg.innerHTML =
            '<defs><linearGradient id="ppg' + (pulse.__nxId = pulse.__nxId || Math.floor(Math.random() * 9999)) + '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:var(--volt);stop-opacity:.32"/><stop offset="1" style="stop-color:var(--volt);stop-opacity:0"/></linearGradient></defs>' +
            '<polygon points="' + pad + ',' + (h - pad) + ' ' + line + ' ' + (w - pad) + ',' + (h - pad) + '" style="fill:url(#ppg' + pulse.__nxId + ')"/>' +
            '<polyline points="' + line + '" style="fill:none;stroke:var(--volt);stroke-width:2.5;stroke-linejoin:round;stroke-linecap:round"/>';
          svg.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
        }
        $$('[data-pulse-range]', pulse).forEach(function (b) { b.classList.toggle('is-on', b.getAttribute('data-pulse-range') === range); });
        var sub = $('.nx-pulse-sub', pulse);
        if (sub) sub.textContent = lbl[range] || '';
        var delta = ((d[d.length - 1] - d[0]) / d[0] * 100);
        var el = $('.nx-pulse-delta', pulse);
        if (el) {
          el.className = 'nx-pulse-delta ' + (delta <= 0 ? 'down' : 'up');
          el.textContent = (delta <= 0 ? '▼ ' : '▲ ') + fa(Math.abs(delta).toFixed(1)) + '٪ در ' + (lbl[range] || '');
        }
      }

      function paintProd() {
        var p = prods[curProd];
        if (!p) return;
        var titleB = $('.nx-pulse-head b', pulse);
        if (titleB) {
          titleB.childNodes[0] && (titleB.childNodes[0].textContent = p.title);
        }
        var img = $('.nx-pulse-head img', pulse);
        if (img) {
          if (p.img) { img.src = p.img; img.style.display = ''; } else { img.style.display = 'none'; }
        }
        var link = $('.nx-pulse-head a', pulse);
        if (link && p.link) link.setAttribute('href', p.link);
        var priceB = $('.nx-pulse-head div[style*="text-align:end"] b', pulse);
        if (priceB) priceB.textContent = p.price;
      }

      (function () {
        var svg = $('.nx-pulse-svg', pulse);
        var dot = $('.nx-pulse-dot', pulse), tip = $('.nx-pulse-tip', pulse);
        if (!svg || !dot) return;
        svg.addEventListener('mousemove', function (e) {
          var r = svg.getBoundingClientRect();
          var rel = isRTL ? (r.right - e.clientX) / r.width : (e.clientX - r.left) / r.width;
          var d = cur.d, pts = cur.pts;
          var i = Math.max(0, Math.min(d.length - 1, Math.round(rel * (d.length - 1))));
          dot.style.left = (pts[i][0] / cur.w * 100) + '%';
          dot.style.top = (pts[i][1] / cur.h * 100) + '%';
          if (tip) tip.textContent = fa(i + 1) + ' نقطه — ' + money(String(d[i])) + ' تومان';
        });
      })();
      $$('[data-pulse-range]', pulse).forEach(function (b, i) {
        if (b.__nxWBound) return; b.__nxWBound = true;
        /* چیپ‌های بازهٔ زمانی در سربرگ — ۷/۳۰/۹۱ روز */
        b.setAttribute('data-pulse-range', b.getAttribute('data-pulse-range') || Object.keys(DATA)[i] || '30');
        b.addEventListener('click', function () { draw(b.getAttribute('data-pulse-range')); });
      });
      $$('[data-pulse-prod]', pulse).forEach(function (b) {
        if (b.__nxWBound) return; b.__nxWBound = true;
        b.addEventListener('click', function () {
          $$('[data-pulse-prod]', pulse).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on');
          curProd = parseInt(b.getAttribute('data-pulse-prod'), 10) || 0;
          paintProd();
          /* همان بازهٔ فعلی برای کالای تازه — با فالبک نزدیک‌ترین بازه */
          var on = $('[data-pulse-range].is-on', pulse);
          draw(on ? on.getAttribute('data-pulse-range') : defaultRange);
        });
      });
      var alertBtn = $('[data-pulse-alert]', pulse);
      if (alertBtn && !alertBtn.__nxWBound) {
        alertBtn.__nxWBound = true;
        var offHtml = alertBtn.innerHTML;
        alertBtn.addEventListener('click', function () {
          var on = alertBtn.classList.toggle('is-on');
          if (on) {
            alertBtn.innerHTML = '<svg width="15" height="15"><use href="#i-check"/></svg> ' + (cfg.alertOn || 'هشدار فعال شد');
            toast('هشدار قیمت فعال شد', 'ok', 'به محض تغییر، خبر می‌کنیم');
          } else {
            alertBtn.innerHTML = offHtml;
          }
        });
      }
      draw(defaultRange);
    });

    /* ---------- آزمایشگاه VRAM (nx-vram + data-nx-vram) ---------- */
    $$('[data-vram]').forEach(function (vram) {
      if (vram.__nxWBound) return; vram.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(vram.getAttribute('data-nx-vram') || '{}'); } catch (e) { cfg = {}; }
      var NEED = (cfg.games && cfg.games.length ? cfg.games : [{ name: 'بازی نمونه', need: [8, 10, 14] }]);
      var resIdx = 1, qMul = 1;
      function calc() {
        var on = $('[data-vram-game].is-on', vram);
        var idx = on ? (parseInt(on.getAttribute('data-vram-game'), 10) || 0) : 0;
        var g = NEED[Math.min(idx, NEED.length - 1)];
        var need = (g.need || [8, 10, 14])[Math.min(resIdx, 2)] * qMul;
        var steps = [2, 4, 6, 8, 12, 16, 24];
        $$('.nx-vram-scale i', vram).forEach(function (seg, i) {
          seg.classList.toggle('fill', steps[i] <= need);
          seg.classList.toggle('over', steps[i] < need);
        });
        var v = $('.nx-vram-verdict', vram);
        var rec = steps.find(function (s) { return s >= need; }) || 24;
        if (v) {
          if (need <= 8) { v.className = 'nx-vram-verdict ok'; v.innerHTML = '<svg width="15" height="15"><use href="#i-check"/></svg> ' + fa(need.toFixed(1)) + 'GB کافی است — کارت 8GB به بالا راحت جواب می‌دهد'; }
          else if (need <= 14) { v.className = 'nx-vram-verdict warn'; v.innerHTML = '<svg width="15" height="15"><use href="#i-bell"/></svg> ' + fa(need.toFixed(1)) + 'GB نیاز داری — حداقل ' + fa(rec) + 'GB پیشنهاد می‌شود'; }
          else { v.className = 'nx-vram-verdict bad'; v.innerHTML = '<svg width="15" height="15"><use href="#i-flame"/></svg> ' + fa(need.toFixed(1)) + 'GB! فقط کارت‌های 16GB+ این صحنه را میدان می‌دهند'; }
        }
        var lbl = $('.nx-vram-game-lbl', vram);
        if (lbl) lbl.textContent = g.name;
      }
      $$('[data-vram-game]', vram).forEach(function (b) {
        b.addEventListener('click', function () {
          $$('[data-vram-game]', vram).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on'); calc();
        });
      });
      $$('[data-vram-res]', vram).forEach(function (b) {
        b.addEventListener('click', function () {
          $$('[data-vram-res]', vram).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on'); resIdx = +b.getAttribute('data-vram-res'); calc();
        });
      });
      $$('[data-vram-q]', vram).forEach(function (b) {
        b.addEventListener('click', function () {
          $$('[data-vram-q]', vram).forEach(function (x) { x.classList.remove('is-on'); });
          b.classList.add('is-on'); qMul = +b.getAttribute('data-vram-q'); calc();
        });
      });
      calc();
    });

    /* ---------- مودال ویدیوهای ویژه (nx-vid-card + data-vid) — فاز ۸ ----------
       کارت‌های NX-24 با پوستر؛ کلیک = تزریق تنبل iframe/video داخل مودال
       همان ویجت (فقط یک ویدیو در هر لحظه) — بستن با پس‌زمینه/X/Esc. */
    $$('[data-vid]').forEach(function (card) {
      if (card.__nxVidBound) return; card.__nxVidBound = true;
      card.addEventListener('click', function () {
        var section = card.closest('section') || document;
        var modal = $('[data-vid-modal]', section) || $('[data-vid-modal]', document);
        if (!modal) return;
        var stage = $('[data-vid-stage]', modal);
        var type = card.getAttribute('data-vid-type');
        var src = card.getAttribute('data-vid-src') || '';
        var capTitle = $('[data-vid-title]', modal), capDesc = $('[data-vid-desc]', modal);
        if (capTitle) capTitle.textContent = card.getAttribute('data-vid-title') || '';
        if (capDesc) capDesc.textContent = card.getAttribute('data-vid-desc') || '';
        if (type === 'file') {
          stage.innerHTML = '<video controls autoplay playsinline src="' + src + '"></video>';
        } else {
          stage.innerHTML = '<iframe src="' + src + '" allow="autoplay; fullscreen; encrypted-media; picture-in-picture" allowfullscreen frameborder="0"></iframe>';
        }
        modal.classList.add('is-on');
        modal.setAttribute('aria-hidden', 'false');
        document.documentElement.style.overflow = 'hidden';
      });
    });
    $$('[data-vid-modal]').forEach(function (modal) {
      if (modal.__nxVidBound) return; modal.__nxVidBound = true;
      function vidClose() {
        modal.classList.remove('is-on');
        modal.setAttribute('aria-hidden', 'true');
        var stage = $('[data-vid-stage]', modal);
        if (stage) stage.innerHTML = ''; /* توقف پخش */
        document.documentElement.style.removeProperty('overflow');
      }
      $$('[data-vid-close]', modal).forEach(function (btn) { btn.addEventListener('click', vidClose); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('is-on')) vidClose(); });
    });

    /* ---------- شمارندهٔ بینندهٔ زنده (nx-stream-viewers) ---------- */
    $$('[data-stream-viewers]').forEach(function (el) {
      if (el.__nxWBound) return; el.__nxWBound = true;
      var n = 800 + Math.floor(Math.random() * 4200);
      function paint() { el.textContent = fa(n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',')) + ' بیننده'; }
      paint();
      setInterval(function () {
        n = Math.max(120, n + (Math.random() > .5 ? 1 : -1) * Math.ceil(Math.random() * 9));
        paint();
      }, 2600);
    });

    /* ---------- آرنا: نبرد بنچمارک — سوییچ رزولوشن (data-nx-bench) — فاز ۹ ---------- */
    $$('[data-bench]').forEach(function (bench) {
      if (bench.__nxWBound) return; bench.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(bench.getAttribute('data-nx-bench') || '{}'); } catch (e) { cfg = {}; }
      var games = cfg.games || [];
      var maxFps = Math.max(1, parseInt(cfg.maxFps, 10) || 1);
      var labels = cfg.labels || [];
      var chips = Array.prototype.slice.call(bench.querySelectorAll('[data-bench-mode]'));
      var advNote = bench.querySelector('[data-bench-adv]');
      var knob = bench.querySelector('.ar-adv i');

      function apply(modeIdx) {
        var sumA = 0, sumB = 0;
        ['a', 'b'].forEach(function (sk) {
          var card = bench.querySelector('[data-bench-side="' + (sk === 'a' ? 'volt' : 'magenta') + '"]');
          if (!card) return;
          Array.prototype.forEach.call(card.querySelectorAll('.ar-game'), function (g, i) {
            var v = (games[i] && games[i][sk] && games[i][sk][modeIdx]) || 0;
            if (sk === 'a') { sumA += v; } else { sumB += v; }
            var num = g.querySelector('[data-bench-val]');
            var fill = g.querySelector('.ar-bar i');
            if (num) num.textContent = fa(String(Math.round(v)));
            if (fill) fill.style.setProperty('--w', Math.min(Math.round(v / maxFps * 100), 100) + '%');
          });
        });
        if (advNote && knob) {
          var aWins = sumA >= sumB;
          var adv = Math.round(Math.abs(sumA - sumB) / Math.max(1, Math.max(sumA, sumB)) * 100);
          adv = Math.max(1, Math.min(49, adv));
          advNote.textContent = (labels[aWins ? 0 : 1] || '') + ' ' + fa(String(adv)) + '٪';
          advNote.style.color = aWins ? 'var(--volt)' : 'var(--magenta)';
          knob.style.left = 'calc(50% ' + (aWins ? '-' : '+') + ' ' + adv + '%)';
          knob.style.borderColor = aWins ? 'var(--volt)' : 'var(--magenta)';
        }
      }

      chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
          chips.forEach(function (c) { c.classList.remove('is-on'); });
          chip.classList.add('is-on');
          apply(parseInt(chip.getAttribute('data-bench-mode'), 10) || 0);
        });
      });

      /* مقداردهی اولیه (۱۰۸۰p) — همان رندر سروری؛ برای نشان برتری لازم است */
      apply(0);
    });

    /* ---------- آرنا: اسلایدر نبردها (data-nx-bench-slider) — فاز ۱۰ ----------
       با ۴ طرف (۲×۲) = دو نبرد؛ هر اسلاید یک نبرد کامل با data-bench خودش. */
    $$('[data-nx-bench-slider]').forEach(function (slider) {
      if (slider.__nxWBound) return; slider.__nxWBound = true;
      var slides = Array.prototype.slice.call(slider.querySelectorAll('.ar-bench-slide'));
      if (slides.length < 2) return;
      var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-bench-slide]'));
      function show(i) {
        slides.forEach(function (s, k) { s.classList.toggle('is-on', k === i); });
        dots.forEach(function (d, k) { d.classList.toggle('is-on', k === i); });
      }
      dots.forEach(function (d, k) {
        d.addEventListener('click', function () { show(k); });
      });
      /* سوایپ افقی بین نبردها (تاچ و ماوس) */
      var swX = null, swY = null;
      slider.addEventListener('pointerdown', function (e) { swX = e.clientX; swY = e.clientY; }, { passive: true });
      slider.addEventListener('pointerup', function (e) {
        if (swX === null) return;
        var dx = e.clientX - swX, dy = e.clientY - swY;
        swX = null;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.4) {
          var cur = 0;
          slides.forEach(function (s, k) { if (s.classList.contains('is-on')) cur = k; });
          /* RTL: سوایپ به راست = بعدی، سوایپ به چپ = قبلی */
          show((cur + (dx > 0 ? 1 : -1) + slides.length) % slides.length);
        }
      }, { passive: true });
      show(0);
    });

  }

  /* ============================================================
     فاز ۴ — اسلایدر هیرو: چرخش پن‌های کامل هیرو (متن + تصویر + CTA)
     ------------------------------------------------------------
     ساختار DOM از nx01-hero.blade.php: [data-nx-hero-slider] شامل
     پن‌های .nx-hv-pane (پن فعال = کلاس is-on) و نقاط چرخش
     [data-nx-hero-dots] با دکمه‌های [data-nx-pane]. فاصلهٔ زمانی از
     متغیر CSS --nxf-interval (خروجی گزینهٔ ادمین) خوانده می‌شود.
     ============================================================ */
  function nxBindHeroSliders() {
    document.querySelectorAll('[data-nx-hero-slider]').forEach(function (wrap) {
      if (wrap.__nxHeroBound) return;
      wrap.__nxHeroBound = true;

      var panes = Array.prototype.slice.call(wrap.querySelectorAll(':scope > .nx-hv-pane'));
      if (panes.length < 2) return;

      var section = wrap.closest('.nx-hero') || wrap.parentElement;
      var dotsWrap = section ? section.querySelector('[data-nx-hero-dots]') : null;
      var dots = dotsWrap ? Array.prototype.slice.call(dotsWrap.querySelectorAll('[data-nx-pane]')) : [];

      var cssInterval = parseInt(getComputedStyle(wrap).getPropertyValue('--nxf-interval'), 10);
      var interval = cssInterval > 1500 ? cssInterval : 6500;
      var idx = 0;
      var timer = null;

      function show(i) {
        idx = (i + panes.length) % panes.length;
        panes.forEach(function (p, k) { p.classList.toggle('is-on', k === idx); });
        dots.forEach(function (d, k) { d.classList.toggle('on', k === idx); });
      }
      function play() { stop(); timer = setInterval(function () { show(idx + 1); }, interval); }
      function stop() { if (timer) { clearInterval(timer); timer = null; } }

      dots.forEach(function (d, k) {
        d.addEventListener('click', function () { show(k); play(); });
      });

      /* توقف چرخش با نگه‌داشتن نشانگر روی هیرو (خواندن متن/کلیک روی دکمه‌ها) */
      if (section) {
        section.addEventListener('mouseenter', stop);
        section.addEventListener('mouseleave', play);

        /* فاز ۱۰ — سوایپ افقی بین پن‌ها (تاچ)؛ در RTL سوایپ به راست = بعدی */
        var swX = null, swY = null;
        section.addEventListener('pointerdown', function (e) {
          if (e.pointerType !== 'touch') return;
          swX = e.clientX; swY = e.clientY;
        }, { passive: true });
        section.addEventListener('pointerup', function (e) {
          if (e.pointerType !== 'touch' || swX === null) { swX = null; return; }
          var dx = e.clientX - swX, dy = e.clientY - swY;
          swX = null;
          if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.4) {
            show(idx + (dx > 0 ? 1 : -1));
            play();
          }
        }, { passive: true });
      }

      play();
    });
  }

  /* ثبت برای بازسازی پس از هر ناوبری SPA (موتور nx-spa.js) */
  var prevExtra = window.nxReinitExtra;
  window.nxReinitExtra = function () {
    try { nxBindWidgets(); } catch (e) { if (window.console) console.error('[nx-widgets]', e.message, e.stack); window.__nxBindErr = e.message; }
    try { nxBindHeroSliders(); } catch (e) { if (window.console) console.error('[nx-hero]', e.message, e.stack); }
    if (typeof prevExtra === 'function') { try { prevExtra(); } catch (e) { /* noop */ } }
  };
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      window.nxReinitExtra();
    });
  } else {
    window.nxReinitExtra();
  }
})();
