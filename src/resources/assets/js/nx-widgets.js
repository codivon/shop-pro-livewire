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

    /* ---------- پارالاکس ماوس (data-parallax) ---------- */
    if (window.matchMedia('(hover:hover)').matches) {
      var px = $$('[data-parallax]').filter(function (el) { return !el.__nxPx; });
      if (px.length) {
        px.forEach(function (el) { el.__nxPx = true; });
        if (!document.__nxPxBound) {
          document.__nxPxBound = true;
          document.addEventListener('mousemove', function (e) {
            var cx = e.clientX / window.innerWidth - .5, cy = e.clientY / window.innerHeight - .5;
            $$('[data-parallax]').forEach(function (el) {
              var depth = parseFloat(el.getAttribute('data-parallax')) || 20;
              el.style.marginLeft = (-cx * depth) + 'px';
              el.style.marginTop = (-cy * depth) + 'px';
            });
          });
        }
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

    /* ---------- کوییز (data-quiz + data-nx-quiz) ---------- */
    $$('[data-quiz]').forEach(function (quiz) {
      if (quiz.__nxWBound) return; quiz.__nxWBound = true;
      var result = quiz.querySelector('[data-quiz-result]');
      var cfg = {};
      try { cfg = JSON.parse(quiz.getAttribute('data-nx-quiz') || '{}'); } catch (e) { cfg = {}; }
      var resMap = {};
      (cfg.options || []).forEach(function (o) { resMap[o.key] = o.res || ''; });
      quiz.querySelectorAll('.nx-quiz-opt').forEach(function (opt) {
        opt.addEventListener('click', function () {
          quiz.querySelectorAll('.nx-quiz-opt').forEach(function (o) { o.classList.remove('is-on'); });
          opt.classList.add('is-on');
          var txt = resMap[opt.getAttribute('data-quiz-opt')] || '';
          if (result) {
            var parts = txt.split('!').length > 1 ? [txt.split('!')[0] + '!', txt.slice(txt.split('!')[0].length + 1).trim()] : [txt, ''];
            result.innerHTML = '<b class="volt">' + (parts[0] || '') + '</b>' +
              (parts[1] ? '<p class="text-2" style="font-size:12.5px;margin-top:6px">' + parts[1] + '</p>' : '') +
              (o.link ? '<div style="margin-top:10px"><a href="' + o.link + '" class="nx-btn nx-btn--primary nx-btn--sm">مشاهده پیشنهاد</a></div>' : '');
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
          /* فاز ۳ — لینک خرید کارت انتخابی از کالای واقعی فروشگاه */
          var buy = $('#nxFpsBuyLink', lab) || $('[data-fps-buy]', lab);
          var g = (cfg.gpus || [])[i];
          if (buy && g && g.link) buy.setAttribute('href', g.link);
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

    /* ---------- مینی‌بیلدر (nx-builder) ---------- */
    $$('.nx-builder').forEach(function (builder) {
      if (builder.__nxWBound) return; builder.__nxWBound = true;
      var totalEl = builder.querySelector('[data-builder-total]');
      var rows = {};
      var state = {};
      builder.querySelectorAll('[data-bstep]').forEach(function (s) {
        rows[s.getAttribute('data-bstep')] = s.querySelector('[data-bstep-val]');
      });
      builder.querySelectorAll('.nx-b-opt').forEach(function (opt) {
        opt.addEventListener('click', function () {
          var group = opt.closest('[data-bgroup]');
          if (!group) return;
          group.querySelectorAll('.nx-b-opt').forEach(function (o) { o.classList.remove('is-on'); });
          opt.classList.add('is-on');
          state[group.getAttribute('data-bgroup')] = {
            name: opt.getAttribute('data-name'),
            price: parseInt(opt.getAttribute('data-price'), 10) || 0
          };
          var g = group.getAttribute('data-bgroup');
          if (rows[g]) rows[g].textContent = opt.getAttribute('data-name');
          var total = Object.keys(state).reduce(function (a, k) { return a + state[k].price; }, 0);
          if (totalEl) totalEl.textContent = money(total);
        });
      });
    });

    /* ---------- پیشنهادگر (nx-genius + data-nx-genius) ---------- */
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
          box.innerHTML = '<div class="nx-genius-rig"><b>' + r.name + '</b><span>' + (r.tag || '') + '</span>' +
            '<div class="nx-pcard-specs">' + (r.specs || []).map(function (x) { return '<span>' + x + '</span>'; }).join('') + '</div>' +
            '<div class="nx-genius-price">' + money(r.price || 0) + ' <small style="font-size:11px;color:var(--muted)">تومان</small></div>' +
            '<a href="' + (cfg.ctaLink || '/products') + '" class="nx-btn nx-btn--primary nx-btn--sm" style="margin-top:12px">' + (cfg.ctaText || 'مشاهده و سفارش') + '</a></div>';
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

    /* ---------- جعبه شانس (nx-loot + data-nx-loot) ---------- */
    $$('[data-loot]').forEach(function (loot) {
      if (loot.__nxWBound) return; loot.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(loot.getAttribute('data-nx-loot') || '{}'); } catch (e) { cfg = {}; }
      var prizes = cfg.prizes || [];
      var lootBox = $('.nx-loot-box', loot);
      if (!lootBox) return;
      lootBox.addEventListener('click', function () {
        if (loot.classList.contains('is-open') || !prizes.length) return;
        loot.classList.add('is-shake');
        setTimeout(function () {
          loot.classList.remove('is-shake');
          loot.classList.add('is-open');
          var z = prizes[Math.floor(Math.random() * prizes.length)];
          $('.nx-loot-prize', loot).innerHTML =
            '<b style="font-size:13px;color:var(--muted)">جعبه باز شد و این جایزه‌ی توست:</b>' +
            '<div class="nx-genius-rig" style="margin-top:8px"><b>' + z.n + '</b><span>' + (z.s || '') + '</span>' +
            '<div class="nx-genius-price" style="margin-top:8px">' + money(z.p || 0) + ' <small style="font-size:11px;color:var(--muted)">تومان</small></div>' +
            '<div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap"><a href="' + (cfg.ctaLink || '/product/specials') + '" class="nx-btn nx-btn--primary nx-btn--sm">' + (cfg.ctaText || 'بردنش') + '</a>' +
            '<button class="nx-btn nx-btn--ghost nx-btn--sm" data-loot-again>' + (cfg.againText || 'یک‌بار دیگر') + '</button></div></div>';
          $('[data-loot-again]', loot).addEventListener('click', function () {
            loot.classList.remove('is-open');
            $('.nx-loot-prize', loot).innerHTML = '<p style="font-size:12.5px;color:var(--muted)">جعبه دوباره بسته شد. یک شانس دیگر؟</p>';
          });
        }, 520);
      });
    });

    /* ---------- نبض قیمت (nx-pulse + data-nx-pulse) ---------- */
    $$('[data-pulse]').forEach(function (pulse) {
      if (pulse.__nxWBound) return; pulse.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(pulse.getAttribute('data-nx-pulse') || '{}'); } catch (e) { cfg = {}; }
      var DATA = cfg.data || {};
      var lbl = cfg.labels || { '7': 'هفته گذشته', '30': 'ماه گذشته', '90': 'سه ماه' };
      var defaultRange = cfg.default || '30';
      if (!DATA[defaultRange]) defaultRange = Object.keys(DATA)[0];
      if (!defaultRange) return;
      var cur = { d: DATA[defaultRange], pts: [], w: 560, h: 150 };
      function draw(range) {
        var d = DATA[range];
        if (!d) return;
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
        if (sub) sub.textContent = lbl[range];
        var delta = ((d[d.length - 1] - d[0]) / d[0] * 100);
        var el = $('.nx-pulse-delta', pulse);
        if (el) {
          el.className = 'nx-pulse-delta ' + (delta <= 0 ? 'down' : 'up');
          el.textContent = (delta <= 0 ? '▼ ' : '▲ ') + fa(Math.abs(delta).toFixed(1)) + '٪ در ' + lbl[range];
        }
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
          if (tip) tip.textContent = 'روز ' + fa(i + 1) + ' — ' + money(String(d[i])) + ' میلیون';
        });
      })();
      $$('[data-pulse-range]', pulse).forEach(function (b, i) {
        if (b.__nxWBound) return; b.__nxWBound = true;
        /* چیپ‌های بازهٔ زمانی در سربرگ — همان ترتیب DATA */
        var rangeKeys = Object.keys(DATA);
        var range = rangeKeys[i] || rangeKeys[0];
        b.setAttribute('data-pulse-range', range);
        b.addEventListener('click', function () { draw(range); });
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

    /* ---------- پاس فصل (nx-xpass) ---------- */
    $$('[data-xpass]').forEach(function (xp) {
      if (xp.__nxWBound) return; xp.__nxWBound = true;
      var io = new IntersectionObserver(function (ens) {
        ens.forEach(function (en) {
          if (!en.isIntersecting) return;
          io.unobserve(xp);
          var ring = $('.nx-xp-ring circle[data-dash]', xp);
          if (ring) ring.style.strokeDashoffset = ring.getAttribute('data-dash');
          var bar = $('.nx-xp-bar i', xp);
          if (bar) bar.style.width = '72%';
        });
      }, { threshold: .4 });
      io.observe(xp);
      var claim = $('[data-xp-claim]', xp);
      if (claim) claim.addEventListener('click', function () {
        claim.disabled = true;
        claim.innerHTML = '<svg width="15" height="15"><use href="#i-check"/></svg> ' + (claim.getAttribute('data-claim-done') || 'دریافت شد');
        claim.style.opacity = '.7';
        var b = $('.nx-xp-bar i', xp); if (b) b.style.width = '78%';
        toast('جایزهٔ روزانه دریافت شد', 'ok', '۱۲۰ امتیاز اضافه شد');
      });
    });

    /* ---------- شمارش معکوس دراپ (nx-drop + data-drop-target) ---------- */
    $$('[data-drop]').forEach(function (drop) {
      if (drop.__nxWBound) return; drop.__nxWBound = true;
      var target = new Date(drop.getAttribute('data-drop-target') || '').getTime();
      if (isNaN(target) || target < Date.now()) target = Date.now() + 9 * 864e5 + 14 * 36e5;
      setInterval(function () {
        var t = Math.max(0, target - Date.now());
        var d = Math.floor(t / 864e5), h = Math.floor(t % 864e5 / 36e5), m = Math.floor(t % 36e5 / 6e4), s = Math.floor(t % 6e4 / 1e3);
        var map = { d: d, h: h, m: m, s: s };
        $$('[data-flip]', drop).forEach(function (el) {
          var u = el.getAttribute('data-flip');
          var val = String(map[u]).length < 2 ? '0' + map[u] : map[u];
          var b = el.querySelector('b');
          if (b) b.textContent = fa(val);
        });
      }, 1000);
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

    /* ---------- استعلام سریال (nx-serial + data-nx-serial) ---------- */
    $$('[data-serial]').forEach(function (serial) {
      if (serial.__nxWBound) return; serial.__nxWBound = true;
      var cfg = {};
      try { cfg = JSON.parse(serial.getAttribute('data-nx-serial') || '{}'); } catch (e) { cfg = {}; }
      var btn = $('[data-serial-btn]', serial), inp = $('input', serial), scan = $('.nx-serial-scan', serial), res = $('.nx-serial-result', serial);
      function run() {
        if (!inp) return;
        var v = (inp.value || '').trim().toUpperCase();
        if (res) res.className = 'nx-serial-result';
        if (scan) {
          scan.classList.add('on');
          var bar = scan.querySelector('i');
          if (bar) { bar.style.width = '0'; requestAnimationFrame(function () { bar.style.width = '100%'; }); }
        }
        setTimeout(function () {
          if (scan) scan.classList.remove('on');
          if (!res) return;
          if (v.replace(/[^A-Z0-9]/g, '').length >= 8) {
            res.className = 'nx-serial-result show';
            res.innerHTML = '<b style="color:var(--green)"><svg width="16" height="16"><use href="#i-shield"/></svg> ' + (cfg.successTitle || 'اصالت کد تأیید شد') + '</b>' +
              '<p>' + (cfg.successText || '') + '</p>';
          } else {
            res.className = 'nx-serial-result show';
            res.innerHTML = '<b style="color:var(--amber)"><svg width="16" height="16"><use href="#i-bell"/></svg> ' + (cfg.errorTitle || 'کد کامل نیست') + '</b>' +
              '<p>' + (cfg.errorText || '') + '</p>';
          }
        }, 1500);
      }
      if (btn) btn.addEventListener('click', run);
      if (inp) inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') run(); });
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
