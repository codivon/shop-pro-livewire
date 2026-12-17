{{-- ============================================================
    مودال ویرایش دیدگاه کاربر — زبان مودال پنل NEXSU
    (پوستهٔ rv-ov / rv-modal قلاب پنل — بدون بوت‌استرپ/اسلایدر بوت‌استرپ)
    ------------------------------------------------------------
    قدیمی: modal fade بوت‌استرپ + bootstrap-slider + edit-review-modal.js
    منطق قدیمی ۱۰۰٪ حفظ شده (همان قراردادِ هوک‌ها):
      • #edit-product-review-modal — مودال (کلیک روی .add-product-review-modal-btn بازش می‌کند)
      • #add-product-review-form (action = front.reviews.store، method=post)
      • input[name=product_id] از data-productid دکمهٔ ویرایش
      • fetch روی data-url دکمه (route('front.reviews.show') → JSON review)
      • پرکردن: #product_title / input[name=title] / textarea[name=body] /
        rating (رادیوهای مقدار ۱..۵ معادل اسلایدر قدیمی) / suggest (#review-suggest-*)
        / نقاط قوت و ضعف با همان الگوی قدیمی: مقدار در #advantage-input و
        #disadvantage-input سپس trigger روی #advantages/#disadvantages .js-icon-form-add
      • چیپ‌ها: .js-advantage-item / .js-disadvantage-item + input های مخفی
        review[advantages][] / review[disadvantages][] + حذف با .js-icon-form-remove
        (حداکثر ۵ مورد — مثل show.js قدیمی)
      • امتیاز ستاره‌ای با همان id های پارشال add-review: #review-star-input-1..5
      • سابمیت آجاکسی — پاسخ متنی 'success' سپس toast + بستن + رفرش لیست
============================================================ --}}
@if (isset($product) && $product)
    @auth('web')
        <div class="rv-ov" id="edit-product-review-modal" style="display:none" role="dialog" aria-modal="true" aria-label="ویرایش نظر">
            <div class="rv-modal" style="width:min(640px,94vw)">
                <div class="rv-head">
                    <div class="rv-title">ویرایش نظر <span class="text-muted" style="font-size:11px;font-weight:700" id="product_title"></span></div>
                    <button type="button" class="rv-x" data-er-modal-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
                </div>
                <div class="rv-body">
                    <form id="add-product-review-form" action="{{ route('front.reviews.store') }}" method="post">
                        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری — مثل پارشال add-review --}}
                        {!! \App\Services\CommentProtection::hiddenFields() !!}
                        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
                            <div class="flex g10">
                                <x-captcha point="comments" />
                            </div>
                        @endif
                        <input type="hidden" name="product_id" value="">

                        {{-- امتیاز ستاره‌ای — رادیوهای مخفی (معادل اسلایدر قدیمی با همان name=rating) --}}
                        <div>
                            <div class="rv-label">امتیاز شما به این کالا<b class="req">*</b></div>
                            <div class="flex g10 mt8" style="flex-wrap:wrap">
                                <div class="vit-stars" role="radiogroup" aria-label="امتیاز از ۵">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="review-star-input-{{ $i }}"
                                               value="{{ $i }}" required>
                                        <label class="review-star" for="review-star-input-{{ $i }}"
                                               data-value="{{ $i }}" data-text="{{ [1 => 'خیلی بد', 2 => 'بد', 3 => 'معمولی', 4 => 'خوب', 5 => 'عالی'][$i] }}"
                                               aria-label="{{ nexus_fa_num($i) }} ستاره از ۵">
                                            <svg width="22" height="22" style="fill:currentColor"><use href="#i-star"/></svg>
                                        </label>
                                    @endfor
                                </div>
                                <div class="vit-rv-meta" id="edit-review-rating-text"></div>
                            </div>
                        </div>

                        @if (auth('web')->user()->hasBoughtProduct($product))
                            {{-- پیشنهاد به دیگران — همان id های قدیمی (review-suggest-*) --}}
                            <div>
                                <div class="rv-label">خرید این محصول را به دیگران ...</div>
                                <div class="flex g8 mt8" style="flex-wrap:wrap">
                                    <label class="nx-btn nx-btn--ghost nx-btn--sm" for="review-suggest-yes">
                                        <input type="radio" id="review-suggest-yes" name="suggest" value="yes" style="display:none">
                                        <svg width="14" height="14" class="nxu-green"><use href="#i-check"/></svg> پیشنهاد می‌کنم
                                    </label>
                                    <label class="nx-btn nx-btn--ghost nx-btn--sm" for="review-suggest-not-sure">
                                        <input type="radio" id="review-suggest-not-sure" name="suggest" value="not_sure" style="display:none">
                                        <svg width="14" height="14" class="nxu-amber"><use href="#i-help"/></svg> مطمئن نیستم
                                    </label>
                                    <label class="nx-btn nx-btn--ghost nx-btn--sm" for="review-suggest-no">
                                        <input type="radio" id="review-suggest-no" name="suggest" value="no" style="display:none">
                                        <svg width="14" height="14" class="nxu-red"><use href="#i-x"/></svg> پیشنهاد نمی‌کنم
                                    </label>
                                </div>
                            </div>
                        @endif

                        <div class="mt10">
                            <div class="rv-label">عنوان نظر شما (اجباری)<b class="req">*</b></div>
                            <input class="nx-input mt8" name="title" type="text" placeholder="عنوان نظر خود را بنویسید" required>
                        </div>

                        {{-- نقاط قوت/ضعف — همان ساختار و id های قدیمی (هوک show.js/edit-review-modal.js) --}}
                        <div class="flex g10 mt10" style="flex-wrap:wrap">
                            <div style="flex:1;min-width:220px" id="advantages">
                                <div class="rv-label">نقاط قوت</div>
                                <div class="flex g6 mt8">
                                    <input class="nx-input" type="text" id="advantage-input" autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                    <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px;padding:0;flex-shrink:0">
                                        <svg width="16" height="16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-advantages-list"></div>
                            </div>
                            <div style="flex:1;min-width:220px" id="disadvantages">
                                <div class="rv-label">نقاط ضعف</div>
                                <div class="flex g6 mt8">
                                    <input class="nx-input" type="text" id="disadvantage-input" autocomplete="off" value="" placeholder="یک نقطه ضعف بنویسید">
                                    <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px;padding:0;flex-shrink:0">
                                        <svg width="16" height="16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-disadvantages-list"></div>
                            </div>
                        </div>

                        <div class="mt10">
                            <div class="rv-label">متن نظر شما (اجباری)<b class="req">*</b></div>
                            <textarea name="body" class="nx-input mt8" rows="5" placeholder="متن خود را بنویسید" required></textarea>
                        </div>

                        <button type="submit" class="rv-submit ready">
                            <svg width="16" height="16"><use href="#i-send"/></svg> ثبت نظر
                        </button>
                        <p class="rv-note">با «ثبت نظر» موافقت خود را با
                            <a target="_blank">قوانین انتشار محتوا</a>
                            در {{ option('info_site_title', 'او پی شاپ') }} اعلام می‌کنم.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                (function () {
                    'use strict';

                    var ov = document.getElementById('edit-product-review-modal');
                    if (!ov) return;
                    var form = document.getElementById('add-product-review-form');

                    function toast(msg) {
                        if (window.nxToast) { window.nxToast(msg, null); } else { alert(msg); }
                    }
                    function open() {
                        ov.style.display = 'grid';
                        document.documentElement.style.overflow = 'hidden';
                    }
                    function close() {
                        ov.style.display = 'none';
                        document.documentElement.style.overflow = '';
                    }

                    /* ---------- باز/بستن ---------- */
                    ov.addEventListener('click', function (e) {
                        if (e.target === ov || e.target.closest('[data-er-modal-close]')) close();
                    });
                    if (!window.__nxEditReviewEscBound) {
                        window.__nxEditReviewEscBound = true;
                        document.addEventListener('keydown', function (e) {
                            var liveOv = document.getElementById('edit-product-review-modal');
                            if (e.key === 'Escape' && liveOv && liveOv.style.display !== 'none') {
                                liveOv.style.display = 'none';
                                document.documentElement.style.overflow = '';
                            }
                        });
                    }

                    /* ---------- متن امتیاز ستاره‌ها ---------- */
                    var ratingText = document.getElementById('edit-review-rating-text');
                    ov.querySelectorAll('.vit-stars input').forEach(function (inp) {
                        inp.addEventListener('change', function () {
                            var lbl = ov.querySelector('.vit-stars label[for="' + inp.id + '"]');
                            if (ratingText && lbl) ratingText.textContent = lbl.getAttribute('data-text');
                        });
                    });

                    /* ---------- نقاط قوت/ضعف — همان رفتار show.js قدیمی ---------- */
                    function wirePoints(containerId, inputId, listSel, hiddenName, itemClass) {
                        var container = document.getElementById(containerId);
                        if (!container) return;
                        var input = document.getElementById(inputId);
                        var list = ov.querySelector(listSel);
                        var addBtn = container.querySelector('.js-icon-form-add');
                        function addItem() {
                            if (!input || !list) return;
                            if (input.value.trim().length < 1) return;
                            if (list.querySelectorAll('.' + itemClass).length >= 5) return;
                            var chip = document.createElement('span');
                            chip.className = 'vit-point ' + itemClass;
                            chip.innerHTML = input.value.trim() + ' <button type="button" class="js-icon-form-remove" aria-label="حذف"><svg width="12" height="12"><use href="#i-x"/></svg></button>';
                            var hid = document.createElement('input');
                            hid.type = 'hidden';
                            hid.name = hiddenName;
                            hid.value = input.value.trim();
                            chip.appendChild(hid);
                            list.appendChild(chip);
                            input.value = '';
                            input.focus();
                        }
                        if (addBtn) addBtn.addEventListener('click', addItem);
                        if (input) input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); addItem(); } });
                    }
                    wirePoints('advantages', 'advantage-input', '.js-advantages-list', 'review[advantages][]', 'js-advantage-item');
                    wirePoints('disadvantages', 'disadvantage-input', '.js-disadvantages-list', 'review[disadvantages][]', 'js-disadvantage-item');
                    ov.addEventListener('click', function (e) {
                        var rm = e.target.closest('.js-icon-form-remove');
                        if (rm) { e.preventDefault(); rm.closest('.vit-point').remove(); }
                    });

                    /* ---------- هوک دکمه‌های ویرایش — همان رفتار edit-review-modal.js قدیمی:
                       product_id از data-productid + fetch روی data-url و پرکردن فرم.
                       فاز ۵ — فقط یک‌بار روی document ثبت می‌شود (پرچم window) و عناصر
                       در لحظهٔ رخداد از DOM زنده گرفته می‌شوند (سازگاری با SPA پنل) ---------- */
                    if (!window.__nxEditReviewHookBound) {
                        window.__nxEditReviewHookBound = true;
                        document.addEventListener('click', function (e) {
                            var btn = e.target.closest('.add-product-review-modal-btn');
                            if (!btn) return;
                            e.preventDefault();

                            var liveForm = document.getElementById('add-product-review-form');
                            var liveOv = document.getElementById('edit-product-review-modal');
                            if (!liveForm || !liveOv) return;

                            var pid = liveForm.querySelector('input[name="product_id"]');
                            if (pid && btn.getAttribute('data-productid')) pid.value = btn.getAttribute('data-productid');

                            /* حالت اولیهٔ امتیاز — معادل $('input[name=rating]').val(3) قدیمی */
                            if (!liveForm.querySelector('input[name="rating"]:checked')) {
                                var d = liveForm.querySelector('input[name="rating"][value="3"]');
                                if (d) d.checked = true;
                            }

                            /* خالی کردن چیپ‌ها قبل از پرکردن — مثل $('.js-advantages-list').empty() قدیمی */
                            var advList = liveOv.querySelector('.js-advantages-list');
                            var disList = liveOv.querySelector('.js-disadvantages-list');
                            if (advList) advList.innerHTML = '';
                            if (disList) disList.innerHTML = '';

                            liveOv.style.display = 'grid';
                            document.documentElement.style.overflow = 'hidden';

                            fetch(btn.getAttribute('data-url'), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                                .then(function (r) { return r.json(); })
                                .then(function (data) {
                                    var review = data && data.review ? data.review : null;
                                    if (!review) return;
                                    var pt = document.getElementById('product_title');
                                    if (pt && review.product) pt.textContent = review.product.title;
                                    var t = liveForm.querySelector('input[name="title"]');
                                    if (t) t.value = review.title || '';
                                    var b = liveForm.querySelector('textarea[name="body"]');
                                    if (b) b.value = review.body || '';
                                    if (review.rating) {
                                        var rIn = liveForm.querySelector('input[name="rating"][value="' + review.rating + '"]');
                                        if (rIn) { rIn.checked = true; rIn.dispatchEvent(new Event('change')); }
                                    }
                                    if (review.suggest) {
                                        var sIn = liveForm.querySelector('input[name="suggest"][value="' + review.suggest + '"]');
                                        if (sIn) sIn.checked = true;
                                    }
                                    /* نقاط قوت/ضعف — همان الگوی قدیمی: مقدار در input + trigger روی دکمهٔ افزودن */
                                    (review.points || []).forEach(function (p) {
                                        if (p.type === 'positive') {
                                            var ai = document.getElementById('advantage-input');
                                            if (ai) { ai.value = p.text; var ab = document.querySelector('#advantages .js-icon-form-add'); if (ab) ab.click(); }
                                        } else {
                                            var di = document.getElementById('disadvantage-input');
                                            if (di) { di.value = p.text; var db = document.querySelector('#disadvantages .js-icon-form-add'); if (db) db.click(); }
                                        }
                                    });
                                })
                                .catch(function () { /* بدون نظر قبلی — فرم خالی می‌ماند */ });
                        });
                    }

                    /* ---------- سابمیت آجاکسی — endpoint قدیمی front.reviews.store (پاسخ 'success') ---------- */
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var btn = form.querySelector('button[type="submit"]');
                        if (btn) btn.disabled = true;
                        fetch(form.getAttribute('action'), {
                            method: 'POST',
                            body: new FormData(form),
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        })
                            .then(function (r) { return r.text(); })
                            .then(function (txt) {
                                if (String(txt).indexOf('success') !== -1) {
                                    toast('دیدگاه شما ثبت شد و پس از تأیید منتشر می‌شود');
                                    close();
                                    /* فاز ۵ — بدون رفرش: فهرست دیدگاه‌ها با قطعهٔ تازهٔ پنل رندر می‌شود */
                                    setTimeout(function () {
                                        if (window.nexusPanelRefresh) { window.nexusPanelRefresh(); } else { window.location.reload(); }
                                    }, 400);
                                } else {
                                    toast('خطا در ثبت دیدگاه؛ فیلدهای ستاره‌دار را کامل کنید.');
                                    if (btn) btn.disabled = false;
                                }
                            })
                            .catch(function () {
                                toast('خطا در ارتباط با سرور');
                                if (btn) btn.disabled = false;
                            });
                    });
                })();
            </script>
        @endpush
    @endauth
@endif
