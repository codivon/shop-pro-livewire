{{-- =====================================================================
     NexusTheme — صفحهٔ ثبت دیدگاه محصول — زبان طراحی قالب NEXSU
     (اسکلت nx-rev-layout + nx-stars + nx-point — همان الگوی مودال ثبت
     دیدگاه صفحهٔ محصول و بخش نظرات product.html قالب مرجع)
     ---------------------------------------------------------------------------
     منطق قدیمی عیناً حفظ شده:
       • فرم #addCommentForm → POST route('front.reviews.store') + @csrf
       • اینپوت مخفی product_id + name="title" + name="body"
       • شش شاخص کیفی قدیمی (کیفیت ساخت / ارزش خرید به نسبت قیمت / نوآوری /
         امکانات و قابلیت‌ها / سهولت استفاده / طراحی و ظاهر) — در فایل قدیمی
         اسلایدرهای bootstrap-slider بدون name بودند و هیچ داده‌ای ارسال
         نمی‌کردند؛ معادل تم همین رفتار را با ستاره‌های تزئینی (بدون
         اینپوت فرم) حفظ می‌کند.
       • شناسه‌های نقاط قوت/ضعف قدیمی: #advantages+#advantage-input و
         #disadvantages+#disadvantage-input با دکمهٔ .js-icon-form-add و
         لیست‌های .js-advantages-list / .js-disadvantages-list — تکه‌ها به‌صورت
         review[advantages][] / review[disadvantages][] ارسال می‌شوند (endpoint قدیمی).
       • متن راهنمای قوانین + لینک برگشت به محصول.
     امتیاز ستاره‌ای name="rating" مثل فرم مرجع تم (مودال ثبت دیدگاه صفحهٔ
     محصول) الزامی است — endpoint قدیمی rating بین ۱ تا ۵ را اجباری می‌داند.
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => 'ثبت دیدگاه — ' . $product->title])

