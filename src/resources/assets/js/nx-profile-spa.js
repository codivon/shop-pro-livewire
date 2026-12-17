/* =====================================================================
   VITRIN v1.9 — profile-spa.js  (فاز ۲۳۵)
   Customer panel SPA — بدون رفرش صفحه:
   • کلیک روی آیتم‌های منوی پنل (.pf-menu)، دکمهٔ بازگشت اپ‌بار و هر لینکِ
     /profile داخل محتوای پنل → fetch با هدر X-Vitrin-Panel
   • سرور (user/layouts/master.blade.php) قطعهٔ [data-pf-frag] را می‌دهد
     (محتوای main[data-profile] + اسکریپت/استایل‌های page-specific)
   • جایگزینی محتوای main + به‌روزرسانی URL/Title/بردکرامب/اپ‌بار/سایدبار
   • اجرای اسکریپت‌های تازه + re-init تم (window.nexusPanelReinit) و پنل
     (window.nexusProfileReinit)
   • پشتیبانی از دکمهٔ Back/Forward مرورگر (popstate)
   غیرفعال روی: خروج (data-no-navigate)، لینک‌های _blank، دانلود/پرینت،
   کلیدهای ترکیبی، و هر خطای شبکه → فال‌بک به ناوبری عادی.
   ===================================================================== */
