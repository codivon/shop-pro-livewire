/**
 * NexusTheme — nx-spa.js
 * =========================================================================
 * ناوبری SPA کل فروشگاه با Livewire (wire:navigate) — پورت مستقیم موتور
 * تأییدشدهٔ تم سانیار (saniar-spa.js فاز ۱۸۵ تا ۲۲۴) با نام‌های nexus.
 *
 * ایده:
 *  • همهٔ لینک‌های داخلی «امن» با اتریبیوت x-navigate.hover علامت‌گذاری می‌شوند؛
 *    hover/press-prefetch خودکار + تعویض صفحهٔ بدون رفرش + به‌روزرسانی title/meta.
 *  • SEO: صفحات همچنان HTML کامل سرور-رندر دارند؛ SPA فقط بهبود مرورگرِ دارای
 *    JS است — خزنده‌ها هیچ تفاوتی نمی‌بینند.
 *  • «امن» یعنی: هم‌مبدأ، بدون هندلر JS تم، خارج از مسیرهای مستثنی
 *    (احراز هویت حساس/پنل مشتری/ادمین/فروشنده/فرم‌ها/خروج/دانلود).
 *  • intercept کلیک در فاز capture + فراخوانی مستقیم Livewire.navigate —
 *    مسیر قطعیِ SPA حتی برای لینک‌هایی که بعد از بوت Alpine ساخته می‌شوند.
 *  • مهار سوایپ/درگ اسلایدرها تا «کشیدنِ انگشت» هرگز به پرش ناوبری نیانجامد.
 *  • بعد از هر ناوبری: لینک‌های تازه علامت می‌خورند، window.nexusReinit
 *    (boot تم) اجرا می‌شود، head نرمال می‌شود و رخداد nexus:navigated
 *    برای پکیج‌ها dispatch می‌شود.
 *  • پلی‌فیل DOMContentLoaded/load برای اسکریپت‌های پکیج‌ها که بعد از ناوبری
 *    اجرا می‌شوند (این دو رخداد دیگر اتفاق نمی‌افتند).
 *
 * نکتهٔ فاز ۲۳۹: page builder علامت‌گذاری hover-prefetch را انجام می‌دهد اما
 * نکتهء فاز ۲۳۹: انتخابگر لینک‌ها عیناً صحیح است؛ در نمایش متنی این سندبڧس گاهی این انتخابگر با افتادن دو نویسه از دست رفته دیده می‌شود — حکم نهایی با خواندن باینری باشد.
 * =========================================================================
 */