@section('content')
    @php
        $vitCrumbs = [];
        if ($product->category) {
            foreach ($product->category->parents() as $vitParent) {
                $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
            }
        }
        $vitCrumbs[] = ['t' => $product->title, 'u' => route('front.products.show', ['product' => $product])];
        $vitCrumbs[] = ['t' => 'ثبت دیدگاه', 'u' => null];

        /* شش شاخص کیفی قدیمی صفحه (ترتیب و عنوان‌ها عیناً حفظ شده) */
        $vitAbilities = [
            'کیفیت ساخت',
            'ارزش خرید به نسبت قیمت',
            'نوآوری',
            'امکانات و قابلیت ها',
            'سهولت استفاده',
            'طراحی و ظاهر',
        ];
        $vitAbilityTexts = [1 => 'خیلی بد', 2 => 'بد', 3 => 'معمولی', 4 => 'خوب', 5 => 'عالی'];
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-top:16px" data-reveal>
        <div class="nx-container">

            <div class="nx-sec-head">
                <div>
                    <span class="nx-sec-tag">WRITE A REVIEW</span>
                    <h1 class="nx-sec-title" style="font-size:24px">ثبت دیدگاه</h1>
                    <div class="nx-sec-sub">تجربهٔ خود از «{{ $product->title }}» را با دیگران به اشتراک بگذارید</div>
                </div>
                <a class="nx-sec-link" href="{{ route('front.products.show', ['product' => $product]) }}">
                    بازگشت به محصول <svg width="14" height="14"><use href="#i-chev-left"/></svg>
                </a>
            </div>

            <div class="nx-rev-layout mt24">
                {{-- ================= کارت محصول (ریل کنار فرم) ================= --}}
                <aside class="nx-rev-side" aria-label="مشخصات محصول">
                    <div class="nx-card nx-card-pad" style="text-align:center">
                        <a href="{{ route('front.products.show', ['product' => $product]) }}">
                            <img src="{{ $product->image ? nexus_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                                 alt="{{ $product->title }}" loading="lazy" decoding="async"
                                 style="width:100%;max-width:180px;aspect-ratio:1;object-fit:contain;margin-inline:auto;display:block">
                        </a>
                        <div style="font-size:13px;font-weight:800;margin-top:12px;line-height:1.9">
                            <a href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a>
                        </div>
                        @if ($product->title_en)
                            <div class="nx-note" dir="ltr">{{ $product->title_en }}</div>
                        @endif
                        @if ($product->rating)
                            <div class="flex aic g6 mt8" style="justify-content:center">
                                <span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ nexus_fa_num(number_format($product->rating, 1)) }}</span>
                                <span class="nx-note">({{ nexus_fa_num($product->reviews_count) }} نظر)</span>
                            </div>
                        @endif

                        <div class="nx-divider" style="margin-block:14px"></div>

                        <div class="nx-note" style="text-align:start">دیدگاه شما پس از بررسی و تأیید کارشناسان منتشر می‌شود.</div>
                        <div class="nx-note mt8" style="text-align:start">
                            اگر این کالا را از {{ option('info_site_title', 'او پی شاپ') }} خریده باشید، دیدگاه شما با نشان «خریدار» ثبت خواهد شد.
                        </div>
                    </div>
                </aside>

                {{-- ================= فرم ثبت دیدگاه ================= --}}
                <div>
                    <form action="{{ route('front.reviews.store') }}" method="post" id="addCommentForm" class="nx-card nx-card-pad">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری — منطق قدیمی --}}
                        {!! \App\Services\CommentProtection::hiddenFields() !!}
                        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
                            <div class="flex g10">
                                <x-captcha point="comments" />
                            </div>
                        @endif

                        {{-- امتیاز کلی — رادیوهای مخفی + ستاره‌های nx-stars --}}
                        <div class="nx-label">امتیاز شما به این کالا<b style="color:var(--red)">*</b></div>
                        <div class="flex g10 wrap-f mt8">
                            <div class="nx-stars" role="radiogroup" aria-label="امتیاز از ۵">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" id="review-star-input-{{ $i }}" value="{{ $i }}" required>
                                    <label class="review-star" for="review-star-input-{{ $i }}"
                                           data-value="{{ $i }}" data-text="{{ $vitAbilityTexts[$i] }}"
                                           aria-label="{{ nexus_fa_num($i) }} ستاره از ۵">
                                        <svg width="22" height="22" style="fill:currentColor"><use href="#i-star"/></svg>
                                    </label>
                                @endfor
                            </div>
                            <div class="nx-rv-meta" id="review-rating-text"></div>
                        </div>

                        {{-- شش شاخص کیفی — نمایشی (مانند اسلایدرهای قدیمی بدون name) --}}
                        <div class="nx-label mt16">شما چه امتیازی به شاخص‌های این کالا می‌دهید؟</div>
                        <div class="nx-pgrid mt8" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr))">
                            @foreach ($vitAbilities as $vitAbility)
                                <div class="flex aic jbc g8" style="border:1px solid var(--line);border-radius:14px;background:var(--surface-2);padding:10px 12px">
                                    <span style="font-size:12px;font-weight:800">{{ $vitAbility }}</span>
                                    <span class="nx-stars" data-ability role="radiogroup" aria-label="{{ $vitAbility }}">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <button type="button" data-v="{{ $i }}" data-text="{{ $vitAbilityTexts[$i] }}"
                                                    title="{{ $vitAbilityTexts[$i] }}" aria-label="{{ $vitAbilityTexts[$i] }}">
                                                <svg width="16" height="16"><use href="#i-star"/></svg>
                                            </button>
                                        @endfor
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="nx-rv-meta mt8" data-ability-text></div>

                        <div class="nx-label mt16">عنوان نظر شما<b style="color:var(--red)">*</b></div>
                        <input class="nx-input mt8" name="title" type="text" placeholder="عنوان نظر خود را بنویسید" required>

                        {{-- نقاط قوت / نقاط ضعف — شناسه‌های قدیمی حفظ شده --}}
                        <div class="flex g10 wrap-f mt16">
                            <div class="flex g6" id="advantages" style="flex:1;min-width:220px;flex-direction:column;align-items:stretch">
                                <div class="nx-label">نقاط قوت</div>
                                <div class="flex g6 mt8">
                                    <input class="nx-input" type="text" id="advantage-input"
                                           autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                    <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button" aria-label="افزودن"
                                            style="width:44px;flex:none;justify-content:center">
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
                                    <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button" aria-label="افزودن"
                                            style="width:44px;flex:none;justify-content:center">
                                        <svg width="16" height="16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="nx-points-add form-comment-dynamic-labels js-disadvantages-list"></div>
                            </div>
                        </div>

                        <div class="nx-label mt16">متن نظر شما<b style="color:var(--red)">*</b></div>
                        <textarea name="body" class="nx-textarea mt8" rows="5" placeholder="متن خود را بنویسید" required></textarea>

                        <div class="flex aic jbc g8 wrap-f mt16">
                            <span class="nx-note">
                                با «ثبت نظر» موافقت خود را با قوانین انتشار محتوا در {{ option('info_site_title', 'او پی شاپ') }} اعلام می‌کنم.
                            </span>
                            <button type="submit" class="nx-btn nx-btn--primary">
                                <svg width="16" height="16"><use href="#i-send"/></svg> ثبت نظر
                            </button>
                        </div>
                    </form>

                    {{-- راهنمای قوانین — همان متن‌های قدیمی ستون چپ --}}
                    <div class="nx-card nx-card-pad mt16">
                        <div class="flex aic g10">
                            <span style="width:38px;height:38px;border-radius:12px;background:var(--amber-dim);color:var(--amber);display:grid;place-items:center;flex-shrink:0">
                                <svg width="17" height="17"><use href="#i-help"/></svg>
                            </span>
                            <div>
                                <h2 style="font-size:14px;font-weight:900">دیگران را با نوشتن نظرات خود، برای انتخاب این محصول راهنمایی کنید.</h2>
                                <div class="nx-note mt8" style="line-height:2.2">
                                    <p>لطفا پیش از ارسال نظر، خلاصه قوانین زیر را مطالعه کنید:</p>
                                    <p>فارسی بنویسید و از کیبورد فارسی استفاده کنید. بهتر است از فضای خالی (Space) بیش‌ازحدِ معمول، شکلک یا ایموجی استفاده نکنید و از کشیدن حروف یا کلمات با صفحه‌کلید بپرهیزید.</p>
                                    <p>نظرات خود را براساس تجربه و استفاده‌ی عملی و با دقت به نکات فنی ارسال کنید؛ بدون تعصب به محصول خاص، مزایا و معایب را بازگو کنید و بهتر است از ارسال نظرات چندکلمه‌‌ای خودداری کنید.</p>
                                    <p>بهتر است در نظرات خود از تمرکز روی عناصر متغیر مثل قیمت، پرهیز کنید.</p>
                                    <p>به کاربران و سایر اشخاص احترام بگذارید. پیام‌هایی که شامل محتوای توهین‌آمیز و کلمات نامناسب باشند، حذف می‌شوند.</p>
                                    <p>از ارسال لینک‌های سایت‌های دیگر و ارایه‌ی اطلاعات شخصی خودتان مثل شماره تماس، ایمیل و آی‌دی شبکه‌های اجتماعی پرهیز کنید.</p>
                                    <p>با توجه به ساختار بخش نظرات، از پرسیدن سوال یا درخواست راهنمایی در این بخش خودداری کرده و سوالات خود را در بخش «پرسش و پاسخ» مطرح کنید.</p>
                                    <p>هرگونه نقد و نظر در خصوص سایت {{ option('info_site_title', 'او پی شاپ') }}، خدمات و درخواست کالا را با ایمیل
                                        <a class="nx-t-red" style="font-weight:800" href="mailto:{{ option('info_email') }}">{{ option('info_email') }}</a>
                                        یا با شماره‌ی
                                        <a class="nx-t-red" style="font-weight:800" href="tel:{{ option('info_tel') }}">{{ option('info_tel') }}</a>
                                        در میان بگذارید و از نوشتن آن‌ها در بخش نظرات خودداری کنید.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        /* =====================================================================
           لایهٔ فرم ثبت دیدگاه — همان رفتار فرم مرجع تم:
           ۱) متن امتیاز ستاره‌ها  ۲) تکه‌های نقاط قوت/ضعف با hidden input
              review[advantages][] / review[disadvantages][] (endpoint قدیمی)
           ۳) ستاره‌های تزئینی شاخص‌های کیفی (بدون ارسال — مثل اسلایدرهای قدیمی)
           ===================================================================== */
        (function () {
            'use strict';
            var form = document.getElementById('addCommentForm');
            if (!form) return;

            /* متن امتیاز ستاره‌ها */
            var ratingText = document.getElementById('review-rating-text');
            form.querySelectorAll('.nx-stars input[name="rating"]').forEach(function (inp) {
                inp.addEventListener('change', function () {
                    var lbl = form.querySelector('.nx-stars label[for="' + inp.id + '"]');
                    if (ratingText && lbl) ratingText.textContent = lbl.getAttribute('data-text');
                });
            });

            /* نقاط قوت/ضعف — همان هوک‌های js-icon-form-add قدیمی */
            function wirePoints(containerId, inputId, listSel, hiddenName, itemClass) {
                var container = document.getElementById(containerId);
                if (!container) return;
                var input = document.getElementById(inputId);
                var list = form.querySelector(listSel) || container.querySelector(listSel);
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
            form.addEventListener('click', function (e) {
                var rm = e.target.closest('.js-icon-form-remove');
                if (rm) { e.preventDefault(); rm.closest('.nx-point').remove(); }
            });

            /* ستاره‌های تزئینی شاخص‌های کیفی — بدون فیلد فرم (رفتار اسلایدرهای قدیمی) */
            var abilityText = document.querySelector('[data-ability-text]');
            document.querySelectorAll('.nx-stars[data-ability]').forEach(function (grp) {
                var buttons = grp.querySelectorAll('button');
                var title = grp.getAttribute('aria-label') || '';
                buttons.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var v = +b.getAttribute('data-v');
                        buttons.forEach(function (x, j) { x.classList.toggle('sel', j < v); });
                        if (abilityText) {
                            abilityText.textContent = title + ': ' + b.getAttribute('data-text') + ' (' + v + ' از ۵)';
                        }
                    });
                });
            });
        })();
    </script>
@endpush