(function () {
  "use strict";

  var main = null;
  var inflight = null;

  function isPanelPath(url) {
    try {
      var u = new URL(url, location.href);
      if (u.origin !== location.origin) return false;
      return u.pathname === "/profile" || u.pathname.indexOf("/profile/") === 0;
    } catch (e) { return false; }
  }

  function setBusy(on) {
    if (!main) return;
    main.classList.toggle("pf-spa-busy", !!on);
  }

  function runScripts(scope) {
    /* اسکریپت‌های داخل قطعهٔ تازه — با بازسازی گره اجرا می‌شوند */
    scope.querySelectorAll("script").forEach(function (old) {
      if (old.getAttribute("data-nx-spa-done")) return;
      var s = document.createElement("script");
      for (var i = 0; i < old.attributes.length; i++) {
        var at = old.attributes[i];
        if (at.name === "src") continue;
        s.setAttribute(at.name, at.value);
      }
      if (old.src) {
        s.src = old.src;
      } else {
        s.textContent = old.textContent || "";
      }
      old.parentNode.replaceChild(s, old);
      s.setAttribute("data-nx-spa-done", "1");
    });
  }

  function applyFragment(frag, doc, url, push) {
    /* main[data-profile] باید موجود باشد (فقط صفحات پنل) */
    main = document.querySelector("main[data-profile]");
    if (!main) { window.location.href = url; return; }

    /* 1) جایگزینی کل محتوای main با محتوای قطعه (شامل سایدبار تازه) */
    var parent = main.parentNode;
    var fresh = document.createElement("main");
    fresh.setAttribute("data-profile", "");
    fresh.setAttribute(frag.getAttribute("data-pf-hub") === "1" ? "data-pf-hub" : "data-pf-sub", "");
    while (frag.firstChild) fresh.appendChild(frag.firstChild);
    parent.replaceChild(fresh, main);
    main = fresh;

    /* 2) اپ‌بار موبایل — ساخت/حذف/به‌روزرسانی عنوان
       نشانی hub از لینک «پروفایل من» داخل بردکرامب تازه گرفته می‌شود */
    var title = frag.getAttribute("data-pf-title") || "";
    var isHub = frag.getAttribute("data-pf-hub") === "1";
    var hubUrl = "/profile";
    var crumbProfile = main.querySelector('.crumb a[href*="/profile"]');
    if (crumbProfile) hubUrl = crumbProfile.getAttribute("href");
    var appbar = document.querySelector(".pf-appbar");
    if (!isHub) {
      if (!appbar) {
        appbar = document.createElement("div");
        appbar.className = "pf-appbar";
        appbar.innerHTML =
          '<a class="pf-back" href="' + hubUrl + '" aria-label="بازگشت به منوی پروفایل">' +
          '<svg class="ic ic16"><use href="#i-chevr"/></svg></a><b></b>';
        parent.insertBefore(appbar, fresh);
      }
      var b = appbar.querySelector("b");
      if (b) b.textContent = title || "پروفایل من";
    } else if (appbar) {
      appbar.remove();
    }

    /* 3) استایل‌ها و اسکریپت‌های page-specific — همه داخل قطعه می‌آیند
          (استایل‌ها به head منتقل می‌شوند؛ اسکریپت‌ها با بازسازی گره اجرا) */
    try {
      frag.querySelectorAll("style").forEach(function (st) {
        var s = document.createElement("style");
        s.textContent = st.textContent || "";
        document.head.appendChild(s);
        st.remove();
      });
    } catch (e) { /* noop */ }

    /* 4) URL و عنوان سند */
    if (push !== false) {
      try { history.pushState({ nxPfSpa: 1 }, "", url); } catch (e) { /* noop */ }
    }
    if (doc && doc.title) document.title = doc.title;

    /* 5) اسکرول به بالای پنل */
    window.scrollTo({ top: 0, behavior: "auto" });

    /* 6) اجرا + re-init — وضعیت فعال منو سرور در قطعهٔ تازه رندر شده
          (panel-sidebar همان @$active کنترلر را می‌گیرد) */
    runScripts(main);
    if (typeof window.nexusProfileReinit === "function") window.nexusProfileReinit();
    if (typeof window.nexusPanelReinit === "function") window.nexusPanelReinit(main);
  }

  function navigate(url, push) {
    /* فاز ۵ — ناوبری قطعهٔ پنل فقط روی مسیرهای خود پنل معنا دارد؛
       مسیرهای خارج پنل (درگاه پرداخت، خروج…) با لود عادی باز می‌شوند */
    if (!isPanelPath(url)) { window.location.href = url; return; }

    if (inflight) { try { inflight.abort(); } catch (e) { /* noop */ } }
    setBusy(true);
    var ctrl = typeof AbortController === "function" ? new AbortController() : null;
    inflight = ctrl;

    fetch(url, {
      headers: {
        "X-Requested-With": "XMLHttpRequest",
        "X-Vitrin-Panel": "1",
        "Accept": "text/html, application/xhtml+xml"
      },
      credentials: "same-origin",
      signal: ctrl ? ctrl.signal : undefined
    }).then(function (r) {
      if (!r.ok) throw new Error("bad status " + r.status);
      return r.text();
    }).then(function (html) {
      var doc = new DOMParser().parseFromString(html, "text/html");
      var frag = doc.querySelector("[data-pf-frag]");
      if (!frag) { window.location.href = url; return; }
      applyFragment(frag, doc, url, push);
    }).catch(function (err) {
      /* قطع‌شده توسط درخواست جدید — بی‌صدا؛ بقیهٔ خطاها → ناوبری عادی */
      if (err && err.name === "AbortError") return;
      window.location.href = url;
    }).finally(function () {
      setBusy(false);
      if (inflight === ctrl) inflight = null;
    });
  }

  function onClick(e) {
    if (e.defaultPrevented || e.button !== 0) return;
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

    var a = e.target.closest("a[href]");
    if (!a) return;
    if (a.hasAttribute("data-no-navigate") || a.getAttribute("target") === "_blank") return;
    if (a.hasAttribute("download")) return;

    /* فاز ۲۴۴ — وضعیت پنل همیشه از DOM زنده خوانده می‌شود (نه از main کش‌شده)
       چون هندلر ماندگار است و پس از خروج از پنل هم روی document می‌ماند */
    var panelActive = !!document.querySelector("main[data-profile]");

    /* لینک‌های پنل مشتری: منو، بازگشت اپ‌بار، لینک‌های /profile داخل محتوا،
       و فاز ۲۴۴ — آیکون/کارت حساب هدر (.hlogin/.md-account) وقتی داخل پنلیم */
    var inMenu = !!a.closest(".pf-menu");
    var isBack = !!a.closest(".pf-appbar .pf-back");
    var inPanel = !!a.closest("main[data-profile]");
    var isPanelHref = panelActive && isPanelPath(a.href);
    if (!inMenu && !isBack && !inPanel && !isPanelHref) return;

    /* مسیرهای خارج از SPA: پرینت فاکتور، درگاه پرداخت، کال‌بک، دانلود فایل */
    var path = "";
    try { path = new URL(a.href, location.href).pathname; } catch (err) { return; }
    if (/\/print\b/.test(path) || /\/pay\b/.test(path) || /\/callback\b/.test(path) || /\/download\b/.test(path)) return;

    e.preventDefault();
    navigate(a.href, true);
  }

  /* فاز ۲۳۹ — فقط حالت‌های pushState خود پنل (state.nxPfSpa) مدیریت می‌شوند.
     با موتور SPA سراسری (nx-spa.js)، Livewire هم stateهای خودش را push می‌کند؛
     اگر بدون گارد reload می‌کردیم، دکمهٔ Back در همهٔ صفحات عادی به رفرش کامل
     تبدیل می‌شد و ناوبری نرم لایووایر را می‌کشت. */
  window.addEventListener("popstate", function (e) {
    var st = e && e.state;
    if (!st || !st.nxPfSpa) return; /* state لایووایر/مرورگر — دست نمی‌زنیم */
    if (!isPanelPath(location.href)) { window.location.reload(); return; }
    if (!document.querySelector("main[data-profile]")) { window.location.reload(); return; }
    navigate(location.href, false);
  });

  function boot(skipReplace) {
    main = document.querySelector("main[data-profile]");
    if (!main) return false; /* فقط صفحات پنل مشتری */
    /* فاز ۲۴۴ — هندلر فقط یک‌بار روی document می‌نشیند؛ با هر ورودِ دوباره
       به پنل (حتی با ناوبری نرم nx-spa) همان هندلر ماندگار استفاده می‌شود */
    if (!boot.clickBound) {
      boot.clickBound = true;
      document.addEventListener("click", onClick, true);
    }
    /* فاز ۲۴۴ — فقط در لود کاملِ مستقیم وضعیتِ ورودی تاریخچه را برمی‌داریم؛
       در ورودِ نرم (با Livewire.navigate) جای‌گذاریِ state ممنوع است تا
       snapshot لایووایرِ همان ورودی و دکمهٔ Back نرمِ اسپا نشکند */
    if (skipReplace !== true) {
      try { history.replaceState({ nxPfSpa: 1 }, "", location.href); } catch (e) { /* noop */ }
    }
    return true;
  }

  /* فاز ۲۴۴ — ورود نرم به پنل از فروشگاه (بدون رفرش):
     nx-spa.js بعد از هر ناوبری، اگر main[data-profile] در صفحه باشد این
     دستگیره را صدا می‌زند تا SPA اختصاصی پنل دوباره مسلح شود؛
     با skipReplace=true تا state لایووایر حفظ شود */
  window.nexusProfileSpaBoot = function () { return boot(true); };

  /* فاز ۵ — ناوبری نرم داخل پنل برای اسکریپت‌های صفحه:
     نتیجهٔ فرم‌های آجاکسی بدون رفرش صفحه در پنل رندر می‌شود.
     nexusPanelNavigate(url, push) — رفتن به مسیر پنل با جابه‌جایی قطعه؛
     nexusPanelRefresh() — رندر دوبارهٔ همین صفحه (پس از ذخیرهٔ دیتا).
     هر خطا → فال‌بک کامل (reload/هرف) تا هیچ فرمی مسدود نشود. */
  window.nexusPanelNavigate = function (url, push) {
    if (!document.querySelector("main[data-profile]")) { window.location.href = url; return; }
    try { navigate(url, push !== false); } catch (e) { window.location.href = url; }
  };
  window.nexusPanelRefresh = function () {
    if (!document.querySelector("main[data-profile]")) { window.location.reload(); return; }
    try { navigate(location.href, false); } catch (e) { window.location.reload(); }
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
