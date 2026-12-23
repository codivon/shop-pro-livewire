{{-- =====================================================================
     NexusTheme — صفحهٔ تک‌محصول (بازنویسی کامل به زبان طراحی قالب NEXSU)
     ---------------------------------------------------------------------------
     «رفتار حفظ، ظاهر عوض» — منطق قدیمی ۱۰۰٪ عیناً حفظ شده و فقط مارک‌آپ به
     ساختار NEXSU (nx-*) تبدیل شده است:
       • کنترلر: ProductController@show (product, related_products, attributeGroups,
         similar_products_count, selected_price, show_prices_chart, ProductAbilityScores,
         reviews, Buyerscomments, questions, favorite, seller_variants,
         initialCountStores, firstColorId, get_stores)
       • AJAX: front.products.prices (تعویض تنوع)، front.products.get_stores
         (فروشندگان)، front.products.getComments (مرتب‌سازی دیدگاه‌ها)،
         front.products.getQuestions (مرتب‌سازی پرسش‌ها)، front.products.priceChart
         (نمودار قیمت)، front.cart.store (سبد)، stock-notify (اطلاع از موجودی)،
         front.reviews.show/store/like/dislike، front.product.comments (ثبت پرسش)
       • جزیرهٔ تنوع‌ها: nexus_variants_payload + id=js-product-variants-data
       • علاقه‌مندی: کامپوننت لایووایر nexus-favorites-button با variant="page"
       • گالری: [data-gallery] + .nx-gallery-main + .nx-gallery-thumb + لایت‌باکس
         #nxLightbox (main.js + nx-app.js خودش باز می‌کنند)
       • تب‌های ناوبری: [data-tabs="pdp"] + button[data-tab] (اسکرول + scrollspy)
       • هوک‌های js-* و data-* و شناسه‌ها عیناً حفظ شده‌اند.
     استایل‌ها: assets/css/extra-products.css
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => $product->meta_title ?: $product->title])

@push('meta')
    @include('front::products.partials.product-meta')
@endpush

@section('content')

@if ($product->isDownload())
    {{-- ==========================================================
         محصول دانلودی — همان صفحهٔ مستقل قدیمی (فرم خرید/دانلود/گالری و…)
         با تمام منطق download-product قدیمی حفظ می‌شود.
         ========================================================== --}}
    @include('front::products.partials.download-product', ['product' => $product])

@elseif ($product->isPhysical())

    @php
        /* ---------- breadcrumb ---------- */
        $vitCrumbs = [];
        if ($product->category) {
            foreach ($product->category->parents() as $vitParent) {
                $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
            }
            $vitCrumbs[] = ['t' => $product->category->title, 'u' => route('front.products.category', ['category' => $product->category])];
        }
        $vitCrumbs[] = ['t' => $product->title, 'u' => null];

        /* فروش ویژه با تایمر: نوار «پیشنهاد شگفت‌انگیز» با شمارش معکوس
           (همان محصولِ ویژه‌ای که در ابزارک w03-amazing صفحهٔ اصلی دیده می‌شود؛
           سازوکار همان دو ستون special + special_end_date مدل Product است) */
        $vitSpecialLeft = 0;
        if ($product->isSpecial() && $product->special_end_date) {
            $vitSpecialLeft = (int) now()->diffInSeconds($product->special_end_date, false);
        }
        /* درصد تخفیفِ نوار — اینجا محاسبه می‌شود (قبل از بلوک گالری که
           $vitOffPercent را می‌سازد، چون نوار بالاتر از آن رندر می‌شود) */
        $vitSpecialOff = null;
        if ($selected_price && $selected_price->hasDiscount()) {
            $vitSpecialOff = (int) $selected_price->discount();
        }
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    {{-- نوار پیشنهاد شگفت‌انگیز تک‌محصول:
         شعله + عنوان، جداکنندهٔ عمودی، توضیح تخفیف، و شمارش معکوس روز:ساعت:دقیقه:ثانیه --}}
    @if($vitSpecialLeft > 0)
        <div class="nx-container">
            <div class="nx-amazing-bar" role="status" aria-label="پیشنهاد شگفت‌انگیز با زمان محدود">
                <div class="nx-amz-main">
                    <span class="nx-amz-flame" aria-hidden="true"><svg width="18" height="18"><use href="#i-flame"/></svg></span>
                    <b>پیشنهاد شگفت‌انگیز</b>
                    <span class="nx-amz-sep" aria-hidden="true"></span>
                    <span class="nx-amz-desc">
                        @if($vitSpecialOff && $vitSpecialOff > 0)
                            فقط ٪{{ nexus_fa_num($vitSpecialOff) }} تخفیف ویژه؛ تا پایان زمان باقی‌مانده
                        @else
                            تخفیف ویژه؛ تا پایان زمان باقی‌مانده
                        @endif
                    </span>
                </div>
                <div class="nx-amz-timer" dir="ltr">
                    <div class="cd" data-countdown="{{ $vitSpecialLeft }}">
                        <span class="cd-d">۰۰</span><i>:</i><span class="cd-h">۰۰</span><i>:</i><span class="cd-m">۰۰</span><i>:</i><span class="cd-s">۰۰</span>
                    </div>
                    <svg width="14" height="14" style="color:var(--magenta)" aria-hidden="true"><use href="#i-flame"/></svg>
                </div>
            </div>
        </div>
    @endif

    {{-- نوار شناور موبایل تک‌محصول: دکمهٔ برگشت + عنوان کالا (فقط ≤۱۰۲۴px) --}}
    <div class="nx-pdp-appbar" aria-hidden="false">
        <button type="button" class="nx-icon-btn" style="width:38px;height:38px" onclick="history.back()" aria-label="برگشت">
            <svg width="18" height="18" style="transform:scaleX(-1)"><use href="#i-arrowl"/></svg>
        </button>
        <b>{{ $product->title }}</b>
        <button type="button" class="nx-icon-btn" style="width:38px;height:38px" data-vit-share aria-label="اشتراک‌گذاری">
            <svg width="18" height="18"><use href="#i-share"/></svg>
        </button>
    </div>

    @php
        /* ==========================================================
           گالری — آرایهٔ window.NX_GALLERY (لایت‌باکس main.js/nx-app.js)
           ========================================================== */
        $vitGallerySlides = collect();
        if ($product->image) {
            /* تصویر گالری از خط لولهٔ /img/WebP؛ عکس خام اغلب ۱–۳MB است
               و اولین اسلاید خودِ LCP صفحهٔ محصول است */
            $vitGallerySlides->push(['src' => nexus_img($product->image, 1200, 1200), 'alt' => $product->image_alt ?: $product->title]);
        }
        foreach ($product->gallery()->orderBy('ordering')->get() as $vitGalleryItem) {
            $vitGallerySlides->push([
                'src' => $vitGalleryItem->image ? nexus_img($vitGalleryItem->image, 1200, 1200) : asset('/no-image-product.svg'),
                'alt' => $product->title,
            ]);
        }
        if ($vitGallerySlides->isEmpty()) {
            $vitGallerySlides->push(['src' => asset('/no-image-product.svg'), 'alt' => $product->title]);
        }
        $vitGallery = ['official' => $vitGallerySlides->values()->all(), 'buyers' => []];

        /* ---------- وضعیت خرید ---------- */
        $vitBuyable = $product->addableToCart() && $selected_price;

        $vitSalePrice = null; $vitOldPrice = null; $vitOffPercent = null; $vitStock = 0;
        $vitSellerName = null; $vitSellerUrl = null; $vitSellerLogo = null; $vitWarranty = null;
        $vitAttrNames = collect();
        if ($selected_price) {
            $vitSalePrice = $selected_price->salePrice();
            $vitOldPrice  = $selected_price->hasDiscount() ? $selected_price->regularPrice() : null;
            $vitOffPercent = $selected_price->hasDiscount() ? $selected_price->discount() : null;
            $vitStock = (int) $selected_price->stock;
            $vitAttrNames = collect();
            try { $vitAttrNames = $selected_price->get_attributes()->pluck('name')->filter()->values(); } catch (\Throwable $e) { $vitAttrNames = collect(); }

            if ($selected_price->seller) {
                $vitSellerName = $selected_price->seller->seller_info->business_name;
                $vitSellerLogo = $selected_price->seller->seller_info->logo;
                $vitSellerUrl  = route('front.showSellerStore', $selected_price->seller);
            } else {
                $vitSellerName = option('info_site_title', 'اوپاشاپ');
            }

            /* گارانتی = نام ویژگی‌های غیر-رنگیِ تنوع انتخابی (گروه گارانتی/اندازه/…) */
            $vitColorNames = collect();
            try {
                $vitColorGroupIds = $attributeGroups->where('type', 'color')->pluck('id');
                $vitColorNames = $selected_price->get_attributes()->whereIn('attribute_group_id', $vitColorGroupIds)->pluck('name')->filter()->values();
            } catch (\Throwable $e) { $vitColorNames = collect(); }
            $vitWarranty = $vitAttrNames->diff($vitColorNames)->implode(' ، ');

            /* فاز ۳۰ — مشخصات انتخابیِ نوار خرید چسبانِ موبایل: فقط
               «رنگ / گارانتی / سایر ویژگی‌های انتخابیِ تنوع» با نام گروه‌شان؛
               عنوانِ محصول دیگر در نوار نمایش داده نمی‌شود (درخواست کاربر) */
            $vitStickySpecs = collect();
            try {
                $vitSelAttrs = $selected_price->get_attributes();
                foreach ($attributeGroups as $vitSpecGrp) {
                    $vitGrpNames = $vitSelAttrs->where('attribute_group_id', $vitSpecGrp->id)->pluck('name')->filter()->values();
                    if ($vitGrpNames->isNotEmpty()) {
                        $vitStickySpecs->push($vitSpecGrp->name . ': ' . $vitGrpNames->implode(' ، '));
                    }
                }
            } catch (\Throwable $e) { $vitStickySpecs = collect(); }
        }
        $vitWarranty = $vitWarranty ?: 'ضمانت اصالت و سلامت فیزیکی کالا';
        $vitStickySpecs = $vitStickySpecs ?? collect();

        /* ---------- جزیرهٔ تنوع‌ها یک‌بار و زودتر ساخته می‌شود ----------
           هم JSON تگ جزیره و هم شمارندهٔ «N فروشنده دیگر» باکس خرید از همین
           آرایه تغذیه می‌شوند (یک منبع واحد؛ جلوگیری از محاسبهٔ دوباره). */
        $vitVariantsPayload = nexus_variants_payload($product);
        $vitOtherSellers = 0;
        if ($selected_price) {
            foreach ($vitVariantsPayload as $vitPayloadRow) {
                if (($vitPayloadRow['id'] ?? 0) === (int) $selected_price->id) {
                    $vitOtherSellers = (int) ($vitPayloadRow['others'] ?? 0);
                    break;
                }
            }
        }

        /* ---------- فروشندگان (دیتای واقعی get_stores — همان خمیرِ stores-template قدیمی) ---------- */
        $vitMultiVendor = option('multi_vendor_system_status', 'false') == 'true';
        /* بخش «فروشندگان این کالا» فقط وقتی نمایش داده می‌شود که برای
           تنوعِ انتخابی حداقل ۲ فروشنده (سایت یا فروشندهٔ دیگر) رقابت کنند؛
           محصولِ تک‌فروشنده (فقط سایت یا فقط یک فروشنده) کل بخش را مخفی می‌کند */
        $vitStoresHasStores = $vitMultiVendor && is_array($get_stores) && !empty($get_stores['has_stores']);
        $vitStoreRows = collect();
        $vitDisplayedStoresCount = 0;
        if ($vitStoresHasStores && !empty($get_stores['attribute_prices'])) {
            $vitStoresProducts  = $get_stores['products']    ?? collect();
            $vitStoresSellers   = $get_stores['sellers']     ?? collect();
            $vitStoresPrices    = $get_stores['prices']      ?? collect();
            $vitStoresAttrs     = $get_stores['attributes']  ?? collect();
            foreach ($get_stores['attribute_prices'] as $vitAp) {
                $vitStorePrice = $vitStoresPrices[$vitAp->price_id] ?? null;
                if (!$vitStorePrice || $vitStorePrice->stock <= 0) { continue; }
                /* فقط با price_id (نه product_idِ nullable ردیف‌های قدیمی)؛
                   فیلتر product_id گارانتی‌ها را خالی می‌کرد */
                $vitPriceAttributes = \Illuminate\Support\Facades\DB::table('attribute_price')
                    ->where('price_id', $vitAp->price_id)
                    ->get();
                $vitGuarantees = [];
                foreach ($vitPriceAttributes as $vitPa) {
                    $vitGuarAttr = $vitStoresAttrs[$vitPa->attribute_id] ?? null;
                    if ($vitGuarAttr) { $vitGuarantees[] = $vitGuarAttr->name; }
                }
                /* هویت فروشندهٔ ردیف با فالبک pivot ?: prices.seller_id
                   (هم‌قرارداد با get_stores_helper) — ردیف‌های قدیمی با pivot خالی
                   قبلاً به‌اشتباه «فروشگاه اصلی» حساب می‌شدند */
                $vitEffectiveSellerId = filled($vitAp->seller_id ?? null)
                    ? (int) $vitAp->seller_id
                    : (filled($vitStorePrice->seller_id ?? null) ? (int) $vitStorePrice->seller_id : null);
                $vitStoreSeller = $vitEffectiveSellerId ? ($vitStoresSellers[$vitEffectiveSellerId] ?? null) : null;
                $vitIsSite = $vitStoreSeller === null;
                if (!$vitIsSite) { $vitDisplayedStoresCount++; }
                $vitStoreRows->push([
                    'isSite'     => $vitIsSite,
                    'sellerInfo' => $vitStoreSeller,
                    'price'      => $vitStorePrice,
                    'product'    => $vitStoresProducts[$vitAp->product_id] ?? $product,
                    'guarantees' => $vitGuarantees,
                    'isNew'      => !($vitStoreSeller?->operation ?? null),
                    'satisfaction' => $vitStoreSeller?->satisfaction ?? null,
                    'operation'    => $vitStoreSeller?->operation ?? null,
                ]);
            }
        }

        /* ---------- کلیدواژه‌های مرتبط (تگ‌های واقعی محصول) ---------- */
        $vitTags = array_values(array_filter(array_map('trim', explode(',', (string) $product->getTags))));

        /* ---------- امتیازها ---------- */
        $vitRating = $product->rating ? (float) $product->rating : null;
        $vitReviewsCount = (int) ($product->reviews_count ?? 0);
        $vitQuestionsCount = (int) $questions->total();

        /* رنگ‌ها برای کارت شناور: همهٔ رنگ‌های واقعی محصول (نه فقط
           رنگِ تنوع انتخابی؛ با هر تنوع همهٔ دات‌ها در کارت دیده می‌شوند) */
        $vitFloatColors = collect();
        $vitSelectedColorName = null;
        $vitColorGroup = $attributeGroups->firstWhere('type', 'color');
        if ($vitColorGroup) {
            try {
                $vitFloatColors = $vitColorGroup->get_attributes()
                    ->whereIn('id', \Illuminate\Support\Facades\DB::table('attribute_price')
                        ->whereIn('price_id', $product->saleablePrices($product->isPreOrder())->pluck('id'))
                        ->pluck('attribute_id'))
                    ->get()
                    ->values();
            } catch (\Throwable $e) {
                try {
                    $vitFloatColors = $selected_price
                        ? $selected_price->get_attributes()->where('attribute_group_id', $vitColorGroup->id)->get()->values()
                        : collect();
                } catch (\Throwable $e2) { $vitFloatColors = collect(); }
            }
            if ($selected_price) {
                try {
                    $vitSelectedColor = $selected_price->get_attributes()->where('attribute_group_id', $vitColorGroup->id)->first();
                    $vitSelectedColorName = $vitSelectedColor?->name;
                } catch (\Throwable $e3) { $vitSelectedColorName = null; }
            }
        }

        /* امتیاز قالب‌بندی‌شده (ارقام فارسی با ممیز فارسی) */
        $vitRatingFa = $vitRating ? nexus_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) : null;
    @endphp

