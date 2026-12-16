/* ============================================================
   NEXSU — نکسو | Core JS v1.0
   Interactions: theme, mega menu, drag rails, overlays, widgets
   ============================================================ */
(function () {
  'use strict';

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };
  var money = function (n) { return fa(n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '،')); };

  /* ---------------- Boot preloader ---------------- */
  document.addEventListener('DOMContentLoaded', function () {
    var boot = $('.nx-boot');
    if (boot) setTimeout(function () { boot.classList.add('done'); }, 700);
  });

  /* ---------------- Theme (dark default) ---------------- */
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
    var st = document.documentElement.style;
    st.setProperty('--volt', a.p);
    st.setProperty('--volt-dim', a.dim);
    st.setProperty('--shadow-volt', '0 12px 42px -10px ' + a.dim);
    $$('[data-accent-dot]').forEach(function (d) { d.classList.toggle('is-on', d.getAttribute('data-accent-dot') === name); });
  }
  applyAccent(document.documentElement.getAttribute('data-accent') || 'volt');

  $$('[data-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cur = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', cur);
      try { localStorage.setItem('nx-theme', cur); } catch (e) {}
      toast(cur === 'dark' ? 'حالت شبانه فعال شد' : 'حالت روزانه فعال شد', 'info');
    });
  });

  $$('[data-accent-dot]').forEach(function (dot) {
    dot.addEventListener('click', function () {
      var name = dot.getAttribute('data-accent-dot');
      document.documentElement.setAttribute('data-accent', name);
      try { localStorage.setItem('nx-accent', name); } catch (e) {}
      applyAccent(name);
      toast('رنگ تم تغییر کرد', 'ok');
    });
  });

  /* ---------------- Accent popup ---------------- */
  $$('[data-accent-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var pop = btn.parentElement.querySelector('.nx-accent-pop');
      if (pop) pop.classList.toggle('is-open');
    });
  });
  document.addEventListener('click', function (e) {
    $$('.nx-accent-pop.is-open').forEach(function (pop) {
      if (!pop.contains(e.target)) pop.classList.remove('is-open');
    });
  });

  /* ---------------- Toasts ---------------- */
  var toastWrap = null;
  function ensureToasts() {
    if (!toastWrap) { toastWrap = document.createElement('div'); toastWrap.className = 'nx-toasts'; document.body.appendChild(toastWrap); }
    return toastWrap;
  }
  window.nxToast = function (msg, type, sub) {
    var wrap = ensureToasts();
    var el = document.createElement('div');
    el.className = 'nx-toast nx-toast--' + (type || 'info');
    var icon = type === 'ok' ? '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>'
      : type === 'warn' ? '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>'
      : '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M12 12v4"/></svg>';
    el.innerHTML = '<i>' + icon + '</i><div>' + msg + (sub ? '<small>' + sub + '</small>' : '') + '</div>';
    wrap.appendChild(el);
    setTimeout(function () { el.classList.add('is-out'); setTimeout(function () { el.remove(); }, 320); }, 3200);
  };
  function toast(m, t, s) { window.nxToast(m, t, s); }

  /* ---------------- Sticky header ---------------- */
  var header = $('.nx-header');
  window.addEventListener('scroll', function () {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 8);
    var top = $('.nx-fab--top');
    if (top) top.classList.toggle('is-shown', window.scrollY > 600);
  }, { passive: true });

  /* ---------------- Mega menu (hover intent fix) ---------------- */
  $$('.nx-nav > li[data-mega]').forEach(function (li) {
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
    li.querySelector('a').addEventListener('click', function (e) {
      if (window.matchMedia('(hover: none)').matches) {
        e.preventDefault();
        li.classList.toggle('is-open');
      }
    });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('[data-mega]')) $$('.nx-nav > li.is-open').forEach(function (li) { li.classList.remove('is-open'); });
  });

  /* ---------------- Drag rails (mouse + touch, click suppression) ---------------- */
  $$('.nx-rail').forEach(function (rail) {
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
    rail.addEventListener('mousedown', function (e) { if (e.button === 0) down(e.clientX); });
    window.addEventListener('mousemove', function (e) { move(e.clientX); });
    window.addEventListener('mouseup', up);
    rail.addEventListener('touchstart', function (e) { down(e.touches[0].clientX); }, { passive: true });
    rail.addEventListener('touchmove', function (e) { move(e.touches[0].clientX); }, { passive: true });
    rail.addEventListener('touchend', up);
    rail.addEventListener('click', function (e) { if (rail.dataset.dragged) { e.preventDefault(); e.stopPropagation(); } }, true);
  });

  /* rail arrow buttons */
  $$('[data-rail-prev],[data-rail-next]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var rail = document.getElementById(btn.getAttribute('data-rail-prev') || btn.getAttribute('data-rail-next'));
      if (!rail) return;
      var step = rail.clientWidth * 0.75;
      rail.scrollBy({ left: btn.hasAttribute('data-rail-prev') ? step : -step, behavior: 'smooth' });
    });
  });

  /* ---------------- Scroll reveal ---------------- */
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    });
  }, { threshold: .12, rootMargin: '0px 0px -30px' });
  $$('[data-reveal]').forEach(function (el) { io.observe(el); });

  /* ---------------- Counters ---------------- */
  var cio = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (!en.isIntersecting) return;
      cio.unobserve(en.target);
      var el = en.target, target = parseInt(el.getAttribute('data-count'), 10) || 0, cur = 0, dur = 1600, t0 = null;
      function step(ts) {
        if (!t0) t0 = ts;
        var p = Math.min((ts - t0) / dur, 1);
        cur = Math.floor(target * (1 - Math.pow(1 - p, 3)));
        el.textContent = fa(cur.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    });
  }, { threshold: .4 });
  $$('[data-count]').forEach(function (el) { cio.observe(el); });

  /* ---------------- Countdown ---------------- */
  $$('[data-countdown]').forEach(function (box) {
    var end = new Date(box.getAttribute('data-countdown')).getTime();
    if (isNaN(end)) { end = Date.now() + 1000 * 60 * 60 * 26; }
    var cells = {
      d: box.querySelector('[data-cd-d]'), h: box.querySelector('[data-cd-h]'),
      m: box.querySelector('[data-cd-m]'), s: box.querySelector('[data-cd-s]')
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

  /* ---------------- 3D tilt ---------------- */
  if (window.matchMedia('(hover:hover)').matches) {
    $$('[data-tilt]').forEach(function (card) {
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

  /* ---------------- Mouse parallax layers ---------------- */
  if (window.matchMedia('(hover:hover)').matches) {
    var px = $$('[data-parallax]');
    if (px.length) {
      document.addEventListener('mousemove', function (e) {
        var cx = e.clientX / window.innerWidth - .5, cy = e.clientY / window.innerHeight - .5;
        px.forEach(function (el) {
          var depth = parseFloat(el.getAttribute('data-parallax')) || 20;
          el.style.marginLeft = (-cx * depth) + 'px';
          el.style.marginTop = (-cy * depth) + 'px';
        });
      });
    }
  }

  /* ---------------- Magnetic buttons ---------------- */
  if (window.matchMedia('(hover:hover)').matches) {
    $$('[data-magnetic]').forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var r = btn.getBoundingClientRect();
        btn.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .18 + 'px,' + (e.clientY - r.top - r.height / 2) * .24 + 'px)';
      });
      btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
    });
  }

  /* ---------------- Generic modal / drawer / sheet ---------------- */
  function openOverlay(sel) {
    var ov = typeof sel === 'string' ? $(sel) : sel; if (!ov) return;
    ov.classList.add('is-open'); document.body.style.overflow = 'hidden';
  }
  function closeOverlay(ov) {
    ov.classList.remove('is-open');
    if (!$('.nx-modal.is-open,.nx-drawer.is-open,.nx-search-overlay.is-open')) document.body.style.overflow = '';
  }
  $$('[data-modal-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) { e.preventDefault(); openOverlay('#' + btn.getAttribute('data-modal-open')); });
  });
  $$('[data-drawer-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) { e.preventDefault(); openOverlay('#' + btn.getAttribute('data-drawer-open')); });
  });
  $$('[data-search-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var ov = $('#nxSearch'); if (!ov) return;
      ov.classList.add('is-open'); document.body.style.overflow = 'hidden';
      var inp = ov.querySelector('input'); if (inp) setTimeout(function () { inp.focus(); }, 250);
    });
  });
  $$('[data-overlay-close]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var ov = btn.closest('.nx-modal,.nx-drawer,.nx-search-overlay,.nx-lightbox');
      if (ov) closeOverlay(ov);
    });
  });
  $$('.nx-modal,.nx-drawer,.nx-search-overlay').forEach(function (ov) {
    ov.addEventListener('click', function (e) { if (e.target === ov) closeOverlay(ov); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') $$('.nx-modal.is-open,.nx-drawer.is-open,.nx-search-overlay.is-open,.nx-lightbox.is-open').forEach(closeOverlay);
    if (e.key === '/' && !/input|textarea/i.test(document.activeElement.tagName)) {
      var inp = $('#nxSearch input');
      if (inp) { e.preventDefault(); var ov = $('#nxSearch'); ov.classList.add('is-open'); document.body.style.overflow = 'hidden'; inp.focus(); }
    }
  });

  /* ---------------- Cart (localStorage demo) ---------------- */
  var CART_KEY = 'nx-cart';
  function getCart() { try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch (e) { return []; } }
  function setCart(c) { try { localStorage.setItem(CART_KEY, JSON.stringify(c)); } catch (e) {} renderCart(); }
  function renderCart() {
    var cart = getCart();
    $$('[data-cart-count]').forEach(function (b) {
      b.textContent = fa(cart.length);
      b.style.display = cart.length ? 'grid' : 'none';
    });
    var body = $('#nxCartBody'); if (!body) return;
    if (!cart.length) {
      body.innerHTML = '<div style="text-align:center;padding:40px 10px;color:var(--muted)"><svg viewBox="0 0 24 24" width="54" height="54" fill="none" stroke="currentColor" stroke-width="1.4" style="opacity:.4"><circle cx="9" cy="21" r="1.6"/><circle cx="19" cy="21" r="1.6"/><path d="M2.5 3h3l2.6 12.5a2 2 0 0 0 2 1.5h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg><p style="margin-top:12px;font-size:13px">سبد خرید شما خالی است</p><a href="category.html" class="nx-btn nx-btn--primary nx-btn--sm" style="margin-top:14px">شروع خرید</a></div>';
    } else {
      body.innerHTML = cart.map(function (it, i) {
        return '<div class="nx-cart-item"><img src="' + it.img + '" alt=""><div style="flex:1"><b>' + it.title + '</b>' +
          '<div class="nx-qty"><button data-cart-minus="' + i + '">−</button><span>' + fa(it.qty) + '</span><button data-cart-plus="' + i + '">+</button></div></div>' +
          '<div style="text-align:end"><b class="nx-num" style="color:var(--volt)">' + money(it.price * it.qty) + '</b><small style="color:var(--muted)">تومان</small></div></div>';
      }).join('');
    }
    var sum = $('#nxCartSum');
    if (sum) sum.textContent = money(getCart().reduce(function (a, b) { return a + b.price * b.qty; }, 0));
  }
  document.addEventListener('click', function (e) {
    var add = e.target.closest('[data-add-cart]');
    if (add) {
      e.preventDefault();
      if (add.closest('.nx-rail') && add.closest('.nx-rail').dataset.dragged) return;
      var card = add.closest('.nx-pcard,.nx-product-wrap') || document;
      var title = add.getAttribute('data-title') || (card.querySelector('.nx-pcard-title,.nx-product-title') || {}).textContent || 'محصول';
      var price = parseInt(add.getAttribute('data-price'), 0) || 0;
      var img = add.getAttribute('data-img') || (card.querySelector('img') || {}).getAttribute('src') || '';
      var cart = getCart();
      var found = cart.find(function (c) { return c.title === title; });
      if (found) found.qty++; else cart.push({ title: title, price: price, img: img, qty: 1 });
      setCart(cart);
      toast('به سبد خرید اضافه شد', 'ok', title.slice(0, 34));
      return;
    }
    var plus = e.target.closest('[data-cart-plus]'), minus = e.target.closest('[data-cart-minus]');
    if (plus || minus) {
      var cart2 = getCart(); var idx = parseInt((plus || minus).getAttribute(plus ? 'data-cart-plus' : 'data-cart-minus'), 10);
      if (cart2[idx]) { cart2[idx].qty += plus ? 1 : -1; if (cart2[idx].qty <= 0) cart2.splice(idx, 1); setCart(cart2); }
    }
  });
  renderCart();

  /* ---------------- Wishlist / compare ---------------- */
  document.addEventListener('click', function (e) {
    var w = e.target.closest('[data-wish]');
    if (w) {
      e.preventDefault();
      w.classList.toggle('is-on');
      toast(w.classList.contains('is-on') ? 'به علاقه‌مندی‌ها اضافه شد' : 'از علاقه‌مندی‌ها حذف شد', w.classList.contains('is-on') ? 'ok' : 'info');
    }
    var cmp = e.target.closest('[data-compare]');
    if (cmp) {
      e.preventDefault();
      var tray = $('#nxCompareTray');
      if (tray && !tray.classList.contains('is-open')) tray.classList.add('is-open');
      toast('به لیست مقایسه اضافه شد', 'info');
    }
    var clr = e.target.closest('[data-compare-clear]');
    if (clr && tray) { tray.classList.remove('is-open'); }
  });

  /* ---------------- Quantity steppers (static pages) ---------------- */
  document.addEventListener('click', function (e) {
    var q = e.target.closest('[data-qty-plus],[data-qty-minus]');
    if (!q) return;
    var box = q.closest('.nx-qty');
    var span = box.querySelector('span');
    var val = parseInt(span.textContent.replace(/[۰-۹]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d); }), 10) || 1;
    val += q.hasAttribute('data-qty-plus') ? 1 : -1;
    if (val < 1) val = 1;
    span.textContent = fa(val);
  });

  /* ---------------- Accordion ---------------- */
  $$('[data-acc] .nx-acc-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var acc = btn.closest('.nx-acc');
      var body = acc.querySelector('.nx-acc-body');
      var open = acc.classList.contains('is-open');
      if (open) { body.style.maxHeight = '0'; acc.classList.remove('is-open'); }
      else { body.style.maxHeight = body.scrollHeight + 'px'; acc.classList.add('is-open'); }
    });
  });

  /* ---------------- Tabs (+ anchor scroll variant) ---------------- */
  $$('[data-tabs]').forEach(function (wrap) {
    $$('.nx-tabs button, [data-tab]', wrap).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var group = wrap.getAttribute('data-tabs');
        $$('[data-tabs="' + group + '"] button,[data-tabs="' + group + '"] [data-tab]').forEach(function (b) { b.classList.remove('is-on'); });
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

  /* ---------------- Gallery (thumbs slider + lightbox) ---------------- */
  $$('[data-gallery]').forEach(function (g) {
    var main = g.querySelector('.nx-gallery-main img');
    var thumbs = $$('.nx-gallery-thumb', g);
    thumbs.forEach(function (t, i) {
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
      var idx = 0, list = thumbs.map(function (t) { return t.getAttribute('data-src') || (t.querySelector('img') || {}).getAttribute('src'); });
      function show(i) {
        idx = (i + list.length) % list.length;
        lbImg.src = list[idx];
        lbCount.textContent = fa(idx + 1) + ' / ' + fa(list.length);
      }
      function open(i) { show(i); lb.classList.add('is-open'); document.body.style.overflow = 'hidden'; }
      if (main) main.addEventListener('click', function () { open(idxOfMain()); });
      if (more) more.addEventListener('click', function () { open(idxOfMain()); });
      function idxOfMain() {
        var on = thumbs.findIndex(function (t) { return t.classList.contains('is-on'); });
        return on < 0 ? 0 : on;
      }
      var prev = lb.querySelector('[data-lb-prev]'), next = lb.querySelector('[data-lb-next]');
      if (prev) prev.addEventListener('click', function () { show(idx - 1); });
      if (next) next.addEventListener('click', function () { show(idx + 1); });
      $$('[data-overlay-close]', lb).forEach(function (b) { b.addEventListener('click', function () { closeOverlay(lb); }); });
      lb.addEventListener('click', function (e) { if (e.target === lb) closeOverlay(lb); });
      document.addEventListener('keydown', function (e) {
        if (!lb.classList.contains('is-open')) return;
        if (e.key === 'ArrowRight') show(idx - 1);
        if (e.key === 'ArrowLeft') show(idx + 1);
      });
    }
  });

  /* ---------------- Comment modal: two forms ---------------- */
  $$('[data-comment-form-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      $$('[data-comment-form-toggle]').forEach(function (b) { b.classList.remove('is-on'); });
      btn.classList.add('is-on');
      var f1 = $('#commentFormReview'), f2 = $('#commentFormQuestion');
      if (f1) f1.style.display = btn.getAttribute('data-comment-form-toggle') === 'review' ? '' : 'none';
      if (f2) f2.style.display = btn.getAttribute('data-comment-form-toggle') === 'question' ? '' : 'none';
    });
  });

  /* ---------------- Helpful votes ---------------- */
  $$('.nx-vote').forEach(function (v) {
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

  /* ---------------- FPS lab ---------------- */
  (function () {
    var lab = $('.nx-fps-lab'); if (!lab) return;
    var slider = lab.querySelector('.nx-fps-slider');
    var fill = lab.querySelector('.nx-fps-fill');
    var thumb = lab.querySelector('.nx-fps-thumb');
    var out = lab.querySelector('.nx-fps-value b');
    var sub = lab.querySelector('.nx-fps-value small');
    var games = $$('[data-fps-game]', lab);
    var quality = lab.querySelectorAll('[data-fps-quality]');
    var settings = { low: .55, mid: .75, high: 1, ultra: 1.25 };
    var qualityNames = { low: 'تنظیمات پایین', mid: 'تنظیمات متوسط', high: 'تنظیمات بالا', ultra: 'تنظیمات اولترا' };
    var curQ = 'high';
    var data = { gpu1: [240, 165, 144, 112, 86], gpu2: [300, 210, 178, 140, 108], gpu3: [380, 290, 240, 190, 150] };
    var curGpu = 'gpu2';
    /* RTL-aware measurement: thumb/fill are anchored to the inline-start (right in RTL),
       so the value axis must follow the same edge or dragging feels mirrored */
    var rtlDir = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl' ||
                 (getComputedStyle(document.documentElement).direction === 'rtl');
    function render(v) {
      v = Math.max(0, Math.min(100, v));
      fill.style.width = v + '%';
      thumb.style.setProperty('--fps', v + '%');
      var fps = Math.round(data[curGpu][4] + (data[curGpu][0] - data[curGpu][4]) * (v / 100) / settings[curQ]);
      out.textContent = fa(fps);
      games.forEach(function (g) { g.querySelector('b').textContent = fa(Math.round(fps * parseFloat(g.getAttribute('data-fps-game')))); });
      if (sub) sub.textContent = qualityNames[curQ] + ' | رزولوشن ۱۰۸۰p';
    }
    function fromEvent(e) {
      var r = slider.getBoundingClientRect();
      var cx = (e.touches ? e.touches[0].clientX : e.clientX);
      var x = rtlDir ? (r.right - cx) : (cx - r.left);
      render((x / r.width) * 100);
    }
    var down = false;
    slider.addEventListener('mousedown', function (e) { down = true; fromEvent(e); });
    window.addEventListener('mousemove', function (e) { if (down) fromEvent(e); });
    window.addEventListener('mouseup', function () { down = false; });
    slider.addEventListener('touchstart', fromEvent, { passive: true });
    slider.addEventListener('touchmove', fromEvent, { passive: true });
    quality.forEach(function (q) {
      q.addEventListener('click', function () {
        quality.forEach(function (x) { x.classList.remove('is-on'); });
        q.classList.add('is-on');
        curQ = q.getAttribute('data-fps-quality');
        render(parseFloat(thumb.style.getPropertyValue('--fps')) || 50);
      });
    });
    $$('[data-fps-gpu]', lab).forEach(function (b) {
      b.addEventListener('click', function () {
        $$('[data-fps-gpu]', lab).forEach(function (x) { x.classList.remove('is-on'); });
        b.classList.add('is-on');
        curGpu = b.getAttribute('data-fps-gpu');
        render(parseFloat(thumb.style.getPropertyValue('--fps')) || 50);
      });
    });
    render(60);
  })();

  /* ---------------- PC builder mini ---------------- */
  (function () {
    var builder = $('.nx-builder'); if (!builder) return;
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
          price: parseInt(opt.getAttribute('data-price'), 0) || 0
        };
        var g = group.getAttribute('data-bgroup');
        if (rows[g]) rows[g].textContent = opt.getAttribute('data-name');
        var total = Object.keys(state).reduce(function (a, k) { return a + state[k].price; }, 0);
        if (totalEl) totalEl.textContent = money(total);
      });
    });
  })();

  /* ---------------- Ray-tracing compare ---------------- */
  (function () {
    var cmp = $('.nx-rt-compare'); if (!cmp) return;
    /* RTL-aware: in RTL the handle is anchored to the right edge (inset-inline-start),
       so progress must be measured from the right edge — otherwise dragging feels inverted */
    var isRTL = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl' ||
                (getComputedStyle(document.documentElement).direction === 'rtl');
    function set(x) {
      var r = cmp.getBoundingClientRect();
      var v = (isRTL ? (r.right - x) : (x - r.left)) / r.width * 100;
      v = Math.max(6, Math.min(94, v));
      cmp.style.setProperty('--rt', v + '%');
    }
    var down = false;
    cmp.addEventListener('mousedown', function (e) { down = true; set(e.clientX); });
    window.addEventListener('mousemove', function (e) { if (down) set(e.clientX); });
    window.addEventListener('mouseup', function () { down = false; });
    cmp.addEventListener('touchstart', function (e) { set(e.touches[0].clientX); }, { passive: true });
    cmp.addEventListener('touchmove', function (e) { set(e.touches[0].clientX); }, { passive: true });
  })();

  /* ---------------- Quiz widget ---------------- */
  (function () {
    var quiz = $('[data-quiz]'); if (!quiz) return;
    var result = quiz.querySelector('[data-quiz-result]');
    quiz.querySelectorAll('.nx-quiz-opt').forEach(function (opt) {
      opt.addEventListener('click', function () {
        quiz.querySelectorAll('.nx-quiz-opt').forEach(function (o) { o.classList.remove('is-on'); });
        opt.classList.add('is-on');
        var map = {
          a: ['کیسه‌ی میدان! | پیشنهاد ما: هدست حرفه‌ای + ماوس FPS سبک', 'مجموعه‌ی Competitive'],
          b: ['معمار دنیاها! | پیشنهاد ما: GPU پرچمدار + مانیتور اولترا واید', 'مجموعه‌ی Creator'],
          c: ['استراتژیست! | پیشنهاد ما: کیس خوش‌تهویه + صندلی ارگونومیک', 'مجموعه‌ی Marathon'],
          d: ['شکارچی امتیاز! | پیشنهاد ما: کیبورد مکانیکال ۸K + موس نوری', 'مجموعه‌ي Arcade']
        };
        var r = map[opt.getAttribute('data-quiz-opt')];
        if (result && r) { result.innerHTML = '<b class="volt">' + r[0].split('|')[0] + '</b><p class="text-2" style="font-size:12.5px;margin-top:6px">' + r[1] + ' را ببینید</p>'; result.style.display = 'block'; }
      });
    });
  })();

  /* ---------------- Live purchase toasts ---------------- */
  (function () {
    var src = $('[data-live-toast-src]'); if (!src) return;
    var items = $$('[data-live-item]', src);
    if (!items.length) return;
    var idx = 0;
    function spawn() {
      var it = items[idx % items.length]; idx++;
      var el = document.createElement('div');
      el.className = 'nx-live-toast';
      el.innerHTML = it.innerHTML;
      document.body.appendChild(el);
      setTimeout(function () { el.style.transition = 'opacity .4s,transform .4s'; el.style.opacity = 0; el.style.transform = 'translateY(8px)'; }, 4200);
      setTimeout(function () { el.remove(); }, 4700);
    }
    setTimeout(spawn, 3500);
    setInterval(spawn, 9000);
  })();

  /* ---------------- Newsletter / forms fake submit ---------------- */
  $$('[data-fake-submit]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      toast('با موفقیت ثبت شد', 'ok', 'به زودی با شما در تماس هستیم');
      var btn = form.querySelector('button'); if (btn) btn.blur();
    });
  });

  /* ---------------- Back to top ---------------- */
  var topBtn = $('.nx-fab--top');
  if (topBtn) topBtn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* ---------------- Search: recent + fake results ---------------- */
  (function () {
    var ov = $('#nxSearch'); if (!ov) return;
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
    function renderRecent() {
      if (!recentWrap) return;
      var list = getRecent();
      recentWrap.innerHTML = list.length
        ? list.map(function (q) { return '<button class="nx-chip" data-recent-q="' + q + '"><svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>' + q + '</button>'; }).join('')
        : '<span class="text-muted" style="font-size:12px">هنوز جست‌وجویی ثبت نشده است</span>';
    }
    renderRecent();
    ov.addEventListener('click', function (e) {
      var chip = e.target.closest('[data-recent-q]');
      if (chip && inp) { inp.value = chip.getAttribute('data-recent-q'); inp.focus(); }
    });
    if (inp) inp.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') { addRecent(inp.value.trim()); toast('جست‌وجو انجام شد', 'info', '«' + inp.value + '» در دسته‌بندی‌ها'); }
    });
    ov.querySelectorAll('[data-search-tag]').forEach(function (chip) {
      chip.addEventListener('click', function () { if (inp) { inp.value = chip.textContent.trim(); inp.focus(); } });
    });
  })();

  /* ---------------- Glossary ticker (duplicate content for loop) ---------------- */
  $$('.nx-marquee-track').forEach(function (t) {
    if (!t.getAttribute('data-duped')) { t.innerHTML += t.innerHTML; t.setAttribute('data-duped', '1'); }
  });

  /* ---------------- Hotspots ---------------- */
  document.addEventListener('click', function (e) {
    var hs = e.target.closest('.nx-hotspot');
    if (hs) {
      var wasOpen = hs.classList.contains('is-open');
      $$('.nx-hotspot.is-open').forEach(function (h) { h.classList.remove('is-open'); });
      if (!wasOpen) hs.classList.add('is-open');
    } else if (!e.target.closest('.nx-hotspot-tip')) {
      $$('.nx-hotspot.is-open').forEach(function (h) { h.classList.remove('is-open'); });
    }
  });

})();

