{{-- =====================================================================
     VITRIN Theme — صفحهٔ ثبت دیدگاه محصول (بازنویسی بر پایهٔ فرم ثبت دیدگاه
     قالب ویترین — همان الگوی rv-modal/minitabs قالب و بخش نظرات product-3.html)
     ---------------------------------------------------------------------------
     منطق قدیمی عیناً حفظ شده:
       • فرم #addCommentForm → POST route('front.reviews.store') + @csrf
       • اینپوت مخفی product_id + name="title" + name="body"
       • شش شاخص کیفی قدیمی (کیفیت ساخت / ارزش خرید به نسبت قیمت / نوآوری /
         امکانات و قابلیت‌ها / سهولت استفاده / طراحی و ظاهر) — در فایل قدیمی
         اسلایدرهای bootstrap-slider بدون name بودند و هیچ داده‌ای ارسال
         نمی‌کردند؛ معادل ویترین همین رفتار را با ستاره‌های تزئینی (بدون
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

@push('styles')
    {{-- استایل‌های فرم دیدگاه — همان‌هایی که صفحهٔ مرجع (show) صفحه‌ای تعریف می‌کند --}}
    <style>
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
    </style>
@endpush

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
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap">

            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-star"/></svg></span>
                    <div>
                        <h1 class="sec-title">ثبت دیدگاه</h1>
                        <div class="sec-sub">تجربهٔ خود از «{{ $product->title }}» را با دیگران به اشتراک بگذارید</div>
                    </div>
                </div>
                <a class="sec-more" href="{{ route('front.products.show', ['product' => $product]) }}">
                    بازگشت به محصول <svg class="ic ic14"><use href="#i-chevl"/></svg>
                </a>
            </div>

            <div class="rev-layout mt14">
                {{-- ================= کارت محصول (ریل کنار فرم) ================= --}}
                <aside class="rev-side" aria-label="مشخصات محصول">
                    <div class="rev-side-in">
                        <a class="card r14 p10 tc" href="{{ route('front.products.show', ['product' => $product]) }}">
                            <img src="{{ $product->image ? vitrin_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                                 alt="{{ $product->title }}" loading="lazy" decoding="async"
                                 style="width:100%;max-width:180px;aspect-ratio:1;object-fit:contain;margin-inline:auto">
                            <div class="fs13 fw8 mt12 clamp2">{{ $product->title }}</div>
                            @if ($product->title_en)
                                <div class="fs11 sub mt4">{{ $product->title_en }}</div>
                            @endif
                            @if ($product->rating)
                                <div class="row g6 mt8" style="justify-content:center">
                                    <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                                    <span class="fs12 fw8">{{ vitrin_fa_num(number_format($product->rating, 1)) }}</span>
                                    <span class="fs11 sub">({{ vitrin_fa_num($product->reviews_count) }} نظر)</span>
                                </div>
                            @endif
                        </a>

                        <hr class="rs-split">

                        <div class="rs-note">دیدگاه شما پس از بررسی و تأیید کارشناسان منتشر می‌شود.</div>
                        <div class="fs11 sub" style="line-height:2">
                            اگر این کالا را از {{ option('info_site_title', 'او پی شاپ') }} خریده باشید، دیدگاه شما با نشان «خریدار» ثبت خواهد شد.
                        </div>
                    </div>
                </aside>

                {{-- ================= فرم ثبت دیدگاه ================= --}}
                <div class="rev-main">
                    <form action="{{ route('front.reviews.store') }}" method="post" id="addCommentForm" class="cm-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری — منطق قدیمی --}}
                        {!! \App\Services\CommentProtection::hiddenFields() !!}
                        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
                            <div class="row g10 mt12">
                                <x-captcha point="comments" />
                            </div>
                        @endif

                        {{-- امتیاز کلی — رادیوهای مخفی + ستاره‌های قالب --}}
                        <div class="rv-label">امتیاز شما به این کالا <span class="red">*</span></div>
                        <div class="vit-stars" role="radiogroup" aria-label="امتیاز از ۵">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="review-star-input-{{ $i }}" value="{{ $i }}" required>
                                <label class="review-star" for="review-star-input-{{ $i }}"
                                       data-value="{{ $i }}" data-text="{{ $vitAbilityTexts[$i] }}"
                                       aria-label="{{ vitrin_fa_num($i) }} ستاره از ۵">
                                    <svg class="ic ic22"><use href="#i-star"/></svg>
                                </label>
                            @endfor
                        </div>
                        <div class="vit-rv-meta" id="review-rating-text"></div>

                        {{-- شش شاخص کیفی — نمایشی (مانند اسلایدرهای قدیمی بدون name) --}}
                        <div class="rv-label mt16">شما چه امتیازی به شاخص‌های این کالا می‌دهید؟</div>
                        <div class="grid gc2 mt8 vit-ability">
                            @foreach ($vitAbilities as $vitAbility)
                                <div class="row between g8 p10" style="border:1px solid var(--line);border-radius:14px;background:var(--card)">
                                    <span class="fs12 fw8">{{ $vitAbility }}</span>
                                    <span class="vit-stars" data-ability role="radiogroup" aria-label="{{ $vitAbility }}">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <button type="button" data-v="{{ $i }}" data-text="{{ $vitAbilityTexts[$i] }}"
                                                    title="{{ $vitAbilityTexts[$i] }}" aria-label="{{ $vitAbilityTexts[$i] }}">
                                                <svg class="ic ic16"><use href="#i-star"/></svg>
                                            </button>
                                        @endfor
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <div class="vit-rv-meta mt6" data-ability-text></div>

                        <div class="rv-label mt16">عنوان نظر شما <span class="red">*</span></div>
                        <input class="inp" name="title" type="text" placeholder="عنوان نظر خود را بنویسید" required>

                        {{-- نقاط قوت / نقاط ضعف — شناسه‌های قدیمی حفظ شده --}}
                        <div class="row g10 wrap-f mt16">
                            <div class="col g6" id="advantages" style="flex:1;min-width:220px">
                                <div class="rv-label">نقاط قوت</div>
                                <div class="row g6">
                                    <input class="inp ui-input-field" type="text" id="advantage-input"
                                           autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                    <button class="btn btn-ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px">
                                        <svg class="ic ic16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-advantages-list"></div>
                            </div>
                            <div class="col g6" id="disadvantages" style="flex:1;min-width:220px">
                                <div class="rv-label">نقاط ضعف</div>
                                <div class="row g6">
                                    <input class="inp ui-input-field" type="text" id="disadvantage-input"
                                           autocomplete="off" value="" placeholder="یک نقطه ضعف بنویسید">
                                    <button class="btn btn-ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px">
                                        <svg class="ic ic16"><use href="#i-plus"/></svg>
                                    </button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-disadvantages-list"></div>
                            </div>
                        </div>

                        <div class="rv-label mt16">متن نظر شما <span class="red">*</span></div>
                        <textarea name="body" class="inp" rows="5" placeholder="متن خود را بنویسید" required></textarea>

                        <div class="row between g8 wrap-f mt16">
                            <span class="fs11 sub">
                                با «ثبت نظر» موافقت خود را با قوانین انتشار محتوا در {{ option('info_site_title', 'او پی شاپ') }} اعلام می‌کنم.
                            </span>
                            <button type="submit" class="btn btn-red">
                                <svg class="ic ic16"><use href="#i-send"/></svg> ثبت نظر
                            </button>
                        </div>
                    </form>

                    {{-- راهنمای قوانین — همان متن‌های قدیمی ستون چپ --}}
                    <div class="card r18 p20 mt16">
                        <div class="row g10">
                            <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-info"/></svg></span>
                            <div>
                                <h2 class="fs14 fw9">دیگران را با نوشتن نظرات خود، برای انتخاب این محصول راهنمایی کنید.</h2>
                                <div class="fs12 sub mt8" style="line-height:2.2">
                                    <p>لطفا پیش از ارسال نظر، خلاصه قوانین زیر را مطالعه کنید:</p>
                                    <p>فارسی بنویسید و از کیبورد فارسی استفاده کنید. بهتر است از فضای خالی (Space) بیش‌ازحدِ معمول، شکلک یا ایموجی استفاده نکنید و از کشیدن حروف یا کلمات با صفحه‌کلید بپرهیزید.</p>
                                    <p>نظرات خود را براساس تجربه و استفاده‌ی عملی و با دقت به نکات فنی ارسال کنید؛ بدون تعصب به محصول خاص، مزایا و معایب را بازگو کنید و بهتر است از ارسال نظرات چندکلمه‌‌ای خودداری کنید.</p>
                                    <p>بهتر است در نظرات خود از تمرکز روی عناصر متغیر مثل قیمت، پرهیز کنید.</p>
                                    <p>به کاربران و سایر اشخاص احترام بگذارید. پیام‌هایی که شامل محتوای توهین‌آمیز و کلمات نامناسب باشند، حذف می‌شوند.</p>
                                    <p>از ارسال لینک‌های سایت‌های دیگر و ارایه‌ی اطلاعات شخصی خودتان مثل شماره تماس، ایمیل و آی‌دی شبکه‌های اجتماعی پرهیز کنید.</p>
                                    <p>با توجه به ساختار بخش نظرات، از پرسیدن سوال یا درخواست راهنمایی در این بخش خودداری کرده و سوالات خود را در بخش «پرسش و پاسخ» مطرح کنید.</p>
                                    <p>هرگونه نقد و نظر در خصوص سایت {{ option('info_site_title', 'او پی شاپ') }}، خدمات و درخواست کالا را با ایمیل
                                        <a class="red fw8" href="mailto:{{ option('info_email') }}">{{ option('info_email') }}</a>
                                        یا با شماره‌ی
                                        <a class="red fw8" href="tel:{{ option('info_tel') }}">{{ option('info_tel') }}</a>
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
            form.querySelectorAll('.vit-stars input[name="rating"]').forEach(function (inp) {
                inp.addEventListener('change', function () {
                    var lbl = form.querySelector('.vit-stars label[for="' + inp.id + '"]');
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
                    chip.className = 'vit-point ' + itemClass;
                    chip.innerHTML = input.value.trim() + ' <button type="button" class="js-icon-form-remove" aria-label="حذف"><svg class="ic ic12"><use href="#i-x"/></svg></button>';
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
                if (rm) { e.preventDefault(); rm.closest('.vit-point').remove(); }
            });

            /* ستاره‌های تزئینی شاخص‌های کیفی — بدون فیلد فرم (رفتار اسلایدرهای قدیمی) */
            var abilityText = document.querySelector('[data-ability-text]');
            document.querySelectorAll('.vit-stars[data-ability]').forEach(function (grp) {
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

    <style>
        /* ستاره‌های تزئینی شاخص‌ها (بدون اینپوت فرم) — هم‌شکل vit-stars */
        .vit-stars[data-ability] { display: flex; gap: 3px; direction: ltr; }
        .vit-stars[data-ability] button { border: 0; background: none; cursor: pointer; color: #d8d4e0; padding: 2px; display: grid; place-items: center; }
        .vit-stars[data-ability] button .ic { fill: currentColor; }
        .vit-stars[data-ability] button:hover { transform: scale(1.15); color: var(--gold); }
        .vit-stars[data-ability] button.sel { color: var(--gold); }
    </style>
@endpush