@php /* {{-- بخش بالایی: گالری / باکس خرید (عنوان + تنوع‌ها + اکشن‌ها) */ @endphp
    <section class="nx-section" style="padding-block:22px 0" aria-label="جزئیات محصول">
        <div class="nx-container">
            <article class="js-product js-vit-product"
                     data-multi-vendor="{{ option('multi_vendor_system_status', 'false') }}"
                     data-product-id="{{ $product->id }}"
                     data-prices-url="{{ route('front.products.prices', ['product' => $product]) }}"
                     data-stores-url="{{ route('front.products.get_stores') }}"
                     data-get-comments-url="{{ route('front.products.getComments') }}"
                     data-get-questions-url="{{ route('front.products.getQuestions') }}">

                <div class="nx-pdp-grid mt24">

                    {{-- ستون گالری — قرارداد main.js: [data-gallery] + thumbs با data-src --}}
                    {{-- ستون گالری — قرارداد main.js: [data-gallery] + thumbs با data-src
                         فاز ۱۳ — طبق درخواست کاربر:
                           ۱) فلش قبلی/بعدی حذف شد
                           ۲) تصاویر کوچک اسلایدر است و فقط ۴ تصویر اول دیده می‌شود؛
                              روی تصویر آخرِ قابل‌مشاهده برچسب «+N تصویر» هست
                           ۳) کلیک روی همان برچسب + دکمهٔ بزرگ‌نمایی هر دو گالری کامل
                              (لایت‌باکس با نوار تصاویر کوچک) را باز می‌کنند --}}
                    <div class="nx-gallery" data-gallery>
                        <div class="nx-gallery-main">
                            <img src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
                            <div class="nx-pdp-badges">
                                @if ($vitOffPercent && $vitOffPercent > 0)
                                    <span class="nx-badge nx-badge--magenta">٪{{ nexus_fa_num($vitOffPercent) }} تخفیف</span>
                                @elseif(!$vitBuyable)
                                    {{-- ناموجود وقتی هیچ تنوعِ قابل خریدی نیست --}}
                                    <span class="nx-badge nx-badge--line">ناموجود</span>
                                @elseif($product->isPreOrder())
                                    <span class="nx-badge nx-badge--cyan">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                @elseif($product->isSpecial())
                                    <span class="nx-badge nx-badge--amber">فروش ویژه</span>
                                @endif
                                <span class="nx-badge nx-badge--green"><svg width="12" height="12"><use href="#i-check"/></svg> اصالت کالا</span>
                            </div>
                            <button type="button" class="nx-pdp-zoom" data-gallery-more aria-label="باز کردن گالری تصاویر"><svg width="14" height="14"><use href="#i-cam"/></svg> بزرگ‌نمایی</button>
                        </div>
                        @php
                            /* فقط ۴ بندنگاشت اول در ریل دیده می‌شود؛ روی آخریِ قابل‌مشاهده
                               شمارش کل تصاویر گالری («۸ تصویر») می‌نشیند و کلیک = گالری کامل */
                            $vitThumbLimit = 4;
                            $vitGalleryTotal = count($vitGallery['official']);
                            $vitGalleryMore = max(0, $vitGalleryTotal - $vitThumbLimit);
                        @endphp
                        <div class="nx-gallery-thumbs-rail nx-rail mt12" aria-label="تصاویر محصول — برای دیدن بیشتر بکشید">
                            @foreach (array_slice($vitGallery['official'], 0, $vitThumbLimit) as $vitSlideIndex => $vitSlide)
                                <button type="button" class="nx-gallery-thumb {{ $vitSlideIndex === 0 ? 'is-on' : '' }}" data-src="{{ $vitSlide['src'] }}" aria-label="{{ $vitSlide['alt'] }}">
                                    <img src="{{ $vitSlide['src'] }}" alt="{{ $vitSlide['alt'] }}" loading="lazy" decoding="async" draggable="false">
                                    @if ($vitSlideIndex === $vitThumbLimit - 1 && $vitGalleryMore > 0)
                                        <span class="nx-gallery-thumb-more" aria-hidden="true">{{ nexus_fa_num($vitGalleryTotal) }} تصویر</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- ستون خرید (buybox) --}}
                    <aside class="nx-card nx-card-pad nx-buybox" aria-label="جعبه خرید">
                        <div class="nx-pdp-title" style="margin:0">
                            <h1 style="font-size:clamp(16px,1.6vw,20px);font-weight:900;line-height:1.7;margin:0">{{ $product->title }}</h1>
                            @if ($product->title_en)
                                <div class="nx-pdp-title-en nx-note" dir="ltr" style="text-align:end">{{ $product->title_en }}</div>
                            @endif
                        </div>

                        <div class="flex aic g10" style="margin-top:10px;flex-wrap:wrap">
                            @if ($vitRating)
                                <a class="nx-rating" href="#sec-reviews">
                                    <svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>
                                    {{ $vitRatingFa }}
                                </a>
                                <span class="nx-note">({{ nexus_fa_num($vitReviewsCount) }} نظر)</span>
                            @endif
                            @if ($product->view)
                                <span class="nx-note"><svg width="13" height="13" style="vertical-align:-2px"><use href="#i-eye"/></svg> {{ nexus_fa_num(number_format($product->view)) }} بازدید</span>
                            @endif
                            @if ($product->brand)
                                <a class="nx-note" href="{{ route('front.brands.show', ['brand' => $product->brand]) }}">
                                    <svg width="13" height="13" style="vertical-align:-2px"><use href="#i-tag"/></svg> {{ $product->brand->name }}
                                </a>
                            @endif
                            @if ($product->suggestionCount())
                                <span class="nx-note" title="{{ $product->suggestionCount() }} نفر از خریداران این کالا را پیشنهاد کرده‌اند">
                                    <svg width="13" height="13" style="vertical-align:-2px;color:var(--green)"><use href="#i-check"/></svg>
                                    {{ nexus_fa_num($product->suggestionPercent()) }}٪ رضایت خریداران
                                </span>
                            @endif
                        </div>

                        <div class="flex g8" style="margin-top:10px;flex-wrap:wrap">
                            <span class="nx-badge nx-badge--green"><svg width="12" height="12"><use href="#i-check"/></svg> اصالت کالا</span>
                            <span class="nx-badge nx-badge--volt"><svg width="12" height="12"><use href="#i-shield"/></svg> گارانتی معتبر</span>
                        </div>

                        @if ($vitBuyable)
                            {{-- خط فروشنده — همگام‌سازی JS با تغییر تنوع --}}
                            <div class="nx-seller-line" style="margin-top:14px">
                                <span class="js-vit-seller-avatar">
                                @if ($vitSellerLogo)
                                    <img src="{{ nexus_img($vitSellerLogo, 96, 96, true) }}" alt="{{ $vitSellerName }}" width="32" height="32" style="border-radius:11px;object-fit:cover">
                                @else
                                    <span class="nx-avatar nx-avatar--sm" style="background:var(--volt);color:var(--volt-ink)">{{ mb_substr($vitSellerName, 0, 1) }}</span>
                                @endif
                                </span>
                                <div class="nx-grow">
                                    <div class="nx-seller-name">
                                        فروشنده:
                                        @if ($selected_price->seller)
                                            <a href="{{ $vitSellerUrl }}" class="js-vit-seller">{{ $vitSellerName }}</a>
                                        @else
                                            <a href="{{ route('front.index') }}" class="js-vit-seller">{{ $vitSellerName }}</a>
                                        @endif
                                    </div>
                                    <div class="nx-seller-score">
                                        <svg><use href="#i-star"/></svg>
                                        <span class="js-vit-seller-sat">{{ nexus_fa_num(number_format($selected_price->seller?->seller_info?->satisfaction ?? 4.8, 1)) }}</span>
                                        <span>| عملکرد: عالی</span>
                                    </div>
                                    {{-- «N فروشنده دیگر»؛ با تعویض تنوع همان لحظه از جزیرهٔ
                                         داده به‌روز می‌شود و به بخش «فروشندگان این کالا» اسکرول می‌کند --}}
                                    @if ($vitMultiVendor)
                                        <a href="#sec-stores" class="nx-others-link js-vit-others" @if($vitOtherSellers <= 0) hidden @endif>
                                            <svg width="12" height="12"><use href="#i-store"/></svg>
                                            <span class="js-vit-others-count">{{ nexus_fa_num($vitOtherSellers) }}</span>
                                            فروشنده دیگر
                                        </a>
                                    @endif
                                </div>
                                <span class="nx-badge nx-badge--green">تأییدشده</span>
                            </div>
                        @endif

                        <div class="nx-buy-row">
                            <span class="nx-bl">گارانتی</span>
                            <span class="nx-bv js-vit-warranty"><svg width="14" height="14" style="color:var(--green)"><use href="#i-shield"/></svg> {{ $vitWarranty }}</span>
                        </div>
                        <div class="nx-buy-row">
                            <span class="nx-bl">ارسال</span>
                            {{-- همگام‌سازی ردیف ارسال با فروشندهٔ تنوع جدید (JS) --}}
                            <span class="nx-bv js-vit-shipping" data-vit-ship-site="از انبار فروشگاه" data-vit-ship-seller="توسط فروشنده"><svg width="14" height="14" style="color:var(--amber)"><use href="#i-truck"/></svg> {{ $selected_price && $selected_price->seller ? 'توسط فروشنده' : 'از انبار فروشگاه' }}</span>
                        </div>

                        {{-- انتخاب تنوع‌ها — همان منطق حلقهٔ گروه‌های ویژگی قدیمی --}}
                        @php
                            $prevAttribute = null;
                            $groups = [];
                            $selectedAttributesIds = [];
                            $groupIndex = 0;
                            /* گروه‌های تک‌گزینه‌ای (ثابت: اندازه/وضعیت کالا/اصالت …) ردیف انتخابگر
                               نمی‌گیرند؛ اینپوت مخفی‌شان رندر می‌شود تا موتور قیمت (AJAX prices)
                               همچنان مجموعهٔ کامل ویژگی‌ها را بگیرد. */
                            $constantVariants = [];
                        @endphp

                        @foreach ($attributeGroups as $attributeGroup)
                            @php
                                $attributes = $product->get_attributes($attributeGroup, $prevAttribute, $groups, $selectedAttributesIds);

                                // اگر گروه ویژگی قابل نمایش نباشد، رد شو
                                if (!$attributes) continue;

                                $groupAttributes = collect($attributes)->values();

                                if ($groupAttributes->count() <= 1) {
                                    $single = $groupAttributes->first();
                                    if ($single) {
                                        $selectedAttributesIds[] = $single->id;
                                        $prevAttribute = $single;
                                        $constantVariants[] = ['group' => $attributeGroup, 'attribute' => $single];
                                    }
                                    $groups[] = $attributeGroup;
                                    $groupIndex++;
                                    continue;
                                }

                                $isFirstGroup = ($groupIndex == 0);
                                $hasSelectedInGroup = false;
                                $currentSelectedAttrIds = $selectedAttributesIds;

                                /* تنوع‌های ناموجود نمایش داده نمی‌شوند:
                                   نقشهٔ موجودیِ همهٔ ویژگی‌های این گروه یک‌بار محاسبه می‌شود؛
                                   اگر هیچ ویژگیِ موجودی در گروه نبود، کل گروه رندر نمی‌شود
                                   (سربرگِ خالی باقی نمی‌ماند) و انتخابِ پیش‌فرض به
                                   «آخرین ویژگیِ موجود» می‌افتد نه آخرین ویژگیِ فهرست. */
                                $vitStockedMap = [];
                                foreach (collect($attributes) as $vitAttr) {
                                    $vitStockedMap[$vitAttr->id] = $isFirstGroup
                                        ? $product->hasAttributeStock($vitAttr)
                                        : $product->hasAttributeStock($vitAttr, $currentSelectedAttrIds);
                                }
                                $vitStockedAttrs = collect($attributes)->filter(fn ($a) => $vitStockedMap[$a->id] ?? false);
                                $vitDefaultAttrId = $vitStockedAttrs->isNotEmpty() ? $vitStockedAttrs->last()->id : null;
                            @endphp

                            @if ($attributeGroup->type == 'color' && $vitStockedAttrs->isNotEmpty())
                                {{-- انتخاب رنگ — چیپ رنگی nx با دات .nx-cdot (ساختار JS حفظ شده) --}}
                                <div class="nx-vg nx-vg-color">
                                    <div class="nx-vg-label">
                                        {{ $attributeGroup->name }}:
                                        @php
                                            /* گارد null: اگر ترکیب تنوع هیچ قیمت فروش‌پذیری نداشت
                                               $selected_price می‌شود null */
                                            $selectedColor = $selected_price
                                                ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                                                : null;
                                        @endphp
                                        <b>{{ $selectedColor ? $selectedColor->name : '' }}</b>
                                    </div>
                                    <div class="nx-vg-row">
                                        @foreach ($attributes as $attribute)
                                            @php
                                                // بررسی موجودی — از نقشهٔ از پیش محاسبه‌شدهٔ گروه
                                                $hasStock = $vitStockedMap[$attribute->id] ?? false;

                                                // بررسی انتخاب شده بودن
                                                $isSelected = $selected_price
                                                    ? (bool) $selected_price->get_attributes()->find($attribute->id)
                                                    : false;

                                                if ($isSelected) {
                                                    $hasSelectedInGroup = true;
                                                    $prevAttribute = $attribute;
                                                    $selectedAttributesIds[] = $attribute->id;
                                                }
                                            @endphp

                                            {{-- تنوع ناموجود اصلاً رندر نمی‌شود --}}
                                            @continue(! $hasStock)

                                            <label class="nx-chip js-c-ui-variant product-attribute ui-variant-color {{ $isSelected ? 'is-on' : '' }}"
                                                   for="variant-color-{{ $attribute->id }}"
                                                   title="{{ $attribute->name }}">
                                                <input type="radio"
                                                       title="{{ $attribute->name }}"
                                                       data-product="{{ $product->slug }}"
                                                       value="{{ $attribute->id }}"
                                                       name="attributes_group[{{ $loop->parent->iteration }}][]"
                                                       id="variant-color-{{ $attribute->id }}"
                                                       class="js-variant-selector variant-selector"
                                                    {{ $isSelected ? 'checked' : '' }}>
                                                <span class="nx-cdot" style="background-color: {{ $attribute->value }}"></span>
                                                {{ $attribute->name }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                            @else
                                {{-- سایر ویژگی‌ها (سایز/انتخابی/گارانتی) — چیپ متنی nx --}}
                                @if ($vitStockedAttrs->isNotEmpty())
                                <div class="nx-vg">
                                    <div class="nx-vg-label">
                                        {{ $attributeGroup->name }}:
                                        @php
                                            /* نام تنوع انتخاب‌شده جلوی عنوان گروه — همان منطق برش
                                               پیشوندِ هم‌نامِ گروه از سربرگ قدیمی */
                                            $selectedGroupAttr = $selected_price
                                                ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                                                : null;
                                            if (!$selectedGroupAttr) {
                                                /* فالبک سربرگ به «آخرین ویژگیِ موجود»؛ اگر
                                                   آخرین ویژگیِ فهرست ناموجود باشد چیپش پنهان است و
                                                   سربرگ نباید چیزی بیرون از چیپ‌ها را نشان دهد */
                                                $selectedGroupAttr = $vitStockedAttrs->isNotEmpty() ? $vitStockedAttrs->last() : null;
                                            }
                                            $headingAttrName = $selectedGroupAttr ? $selectedGroupAttr->name : '';
                                            if ($headingAttrName && mb_strpos($headingAttrName, $attributeGroup->name . ' ') === 0) {
                                                $headingAttrName = trim(mb_substr($headingAttrName, mb_strlen($attributeGroup->name . ' ')));
                                            }
                                        @endphp
                                        <b id="attributeGroup-{{ $attributeGroup->id }}">{{ $headingAttrName }}</b>
                                    </div>
                                    <div class="nx-vg-row">
                                        @foreach ($attributes as $attribute)
                                            @php
                                                // بررسی موجودی — نقشهٔ از پیش محاسبه‌شدهٔ گروه
                                                $hasStock = $vitStockedMap[$attribute->id] ?? false;

                                                // بررسی انتخاب شده بودن
                                                $isSelected = $selected_price
                                                    ? (bool) $selected_price->get_attributes()->find($attribute->id)
                                                    : false;

                                                if ($isSelected) {
                                                    $hasSelectedInGroup = true;
                                                    $prevAttribute = $attribute;
                                                    $selectedAttributesIds[] = $attribute->id;
                                                }

                                                // تنظیم انتخاب پیش‌فرض — «آخرین ویژگیِ موجود»
                                                if ($loop->last && !$isSelected && !$hasSelectedInGroup && $vitDefaultAttrId === $attribute->id) {
                                                    $isSelected = true;
                                                    $hasSelectedInGroup = true;
                                                    $prevAttribute = $attribute;
                                                    $selectedAttributesIds[] = $attribute->id;
                                                }
                                            @endphp

                                            {{-- تنوع ناموجود اصلاً رندر نمی‌شود --}}
                                            @continue(! $hasStock)

                                            <label class="nx-chip js-c-ui-variant product-attribute ui-variant {{ $isSelected ? 'is-on' : '' }}"
                                                   for="attribute-{{ $loop->parent->iteration }}-{{ $attribute->id }}"
                                                   title="">
                                                <input data-product="{{ $product->slug }}"
                                                       type="radio"
                                                       value="{{ $attribute->id }}"
                                                       name="attributes_group[{{ $loop->parent->iteration }}][]"
                                                       class="variant-selector"
                                                       id="attribute-{{ $loop->parent->iteration }}-{{ $attribute->id }}"
                                                    {{ $isSelected ? 'checked' : '' }}>
                                                {{ $attribute->name }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endif

                            @php
                                $groups[] = $attributeGroup;
                                $groupIndex++;
                            @endphp
                        @endforeach

                        {{-- اینپوت‌های مخفی گروه‌های تک‌گزینه‌ای (موتور قیمت AJAX آن‌ها را حساب می‌کند) --}}
                        @if (count($constantVariants))
                            <div class="nx-variants-constant js-product-variants-constant" aria-hidden="true">
                                @foreach ($constantVariants as $constantVariant)
                                    {{-- فاز ۳۰ — data-group-name/data-attr-name تا JS متن
                                         مشخصات انتخابیِ نوار خرید چسبان را همین‌جا بخواند --}}
                                    <input type="radio" value="{{ $constantVariant['attribute']->id }}"
                                           name="attributes_group[{{ $constantVariant['group']->id }}][]"
                                           data-product="{{ $product->slug }}"
                                           data-group-name="{{ $constantVariant['group']->name }}"
                                           data-attr-name="{{ $constantVariant['attribute']->name }}"
                                           id="attribute-constant-{{ $constantVariant['attribute']->id }}" checked>
                                @endforeach
                            </div>
                        @endif

                        {{-- جزیرهٔ دادهٔ تنوع‌ها (nexus_variants_payload) — همان قرارداد قدیمی؛
                             تعویض تنوع تا رسیدن پاسخ AJAX لحظه‌ای از همین داده اعمال می‌شود --}}
                        <script type="application/json" id="js-product-variants-data" aria-hidden="true">{!! json_encode($vitVariantsPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

                        @if ($product->sizeType)
                            <div style="margin-top:14px">
                                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-vit-size-modal>
                                    <svg width="14" height="14"><use href="#i-grid"/></svg> راهنمای سایزبندی
                                </button>
                            </div>
                        @endif

                        @if ($vitBuyable)
                            <div data-vit-stockbox>
                                @if ($vitStock > 0 && $vitStock <= 5)
                                    <div class="nx-stockbar"><i style="width:{{ min(100, max(10, $vitStock * 20)) }}%"></i></div>
                                    <div class="nx-note" style="margin-top:6px">فقط <b class="nx-t-red js-vit-stock">{{ nexus_fa_num($vitStock) }} عدد</b> در انبار باقی مانده</div>
                                @elseif ($vitStock > 0)
                                    <div class="nx-note nx-t-green" style="margin-top:6px;font-weight:800"><svg width="14" height="14" style="vertical-align:-2px"><use href="#i-check"/></svg> موجود در انبار — آماده ارسال</div>
                                @else
                                    <div class="nx-note nx-t-red" style="margin-top:6px;font-weight:800">این تنوع در حال حاضر ناموجود است</div>
                                @endif
                            </div>

                            <div class="nx-price-row">
                                {{-- المان‌های تخفیف همیشه رندر می‌شوند (وقتی تنوعِ
                                     جدید تخفیف دارد بدون لود مجدد ظاهر شوند) --}}
                                <div class="nx-price nx-price--special">
                                    <del class="nx-num js-vit-old" @if (!$vitOldPrice) hidden @endif>{{ $vitOldPrice ? nexus_fa_num(number_format($vitOldPrice)) : '' }}</del>
                                    <b class="nx-num js-vit-price">{{ nexus_fa_num(number_format($vitSalePrice)) }}<small>تومان</small></b>
                                </div>
                                <span class="nx-badge nx-badge--magenta js-vit-off" @if (!($vitOffPercent && $vitOffPercent > 0)) hidden @endif><svg width="12" height="12"><use href="#i-percent"/></svg> ٪{{ nexus_fa_num($vitOffPercent ?: 0) }}</span>
                            </div>

                            <button type="button"
                                    class="nx-btn nx-btn--primary nx-btn--block add-to-cart js-vit-cart-btn"
                                    style="margin-top:14px;min-height:50px"
                                    data-price_id="{{ $selected_price->id }}"
                                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                                    data-product="{{ $product->slug }}">
                                <svg width="18" height="18"><use href="#i-cart"/></svg>
                                {{ $product->pre_order && option('dt_pre_order_status', '1') == '1' ? option('dt_pre_order_button_text', 'ثبت پیش‌فروش') : 'افزودن به سبد خرید' }}
                            </button>
                        @else
                            <div class="nx-price-row" style="align-items:center">
                                <span class="nx-badge nx-badge--line">ناموجود</span>
                            </div>
                            <p class="nx-note" style="margin-top:10px">
                                متاسفانه این کالا در حال حاضر موجود نیست. می‌توانید از طریق «کالاهای مشابه» در پایین صفحه، محصولات مشابه این کالا را ببینید.
                            </p>
                            <button id="stock_notify_btn" type="button" class="nx-btn nx-btn--ghost nx-btn--block" style="margin-top:10px"
                                    data-user="{{ auth('web')->check() ? auth('web')->user()->id : '' }}"
                                    data-product="{{ $product->id }}">
                                <svg width="15" height="15"><use href="#i-bell"/></svg>
                                موجود شد به من اطلاع بده
                            </button>
                        @endif

                        <div class="nx-fav-row">
                            {{-- علاقه‌مندی — کامپوننت لایووایر (مهمان → ریدایرکت ورود) --}}
                            <livewire:nexus-favorites-button :product="$product" variant="page" />
                            @if ($similar_products_count)
                                <a href="{{ route('front.products.compare', ['product1' => $product->id]) }}"
                                   class="nx-btn nx-btn--ghost" style="width:52px;flex:none;justify-content:center;padding-inline:0"
                                   aria-label="مقایسه محصول" title="مقایسه محصول">
                                    <svg width="20" height="20"><use href="#i-compare"/></svg>
                                </a>
                            @endif
                            @if (option('show_product_share_links', 1) == 1)
                                <button type="button" class="nx-btn nx-btn--ghost" style="width:52px;flex:none;justify-content:center;padding-inline:0" data-vit-share aria-label="اشتراک‌گذاری" title="اشتراک‌گذاری">
                                    <svg width="20" height="20"><use href="#i-share"/></svg>
                                </button>
                            @endif
                        </div>

                        @if (option('show_product_share_links', 1) == 1)
                            <div class="nx-share-links" hidden>
                                <a class="nx-btn nx-btn--ghost nx-btn--sm" target="_blank" rel="noopener" href="https://t.me/share/url?url={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg width="14" height="14"><use href="#i-send"/></svg> تلگرام
                                </a>
                                <a class="nx-btn nx-btn--ghost nx-btn--sm" target="_blank" rel="noopener" href="https://api.whatsapp.com/send?text={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg width="14" height="14"><use href="#i-message"/></svg> واتساپ
                                </a>
                                <a class="nx-btn nx-btn--ghost nx-btn--sm" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg width="14" height="14"><use href="#i-at"/></svg> توییتر
                                </a>
                                <a class="nx-btn nx-btn--ghost nx-btn--sm" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg width="14" height="14"><use href="#i-globe"/></svg> لینکدین
                                </a>
                                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-vit-copy-link="{{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg width="14" height="14"><use href="#i-file"/></svg> کپی لینک
                                </button>
                            </div>
                        @endif
                    </aside>

                    {{-- نوار عرض کامل: ویژگی‌های شاخص + معرفی کوتاه --}}
                    <div class="nx-pdp-wide">
                        @if ($product->specialSpecifications()->count())
                            <div class="nx-pdp-specs" style="margin-bottom:14px">
                                @foreach ($product->specialSpecifications()->take(4) as $vitSpec)
                                    <div class="nx-spec-chip">
                                        <span class="k">{{ $vitSpec->name }}</span>
                                        <span class="v">{{ $vitSpec->pivot->value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($product->short_description)
                            <div class="nx-card nx-card-pad">
                                <b style="font-size:13px;display:flex;align-items:center;gap:7px"><svg width="15" height="15" style="color:var(--volt)"><use href="#i-news"/></svg> معرفی کوتاه</b>
                                <div class="nx-clamp mt8" data-vit-seoblock>
                                    <div class="nx-note" style="font-size:12.5px;line-height:2.1;color:var(--text-2)">{!! nl2br($product->short_description) !!}</div>
                                </div>
                                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="[data-vit-seoblock]">نمایش بیشتر</button>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- نوار ضمانت‌ها (استاتیک) --}}
                <div class="nx-trust-row mt24">
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--green)"><use href="#i-shield"/></svg> اصالت کالا — ضمانت اصل بودن</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--volt)"><use href="#i-award"/></svg> گارانتی معتبر بر اساس تنوع انتخابی</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--cyan)"><use href="#i-headset"/></svg> ۷ روز هفته پشتیبانی</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--amber)"><use href="#i-zap"/></svg> تحویل اکسپرس</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--magenta)"><use href="#i-card"/></svg> پرداخت امن</div>
                </div>
            </article>
        </div>
    </section>

    {{-- ==========================================================
         فروشندگان این کالا — دیتای واقعی get_stores / مکانیزم AJAX حفظ شده
         کل بخش فقط وقتی «نمایان» است که تنوعِ انتخابی حداقل ۲
         فروشندهٔ رقیب داشته باشد (تک‌فروشنده ⇒ hidden)؛ چون بخش همیشه رندر
         می‌شود، با تعویض تنوع به ترکیبی که رقابت دارد، JS همان لحظه نشانش
         می‌دهد (has_stores پاسخ get_stores) و برعکس مخفی می‌کند.
         ========================================================== --}}
    @if ($vitMultiVendor)
        <section class="nx-section" id="sec-stores" style="padding-block:34px 0" @if (!$vitStoresHasStores) hidden @endif aria-label="فروشندگان این کالا">
            <div class="nx-container">
                <div class="nx-card nx-card-pad">
                    <div class="flex aic jbc g10" style="flex-wrap:wrap">
                        <div class="flex aic g10">
                            <span class="nx-seller-ico-box" style="width:40px;height:40px;border-radius:12px;background:var(--volt-dim);color:var(--volt);display:grid;place-items:center;flex-shrink:0"><svg width="18" height="18"><use href="#i-store"/></svg></span>
                            <div>
                                <h2 class="nx-sec-title" style="font-size:18px">فروشندگان این کالا</h2>
                                <div class="nx-sec-sub">انتخاب فروشنده بر اساس قیمت، گارانتی و سرعت ارسال</div>
                            </div>
                        </div>
                        <a href="{{ route('seller.index') }}" target="_blank" class="nx-sec-link" style="font-size:12px;font-weight:700;color:var(--volt)">کالای خود را بفروشید <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                    </div>

                    <div class="js-vit-stores-list" style="margin-top:14px">
                        @if ($vitStoreRows->count())
                            @foreach ($vitStoreRows as $vitStoreIndex => $vitStore)
                                @php
                                    $vitStoreSellerName = $vitStore['isSite'] ? option('info_site_title', 'اوپاشاپ') : $vitStore['sellerInfo']->business_name;
                                    $vitStoreUrl = !$vitStore['isSite'] ? route('front.showSellerStore', ['seller' => $vitStore['sellerInfo']->seller]) : null;
                                @endphp
                                <div class="nx-store-row {{ $vitStoreIndex > 2 ? 'nx-store-hidden' : '' }}">
                                    <div class="nx-store-id">
                                        @if (!$vitStore['isSite'] && $vitStore['sellerInfo']->logo)
                                            <img class="nx-avatar" src="{{ nexus_img($vitStore['sellerInfo']->logo, 120, 120, true) }}" alt="{{ $vitStoreSellerName }}" width="40" height="40">
                                        @else
                                            <span class="nx-avatar" style="background:{{ ['#ff2d78', '#38e1ff', '#2ef08e', '#ffb020'][$vitStoreIndex % 4] }};color:var(--volt-ink)">{{ mb_substr($vitStoreSellerName, 0, 1) }}</span>
                                        @endif
                                        <div>
                                            <b class="nx-store-name">
                                                @if ($vitStoreUrl)
                                                    <a href="{{ $vitStoreUrl }}">{{ $vitStoreSellerName }}</a>
                                                @else
                                                    {{ $vitStoreSellerName }}
                                                @endif
                                            </b>
                                            <div class="nx-store-chips">
                                                <span class="nx-badge nx-badge--green">کالای اصل</span>
                                                @if ($vitStore['isSite'])
                                                    <span class="nx-badge nx-badge--amber">فروشنده منتخب</span>
                                                @elseif ($vitStore['isNew'])
                                                    <span class="nx-badge nx-badge--cyan">فروشنده جدید</span>
                                                @elseif ($vitStore['operation'])
                                                    <span class="nx-badge nx-badge--green">عملکرد {{ nexus_fa_num($vitStore['operation']) }}</span>
                                                @endif
                                                @if ($vitStore['satisfaction'])
                                                    <span class="nx-badge nx-badge--cyan">{{ nexus_fa_num($vitStore['satisfaction']) }}٪ رضایت</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="nx-store-guarantee">
                                        <svg><use href="#i-shield"/></svg>
                                        {{ count($vitStore['guarantees']) ? implode(' ، ', $vitStore['guarantees']) : '—' }}
                                    </div>
                                    <div class="nx-store-price">
                                        @if ($vitStore['price']->hasDiscount())
                                            <span class="old">{{ nexus_fa_num(number_format($vitStore['price']->regularPrice())) }}</span>
                                        @endif
                                        <b class="new">{{ nexus_fa_num(number_format($vitStore['price']->salePrice())) }} <small>تومان</small></b>
                                    </div>
                                    <button type="button"
                                            class="nx-btn nx-btn--primary nx-btn--sm add-to-cart"
                                            data-price_id="{{ $vitStore['price']->id }}"
                                            data-action="{{ route('front.cart.store', ['product' => $vitStore['product'] ?? $product]) }}"
                                            data-product="{{ ($vitStore['product'] ?? $product)->slug }}">
                                        افزودن به سبد خرید
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="nx-note js-vit-stores-empty">هیچ فروشنده‌ای برای این تنوع یافت نشد.</div>
                        @endif
                    </div>

                    {{-- هوک‌های قدیمی load فروشندگان (AJAX get_stores) — حفظ شده --}}
                    <span id="get-stores" data-action="{{ route('front.products.get_stores') }}" hidden></span>
                    <input name="count_stores" type="hidden" value="{{ $vitDisplayedStoresCount }}">
                    <input name="count_stores_zero" type="hidden" value="فروشنده {{ option('info_site_title', 'اوپاشاپ') }}">

                    @if ($vitStoreRows->count() > 3)
                        <div class="mt12" data-vit-stores-more-wrap>
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-vit-stores-more>مشاهده فروشندگان بیشتر <svg width="14" height="14"><use href="#i-chev-down"/></svg></button>
                        </div>
                    @else
                        {{-- همیشه رندر می‌شود تا پس از AJAX تعویض تنوع،
                             اگر فروشندگان بیشتر از ۳ شدند دکمه بدون رفرش ظاهر شود --}}
                        <div class="mt12" data-vit-stores-more-wrap hidden>
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-vit-stores-more>مشاهده فروشندگان بیشتر <svg width="14" height="14"><use href="#i-chev-down"/></svg></button>
                        </div>
                    @endif

                    <div class="nx-sellers-note"><svg><use href="#i-help"/></svg> تعهد اصالت و سلامت فیزیکی کالا برای همه فروشندگان {{ option('info_site_title', 'اوپاشاپ') }} الزامی است.</div>
                </div>
            </div>
        </section>
    @endif

    {{-- کلیدواژه‌های مرتبط (تگ‌های واقعی محصول) --}}
    @if (count($vitTags))
        <section class="nx-section" style="padding-block:34px 0" aria-label="کلیدواژه‌های مرتبط">
            <div class="nx-container">
                <div class="nx-card nx-card-pad">
                    <h2 style="font-size:15px;font-weight:900">کلیدواژه‌های مرتبط</h2>
                    <div class="nx-kw-chips">
                        @foreach (array_slice($vitTags, 0, 10) as $vitTag)
                            <a href="{{ route('front.products.index', ['q' => $vitTag]) }}" class="nx-chip">{{ $vitTag }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($product->description || $product->specificationGroups()->count() || true)
        {{-- نوار تب‌های چسبان — اسکرول نرم به بخش‌ها (main.js: data-tabs بدون data-pane
             = فقط اسکرول) + scrollspy با اسکریپت انتهای صفحه --}}
        <div class="nx-ptabs-wrap">
            <div class="nx-container">
                <div class="nx-tabs" data-tabs="pdp" role="tablist" aria-label="بخش‌های صفحه محصول">
                    @if ($product->description)
                        <button type="button" class="is-on" data-tab="sec-intro"><svg width="14" height="14"><use href="#i-news"/></svg> معرفی</button>
                    @endif
                    @if ($show_prices_chart)
                        <button type="button" data-tab="sec-chart"><svg width="14" height="14"><use href="#i-trend"/></svg> نمودار قیمت</button>
                    @endif
                    @if ($product->specificationGroups()->count())
                        <button type="button" data-tab="sec-specs" {{ $product->description ? '' : 'class="is-on"' }}><svg width="14" height="14"><use href="#i-grid"/></svg> مشخصات</button>
                    @endif
                    <button type="button" data-tab="sec-reviews" {{ (!$product->specificationGroups()->count() && !$product->description && !$show_prices_chart) ? 'class="is-on"' : '' }}>
                        <svg width="14" height="14"><use href="#i-star"/></svg> امتیاز و دیدگاه‌ها
                        @if ($vitReviewsCount)<span class="nx-ptab-count">{{ nexus_fa_num($vitReviewsCount) }}</span>@endif
                    </button>
                    <button type="button" data-tab="sec-questions">
                        <svg width="14" height="14"><use href="#i-help"/></svg> پرسش و پاسخ
                        @if ($vitQuestionsCount)<span class="nx-ptab-count">{{ nexus_fa_num($vitQuestionsCount) }}</span>@endif
                    </button>
                    @if (count($related_products))
                        <button type="button" data-tab="sec-similar"><svg width="14" height="14"><use href="#i-box"/></svg> کالاهای مشابه</button>
                    @endif
                </div>
            </div>
        </div>

        {{-- ==========================================================
             چیدمان پایین: بخش‌های محتوایی + کارت خرید شناور (grid دو ستونه)
             ========================================================== --}}
        <div class="nx-container">
            <div class="nx-pdp-lower-grid">
                <div class="nx-pdp-lower-content">

            {{-- معرفی --}}
            @if ($product->description)
                <section class="nx-pdp-sec" id="sec-intro" aria-label="معرفی محصول">
                    <div class="nx-card nx-card-pad">
                        <h2 style="font-size:15px;font-weight:900">معرفی {{ $product->title }}</h2>
                        <div class="nx-clamp mt12" data-vit-introblock>
                            <div class="nx-article-body">{!! $product->description !!}</div>
                        </div>
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="[data-vit-introblock]">نمایش بیشتر</button>
                    </div>
                </section>
            @endif

            {{-- نمودار قیمت — همان endpoint های قدیمی (front.products.priceChart) --}}
            @if ($show_prices_chart)
                <section class="nx-pdp-sec" id="sec-chart" aria-label="نمودار قیمت">
                    <div class="nx-card nx-card-pad">
                        <div class="flex aic jbc g10" style="flex-wrap:wrap">
                            <h2 style="font-size:15px;font-weight:900;margin:0">نمودار قیمت فروش</h2>
                            <span class="nx-note" id="selected-chart-price-title">{{ $product->title }}</span>
                        </div>
                        <div class="nx-chart-wrap">
                            <div id="empty-chart" style="display:none" class="nx-note">
                                در سی روز گذشته تغییر قیمتی برای این کالا ثبت نشده است.
                            </div>
                            <div id="chart"></div>
                        </div>
                        <ul class="nx-chart-labels" id="chart-prices-label">
                            @foreach ($product->prices()->orderBy('stock', 'desc')->get() as $chart_price)
                                <li>
                                    <label class="nx-chart-chip" data-action="{{ route('front.products.priceChart', ['price' => $chart_price]) }}"
                                           data-title="{{ $chart_price->getAttributesName() }}"
                                           title="{{ $chart_price->getAttributesName() }}"
                                           @if($loop->first) class="nx-chart-chip on" @endif>
                                        <span>{{ $chart_price->getAttributesName() != '' ? $chart_price->getAttributesName() : $product->title }}</span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

            {{-- مشخصات فنی --}}
            @if ($product->specificationGroups()->count())
                <section class="nx-pdp-sec" id="sec-specs" aria-label="مشخصات فنی">
                    <div class="nx-card nx-card-pad">
                        <h2 style="font-size:15px;font-weight:900">مشخصات {{ $product->title }}</h2>
                        @php
                            // FIX مقیاس قدیمی: مشخصات یک‌بار لود می‌شوند (بدون N+1)
                            $product_specifications = $product->specifications;
                        @endphp
                        {{-- مشخصات در حالت اول جمع است؛ با «نمایش بیشتر» باز می‌شود --}}
                        <div class="nx-clamp mt12" data-vit-specblock>
                            @foreach ($product->specificationGroups->unique() as $vitSpecGroup)
                                <div class="nx-spec-group"><svg><use href="#i-package"/></svg> {{ $vitSpecGroup->name }}</div>
                                <div class="nx-spec-table-wrap">
                                    <table class="nx-table">
                                        <tbody>
                                            @foreach ($product_specifications->where('pivot.specification_group_id', $vitSpecGroup->id) as $vitSpecification)
                                                <tr>
                                                    <th>{{ $vitSpecification->name }}</th>
                                                    <td>{!! nl2br(htmlentities($vitSpecification->pivot->value)) !!}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="[data-vit-specblock]">نمایش بیشتر</button>
                    </div>
                </section>
            @endif

            {{-- امتیاز و دیدگاه‌ها --}}
            <section class="nx-pdp-sec" id="sec-reviews" aria-label="امتیاز و دیدگاه‌ها">
                <div class="nx-card nx-card-pad">
                    <h2 style="font-size:15px;font-weight:900">امتیاز و دیدگاه کاربران</h2>

                    <div class="nx-rev-layout">

                        {{-- ریل سمت راست: خلاصه امتیاز + ثبت دیدگاه --}}
                        <aside class="nx-rev-side" aria-label="خلاصه امتیاز و ثبت دیدگاه">
                            <div class="nx-card nx-card-pad">
                                <div class="nx-rev-score">
                                    @if ($reviews->count())
                                        <span class="v">{{ nexus_fa_num(number_format($vitRating, 1)) }}<small>از ۵</small></span>
                                        <div class="st">
                                            @for ($vitStar = 1; $vitStar <= 5; $vitStar++)
                                                <svg class="{{ $vitStar <= round($vitRating) ? 'is-on' : '' }}"><use href="#i-star"/></svg>
                                            @endfor
                                        </div>
                                        <span class="c">از {{ nexus_fa_num($vitReviewsCount) }} نظر ثبت‌شده</span>
                                    @else
                                        <span class="v">—</span>
                                        <span class="c">هنوز امتیازی ثبت نشده است</span>
                                    @endif
                                </div>

                                @if (count($ProductAbilityScores) && $reviews->count())
                                    <div class="nx-rev-bars">
                                        @foreach ($ProductAbilityScores as $vitAbilityScore)
                                            <div class="nx-subrate">
                                                <span>{{ $vitAbilityScore->name }}</span>
                                                <div class="nx-progress"><i style="width:{{ (100 / 5) * $vitAbilityScore->value }}%"></i></div>
                                                <b>{{ nexus_fa_num($vitAbilityScore->value) }}</b>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <p class="nx-rev-note" style="margin-top:14px">اگر این کالا را خریده‌اید تجربه‌تان برای دیگران بنویسید.</p>
                                @auth('web')
                                    <button type="button" class="nx-btn nx-btn--primary nx-btn--block mt12" data-vit-review-modal><svg width="15" height="15"><use href="#i-star"/></svg> ثبت دیدگاه</button>
                                @else
                                    <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="nx-btn nx-btn--primary nx-btn--block mt12"><svg width="15" height="15"><use href="#i-star"/></svg> ثبت دیدگاه</a>
                                @endauth
                            </div>
                        </aside>

                        {{-- ستون اصلی: مرتب‌سازی + فهرست دیدگاه‌ها --}}
                        <div class="nx-rev-main">
                            @if ($reviews->count())
                                <div class="nx-tabs mt8" role="tablist" aria-label="مرتب‌سازی دیدگاه‌ها">
                                    <input name="UrlGetComment" type="hidden" value="{{ route('front.products.getComments') }}">
                                    <input name="poduct_id" type="hidden" value="{{ $product->id }}">
                                    <input type="hidden" name="sortComment" value="new">
                                    <button type="button" class="is-on" data-review-sort="new">جدیدترین</button>
                                    <button type="button" data-review-sort="Buyerscomments">خریداران</button>
                                    <button type="button" data-review-sort="moreLike">مفیدترین</button>
                                </div>
                            @endif

                            {{-- فهرست دیدگاه‌ها در حالت اول جمع است --}}
                            <div id="product-reviews-list" class="nx-clamp">
                                <div class="nx-comments-list mt16 js-vit-review-list">
                                    @php
                                        /* یکسان‌سازی دو شاخهٔ تکراری:
                                           حالت «خریداران» فقط دیدگاه‌های دارای suggest را نشان می‌دهد */
                                        $displayedReviews = $Buyerscomments == 'yes'
                                            ? $reviews->filter(fn ($review) => (bool) $review->suggest)
                                            : $reviews;
                                    @endphp

                                    @if ($displayedReviews->count())
                                        @foreach ($displayedReviews as $review)
                                            @php
                                                $vitReviewer = $review->user->fullname;
                                                if ($vitReviewer) { $vitReviewer = 'کاربر ' . option('info_site_title', 'اوپاشاپ'); }
                                                $vitReviewer = $vitReviewer ?: 'کاربر مهمان';
                                                $vitAvatarColors = ['#ff2d78', '#2ef08e', '#ffb020', '#38e1ff', '#ff4757'];
                                                $vitAvatarColor = $vitAvatarColors[$loop->index % 5];
                                            @endphp
                                            <div class="nx-review-card">
                                                <div class="nx-review-head">
                                                    <span class="nx-avatar" style="background:{{ $vitAvatarColor }};color:var(--volt-ink)">{{ mb_substr($vitReviewer, 0, 1) }}</span>
                                                    <div>
                                                        <b>{{ $vitReviewer }}</b>
                                                        <span>{{ jdate($review->created_at)->format('%d %B %Y') }}</span>
                                                    </div>
                                                    <span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ nexus_fa_num($review->rating) }}</span>
                                                </div>

                                                @if ($review->title)
                                                    <div class="nx-review-title">{{ $review->title }}</div>
                                                @endif

                                                @if ($review->suggest || $review->seller?->seller_info?->business_name)
                                                    <div class="nx-rbuy">
                                                        @if ($review->suggest)
                                                            @if ($review->suggest === 'yes')
                                                                <span class="nx-rb-chip is-ok"><svg><use href="#i-check"/></svg> خریدار این کالا را پیشنهاد می‌کند</span>
                                                            @elseif ($review->suggest === 'no')
                                                                <span class="nx-rb-chip is-no"><svg><use href="#i-x"/></svg> خریدار این کالا را پیشنهاد نمی‌کند</span>
                                                            @else
                                                                <span class="nx-rb-chip is-neutral"><svg><use href="#i-help"/></svg> خریدار مطمئن نیست</span>
                                                            @endif
                                                        @endif
                                                        @if ($review->seller?->seller_info?->business_name)
                                                            <span class="nx-rb-chip"><svg><use href="#i-store"/></svg> خرید از فروشگاه: <b>{{ $review->seller->seller_info->business_name }}</b></span>
                                                        @endif
                                                    </div>
                                                @endif

                                                @if ($review->points->count() && ($review->points->where('type', 'positive')->count() || $review->points->where('type', 'negative')->count()))
                                                    <div class="nx-rattribs">
                                                        @foreach ($review->points->where('type', 'positive') as $vitPoint)
                                                            <span class="nx-rattr pos"><svg><use href="#i-check"/></svg> {{ $vitPoint->text }}</span>
                                                        @endforeach
                                                        @foreach ($review->points->where('type', 'negative') as $vitPoint)
                                                            <span class="nx-rattr neg"><svg><use href="#i-x"/></svg> {{ $vitPoint->text }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <p class="nx-review-body">{!! nl2br(htmlentities($review->body)) !!}</p>

                                                <div class="nx-review-foot">
                                                    <div class="nx-comments-likes">
                                                        <button type="button" class="nx-like btn-like likes-count" data-action="{{ route('front.reviews.like', ['review' => $review]) }}" data-counter="{{ $review->likes_count }}">
                                                            <svg><use href="#i-check"/></svg> مفید بود <span>{{ nexus_fa_num($review->likes_count) }}</span>
                                                        </button>
                                                        <button type="button" class="nx-like btn-like dislikes-count" data-action="{{ route('front.reviews.dislike', ['review' => $review]) }}" data-counter="{{ $review->dislikes_count }}">
                                                            <svg><use href="#i-x"/></svg> <span>{{ nexus_fa_num($review->dislikes_count) }}</span>
                                                        </button>
                                                    </div>
                                                    @if ($review->suggest === 'yes')
                                                        <span class="nx-badge nx-badge--green">خرید تأییدشده</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="nx-qa-item">
                                            <div class="q"><svg><use href="#i-help"/></svg> هنوز هیچ یک از خریداران نظر خود را ارسال نکرده‌اند.</div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- دکمهٔ نمایش بیشتر/کمتر فهرست دیدگاه‌ها --}}
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="#product-reviews-list">نمایش بیشتر</button>

                            @include('front::partials.nexus-pagination', ['paginator' => $reviews])

                            <div class="nx-rev-cta">
                                <div>
                                    <h3>تجربه‌تان از این کالا را با دیگران به اشتراک بگذارید</h3>
                                    <p class="nx-note mt8">خریدار این کالا هستید؟ امتیاز بدهید تا دیگران با اطمینان خرید کنند.</p>
                                </div>
                                @auth('web')
                                    <button type="button" class="nx-btn nx-btn--primary" data-vit-review-modal><svg width="15" height="15"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</button>
                                @else
                                    <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="nx-btn nx-btn--primary"><svg width="15" height="15"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</a>
                                @endauth
                            </div>
                        </div><!-- /nx-rev-main -->
                    </div><!-- /nx-rev-layout -->

                    {{-- شناسه کالا (هوک قدیمی footer-product-id) --}}
                    <div class="nx-footer-product-id" data-id="{{ $product->id }}">
                        <span>شناسه کالا:</span>
                        <span>DKP - {{ nexus_fa_num($product->id) }}</span>
                    </div>
                </div>
            </section>

            {{-- پرسش و پاسخ — کامپوننت قدیمی دست‌نخورده (فرم با روت front.product.comments) --}}
            <section class="nx-pdp-sec" id="sec-questions" aria-label="پرسش و پاسخ">
                <div class="nx-card nx-card-pad nx-qa">
                    <h2 style="font-size:15px;font-weight:900">پرسش و پاسخ</h2>
                    <input name="UrlGetQuestions" type="hidden" value="{{ route('front.products.getQuestions') }}">
                    <input type="hidden" name="sortQuestions" value="new">
                    @include('front::components.comments', [
                        'model' => $product,
                        'route_link' => route('front.product.comments', ['product' => $product]),
                        'message' => 'هیچ پرسشی برای این محصول ثبت نشده است. اولین نفر باشید!'
                    ])

                    {{-- دکمهٔ نمایش بیشتر/کمتر فهرست پرسش‌ها --}}
                    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="#product-comment-list">نمایش بیشتر</button>
                </div>
            </section>

                </div><!-- /nx-pdp-lower-content -->

                {{-- کارت خرید شناور محصول --}}
                <aside class="nx-p3-side" aria-label="کارت خرید شناور محصول">
                    <div class="nx-card nx-card-pad nx-float-card">
                        <div class="nx-float-img">
                            <img src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
                        </div>
                        @if ($vitOffPercent && $vitOffPercent > 0)
                            <span class="nx-badge nx-badge--magenta" style="margin-top:10px"><svg width="12" height="12"><use href="#i-percent"/></svg> ٪{{ nexus_fa_num($vitOffPercent) }} تخفیف</span>
                        @endif
                        <span class="nx-float-title">{{ $product->title }}</span>
                        @if ($vitRating)
                            <div class="flex aic g6" style="justify-content:center;margin-top:6px">
                                <span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ $vitRatingFa }}</span>
                                <span class="nx-note">({{ nexus_fa_num($vitReviewsCount) }} نظر)</span>
                            </div>
                        @endif
                        @if ($vitFloatColors->count())
                            <div class="nx-float-colors">
                                <span class="lbl">رنگ: <b class="js-vit-colorname" style="color:var(--volt)">{{ $vitSelectedColorName }}</b></span>
                                @foreach ($vitFloatColors as $vitFloatColor)
                                    @php
                                        $vitColorValue = '#cccccc';
                                        try { $vitColorValue = $vitFloatColor->value ?: '#cccccc'; } catch (\Throwable $e) {}
                                        $vitColorIsOn = $selected_price ? (bool) $selected_price->get_attributes()->find($vitFloatColor->id) : false;
                                        $vitColorHasStock = $product->hasAttributeStock($vitFloatColor);
                                    @endphp
                                    {{-- همهٔ رنگ‌های محصول با کلیک، تنوع اصلی را عوض می‌کنند --}}
                                    <button type="button"
                                            class="nx-fdot {{ $vitColorIsOn ? 'on' : '' }}"
                                            style="background:{{ $vitColorValue }};{{ $vitColorHasStock ? '' : 'opacity:.4' }}"
                                            title="{{ $vitFloatColor->name }}"
                                            aria-label="{{ $vitFloatColor->name }}"
                                            data-vit-color-id="{{ $vitFloatColor->id }}"></button>
                                @endforeach
                            </div>
                        @endif
                        <div class="nx-price-row" style="justify-content:center">
                            <div class="nx-price nx-price--special" style="align-items:center">
                                {{-- المان‌های تخفیف همیشه رندر می‌شوند تا با تغییر تنوع
                                     به‌روز شوند (applyRow)؛ مقدار اولیه بدون تخفیف = hidden --}}
                                <del class="nx-num js-vit-old" @if (!$vitOldPrice) hidden @endif>{{ $vitOldPrice ? nexus_fa_num(number_format($vitOldPrice)) : '' }}</del>
                                <b class="nx-num js-vit-price">{{ $vitBuyable ? nexus_fa_num(number_format($vitSalePrice)) : 'ناموجود' }}<small>تومان</small></b>
                            </div>
                            <span class="nx-badge nx-badge--magenta js-vit-off" @if (!($vitOffPercent && $vitOffPercent > 0)) hidden @endif>٪{{ nexus_fa_num($vitOffPercent ?: 0) }}</span>
                        </div>
                        @if ($vitBuyable)
                            <div>
                                <div class="nx-note js-vit-stocktext" style="margin-top:6px">
                                    @if ($vitStock > 0 && $vitStock <= 5)
                                        فقط <b class="nx-t-red">{{ nexus_fa_num($vitStock) }} عدد</b> در انبار باقی مانده
                                    @elseif ($vitStock > 0)
                                        <span class="nx-t-green" style="font-weight:800">موجود در انبار</span>
                                    @else
                                        <span class="nx-t-red" style="font-weight:800">ناموجود</span>
                                    @endif
                                </div>
                            </div>
                            <button type="button"
                                    class="nx-btn nx-btn--primary nx-btn--block add-to-cart js-vit-cart-btn mt12"
                                    data-price_id="{{ $selected_price->id }}"
                                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                                    data-product="{{ $product->slug }}">
                                <svg width="16" height="16"><use href="#i-cart"/></svg> افزودن به سبد خرید
                            </button>
                        @endif
                        <div class="nx-float-rows">
                            {{-- گارانتی و ارسال کارت شناور هم با تغییر تنوع
                                 همگام می‌شوند (کلاس‌های js-vit-warranty / js-vit-shipping) --}}
                            <div class="nx-float-row js-vit-warranty"><svg style="color:var(--green)"><use href="#i-shield"/></svg> {{ $vitWarranty }}</div>
                            <div class="nx-float-row js-vit-shipping" data-vit-ship-site="ارسال از انبار فروشگاه" data-vit-ship-seller="ارسال توسط فروشنده"><svg style="color:var(--amber)"><use href="#i-truck"/></svg> {{ $selected_price && $selected_price->seller ? 'ارسال توسط فروشنده' : 'ارسال از انبار فروشگاه' }}</div>
                            <div class="nx-float-row"><svg style="color:var(--green)"><use href="#i-refresh"/></svg> ۷ روز ضمانت بازگشت بدون قید و شرط</div>
                        </div>
                        {{-- علاقه‌مندی کارت شناور: همان کامپوننت لایووایر --}}
                        <div class="nx-fav-row" style="margin-top:12px;padding-top:12px;border-top:1px dashed var(--line)">
                            <livewire:nexus-favorites-button :product="$product" variant="page" />
                        </div>
                    </div>
                </aside>
            </div><!-- /nx-pdp-lower-grid -->
        </div>

        {{-- کالاهای مشابه (ریل واقعی related_products) --}}
        @if (count($related_products))
            <section class="nx-section" id="sec-similar" style="padding-block:34px 0" aria-label="محصولات مشابه">
                <div class="nx-container">
                    <div class="nx-sec-head">
                        <div>
                            <span class="nx-sec-tag">SIMILAR PRODUCTS</span>
                            <h2 class="nx-sec-title" style="font-size:20px">کالاهای مشابه</h2>
                            <div class="nx-sec-sub">گزینه‌های نزدیک به این کالا</div>
                        </div>
                        <div class="nx-rail-nav">
                            <button class="nx-icon-btn" data-rail-prev="railSimilar" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                            <button class="nx-icon-btn" data-rail-next="railSimilar" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                        </div>
                    </div>
                    <div class="nx-rail nx-rail--wide" id="railSimilar">
                        @foreach ($related_products as $related_product)
                            @include('front::partials.product-card', ['product' => $related_product, 'withTimer' => false])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endif

    {{-- ==========================================================
         مودال سایز بندی (دیتای واقعی sizeType)
         ========================================================== --}}
    @if ($product->sizeType)
        <div class="nx-modal" id="vit-size-ov" role="dialog" aria-modal="true" aria-label="راهنمای سایزبندی">
            <div class="nx-modal-panel">
                <div class="nx-modal-head">
                    راهنمای سایزبندی
                    <button type="button" class="nx-icon-btn" style="width:38px;height:38px" data-overlay-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
                </div>
                <div class="nx-modal-body">
                    {!! $product->sizeType->description !!}
                    <div class="nx-spec-table-wrap mt12">
                        <table class="nx-table">
                            <thead>
                                <tr>
                                    @foreach ($product->sizeType->sizes as $size)
                                        <th scope="col">{{ $size->title }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($product->sizes->groupBy('pivot.group') as $sizes)
                                    <tr>
                                        @foreach ($product->sizeType->sizes as $size)
                                            @php
                                                $group = $sizes->first()->pivot->group;
                                                $value = $product->sizes()->where('size_id', $size->id)->where('group', $group)->first()->pivot->value ?? '';
                                            @endphp
                                            <td>{{ $value }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==========================================================
         مودال اطلاع از موجودی (برای کالای ناموجود — منطق قدیمی stock-notify)
         ========================================================== --}}
    <div class="nx-modal" id="vit-stock-ov" role="dialog" aria-modal="true" aria-label="اطلاع از موجودی">
        <div class="nx-modal-panel">
            <div class="nx-modal-head">
                اطلاع از موجودی
                <button type="button" class="nx-icon-btn" style="width:38px;height:38px" data-overlay-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            <div class="nx-modal-body">
                <p class="nx-note">به‌محض موجود شدن این کالا به شما خبر می‌دهیم.</p>
                <input class="nx-input mt8" type="text" id="stock-name" name="name" placeholder="نام و نام خانوادگی">
                <input class="nx-input mt8" type="text" id="stock-mobile" name="mobile" dir="ltr" inputmode="numeric" placeholder="09xxxxxxxxx">
                <button type="button" id="sendStockNotifyBtn" class="nx-btn nx-btn--primary nx-btn--block mt12">
                    <svg width="15" height="15"><use href="#i-bell"/></svg> به من خبر بده
                </button>
            </div>
        </div>
    </div>

    {{-- ==========================================================
         مودال ثبت دیدگاه — همهٔ شناسه‌ها/نام فیلدهای قدیمی حفظ شده
         تا روت/CSRF/AJAX کار کند (front.reviews.show / front.reviews.store)
         ========================================================== --}}
    @auth('web')
        <div class="nx-modal" id="add-product-review-modal" data-action="{{ route('front.reviews.show', ['product' => $product]) }}" role="dialog" aria-modal="true" aria-label="ثبت نظر جدید">
            <div class="nx-modal-panel">
                <div class="nx-modal-head">
                    ثبت نظر جدید <span class="nx-note">— {{ $product->title }}</span>
                    <button type="button" class="nx-icon-btn" style="width:38px;height:38px" data-overlay-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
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
                        <div class="nx-label">امتیاز شما به این کالا<b style="color:var(--red)">*</b></div>
                        <div class="nx-stars" role="radiogroup" aria-label="امتیاز از ۵">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="review-star-input-{{ $i }}" value="{{ $i }}" required>
                                <label class="review-star" for="review-star-input-{{ $i }}"
                                       data-value="{{ $i }}" data-text="{{ [1 => 'خیلی بد', 2 => 'بد', 3 => 'معمولی', 4 => 'خوب', 5 => 'عالی'][$i] }}"
                                       aria-label="{{ nexus_fa_num($i) }} ستاره از ۵">
                                    <svg><use href="#i-star"/></svg>
                                </label>
                            @endfor
                        </div>
                        <div class="nx-rv-meta" id="review-rating-text"></div>

                        @if (auth('web')->user()->hasBoughtProduct($product))
                            {{-- پیشنهاد به دیگران — ساختار و شناسه‌های قدیمی حفظ شده --}}
                            <div class="nx-label mt12">خرید این محصول را به دیگران ...</div>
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
                        @endif

                        <div class="nx-label mt12">عنوان نظر شما<b style="color:var(--red)">*</b></div>
                        <input class="nx-input" name="title" type="text" placeholder="عنوان نظر خود را بنویسید" required>

                        {{-- نقاط قوت/ضعف — ساختار و شناسه‌های قدیمی حفظ شده --}}
                        <div class="flex g10 wrap-f mt12">
                            <div class="flex g6" id="advantages" style="flex:1;min-width:220px;flex-direction:column;align-items:stretch">
                                <div class="nx-label">نقاط قوت</div>
                                <div class="flex g6">
                                    <input class="nx-input" type="text" id="advantage-input" autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                    <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px;flex:none;justify-content:center"><svg width="16" height="16"><use href="#i-plus"/></svg></button>
                                </div>
                                <div class="nx-points-add form-comment-dynamic-labels js-advantages-list"></div>
                            </div>
                            <div class="flex g6" id="disadvantages" style="flex:1;min-width:220px;flex-direction:column;align-items:stretch">
                                <div class="nx-label">نقاط ضعف</div>
                                <div class="flex g6">
                                    <input class="nx-input" type="text" id="disadvantage-input" autocomplete="off" value="" placeholder="یک نقطه ضعف بنویسید">
                                    <button class="nx-btn nx-btn--ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px;flex:none;justify-content:center"><svg width="16" height="16"><use href="#i-plus"/></svg></button>
                                </div>
                                <div class="nx-points-add form-comment-dynamic-labels js-disadvantages-list"></div>
                            </div>
                        </div>

                        <div class="nx-label mt12">متن نظر شما<b style="color:var(--red)">*</b></div>
                        <textarea name="body" class="nx-textarea" rows="5" placeholder="متن خود را بنویسید" required></textarea>

                        <button type="submit" class="nx-btn nx-btn--primary" style="margin-top:12px">
                            <svg width="16" height="16"><use href="#i-send"/></svg> ثبت نظر
                        </button>
                        <p class="nx-note" style="margin-top:8px">با «ثبت نظر» موافقت خود را با قوانین انتشار محتوا در {{ option('info_site_title', 'اوپاشاپ') }} اعلام می‌کنم.</p>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    {{-- ==========================================================
         نوار خرید چسبان پایین صفحه (فقط موبایل) — همان موتور افزودن به سبد
         ========================================================== --}}
    @if ($vitBuyable)
        <div class="nx-sticky-cta" aria-label="خرید سریع موبایل">
            <div class="nx-container">
                <div class="nx-sticky-price">
                    <b class="nx-num"><span class="js-vit-price">{{ nexus_fa_num(number_format($vitSalePrice)) }}</span> <small>تومان</small></b>
                    {{-- فاز ۳۰ — فقط مشخصات انتخابی (رنگ/گارانتی/…)؛ بدون عنوان محصول --}}
                    @if($vitStickySpecs->isNotEmpty())
                        <small class="js-vit-sticky-specs">{{ $vitStickySpecs->implode(' | ') }}</small>
                    @else
                        <small class="js-vit-sticky-specs" style="display:none"></small>
                    @endif
                </div>
                <button type="button"
                        class="nx-btn nx-btn--primary add-to-cart js-vit-cart-btn"
                        data-price_id="{{ $selected_price->id }}"
                        data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                        data-product="{{ $product->slug }}">
                    <svg width="17" height="17"><use href="#i-cart"/></svg> افزودن به سبد
                </button>
            </div>
        </div>
    @endif

