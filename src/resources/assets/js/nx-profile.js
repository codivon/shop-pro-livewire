/* =====================================================================
   VITRIN v1.5 — profile.js
   Customer panel interactions:
   - order history status tabs + live search
   - wallet charge / withdraw modals (amount chips, gateways, banks)
   - 2-step "add address" wizard — step 1: Neshan map (SDK w/ graceful
     offline fallback demo map), step 2: address form + live address card
   - transaction filters, tracking-code copy, address delete
   ===================================================================== */
(function () {
  "use strict";

  /* ---------------- tiny helpers ---------------- */
  function ico(name, cls) {
    return '<svg class="ic ' + (cls || "") + '"><use href="#i-' + name + '"/></svg>';
  }
  var FA = "۰۱۲۳۴۵۶۷۸۹";
  function fa(n) { return String(n).replace(/\d/g, function (d) { return FA[+d]; }); }
  function en(s) { return String(s).replace(/[۰-۹]/g, function (c) { return FA.indexOf(c); }).replace(/[٬,]/g, ""); }
  function money(n) { return fa(String(n).replace(/\B(?=(\d{3})+(?!\d))/g, "٬")); }

  var toastTimer = null;
  function toast(msg) {
    var host = document.querySelector(".vtoast");
    if (!host) {
      host = document.createElement("div");
      host.className = "vtoast";
      host.setAttribute("role", "status");
      document.body.appendChild(host);
    }
    host.innerHTML = '<span class="vt-ic">' + ico("checkc", "ic18") + "</span><span>" + msg + "</span>";
    requestAnimationFrame(function () { host.classList.add("on"); });
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { host.classList.remove("on"); }, 3200);
  }

  /* =====================================================================
     فاز ۲۳۵ — همهٔ اتصال‌های پنل داخل initPanel() انجام می‌شود تا
     profile-spa.js بعد از هر ناوبری SPA (جایگزینی محتوای main[data-profile])
     بتواند دوباره صدايش بزند (window.nexusProfileReinit).
     همهٔ اتصال‌ها روی عناصر داخل پنل هستند که در SPA جایگزین می‌شوند —
     پس اتصال دوباره امن است؛ فقط اتصال اپ‌بار (خارج از main) گارد دارد.
     ===================================================================== */
  function initPanel() {

  /* =====================================================================
     0) FILE PREVIEW — پیش‌نمایش فایل/تصویر انتخاب‌شده (فاز ۱۴)
        صفحهٔ ثبت تیکت (#nt-files) و فرم پاسخ تیکت (#tk-files) — هر ورودی
        با data-nx-file-preview="شناسهٔ کانتینر"؛ تصویر = بندانگشتی،
        بقیه = چیپ آیکون‌دار با نام/حجم + دکمهٔ حذف (DataTransfer)
     ===================================================================== */
  document.querySelectorAll("input[type=file][data-nx-file-preview]").forEach(function (fpInput) {
    if (fpInput.__nxFpBound) return;
    fpInput.__nxFpBound = true;
    var fpBox = document.getElementById(fpInput.getAttribute("data-nx-file-preview"));
    if (!fpBox) return;
    function fpHuman(bytes) {
      if (bytes >= 1048576) return (bytes / 1048576).toFixed(1).replace(".", "٫") + " MB";
      if (bytes >= 1024) return Math.round(bytes / 1024) + " KB";
      return bytes + " B";
    }
    function fpRender() {
      var files = Array.prototype.slice.call(fpInput.files || []);
      if (!files.length) { fpBox.hidden = true; fpBox.innerHTML = ""; return; }
      fpBox.hidden = false;
      fpBox.innerHTML = "";
      files.forEach(function (file, idx) {
        var cell = document.createElement("span");
        cell.className = "nx-fp-cell";
        var isImg = /^image\//.test(file.type);
        if (isImg) {
          var img = document.createElement("img");
          img.src = URL.createObjectURL(file);
          img.alt = file.name;
          img.onload = function () { URL.revokeObjectURL(img.src); };
          cell.appendChild(img);
        } else {
          var ic = document.createElement("i");
          ic.className = "nx-fp-ico";
          ic.textContent = "." + (file.name.split(".").pop() || "file").toUpperCase();
          cell.appendChild(ic);
        }
        var meta = document.createElement("span");
        meta.className = "nx-fp-meta";
        meta.innerHTML = "<b>" + String(file.name).replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }) + "</b><small>" + fpHuman(file.size) + "</small>";
        cell.appendChild(meta);
        var x = document.createElement("button");
        x.type = "button";
        x.className = "nx-fp-x";
        x.setAttribute("aria-label", "حذف فایل");
        x.innerHTML = "&times;";
        x.addEventListener("click", function () {
          var dt = new DataTransfer();
          Array.prototype.slice.call(fpInput.files).forEach(function (f, i) { if (i !== idx) dt.items.add(f); });
          fpInput.files = dt.files;
          fpRender();
        });
        cell.appendChild(x);
        fpBox.appendChild(cell);
      });
    }
    fpInput.addEventListener("change", fpRender);
  });

  /* =====================================================================
     1) ORDER HISTORY — status tabs
     ===================================================================== */
  var tabsWrap = document.querySelector(".pf-tabs");
  if (tabsWrap) {
    var panes = document.querySelectorAll(".ot-pane");
    tabsWrap.querySelectorAll("[data-otab]").forEach(function (b) {
      b.addEventListener("click", function () {
        tabsWrap.querySelectorAll("[data-otab]").forEach(function (x) { x.classList.remove("on"); });
        b.classList.add("on");
        var id = b.getAttribute("data-otab");
        panes.forEach(function (p) { p.classList.toggle("on", p.getAttribute("data-opane") === id); });
      });
    });
  }

  /* ---------------- live search (app bar) ---------------- */
  var searchToggle = document.querySelector("[data-appbar-search]");
  var searchRow = document.querySelector(".pf-searchrow");
  if (searchToggle && searchRow && !searchToggle.__vitPfSearch) {
    searchToggle.__vitPfSearch = true; /* گارد دوباره‌اتصالی — اپ‌بار در SPA جایگزین نمی‌شود */
    searchToggle.addEventListener("click", function () {
      searchRow.classList.toggle("on");
      if (searchRow.classList.contains("on")) {
        var inp = searchRow.querySelector("input");
        if (inp) inp.focus();
      }
    });
    var sInput = searchRow.querySelector("input");
    if (sInput) {
      sInput.addEventListener("input", function () {
        var q = en(sInput.value).trim().toLowerCase();
        document.querySelectorAll(".ord-card").forEach(function (card) {
          var txt = (card.textContent || "").toLowerCase();
          card.style.display = (!q || txt.indexOf(q) > -1) ? "" : "none";
        });
      });
    }
  }

  /* =====================================================================
     2) WALLET MODALS — charge & withdraw
     ===================================================================== */
  function closeOverlays() {
    document.removeEventListener("keydown", escClose);
    /* only cloned overlays are removed — the display:none templates must stay */
    document.querySelectorAll(".rv-ov[data-cloned]").forEach(function (o) { o.remove(); });
    document.documentElement.style.removeProperty("overflow");
  }
  function openModal(id) {
    closeOverlays();
    var src = document.getElementById(id);
    if (!src) return;
    var ov = src.cloneNode(true);
    ov.removeAttribute("id");
    ov.removeAttribute("style");
    ov.setAttribute("data-cloned", "true");
    ov.classList.add("on");
    document.body.appendChild(ov);
    document.documentElement.style.overflow = "hidden";
    bindWallet(ov);
    bindWizard(ov);
    ov.addEventListener("click", function (e) {
      if (e.target === ov) closeOverlays();
    });
    ov.querySelectorAll("[data-close]").forEach(function (b) {
      b.addEventListener("click", closeOverlays);
    });
    document.addEventListener("keydown", escClose);
  }
  function escClose(e) { if (e.key === "Escape") { closeOverlays(); document.removeEventListener("keydown", escClose); } }
  document.querySelectorAll("[data-open-wl], [data-open-aw]").forEach(function (b) {
    b.addEventListener("click", function (e) {
      e.preventDefault();
      openModal(b.getAttribute("data-open-wl") || b.getAttribute("data-open-aw"));
    });
  });

  function submitState(btn, ready, label) {
    if (!btn) return;
    btn.classList.toggle("ready", !!ready);
    if (label) btn.textContent = label;
  }

  /* charge modal wiring */
  function bindWallet(scope) {
    var fmt = function (raw) { return money(String(Math.max(0, parseInt(en(raw) || "0", 10)))) };

    /* فاز ۱۳ — مارک‌آپ واقعی تم (فرم POST واقعی) هم پشتیبانی می‌شود:
       فیلد مبلغ input[name=amount] + چیپ‌های .wl-amt[data-v] + دکمهٔ
       «برداشت کل» [data-fill-max] + سلکت درگاه — حتی اگر اسکریپت صفحهٔ
       کیف پول به هر دلیل اجرا نشده باشد، چیپ‌ها مقدار را می‌ریزند. */
    var realAmt = scope.querySelector('input[name="amount"]');
    var realChips = scope.querySelectorAll(".wl-amt[data-v]");
    var realMax = scope.querySelector("[data-fill-max]");
    realChips.forEach(function (ch) {
      if (ch.__nxBoundReal) return; ch.__nxBoundReal = true;
      ch.addEventListener("click", function () {
        scope.querySelectorAll(".wl-amt").forEach(function (x) { x.classList.remove("on"); });
        ch.classList.add("on");
        if (realAmt) realAmt.value = ch.getAttribute("data-v");
        realAmt && realAmt.dispatchEvent(new Event("input", { bubbles: true }));
      });
    });
    if (realMax && realAmt) {
      if (!realMax.__nxBoundReal) {
        realMax.__nxBoundReal = true;
        realMax.addEventListener("click", function () {
          realAmt.value = realMax.getAttribute("data-fill-max");
          realAmt.dispatchEvent(new Event("input", { bubbles: true }));
        });
      }
    }

    /* --- charge --- */
    var cAmt = scope.querySelector("[data-wl-amt]");
    var chips = scope.querySelectorAll(".wl-amt");
    var cBtn = scope.querySelector("[data-wl-charge]");
    var cGate = null;
    var cVal = 0;

    function syncCharge() {
      submitState(cBtn, cVal > 0 && cGate, "پرداخت و شارژ کیف پول");
      var after = scope.querySelector("[data-wl-after]");
      if (after) after.textContent = money(String(1400000 + cVal)) + " تومان";
      var ca = scope.querySelector("[data-wl-charge-amt]");
      if (ca) ca.textContent = money(String(cVal)) + " تومان";
    }
    chips.forEach(function (ch) {
      ch.addEventListener("click", function () {
        scope.querySelectorAll(".wl-amt").forEach(function (x) { x.classList.remove("on"); });
        ch.classList.add("on");
        cVal = parseInt(en(ch.getAttribute("data-v")) || "0", 10);
        if (cAmt) cAmt.value = fmt(ch.getAttribute("data-v"));
        syncCharge();
      });
    });
    if (cAmt) {
      cAmt.addEventListener("input", function () {
        cAmt.value = fmt(cAmt.value);
        cVal = parseInt(en(cAmt.value) || "0", 10);
        scope.querySelectorAll(".wl-amt").forEach(function (x) {
          x.classList.toggle("on", parseInt(en(x.getAttribute("data-v")) || "0", 10) === cVal && cVal > 0);
        });
        syncCharge();
      });
    }
    scope.querySelectorAll("[data-gw]").forEach(function (g) {
      g.addEventListener("click", function () {
        scope.querySelectorAll("[data-gw]").forEach(function (x) { x.classList.remove("on"); });
        g.classList.add("on");
        cGate = true;
        syncCharge();
      });
    });
    if (cBtn) {
      cBtn.addEventListener("click", function () {
        if (!(cVal > 0) || !cGate) return;
        cBtn.disabled = true;
        setTimeout(function () {
          var body = scope.querySelector("[data-wl-charge-body]");
          var done = scope.querySelector("[data-wl-charge-done]");
          var sum = scope.querySelector("[data-wl-charge-sum]");
          var foot = scope.querySelector(".rv-foot");
          if (sum) sum.textContent = money(String(cVal)) + " تومان";
          if (body) body.style.display = "none";
          if (done) done.style.display = "flex";
          if (foot) foot.style.display = "none";
          cBtn.disabled = false;
        }, 700);
      });
    }
    var cAgain = scope.querySelector("[data-wl-charge-again]");
    if (cAgain) cAgain.addEventListener("click", function () {
      var body = scope.querySelector("[data-wl-charge-body]");
      var done = scope.querySelector("[data-wl-charge-done]");
      var foot = scope.querySelector(".rv-foot");
      if (done) done.style.display = "none";
      if (body) body.style.display = "block";
      if (foot) foot.style.display = "flex";
      cVal = 0; cGate = null;
      scope.querySelectorAll(".wl-amt, [data-gw]").forEach(function (x) { x.classList.remove("on"); });
      if (cAmt) cAmt.value = "";
      syncCharge();
    });

    /* --- withdraw --- */
    var wAmt = scope.querySelector("[data-wl-wamt]");
    var wBank = !!scope.querySelector("[data-bank].on");
    var wBtn = scope.querySelector("[data-wl-withdraw]");
    var MIN = 100000, BAL = 1400000;
    function syncW() {
      submitState(wBtn, (parseInt(en(wAmt ? wAmt.value : "0") || "0", 10) >= MIN) && !!wBank, "ثبت درخواست برداشت");
    }
    var maxBtn = scope.querySelector("[data-wl-max]");
    if (maxBtn && wAmt) maxBtn.addEventListener("click", function () {
      wAmt.value = fmt(String(BAL));
      wAmt.dispatchEvent(new Event("input"));
    });
    if (wAmt) {
      wAmt.addEventListener("input", function () {
        wAmt.value = fmt(wAmt.value);
        var v = parseInt(en(wAmt.value) || "0", 10);
        var err = scope.querySelector("[data-wl-werr]");
        if (err) err.style.display = (v > 0 && v < MIN) ? "flex" : "none";
        var dst = scope.querySelector("[data-wl-wdest]");
        if (dst) dst.textContent = money(String(v)) + " تومان";
        syncW();
      });
    }
    scope.querySelectorAll("[data-bank]").forEach(function (b) {
      b.addEventListener("click", function () {
        scope.querySelectorAll("[data-bank]").forEach(function (x) { x.classList.remove("on"); });
        b.classList.add("on");
        wBank = true;
        syncW();
      });
    });
    if (wBtn) {
      wBtn.addEventListener("click", function () {
        var v = parseInt(en(wAmt ? wAmt.value : "0") || "0", 10);
        if (v < MIN || !wBank) return;
        wBtn.disabled = true;
        setTimeout(function () {
          var body = scope.querySelector("[data-wl-w-body]");
          var done = scope.querySelector("[data-wl-w-done]");
          var sum = scope.querySelector("[data-wl-w-sum]");
          var foot = scope.querySelector(".rv-foot");
          if (sum) sum.textContent = money(String(v)) + " تومان";
          if (body) body.style.display = "none";
          if (done) done.style.display = "flex";
          if (foot) foot.style.display = "none";
          wBtn.disabled = false;
        }, 700);
      });
    }
    var wAgain = scope.querySelector("[data-wl-w-again]");
    if (wAgain) wAgain.addEventListener("click", function () {
      var body = scope.querySelector("[data-wl-w-body]");
      var done = scope.querySelector("[data-wl-w-done]");
      var foot = scope.querySelector(".rv-foot");
      if (done) done.style.display = "none";
      if (body) body.style.display = "block";
      if (foot) foot.style.display = "flex";
      wBank = null;
      scope.querySelectorAll("[data-bank]").forEach(function (x) { x.classList.remove("on"); });
      if (wAmt) wAmt.value = "";
      var err = scope.querySelector("[data-wl-werr]");
      if (err) err.style.display = "none";
      syncW();
    });
    syncCharge();
    syncW();
  }

  /* =====================================================================
     3) ADDRESS WIZARD — 2 steps (map → form)
     ===================================================================== */
  var CITIES = {
    "تهران": ["تهران", "اسلامشهر", "ری", "قدس", "شهریار", "پاکدشت"],
    "البرز": ["کرج", "مهرشهر", "فردیس", "نظرآباد", "هشتگرد"],
    "اصفهان": ["اصفهان", "کاشان", "خمینی‌شهر", "نجف‌آباد", "فولادشهر"],
    "فارس": ["شیراز", "مرودشت", "جهرم", "فسا", "کازرون"],
    "خراسان رضوی": ["مشهد", "نیشابور", "سبزوار", "تربت حیدریه", "قوچان"],
    "آذربایجان شرقی": ["تبریز", "مراغه", "مرند", "اهر", "بناب"],
    "گیلان": ["رشت", "انزلی", "لاهیجان", "لنگرود", "فومن"],
    "هرمزگان": ["بندرعباس", "میناب", "قشم", "کیش", "بندر لنگه"]
  };

  function fillProvinces(sel, citySel) {
    if (!sel) return;
    sel.innerHTML = '<option value="">انتخاب استان</option>' +
      Object.keys(CITIES).map(function (p) { return '<option value="' + p + '">' + p + "</option>"; }).join("");
    sel.addEventListener("change", function () {
      var list = CITIES[sel.value] || [];
      if (citySel) {
        citySel.innerHTML = '<option value="">انتخاب شهر</option>' +
          list.map(function (c) { return '<option>' + c + "</option>"; }).join("");
      }
    });
  }

  /* --- fallback demo map (styled like a map, fully draggable) --- */
  function initDemoMap(host, onMove) {
    var wrap = host.querySelector(".nmap-demo");
    if (!wrap) return;
    var svg = '<svg viewBox="0 0 400 260" preserveAspectRatio="none" aria-hidden="true">' +
      '<rect width="400" height="260" fill="#e9ecdf"/>' +
      '<rect x="18" y="14" width="92" height="74" rx="10" fill="#cfe3b4"/>' +
      '<rect x="292" y="30" width="86" height="66" rx="10" fill="#cfe3b4"/>' +
      '<rect x="40" y="180" width="100" height="60" rx="10" fill="#d5e6bc"/>' +
      '<path d="M-10 190 C 90 170, 150 230, 260 205 S 380 235, 420 215" stroke="#a9d3e6" stroke-width="17" fill="none"/>' +
      '<path d="M-10 190 C 90 170, 150 230, 260 205 S 380 235, 420 215" stroke="#bcdcee" stroke-width="12" fill="none"/>' +
      '<path d="M-10 96 L 410 84" stroke="#ffffff" stroke-width="13"/>' +
      '<path d="M-10 96 L 410 84" stroke="#f6d98a" stroke-width="9"/>' +
      '<path d="M64 -10 L 78 270" stroke="#ffffff" stroke-width="10"/>' +
      '<path d="M210 -10 L 196 270" stroke="#ffffff" stroke-width="12"/>' +
      '<path d="M320 -10 L 338 270" stroke="#ffffff" stroke-width="8"/>' +
      '<path d="M-10 40 L 410 30" stroke="#ffffff" stroke-width="7"/>' +
      '<path d="M-10 148 L 410 136" stroke="#ffffff" stroke-width="8"/>' +
      '<path d="M-10 232 L 410 246" stroke="#ffffff" stroke-width="7"/>' +
      '<rect x="120" y="52" width="46" height="30" rx="6" fill="#dcd7cb"/>' +
      '<rect x="238" y="150" width="52" height="34" rx="6" fill="#dcd7cb"/>' +
      '<rect x="150" y="196" width="40" height="26" rx="6" fill="#dcd7cb"/>' +
      '<rect x="86" y="112" width="36" height="24" rx="6" fill="#dcd7cb"/>' +
      "</svg>";
    var pin = host.querySelector(".aw-pin");
    wrap.insertAdjacentHTML("afterbegin", svg);
    var latEl = host.parentElement.querySelector("[data-lat]");
    var lngEl = host.parentElement.querySelector("[data-lng]");
    var LAT0 = 35.782, LAT1 = 35.652, LNG0 = 51.24, LNG1 = 51.44;
    function report(x, y) {
      var r = wrap.getBoundingClientRect();
      var nx = Math.min(Math.max(x, 0), r.width), ny = Math.min(Math.max(y, 0), r.height);
      if (pin) { pin.style.left = nx + "px"; pin.style.top = ny + "px"; pin.style.transform = "translate(-50%,-100%)"; }
      var lat = LAT0 - (ny / r.height) * (LAT0 - LAT1);
      var lng = LNG0 + (nx / r.width) * (LNG1 - LNG0);
      if (latEl) latEl.textContent = lat.toFixed(5);
      if (lngEl) lngEl.textContent = lng.toFixed(5);
      if (onMove) onMove(lat, lng);
    }
    function centerReport() {
      var r = wrap.getBoundingClientRect();
      report(r.width / 2, r.height / 2);
    }
    var dragging = false;
    wrap.addEventListener("pointerdown", function (e) { dragging = true; var r = wrap.getBoundingClientRect(); report(e.clientX - r.left, e.clientY - r.top); });
    window.addEventListener("pointermove", function (e) {
      if (!dragging) return;
      var r = wrap.getBoundingClientRect();
      report(e.clientX - r.left, e.clientY - r.top);
    });
    window.addEventListener("pointerup", function () { dragging = false; });
    requestAnimationFrame(centerReport);
    window.addEventListener("resize", function () { if (!dragging) centerReport(); });
  }

  /* --- try Neshan SDK first, fall back to demo map --- */
  /* فاز ۲۷۱ — کلید از settings خوانده می‌شود (dynamic، نه یک‌بار در load) */
  function getNeshanKey() { return (typeof window !== 'undefined' && window.NESHAN_WEB_KEY) ? window.NESHAN_WEB_KEY : ''; }
  function getNeshanServiceKey() { return (typeof window !== 'undefined' && window.NESHAN_SERVICE_KEY) ? window.NESHAN_SERVICE_KEY : ''; }
  function tryNeshan(cb) {
    var NESHAN_KEY = getNeshanKey();
    if (!NESHAN_KEY || NESHAN_KEY.indexOf("YOUR_API") > -1) return cb(false);
    if (!document.getElementById("neshan-leaflet-css")) {
      var css = document.createElement("link");
      css.id = "neshan-leaflet-css"; css.rel = "stylesheet";
      css.href = "https://static.neshan.org/sdk/leaflet/1.4.0/leaflet.css";
      document.head.appendChild(css);
    }
    if (window.L && window.L.Map) { cb(true); return; }
    var s = document.createElement("script");
    s.src = "https://static.neshan.org/sdk/leaflet/1.4.0/leaflet.js";
    var done = false;
    var to = setTimeout(function () { if (!done) { done = true; cb(false); } }, 5000);
    s.onload = function () { if (!done) { done = true; clearTimeout(to); cb(true); } };
    s.onerror = function () { if (!done) { done = true; clearTimeout(to); cb(false); } };
    document.head.appendChild(s);
  }

  /* فاز ۲۷۱ — reverse geocoding: کل شی برمی‌گردد (آدرس + استان + شهر) */
  function neshanReverseGeocode(lat, lng, cb) {
    var NESHAN_SERVICE_KEY = getNeshanServiceKey();
    if (!NESHAN_SERVICE_KEY) return cb(null);
    var url = 'https://api.neshan.org/v5/reverse?lat=' + lat + '&lng=' + lng;
    fetch(url, { headers: { 'Api-Key': NESHAN_SERVICE_KEY } })
      .then(function (r) { return r.json(); })
      .then(function (data) { cb(data || null); })
      .catch(function () { cb(null); });
  }

  /* فاز ۲۷۱ — جستجوی آدرس */
  function neshanSearch(term, lat, lng, cb) {
    var NESHAN_SERVICE_KEY = getNeshanServiceKey();
    if (!NESHAN_SERVICE_KEY || !term) return cb([]);
    var url = 'https://api.neshan.org/v1/search?term=' + encodeURIComponent(term) + '&lat=' + (lat || 35.6997) + '&lng=' + (lng || 51.338);
    fetch(url, { headers: { 'Api-Key': NESHAN_SERVICE_KEY } })
      .then(function (r) { return r.json(); })
      .then(function (data) { cb((data && data.items) || []); })
      .catch(function () { cb([]); });
  }

  /* فاز ۲۷۱ — تطبیق نام استان با optionهای select */
  function matchProvinceByName(select, name) {
    if (!select || !name) return;
    var normalized = name.replace(/استان\s*/, '').trim();
    for (var i = 0; i < select.options.length; i++) {
      var optText = select.options[i].textContent.replace(/استان\s*/, '').trim();
      if (optText === normalized || select.options[i].textContent.indexOf(name) > -1 || name.indexOf(select.options[i].textContent) > -1) {
        select.value = select.options[i].value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        return;
      }
    }
  }

  function initNeshanReal(host, onMove) {
    var el = host.classList.contains("aw-map") ? host : host.querySelector(".aw-map");
    if (!el) return;
    var canvas = el.querySelector("[data-map-canvas]");
    if (!canvas) return;
    var NESHAN_KEY = getNeshanKey();
    canvas.style.height = '100%';
    canvas.style.width = '100%';
    el.style.minHeight = '300px';
    try {
      var map = new L.Map(canvas, {
        key: NESHAN_KEY,
        maptype: 'dreamy',
        poi: true,
        traffic: false,
        center: [35.6997, 51.338],
        zoom: 15,
        dragging: true,
        scrollWheelZoom: true,
        zoomControl: true,
        touchZoom: true,
        doubleClickZoom: true,
        boxZoom: true,
        keyboard: true
      });
      el.classList.add("sdk-on");
      host.__neshanMap = map;
      setTimeout(function () {
        try { map.invalidateSize(); } catch (e) {}
        try {
          var marker = L.marker([35.6997, 51.338], { draggable: true }).addTo(map);
          host.__neshanMarker = marker;
          function push(lat, lng) {
            host.parentElement.querySelector("[data-lat]").textContent = lat.toFixed(5);
            host.parentElement.querySelector("[data-lng]").textContent = lng.toFixed(5);
            neshanReverseGeocode(lat, lng, function (data) {
              if (!data) return;
              var scope = host.closest('.js-addr-form') || host.closest('.rv-ov') || document;
              if (data.formatted_address) {
                var addrField = scope.querySelector('.js-address');
                if (addrField) addrField.value = data.formatted_address;
              }
              var provName = data.state || data.province || '';
              if (provName) {
                var provSelect = scope.querySelector('.js-province');
                matchProvinceByName(provSelect, provName);
              }
              var cityName = data.city || data.county || '';
              if (cityName) {
                setTimeout(function () {
                  var citySel = scope.querySelector('.js-city');
                  if (citySel) {
                    for (var i = 0; i < citySel.options.length; i++) {
                      if (citySel.options[i].textContent.indexOf(cityName) > -1 || cityName.indexOf(citySel.options[i].textContent) > -1) {
                        citySel.value = citySel.options[i].value;
                        break;
                      }
                    }
                  }
                }, 300);
              }
            });
            if (onMove) onMove(lat, lng);
          }
          push(35.6997, 51.338);
          marker.on("dragend", function () { var p = marker.getLatLng(); push(p.lat, p.lng); });
          map.on("click", function (e) { marker.setLatLng(e.latlng); push(e.latlng.lat, e.latlng.lng); });

          /* دکمه «موقعیت من» */
          var locBtn = document.createElement('button');
          locBtn.type = 'button';
          locBtn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>';
          locBtn.title = 'موقعیت من';
          locBtn.style.cssText = 'position:absolute;bottom:20px;inset-inline-end:10px;z-index:1000;background:#fff;border:none;border-radius:8px;padding:8px;box-shadow:0 2px 8px rgba(0,0,0,.2);cursor:pointer;color:#e62e4d';
          el.appendChild(locBtn);
          locBtn.addEventListener('click', function () {
            if (!navigator.geolocation) return;
            locBtn.disabled = true;
            navigator.geolocation.getCurrentPosition(function (pos) {
              var lat = pos.coords.latitude, lng = pos.coords.longitude;
              map.setView([lat, lng], 16);
              marker.setLatLng([lat, lng]);
              push(lat, lng);
              locBtn.disabled = false;
            }, function () { locBtn.disabled = false; }, { enableHighAccuracy: true, timeout: 5000 });
          });

          /* جستجو */
          var scope2 = host.closest('.js-addr-form') || host.closest('.rv-ov') || document;
          var searchInput = scope2.querySelector('.js-map-search');
          if (searchInput && !searchInput.__vitBound) {
            searchInput.__vitBound = true;
            var resultsBox = scope2.querySelector('.js-map-search-results');
            var searchTimer = null;
            searchInput.addEventListener('input', function () {
              clearTimeout(searchTimer);
              var term = searchInput.value.trim();
              if (term.length < 3) { if (resultsBox) resultsBox.hidden = true; return; }
              searchTimer = setTimeout(function () {
                var center = map.getCenter();
                neshanSearch(term, center.lat, center.lng, function (items) {
                  if (!resultsBox) return;
                  resultsBox.innerHTML = '';
                  if (!items.length) { resultsBox.hidden = true; return; }
                  items.slice(0, 5).forEach(function (item) {
                    var div = document.createElement('div');
                    div.style.cssText = 'padding:10px 12px;cursor:pointer;border-bottom:1px solid var(--line);font-size:12px';
                    div.innerHTML = '<b>' + (item.title || '') + '</b><br><span style="color:var(--sub);font-size:11px">' + (item.address || '') + '</span>';
                    div.addEventListener('click', function () {
                      var loc = item.location || {};
                      var lat = loc.y || loc.lat, lng = loc.x || loc.lng;
                      if (lat && lng) {
                        map.setView([lat, lng], 16);
                        marker.setLatLng([lat, lng]);
                        push(lat, lng);
                      }
                      searchInput.value = item.title || '';
                      resultsBox.hidden = true;
                    });
                    resultsBox.appendChild(div);
                  });
                  resultsBox.hidden = false;
                });
              }, 400);
            });
          }
        } catch (e) { /* marker optional */ }
      }, 500);
    } catch (e) {
      initDemoMap(host, onMove);
    }
  }

  function setupWizardMap(scope) {
    var host = scope.querySelector("[data-aw-map]");
    if (!host || host.__vit) return;
    host.__vit = true;
    fillProvinces(scope.querySelector("[data-aw-prov]"), scope.querySelector("[data-aw-city]"));
    tryNeshan(function (ok) {
      if (ok) initNeshanReal(host, null);
      else initDemoMap(host, null);
    });
  }

  function bindWizard(scope) {
    var host = scope.querySelector("[data-aw-map]");
    if (!host) return;
    setupWizardMap(scope);

    var step1 = scope.querySelector("[data-aw-pane='1']");
    var step2 = scope.querySelector("[data-aw-pane='2']");
    var stp1 = scope.querySelector("[data-aw-ind='1']");
    var stp2 = scope.querySelector("[data-aw-ind='2']");
    var to2 = scope.querySelector("[data-aw-to2]");
    var back1 = scope.querySelector("[data-aw-back1]");
    var save = scope.querySelector("[data-aw-save]");

    function setStep(n) {
      if (step1) step1.classList.toggle("on", n === 1);
      if (step2) step2.classList.toggle("on", n === 2);
      if (stp1) { stp1.classList.toggle("on", n === 1); stp1.classList.toggle("done", n === 2); }
      if (stp2) stp2.classList.toggle("on", n === 2);
      if (to2) to2.style.display = n === 1 ? "" : "none";
      if (back1) back1.style.display = n === 2 ? "" : "none";
      if (save) save.style.display = n === 2 ? "" : "none";
      if (n === 1) setupWizardMap(scope);
    }
    setStep(1);

    if (to2) to2.addEventListener("click", function () {
      /* فاز ۲۷۱ — تا موقعیت انتخاب نشده، به مرحله بعد نرو */
      var latEl = scope.querySelector("[data-lat]");
      var lngEl = scope.querySelector("[data-lng]");
      var latVal = latEl ? latEl.textContent.trim() : '';
      var lngVal = lngEl ? lngEl.textContent.trim() : '';
      var latInput = scope.querySelector(".js-lat");
      var lngInput = scope.querySelector(".js-lng");
      if (latInput && latInput.value) latVal = latInput.value;
      if (lngInput && lngInput.value) lngVal = lngInput.value;
      /* اگر مختصات仍是 پیش‌فرض یا خالی */
      if (!latVal || !lngVal || latVal === '۳۵٫۶۹۹۷۴' || latVal === '35.69974') {
        if (window.nexusToast) {
          window.nexusToast('لطفاً ابتدا موقعیت خود را روی نقشه انتخاب کنید');
        } else {
          alert('لطفاً ابتدا موقعیت خود را روی نقشه انتخاب کنید');
        }
        return;
      }
      setStep(2);
    });
    if (back1) back1.addEventListener("click", function () { setStep(1); });

    /* فاز ۵ — استاب دموی «ثبت آدرس» قالب خام حذف شد. قبلاً کلیک روی دکمهٔ
       save (data-aw-save) یک کارت جعلی می‌ساخت، مودال را می‌بست و پیام
       «ثبت شد» نشان می‌داد — بدون هیچ ذخیره‌ای؛ همین باعث می‌شد «افزودن
       آدرس کار نمی‌کند» چون سابمیت واقعی فرم هرگز اجرا نمی‌شد.
       ثبت واقعی: هندلر submit فرم js-addr-form در ویوی
       user/addresses/index.blade.php (fetch آجاکسی + رندر نرم پنل). */

    scope.querySelectorAll(".aw-form [data-req]").forEach(function (f) {
      f.addEventListener("input", function () { f.style.borderColor = ""; });
    });
  }

  /* =====================================================================
     4) ADDRESS DELETE + TRACKING COPY + TX FILTERS + TICKETS
     ===================================================================== */
  function bindAddrDelete(root) {
    (root || document).querySelectorAll("[data-addr-del]").forEach(function (b) {
      if (b.__vit) return;
      b.__vit = true;
      b.addEventListener("click", function () {
        var card = b.closest(".pf-addr");
        if (!card) return;
        card.style.transition = "opacity .25s, transform .25s";
        card.style.opacity = "0";
        card.style.transform = "scale(.96)";
        setTimeout(function () { card.remove(); }, 240);
        toast("آدرس حذف شد");
      });
    });
  }
  bindAddrDelete(document);

  document.querySelectorAll("[data-copy-code]").forEach(function (b) {
    b.addEventListener("click", function () {
      var txt = b.getAttribute("data-copy-code") || "";
      try { navigator.clipboard && navigator.clipboard.writeText(en(txt)); } catch (e) { /* noop */ }
      toast("کد رهگیری کپی شد");
    });
  });

  var txChips = document.querySelectorAll(".tx-chip");
  txChips.forEach(function (ch) {
    ch.addEventListener("click", function () {
      txChips.forEach(function (x) { x.classList.remove("on"); });
      ch.classList.add("on");
      var f = ch.getAttribute("data-txf");
      document.querySelectorAll(".pf-tx").forEach(function (row) {
        row.classList.toggle("hidden", !(f === "all" || row.getAttribute("data-kind") === f));
      });
    });
  });

  /* =====================================================================
     5) TICKET CHAT — send bubble + demo reply, attach, satisfaction vote
     ===================================================================== */
  var msgsBox = document.querySelector("[data-tk-msgs]");
  if (msgsBox) {
    function tkScroll() { msgsBox.scrollTop = msgsBox.scrollHeight; }
    tkScroll();

    var REPLIES = [
      "پیام شما ثبت شد ✅ همکاران ما موضوع را بررسی می‌کنند و به‌زودی در همین گفت‌وگو پاسخ می‌دهند.",
      "ممنون از توضیحاتتان 🙏 برای پیگیری دقیق‌تر، کد سفارش را نیز ارسال بفرمایید.",
      "چک می‌کنم و حداکثر تا ۲ ساعت آینده نتیجه را همین‌جا اعلام می‌کنم. 🌹"
    ];
    var ri = 0;
    function faTime() {
      var d = new Date();
      var h = fa(String(d.getHours()).padStart(2, "0"));
      var m = fa(String(d.getMinutes()).padStart(2, "0"));
      return h + ":" + m;
    }
    function tkSend() {
      var ta = document.querySelector("[data-tk-input]");
      if (!ta) return;
      var txt = ta.value.trim();
      if (!txt) return;
      var wrap = document.createElement("div");
      wrap.className = "tk-msg me";
      wrap.innerHTML = '<div class="tk-bubble"></div><time>' + faTime() + ' <svg class="ic"><use href="#i-checkc"/></svg></time>';
      wrap.querySelector(".tk-bubble").textContent = txt;
      msgsBox.appendChild(wrap);
      ta.value = "";
      ta.style.height = "44px";
      tkScroll();

      var typing = document.createElement("div");
      typing.className = "tk-typing";
      typing.innerHTML = "<i></i><i></i><i></i>";
      msgsBox.appendChild(typing);
      tkScroll();
      setTimeout(function () {
        typing.remove();
        var rep = document.createElement("div");
        rep.className = "tk-msg them";
        rep.innerHTML = '<span class="who"><svg class="ic"><use href="#i-headset"/></svg> سارا محمدی — پشتیبانی اوپا</span>' +
          '<div class="tk-bubble"></div><time>' + faTime() + "</time>";
        rep.querySelector(".tk-bubble").textContent = REPLIES[ri++ % REPLIES.length];
        msgsBox.appendChild(rep);
        tkScroll();
      }, 1500);
    }
    var sendBtn = document.querySelector("[data-tk-send]");
    var sendInp = document.querySelector("[data-tk-input]");
    if (sendBtn) sendBtn.addEventListener("click", tkSend);
    if (sendInp) {
      sendInp.addEventListener("keydown", function (e) {
        if (e.key === "Enter" && !e.shiftKey) { e.preventDefault(); tkSend(); }
      });
      sendInp.addEventListener("input", function () {
        sendInp.style.height = "44px";
        sendInp.style.height = Math.min(120, sendInp.scrollHeight) + "px";
      });
    }
    var atBtn = document.querySelector("[data-tk-attach]");
    if (atBtn) atBtn.addEventListener("click", function () { toast("در نسخه واقعی، فایل تا ۵ مگابایت پیوست می‌شود"); });
    document.querySelectorAll("[data-tk-scroll]").forEach(function (b) {
      b.addEventListener("click", function () {
        var chat = document.querySelector(".tk-chat");
        if (chat) chat.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    });
  }

  /* satisfaction vote */
  document.querySelectorAll("[data-tk-vote]").forEach(function (b) {
    b.addEventListener("click", function () {
      var good = !b.classList.contains("bad");
      b.disabled = true;
      b.parentElement.querySelectorAll("button").forEach(function (x) { x.disabled = true; });
      b.innerHTML = b.classList.contains("bad")
        ? ico("clock", "ic14") + " پیگیری ادامه دارد"
        : ico("checkc", "ic14") + " ممنون از رأی شما";
      toast(good ? "از بازخورد شما سپاسگزاریم 🌹" : "کارشناس ما به‌زودی دوباره پیگیری می‌کند");
    });
  });

  /* =====================================================================
     6) NEW TICKET FORM — priority chips, char counter, fake submit
     ===================================================================== */
  var ntForm = document.querySelector("[data-nt-form]");
  if (ntForm) {
    var prios = ntForm.querySelectorAll(".nt-prio");
    prios.forEach(function (p) {
      p.addEventListener("click", function () {
        prios.forEach(function (x) { x.classList.remove("on"); });
        p.classList.add("on");
      });
    });
    var area = ntForm.querySelector("[data-nt-area]");
    var chars = ntForm.querySelector("[data-nt-chars]");
    if (area && chars) chars.textContent = fa(String(area.value.length));
    if (area) area.addEventListener("input", function () {
      if (chars) chars.textContent = fa(String(area.value.length));
    });
    var upBtn = ntForm.querySelector("[data-nt-upload]");
    if (upBtn) upBtn.addEventListener("click", function () { toast("در نسخه واقعی، انتخاب فایل باز می‌شود"); });

    var submit = document.createElement("button");
    submit.type = "button";
    submit.className = "btn btn-red";
    submit.style.cssText = "height:48px;display:flex;align-items:center;justify-content:center;gap:8px";
    submit.innerHTML = ico("send", "ic16") + " ثبت تیکت و شروع گفت‌وگو";
    ntForm.appendChild(submit);

    submit.addEventListener("click", function () {
      var ok = true;
      ntForm.querySelectorAll("[data-nt-req]").forEach(function (f) {
        var bad = !String(f.value || "").trim();
        f.style.borderColor = bad ? "var(--red)" : "";
        if (bad) ok = false;
      });
      if (!ok) { toast("لطفاً فیلدهای ستاره‌دار را کامل کنید"); return; }
      submit.disabled = true;
      setTimeout(function () {
        submit.disabled = false;
        ntForm.style.display = "none";
        var done = document.querySelector("[data-nt-done]");
        if (done) done.classList.add("on");
        toast("تیکت جدید با کد #TK-۹۳۴۹ ثبت شد");
      }, 700);
    });
    var again = document.querySelector("[data-nt-again]");
    if (again) again.addEventListener("click", function () {
      var done = document.querySelector("[data-nt-done]");
      if (done) done.classList.remove("on");
      ntForm.style.display = "";
      ntForm.querySelectorAll("[data-nt-req]").forEach(function (f) { f.value = ""; f.style.borderColor = ""; });
      if (chars) chars.textContent = fa("0");
      ntForm.scrollIntoView({ behavior: "smooth", block: "start" });
    });
    ntForm.addEventListener("input", function (e) {
      if (e.target.matches("[data-nt-req]")) e.target.style.borderColor = "";
    });
  }

  } /* پایان initPanel */

  initPanel();
  /* فاز ۲۳۵ — دستگیرهٔ re-init برای SPA پنل مشتری */
  window.nexusProfileReinit = initPanel;
})();
