@push('styles')
    {{-- استایل مودال ثبت دیدگاه — bootstrap.js در تم ویترین لود نمی‌شود؛
         باز/بستن با شیم صفحهٔ میزبان (کلاس‌های show/shim-show) انجام می‌شود و
         این‌جا فقط حالت بستهٔ اولیه + جزئیات داخلی فرم تعریف شده است --}}
    <style>
        /* حالت بسته — معادل همان کاری که .modal بوت‌استرپ می‌کرد؛
           شیم میزبان هنگام باز کردن با style.display="block" این را بازمی‌گذارد */
        #add-product-review-modal { display: none; }
        #add-product-review-modal .modal-body {
            overflow-y: auto; max-height: calc(92vh - 130px);
            display: flex; flex-direction: column; gap: 10px;
        }

        /* امتیاز ستاره‌ای فرم (شناسه‌های قدیمی حفظ شده) */
        .vit-stars { display: flex; gap: 4px; direction: ltr; }
        .vit-stars input { display: none; }
        .vit-stars label { cursor: pointer; color: #d8d4e0; transition: all .15s; }
        .vit-stars label:hover { transform: scale(1.15); }
        .vit-stars input:checked ~ label .ic { fill: var(--gold); color: var(--gold); }
        .vit-chip-add { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .vit-chip-add .vit-point {
            display: inline-flex; align-items: center; gap: 5px; background: var(--soft);
            border-radius: 999px; padding: 5px 12px; font-size: 11px; font-weight: 800; color: var(--ink);
        }
        .vit-chip-add .vit-point button { border: 0; background: none; color: var(--sub); cursor: pointer; display: grid; place-items: center; }
        .vit-chip-add .vit-point button:hover { color: var(--red); }
        .vit-rv-meta { font-size: 11px; font-weight: 700; color: var(--sub); line-height: 2.1; }
        .vit-rv-guide { border: 1px solid var(--line); border-radius: 14px; background: var(--soft); overflow: hidden; }
        .vit-rv-guide summary { cursor: pointer; padding: 12px 16px; font-size: 12px; font-weight: 800; color: var(--ink); display: flex; align-items: center; gap: 8px; list-style: none; }
        .vit-rv-guide summary::-webkit-details-marker { display: none; }
        .vit-rv-guide > div { padding: 0 16px 14px; font-size: 11.5px; font-weight: 600; color: var(--sub); line-height: 2.2; }
        .vit-rv-guide h3 { font-size: 12.5px; font-weight: 900; color: var(--ink); margin: 0 0 6px; }
        .vit-rv-guide p { margin: 6px 0; }
    </style>
@endpush

{{-- ============================================================
     مودال «ثبت نظر جدید» — تبدیل add-review قدیمی به قالب ویترین
     ---------------------------------------------------------------------------
     معماری: پوستهٔ مودال همان ساختار قدیمی می‌ماند (modal > modal-dialog >
     modal-content > modal-header/modal-body) چون شیم باز/بستن صفحات میزبان
     (download-product و…) روی همین هوک‌ها نوشته شده: بازکردن با کلاس‌های
     show/shim-show و بستن با [data-bs-dismiss="modal"] — پس شناسه‌ها و
     کلاس‌های پوسته عیناً حفظ شده و فقط محتوای داخلی با کلاس‌های ویترین
     (vit-stars / vit-chip-add / .inp / روت‌های قدیمی) بازطراحی شده است.
     ---------------------------------------------------------------------------
     شناسه‌ها/فیلدهای عیناً حفظ‌شده (سابمیت ایجکسی فرم + پرکردن ویرایش نظر):
       #add-product-review-modal (data-action = front.reviews.show)
       #add-product-review-form (action = front.reviews.store، method=post)
       name=rating|suggest|title|body / hidden product_id
       #review-star-input-1..5 + label[data-text] / #review-rating-text
       #advantages+#advantage-input / #disadvantages+#disadvantage-input
       js-advantages-list / js-disadvantages-list / js-icon-form-add
     ============================================================ --}}
@auth('web')
    <div class="modal fade review-modal"
         data-action="{{ route('front.reviews.show', ['product' => $product]) }}"
         id="add-product-review-modal" tabindex="-1"
         aria-labelledby="add-product-review-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="add-product-review-label">
                        ثبت نظر جدید
                        <small>{{ $product->title }}</small>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                </div>
                <div class="modal-body">
                    <form id="add-product-review-form" action="{{ route('front.reviews.store') }}" method="post">
                        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری --}}
                        {!! \App\Services\CommentProtection::hiddenFields() !!}
                        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
                            <div class="row g10">
                                <x-captcha point="comments" />
                            </div>
                        @endif
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- امتیاز ستاره‌ای — رادیوهای مخفی + ستاره‌های پوستی --}}
                        <div>
                            <div class="rv-label">امتیاز شما به این کالا<b class="req">*</b></div>
                            {{-- ترتیب نزولی input/label + direction:ltr در CSS —
                                 ستارهٔ ۱ سمت راست (RTL) و سلکتور «~» تا ستارهٔ انتخابی پر می‌کند --}}
                            <div class="row g10 wrap-f mt4">
                                <div class="vit-stars" role="radiogroup" aria-label="امتیاز از ۵">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="review-star-input-{{ $i }}"
                                               value="{{ $i }}" required>
                                        <label class="review-star" for="review-star-input-{{ $i }}"
                                               data-value="{{ $i }}" data-text="{{ [1 => 'خیلی بد', 2 => 'بد', 3 => 'معمولی', 4 => 'خوب', 5 => 'عالی'][$i] }}"
                                               aria-label="{{ vitrin_fa_num($i) }} ستاره از ۵">
                                            <svg class="ic ic22"><use href="#i-star"/></svg>
                                        </label>
                                    @endfor
                                </div>
                                <div class="vit-rv-meta" id="review-rating-text"></div>
                            </div>
                        </div>

                        @if (auth('web')->user()->hasBoughtProduct($product))
                            {{-- پیشنهاد به دیگران — ساختار و شناسه‌های قدیمی حفظ شده (review-suggest-*) --}}
                            <div>
                                <div class="rv-label">خرید این محصول را به دیگران ...</div>
                                <div class="row g8 wrap-f mt4">
                                    <label class="btn btn-ghost btn-sm" for="review-suggest-yes">
                                        <input type="radio" id="review-suggest-yes" name="suggest" value="yes" style="display:none">
                                        <svg class="ic ic14 green"><use href="#i-thumbup"/></svg> پیشنهاد می‌کنم
                                    </label>
                                    <label class="btn btn-ghost btn-sm" for="review-suggest-not-sure">
                                        <input type="radio" id="review-suggest-not-sure" name="suggest" value="not_sure" style="display:none">
                                        <svg class="ic ic14 gold"><use href="#i-help"/></svg> مطمئن نیستم
                                    </label>
                                    <label class="btn btn-ghost btn-sm" for="review-suggest-no">
                                        <input type="radio" id="review-suggest-no" name="suggest" value="no" style="display:none">
                                        <svg class="ic ic14 red"><use href="#i-thumbdown"/></svg> پیشنهاد نمی‌کنم
                                    </label>
                                </div>
                            </div>
                        @endif

                        <div>
                            <div class="rv-label">عنوان نظر شما (اجباری)<b class="req">*</b></div>
                            <input class="form-control inp mt4" name="title" type="text"
                                   placeholder="عنوان نظر خود را بنویسید" required>
                        </div>

                        {{-- نقاط قوت/ضعف — ساختار و شناسه‌های قدیمی حفظ شده (هوک main.js/show.js) --}}
                        <div class="row g10 wrap-f">
                            <div class="col g6" id="advantages" style="flex:1;min-width:220px">
                                <div class="rv-label">نقاط قوت</div>
                                <div class="frow g6 mt4">
                                    <input class="form-control inp" type="text" id="advantage-input"
                                           autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                    <button class="btn btn-ghost js-icon-form-add" type="button"
                                            aria-label="افزودن" style="width:44px">
                                        <svg class="ic ic16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-advantages-list"></div>
                            </div>
                            <div class="col g6" id="disadvantages" style="flex:1;min-width:220px">
                                <div class="rv-label">نقاط ضعف</div>
                                <div class="frow g6 mt4">
                                    <input class="form-control inp" type="text" id="disadvantage-input"
                                           autocomplete="off" value="" placeholder="یک نقطه ضعف بنویسید">
                                    <button class="btn btn-ghost js-icon-form-add" type="button"
                                            aria-label="افزودن" style="width:44px">
                                        <svg class="ic ic16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-disadvantages-list"></div>
                            </div>
                        </div>

                        <div>
                            <div class="rv-label">متن نظر شما (اجباری)<b class="req">*</b></div>
                            <textarea name="body" class="form-control inp mt4" rows="5"
                                      placeholder="متن خود را بنویسید" required></textarea>
                        </div>

                        <button type="submit" class="rv-submit ready">
                            <svg class="ic ic16"><use href="#i-send"/></svg> ثبت نظر
                        </button>
                        <p class="rv-note">با «ثبت نظر» موافقت خود را با
                            <a target="_blank">قوانین انتشار محتوا</a>
                            در {{ option('info_site_title', 'او پی شاپ') }} اعلام می‌کنم.
                        </p>
                    </form>

                    <details class="vit-rv-guide">
                        <summary><svg class="ic ic14"><use href="#i-info"/></svg> راهنمای ثبت دیدگاه</summary>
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
    </div>
@endauth