@endif

    {{-- ==========================================================
         لایت‌باکس گالری — عین مارک‌آپ مرجع product.html قالب NEXSU
         (main.js با [data-gallery] خودش بازش می‌کند؛ nx-app.js هم
          window.nxLightboxOpen برای بازکردن دستی پشتیبانی می‌کند)
         =========================================================== --}}
    {{-- فاز ۱۳ — گالری کامل سبک دیجی‌کالا: تصویر اصلی در کارت گرد + فلش‌های
         دو طرف + نوار تصاویر کوچک پایین با حالت فعال --}}
    <div class="nx-lightbox" id="nxLightbox" role="dialog" aria-modal="true" aria-label="گالری تصاویر محصول">
        <button class="nx-icon-btn nx-lightbox-close" data-overlay-close aria-label="بستن" style="width:44px;height:44px"><svg width="18" height="18"><use href="#i-x"/></svg></button>
        <div class="nx-lightbox-stage">
            <button class="nx-lightbox-nav" data-lb-prev aria-label="تصویر قبلی"><svg width="20" height="20"><use href="#i-chev-right"/></svg></button>
            <div class="nx-lightbox-frame">
                <img class="nx-lightbox-img" src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
            </div>
            <button class="nx-lightbox-nav" data-lb-next aria-label="تصویر بعدی"><svg width="20" height="20"><use href="#i-chev-left"/></svg></button>
        </div>
        <span class="nx-lightbox-cap nx-hide"></span>
        @if (count($vitGallery['official']) > 1)
            <div class="nx-lightbox-thumbs" data-lb-thumbs aria-label="تصاویر گالری">
                @foreach ($vitGallery['official'] as $vitLbIndex => $vitLbSlide)
                    <button type="button" class="nx-lightbox-thumb {{ $vitLbIndex === 0 ? 'is-on' : '' }}" data-lb-thumb="{{ $vitLbIndex }}" aria-label="تصویر {{ nexus_fa_num($vitLbIndex + 1) }}">
                        <img src="{{ $vitLbSlide['src'] }}" alt="{{ $vitLbSlide['alt'] }}" loading="lazy" decoding="async" draggable="false">
                    </button>
                @endforeach
            </div>
        @endif
        <span class="nx-lightbox-count">۱ / {{ nexus_fa_num(count($vitGallery['official'])) }}</span>
    </div>

