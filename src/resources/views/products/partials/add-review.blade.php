{{-- ============================================================
     مودال «ثبت نظر جدید» — زبان طراحی NEXSU (nx-modal)
     ---------------------------------------------------------------------------
     معماری: پوستهٔ مودال به .nx-modal > .nx-modal-panel تبدیل شده؛ باز/بستن
     با data-modal-open="add-product-review-modal" (main.js) و بستن با
     data-overlay-close + Escape + کلیک پس‌زمینه. صفحهٔ میزبان
     (download-product) دکمه‌های بازکردن را با data-modal-open می‌بندد.
     ---------------------------------------------------------------------------
     شناسه‌ها/فیلدهای عیناً حفظ‌شده (سابمیت فرم + پرکردن ویرایش نظر):
       #add-product-review-modal (data-action = front.reviews.show)
       #add-product-review-form (action = front.reviews.store، method=post —
         سابمیت عادی فرم، مثل قدیمی؛ بدون اسکریپت سابمیت تا در صفحات میزبان
         دوبار ثبت نشود)
       name=rating|suggest|title|body / hidden product_id
       #review-star-input-1..5 + label[data-text] / #review-rating-text
       #advantages+#advantage-input / #disadvantages+#disadvantage-input
       js-advantages-list / js-disadvantages-list / js-icon-form-add
     اسکریپت پایین فقط «متن امتیاز ستاره‌ها» و «تکه‌های نقاط قوت/ضعف» را
     می‌بندد (با گارد data-nx-wired).
     ============================================================ --}}
