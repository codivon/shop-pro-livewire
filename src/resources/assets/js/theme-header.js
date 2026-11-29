/**
 * SaniarTheme — theme-header.js
 * منطق هدر: جستجوی زنده (پنل نتایج) + دکمه جستجو
 * بدون هیچ کد JS داخل فایل‌های بلید.
 */
(function () {
    'use strict';

    function initHeaderSearch() {
        /* =========================================================
           جستجوی لحظه‌ای پیشرفتهٔ سانیار
           - فوکوس روی جستجو → پنل «جستجوهای اخیر + پرطرفدار + بنر»
           - تایپ (۲ کاراکتر به بعد) → نتایج زنده: دسته‌بندی/برند/محصول
           - همه از GET /search/suggest (JSON + کش سمت سرور)
           - جستجوهای اخیر در localStorage مرورگر کاربر
           ========================================================= */
        var suggestUrl = (document.querySelector('meta[name="saniar-suggest"]') || {}).content || '/search/suggest';

        /* ---------- ابزارها ---------- */
        function escapeHtml(text) {
            return String(text == null ? '' : text)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        function getRecent() {
            try {
                var list = JSON.parse(localStorage.getItem('saniarRecentSearches') || '[]');
                return Array.isArray(list) ? list : [];
            } catch (e) {
                return [];
            }
        }

        function pushRecent(term) {
            term = (term || '').trim();
            if (!term) { return; }
            var list = getRecent().filter(function (t) { return t !== term; });
            list.unshift(term);
            /* فاز ۲۰۳ — حداکثر ۵ مورد در «جستجوهای اخیر» */
            try { localStorage.setItem('saniarRecentSearches', JSON.stringify(list.slice(0, 5))); } catch (e) { /* */ }
        }

        /* ---------- رندر ---------- */
        function chip(term, withIcon) {
            return '<button type="button" class="sr2-chip js-sr2-term" data-term="' + escapeHtml(term) + '">' +
                (withIcon ? '<i class="bi bi-arrow-left-right"></i>' : '') +
                '<span>' + escapeHtml(term) + '</span>' +
                '</button>';
        }

        function resultRow(item, icon, withThumb, contextPrefix) {
            var thumb = withThumb
                ? (item.image
                    ? '<span class="sr2-thumb"><img src="' + escapeHtml(item.image) + '" loading="lazy" alt=""></span>'
                    : '<span class="sr2-thumb sr2-thumb-empty"><i class="bi bi-box"></i></span>')
                : '<span class="sr2-row-icon"><i class="bi ' + icon + '"></i></span>';

            return '<a href="' + escapeHtml(item.url) + '" class="sr2-row">' +
                '<span class="sr2-row-main">' + thumb +
                '<span class="sr2-row-title">' + escapeHtml(item.title) + '</span></span>' +
                (item.context ? '<span class="sr2-row-context">' + escapeHtml((contextPrefix || '') + item.context) + '</span>' : '') +
                '</a>';
        }

        /* فاز ۲۰۳ — اسلایدر جستجو (گروه «اسلایدر جستجو»):
           قالب #saniarSearchPromo در هدر رندر شده؛ اینجا محتوای آن به‌صورت
           یک اسلایدر تمام‌عرض «زیر» جستجوهای اخیر و پرطرفدار کلون می‌شود
           (قبلاً ستون کناریِ باریک ۱۹۰px بود و تصویرها ناقص دیده می‌شدند).
           اسلایدر کامل است: چرخش خودکار + دات‌های قابل کلیک + توقف با هاور. */
        var promoTimer = null;
        var PROMO_INTERVAL = 4200;
        function promoSource() {
            return document.getElementById('saniarSearchPromo');
        }
        function promoHtml() {
            var src = promoSource();
            if (!src || !src.children.length) { return ''; }

            var dots = '';
            if (src.children.length > 1) {
                dots = '<div class="sr2-promo-dots">';
                for (var i = 0; i < src.children.length; i++) {
                    dots += '<button type="button" class="sr2-promo-dot' + (i === 0 ? ' is-active' : '') + '" data-index="' + i + '" aria-label="اسلاید ' + (i + 1) + '"></button>';
                }
                dots += '</div>';
            }

            return '<div class="sr2-promo" id="saniarSearchPromoPanel">' +
                '<div class="sr2-promo-track">' + src.innerHTML + '</div>' +
                dots +
                '</div>';
        }
        function promoGo(track, index) {
            var items = track.querySelectorAll('.snr-search-promo-item');
            if (!items.length) { return; }
            if (index < 0) { index = items.length - 1; }
            if (index >= items.length) { index = 0; }
            items.forEach(function (el) { el.classList.remove('is-active'); });
            items[index].classList.add('is-active');

            var box = track.parentNode;
            var dotsWrap = box.querySelector('.sr2-promo-dots');
            if (dotsWrap) {
                dotsWrap.querySelectorAll('.sr2-promo-dot').forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === index);
                });
            }
        }
        function promoActiveIndex(track) {
            var items = track.querySelectorAll('.snr-search-promo-item');
            for (var i = 0; i < items.length; i++) {
                if (items[i].classList.contains('is-active')) { return i; }
            }
            return 0;
        }
        function startPromoRotation(panel) {
            stopPromoRotation();
            var track = panel.querySelector('.sr2-promo-track');
            if (!track || track.children.length < 2) { return; }

            var play = function () {
                stopPromoRotation();
                promoTimer = window.setInterval(function () {
                    promoGo(track, promoActiveIndex(track) + 1);
                }, PROMO_INTERVAL);
            };
            play();

            /* دات‌ها — ناوبری دستی؛ بعد از انتخاب، چرخش از سر گرفته می‌شود */
            var dotsWrap = panel.querySelector('.sr2-promo-dots');
            if (dotsWrap) {
                dotsWrap.addEventListener('click', function (e) {
                    var dot = e.target.closest('.sr2-promo-dot');
                    if (!dot) { return; }
                    e.preventDefault();
                    e.stopPropagation();
                    promoGo(track, parseInt(dot.getAttribute('data-index') || '0', 10));
                    play();
                });
            }

            /* هاور روی اسلایدر → توقف چرخش؛ خروج → ادامه */
            var box = panel.querySelector('.sr2-promo');
            if (box) {
                box.addEventListener('mouseenter', stopPromoRotation);
                box.addEventListener('mouseleave', play);
            }
        }
        function stopPromoRotation() {
            if (promoTimer) { window.clearInterval(promoTimer); promoTimer = null; }
        }

        function renderEmptyState(panel, data) {
            /* فاز ۲۰۳ — جستجوهای اخیر و پرطرفدار: حداکثر ۵ مورد
               (اسلایس سمت کلاینت، حافظهٔ قدیمی localStorage را هم پوشش می‌دهد) */
            var recent = getRecent().slice(0, 5);
            var popular = ((data && data.popular) || []).slice(0, 5);
            var banner = data && data.banner;
            var html = '';
            var hasSection = false;

            if (recent.length) {
                hasSection = true;
                html += '<div class="sr2-section"><div class="sr2-heading">جستجوهای اخیر</div><div class="sr2-chips">';
                recent.forEach(function (t) { html += chip(t, false); });
                html += '</div></div>';
            }

            if (popular.length) {
                hasSection = true;
                html += '<div class="sr2-section"><div class="sr2-heading">جستجوهای پرطرفدار</div><div class="sr2-chips">';
                popular.forEach(function (t) { html += chip(t, true); });
                html += '</div></div>';
            }

            if (banner) {
                hasSection = true;
                /* فاز ۱۷۷ — بنر با تصویر دلخواه مدیر (اگر تصویر تنظیم شده باشد)
                   یا بنر متنی؛ فقط وقتی مدیر در تنظیمات مقدار داده باشد می‌آید */
                var bannerImage = banner.image || '';
                if (bannerImage) {
                    html += '<a href="' + escapeHtml(banner.link || '#') + '" class="sr2-banner sr2-banner-image">' +
                        '<img src="' + escapeHtml(bannerImage) + '" alt="' + escapeHtml(banner.title || '') + '" loading="lazy">' +
                        '</a>';
                } else {
                    html += '<a href="' + escapeHtml(banner.link || '#') + '" class="sr2-banner">' +
                        '<span class="sr2-banner-text">' +
                        '<span class="sr2-banner-title">' + escapeHtml(banner.title || '') + '</span>' +
                        '<span class="sr2-banner-sub">' + escapeHtml(banner.subtitle || '') + '</span>' +
                        '</span>' +
                        '<i class="bi bi-arrow-left"></i>' +
                        '</a>';
                }
            }

            /* فاز ۲۰۳ — اسلایدر جستجو: زیر جستجوهای اخیر و پرطرفدار،
               تمام‌عرض و کامل (چرخش خودکار + دات‌ها). حتی بدون بخش‌ها هم
               نمایش داده می‌شود (تنها محتوای پنلِ خالی همان اسلایدر است). */
            var promo = promoHtml();
            var inner = hasSection ? html : '<div class="sr2-empty">چیزی برای نمایش نیست</div>';
            if (promo) { inner += promo; }

            panel.innerHTML = inner;
            panel.classList.add('open');
            if (promo) { startPromoRotation(panel); } else { stopPromoRotation(); }
        }

        function renderResults(panel, data, q) {
            stopPromoRotation(); /* فاز ۲۰۲ پیوست — در حالت نتایج، چرخش تبلیغ متوقف شود */
            var html = '';
            if (data.categories && data.categories.length) {
                html += '<div class="sr2-section"><div class="sr2-heading">دسته‌بندی‌ها</div>';
                data.categories.forEach(function (item) { html += resultRow(item, 'bi-grid', false, 'در فروشی '); });
                html += '</div>';
            }

            if (data.brands && data.brands.length) {
                html += '<div class="sr2-section"><div class="sr2-heading">برندها</div>';
                data.brands.forEach(function (item) {
                    html += resultRow({ title: item.title, url: item.url, context: 'همه کالاهای برند ' + item.title }, 'bi-award', false, '');
                });
                html += '</div>';
            }

            if (data.products && data.products.length) {
                html += '<div class="sr2-section"><div class="sr2-heading">محصولات</div>';
                data.products.forEach(function (item) { html += resultRow(item, 'bi-box', true, 'در فروشی '); });
                html += '</div>';
            }

            if (data.all) {
                html += '<a href="' + escapeHtml(data.all) + '" class="sr2-row sr2-all">' +
                    '<span class="sr2-row-main"><span class="sr2-row-icon"><i class="bi bi-search"></i></span>' +
                    '<span class="sr2-row-title">مشاهده همهٔ نتایج «' + escapeHtml(q) + '»</span></span>' +
                    '<span class="sr2-row-context"><i class="bi bi-arrow-left"></i></span>' +
                    '</a>';
            }

            panel.innerHTML = html || '<div class="sr2-empty">نتیجه‌ای برای «' + escapeHtml(q) + '» یافت نشد</div>';
            panel.classList.add('open');
        }

        /* فاز ۲۰۳ — حافظهٔ آخرین نتایج هر فرم:
           بعد از بسته‌شدن پنل، با کلیک دوباره روی فیلد، همان نتایجِ
           همان عبارت فوراً (بدون درخواست شبکه) باز می‌شود. */
        var lastResults = null; /* { q: 'عبارت', data: {...} } */

        /* فاز ۲۲۱ — واکشی پیشنهادها به‌صورت مشترک درآمد
           (پنل‌های دسکتاپ + فرم منوی موبایل + مودال جستجوی موبایل) */
        var controller = null;

        /* فاز ۱۸۵ — در صورت خطای شبکه/۵۰۲، یک تلاش مجدد بی‌صدا انجام می‌شود */
        var fetchSuggest = function (term, done, isRetry) {
            if (controller && controller.abort) { controller.abort(); }
            if (window.AbortController) { controller = new AbortController(); }

            fetch(suggestUrl + '?q=' + encodeURIComponent(term), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller ? controller.signal : undefined
            })
                .then(function (res) { return res.ok ? res.json() : Promise.reject(res); })
                .then(done)
                .catch(function () {
                    /* ۵۰۲/خطای شبکه → یک تلاش مجدد (فقط یک‌بار) */
                    if (!isRetry) {
                        window.setTimeout(function () { fetchSuggest(term, done, true); }, 600);
                    }
                });
        };

        /* ---------- اتصال به هر فرم جستجو (دسکتاپ + فرم داخل منوی موبایل) ---------- */
        document.querySelectorAll('.search-form').forEach(function (form) {
            /* فاز ۲۲۱ — نوار جستجوی هدر موبایل پنلِ درجا نمی‌گیرد؛
               لمس آن «مودال جستجوی موبایل» را باز می‌کند (initMobileSearchModal پایین‌تر).
               اگر JS مودال به هر دلیلی اجرا نشود، همین فرم همچنان با Enter
               به‌روش معمول به صفحهٔ نتایج می‌رود (کاهش تدریجی). */
            if (form.classList.contains('snr-mobile-search-form')) { return; }

            var input = form.querySelector('input[name="q"]');
            if (!input || input.dataset.sr2Bound === '1') { return; }
            input.dataset.sr2Bound = '1';

            var panel = document.createElement('div');
            panel.className = 'saniar-search-panel';
            form.appendChild(panel);

            var hidePanel = function () {
                stopPromoRotation();
                panel.classList.remove('open');
                panel.innerHTML = '';
            };

            var timer = null;

            /* فوکوس / کلیک → پنل مناسب با مقدار فعلی فیلد:
               - فیلد خالی یا کمتر از ۲ کاراکتر → اخیر + پرطرفدار + اسلایدر
               - فیلد دارای عبارت جستجو → همان نتایج قبلی فوراً باز می‌شود
                 (فاز ۲۰۳ — قبلاً با عبارت ≥۲ کاراکتر هیچ رخدادی نمی‌شد
                 و پنل دیگر باز نمی‌شد؛ اکنون کشِ lastResults یا واکشی مجدد) */
            var showIdlePanel = function () {
                var q = (input.value || '').trim();

                if (q.length >= 2) {
                    if (lastResults && lastResults.q === q && lastResults.data) {
                        /* همان نتایج قبلی — باز شدن فوری */
                        renderResults(panel, lastResults.data, q);
                    } else {
                        panel.innerHTML = '<div class="sr2-empty"><i class="bi bi-arrow-repeat"></i> در حال جستجو…</div>';
                        panel.classList.add('open');
                        fetchSuggest(q, function (data) {
                            if ((input.value || '').trim() !== q) { return; }
                            lastResults = { q: q, data: data };
                            renderResults(panel, data, q);
                        });
                    }
                    return;
                }

                fetchSuggest('', function (data) {
                    if ((input.value || '').trim().length >= 2) { return; }
                    renderEmptyState(panel, data);
                });
            };

            input.addEventListener('focus', showIdlePanel);
            input.addEventListener('click', showIdlePanel);

            /* تایپ → نتایج زنده
               دیبانس ۳۰۰ میلی‌ثانیه‌ای:
               تا وقتی کاربر در حال تایپ است هیچ درخواستی زده نمی‌شود؛
               جستجو فقط ۳۰۰ms بعد از آخرین کاراکتر اجرا می‌شود و
               پیام «در حال جستجو…» هم فقط پس از همین مکث نمایش داده می‌شود
               (قبلاً با هر بار فشار دادن کلید فوراً نمایش داده می‌شد). */
            var SEARCH_DEBOUNCE = 300;

            input.addEventListener('input', function () {
                window.clearTimeout(timer);
                var q = (input.value || '').trim();

                if (q.length < 2) {
                    timer = window.setTimeout(showIdlePanel, SEARCH_DEBOUNCE);
                    return;
                }

                timer = window.setTimeout(function () {
                    if ((input.value || '').trim() !== q) { return; }

                    panel.innerHTML = '<div class="sr2-empty"><i class="bi bi-arrow-repeat"></i> در حال جستجو…</div>';
                    panel.classList.add('open');

                    fetchSuggest(q, function (data) {
                        if ((input.value || '').trim() !== q) { return; }
                        /* فاز ۲۰۳ — ذخیره برای باز شدن دوبارهٔ همان نتایج */
                        lastResults = { q: q, data: data };
                        renderResults(panel, data, q);
                    });
                }, SEARCH_DEBOUNCE);
            });

            /* کلیک روی چیپ‌ها → جستجوی همان عبارت
               فاز ۱۸۵ — رفع ۴۰۴ چیپ‌های «جستجوهای پرطرفدار/اخیر»:
               مقصد فقط از pathname ساخته می‌شود (نه URL مطلقِ اتریبیوت action).
               اگر میزبان/proxy «action» را با هاست داخلی تولید کرده باشد،
               ناوبری با هاست داخلی به ۴۰۴ می‌رسید؛ اکنون همیشه روی همان
               هاست فعلی به /search می‌رود. */
            var searchPath = (function () {
                try {
                    var a = document.createElement('a');
                    a.href = form.getAttribute('action') || '/search';
                    return a.pathname || '/search';
                } catch (e) { return '/search'; }
            })();

            panel.addEventListener('click', function (e) {
                var chipEl = e.target.closest('.js-sr2-term');
                if (!chipEl) { return; }
                e.preventDefault();
                var term = chipEl.getAttribute('data-term') || '';
                input.value = term;
                pushRecent(term);
                /* فاز ۱۸۸ — جستجو هم بدون رفرش (SPA)؛ مسیرهای مستثنی مثل قبل لود کامل */
                var target = searchPath + '?q=' + encodeURIComponent(term);
                if (window.saniarSoftNavigate) {
                    window.saniarSoftNavigate(target);
                } else {
                    window.location.href = target;
                }
            });

            /* ذخیرهٔ عبارت هنگام جستجو */
            form.addEventListener('submit', function () {
                pushRecent(input.value);
            });

            /* بستن با کلیک بیرون */
            document.addEventListener('click', function (e) {
                if (!form.contains(e.target)) { hidePanel(); }
            });

            /* بستن با Escape */
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { hidePanel(); }
            });
        });

        /* =========================================================
           فاز ۲۲۱ — مودال جستجوی موبایل
           لمس نوار جستجوی هدر در موبایل، به‌جای پنل درجا، یک شیت
           تمام‌عرض از پایین باز می‌کند که «دقیقاً» همان محتوای پنل
           دسکتاپ را دارد: جستجوهای اخیر + پرطرفدار + بنر + اسلایدر
           جستجو، و با تایپ، بعد از مکث، همان نتایج زندهٔ دسکتاپ.
           - فیلد واقعی زیرین فوکوس نمی‌گیرد (کیبورد روی فیلد مودال باز می‌شود)
           - بعد از بستن/ناوبری SPA مودال خودکار بازسازی می‌شود
           - اگر JS اجرا نشود، فرم زیرین به‌روش معمول کار می‌کند
           ========================================================= */
        function initMobileSearchModal() {
            var trigger = document.querySelector('.snr-mobile-search .search-input');
            if (!trigger || trigger.dataset.snrModalBound === '1') { return; }
            trigger.dataset.snrModalBound = '1';

            /* ---------- ساخت مودال (یک‌بار؛ بعد از هر ناوبری در صورت نیاز بازسازی) ---------- */
            var modal = document.getElementById('snrSearchModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'snrSearchModal';
                modal.className = 'snr-search-modal';
                modal.setAttribute('role', 'dialog');
                modal.setAttribute('aria-modal', 'true');
                modal.setAttribute('aria-label', 'جستجو در فروشگاه');
                modal.innerHTML =
                    '<div class="snr-search-modal-backdrop" data-snr-modal-close></div>' +
                    '<div class="snr-search-modal-sheet" role="document">' +
                        '<div class="snr-search-modal-head">' +
                            '<button type="button" class="snr-search-modal-close" data-snr-modal-close aria-label="بستن جستجو"><i class="bi bi-arrow-right"></i></button>' +
                            '<div class="snr-search-modal-field">' +
                                '<i class="bi bi-search snr-search-modal-glass" aria-hidden="true"></i>' +
                                '<input type="text" name="q" class="form-control snr-search-modal-input"' +
                                       ' autocomplete="off" enterkeyhint="search" inputmode="search"' +
                                       ' placeholder="جستجو در همه کالاها ..." aria-label="جستجو در فروشگاه">' +
                                '<button type="button" class="snr-search-modal-clear" data-snr-modal-clear hidden aria-label="پاک کردن عبارت جستجو"><i class="bi bi-x-lg"></i></button>' +
                            '</div>' +
                        '</div>' +
                        '<div class="snr-search-modal-body"></div>' +
                    '</div>';
                document.body.appendChild(modal);
            }

            var sheetInput = modal.querySelector('.snr-search-modal-input');
            var sheetBody = modal.querySelector('.snr-search-modal-body');
            var clearBtn = modal.querySelector('[data-snr-modal-clear]');

            /* مقصد جستجو فقط از pathname (مقاوم در برابر هاست اشتباه — فاز ۱۸۵) */
            var searchPath = '/search';
            try {
                var srcForm = trigger.closest('form') || document.getElementById('search-form');
                var pathHelper = document.createElement('a');
                pathHelper.href = (srcForm && srcForm.getAttribute('action')) || '/search';
                searchPath = pathHelper.pathname || '/search';
            } catch (e) { /* پیش‌فرض /search */ }

            var isOpen = false;
            var modalTimer = null;
            var MODAL_DEBOUNCE = 500; /* جستجو بعد از مکثِ تایپ اجرا می‌شود */

            var loadingHtml = function () {
                return '<div class="sr2-empty"><i class="bi bi-arrow-repeat"></i> در حال جستجو…</div>';
            };

            var goSearch = function (term) {
                term = (term || '').trim();
                if (!term) { return; }
                pushRecent(term);
                closeModal();
                var target = searchPath + '?q=' + encodeURIComponent(term);
                if (window.saniarSoftNavigate) {
                    window.saniarSoftNavigate(target);
                } else {
                    window.location.href = target;
                }
            };

            var closeModal = function () {
                if (!isOpen) { return; }
                isOpen = false;
                modal.classList.remove('open');
                document.documentElement.classList.remove('snr-search-modal-open');
                stopPromoRotation();
                if (sheetInput && typeof sheetInput.blur === 'function') { sheetInput.blur(); }
                /* محتوا بعد از پایان انیمیشن پاک می‌شود تا بسته‌شدن نرم باشد */
                window.setTimeout(function () {
                    if (!isOpen) { sheetBody.innerHTML = ''; }
                }, 280);
            };

            var openModal = function () {
                if (isOpen) {
                    if (sheetInput) { sheetInput.focus(); }
                    return;
                }
                isOpen = true;
                modal.classList.add('open');
                document.documentElement.classList.add('snr-search-modal-open');

                /* حالت اولیه — همان رفتار پنل دسکتاپ:
                   عبارت ≥۲ کاراکتر → همان نتایج (کش) یا واکشی زنده؛
                   خالی → اخیر + پرطرفدار + بنر + اسلایدر */
                var q = (sheetInput.value || '').trim();
                if (q.length >= 2) {
                    if (lastResults && lastResults.q === q && lastResults.data) {
                        renderResults(sheetBody, lastResults.data, q);
                    } else {
                        sheetBody.innerHTML = loadingHtml();
                        fetchSuggest(q, function (data) {
                            if (!isOpen || (sheetInput.value || '').trim() !== q) { return; }
                            lastResults = { q: q, data: data };
                            renderResults(sheetBody, data, q);
                        });
                    }
                } else {
                    sheetBody.innerHTML = loadingHtml();
                    fetchSuggest('', function (data) {
                        if (!isOpen || (sheetInput.value || '').trim().length >= 2) { return; }
                        renderEmptyState(sheetBody, data);
                    });
                }

                /* فوکوس پس از شروع انیمیشن شیت → کیبورد برای فیلد مودال باز می‌شود */
                window.setTimeout(function () {
                    if (isOpen && sheetInput) { sheetInput.focus(); }
                }, 240);
            };

            var fetchIdleBody = function () {
                sheetBody.innerHTML = loadingHtml();
                fetchSuggest('', function (data) {
                    if (!isOpen || (sheetInput.value || '').trim().length >= 2) { return; }
                    renderEmptyState(sheetBody, data);
                });
            };

            /* ---------- باز کردن مودال ---------- */
            /* pointerdown فقط فوکوس/کیبوردِ فیلد زیرین را خنثی می‌کند؛
               خودِ مودال با «کلیک/تپ» باز می‌شود تا اگر کاربر با لمس روی
               نوار خواست صفحه را اسکرول کند، مودال به‌اشتباه باز نشود
               (کلیک پس از لغو pointerdown طبق spec همچنان آتش می‌شود،
               ولی در ژست اسکرول اصلاً آتش نمی‌گیرد).
               در مرورگرهایی که preventDefaultِ pointerdown را برای فوکوس
               نمی‌پذیرند، هندلر «focus» پایین‌تر فیلد را blur می‌کند. */
            trigger.addEventListener('pointerdown', function (e) {
                if (e.button !== undefined && e.button !== 0) { return; }
                e.preventDefault();
            });
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                openModal();
            });
            trigger.addEventListener('focus', function () {
                if (typeof trigger.blur === 'function') { trigger.blur(); }
                openModal();
            });

            /* ---------- بستن: پس‌زمینه / دکمهٔ بازگشت / Escape ---------- */
            modal.addEventListener('click', function (e) {
                if (e.target.closest('[data-snr-modal-close]')) {
                    e.preventDefault();
                    closeModal();
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && isOpen) { closeModal(); }
            });

            /* ---------- پاک کردن عبارت ---------- */
            if (clearBtn) {
                clearBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    sheetInput.value = '';
                    clearBtn.hidden = true;
                    sheetInput.focus();
                    fetchIdleBody();
                });
            }

            /* ---------- جستجوی زنده — بعد از مکث تایپ (شبیه دسکتاپ) ---------- */
            sheetInput.addEventListener('input', function () {
                window.clearTimeout(modalTimer);
                if (clearBtn) { clearBtn.hidden = !(sheetInput.value || '').length; }
                var q = (sheetInput.value || '').trim();

                if (q.length < 2) {
                    modalTimer = window.setTimeout(function () {
                        if (!isOpen) { return; }
                        fetchIdleBody();
                    }, MODAL_DEBOUNCE);
                    return;
                }

                modalTimer = window.setTimeout(function () {
                    if (!isOpen || (sheetInput.value || '').trim() !== q) { return; }

                    sheetBody.innerHTML = loadingHtml();

                    fetchSuggest(q, function (data) {
                        if (!isOpen || (sheetInput.value || '').trim() !== q) { return; }
                        lastResults = { q: q, data: data };
                        renderResults(sheetBody, data, q);
                    });
                }, MODAL_DEBOUNCE);
            });

            /* ---------- Enter (دکمهٔ جستجوی کیبورد موبایل) ---------- */
            sheetInput.addEventListener('keydown', function (e) {
                if (e.key !== 'Enter') { return; }
                e.preventDefault();
                goSearch(sheetInput.value);
            });

            /* ---------- چیپ‌های اخیر/پرطرفدار → جستجوی همان عبارت ---------- */
            sheetBody.addEventListener('click', function (e) {
                var chipEl = e.target.closest('.js-sr2-term');
                if (!chipEl) { return; }
                e.preventDefault();
                goSearch(chipEl.getAttribute('data-term') || '');
            });
        }

        initMobileSearchModal();

        /* ---------- سازگاری با بلوک قدیمی (panel#search-result) ---------- */
        var legacyPanel = document.getElementById('search-result');
        if (legacyPanel) { legacyPanel.remove(); }

        // ---------- دکمه جستجو (اسکریپت قدیمی event را preventDefault می‌کند) ----------
        var desktopForm = document.getElementById('search-form');
        var desktopInput = document.getElementById('search-input');
        var searchBtn = document.getElementById('search-header-btn-search');

        if (searchBtn && desktopForm) {
            searchBtn.addEventListener('click', function (e) {
                e.preventDefault();
                if (desktopInput && (desktopInput.value || '').trim().length > 0) {
                    /* فاز ۱۷۷ — form.submit() رخداد submit را آتش نمی‌زند؛
                       ذخیرهٔ جستجوی اخیر را اینجا دستی انجام می‌دهیم */
                    pushRecent(desktopInput.value);
                    desktopForm.submit();
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeaderSearch);
    } else {
        initHeaderSearch();
    }

    /* فاز ۱۸۵ (SPA) — بعد از هر ناوبری wire:navigate، هدر تازه است؛
       اتصال‌های هدر (جستجو/کلیدها/نوار ادمین) دوباره برقرار می‌شوند */
    (window.saniarReinit = window.saniarReinit || []).push(function () { initHeaderSearch(); });

    /* =========================================================
       فاز ۲۱۸ — هدر موبایل شبیه نمونهٔ دیجی‌کالا:
       • اسکرول به پایین ⇒ نوار جستجوی هدر جمع می‌شود (کلاس snr-search-collapsed
         روی header می‌آید و CSS ارتفاعش را صفر می‌کند)؛ اسکرول به بالا یا
         بازگشت به ابتدای صفحه ⇒ دوباره نمایش داده می‌شود.
       • فوکوس روی فیلد جستجو ⇒ نوار همیشه باز می‌ماند (snr-search-forced)
         تا پنل نتایج زنده بریده نشود.
       • آیتم فعال منوی پایین بر اساس مسیر جاری دقیق‌سازی می‌شود
         (هماهنگ با رندر سمت سرور در layout).
       فاز ۲۲۰ — رفع چشمک‌زدن مداوم نوار جستجو:
       قبلاً مقایسه با «اسکرول فریم قبلی» (±۸px) بود؛ چون جمع‌شدن خود هدر
       ارتفاع صفحه را تغییر می‌دهد و حرکت‌های لرزان/برگشتیِ اواسط اسکرول هم
       علامت‌شان مدام عوض می‌شود، نوار در یک نوسان کوچک مدام باز/جمع می‌شد.
       اکنون منطق هیسترزیس (مثل نمونه‌های مرجع):
         • فاصله از «آخرین نقطهٔ تغییر وضعیت» ملاک است، نه فریم قبلی؛
         • جمع‌شدن فقط بعد از ~۵۰px اسکرول پیوسته به پایین (بالاتر از ۱۶۰px)؛
         • بازشدن فقط بعد از ~۲۸px اسکرول به بالا (یا نزدیکی ابتدای صفحه)؛
         • بین دو آستانه «ناحیهٔ مرده» است و هیچ تغییری نمی‌کند ⇒ دیگر
           هیچ نوسان کوچکی چشمک ایجاد نمی‌کند.
       ========================================================= */
    function initMobileHeaderUX() {
        var header = document.querySelector('header');
        var searchRow = document.querySelector('.snr-mobile-search');

        if (!header) { return; }

        /* بعد از هر ناوبری SPA دوباره باز شود (اسکرول به ابتدای صفحه می‌رود) */
        header.classList.remove('snr-search-collapsed');

        if (searchRow && searchRow.dataset.snrUxBound !== '1') {
            searchRow.dataset.snrUxBound = '1';

            /* فوکوس/کلیک داخل نوار ⇒ جمع نشود */
            searchRow.addEventListener('focusin', function () {
                searchRow.classList.add('snr-search-forced');
                header.classList.remove('snr-search-collapsed');
            });

            searchRow.addEventListener('focusout', function () {
                searchRow.classList.remove('snr-search-forced');
            });
        }

        /* اتصال scroll فقط یک‌بار در عمر صفحه (هدر با SPA تعویض می‌شود ولی window نه) */
        if (!window.__snrHeaderScrollBound) {
            window.__snrHeaderScrollBound = true;

            var COLLAPSE_AFTER = 50;  /* فاصلهٔ رو به پایین از آخرین تغییر وضعیت */
            var EXPAND_AFTER = 28;    /* فاصلهٔ رو به بالا از آخرین تغییر وضعیت */
            var NEAR_TOP = 140;       /* نزدیک ابتدای صفحه همیشه باز */
            var TOGGLE_COOLDOWN = 340; /* فاز ۲۲۱ — قفل کوتاه بعد از هر تغییر وضعیت (میلی‌ثانیه) */
            var lastToggleY = window.pageYOffset || 0;
            /* مقدار اولیه طوری است که اولین ارزیابی هرگز داخل کول‌داون نیفتد */
            var lastToggleAt = -TOGGLE_COOLDOWN;
            var ticking = false;
            var recheckTimer = null;

            var update = function () {
                ticking = false;

                var liveRow = document.querySelector('.snr-mobile-search');
                var liveHeader = document.querySelector('header');

                if (!liveHeader || !liveRow) { return; }

                var y = window.pageYOffset || 0;
                var isMobile = window.matchMedia('(max-width: 991.98px)').matches;
                var forced = liveRow.classList.contains('snr-search-forced');
                var collapsed = liveHeader.classList.contains('snr-search-collapsed');
                var now = (window.performance && performance.now) ? performance.now() : Date.now();

                if (!isMobile) {
                    /* دسکتاپ همیشه باز */
                    if (collapsed) {
                        liveHeader.classList.remove('snr-search-collapsed');
                    }
                    lastToggleY = y;
                    return;
                }

                if (forced) {
                    /* در حال تایپ/فوکوس — وضعیت دست‌نخورده */
                    lastToggleY = y;
                    return;
                }

                /* فاز ۲۲۱ — رفع کامل چشمکِ «ظاهر/مخفی شدن مداوم»:
                   هدر موبایل چسبان (sticky) است؛ جمع‌شدنش ارتفاع محتوای
                   بالای viewport را کم می‌کند و مرورگر (scroll anchoring)
                   برای جلوگیری از پرشِ محتوا، خودش scrollY را جابه‌جا می‌کند.
                   همین جابه‌جایی خودش یک رخداد scroll تازه می‌سازد و در نسخهٔ
                   قبل، بلافاصله شرط بازشدن را فعال می‌کرد ⇒ حلقهٔ بی‌پایانِ
                   جمع‌شدن → بازشدن → جمع‌شدن (چشمک) بدون هیچ اسکرول کاربر.
                   راه‌حل: بعد از هر تغییر وضعیت، تا پایان «کول‌داون» هیچ تصمیم
                   جدیدی گرفته نمی‌شود و نقطهٔ مرجع (lastToggleY) روی y واقعیِ
                   «بعد از جابه‌جاییِ مرورگر» قفل می‌ماند ⇒ حلقه قطع می‌شود.
                   اگر باگ در مرورگرهایی بدون scroll anchoring هم دیده می‌شد،
                   همین قفل نوسانِ فنری (rubber-band) را هم خنثی می‌کند. */
                if (now - lastToggleAt < TOGGLE_COOLDOWN) {
                    lastToggleY = y;
                    /* ارزیابی نهایی پس از پایان کول‌داون — تا حالت‌های معلق
                       (مثل بازشدنِ نزدیک ابتدای صفحه که کاربر توقف کرده)
                       بدون نیاز به اسکرول بعدی هم اعمال شوند */
                    if (!recheckTimer) {
                        recheckTimer = window.setTimeout(function () {
                            recheckTimer = null;
                            if (!ticking) {
                                ticking = true;
                                window.requestAnimationFrame(update);
                            }
                        }, TOGGLE_COOLDOWN);
                    }
                    return;
                }

                if (!collapsed) {
                    /* باز است؛ فقط جمع‌شدنِ یک‌طرفه و «پیوسته» */
                    if (y > NEAR_TOP && (y - lastToggleY) >= COLLAPSE_AFTER) {
                        liveHeader.classList.add('snr-search-collapsed');
                        lastToggleY = y;
                        lastToggleAt = now;
                    } else if (y <= NEAR_TOP) {
                        /* نزدیک ابتدا — نقطهٔ مرجع همان‌جا قفل می‌شود */
                        lastToggleY = y;
                    }
                } else {
                    /* جمع است؛ فقط بازشدنِ یک‌طرفه و «پیوسته» */
                    if (y <= NEAR_TOP || (lastToggleY - y) >= EXPAND_AFTER) {
                        liveHeader.classList.remove('snr-search-collapsed');
                        lastToggleY = y;
                        lastToggleAt = now;
                    }
                }
            };

            window.addEventListener('scroll', function () {
                if (ticking) { return; }
                ticking = true;
                window.requestAnimationFrame(update);
            }, { passive: true });
        }
    }

    function initBottomNavActive() {
        var nav = document.querySelector('.snr-bottom-nav');

        if (!nav) { return; }

        var normalize = function (p) {
            p = (p || '/').replace(/\/+$/, '');
            return p === '' ? '/' : p;
        };

        var path = normalize(window.location.pathname);

        nav.querySelectorAll('.item').forEach(function (item) {
            /* فاز ۲۱۹ — رفع باگ «سبد خریدِ فعال در همهٔ صفحات»:
               لینک سبد شِماره‌ای است (#offcanvasCart) و new URL آن به
               pathname صفحهٔ جاری Resolve می‌شد ⇒ target === path ⇒ سبد
               در همهٔ صفحات active می‌شد.
               اکنون: لینک‌های شِماره‌ای و تریگرهای بوت‌استرپ اصلاً ملاک
               فعال‌سازی نیستند و الگوی فعال‌شدن هر آیتم از data-snr-active
               خوانده می‌شود (exact:/ یا prefix:/blog)؛ بدون صفت = هرگز فعال
               نمی‌شود (سبد خرید و ناحیه کاربری). */
            var link = item.querySelector('a[href]');

            if (!link) { return; }

            var href = link.getAttribute('href');

            if (!href || href === '#' || href.charAt(0) === '#') { return; }
            if (link.hasAttribute('data-bs-toggle')) { return; }

            var pattern = item.getAttribute('data-snr-active');

            if (!pattern) {
                item.classList.remove('active');
                return;
            }

            var isActive = false;

            if (pattern.indexOf('exact:') === 0) {
                isActive = path === normalize(pattern.slice(6));
            } else if (pattern.indexOf('prefix:') === 0) {
                var target = normalize(pattern.slice(7));
                isActive = path === target || path.indexOf(target + '/') === 0;
            }

            item.classList.toggle('active', isActive);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initMobileHeaderUX();
            initBottomNavActive();
        });
    } else {
        initMobileHeaderUX();
        initBottomNavActive();
    }

    /* SPA — بعد از هر ناوبری، هدر و منوی پایین تازه‌اند */
    (window.saniarReinit = window.saniarReinit || []).push(function () {
        initMobileHeaderUX();
        initBottomNavActive();
    });

    /* =========================================================
       همگام‌سازی سبد خرید پس از افزودن ای‌جکسی
       بازنویسی: «بروزرسانی درجا»
         مشکل قبلی: جایگزینی کامل گرهٔ offcanvas در حالی که سایدبار باز بود
         ⇒ ماشین‌حالت بوت‌استرپ خراب می‌شد: بک‌دراپ یتیم، قفل‌ماندنِ
         overflow بدنه (مرگ اسکرول در همین صفحه یا صفحهٔ بعد از back/forward)
         و چشمکِ بسته/بازشدن سایدبار.
         الان: خودِ گرهٔ offcanvas زنده می‌ماند و فقط محتوای داخلی‌اش
         عوض می‌شود ⇒ وضعیت باز بودن حفظ می‌شود و هیچ پاک‌سازی دستی
         لازم نیست.
       ========================================================= */
    window.SaniarThemeCartSync = function (cartHtml, explicitCount) {
        /* فاز ۲۱۰ — مقاوم‌سازی همگام‌سازی سبد:
           • شمارندهٔ صریحِ cart_count از پاسخ سرور مقدم است (قبلاً از regex/شمارش
             گره‌ها حدس زده می‌شد و گاهی عدد آیکن هدر به‌روز نمی‌شد).
           • کل تابع در try/catch است تا خرابیِ هر مرحله‌ای، توست و ادامهٔ
             صفحه را نبندد — و شمارنده در بدترین حالت هم با حدسِ قبلی ست شود. */
        if (!cartHtml && typeof explicitCount !== 'number') { return; }

        try {
            var count = 0;
            var parsedCanvas = null;

            /* ۱) همیشه HTML سبد را تجزیه کن تا محتوای سایدبار هم به‌روز شود؛
                  شمارندهٔ صریحِ سرور (فاز ۲۱۰) فقط «عدد» را تعیین می‌کند. */
            if (typeof cartHtml === 'string') {
                var match = cartHtml.match(/data-cart-count="(\d+)"/);
                if (match) { count = parseInt(match[1], 10) || 0; }

                var tpl = document.createElement('template');
                tpl.innerHTML = cartHtml;
                parsedCanvas = tpl.content.querySelector('.cart-canvas') || tpl.content.firstElementChild;
            } else if (cartHtml && cartHtml.getAttribute) {
                count = parseInt(cartHtml.getAttribute('data-cart-count') || '0', 10) || 0;
                parsedCanvas = cartHtml;
            }

            /* ۲) شمارندهٔ صریح پاسخ سرور مقدم است (بدون خطا/NaN) */
            if (typeof explicitCount === 'number' && !isNaN(explicitCount) && explicitCount >= 0) {
                count = explicitCount;
            }

            /* ۳) جایگزین: شمارش آیتم‌های محصول در DOM تازه (آیتم‌های دارای تصویر —
               ردیف فاکتور و باکس «سبد خالی» تصویر ندارند) — فقط وقتی هیچ شمارنده‌ای
               در دسترس نبود */
            if (!count && parsedCanvas && parsedCanvas.querySelector) {
                var fresh = parsedCanvas.querySelector('.cart-canvases');
                if (fresh) {
                    count = fresh.querySelectorAll(':scope > .item .image').length;
                }
            }
            if (count < 0) { count = 0; }

            document.querySelectorAll('.header-cart-counter').forEach(function (el) {
                el.textContent = String(count);
            });

            var live = document.getElementById('offcanvasCart');

            if (live && parsedCanvas) {
                /* مسیر اصلی — بروزرسانی درجا: گرهٔ زنده عوض نمی‌شود،
                   instance بوت‌استرپ و وضعیت باز بودن دست‌نخورده می‌ماند */
                live.setAttribute('data-cart-count', String(count));
                if (parsedCanvas.innerHTML !== undefined) {
                    live.innerHTML = parsedCanvas.innerHTML;
                }
            } else if (parsedCanvas) {
                /* مسیر جایگزین — گرهٔ زنده از بین رفته بود (نباید معمولاً رخ دهد):
                   نسل قدیمیِ بازسازی + بازگشایی */
                var old = document.querySelector('.cart-canvas');
                if (old) {
                    var inst = window.bootstrap && window.bootstrap.Offcanvas && window.bootstrap.Offcanvas.getInstance(old);
                    if (inst) { inst.dispose(); }
                    old.replaceWith(parsedCanvas);
                } else {
                    document.body.appendChild(parsedCanvas);
                }
                if (window.bootstrap && window.bootstrap.Offcanvas) {
                    window.bootstrap.Offcanvas.getOrCreateInstance(parsedCanvas).show();
                }
            }
        } catch (syncError) {
            if (window.console && console.warn) { console.warn('[SaniarTheme] cart sync failed:', syncError); }
        }

        /* گارد دفاعی اسکرول — اگر هیچ offcanvas/مودالی باز نیست ولی بدنه
           قفل مانده (overflow:hidden)، قفل برداشته شود */
        try {
            var anyOpen = document.querySelector('.offcanvas.show, .modal.show');
            if (!anyOpen && !document.body.classList.contains('modal-open')) {
                document.querySelectorAll('.offcanvas-backdrop').forEach(function (node) {
                    node.remove();
                });
                if (document.body.style.overflow === 'hidden') {
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                }
            }
        } catch (guardError) { /* هیچ — گارد اختیاری است */ }
    };

    /* =========================================================
       ۲) دکمهٔ «برگشت به بالا» — مستطیلی، وسط صفحه
       جایگزین پلاگین go-to-top (دایرهٔ گوشهٔ پایین)
       ========================================================= */
    function initBackToTop() {
        var btn = document.getElementById('back-to-top');
        if (!btn || btn.dataset.spaBound === '1') { return; }
        btn.dataset.spaBound = '1';

        var toggle = function () {
            if (window.pageYOffset > 350) {
                btn.classList.add('is-visible');
            } else {
                btn.classList.remove('is-visible');
            }
        };

        window.addEventListener('scroll', toggle, { passive: true });
        toggle();

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* =========================================================
       ۳) کلید روز / شب (دارک مود)
       حالت در localStorage ذخیره می‌شود؛ مقداردهی اولیهٔ
       html[data-theme] در theme-init.js (سربین) انجام می‌شود
       تا صفحه هنگام لود چشمک نزند.
       ========================================================= */
    function initThemeToggle() {
        /* همگام‌سازی وضعیت اولیهٔ aria با تم اعمال‌شده در theme-init.js */
        var initialDark = document.documentElement.getAttribute('data-theme') === 'dark';

        /* همهٔ کلیدها (دسکتاپ + موبایل) با کلاس بایند می‌شوند — نه id یکتا */
        document.querySelectorAll('.theme-toggle-btn').forEach(function (toggle) {
            toggle.setAttribute('aria-pressed', initialDark ? 'true' : 'false');

            if (toggle.dataset.bound === '1') { return; }
            toggle.dataset.bound = '1';
            toggle.addEventListener('click', function () {
                var root = document.documentElement;
                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';

                root.setAttribute('data-theme', next);
                try { localStorage.setItem('saniar-theme', next); } catch (e) { /* حافظه در دسترس نیست */ }

                /* فاز ۱۹۲ — کوکی همگام: بعد از ناوبری SPA اتریبیوت <html> از
                   HTML سرور (که با همین کوکی رندر می‌شود) درست می‌ماند */
                try {
                    document.cookie = 'saniar-theme=' + next +
                        ';path=/;max-age=31536000;SameSite=Lax';
                } catch (e) { /* کوکی در دسترس نیست — localStorage کافی است */ }

                /* همگام‌سازی همهٔ کلیدهای موجود در صفحه */
                document.querySelectorAll('.theme-toggle-btn').forEach(function (btn) {
                    btn.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
                });
            });
        });
    }

    /* =========================================================
       نوار مدیریت بالای سایت (دسترسی سریع ادمین):
       ۱) رفع باگ «منو باز می‌ماند» در تاچ: در صفحه‌های لمسی،
          :hover پس از ضربه باقی می‌ماند. با تاچ روی عنوان، پنل با
          کلاس .touch-open باز/بسته می‌شود و با لمس بیرون بسته می‌شود.
       ۲) blur هنگام خروج موس — برای حالت کلیک/فوکوس.
       ========================================================= */
    function initAdminNavbarFocusFix() {
        var navbar = document.querySelector('.admin-loggedin-navbar');
        if (!navbar || navbar.dataset.focusFixBound === '1') { return; }
        navbar.dataset.focusFixBound = '1';

        var isTouch = window.matchMedia && window.matchMedia('(hover: none)').matches;

        var closeAll = function () {
            navbar.querySelectorAll('.list-item-has-children').forEach(function (li) {
                li.classList.remove('touch-open');
                var link = li.querySelector(':scope > .nav-link');
                if (link && typeof link.blur === 'function') { link.blur(); }
            });
        };

        navbar.querySelectorAll('.list-item-has-children').forEach(function (li) {
            var link = li.querySelector(':scope > .nav-link');

            /* خروج موس از آیتم منودار → فوکوس آزاد شود (دسکتاپ) */
            li.addEventListener('mouseleave', function () {
                if (link && typeof link.blur === 'function') { link.blur(); }
            });

            /* تاچ: ضربهٔ اول باز می‌کند، ضربهٔ دوم می‌بندد */
            if (link && isTouch) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var wasOpen = li.classList.contains('touch-open');
                    closeAll();
                    if (!wasOpen) { li.classList.add('touch-open'); }
                });
            }
        });

        /* کلیک / لمس بیرون نوار → همهٔ پنل‌ها بسته شوند */
        document.addEventListener('click', function (e) {
            if (!navbar.contains(e.target)) { closeAll(); }
        });
        document.addEventListener('touchstart', function (e) {
            if (!navbar.contains(e.target)) { closeAll(); }
        }, { passive: true });

        /* کلید Escape هم پنل‌ها را می‌بندد */
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeAll(); }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initBackToTop();
            initThemeToggle();
            initAdminNavbarFocusFix();
        });
    } else {
        initBackToTop();
        initThemeToggle();
        initAdminNavbarFocusFix();
    }

    /* فاز ۱۸۵ (SPA) — المان‌های این سه سازنده با هر ناوبری عوض می‌شوند */
    (window.saniarReinit = window.saniarReinit || []).push(function () {
        initBackToTop();
        initThemeToggle();
        initAdminNavbarFocusFix();
    });
})();