@endsection

@push('scripts')
    <script>
        /* ---------- داده‌های صفحه برای لایت‌باکس گالری (main.js/nx-app.js) ---------- */
        window.NX_GALLERY = @js($vitGallery);
        @if ($vitBuyable)
        window.NX_PRODUCT = {
            title: @js($product->title),
            img: @js($vitGallery['official'][0]['src']),
            color: @js($vitFloatColors->firstWhere(fn ($c) => $selected_price->get_attributes()->find($c->id))?->name),
            seller: @js($vitSellerName),
            price: @js(nexus_fa_num(number_format($vitSalePrice)) . ' تومان')
        };
        @endif
    </script>

    <script>
        /* =====================================================================
           لایهٔ صفحهٔ تک‌محصول — NexusTheme
           منطق AJAX قدیمی حفظ شده: prices / get-stores / getComments /
           getQuestions / priceChart / cart.store / reviews.* / product.comments
           ===================================================================== */
        (function () {
            'use strict';

            var root = document.querySelector('.js-vit-product');
            if (!root) return;

            var FA_D = '۰۱۲۳۴۵۶۷۸۹';
            function fa(s) {
                return String(s == null ? '' : s)
                    .replace(/[0-9]/g, function (d) { return FA_D[+d]; })
                    .replace(/,/g, '٬');
            }
            function csrf() {
                var m = document.querySelector('meta[name="csrf-token"]');
                return m ? m.getAttribute('content') : '';
            }
            function toast(msg) {
                if (window.nxToast) { window.nxToast(msg, null); }
            }

            /* ---------- نمایش بیشتر/کمتر (بلوک‌های nx-clamp) ---------- */
            document.querySelectorAll('[data-moreless]').forEach(function (btn) {
                if (btn.__nxMoreless) return; btn.__nxMoreless = true;
                btn.addEventListener('click', function () {
                    var target = document.querySelector(btn.getAttribute('data-moreless'));
                    if (!target) return;
                    var open = target.classList.toggle('is-open');
                    btn.textContent = open ? 'نمایش کمتر' : 'نمایش بیشتر';
                });
            });

            /* ---------- گالری: لایت‌باکس توسط main.js/data-gallery مدیریت می‌شود ---------- */
            var zoomHint = document.querySelector('.nx-pdp-zoom');
            if (zoomHint) zoomHint.addEventListener('click', function () {
                var m = document.querySelector('.nx-gallery-main img');
                if (m) m.click();
            });

            /* ---------- تب‌های چسبان: scrollspy (اسکرول کلیک را main.js انجام می‌دهد) ---------- */
            var bar = root.parentElement.parentElement.querySelector('.nx-ptabs-wrap .nx-tabs') || document.querySelector('.nx-ptabs-wrap .nx-tabs');
            if (bar) {
                var tabs = Array.prototype.slice.call(bar.querySelectorAll('button[data-tab]'));
                var secs = tabs
                    .map(function (t) { return document.getElementById(t.getAttribute('data-tab')); })
                    .filter(Boolean);
                function setActive(id) {
                    tabs.forEach(function (t) { t.classList.toggle('is-on', t.getAttribute('data-tab') === id); });
                    var on = bar.querySelector('button.is-on');
                    if (on && bar.scrollWidth > bar.clientWidth + 2) {
                        var r = on.getBoundingClientRect(), b2 = bar.getBoundingClientRect();
                        if (r.left < b2.left - 1 || r.right > b2.right + 1) {
                            var delta = (r.left + r.right) / 2 - (b2.left + b2.right) / 2;
                            bar.scrollTo({ left: bar.scrollLeft + delta, behavior: 'smooth' });
                        }
                    }
                }
                if ('IntersectionObserver' in window && secs.length) {
                    var obs = new IntersectionObserver(function (ents) {
                        ents.forEach(function (en) { if (en.isIntersecting) setActive(en.target.id); });
                    }, { rootMargin: '-25% 0px -55% 0px' });
                    secs.forEach(function (s) { obs.observe(s); });
                }
            }

            /* ---------- پوشش‌های صفحه (باز/بستن) — اورلی‌های nx-modal ---------- */
            function openOv(id) {
                var ov = document.getElementById(id);
                if (ov) { ov.classList.add('is-open'); document.body.style.overflow = 'hidden'; }
            }
            function closeOv(ov) {
                if (ov) {
                    ov.classList.remove('is-open');
                    if (!document.querySelector('.nx-modal.is-open,.nx-drawer.is-open,.nx-search-overlay.is-open,.nx-lightbox.is-open')) {
                        document.body.style.overflow = '';
                    }
                }
            }

            var sizeBtn = document.querySelector('[data-vit-size-modal]');
            if (sizeBtn) sizeBtn.addEventListener('click', function () { openOv('vit-size-ov'); });

            /* ---------- اشتراک‌گذاری ---------- */
            document.querySelectorAll('[data-vit-share]').forEach(function (shareBtn) {
                if (shareBtn.__nxShare) return; shareBtn.__nxShare = true;
                shareBtn.addEventListener('click', function () {
                    var box = document.querySelector('.nx-share-links');
                    if (box) box.hidden = !box.hidden;
                });
            });
            document.querySelectorAll('[data-vit-copy-link]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var link = b.getAttribute('data-vit-copy-link');
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(link).then(function () { toast('لینک صفحه کپی شد'); });
                    }
                });
            });

            /* =====================================================
               موتور تنوع — جزیرهٔ nexus_variants_payload + endpoint prices
               ===================================================== */
            var island = document.getElementById('js-product-variants-data');
            if (island === null) {
                island = document.createElement('script');
                island.type = 'application/json';
                island.id = 'js-product-variants-data';
                island.setAttribute('aria-hidden', 'true');
                island.textContent = '[]';
                root.appendChild(island);
            }

            function payload() {
                try { return JSON.parse(island.textContent) || []; } catch (e) { return []; }
            }
            function checkedIds() {
                return Array.prototype.slice.call(root.querySelectorAll('input.variant-selector:checked'))
                    .map(function (i) { return String(i.value); });
            }
            /* «ارزان‌ترین ردیفِ حاوی همهٔ ویژگی‌های انتخاب‌شده» —
               جزیرهٔ payload از قبل ارزان‌ترین‌اول مرتب است ⇒ اولین ردیفِ منطبق. */
            function findRow(ids) {
                var rows = payload();
                if (!ids.length) return rows[0] || null;
                var sub = rows.filter(function (r) {
                    return ids.every(function (id) { return (r.attrs || []).map(String).indexOf(id) !== -1; });
                });
                return sub.length ? sub[0] : null;
            }
            function colorNames() {
                return Array.prototype.slice.call(root.querySelectorAll('.nx-vg-color input.variant-selector:checked'))
                    .map(function (i) {
                        var lbl = i.closest('label');
                        return lbl ? lbl.textContent.trim() : '';
                    }).filter(Boolean);
            }
            function warrantyText(row) {
                var names = row && row.attr_names ? row.attr_names.slice() : [];
                var colors = colorNames();
                var rest = names.filter(function (n) { return colors.indexOf(n) === -1; });
                return rest.length ? rest.join(' ، ') : 'ضمانت اصالت و سلامت فیزیکی کالا';
            }
            /* فاز ۳۰ — متن مشخصات انتخابیِ نوار خرید چسبان: هر گروه ویژگی
               (رنگ/گارانتی/سایز/…) با مقدار انتخابی‌اش؛ گروه‌های ثابتِ
               تک‌گزینه‌ای هم از data-group-name/data-attr-name اینپوت مخفی
               می‌آیند تا خروجی عینِ رندر سرور باشد. */
            function vitStickySpecsText() {
                var parts = [];
                root.querySelectorAll('.nx-vg').forEach(function (grp) {
                    var checked = grp.querySelector('input.variant-selector:checked');
                    if (!checked) return;
                    var lbl = checked.closest('label');
                    var name = lbl ? lbl.textContent.trim() : '';
                    var headEl = grp.querySelector('.nx-vg-label');
                    var groupName = headEl ? headEl.textContent.split(':')[0].trim() : '';
                    if (!groupName || !name) return;
                    if (name.indexOf(groupName + ' ') === 0) name = name.slice(groupName.length + 1);
                    parts.push(groupName + ': ' + name);
                });
                root.querySelectorAll('.js-product-variants-constant input[data-group-name]').forEach(function (inp) {
                    var g = inp.getAttribute('data-group-name');
                    var n = inp.getAttribute('data-attr-name') || '';
                    if (g && n) { parts.push(g + ': ' + n); }
                });
                return parts;
            }
            function setStockUI(stock) {
                var box = root.querySelector('[data-vit-stockbox]');
                if (!box) return;
                var stockText = root.querySelector('.js-vit-stocktext');
                var light = '';
                if (stock > 0 && stock <= 5) {
                    light = '<div class="nx-stockbar"><i style="width:' + Math.min(100, Math.max(10, stock * 20)) + '%"></i></div>' +
                            '<div class="nx-note" style="margin-top:6px">فقط <b class="nx-t-red js-vit-stock">' + fa(stock) + ' عدد</b> در انبار باقی مانده</div>';
                } else if (stock > 0) {
                    light = '<div class="nx-note nx-t-green" style="margin-top:6px;font-weight:800"><svg width="14" height="14" style="vertical-align:-2px"><use href="#i-check"/></svg> موجود در انبار — آماده ارسال</div>';
                } else {
                    light = '<div class="nx-note nx-t-red" style="margin-top:6px;font-weight:800">این تنوع در حال حاضر ناموجود است</div>';
                }
                box.innerHTML = light;
                if (stockText) {
                    stockText.innerHTML = stock > 0 && stock <= 5
                        ? 'فقط <b class="nx-t-red">' + fa(stock) + ' عدد</b> در انبار باقی مانده'
                        : (stock > 0 ? '<span class="nx-t-green" style="font-weight:800">موجود در انبار</span>' : '<span class="nx-t-red" style="font-weight:800">ناموجود</span>');
                }
            }
            /* اعمال هویت فروشندهٔ یک ردیف جزیره روی همهٔ نقاط صفحه:
               خط فروشندهٔ باکس خرید (نام/لینک/لوگو/امتیاز)، ردیف ارسال،
               باکس خرید سریع (qbm-value + مارکر نوع فروشنده) و کارت شناور. */
            function vitAssetUrl(p) {
                if (!p) return '';
                var s = String(p);
                if (s.indexOf('http') === 0 || s.indexOf('//') === 0) return s;
                return (window.BASE_URL || '').replace(/\/$/, '') + '/' + s.replace(/^\//, '');
            }
            function vitApplySellerIdentity(row) {
                var isSeller = !!row.is_seller;
                var name = row.seller_name || '';
                var url = row.seller_url || (window.BASE_URL || '/');

                /* نام + لینک فروشنده (باکس خرید و هر جای دیگری از صفحه) */
                document.querySelectorAll('.js-vit-seller').forEach(function (el) {
                    el.textContent = name;
                    el.setAttribute('href', url);
                });

                /* لوگو/آواتار خط فروشنده */
                document.querySelectorAll('.js-vit-seller-avatar').forEach(function (box) {
                    if (row.seller_logo) {
                        box.innerHTML = '<img src="' + vitAssetUrl(row.seller_logo) + '" alt="' + name + '" width="32" height="32" style="border-radius:11px;object-fit:cover">';
                    } else {
                        var initial = (name || 'ف').charAt(0);
                        box.innerHTML = '<span class="nx-avatar nx-avatar--sm" style="background:var(--volt);color:var(--volt-ink)">' + initial + '</span>';
                    }
                });

                /* امتیاز رضایت فروشنده (فالبک ۴.۸ مثل رندر سرور) */
                var sat = (row.satisfaction === null || row.satisfaction === undefined || row.satisfaction === '') ? 4.8 : (+row.satisfaction || 0);
                document.querySelectorAll('.js-vit-seller-sat').forEach(function (el) {
                    el.textContent = fa(sat.toFixed(1));
                });

                /* ردیف ارسال: فروشندهٔ خارجی / انبار فروشگاه */
                document.querySelectorAll('.js-vit-shipping').forEach(function (el) {
                    var t = isSeller ? el.getAttribute('data-vit-ship-seller') : el.getAttribute('data-vit-ship-site');
                    if (t == null) { t = isSeller ? 'توسط فروشنده' : 'از انبار فروشگاه'; }
                    var icon = el.querySelector('svg');
                    el.textContent = t;
                    if (icon) { el.insertBefore(icon, el.firstChild); }
                });

                /* باکس خرید سریع: مارکر نوع فروشنده + لینک + نام */
                var qbm = root.querySelector('.js-mini-buy-box .qbm-value');
                if (qbm) {
                    qbm.textContent = name;
                    qbm.setAttribute('data-vit-is-seller', isSeller ? 'seller' : 'site');
                    qbm.setAttribute('data-vit-seller-url', url);
                }
            }
            function applyRow(row) {
                if (!row) return;
                /* فقط نود متنیِ عدد عوض می‌شود تا تگ smallِ «تومان» حفظ بماند */
                document.querySelectorAll('.js-vit-price').forEach(function (el) {
                    var num = el.firstChild;
                    if (num && num.nodeType === 3) { num.nodeValue = fa(row.sale) + ' '; }
                    else { el.textContent = fa(row.sale); }
                });
                document.querySelectorAll('.js-vit-old').forEach(function (el) {
                    if (row.discount && +row.discount > 0) { el.textContent = fa(row.price); el.hidden = false; el.style.display = ''; }
                    else { el.hidden = true; el.style.display = 'none'; }
                });
                document.querySelectorAll('.js-vit-off').forEach(function (el) {
                    if (row.discount && +row.discount > 0) { el.textContent = '٪' + fa(row.discount); el.hidden = false; el.style.display = ''; }
                    else { el.hidden = true; el.style.display = 'none'; }
                });
                setStockUI(+row.stock || 0);
                document.querySelectorAll('.js-vit-warranty').forEach(function (el) {
                    var icon = el.querySelector('svg');
                    el.textContent = warrantyText(row);
                    if (icon) el.insertBefore(icon, el.firstChild);
                });
                /* فاز ۳۰ — نوار خرید چسبان: فقط مشخصات انتخابی (بدون عنوان محصول) */
                document.querySelectorAll('.js-vit-sticky-specs').forEach(function (el) {
                    var parts = vitStickySpecsText();
                    el.textContent = parts.join(' | ');
                    el.style.display = parts.length ? '' : 'none';
                });
                document.querySelectorAll('.js-vit-cart-btn').forEach(function (btn) {
                    btn.setAttribute('data-price_id', row.id);
                    if (+row.stock <= 0) { btn.setAttribute('disabled', 'disabled'); btn.style.opacity = '.6'; }
                    else { btn.removeAttribute('disabled'); btn.style.opacity = ''; }
                });
                /* کارت شناور: هم‌گام‌سازی دات‌های رنگ + نام رنگ انتخابی */
                var vitColorName = colorNames()[0] || '';
                document.querySelectorAll('.js-vit-colorname').forEach(function (el) { el.textContent = vitColorName; });
                document.querySelectorAll('.nx-fdot[data-vit-color-id]').forEach(function (dot) {
                    dot.classList.toggle('on', (row.attrs || []).map(String).indexOf(dot.getAttribute('data-vit-color-id')) !== -1);
                });
                /* همگام‌سازی هویت فروشندهٔ تنوع از جزیرهٔ داده.
                   ریشهٔ باگ «قیمتِ تنوع فروشنده می‌آمد ولی نامِ فروشنده نامِ خودِ
                   سایت می‌ماند»: تا پیش از این نام فروشنده فقط از پاسخ AJAX
                   prices می‌آمد که ارزان‌ترین ردیفِ ابرمجموعه را انتخاب می‌کرد،
                   نه دقیقاً همان تنوع؛ حالا ردیف جزیره خودش هویت فروشنده را
                   حمل می‌کند و قیمت و نام همیشه از یک ردیف واحد اعمال می‌شوند. */
                if (row.is_seller !== undefined && row.seller_name) {
                    vitApplySellerIdentity(row);
                }
                /* نشان «N فروشنده دیگر» با تعویض تنوع همان لحظه از
                   ردیف جزیره (row.others) به‌روز می‌شود؛ صفر ⇒ مخفی */
                var vitOthers = +row.others || 0;
                document.querySelectorAll('.js-vit-others').forEach(function (el) {
                    var cnt = el.querySelector('.js-vit-others-count');
                    if (cnt) { cnt.textContent = fa(vitOthers); }
                    if (vitOthers > 0) { el.hidden = false; el.style.display = ''; }
                    else { el.hidden = true; el.style.display = 'none'; }
                });
                /* سربرگ گروه‌ها: نام تنوع انتخاب‌شده */
                root.querySelectorAll('.nx-vg').forEach(function (grp) {
                    var checked = grp.querySelector('input.variant-selector:checked');
                    var strong = grp.querySelector('.nx-vg-label b');
                    if (checked && strong) {
                        var lbl = checked.closest('label');
                        var name = lbl ? lbl.textContent.trim() : '';
                        var headEl = strong.getAttribute('id');
                        var groupName = grp.querySelector('.nx-vg-label').textContent.split(':')[0].trim();
                        if (headEl && name && name.indexOf(groupName + ' ') === 0) name = name.slice(groupName.length + 1);
                        strong.textContent = name;
                    }
                });
            }
            function syncFromIsland() { applyRow(findRow(checkedIds())); }

            /* انتخاب لحظه‌ای چیپ: کلاس is-on همان لحظهٔ کلیک اعمال
               می‌شود؛ قبلاً فقط در پاسخ سرور ست می‌شد و حس تأخیر می‌داد */
            function markChipsInstant(input) {
                if (!input || !input.name) return;
                root.querySelectorAll('input.variant-selector[name="' + input.name + '"]').forEach(function (inp) {
                    var lbl = inp.closest('label');
                    if (!lbl) return;
                    lbl.classList.toggle('is-on', inp.checked && !inp.disabled);
                });
            }

            root.addEventListener('change', function (e) {
                if (!e.target.matches || !e.target.matches('input.variant-selector')) return;
                markChipsInstant(e.target);
                syncFromIsland();
                fetchPrices(checkedIds());
                refreshSellers();
            });

            /* دات‌های رنگ کارت شناور کلیک‌پذیرند: انتخاب رنگ، همان
               انتخابگر اصلی را به‌کار می‌اندازد (کارتی و صفحه با هم عوض می‌شوند) */
            document.querySelectorAll('.nx-fdot[data-vit-color-id]').forEach(function (dot) {
                dot.addEventListener('click', function () {
                    var id = dot.getAttribute('data-vit-color-id');
                    var inp = root.querySelector('input.variant-selector[value="' + id + '"]');
                    if (!inp || inp.disabled || inp.checked) return;
                    inp.checked = true;
                    inp.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });

            var priceSeq = 0;
            function fetchPrices(ids) {
                var url = root.getAttribute('data-prices-url');
                if (!url) return;
                /* به‌جای حذف درخواست هنگام تعویض سریع، شمارهٔ نسخه: همیشه آخرین
                   انتخاب اعمال می‌شود و پاسخ‌های کهنه نادیده گرفته می‌شوند */
                var seq = ++priceSeq;
                var u = new URL(url, window.location.origin);
                ids.forEach(function (id) { u.searchParams.append('groups[]', id); });
                fetch(u.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        if (seq !== priceSeq) return; /* کاربر تنوع دیگری انتخاب کرده — پاسخ کهنه */
                        var doc = new DOMParser().parseFromString(html, 'text/html');
                        /* هم‌گام‌سازی وضعیت چک/دیزبل چیپ‌ها از پاسخ سرور */
                        doc.querySelectorAll('input.variant-selector').forEach(function (inp) {
                            var mine = root.querySelector('input.variant-selector[name="' + inp.getAttribute('name') + '"][value="' + inp.getAttribute('value') + '"]');
                            if (!mine) return;
                            mine.disabled = inp.disabled;
                            mine.checked = inp.checked;
                            var lbl = mine.closest('label');
                            if (lbl) {
                                lbl.classList.toggle('is-on', inp.checked);
                                lbl.style.opacity = inp.disabled ? '.45' : '';
                                lbl.style.cursor = inp.disabled ? 'not-allowed' : '';
                            }
                        });
                        /* پنهان‌سازی تنوع‌های ناموجود پس از تعویض تنوع:
                           چیپ‌هایی که سرور در پاسخ رندر نکرده (ناموجود برای ترکیبِ
                           جدید) از صفحه حذف می‌شوند و گروهی که هیچ چیپی نداشته باشد
                           کلاً پنهان می‌شود؛ چیپ‌هایی که در پاسخ هستند اما قبلاً
                           پنهان بوده‌اند دوباره نمایان می‌شوند. */
                        (function () {
                            var respNames = {};
                            doc.querySelectorAll('input.variant-selector').forEach(function (inp) {
                                respNames[inp.getAttribute('name')] = true;
                            });
                            root.querySelectorAll('input.variant-selector').forEach(function (mine) {
                                var nm = mine.getAttribute('name');
                                var inResp = !!respNames[nm];
                                var lbl = mine.closest('label');
                                if (!inResp) {
                                    /* کل گروه در پاسخ رندر نشده — بلوک گروه پنهان شود */
                                    var grp = mine.closest('.nx-vg');
                                    if (grp) { grp.hidden = true; }
                                    mine.checked = false;
                                    return;
                                }
                                var respInput = doc.querySelector('input.variant-selector[name="' + nm + '"][value="' + mine.getAttribute('value') + '"]');
                                if (lbl) { lbl.hidden = !respInput; }
                                if (!respInput) {
                                    mine.checked = false;
                                    mine.disabled = true;
                                } else {
                                    var grplbl = respInput.closest('label');
                                    if (grplbl && lbl) {
                                        lbl.classList.toggle('is-on', grplbl.classList.contains('is-on'));
                                    }
                                }
                            });
                        })();
                        /* جزیرهٔ تنوع‌های تازه از سرور */
                        var isl = doc.getElementById('js-product-variants-data');
                        if (isl && island) { island.textContent = isl.textContent; }
                        /* نام فروشندهٔ تنوع جدید از کارت خرید سریع سرور (+ لینک فروشگاه فروشنده) */
                        var sellerEl = doc.querySelector('.js-mini-buy-box .qbm-value');
                        if (sellerEl) {
                            var sellerUrl = sellerEl.getAttribute('data-vit-seller-url');
                            document.querySelectorAll('.js-vit-seller').forEach(function (el) {
                                el.textContent = sellerEl.textContent.trim();
                                if (sellerUrl) { el.setAttribute('href', sellerUrl); }
                            });
                        }
                        /* همگام‌سازی ردیف «ارسال» (باکس خرید + کارت شناور)
                           با فروشندهٔ تنوع جدید (سایت / فروشندهٔ خارجی) */
                        var sellerTypeEl = doc.querySelector('.js-mini-buy-box [data-vit-is-seller]');
                        if (sellerTypeEl) {
                            var isSeller = sellerTypeEl.getAttribute('data-vit-is-seller') === 'seller';
                            document.querySelectorAll('.js-vit-shipping').forEach(function (el) {
                                var t = isSeller ? el.getAttribute('data-vit-ship-seller') : el.getAttribute('data-vit-ship-site');
                                if (t == null) { t = isSeller ? 'توسط فروشنده' : 'از انبار فروشگاه'; }
                                var icon = el.querySelector('svg');
                                el.textContent = t;
                                if (icon) { el.insertBefore(icon, el.firstChild); }
                            });
                        }
                        syncFromIsland();
                    })
                    .catch(function () { /* Endpoint قدیمی؛ شکست شبکه نباید صفحه را بشکند */ });
            }

            /* =====================================================
               فروشندگان — endpoint قدیمی front.products.get_stores
               ===================================================== */
            function renderStoresHtml(html) {
                var list = document.querySelector('.js-vit-stores-list');
                if (!list) return;
                var doc;
                try { doc = new DOMParser().parseFromString(html, 'text/html'); } catch (e) { return; }
                var trs = doc.querySelectorAll('tr.table-suppliers-row');
                var out = [];
                trs.forEach(function (tr, idx) {
                    var nameEl = tr.querySelector('h6 a');
                    var name = nameEl ? nameEl.textContent.trim() : '';
                    var url = (nameEl && nameEl.getAttribute('href') && nameEl.getAttribute('href') !== '#') ? nameEl.getAttribute('href') : null;
                    var tds = tr.querySelectorAll('td');
                    var guarantee = tds[2] ? tds[2].textContent.trim() : '—';
                    var oldEl = tds[3] ? tds[3].querySelector('del') : null;
                    var newEl = tds[3] ? tds[3].querySelector('.fw-bold') : null;
                    var satisEl = tr.querySelector('.text-success');
                    var btn = tr.querySelector('.add-to-cart');
                    var color = ['#ff2d78', '#38e1ff', '#2ef08e', '#ffb020'][idx % 4];
                    var chips = '<span class="nx-badge nx-badge--green">کالای اصل</span>';
                    if (satisEl && satisEl.textContent.trim()) {
                        chips += '<span class="nx-badge nx-badge--cyan">' + fa(satisEl.textContent.trim()) + '٪ رضایت</span>';
                    }
                    out.push(
                        '<div class="nx-store-row' + (idx > 2 ? ' nx-store-hidden' : '') + '">' +
                            '<div class="nx-store-id">' +
                                '<span class="nx-avatar" style="background:' + color + ';color:var(--volt-ink)">' + (name ? name.charAt(0) : 'ف') + '</span>' +
                                '<div><b class="nx-store-name">' + (url ? '<a href="' + url + '">' + name + '</a>' : name) + '</b>' +
                                '<div class="nx-store-chips">' + chips + '</div></div>' +
                            '</div>' +
                            '<div class="nx-store-guarantee"><svg><use href="#i-shield"/></svg> ' + (guarantee || '—') + '</div>' +
                            '<div class="nx-store-price">' +
                                (oldEl ? '<span class="old">' + fa(oldEl.textContent.trim()) + '</span>' : '') +
                                '<b class="new">' + (newEl ? fa(newEl.textContent.trim()) : '—') + ' <small>تومان</small></b>' +
                            '</div>' +
                            '<button type="button" class="nx-btn nx-btn--primary nx-btn--sm add-to-cart"' +
                                (btn ? ' data-price_id="' + btn.getAttribute('data-price_id') + '" data-action="' + btn.getAttribute('data-action') + '" data-product="' + (btn.getAttribute('data-product') || '') + '"' : ' disabled') +
                                '>افزودن به سبد خرید</button>' +
                        '</div>'
                    );
                });
                if (out.length) { list.innerHTML = out.join(''); }
                else { list.innerHTML = '<div class="nx-note">هیچ فروشنده‌ای برای این تنوع یافت نشد.</div>'; }
                var cnt = doc.querySelector('input[name="count_stores"]');
                setSellerCount(cnt ? (+cnt.value || 0) : out.length);
                /* دکمهٔ «فروشندگان بیشتر» با تعداد ردیف‌های پاسخ هماهنگ
                   می‌شود و حالت باز قبلی ریست می‌شود */
                var moreWrap = document.querySelector('[data-vit-stores-more-wrap]');
                if (moreWrap) {
                    var moreBtn = moreWrap.querySelector('[data-vit-stores-more]');
                    if (moreBtn) { moreBtn.innerHTML = 'مشاهده فروشندگان بیشتر <svg width="14" height="14"><use href="#i-chev-down"/></svg>'; }
                    moreWrap.hidden = out.length <= 3;
                }
            }
            function setSellerCount(n) {
                var rowLink = document.getElementById('seller-count-row');
                var span = document.querySelector('.js-seller-count');
                if (span) span.textContent = fa(n);
                if (rowLink) rowLink.hidden = !n;
            }
            var storesSeq = 0;
            function refreshSellers() {
                if ((root.getAttribute('data-multi-vendor') || 'false') !== 'true') return;
                var storesAction = document.getElementById('get-stores');
                if (!storesAction) return;
                var first = root.querySelector('.nx-vg input.variant-selector:checked');
                if (!first) return;
                var secStores = document.getElementById('sec-stores');
                /* شمارهٔ نسخه به‌جای قفل: تعویض سریع تنوع
                   همیشه آخرین انتخاب را نمایش می‌دهد */
                var seq = ++storesSeq;
                var fd = new FormData();
                fd.append('product_id', root.getAttribute('data-product-id'));
                fd.append('color_id', first.value);
                /* کل ترکیب انتخابی — سرور فروشندگانِ «همان تنوع» را برمی‌گرداند و
                   وقتی فقط یک فروشنده وجود دارد has_stores=false ⇒ کل بخش مخفی */
                checkedIds().forEach(function (id) { fd.append('groups[]', id); });
                fetch(storesAction.getAttribute('data-action'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: fd
                })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (seq !== storesSeq) return;
                        if (res && res.has_stores && res.html) {
                            if (secStores) { secStores.hidden = false; secStores.classList.add('in'); }
                            renderStoresHtml(res.html);
                        } else {
                            /* تنوع تک‌فروشنده: کل بخش به‌جای پیام خالی مخفی می‌شود */
                            if (secStores) { secStores.hidden = true; }
                            setSellerCount(0);
                        }
                    })
                    .catch(function () { /* خطای شبکه نباید صفحه را بشکند */ });
            }

            /* نمایش/بستن فروشندگان بیشتر */
            var moreStoresBtn = document.querySelector('[data-vit-stores-more]');
            if (moreStoresBtn) moreStoresBtn.addEventListener('click', function () {
                var hidden = document.querySelectorAll('.js-vit-stores-list .nx-store-hidden');
                var closing = hidden.length && hidden[0].style.display !== 'flex';
                hidden.forEach(function (row) { row.style.display = closing ? 'flex' : ''; });
                moreStoresBtn.innerHTML = closing
                    ? 'نمایش کمتر <svg width="14" height="14"><use href="#i-chev-down"/></svg>'
                    : 'مشاهده فروشندگان بیشتر <svg width="14" height="14"><use href="#i-chev-down"/></svg>';
            });

            /* =====================================================
               افزودن به سبد — endpoint قدیمی front.cart.store
               ===================================================== */
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.add-to-cart');
                if (!btn) return;
                if (!btn.hasAttribute('data-action') || !btn.hasAttribute('data-price_id')) return;
                e.preventDefault();
                var fd = new FormData();
                fd.append('quantity', '1');
                fd.append('price_id', btn.getAttribute('data-price_id'));
                fetch(btn.getAttribute('data-action'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: fd
                })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res && res.status === 'success') {
                            toast('با موفقیت به سبد خرید اضافه شد');
                            if (res.cart_count != null) {
                                /* بج سبد سراسری — nx-app.js (data-cart-count در هدر nx) */
                                if (window.nxSetCartCount) { window.nxSetCartCount(+res.cart_count); }
                                else {
                                    document.querySelectorAll('[data-cart-count]').forEach(function (b) {
                                        b.textContent = fa(res.cart_count);
                                        b.style.display = +res.cart_count > 0 ? 'grid' : 'none';
                                    });
                                }
                            }
                        } else {
                            toast((res && res.message) ? res.message : 'خطا در افزودن به سبد');
                        }
                    })
                    .catch(function () { toast('خطا در ارتباط با سرور'); });
            });

            /* =====================================================
               اطلاع از موجودی — endpoint قدیمی stock-notify
               ===================================================== */
            var notifyBtn = document.getElementById('stock_notify_btn');
            function postStockNotify(data, done) {
                var fd = new FormData();
                Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
                fetch((window.BASE_URL || '') + '/stock-notify', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: fd
                })
                    .then(function () { done && done(); })
                    .catch(function () { toast('خطا در ارتباط با سرور'); });
            }
            if (notifyBtn) {
                notifyBtn.addEventListener('click', function () {
                    if (notifyBtn.getAttribute('data-user')) {
                        postStockNotify({ product_id: notifyBtn.getAttribute('data-product') }, function () {
                            toast('نام شما در لیست اطلاع از موجودی این محصول قرار گرفت.');
                        });
                    } else {
                        openOv('vit-stock-ov');
                    }
                });
            }
            var sendStockBtn = document.getElementById('sendStockNotifyBtn');
            if (sendStockBtn) {
                sendStockBtn.addEventListener('click', function () {
                    var pid = notifyBtn ? notifyBtn.getAttribute('data-product') : root.getAttribute('data-product-id');
                    var name = document.getElementById('stock-name');
                    var mobile = document.getElementById('stock-mobile');
                    postStockNotify({ product_id: pid, name: name ? name.value : '', mobile: mobile ? mobile.value : '' }, function () {
                        closeOv(document.getElementById('vit-stock-ov'));
                        toast('نام شما در لیست اطلاع از موجودی این محصول قرار گرفت.');
                    });
                });
            }

            /* =====================================================
               نمودار قیمت — endpoint قدیمی front.products.priceChart
               ===================================================== */
            var chartBox = document.getElementById('chart');
            if (chartBox) {
                var chartLabels = document.querySelectorAll('#chart-prices-label label');
                function drawChart(data) {
                    /* data: {1:{date,price,discount_price},...30:...} — 1 = دیروز … 30 = ۳۰ روز قبل */
                    var days = [];
                    for (var d = 30; d >= 1; d--) { if (data[d] && data[d].price != null) days.push(data[d]); }
                    var emptyEl = document.getElementById('empty-chart');
                    if (!days.length) {
                        chartBox.innerHTML = '';
                        if (emptyEl) emptyEl.style.display = 'block';
                        return;
                    }
                    if (emptyEl) emptyEl.style.display = 'none';
                    var prices = [], sales = [];
                    days.forEach(function (p) { prices.push(+p.price); if (p.discount_price != null) sales.push(+p.discount_price); });
                    var all = prices.concat(sales);
                    var min = Math.min.apply(null, all), max = Math.max.apply(null, all);
                    if (max === min) { max = min + 1; }
                    var W = 600, H = 220, PAD = 26;
                    function pt(i, v, len) {
                        var x = PAD + (i * (W - PAD * 2)) / Math.max(1, len - 1);
                        var y = H - PAD - ((v - min) * (H - PAD * 2)) / (max - min);
                        return x.toFixed(1) + ',' + y.toFixed(1);
                    }
                    function line(vals, color, dash) {
                        var pts = vals.map(function (v, i) { return pt(i, v, vals.length); }).join(' ');
                        return '<polyline fill="none" stroke="' + color + '" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"' + (dash ? ' stroke-dasharray="5 4"' : '') + ' points="' + pts + '"/>';
                    }
                    var svg = '<svg viewBox="0 0 ' + W + ' ' + H + '" preserveAspectRatio="none">' +
                        '<line x1="' + PAD + '" y1="' + (H - PAD) + '" x2="' + (W - PAD) + '" y2="' + (H - PAD) + '" stroke="var(--line)"/>' +
                        line(prices, 'var(--red)', false) +
                        (sales.length === prices.length && sales.length ? line(sales, 'var(--amber)', true) : '') +
                        '<text x="' + (W - PAD) + '" y="' + (H - 6) + '" text-anchor="end" font-size="10" fill="var(--muted)">' + days[days.length - 1].date + '</text>' +
                        '<text x="' + PAD + '" y="' + (H - 6) + '" font-size="10" fill="var(--muted)">' + days[0].date + '</text>' +
                        '</svg>';
                    chartBox.innerHTML = svg;
                }
                function loadChart(label) {
                    chartLabels.forEach(function (l) { l.classList.toggle('on', l === label); });
                    var titleEl = document.getElementById('selected-chart-price-title');
                    if (titleEl) titleEl.textContent = label.getAttribute('data-title') || titleEl.textContent;
                    fetch(label.getAttribute('data-action'), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                        .then(function (r) { return r.json(); })
                        .then(function (res) { drawChart(res.data || {}); })
                        .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                }
                chartLabels.forEach(function (l) { l.addEventListener('click', function () { loadChart(l); }); });
                if (chartLabels.length) loadChart(chartLabels[0]);
            }

            /* =====================================================
               مرتب‌سازی دیدگاه‌ها — endpoint قدیمی front.products.getComments
               ===================================================== */
            function buildReviewCard(article) {
                var author = article.querySelector('.review-author');
                var authorName = author ? author.textContent.trim() : 'کاربر مهمان';
                var dateEl = article.querySelector('.review-meta');
                var date = dateEl ? dateEl.textContent.replace(/^\s*[^A-Za-zآ-ی]*/, '').trim() : (dateEl ? dateEl.textContent.trim() : '');
                var ratingEl = article.querySelector('.rating-badge');
                var rating = ratingEl ? parseFloat(ratingEl.textContent) : 0;
                var suggestEl = article.querySelector('.user-suggest');
                var suggestText = suggestEl ? suggestEl.textContent.trim() : '';
                var suggestNeg = suggestEl ? suggestEl.classList.contains('suggest-no') : false;
                var storeBadge = article.querySelector('.store-badge');
                var body = article.querySelector('.review-body');
                var points = Array.prototype.slice.call(article.querySelectorAll('.review-point'));
                var likeBtn = article.querySelector('.btn-like.likes-count');
                var dislikeBtn = article.querySelector('.btn-like.dislikes-count');
                var buyerBadge = article.querySelector('.buyer-badge');
                var html = '<div class="nx-review-card">' +
                    '<div class="nx-review-head"><span class="nx-avatar" style="background:#ff2d78;color:var(--volt-ink)">' + authorName.charAt(0) + '</span>' +
                    '<div><b>' + authorName + '</b><span>' + date + '</span></div>' +
                    '<span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>' + fa(rating) + '</span></div>';
                if (suggestText || (storeBadge && storeBadge.textContent.trim())) {
                    html += '<div class="nx-rbuy">';
                    if (suggestText) {
                        html += '<span class="nx-rb-chip ' + (suggestNeg ? 'is-no' : 'is-ok') + '"><svg><use href="#i-' + (suggestNeg ? 'x' : 'check') + '"/></svg> ' + suggestText + '</span>';
                    }
                    if (storeBadge && storeBadge.textContent.trim()) {
                        html += '<span class="nx-rb-chip"><svg><use href="#i-store"/></svg> ' + storeBadge.textContent.trim() + '</span>';
                    }
                    html += '</div>';
                }
                if (points.length) {
                    html += '<div class="nx-rattribs">';
                    points.forEach(function (p) {
                        var neg = p.classList.contains('point-negative');
                        html += '<span class="nx-rattr ' + (neg ? 'neg' : 'pos') + '"><svg><use href="#i-' + (neg ? 'x' : 'check') + '"/></svg> ' + p.textContent.trim() + '</span>';
                    });
                    html += '</div>';
                }
                if (body) html += '<p class="nx-review-body">' + body.innerHTML + '</p>';
                if (likeBtn || dislikeBtn) {
                    html += '<div class="nx-review-foot"><div class="nx-comments-likes">';
                    if (likeBtn) {
                        html += '<button type="button" class="nx-like btn-like likes-count" data-action="' + (likeBtn.getAttribute('data-action') || '') + '" data-counter="' + (likeBtn.getAttribute('data-counter') || '0') + '">' +
                            '<svg><use href="#i-check"/></svg> مفید بود <span>' + fa(likeBtn.getAttribute('data-counter') || '0') + '</span></button>';
                    }
                    if (dislikeBtn) {
                        html += '<button type="button" class="nx-like btn-like dislikes-count" data-action="' + (dislikeBtn.getAttribute('data-action') || '') + '" data-counter="' + (dislikeBtn.getAttribute('data-counter') || '0') + '">' +
                            '<svg><use href="#i-x"/></svg> <span>' + fa(dislikeBtn.getAttribute('data-counter') || '0') + '</span></button>';
                    }
                    html += '</div>';
                    if (buyerBadge) html += '<span class="nx-badge nx-badge--green">خرید تأییدشده</span>';
                    html += '</div>';
                }
                html += '</div>';
                return html;
            }
            function buildPagination(pager) {
                if (!pager) return '';
                var links = Array.prototype.slice.call(pager.querySelectorAll('a[href]'));
                if (!links.length) return '';
                function pageNum(a) {
                    var m = (a.getAttribute('href') || '').match(/page=(\d+)/);
                    return m ? +m[1] : null;
                }
                function isPrev(a) {
                    return a.getAttribute('rel') === 'prev' || /قبلی|صفحه قبل/.test(a.textContent + ' ' + (a.getAttribute('aria-label') || ''));
                }
                function isNext(a) {
                    return a.getAttribute('rel') === 'next' || /بعدی|صفحه بعد/.test(a.textContent + ' ' + (a.getAttribute('aria-label') || ''));
                }
                var nums = links.map(pageNum).filter(function (n) { return n; });
                if (!nums.length) return '';
                var cur = Math.min.apply(null, nums.filter(function (n) { return n > 1; }).concat([nums[0]]));
                var max = Math.max.apply(null, nums);
                var html = '<nav class="nx-pagination" style="margin-top:18px" aria-label="صفحه‌بندی">';
                var prev = links.find(isPrev);
                if (prev) html += '<a href="' + prev.getAttribute('href') + '" aria-label="صفحه قبل"><svg width="16" height="16"><use href="#i-chev-right"/></svg></a>';
                for (var p = 1; p <= max; p++) {
                    if (p === cur) { html += '<a href="' + (links.filter(function (a) { return pageNum(a) === p; })[0] || { getAttribute: function () { return '?page=' + p; } }).getAttribute('href') + '" class="is-on" aria-current="page">' + fa(p) + '</a>'; }
                    else {
                        var match = links.filter(function (a) { return pageNum(a) === p; })[0];
                        html += '<a href="' + (match ? match.getAttribute('href') : '?page=' + p) + '">' + fa(p) + '</a>';
                    }
                }
                var next = links.find(isNext);
                if (next) html += '<a href="' + next.getAttribute('href') + '" aria-label="صفحه بعد"><svg width="16" height="16"><use href="#i-chev-left"/></svg></a>';
                html += '</nav>';
                return html;
            }
            var reviewList = document.querySelector('.js-vit-review-list');
            var reviewPagerWrap = reviewList ? reviewList.closest('#product-reviews-list').parentElement : null;
            document.querySelectorAll('[data-review-sort]').forEach(function (tabBtn) {
                tabBtn.addEventListener('click', function () {
                    document.querySelectorAll('[data-review-sort]').forEach(function (b) { b.classList.toggle('is-on', b === tabBtn); });
                    var sortInput = document.querySelector('input[name="sortComment"]');
                    if (sortInput) sortInput.value = tabBtn.getAttribute('data-review-sort');
                    var urlInput = document.querySelector('input[name="UrlGetComment"]');
                    if (!urlInput || !reviewList) return;
                    var u = new URL(urlInput.value, window.location.origin);
                    u.searchParams.append('product_id', root.getAttribute('data-product-id'));
                    u.searchParams.append('sortComment', tabBtn.getAttribute('data-review-sort'));
                    fetch(u.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
                        .then(function (r) { return r.text(); })
                        .then(function (html) {
                            var doc = new DOMParser().parseFromString(html, 'text/html');
                            var cards = Array.prototype.slice.call(doc.querySelectorAll('.review-article'))
                                .map(buildReviewCard);
                            reviewList.innerHTML = cards.length ? cards.join('') :
                                '<div class="nx-qa-item"><div class="q"><svg><use href="#i-help"/></svg> هنوز هیچ دیدگاهی برای این حالت ثبت نشده است.</div></div>';
                            var pager = doc.querySelector('.paginationPager');
                            var oldPager = reviewPagerWrap ? reviewPagerWrap.querySelector('.nx-pagination') : null;
                            if (oldPager) oldPager.remove();
                            if (reviewPagerWrap && pager) reviewPagerWrap.insertAdjacentHTML('beforeend', buildPagination(pager));
                        })
                        .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                });
            });

            /* =====================================================
               مرتب‌سازی پرسش‌ها — endpoint قدیمی front.products.getQuestions
               ===================================================== */
            var qaBox = document.querySelector('.nx-qa');
            if (qaBox) {
                /* مرتب‌سازی پرسش‌ها — قرارداد کامپوننت: ul#myTab > li[data-id] > a */
                qaBox.querySelectorAll('#myTab [data-id]').forEach(function (item) {
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        var link = item.querySelector('a');
                        qaBox.querySelectorAll('#myTab a').forEach(function (l) { l.classList.remove('is-on'); });
                        if (link) link.classList.add('is-on');
                        var urlInput = qaBox.querySelector('input[name="UrlGetQuestions"]');
                        if (!urlInput) return;
                        var u = new URL(urlInput.value, window.location.origin);
                        u.searchParams.append('product_id', root.getAttribute('data-product-id'));
                        u.searchParams.append('sortComment', item.getAttribute('data-id') || 'new');
                        fetch(u.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
                            .then(function (r) { return r.text(); })
                            .then(function (html) {
                                var doc = new DOMParser().parseFromString(html, 'text/html');
                                var items = Array.prototype.slice.call(doc.querySelectorAll('.qa-article')).map(function (art) {
                                    var q = art.querySelector('.question-body');
                                    var answers = Array.prototype.slice.call(art.querySelectorAll('.answer'));
                                    var meta = art.querySelector('.qa-question-meta');
                                    var likeBtn = art.querySelector('.btn-like.likes-count');
                                    var dislikeBtn = art.querySelector('.btn-like.dislikes-count');
                                    var html2 = '<div class="nx-qa-item"><div class="q"><svg><use href="#i-help"/></svg> ' + (q ? q.innerHTML : '') + '</div>';
                                    if (meta) html2 += '<div class="qa-question-meta" style="margin:8px 0 0 26px;display:inline-flex;align-items:center;gap:12px;flex-wrap:wrap;font-size:11px;color:var(--muted);font-weight:700">' + meta.innerHTML + '</div>';
                                    answers.forEach(function (a) {
                                        var p = a.querySelector('p');
                                        var nameEl = a.querySelector('.question-answer-name');
                                        html2 += '<div class="a">' + (nameEl ? nameEl.innerHTML + ' ' : 'پاسخ ') + (p ? p.innerHTML : '') + '</div>';
                                    });
                                    if (likeBtn || dislikeBtn) {
                                        html2 += '<div class="nx-comments-likes" style="margin-top:10px">';
                                        if (likeBtn) html2 += '<button type="button" class="nx-like btn-like likes-count" data-action="' + likeBtn.getAttribute('data-action') + '" data-counter="' + likeBtn.getAttribute('data-counter') + '"><svg><use href="#i-check"/></svg> مفید بود <span>' + fa(likeBtn.getAttribute('data-counter')) + '</span></button> ';
                                        if (dislikeBtn) html2 += '<button type="button" class="nx-like btn-like dislikes-count" data-action="' + dislikeBtn.getAttribute('data-action') + '" data-counter="' + dislikeBtn.getAttribute('data-counter') + '"><svg><use href="#i-x"/></svg> <span>' + fa(dislikeBtn.getAttribute('data-counter')) + '</span></button>';
                                        html2 += '</div>';
                                    }
                                    html2 += '</div>';
                                    return html2;
                                });
                                var target = qaBox.querySelector('#product-comment-list');
                                if (target) {
                                    target.innerHTML = items.length ? items.join('') : '<div class="nx-empty" style="margin-top:14px"><svg><use href="#i-help"/></svg>هیچ پرسشی برای این محصول ثبت نشده است.</div>';
                                    var pager = doc.querySelector('.paginationPager');
                                    target.insertAdjacentHTML('beforeend', buildPagination(pager));
                                }
                            })
                            .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                    });
                });

                /* فرم ثبت پرسش — endpoint قدیمی front.product.comments (AJAX) */
                var qaForm = document.getElementById('comments-form');
                if (qaForm) {
                    qaForm.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var fd = new FormData(qaForm);
                        fetch(qaForm.getAttribute('action'), {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: fd
                        })
                            .then(function (r) { return r.json(); })
                            .then(function (res) {
                                if (res && res.status === 'success') {
                                    qaForm.reset();
                                    var replay = qaForm.querySelector('.comment-replay-to');
                                    var cid = qaForm.querySelector('input[name="comment_id"]');
                                    if (replay) replay.style.display = 'none';
                                    if (cid) cid.value = '';
                                    toast('پرسش شما ثبت شد و پس از تأیید نمایش داده می‌شود');
                                } else {
                                    toast('خطا در ثبت پرسش');
                                }
                            })
                            .catch(function () { toast('خطا در ارتباط با سرور'); });
                    });
                    /* پاسخ به پرسش — همان هوک‌های قدیمی .js-add-answer-btn */
                    qaBox.addEventListener('click', function (e) {
                        var replyBtn = e.target.closest('.js-add-answer-btn');
                        if (!replyBtn) return;
                        e.preventDefault();
                        var cid = qaForm.querySelector('input[name="comment_id"]');
                        var replay = qaForm.querySelector('.comment-replay-to');
                        var ta = qaForm.querySelector('textarea[name="body"]');
                        if (replyBtn.getAttribute('data-id') && cid) cid.value = replyBtn.getAttribute('data-id');
                        if (replay) {
                            replay.style.display = 'block';
                            var spanEl = replay.querySelector('.reply-user-name');
                            if (spanEl) spanEl.textContent = replyBtn.getAttribute('data-name') || 'این پرسش';
                            var cancel = replay.querySelector('a');
                            if (cancel) {
                                cancel.onclick = function (ev) {
                                    ev.preventDefault();
                                    replay.style.display = 'none';
                                    if (cid) cid.value = '';
                                    return false;
                                };
                            }
                        }
                        if (ta) ta.focus();
                    });
                }
            }

            /* =====================================================
               لایک/دیسلایک دیدگاه‌ها و پاسخ‌ها — endpoint های قدیمی
               ===================================================== */
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.btn-like');
                if (!btn) return;
                var action = btn.getAttribute('data-action');
                if (!action) return;
                e.preventDefault();
                var likeBtn = btn.classList.contains('likes-count');
                fetch(action, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        var rev = res && res.review ? res.review : null;
                        var wrap = btn.closest('.nx-comments-likes,.comments-likes');
                        if (rev && wrap) {
                            var lk = wrap.querySelector('.likes-count span'), dk = wrap.querySelector('.dislikes-count span');
                            if (lk) lk.textContent = fa(rev.likes_count != null ? rev.likes_count : btn.getAttribute('data-counter'));
                            if (dk && rev.dislikes_count != null) dk.textContent = fa(rev.dislikes_count);
                        }
                        if (likeBtn) btn.classList.add('is-on');
                        toast('نظر شما ثبت شد');
                    })
                    .catch(function () { toast('برای ثبت نظر باید وارد حساب کاربری شوید'); });
            });

            /* =====================================================
               مودال ثبت دیدگاه — همان شناسه‌های add-review قدیمی
               ===================================================== */
            var reviewModal = document.getElementById('add-product-review-modal');
            if (reviewModal) {
                /* پیش‌بارگذاری نظر قبلی کاربر (reviews.show قدیمی) */
                fetch(reviewModal.getAttribute('data-action'), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        var rev = res && res.review ? res.review : null;
                        if (!rev) return;
                        var form = reviewModal.querySelector('#add-product-review-form');
                        if (!form) return;
                        if (rev.rating) { var rIn = form.querySelector('input[name="rating"][value="' + rev.rating + '"]'); if (rIn) rIn.checked = true; }
                        if (rev.title) { var tIn = form.querySelector('input[name="title"]'); if (tIn) tIn.value = rev.title; }
                        if (rev.body) { var bIn = form.querySelector('textarea[name="body"]'); if (bIn) bIn.value = rev.body; }
                        if (rev.suggest) { var sIn = form.querySelector('input[name="suggest"][value="' + rev.suggest + '"]'); if (sIn) sIn.checked = true; }
                        (rev.points || []).forEach(function (p) {
                            var list = form.querySelector(p.type === 'negative' ? '.js-disadvantages-list' : '.js-advantages-list');
                            if (!list) return;
                            var chip = document.createElement('span');
                            chip.className = 'nx-point js-' + (p.type === 'negative' ? 'disadvantage' : 'advantage') + '-item';
                            chip.innerHTML = p.text + ' <button type="button" class="js-icon-form-remove" aria-label="حذف"><svg width="12" height="12"><use href="#i-x"/></svg></button>';
                            var hid = document.createElement('input');
                            hid.type = 'hidden';
                            hid.name = p.type === 'negative' ? 'review[disadvantages][]' : 'review[advantages][]';
                            hid.value = p.text;
                            chip.appendChild(hid);
                            list.appendChild(chip);
                        });
                    })
                    .catch(function () { /* مهمان/بدون نظر قبلی — پیش‌بارگذاری نداریم */ });

                document.querySelectorAll('[data-vit-review-modal]').forEach(function (b) {
                    b.addEventListener('click', function () { openOv('add-product-review-modal'); });
                });

                /* متن امتیاز ستاره‌ها */
                var ratingText = reviewModal.querySelector('#review-rating-text');
                reviewModal.querySelectorAll('.nx-stars input').forEach(function (inp) {
                    inp.addEventListener('change', function () {
                        var lbl = reviewModal.querySelector('.nx-stars label[for="' + inp.id + '"]');
                        if (ratingText && lbl) ratingText.textContent = lbl.getAttribute('data-text');
                    });
                });

                /* نقاط قوت/ضعف — همان رفتار js-icon-form-add قدیمی */
                function wirePoints(containerId, inputId, listSel, hiddenName, itemClass) {
                    var container = reviewModal.querySelector('#' + containerId);
                    if (!container) return;
                    var input = reviewModal.querySelector('#' + inputId);
                    var list = reviewModal.querySelector(listSel);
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
                reviewModal.addEventListener('click', function (e) {
                    var rm = e.target.closest('.js-icon-form-remove');
                    if (rm) { e.preventDefault(); rm.closest('.nx-point').remove(); }
                });

                /* ارسال فرم — endpoint قدیمی front.reviews.store */
                var reviewForm = reviewModal.querySelector('#add-product-review-form');
                if (reviewForm) {
                    reviewForm.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var fd = new FormData(reviewForm);
                        fetch(reviewForm.getAttribute('action'), {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: fd
                        })
                            .then(function (r) { return r.text(); })
                            .then(function (txt) {
                                if (String(txt).indexOf('success') !== -1) {
                                    toast('دیدگاه شما ثبت شد و پس از تأیید منتشر می‌شود');
                                    closeOv(reviewModal);
                                    reviewForm.reset();
                                    reviewModal.querySelectorAll('.nx-point').forEach(function (chip) { chip.remove(); });
                                } else {
                                    toast('خطا در ثبت دیدگاه');
                                }
                            })
                            .catch(function () { toast('خطا در ارتباط با سرور'); });
                    });
                }
            }

            /* =====================================================
               نوار خرید چسبان موبایل — نمایان شدن پس از گذر از گرید محصول
               ===================================================== */
            var stickyBar = document.querySelector('.nx-sticky-cta');
            var pdpGrid = document.querySelector('.nx-pdp-grid');
            if (stickyBar && pdpGrid) {
                window.addEventListener('scroll', function () {
                    stickyBar.classList.toggle('is-shown', window.scrollY > (pdpGrid.offsetTop + pdpGrid.offsetHeight));
                }, { passive: true });
            }
        })();
    </script>
@endpush