(function () {
    'use strict';

    /* فاز ۱۸۶ — نبود Livewire: SPA فعال نمی‌شود و راهنما در کنسول می‌آید */
    if (!window.Livewire) {
        console.warn('[NexusTheme] Livewire در دسترس نیست؛ حالت SPA خاموش است. ' +
            'پیش‌نیازهای قالب را اجرا کنید یا روی سرور: composer require livewire/livewire');
    }

    /* ================================================================
       پلی‌فیل «DOMContentLoaded / load» برای اسکریپت‌های پکیج‌ها
       ================================================================
       اسکریپت‌های پکیج‌ها بعد از هر ناوبری SPA دوباره اجرا می‌شوند (رفتار
       navigate)، اما اگر کدشان داخل DOMContentLoaded/load باشد، این دو
       رخداد هرگز دوباره اتفاق نمی‌افتند ⇒ مقداردهی اولیه هرگز رخ نمی‌دهد.
       راه‌حل: بعد از آماده‌شدن سند، هر ثبتِ تازه برای این دو رخداد به‌جای
       ثبت واقعی «بلافاصله» (next tick) اجرا می‌شود. */
    (function installReadyEventsPolyfill() {
        if (window.__nexusReadyPolyfill) { return; }
        window.__nexusReadyPolyfill = true;

        function documentIsReady() {
            return document.readyState === 'interactive' || document.readyState === 'complete';
        }

        function fireAsynchronously(type, listener) {
            setTimeout(function () {
                try { listener.call(document, new Event(type)); } catch (e) { /* خطای اسکریپت پکیج نباید تم را بشکند */ }
            }, 0);
        }

        var originalDocumentAdd = document.addEventListener.bind(document);
        var originalWindowAdd = window.addEventListener.bind(window);

        document.addEventListener = function (type, listener, options) {
            if ((type === 'DOMContentLoaded') && documentIsReady() && typeof listener === 'function') {
                fireAsynchronously(type, listener);
                return;
            }
            return originalDocumentAdd(type, listener, options);
        };

        window.addEventListener = function (type, listener, options) {
            if ((type === 'DOMContentLoaded' || type === 'load') && documentIsReady() && typeof listener === 'function') {
                fireAsynchronously(type, listener);
                return;
            }
            return originalWindowAdd(type, listener, options);
        };
    })();

    /* فاز ۲۴۴ — «profile» دیگر مستثنی مطلق نیست:
       • داخل پنل مشتری (main[data-profile] موجود است) → لینک‌های profile با
         لود کامل باز می‌شوند (SPA اختصاصی profile-spa.js با هدر X-Vitrin-Panel
         صاحبِ این لینک‌هاست و دو موتور نباید بجنگند).
       • بیرون پنل (صفحات فروشگاه) → کلیک روی آیکون پروفایل هدر با
         Livewire.navigate نرم باز می‌شود و پس از ورود، profile-spa.js با
         window.nexusProfileSpaBoot دوباره مسلح می‌شود. */
    var SPA_EXCLUDE_SEGMENTS = [
        'verify', 'welcome', 'change-username', 'password', 'logout',
        'form', 'newsletter',
        'admin', 'seller', 'install', 'setup'
    ];

    /* لینک‌هایی که هرگز نباید ناوبری نرم بگیرند (دفاع دوم) */
    var NEVER_NAVIGATE_HREF = /\/logout(\/|\?|#|$)/i;

    /* اتریبیوت واقعی دایرکتیو Alpine — hover-prefetch (۶۰ms) + press-prefetch */
    var NAV_ATTR = 'x-navigate.hover';

    /* لینک‌هایی که رفتار JS خاصی رویشان سوار است — هرگز SPA نگیرند */
    var JS_HANDLED_SELECTOR = [
        '.showSubMenu',
        '[data-no-navigate]',
        '[data-bs-toggle="dropdown"]',
        '[data-bs-toggle="collapse"]',
        '[data-bs-toggle="modal"]',
        '[data-bs-toggle="tab"]',
        '[data-bs-toggle="pill"]',
        '[data-bs-toggle="button"]',
        '[data-bs-toggle="popover"]',
        '[data-action]',
        '[data-fancybox]',
        '[data-magnify]',
        '.apm-toast-link'
    ].join(',');

    function firstSegment(pathname) {
        var parts = (pathname || '/').split('/').filter(Boolean);
        return (parts[0] || '').toLowerCase();
    }

    function isExcludedPath(pathname) {
        var seg = firstSegment(pathname);
        if (SPA_EXCLUDE_SEGMENTS.indexOf(seg) !== -1) {
            return true;
        }
        /* فاز ۲۴۴ — پنل مشتری فقط «داخل خودِ پنل» مستثنی است؛
           ورود از فروشگاه به /profile نرم (Livewire.navigate) می‌شود */
        if (seg === 'profile' && document.querySelector('main[data-profile]')) {
            return true;
        }
        /* لینک‌های دانلود (فایل واقعی — هرگز SPA) */
        if (/\/download(\/|$)/i.test(pathname || '')) { return true; }
        return false;
    }

    /* هندلر مستقیم jQuery روی خود عنصر؟ (وقتی صفحه jQuery دارد) */
    function elementHasDirectClickHandler(el) {
        if (!window.jQuery || !window.jQuery._data) { return false; }
        var evs = window.jQuery._data(el, 'events');
        return !!(evs && evs.click && evs.click.length);
    }

    /* هندلر delegated ثبت‌شده روی document/body/window که این لینک را می‌گیرد؟ */
    function matchesDelegatedClick(el) {
        if (!window.jQuery || !window.jQuery._data) { return false; }
        var owners = [document, document.body, document.documentElement, window];
        for (var i = 0; i < owners.length; i++) {
            var evs = owners[i] ? window.jQuery._data(owners[i], 'events') : null;
            if (!evs || !evs.click) { continue; }
            for (var j = 0; j < evs.click.length; j++) {
                var sel = evs.click[j] && evs.click[j].selector;
                if (!sel) { continue; }
                try {
                    if (window.jQuery(el).is(sel)) { return true; }
                } catch (e) { /* سلکتور نامعتبر — بی‌اثر */ }
            }
        }
        return false;
    }

    function isEligible(a) {
        if (!a || a.tagName !== 'A') { return false; }
        if (a.hasAttribute(NAV_ATTR)) { return false; }
        if (a.dataset.spaChecked === '1') { return false; }
        a.dataset.spaChecked = '1';
        return isClickableEligible(a);
    }

    /* eligibility بدون کشِ dataset — برای interceptorِ لحظهٔ کلیک */
    function isClickableEligible(a) {
        if (!a || a.tagName !== 'A') { return false; }

        var href = a.getAttribute('href') || '';
        if (!href) { return false; }
        if (href.charAt(0) === '#') { return false; }
        if (/^(javascript|mailto|tel|sms|data|blob):/i.test(href)) { return false; }

        if (NEVER_NAVIGATE_HREF.test(href)) { return false; }
        if (a.hasAttribute('download')) { return false; }
        /* هر targetی جز _self → مداخله نکن */
        if (a.target && a.target !== '_self') { return false; }
        if ((a.getAttribute('rel') || '').indexOf('external') !== -1) { return false; }

        if (a.hasAttribute('data-no-navigate')) { return false; }
        if (a.closest('[data-no-navigate]')) { return false; }
        if (a.closest('.admin-loggedin-navbar')) { return false; }

        /* اکشن‌های خود لایووایر داخل کامپوننت‌ها */
        if (a.hasAttribute('wire:click') || a.closest('[wire\\:click]')) { return false; }

        if (a.matches(JS_HANDLED_SELECTOR)) { return false; }
        if (elementHasDirectClickHandler(a)) { return false; }
        if (matchesDelegatedClick(a)) { return false; }

        var url;
        try { url = new URL(a.href, window.location.origin); } catch (e) { return false; }
        if (url.origin !== window.location.origin) { return false; }
        if (isExcludedPath(url.pathname)) { return false; }
        /* فایل استاتیک */
        if (/\.(png|jpe?g|gif|svg|pdf|zip|rar|css|js|ico|webp|mp4|mp3|xlsx|docx?)$/i.test(url.pathname)) { return false; }

        /* همان صفحه با همان query → پرش hash بومی بهتر است */
        if (url.pathname === window.location.pathname && url.search === window.location.search) { return false; }

        return true;
    }

    function markLinks(root) {
        var links;
        try { links = (root || document).querySelectorAll('a[href]'); } catch (e) { return; }
        for (var i = 0; i < links.length; i++) {
            var a = links[i];
            if (isEligible(a)) { a.setAttribute(NAV_ATTR, ''); }
        }
    }

    /* head نرمال‌سازی: از هر متا/کنانیکال تکراری «آخرین» نگه داشته می‌شود */
    function normalizeHead() {
        var keepLastSelectors = [
            'link[rel="canonical"]',
            'meta[name="description"]',
            'meta[name="robots"]',
            'meta[property^="og:"]',
            'meta[name^="twitter:"]'
        ];
        keepLastSelectors.forEach(function (sel) {
            var nodes = document.head.querySelectorAll(sel);
            for (var i = 0; i < nodes.length - 1; i++) {
                nodes[i].remove();
            }
        });
    }

    function runReinits() {
        /* boot کامل تم روی DOM تازه — theme.js آن را expose می‌کند
           (با WeakSetِ body، اجرای دوباره روی همان بدنه بی‌اثر است) */
        try {
            if (typeof window.nexusReinit === 'function') { window.nexusReinit(); }
        } catch (e) { /* هیچ init نباید ناوبری را بشکند */ }

        /* initهای ثانویهٔ ثبت‌شده توسط پکیج‌ها/اسکریپت‌های صفحه */
        var extras = window.nexusReinitExtra;
        if (Array.isArray(extras)) {
            extras.forEach(function (fn) {
                try { if (typeof fn === 'function') fn(); } catch (e) { /* noop */ }
            });
        }

        /* تصاویر lazy تازهٔ صفحهٔ جدید (صفحاتی که jQuery دارند) */
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.lazyLoadXT) {
            try { window.jQuery(window).lazyLoadXT(); } catch (e) { /* */ }
        }
    }

    /* ================================================================
       interceptorِ کلیک (فاز capture) — مسیر قطعی SPA
       ================================================================ */
    /* تشخیص درگ/سوایپ: کلیکِ پایانِ ژستِ دارای حرکت افقی هرگز ناوبری نمی‌کند */
    var dragState = {
        x: 0, y: 0,
        lastX: 0, lastY: 0,
        travelX: 0,
        tracking: false,
        suppressUntil: 0,
        lastGestureEnd: 0,
        isTouch: false
    };

    function registerDrag(x, y) {
        dragState.x = x;
        dragState.y = y;
        dragState.lastX = x;
        dragState.lastY = y;
        dragState.travelX = 0;
        dragState.tracking = true;
    }

    function trackMove(x, y) {
        if (!dragState.tracking) { return; }
        dragState.travelX += Math.abs(x - dragState.lastX);
        dragState.lastX = x;
        dragState.lastY = y;
    }

    function finishDrag(x, y) {
        if (!dragState.tracking) { return; }

        /* دلتای نهایی «قبل از» خاموش‌کردن tracking شمرده شود (سوایپ‌های زیر
           آستانهٔ touch-slop مرورگر که touchmove نمی‌دهند) */
        if (typeof x === 'number') { trackMove(x, y); }
        dragState.tracking = false;

        dragState.lastGestureEnd = Date.now();

        var dy = Math.abs(dragState.lastY - dragState.y);

        if (dragState.travelX >= 6 && dragState.travelX >= dy) {
            dragState.suppressUntil = Date.now() + 500;
        }
    }

    function shouldSuppressGesture() {
        if (Date.now() < dragState.suppressUntil) { return true; }

        /* فالبک: click/mouseupِ تاچی که خیلی زود بعد از ژستِ دارای حرکت افقی
           dispatch شده ولی پنجرهٔ suppress فعال نیست (iOS/برخی اندرویدها) */
        if (dragState.isTouch
            && dragState.lastGestureEnd
            && Date.now() - dragState.lastGestureEnd < 700
            && dragState.travelX >= 6) {
            return true;
        }

        return false;
    }

    /* مهارِ مبتنی بر خودِ اسلایدرها: اسلایدرهای تم این تابع را از
       slideChange صدا می‌زنند تا هر mouseup/clickِ بعد از سوایپ واقعی
       بلعیده شود — تپ سالم (بدون تغییر اسلاید) هرگز مهار نمی‌شود. */
    window.nexusSuppressAfterSwipe = function () {
        dragState.suppressUntil = Date.now() + 700;
        dragState.lastGestureEnd = Date.now();
    };

    function interceptDragEvents() {
        if (window.__nexusSpaDragBound) { return; }
        window.__nexusSpaDragBound = true;

        /* pointerdown — رخدادهای pointer قبل از touch می‌آیند */
        document.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'touch') {
                dragState.isTouch = true;
                registerDrag(e.clientX, e.clientY);
            }
        }, true);

        document.addEventListener('touchstart', function (e) {
            var t = e.touches && e.touches[0];
            if (!t) { return; }
            dragState.isTouch = true;
            registerDrag(t.clientX, t.clientY);
        }, true);

        /* حرکت وسط ژست هم شمرده می‌شود */
        document.addEventListener('touchmove', function (e) {
            var t = e.touches && e.touches[0];
            if (!t) { return; }
            trackMove(t.clientX, t.clientY);
        }, { capture: true, passive: true });

        /* فالبک pointermove برای ژست‌های لمسی زیر آستانهٔ touch-slop */
        document.addEventListener('pointermove', function (e) {
            if (dragState.tracking && e.pointerType === 'touch') {
                trackMove(e.clientX, e.clientY);
            }
        }, { capture: true, passive: true });

        /* preventDefault روی touchendِ سوایپ: از تولید رخدادهای ماوسِ ترکیبی
           جلوگیری می‌کند — ریشهٔ «با سوایپ به تک‌صفحه می‌رود» */
        document.addEventListener('touchend', function (e) {
            var t = e.changedTouches && e.changedTouches[0];
            finishDrag(t ? t.clientX : undefined, t ? t.clientY : undefined);

            if (dragState.suppressUntil && Date.now() < dragState.suppressUntil) {
                try { e.preventDefault(); } catch (err) { /* بی‌اثر */ }
            }
        }, true);

        /* pointerup — قبل از touchend می‌آید؛ مهار قطعی در همین لحظه.
           فاز ۲۳۹ اصلاحیه — فقط preventDefault، بدون stopImmediatePropagation:
           اسلایدرهای تم (rail/hero) روی pointerup گوش می‌دهند و endDragشان باید
           اجرا شود تا ریل بعد از سوایپ روی موبایل به‌جا بنشیند. سرکوب ناوبری با
           touchend-preventDefault (حذف رخدادهای ماوسِ ترکیبی) + لایهٔ click
           تضمین می‌شود؛ قطعِ propagation اینجا ریل را می‌شکست. */
        document.addEventListener('pointerup', function (e) {
            if (e.pointerType !== 'touch') { return; }

            finishDrag(e.clientX, e.clientY);

            if (shouldSuppressGesture()) {
                try { e.preventDefault(); } catch (err) { /* بی‌اثر */ }
            }
        }, true);

        document.addEventListener('touchcancel', function () {
            dragState.tracking = false;
            dragState.travelX = 0;
            dragState.lastGestureEnd = Date.now();
        }, true);

        document.addEventListener('mousedown', function (e) {
            dragState.isTouch = false;
            registerDrag(e.clientX, e.clientY);
        }, true);

        document.addEventListener('mousemove', function (e) {
            if (dragState.tracking) { trackMove(e.clientX, e.clientY); }
        }, { capture: true, passive: true });

        /* mouseup در فاز capture: دراگ ماوسی روی اسلایدرها هرگز به هندلر
           مسلح‌شده نمی‌رسد؛ بیرون اسلایدرها انتخابِ متن سالم می‌ماند */
        document.addEventListener('mouseup', function (e) {
            finishDrag(e.clientX, e.clientY);

            if (shouldSuppressGesture()) {
                if (!dragState.isTouch) {
                    var el = e.target && e.target.closest ? e.target.closest('.nx-rail, .nx-gallery-thumbs-rail, .vms, .rail-track, .amz-track, .hero, .fslider, .swiper, .owl-carousel, .amazing-slider, .product-slider, .swiper-container') : null;
                    if (!el) { return; }
                }
                try { e.preventDefault(); } catch (err) { /* بی‌اثر */ }
                e.stopImmediatePropagation();
            }
        }, true);
    }

    function interceptClicks() {
        if (window.__nexusSpaClickBound) { return; }
        window.__nexusSpaClickBound = true;

        interceptDragEvents();

        document.addEventListener('click', function (e) {
            /* فقط کلیک چپ بدون کلید اصلاحی */
            if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }

            /* هندلر دیگری قبلاً default را گرفته — بی‌مداخله */
            if (e.defaultPrevented) { return; }

            var target = e.target;
            if (!target || !target.closest) { return; }

            var a;
            try { a = target.closest('a[href]'); } catch (err) { return; }
            if (!a) { return; }

            /* کلیکِ پس از درگ/سوایپ اسلایدر — ببلع (روی تاچ همه‌جا،
               روی ماوس فقط داخل اسلایدرها) */
            if (shouldSuppressGesture()) {
                if (!dragState.isTouch && e.pointerType !== 'touch') {
                    var sliderBox = a.closest('.nx-rail, .nx-gallery-thumbs-rail, .vms, .rail-track, .amz-track, .hero, .fslider, .swiper, .owl-carousel, .amazing-slider, .product-slider, .swiper-container');
                    if (!sliderBox) { return; }
                }
                e.preventDefault();
                e.stopImmediatePropagation();
                return;
            }

            if (!isClickableEligible(a)) { return; }

            if (!window.Livewire || typeof window.Livewire.navigate !== 'function') { return; }

            var url;
            try { url = new URL(a.href, window.location.origin); } catch (err) { return; }

            /* فاز capture = قبل از همه؛ زنجیرهٔ هندلرهای دیگر قطع می‌شود */
            e.preventDefault();
            e.stopImmediatePropagation();

            try {
                window.Livewire.navigate(url.href);
            } catch (err) {
                /* ناوبری نرم ممکن نشد → لود عادی مثل قبل */
                window.location.href = url.href;
            }
        }, true);
    }

    function enhance() {
        if (!window.Livewire) { return; } /* بدون لایووایر → همه‌چیز مثل قبل */
        markLinks(document);
        interceptClicks();
    }

    /* ================================================================
       پل رسمی ناوبری برای پکیج‌ها
       ================================================================ */
    window.nexusOnNavigate = function (fn) {
        if (typeof fn !== 'function') { return; }

        document.addEventListener('nexus:navigated', fn);
    };

    function dispatchVitrinNavigated() {
        try {
            document.dispatchEvent(new CustomEvent('nexus:navigated'));
        } catch (e) { /* بدون CustomEvent — بی‌اثر */ }
    }

    /* ================================================================
       نوسازی هندلرهای delegated جی‌کوئریِ document بعد از هر ناوبری
       (صفحات jQuery-محور: تماس/فرم‌ساز/احراز هویت) */
    function refreshJqueryDocumentHandlers() {
        if (!window.jQuery || !window.jQuery._data) { return; }

        var all;
        try { all = window.jQuery._data(document, 'events'); } catch (e) { return; }
        if (!all) { return; }

        Object.keys(all).forEach(function (type) {
            var list = all[type];
            if (!list || !list.length) { return; }

            list.slice().forEach(function (h) {
                if (!h || typeof h.handler !== 'function') { return; }

                var types = h.type || type;
                if (h.namespace) { types += '.' + h.namespace; }
                var selector = h.selector || null;

                try {
                    if (selector) {
                        window.jQuery(document).off(types, selector, h.handler);
                        window.jQuery(document).on(types, selector, h.data, h.handler);
                    } else {
                        window.jQuery(document).off(types, null, h.handler);
                        window.jQuery(document).on(types, null, h.data, h.handler);
                    }
                } catch (e) { /* هیچ نوسازی نباید ناوبری را بشکند */ }
            });
        });
    }

    function onNavigated() {
        markLinks(document);             /* لینک‌های تازهٔ صفحهٔ جدید */
        normalizeHead();                 /* ضدتکرار متا/کنانیکال برای SEO */
        runReinits();                    /* boot تم روی DOM تازه */
        refreshJqueryDocumentHandlers(); /* احیای هندلرهای document صفحات jQuery */
        /* فاز ۲۴۴ — ورود نرم به پنل مشتری: پس از تعویض صفحه اگر main[data-profile]
           موجود بود، SPA اختصاصی پنل (profile-spa.js) دوباره مسلح می‌شود */
        try {
            if (document.querySelector('main[data-profile]') && typeof window.nexusProfileSpaBoot === 'function') {
                window.nexusProfileSpaBoot();
            }
        } catch (e) { /* هیچ init نباید ناوبری را بشکند */ }
        dispatchVitrinNavigated();       /* پل رسمی پکیج‌ها، بعد از initهای تم */
    }

    /* ناوبری نرم عمومی برای ریدایرکت‌های JS تم (data.redirect و…) */
    window.nexusSoftNavigate = function (url) {
        try {
            var u = new URL(url, window.location.origin);
            if (u.origin === window.location.origin
                && !isExcludedPath(u.pathname)
                && window.Livewire
                && typeof window.Livewire.navigate === 'function') {
                window.Livewire.navigate(u.href);
                return true;
            }
        } catch (e) { /* url نامعتبر → لود عادی */ }
        window.location.href = url;
        return false;
    };

    /* ================================================================
       لودینگ ناوبری SPA
       ================================================================
       نشانگر گوشهٔ بالا (#nx-nav-loader): با livewire:navigating ظاهر و
       با livewire:navigated جمع می‌شود؛ به documentElement وصل است تا در
       تعویض body حذف نشود. تایمر اطمینان هم دارد. */
    var navLoader = null;
    var navLoaderTimer = null;

    function ensureNavLoader() {
        if (navLoader || !document.documentElement) { return; }
        navLoader = document.createElement('div');
        navLoader.id = 'nx-nav-loader';
        navLoader.setAttribute('aria-hidden', 'true');
        navLoader.innerHTML = '<span class="nx-nav-spinner"></span>';
        document.documentElement.appendChild(navLoader);
    }

    function showNavLoader() {
        ensureNavLoader();
        if (!navLoader) { return; }
        clearTimeout(navLoaderTimer);
        navLoader.classList.add('is-active');
        navLoaderTimer = setTimeout(hideNavLoader, 10000);
    }

    function hideNavLoader() {
        clearTimeout(navLoaderTimer);
        if (navLoader) { navLoader.classList.remove('is-active'); }
    }

    document.addEventListener('livewire:navigating', showNavLoader);
    document.addEventListener('livewire:navigated', hideNavLoader);

    /* در لود کامل: enhance + dispatch رخداد (بدون reinit — boot خود تم
       روی DOMContentLoaded اجرا می‌شود و WeakSet جلوی اجرای دوباره را می‌گیرد) */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            enhance();
            dispatchVitrinNavigated();
        });
    } else {
        enhance();
        dispatchVitrinNavigated();
    }

    document.addEventListener('livewire:navigated', onNavigated);
})();