@auth('web')
    <div class="nx-modal review-modal"
         data-action="{{ route('front.reviews.show', ['product' => $product]) }}"
         id="add-product-review-modal" tabindex="-1"
         aria-labelledby="add-product-review-label" aria-hidden="true">
        <div class="nx-modal-panel">
            <div class="nx-modal-head">
                <span id="add-product-review-label">
                    ثبت نظر جدید
                    <small class="nx-note">{{ $product->title }}</small>
                </span>
                <button type="button" class="nx-icon-btn" style="width:38px;height:38px;margin-inline-start:auto" data-overlay-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            <div class="nx-modal-body">
                <form id="add-product-review-form" action="{{ route('front.reviews.store') }}" method="post">
                    {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری --}}
                    {!! \App\Services\CommentProtection::hiddenFields() !!}
                    @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
                        <div class="flex g10">
                            <x-captcha point="comments" />
                        </div>
                    @endif
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    {{-- امتیاز ستاره‌ای — رادیوهای مخفی + ستاره‌های nx-stars --}}
                    <div>
                        <div class="nx-label">امتیاز شما به این کالا<b style="color:var(--red)">*</b></div>
                        {{-- ترتیب نزولی input/label + direction:ltr در CSS —
                             ستارهٔ ۱ سمت راست (RTL) و سلکتور «~» تا ستارهٔ انتخابی پر می‌کند --}}
                        <div class="flex g10 wrap-f mt8">
                            <div class="nx-stars" role="radiogroup" aria-label="امتیاز از ۵">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" id="review-star-input-{{ $i }}"
                                           value="{{ $i }}" required>
                                    <label class="review-star" for="review-star-input-{{ $i }}"
                                           data-value="{{ $i }}" data-text="{{ [1 => 'خیلی بد', 2 => 'بد', 3 => 'معمولی', 4 => 'خوب', 5 => 'عالی'][$i] }}"
                                           aria-label="{{ nexus_fa_num($i) }} ستاره از ۵">
                                        <svg><use href="#i-star"/></svg>
                                    </label>
                                @endfor
                            </div>
                            <div class="nx-rv-meta" id="review-rating-text"></div>
                        </div>
                    </div>

                    @if (auth('web')->user()->hasBoughtProduct($product))
                        {{-- پیشنهاد به دیگران — ساختار و شناسه‌های قدیمی حفظ شده (review-suggest-*) --}}
                        <div>
                            <div class="nx-label">خرید این محصول را به دیگران ...</div>
                            <div class="flex g8 wrap-f mt8">
                                <label class="nx-btn nx-btn--ghost nx-btn--sm" for="review-suggest-yes">
                                    <input type="radio" id="review-suggest-yes" name="suggest" value="yes" style="display:none">
                                    <svg width="14" height="14" style="color:var(--green)"><use href="#i-check"/></svg> پیشنهاد می‌کنم
                                </label>
                                <label class="nx-btn nx-btn--ghost nx-btn--sm" for="review-suggest-not-sure">
                                    <input type="radio" id="review-suggest-not-sure" name="suggest" value="not_sure" style="display:none">
                                    <svg width="14" height="14" style="color:var(--amber)"><use href="#i-help"/></svg> مطمئن نیستم
                                </label>
                                <label class="nx-btn nx-btn--ghost nx-btn--sm" for="review-suggest-no">
                                    <input type="radio" id="review-suggest-no" name="suggest" value="no" style="display:none">
                                    <svg width="14" height="14" style="color:var(--red)"><use href="#i-x"/></svg> پیشنهاد نمی‌کنم
                                </label>
                            </div>
                        </div>
                    @endif

                    <div>
                        <div class="nx-label">عنوان نظر شما (اجباری)<b style="color:var(--red)">*</b></div>
                        <input class="nx-input mt8" name="title" type="text"
                               placeholder="عنوان نظر خود را بنویسید" required>
                    </div>

                    {{-- نقاط قوت/ضعف — ساختار و شناسه‌های قدیمی حفظ شده --}}
                    <div class="flex g10 wrap-f">
                        <div class="flex g6" id="advantages" style="flex:1;min-width:220px;flex-direction:column;align-items:stretch">
                            <div class="nx-label">نقاط قوت</div>
                            <div class="flex g6 mt8">
                                <input class="nx-input" type="text" id="advantage-input"
                                       autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button"
                                        aria-label="افزودن" style="width:44px;flex:none;justify-content:center">
                                    <svg width="16" height="16"><use href="#i-plus"/></svg>
                                </button>
                            </div>
                            <div class="nx-points-add form-comment-dynamic-labels js-advantages-list"></div>
                        </div>
                        <div class="flex g6" id="disadvantages" style="flex:1;min-width:220px;flex-direction:column;align-items:stretch">
                            <div class="nx-label">نقاط ضعف</div>
                            <div class="flex g6 mt8">
                                <input class="nx-input" type="text" id="disadvantage-input"
                                       autocomplete="off" value="" placeholder="یک نقطه ضعف بنویسید">
                                <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button"
                                        aria-label="افزودن" style="width:44px;flex:none;justify-content:center">
                                    <svg width="16" height="16"><use href="#i-plus"/></svg>
                                </button>
                            </div>
                            <div class="nx-points-add form-comment-dynamic-labels js-disadvantages-list"></div>
                        </div>
                    </div>

                    <div>
                        <div class="nx-label">متن نظر شما (اجباری)<b style="color:var(--red)">*</b></div>
                        <textarea name="body" class="nx-textarea mt8" rows="5"
                                  placeholder="متن خود را بنویسید" required></textarea>
                    </div>

                    <button type="submit" class="nx-btn nx-btn--primary">
                        <svg width="16" height="16"><use href="#i-send"/></svg> ثبت نظر
                    </button>
                    <p class="nx-note" style="margin-top:8px">با «ثبت نظر» موافقت خود را با
                        <a target="_blank" class="nx-t-volt">قوانین انتشار محتوا</a>
                        در {{ option('info_site_title', 'او پی شاپ') }} اعلام می‌کنم.
                    </p>
                </form>

                <details class="nx-rv-guide">
                    <summary><svg><use href="#i-help"/></svg> راهنمای ثبت دیدگاه</summary>
                    <div>
                        @if (option('dt_product_reviews_description'))
                            {!! option('dt_product_reviews_description') !!}
                        @else
                            <h3>دیگران را با نوشتن نظرات خود، برای انتخاب این محصول راهنمایی کنید.</h3>
                            <p>لطفا پیش از ارسال نظر، خلاصه قوانین زیر را مطالعه کنید:</p>
                            <p>فارسی بنویسید و از کیبورد فارسی استفاده کنید. بهتر است از فضای خالی (Space)
                                بیش‌ازحدِ معمول، شکلک یا ایموجی استفاده نکنید و از کشیدن حروف یا کلمات با
                                صفحه‌کلید بپرهیزید.</p>
                            <p>نظرات خود را براساس تجربه و استفاده‌ی عملی و با دقت به نکات فنی ارسال کنید؛
                                بدون تعصب به محصول خاص، مزایا و معایب را بازگو کنید و بهتر است از ارسال نظرات
                                چندکلمه‌ای خودداری کنید.</p>
                            <p>بهتر است در نظرات خود از تمرکز روی عناصر متغیر مثل قیمت، پرهیز کنید.</p>
                            <p>به کاربران و سایر اشخاص احترام بگذارید. پیام‌هایی که شامل محتوای توهین‌آمیز و
                                کلمات نامناسب باشند، حذف می‌شوند.</p>
                            <p>از ارسال لینک‌های سایت‌های دیگر و ارایه‌ی اطلاعات شخصی خودتان مثل شماره تماس،
                                ایمیل و آی‌دی شبکه‌های اجتماعی پرهیز کنید.</p>
                            <p>با توجه به ساختار بخش نظرات، از پرسیدن سوال یا درخواست راهنمایی در این بخش
                                خودداری کرده و سوالات خود را در بخش «پرسش و پاسخ» مطرح کنید.</p>
                        @endif
                    </div>
                </details>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            /* سیم‌کشی سبک مودال ثبت دیدگاه (گارد data-nx-wired):
               ۱) متن امتیاز ستاره‌ها  ۲) تکه‌های نقاط قوت/ضعف با hidden input
               review[advantages][] / review[disadvantages][] (endpoint قدیمی).
               سابمیت فرم عادی است (بدون اسکریپت) — مطابق رفتار قدیمی میزبان. */
            (function () {
                var modal = document.getElementById('add-product-review-modal');
                if (!modal || modal.getAttribute('data-nx-wired') === '1') return;
                modal.setAttribute('data-nx-wired', '1');

                /* متن امتیاز ستاره‌ها */
                var ratingText = modal.querySelector('#review-rating-text');
                modal.querySelectorAll('.nx-stars input[name="rating"]').forEach(function (inp) {
                    inp.addEventListener('change', function () {
                        var lbl = modal.querySelector('.nx-stars label[for="' + inp.id + '"]');
                        if (ratingText && lbl) ratingText.textContent = lbl.getAttribute('data-text');
                    });
                });

                /* نقاط قوت/ضعف — هوک‌های js-icon-form-add قدیمی */
                function wirePoints(containerId, inputId, listSel, hiddenName, itemClass) {
                    var container = modal.querySelector('#' + containerId);
                    if (!container) return;
                    var input = modal.querySelector('#' + inputId);
                    var list = modal.querySelector(listSel) || container.querySelector(listSel);
                    var addBtn = container.querySelector('.js-icon-form-add');
                    function addItem() {
                        if (!input || !list) return;
                        if (input.value.trim().length < 1) return;
                        if (list.querySelectorAll('.' + itemClass).length >= 5) return;
                        var chip = document.createElement('span');
                        chip.className = 'nx-point ' + itemClass;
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
                modal.addEventListener('click', function (e) {
                    var rm = e.target.closest('.js-icon-form-remove');
                    if (rm) { e.preventDefault(); rm.closest('.nx-point').remove(); }
                });
            })();
        </script>
    @endpush
@endauth