/* ==================== v1.1 widgets (Genius / Loot / Pulse / VRAM / XP / Drop / Streams / Serial) ==================== */
document.addEventListener('DOMContentLoaded', function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };
  var money = function (n) { return fa(String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ',')); };

  /* [NX-100] Build Genius */
  var gen = $('[data-genius]');
  if (gen) {
    var gSel = { budget: null, use: null };
    var RIGS = {
      '40-game': { n: 'NEXSU Spark 4060', t: 'ورود به دنیای 1440fps', s: ['RTX 4060 8GB', 'Ryzen 5 8600G', '16GB DDR5'], p: 42500000 },
      '40-stream': { n: 'NEXSU Stream One', t: 'استریم 1080p60 روان', s: ['RTX 4070 12GB', 'i5-14600KF', '32GB DDR5'], p: 68500000 },
      '60-game': { n: 'NEXSU Vector 4070S', t: 'قهرمان 1440p اولترا', s: ['RTX 4070 Super', 'Ryzen 7 9700X', '32GB DDR5'], p: 92000000 },
      '60-stream': { n: 'NEXSU Stream Pro', t: 'دوال PC + استریم همزمان', s: ['RTX 4070 Ti Super', 'i7-14700KF', '32GB DDR5'], p: 118000000 },
      '80-game': { n: 'NEXSU Titan 4080S', t: '4K توان‌مند بی‌رحمانه', s: ['RTX 4080 Super', 'Ryzen 7 9800X3D', '32GB DDR5 6400'], p: 152000000 },
      '80-render': { n: 'NEXSU Studio 7950X', t: 'رندر و ادیت حرفه‌ای', s: ['RTX 4080 Super', 'Ryzen 9 7950X', '64GB DDR5'], p: 165000000 },
      '120-game': { n: 'NEXSU Titan 5090', t: 'پادشاه مطلق 4K/240', s: ['RTX 5090 32GB', 'Ryzen 9 9950X3D', '64GB DDR5'], p: 218000000 },
      '120-render': { n: 'NEXSU Beast 5090', t: 'ورک‌استیشن بی‌رقیب', s: ['RTX 5090 32GB', 'Threadripper پرو', '128GB DDR5'], p: 295000000 }
    };
    function gRender() {
      var box = $('.nx-genius-res', gen);
      if (!gSel.budget || !gSel.use) return;
      box.innerHTML = '<span class="nx-typing"><i></i><i></i><i></i></span><p style="margin-top:10px;font-size:12px;color:var(--muted)">در حال تحلیل بهترین ترکیب...</p>';
      setTimeout(function () {
        var r = RIGS[gSel.budget + '-' + gSel.use] || RIGS['60-game'];
        box.innerHTML = '<div class="nx-genius-rig"><b>' + r.n + '</b><span>' + r.t + '</span>' +
          '<div class="nx-pcard-specs">' + r.s.map(function (x) { return '<span>' + x + '</span>'; }).join('') + '</div>' +
          '<div class="nx-genius-price">' + money(String(r.p)) + ' <small style="font-size:11px;color:var(--muted)">تومان</small></div>' +
          '<a href="category.html" class="nx-btn nx-btn--primary nx-btn--sm" style="margin-top:12px">مشاهده و سفارش</a></div>';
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
  }

  /* [NX-101] Loot Box */
  var loot = $('[data-loot]');
  if (loot) {
    var PRIZES = [
      { n: 'ماوس Phantom Pro Wireless', s: '26K DPI — 54gr', p: 2890000 },
      { n: 'کیت RAM Vortex RGB 16GB', s: 'DDR5 6000 CL30', p: 4350000 },
      { n: 'SSD Bolt NVMe 1TB Gen4', s: '7400MB/s خواندن', p: 3890000 },
      { n: 'هدست Sonic 7.1 Gaming', s: 'درایور 50mm', p: 3290000 },
      { n: 'فن آرام Storm 120 x3', s: 'RGB — 22dBA', p: 1850000 }
    ];
    var lootBox = $('.nx-loot-box', loot);
    lootBox.addEventListener('click', function () {
      if (loot.classList.contains('is-open')) return;
      loot.classList.add('is-shake');
      setTimeout(function () {
        loot.classList.remove('is-shake');
        loot.classList.add('is-open');
        var z = PRIZES[Math.floor(Math.random() * PRIZES.length)];
        $('.nx-loot-prize', loot).innerHTML =
          '<b style="font-size:13px;color:var(--muted)">جعبه باز شد و این جایزه‌ی توست:</b>' +
          '<div class="nx-genius-rig" style="margin-top:8px"><b>' + z.n + '</b><span>' + z.s + '</span>' +
          '<div class="nx-genius-price" style="margin-top:8px">' + money(String(z.p)) + ' <small style="font-size:11px;color:var(--muted)">تومان</small></div>' +
          '<div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap"><a href="cart.html" class="nx-btn nx-btn--primary nx-btn--sm">با ۴۰٪ تخفیف بردنش</a>' +
          '<button class="nx-btn nx-btn--ghost nx-btn--sm" data-loot-again>یک‌بار دیگر</button></div></div>';
        $('[data-loot-again]', loot).addEventListener('click', function () {
          loot.classList.remove('is-open');
          $('.nx-loot-prize', loot).innerHTML = '<p style="font-size:12.5px;color:var(--muted)">جعبه دوباره بسته شد. یک شانس دیگر؟</p>';
        });
      }, 520);
    });
  }

  /* [NX-102] Price Pulse */
  var pulse = $('[data-pulse]');
  if (pulse) {
    var DATA = {
      '7': [86, 88, 87, 90, 92, 91, 94],
      '30': [99, 97, 95, 96, 93, 94, 91, 92, 89, 91, 88, 90, 87, 89, 86, 88, 85, 87, 89, 86, 88, 85, 87, 86, 88, 87, 89, 88, 90, 89],
      '90': [112, 110, 108, 109, 106, 104, 105, 103, 101, 102, 99, 100, 97, 98, 96, 97, 95, 96, 94, 95, 93, 94, 92, 93, 91, 92, 90, 91, 89, 90]
    };
    var lbl = { '7': 'هفته گذشته', '30': 'ماه گذشته', '90': 'سه ماه' };
    /* RTL: time flows right-to-left like the rest of the page */
    var pulseRTL = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl' ||
                   (getComputedStyle(document.documentElement).direction === 'rtl');
    var cur = { d: DATA['30'], pts: [], w: 560, h: 150 };
    function draw(range) {
      var d = DATA[range];
      var w = 560, h = 150, min = Math.min.apply(null, d), max = Math.max.apply(null, d), pad = 8;
      var pts = d.map(function (v, i) {
        var t = i / (d.length - 1);
        var x = pad + (w - pad * 2) * (pulseRTL ? (1 - t) : t);
        var y = pad + (h - pad * 2) * (1 - (v - min) / (max - min || 1));
        return [x, y];
      });
      cur = { d: d, pts: pts, w: w, h: h };
      var line = pts.map(function (p) { return p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' ');
      var svg = $('.nx-pulse-svg', pulse);
      svg.innerHTML =
        '<defs><linearGradient id="ppg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" style="stop-color:var(--volt);stop-opacity:.32"/><stop offset="1" style="stop-color:var(--volt);stop-opacity:0"/></linearGradient></defs>' +
        '<polygon points="' + pad + ',' + (h - pad) + ' ' + line + ' ' + (w - pad) + ',' + (h - pad) + '" style="fill:url(#ppg)"/>' +
        '<polyline points="' + line + '" style="fill:none;stroke:var(--volt);stroke-width:2.5;stroke-linejoin:round;stroke-linecap:round"/>';
      svg.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
      $$('[data-pulse-range]', pulse).forEach(function (b) { b.classList.toggle('is-on', b.getAttribute('data-pulse-range') === range); });
      $('.nx-pulse-sub', pulse).textContent = lbl[range];
      var delta = ((d[d.length - 1] - d[0]) / d[0] * 100);
      var el = $('.nx-pulse-delta', pulse);
      el.className = 'nx-pulse-delta ' + (delta <= 0 ? 'down' : 'up');
      el.textContent = (delta <= 0 ? '▼ ' : '▲ ') + fa(Math.abs(delta).toFixed(1)) + '٪ در ' + lbl[range];
    }
    (function () {
      var svg = $('.nx-pulse-svg', pulse);
      var dot = $('.nx-pulse-dot', pulse), tip = $('.nx-pulse-tip', pulse);
      if (!svg || !dot) return;
      svg.addEventListener('mousemove', function (e) {
        var r = svg.getBoundingClientRect();
        var rel = pulseRTL ? (r.right - e.clientX) / r.width : (e.clientX - r.left) / r.width;
        var d = cur.d, pts = cur.pts;
        var i = Math.max(0, Math.min(d.length - 1, Math.round(rel * (d.length - 1))));
        dot.style.left = (pts[i][0] / cur.w * 100) + '%';
        dot.style.top = (pts[i][1] / cur.h * 100) + '%';
        tip.textContent = 'روز ' + fa(i + 1) + ' — ' + money(String(d[i])) + ' میلیون';
      });
    })();
    $$('[data-pulse-range]', pulse).forEach(function (b) {
      b.addEventListener('click', function () { draw(b.getAttribute('data-pulse-range')); });
    });
    var alertBtn = $('[data-pulse-alert]', pulse);
    if (alertBtn) alertBtn.addEventListener('click', function () {
      var on = alertBtn.classList.toggle('is-on');
      alertBtn.innerHTML = on
        ? '<svg width="15" height="15"><use href="#i-check"/></svg> خبرم کن فعال شد'
        : '<svg width="15" height="15"><use href="#i-bell"/></svg> خبرم کن وقتی موجود شد';
    });
    draw('30');
  }

  /* [NX-103] VRAM calc */
  var vram = $('[data-vram]');
  if (vram) {
    var NEED = {
      'cyber': { n: 'Cyber Odyssey 2177', v: [7, 9, 12] },
      'warfare': { n: 'Call of Duty: Warfare X', v: [8, 10, 14] },
      'arena': { n: 'Arena Legends (eSport)', v: [4, 5, 7] },
      'flight': { n: 'Sky Simulator Pro', v: [9, 11, 15] }
    };
    var resIdx = 1; /* 1080=0,1440=1,4k=2 */
    var qMul = 1; /* medium .8, high 1, ultra 1.25 */
    function calc() {
      var g = NEED[$('[data-vram-game].is-on', vram).getAttribute('data-vram-game')];
      var need = g.v[resIdx] * qMul;
      var steps = [2, 4, 6, 8, 12, 16, 24];
      $$('.nx-vram-scale i', vram).forEach(function (seg, i) {
        seg.classList.toggle('fill', steps[i] <= need);
        seg.classList.toggle('over', steps[i] < need);
      });
      var v = $('.nx-vram-verdict', vram);
      var rec = steps.find(function (s) { return s >= need; }) || 24;
      if (need <= 8) { v.className = 'nx-vram-verdict ok'; v.innerHTML = '<svg width="15" height="15"><use href="#i-check"/></svg> ' + fa(need.toFixed(1)) + 'GB کافی است — کارت 8GB به بالا راحت جواب می‌دهد'; }
      else if (need <= 14) { v.className = 'nx-vram-verdict warn'; v.innerHTML = '<svg width="15" height="15"><use href="#i-bell"/></svg> ' + fa(need.toFixed(1)) + 'GB نیاز داری — حداقل ' + fa(rec) + 'GB پیشنهاد می‌شود'; }
      else { v.className = 'nx-vram-verdict bad'; v.innerHTML = '<svg width="15" height="15"><use href="#i-flame"/></svg> ' + fa(need.toFixed(1)) + 'GB! فقط کارت‌های 16GB+ (سری 5090/4090) این صحنه را میدان می‌دهند'; }
      $('.nx-vram-game-lbl', vram).textContent = g.n;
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
  }

  /* [NX-104] XP pass */
  var xp = $('[data-xpass]');
  if (xp) {
    var io = new IntersectionObserver(function (ens) {
      ens.forEach(function (en) {
        if (!en.isIntersecting) return;
        io.unobserve(xp);
        var ring = $('.nx-xp-ring circle[data-dash]', xp);
        if (ring) { var off = ring.getAttribute('data-dash'); ring.style.strokeDashoffset = off; }
        var bar = $('.nx-xp-bar i', xp);
        if (bar) bar.style.width = '72%';
      });
    }, { threshold: .4 });
    io.observe(xp);
    var claim = $('[data-xp-claim]', xp);
    if (claim) claim.addEventListener('click', function () {
      claim.disabled = true;
      claim.innerHTML = '<svg width="15" height="15"><use href="#i-check"/></svg> ۱۲۰XP دریافت شد';
      claim.style.opacity = '.7';
      var b = $('.nx-xp-bar i', xp); if (b) b.style.width = '78%';
    });
  }

  /* [NX-105] Drop countdown */
  var drop = $('[data-drop]');
  if (drop) {
    var target = Date.now() + (9 * 864e5) + (14 * 36e5) + (23 * 6e4);
    setInterval(function () {
      var t = Math.max(0, target - Date.now());
      var d = Math.floor(t / 864e5), h = Math.floor(t % 864e5 / 36e5), m = Math.floor(t % 36e5 / 6e4), s = Math.floor(t % 6e4 / 1e3);
      var map = { d: d, h: h, m: m, s: s };
      $$('[data-flip]', drop).forEach(function (el) {
        var u = el.getAttribute('data-flip');
        el.querySelector('b').textContent = fa(String(map[u]).length < 2 ? '0' + map[u] : map[u]);
      });
    }, 1000);
  }

  /* [NX-106] Streams viewers tick */
  $$('[data-stream-viewers]').forEach(function (el) {
    var n = 800 + Math.floor(Math.random() * 4200);
    setInterval(function () {
      n = Math.max(120, n + (Math.random() > .5 ? 1 : -1) * Math.ceil(Math.random() * 9));
      el.textContent = fa(n.toLocaleString('en-US').replace(/,/g, ',')) ;
      el.textContent = fa(n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',')) + ' بیننده';
    }, 2600);
  });

  /* [NX-107] Serial check */
  var serial = $('[data-serial]');
  if (serial) {
    var btn = $('[data-serial-btn]', serial), inp = $('input', serial), scan = $('.nx-serial-scan', serial), res = $('.nx-serial-result', serial);
    function run() {
      var v = (inp.value || '').trim().toUpperCase();
      res.className = 'nx-serial-result';
      scan.classList.add('on');
      scan.querySelector('i').style.width = '0';
      requestAnimationFrame(function () { scan.querySelector('i').style.width = '100%'; });
      setTimeout(function () {
        scan.classList.remove('on');
        if (v.replace(/[^A-Z0-9]/g, '').length >= 8) {
          res.className = 'nx-serial-result show';
          res.innerHTML = '<b style="color:var(--green)"><svg width="16" height="16"><use href="#i-shield"/></svg> اصالت کد تأیید شد</b>' +
            '<p>گارانتی رسمی نکسو تا <b style="color:var(--text)">۲۶ خرداد ۱۴۰۵</b> فعال است — پوشش کامل قطعه و کار. این کد قبلاً ثبت شده و متعلق به یک دستگاه است.</p>';
        } else {
          res.className = 'nx-serial-result show';
          res.innerHTML = '<b style="color:var(--amber)"><svg width="16" height="16"><use href="#i-bell"/></svg> کد کامل نیست</b>' +
            '<p>سریال گارانتی روی برچسب هولوگرام روی جعبه محصول، ۱۰ کاراکتر است. نمونه: NSU-X16-8F2K4</p>';
        }
      }, 1500);
    }
    btn.addEventListener('click', run);
    inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') run(); });
  }
});
