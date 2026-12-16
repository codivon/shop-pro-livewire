/* ============================================================
   NEXSU — Showcase scroll engine
   Maps scroll progress to 3D scene variables:
   lid opens -> screen powers on -> fans spin up -> exploded view
   -> specs -> performance -> price CTA
   ============================================================ */
(function () {
  'use strict';

  var wrap = document.getElementById('scWrap');
  var scene = document.getElementById('scScene');
  var laptop = document.getElementById('scLaptop');
  var stage = document.getElementById('scStage');
  var progress = document.getElementById('scProgress');
  var rpm = document.getElementById('scRpm');
  var dots = document.querySelectorAll('.sc-dots a');
  var fans = document.querySelectorAll('[data-fan]');
  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; }); };

  if (!wrap || !scene) return;

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced) return;

  var st = document.createElement('style');
  st.textContent =
    '.sc-lid{transform:rotateX(calc(var(--lid,0)*108deg))}' +
    '.sc-stage{--hero:1;--lidT:0;--fansT:0;--explT:0;--specsT:0;--perfT:0;--endT:0;--kb:0;--kbrgb:0;--cam:0;--sway:0}';
  document.head.appendChild(st);

  /* keyboard keys */
  var kb = document.querySelector('.sc-kb');
  if (kb) { for (var i = 0; i < 70; i++) { kb.appendChild(document.createElement('i')); } }

  /* star twinkle random delays */
  document.querySelectorAll('.sc-stars i').forEach(function (s, i) {
    s.style.animationDelay = (-i * .37) + 's';
    s.style.transform = 'scale(' + (0.6 + (i % 4) * 0.3) + ')';
  });

  function seg(p, a, b) { return Math.max(0, Math.min(1, (p - a) / (b - a))); }
  function smooth(t) { return t * t * (3 - 2 * t); }

  var fanAngle = 0, last = 0;

  function frame(ts) {
    var dt = last ? Math.min(ts - last, 50) : 16;
    last = ts;

    var rect = wrap.getBoundingClientRect();
    var total = rect.height - window.innerHeight;
    var p = total > 0 ? Math.max(0, Math.min(1, -rect.top / total)) : 0;

    var lid = smooth(seg(p, 0.10, 0.30));
    var fansP = smooth(seg(p, 0.30, 0.46));
    var explode = smooth(seg(p, 0.48, 0.64));
    var specs = smooth(seg(p, 0.66, 0.76));
    var perf = smooth(seg(p, 0.80, 0.88));
    var end = smooth(seg(p, 0.90, 0.985));

    scene.style.setProperty('--lid', lid.toFixed(4));
    scene.style.setProperty('--fans', fansP.toFixed(4));
    scene.style.setProperty('--explode', explode.toFixed(4));
    scene.style.setProperty('--cam', explode.toFixed(4));
    scene.style.setProperty('--kb', lid > 0.6 ? '1' : '0');
    scene.style.setProperty('--kbrgb', fansP.toFixed(2));

    var cap = stage.style;
    cap.setProperty('--hero', (1 - smooth(seg(p, 0, 0.09))).toFixed(3));
    cap.setProperty('--lidT', (lid >= 1 ? 1 : 0).toFixed(2) === '1' ? smooth(seg(p, 0.27, 0.33)).toFixed(3) : '0');
    cap.setProperty('--fansT', smooth(seg(p, 0.33, 0.40)).toFixed(3));
    cap.setProperty('--explT', smooth(seg(p, 0.50, 0.56)).toFixed(3));
    cap.setProperty('--specsT', smooth(seg(p, 0.67, 0.72)).toFixed(3));
    cap.setProperty('--perfT', smooth(seg(p, 0.80, 0.84)).toFixed(3));
    cap.setProperty('--endT', smooth(seg(p, 0.905, 0.94)).toFixed(3));

    if (progress) progress.style.width = (p * 100).toFixed(2) + '%';

    /* fan rotation + rpm */
    var rpmVal = Math.round(fansP * 5400);
    if (rpm) rpm.textContent = fa(rpmVal);
    fanAngle = (fanAngle + (0.6 + fansP * 26) * dt / 16) % 360;
    fans.forEach(function (f) {
      f.style.transform = 'rotate(' + fanAngle.toFixed(2) + 'deg)';
      f.style.transformOrigin = '50% 50%';
      f.style.transition = 'none';
    });

    /* subtle mouse sway on desktop */
    if (window.matchMedia('(hover:hover)').matches) {
      scene.style.setProperty('--sway', (Math.sin(ts / 2600) * 2.2).toFixed(3));
    }

    /* dots nav */
    var sections = [0, 0.20, 0.38, 0.56, 0.72, 0.84, 0.94];
    if (dots.length) {
      var idx = 0;
      for (var s2 = 0; s2 < sections.length && s2 < dots.length; s2++) {
        if (p >= sections[s2] - 0.02) idx = s2;
      }
      dots.forEach(function (d, i) { d.classList.toggle('is-on', i === idx); });
    }

    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);

  /* dots click scroll */
  dots.forEach(function (d) {
    d.addEventListener('click', function (e) {
      e.preventDefault();
      var target = parseFloat(d.getAttribute('data-sc-p') || '0');
      var rect2 = wrap.getBoundingClientRect();
      var total2 = rect2.height - window.innerHeight;
      window.scrollTo({ top: wrap.offsetTop + total2 * target, behavior: 'smooth' });
    });
  });

  /* color swatches */
  document.querySelectorAll('.sc-colors i').forEach(function (c) {
    c.addEventListener('click', function () {
      document.querySelectorAll('.sc-colors i').forEach(function (x) { x.classList.remove('is-on'); });
      c.classList.add('is-on');
      var name = { graphite: 'گرافیت', white: 'مه‌سفید', volt: 'ولت محدود' }[c.getAttribute('data-c')] || '';
      if (window.nxToast) window.nxToast('رنگ انتخاب شد: ' + name, 'info');
    });
  });
})();
