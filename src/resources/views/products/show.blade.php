{{-- =====================================================================
     VITRIN Theme — صفحهٔ تک‌محصول (بازنویسی کامل بر پایهٔ product-3.html قالب ویترین)
     ---------------------------------------------------------------------------
     منطق قدیمی (دیتا/روت‌ها/فرم‌ها/CSRF/AJAX endpoints) عیناً حفظ شده و
     فقط مارک‌آپ به ساختار قالب ویترین تبدیل شده است:
       • کنترلر: ProductController@show (product, related_products, attributeGroups,
         similar_products_count, selected_price, show_prices_chart, ProductAbilityScores,
         reviews, Buyerscomments, questions, favorite, seller_variants,
         initialCountStores, firstColorId, get_stores)
       • AJAX: front.products.prices (تعویض تنوع)، front.products.get_stores
         (فروشندگان)، front.products.getComments (مرتب‌سازی دیدگاه‌ها)،
         front.products.getQuestions (مرتب‌سازی پرسش‌ها)، front.products.priceChart
         (نمودار قیمت)، front.cart.store (سبد)، front.favorites.store
         (علاقه‌مندی — فاز ۲۳۱: دکمهٔ static با یک قلب و موتور AJAX خود تم)،
         stock-notify (اطلاع از موجودی)، front.reviews.show/store/like/dislike،
         front.product.comments (ثبت پرسش)
       • جزیرهٔ تنوع‌ها: vitrin_variants_payload + id=js-product-variants-data
      ===================================================================== --}}
@extends('front::layouts.master', ['title' => $product->meta_title ?: $product->title])

@push('meta')
    @include('front::products.partials.product-meta')
@endpush

@push('styles')
    {{-- استایل‌های مختص همین صفحه: دکمهٔ علاقه‌مندی با یک قلب (موتور AJAX خود تم)
         + قالب فرم دیدگاه --}}
    <style>
        /* دکمهٔ علاقه‌مندی تک‌محصول — فاز ۲۳۱: یک قلب، بدون لایووایر،
           با موتور AJAX مطمئن (front.favorites.store)؛ مهمان → لینک ورود */
        .vit-fav-row > .js-vit-fav {
            flex: 1; min-width: 0; height: 38px; padding-inline: 16px;
            border: 1.5px solid var(--line); border-radius: 12px; background: var(--card);
            color: var(--ink); font-family: inherit; font-size: 12px; font-weight: 800;
            display: flex; align-items: center; justify-content: center; gap: 7px;
            cursor: pointer; transition: border-color .2s, color .2s;
        }
        .vit-fav-row > .js-vit-fav:hover { border-color: var(--red); color: var(--red); }
        .vit-fav-row > .js-vit-fav.on { border-color: var(--red); color: var(--red); background: var(--red-soft); }
        .vit-fav-row > .js-vit-fav.on svg { fill: var(--red); }
        .vit-fav-row > .js-vit-fav.busy { opacity: .55; pointer-events: none; }

        /* دکمهٔ علاقه‌مندی کارت شناور (p3-float) — هم‌خانوادهٔ دکمهٔ باکس خرید */
        .p3-float .vit-fav-row { margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--line); }

        /* امتیاز ستاره‌ای فرم ثبت دیدگاه (rv-modal قالب) */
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
        .vit-rv-meta a { color: var(--red); font-weight: 800; }

        /* فاز ۲۴۴ — نوار پیشنهاد شگفت‌انگیز تک‌محصول (ساختار عکس مرجع) */
        .pdp-amzbar {
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            background: var(--red-soft); border: 1px solid rgba(230, 46, 77, .25);
            border-radius: 16px; padding: 10px 16px; margin-top: 14px; flex-wrap: wrap;
        }
        .pdp-amzbar .pa-main { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .pdp-amzbar .pa-flame {
            width: 34px; height: 34px; border-radius: 12px; background: var(--grad-red);
            color: #fff; display: grid; place-items: center; flex-shrink: 0;
        }
        .pdp-amzbar .pa-flame .ic { width: 18px; height: 18px; }
        .pdp-amzbar .pa-main > b { font-size: 13.5px; font-weight: 900; color: var(--red); white-space: nowrap; }
        .pdp-amzbar .pa-sep { width: 1.5px; align-self: stretch; background: rgba(230, 46, 77, .35); border-radius: 2px; }
        .pdp-amzbar .pa-desc { font-size: 11.5px; font-weight: 700; color: var(--ink); opacity: .85; }
        .pdp-amzbar .pa-timer { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .pdp-amzbar .pa-timer .cd { display: flex; align-items: center; gap: 4px; direction: ltr; }
        .pdp-amzbar .pa-timer .cd span {
            min-width: 30px; height: 26px; padding-inline: 4px; border-radius: 8px;
            background: var(--card); color: var(--red); font-weight: 900; font-size: 13px;
            display: grid; place-items: center; font-feature-settings: "ss02";
            box-shadow: 0 1px 2px rgba(0, 0, 0, .06);
        }
        .pdp-amzbar .pa-timer .cd i { color: var(--red); font-style: normal; font-weight: 900; }
        .pdp-amzbar .pa-flame-sm { color: var(--red); }
        @media (max-width: 640px) {
            .pdp-amzbar { padding: 9px 12px; gap: 10px; }
            .pdp-amzbar .pa-main > b { font-size: 12.5px; }
            .pdp-amzbar .pa-desc { font-size: 10.5px; }
            .pdp-amzbar .pa-timer .cd span { min-width: 25px; height: 23px; font-size: 11.5px; }
        }

        /* ردیف‌های پنهان/نمایش فهرست فروشندگان */
        .vit-store-hidden { display: none; }

        /* فاز ۲۵۹ — مخفی‌سازی کل بخش فروشندگان وقتی تنوعِ انتخابی فقط یک
           فروشنده دارد (JS اتریبیوت hidden را ست می‌کند؛ .sec نباید بُردش را
           از دست بدهد) */
        #sec-stores[hidden] { display: none !important; }

        /* پوشش‌های صفحه (مودال سایز / مودال دیدگاه / مودال اطلاع از موجودی) — نمایش با JS */
        .vit-ov { position: fixed; inset: 0; z-index: 220; background: rgba(10, 8, 14, .55); backdrop-filter: blur(5px); display: grid; place-items: center; padding: 18px; }
        .vit-ov[hidden] { display: none; }
        .vit-ov .rv-modal { width: min(560px, 94vw); }
        .vit-ov .rv-modal.vit-rv-wide { width: min(760px, 94vw); }

        /* کارت نمودار قیمت */
        .vit-chart-wrap { border: 1px solid var(--line); border-radius: 16px; padding: 14px; margin-top: 14px; background: var(--soft); }
        .vit-chart-wrap svg { width: 100%; height: 240px; display: block; }
        .vit-chart-labels { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
        .vit-chart-labels label {
            border: 1.5px solid var(--line); background: var(--card); border-radius: 999px;
            padding: 7px 14px; font-size: 11px; font-weight: 800; color: var(--sub); cursor: pointer;
        }
        .vit-chart-labels label.on { border-color: var(--red); color: var(--red); background: var(--red-soft); }

        /* خوانایی بلوک پرسش و پاسخ (کامپوننت front::components.comments دست‌نخورده است) */
        .vit-qa .qa-section-head { display: flex; align-items: center; gap: 12px; }
        .vit-qa .qa-section-head-title { font-size: 13px; font-weight: 900; display: block; }
        .vit-qa .qa-section-head-sub { font-size: 11px; color: var(--sub); font-weight: 600; display: block; }
        .vit-qa .qa-section-head-icon { width: 40px; height: 40px; border-radius: 12px; background: var(--red-soft); color: var(--red); display: grid; place-items: center; font-size: 18px; }
        .vit-qa .comments-list { list-style: none; padding: 0; margin: 14px 0 0; display: flex; flex-direction: column; gap: 10px; }
        .vit-qa .comments-list > li { list-style: none; }
        .vit-qa .article { background: var(--card); border: 1px solid var(--line); border-radius: 16px; padding: 14px 16px; }
        .vit-qa .question-body { font-size: 12.5px; font-weight: 800; color: var(--ink); line-height: 2; }
        .vit-qa .qa-question-meta { display: flex; gap: 14px; font-size: 10.5px; color: var(--sub); font-weight: 700; margin-top: 6px; flex-wrap: wrap; }
        .vit-qa .qa-question-meta span { display: inline-flex; align-items: center; gap: 4px; }
        .vit-qa .answer { margin-top: 10px; margin-inline-start: 26px; background: var(--soft); border-radius: 12px; padding: 10px 12px; font-size: 12px; line-height: 2; color: var(--ink); }
        .vit-qa .question-answer-name { font-size: 11px; font-weight: 800; margin-top: 8px; }
        .vit-qa .form-faq textarea { width: 100%; min-height: 110px; border: 1.5px solid var(--line); border-radius: 14px; padding: 12px 14px; font-family: inherit; font-size: 12.5px; line-height: 2; background: var(--card); color: var(--ink); }
        .vit-qa .form-faq textarea:focus { outline: none; border-color: var(--red); }
        .vit-qa .comment-submit-btn { height: 42px; padding-inline: 22px; border: 0; border-radius: 12px; background: var(--grad-red); color: #fff; font-family: inherit; font-size: 12.5px; font-weight: 900; cursor: pointer; margin-top: 10px; }
        .vit-qa .qa-login-hint { display: flex; align-items: center; gap: 8px; background: var(--soft); border-radius: 12px; padding: 12px 16px; font-size: 12px; font-weight: 700; color: var(--ink); margin-top: 12px; }
        .vit-qa .qa-empty { background: var(--soft); border-radius: 14px; padding: 18px; text-align: center; font-size: 12px; font-weight: 700; color: var(--sub); margin-top: 12px; }
        .vit-qa .comment-replay-to { background: var(--gold-soft); color: #92620a; border-radius: 10px; padding: 8px 12px; font-size: 11px; font-weight: 800; margin-bottom: 8px; }
        .vit-qa .comment-replay-to a { color: var(--red); cursor: pointer; }
        .vit-qa .qa-filter ul { display: flex; gap: 10px; align-items: center; list-style: none; padding: 0; margin: 14px 0 0; flex-wrap: wrap; }
        .vit-qa .qa-filter .nav-link { cursor: pointer; font-size: 11.5px; font-weight: 800; color: var(--sub); }
        .vit-qa .qa-filter .nav-link.active { color: var(--red); }
        .vit-qa .sort-row-text { font-size: 11px; font-weight: 700; color: var(--sub); }
        .vit-qa .paginationPager { margin-top: 14px; }

        /* شناسه کالا */
        .footer-product-id { display: flex; justify-content: center; gap: 6px; font-size: 11px; font-weight: 700; color: var(--sub); padding-top: 4px; }
    </style>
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

        /* فاز ۲۴۴ — فروش ویژه با تایمر: نوار «پیشنهاد شگفت‌انگیز» با شمارش معکوس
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
    @include('front::partials.vitrin-breadcrumbs')

    {{-- فاز ۲۴۴ — نوار پیشنهاد شگفت‌انگیز تک‌محصول (طبق تصویر مرجع دیجی‌کالایی):
         شعله + عنوان، جداکنندهٔ عمودی، توضیح تخفیف، و شمارش معکوس روز:ساعت:دقیقه:ثانیه --}}
    @if($vitSpecialLeft > 0)
        <div class="pdp-amzbar reveal" role="status" aria-label="پیشنهاد شگفت‌انگیز با زمان محدود">
            <div class="pa-main">
                <span class="pa-flame" aria-hidden="true"><svg class="ic"><use href="#i-flame"/></svg></span>
                <b>پیشنهاد شگفت‌انگیز</b>
                <span class="pa-sep" aria-hidden="true"></span>
                <span class="pa-desc">
                    @if($vitSpecialOff && $vitSpecialOff > 0)
                        فقط ٪{{ vitrin_fa_num($vitSpecialOff) }} تخفیف ویژه؛ تا پایان زمان باقی‌مانده
                    @else
                        تخفیف ویژه؛ تا پایان زمان باقی‌مانده
                    @endif
                </span>
            </div>
            <div class="pa-timer" dir="ltr">
                <div class="cd" data-countdown="{{ $vitSpecialLeft }}">
                    <span class="cd-d">۰۰</span><i>:</i><span class="cd-h">۰۰</span><i>:</i><span class="cd-m">۰۰</span><i>:</i><span class="cd-s">۰۰</span>
                </div>
                <svg class="ic ic14 pa-flame-sm" aria-hidden="true"><use href="#i-flame"/></svg>
            </div>
        </div>
    @endif

    {{-- فاز ۲۳۰ — نوار شناور موبایل تک‌محصول: دکمهٔ برگشت + عنوان کالا
         (فقط ≤۸۲۰px نشان داده می‌شود؛ دسکتاپ و لایهٔ قدیمی دست نمی‌خورد) --}}
    <div class="pdp-appbar" aria-hidden="false">
        <button type="button" class="pdp-back" aria-label="برگشت">
            <svg class="ic ic18"><use href="#i-arrowr"/></svg>
        </button>
        <b>{{ $product->title }}</b>
        <button type="button" class="pdp-share" aria-label="اشتراک‌گذاری">
            <svg class="ic ic18"><use href="#i-share"/></svg>
        </button>
    </div>

    @php
        /* ==========================================================
           گالری — آرایهٔ window.VITRIN_GALLERY (initGallery قالب + لایت‌باکس)
           ========================================================== */
        $vitGallerySlides = collect();
        if ($product->image) {
            /* فاز ۲۸۶ — تصویر گالری از خط لولهٔ /img/WebP؛ عکس خام اغلب ۱–۳MB است
               و اولین اسلاید خودِ LCP صفحهٔ محصول است */
            $vitGallerySlides->push(['src' => vitrin_img($product->image, 1200, 1200), 'alt' => $product->image_alt ?: $product->title]);
        }
        foreach ($product->gallery()->orderBy('ordering')->get() as $vitGalleryItem) {
            $vitGallerySlides->push([
                'src' => $vitGalleryItem->image ? vitrin_img($vitGalleryItem->image, 1200, 1200) : asset('/no-image-product.svg'),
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
        }
        $vitWarranty = $vitWarranty ?: 'ضمانت اصالت و سلامت فیزیکی کالا';

        /* ---------- فاز ۲۸۶ — جزیرهٔ تنوع‌ها یک‌بار و زودتر ساخته می‌شود ----------
           هم JSON تگ جزیره و هم شمارندهٔ «N فروشنده دیگر» باکس خرید از همین
           آرایه تغذیه می‌شوند (یک منبع واحد؛ جلوگیری از محاسبهٔ دوباره). */
        $vitVariantsPayload = vitrin_variants_payload($product);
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
        /* فاز ۲۵۹ — بخش «فروشندگان این کالا» فقط وقتی نمایش داده می‌شود که برای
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
                /* فاز ۲۸۵ — فقط با price_id (نه product_idِ nullable ردیف‌های قدیمی)؛
                   فیلتر product_id گارانتی‌ها را خالی می‌کرد */
                $vitPriceAttributes = \Illuminate\Support\Facades\DB::table('attribute_price')
                    ->where('price_id', $vitAp->price_id)
                    ->get();
                $vitGuarantees = [];
                foreach ($vitPriceAttributes as $vitPa) {
                    $vitGuarAttr = $vitStoresAttrs[$vitPa->attribute_id] ?? null;
                    if ($vitGuarAttr) { $vitGuarantees[] = $vitGuarAttr->name; }
                }
                /* فاز ۲۸۴ — هویت فروشندهٔ ردیف با فالبک pivot ?: prices.seller_id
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

        /* رنگ‌ها برای کارت شناور — فاز ۲۵۹: همهٔ رنگ‌های واقعی محصول (نه فقط
           رنگِ تنوع انتخابی؛ قبلاً با هر تنوع فقط یک دات در کارت دیده می‌شد) */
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
        $vitRatingFa = $vitRating ? vitrin_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) : null;
    @endphp

    {{-- ==========================================================
         بخش بالایی: گالری / عنوان و تنوع‌ها / باکس خرید + نوار ضمانت
         ========================================================== --}}
    <section class="sec reveal">
        <div class="wrap">
            <article class="js-product js-vit-product"
                     data-multi-vendor="{{ option('multi_vendor_system_status', 'false') }}"
                     data-product-id="{{ $product->id }}"
                     data-prices-url="{{ route('front.products.prices', ['product' => $product]) }}"
                     data-stores-url="{{ route('front.products.get_stores') }}"
                     data-get-comments-url="{{ route('front.products.getComments') }}"
                     data-get-questions-url="{{ route('front.products.getQuestions') }}">

                <div class="prod-layout">

                    {{-- ستون گالری --}}
                    <div data-gallery>
                        <div class="gal-main">
                            <img src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
                            <div class="gal-badges">
                                @if ($vitOffPercent && $vitOffPercent > 0)
                                    <span class="badge b-red">٪{{ vitrin_fa_num($vitOffPercent) }} تخفیف</span>
                                @elseif(!$vitBuyable)
                                    {{-- فاز ۲۹۲ — ناموجود وقتی هیچ تنوعِ قابل خریدی نیست؛ قبلاً فقط
                                         addableToCart() ملاک بود و قیمتِ تک‌گزینه‌ایِ ناموجود از فیلتر می‌گذشت --}}
                                    <span class="badge b-soft-ink">ناموجود</span>
                                @elseif($product->isPreOrder())
                                    <span class="badge b-orange">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                @elseif($product->isSpecial())
                                    <span class="badge b-orange">فروش ویژه</span>
                                @endif
                                <span class="badge b-soft-green">اصالت کالا</span>
                            </div>
                            <button type="button" class="zoomb"><svg class="ic ic14"><use href="#i-zoomin"/></svg> بزرگ‌نمایی</button>
                        </div>
                        <div class="gal-thumbs-wrap">
                            <div class="rail gal-rail" data-rail aria-label="تصاویر محصول — برای دیدن بیشتر بکشید">
                                <div class="rail-track gal-thumbs">
                                    @foreach ($vitGallery['official'] as $vitSlideIndex => $vitSlide)
                                        <button type="button" class="{{ $vitSlideIndex === 0 ? 'on' : '' }}">
                                            <img src="{{ $vitSlide['src'] }}" alt="{{ $vitSlide['alt'] }}" loading="lazy" decoding="async">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            @if (count($vitGallery['official']) > 1)
                                <button type="button" class="gal-all" data-gal-all aria-label="مشاهده گالری کامل تصاویر">
                                    <svg class="ic ic22"><use href="#i-image"/></svg>
                                    <span>{{ vitrin_fa_num(count($vitGallery['official'])) }} تصویر</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- ستون عنوان و اطلاعات --}}
                    <div>
                        <div class="ptitle">
                            <h1>{{ $product->title }}</h1>
                            @if ($product->title_en)
                                <div class="pen">{{ $product->title_en }}</div>
                            @endif
                        </div>
                        <div class="pmeta-row">
                            @if ($vitRating)
                                <a class="m" href="#sec-reviews">
                                    <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                                    {{ vitrin_fa_num(number_format($vitRating, 1)) }}
                                    ({{ vitrin_fa_num($vitReviewsCount) }} نظر)
                                </a>
                            @endif
                            @if ($product->view)
                                <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ vitrin_fa_num(number_format($product->view)) }} بازدید</span>
                            @endif
                            @if ($product->brand)
                                <a class="m" href="{{ route('front.brands.show', ['brand' => $product->brand]) }}">
                                    <svg class="ic ic14"><use href="#i-tag"/></svg> {{ $product->brand->name }}
                                </a>
                            @endif
                            @if ($product->suggestionCount())
                                <span class="m" title="{{ $product->suggestionCount() }} نفر از خریداران این کالا را پیشنهاد کرده‌اند">
                                    <svg class="ic ic14 green"><use href="#i-thumbup"/></svg>
                                    {{ vitrin_fa_num($product->suggestionPercent()) }}٪ رضایت خریداران
                                </span>
                            @endif
                            <span class="m"><svg class="ic ic14 green"><use href="#i-shield"/></svg> اصالت و سلامت فیزیکی کالا</span>
                        </div>

                        {{-- ویژگی‌های شاخص کالا (spec-chip) --}}
                        @if ($product->specialSpecifications()->count())
                            <div class="wfull p12 mt14">
                                <div class="grid gc2">
                                    @foreach ($product->specialSpecifications()->take(4) as $vitSpec)
                                        <div class="spec-chip">
                                            <span class="k">{{ $vitSpec->name }}</span>
                                            <span class="v">{{ $vitSpec->pivot->value }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- انتخاب تنوع‌ها — همان منطق حلقهٔ گروه‌های ویژگیِ product-info قدیمی --}}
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

                                /* فاز ۲۹۲ — تنوع‌های ناموجود نمایش داده نمی‌شوند (خواستهٔ کاربر):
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
                                {{-- انتخاب رنگ — vchip قالب ویترین (ساختار JS حفظ شده) --}}
                                <div class="mt16 product-variants vit-vg vit-vg-color">
                                    <div class="variant-label">
                                        {{ $attributeGroup->name }}:
                                        @php
                                            /* گارد null: اگر ترکیب تنوع هیچ قیمت فروش‌پذیری نداشت
                                               $selected_price می‌شود null — هم‌الگوی product-info قدیمی */
                                            $selectedColor = $selected_price
                                                ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                                                : null;
                                        @endphp
                                        <b>{{ $selectedColor ? $selectedColor->name : '' }}</b>
                                    </div>
                                    <div class="variant-row">
                                        @foreach ($attributes as $attribute)
                                            @php
                                                // بررسی موجودی — از نقشهٔ از پیش محاسبه‌شدهٔ گروه (فاز ۲۹۲)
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

                                            {{-- فاز ۲۹۲ — تنوع ناموجود اصلاً رندر نمی‌شود (خواستهٔ کاربر:
                                                 قبلاً چیپ خاکستری با «ناموجود» نمایش داده می‌شد) --}}
                                            @continue(! $hasStock)

                                            <label class="vchip js-c-ui-variant product-attribute ui-variant-color {{ $isSelected ? 'on selected' : '' }}"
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
                                                <span class="sw" style="background-color: {{ $attribute->value }}"></span>
                                                {{ $attribute->name }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                            @else
                                {{-- سایر ویژگی‌ها (سایز/انتخابی/گارانتی) — vchip متنی قالب --}}
                                @if ($vitStockedAttrs->isNotEmpty())
                                <div class="mt16 product-variant product-variants vit-vg">
                                    <div class="variant-label">
                                        {{ $attributeGroup->name }}:
                                        @php
                                            /* نام تنوع انتخاب‌شده جلوی عنوان گروه — همان منطق برش
                                               پیشوندِ هم‌نامِ گروه از product-info قدیمی */
                                            $selectedGroupAttr = $selected_price
                                                ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                                                : null;
                                            if (!$selectedGroupAttr) {
                                                /* فاز ۲۹۲ — فالبک سربرگ به «آخرین ویژگیِ موجود»؛ اگر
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
                                    <div class="variant-row type-list">
                                        @foreach ($attributes as $attribute)
                                            @php
                                                // بررسی موجودی — نقشهٔ از پیش محاسبه‌شدهٔ گروه (فاز ۲۹۲)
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

                                                // تنظیم انتخاب پیش‌فرض — فاز ۲۹۲: «آخرین ویژگیِ موجود»
                                                // (قبلاً آخرین ویژگیِ فهرست انتخاب می‌شد که اگر ناموجود
                                                // بود چیپ پنهان می‌شد و هیچ چیپی selected نمی‌گرفت)
                                                if ($loop->last && !$isSelected && !$hasSelectedInGroup && $vitDefaultAttrId === $attribute->id) {
                                                    $isSelected = true;
                                                    $hasSelectedInGroup = true;
                                                    $prevAttribute = $attribute;
                                                    $selectedAttributesIds[] = $attribute->id;
                                                }
                                            @endphp

                                            {{-- فاز ۲۹۲ — تنوع ناموجود اصلاً رندر نمی‌شود --}}
                                            @continue(! $hasStock)

                                            <label class="vchip js-c-ui-variant product-attribute ui-variant {{ $isSelected ? 'on selected' : '' }}"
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
                            <div class="product-variants-constant js-product-variants-constant" aria-hidden="true">
                                @foreach ($constantVariants as $constantVariant)
                                    <input type="radio" value="{{ $constantVariant['attribute']->id }}"
                                           name="attributes_group[{{ $constantVariant['group']->id }}][]"
                                           data-product="{{ $product->slug }}"
                                           id="attribute-constant-{{ $constantVariant['attribute']->id }}" checked>
                                @endforeach
                            </div>
                        @endif

                        {{-- جزیرهٔ دادهٔ تنوع‌ها (vitrin_variants_payload) — همان قرارداد product-info قدیمی؛
                             تعویض تنوع تا رسیدن پاسخ AJAX لحظه‌ای از همین داده اعمال می‌شود --}}
                        <script type="application/json" id="js-product-variants-data" aria-hidden="true">{!! json_encode($vitVariantsPayload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

                        @if ($product->sizeType)
                            <div class="mt14">
                                <button type="button" class="sec-more" data-vit-size-modal>
                                    <svg class="ic ic14"><use href="#i-list"/></svg> راهنمای سایزبندی
                                </button>
                            </div>
                        @endif

                        {{-- معرفی کوتاه محصول --}}
                        @if ($product->short_description)
                            <div class="mt20">
                                <div class="seo-block vit-clamp vit-clamped" data-vit-seoblock>
                                    <div class="a-body">{!! nl2br($product->short_description) !!}</div>
                                </div>
                                <button type="button" class="btn btn-ghost btn-sm mt12" data-moreless="[data-vit-seoblock]">نمایش بیشتر</button>
                            </div>
                        @endif
                    </div>

                    {{-- ستون خرید (buybox) --}}
                    <div class="buybox" data-buybox>
                        @if ($vitBuyable)
                            <div class="sellerline">
                                {{-- فاز ۲۸۴ — ظرف لوگو برای همگام‌سازی JS با تغییر تنوع --}}
                                <span class="js-vit-seller-avatar">
                                @if ($vitSellerLogo)
                                    <img src="{{ vitrin_img($vitSellerLogo, 96, 96, true) }}" alt="{{ $vitSellerName }}" width="32" height="32" style="border-radius:50%;object-fit:cover">
                                @else
                                    <span class="avatar av-32" style="background:#e62e4d">{{ mb_substr($vitSellerName, 0, 1) }}</span>
                                @endif
                                </span>
                                <div class="grow">
                                    <div class="fs12 fw8">
                                        فروشنده:
                                        @if ($selected_price->seller)
                                            <a href="{{ $vitSellerUrl }}" class="js-vit-seller">{{ $vitSellerName }}</a>
                                        @else
                                            <a href="{{ route('front.index') }}" class="js-vit-seller">{{ $vitSellerName }}</a>
                                        @endif
                                    </div>
                                    <div class="sscore mt4">
                                        <svg class="ic ic12" style="fill:var(--gold);color:var(--gold)"><use href="#i-star"/></svg>
                                        <span class="js-vit-seller-sat">{{ vitrin_fa_num(number_format($selected_price->seller?->seller_info?->satisfaction ?? 4.8, 1)) }}</span>
                                        <span class="fs11 fw7">| عملکرد: عالی</span>
                                    </div>
                                    {{-- فاز ۲۸۶ — «N فروشنده دیگر» (مثل دیجی‌کالا)؛ با تعویض تنوع
                                         همان لحظه از جزیرهٔ داده به‌روز می‌شود و به بخش
                                         «فروشندگان این کالا» اسکرول می‌کند --}}
                                    @if ($vitMultiVendor)
                                        <a href="#sec-stores" class="js-vit-others mt4" @if($vitOtherSellers <= 0) hidden @endif>
                                            <svg class="ic ic12"><use href="#i-store"/></svg>
                                            <span class="js-vit-others-count">{{ vitrin_fa_num($vitOtherSellers) }}</span>
                                            فروشنده دیگر
                                        </a>
                                    @endif
                                </div>
                                <span class="badge b-soft-green">تأییدشده</span>
                            </div>
                        @endif

                        <div class="brow">
                            <span class="bl">گارانتی</span>
                            <span class="bv js-vit-warranty"><svg class="ic ic14 green"><use href="#i-shield"/></svg> {{ $vitWarranty }}</span>
                        </div>
                        <div class="brow">
                            <span class="bl">ارسال</span>
                            {{-- فاز ۲۵۹ — همگام‌سازی ردیف ارسال با فروشندهٔ تنوع جدید (JS) --}}
                            <span class="bv js-vit-shipping" data-vit-ship-site="از انبار فروشگاه" data-vit-ship-seller="توسط فروشنده"><svg class="ic ic14 orange"><use href="#i-truck"/></svg> {{ $selected_price && $selected_price->seller ? 'توسط فروشنده' : 'از انبار فروشگاه' }}</span>
                        </div>

                        @if ($vitBuyable)
                            <div data-vit-stockbox>
                                @if ($vitStock > 0 && $vitStock <= 5)
                                    <div class="stock light"><i style="width:{{ min(100, max(10, $vitStock * 20)) }}%"></i></div>
                                    <div class="fs11 sub mt6">فقط <b class="red js-vit-stock">{{ vitrin_fa_num($vitStock) }} عدد</b> در انبار باقی مانده</div>
                                @elseif ($vitStock > 0)
                                    <div class="fs11 mt6 green fw8"><svg class="ic ic14 green"><use href="#i-checkc"/></svg> موجود در انبار — آماده ارسال</div>
                                @else
                                    <div class="fs11 mt6 red fw8">این تنوع در حال حاضر ناموجود است</div>
                                @endif
                            </div>

                            <div class="price-now wrap-f">
                                {{-- فاز ۲۵۹ — المان‌های تخفیف همیشه رندر می‌شوند (وقتی تنوعِ
                                     جدید تخفیف دارد بدون لود مجدد ظاهر شوند) --}}
                                <span class="lt fs12 sub js-vit-old" @if (!$vitOldPrice) hidden @endif>{{ $vitOldPrice ? vitrin_fa_num(number_format($vitOldPrice)) : '' }}</span>
                                <span class="badge b-red js-vit-off" @if (!($vitOffPercent && $vitOffPercent > 0)) hidden @endif>٪{{ vitrin_fa_num($vitOffPercent ?: 0) }}</span>
                                <span class="v js-vit-price">{{ vitrin_fa_num(number_format($vitSalePrice)) }}</span>
                                <small>تومان</small>
                            </div>

                            <button type="button"
                                    class="btn btn-red btn-block btn-lg btn-add-to-cart add-to-cart js-vit-cart-btn"
                                    data-price_id="{{ $selected_price->id }}"
                                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                                    data-product="{{ $product->slug }}">
                                <svg class="ic ic18"><use href="#i-cart"/></svg>
                                {{ $product->pre_order && option('dt_pre_order_status', '1') == '1' ? option('dt_pre_order_button_text', 'ثبت پیش‌فروش') : 'افزودن به سبد خرید' }}
                            </button>
                        @else
                            <div class="price-now wrap-f" style="align-items:center">
                                <span class="badge b-soft-ink">ناموجود</span>
                            </div>
                            <div class="fs12 sub fw7" style="line-height:2">
                                متاسفانه این کالا در حال حاضر موجود نیست. می‌توانید از طریق «کالاهای مشابه» در پایین صفحه، محصولات مشابه این کالا را ببینید.
                            </div>
                            <button id="stock_notify_btn" type="button" class="btn btn-ghost btn-block"
                                    data-user="{{ auth('web')->check() ? auth('web')->user()->id : '' }}"
                                    data-product="{{ $product->id }}">
                                <svg class="ic ic16"><use href="#i-bell"/></svg>
                                موجود شد به من اطلاع بده
                            </button>
                        @endif

                        <div class="row g8 vit-fav-row">
                            {{-- فاز ۲۳۱ — علاقه‌مندی با یک قلب و موتور AJAX مطمئن تم
                                 (رفع دو قلب بودن و کارنکردن دکمهٔ لایووایر) --}}
                            @auth('web')
                                <button type="button" id="add-to-favorites"
                                        class="btn btn-ghost js-vit-fav {{ !empty($favorite) ? 'on' : '' }}"
                                        data-vit-fav="{{ $product->id }}"
                                        data-action="{{ route('front.favorites.store') }}"
                                        aria-pressed="{{ !empty($favorite) ? 'true' : 'false' }}"
                                        aria-label="افزودن به علاقه‌مندی">
                                    <svg class="ic ic16"><use href="#i-heart"/></svg>
                                    <span class="js-vit-fav-label">{{ !empty($favorite) ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}</span>
                                </button>
                            @else
                                <a class="btn btn-ghost js-vit-fav"
                                   href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}"
                                   aria-label="افزودن به علاقه‌مندی">
                                    <svg class="ic ic16"><use href="#i-heart"/></svg>
                                    <span class="js-vit-fav-label">علاقه‌مندی</span>
                                </a>
                            @endauth
                            @if ($similar_products_count)
                                {{-- فاز ۲۸۶.۱ — آیکون‌های مقایسه/اشتراک بزرگ‌تر تا جلب‌توجه کنند (خواستهٔ کاربر) --}}
                                <a href="{{ route('front.products.compare', ['product1' => $product->id]) }}"
                                   class="btn btn-ghost" style="width:62px" aria-label="مقایسه محصول" title="مقایسه محصول">
                                    <svg class="ic ic24"><use href="#i-arrowl"/></svg>
                                </a>
                            @endif
                            @if (option('show_product_share_links', 1) == 1)
                                <button type="button" class="btn btn-ghost" style="width:62px" data-vit-share aria-label="اشتراک‌گذاری">
                                    <svg class="ic ic24"><use href="#i-share"/></svg>
                                </button>
                            @endif
                        </div>

                        @if (option('show_product_share_links', 1) == 1)
                            <div class="vit-share-links" hidden>
                                <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://t.me/share/url?url={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg class="ic ic14"><use href="#i-send"/></svg> تلگرام
                                </a>
                                <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://api.whatsapp.com/send?text={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg class="ic ic14"><use href="#i-message"/></svg> واتساپ
                                </a>
                                <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg class="ic ic14"><use href="#i-at"/></svg> توییتر
                                </a>
                                <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg class="ic ic14"><use href="#i-link"/></svg> لینکدین
                                </a>
                                <button type="button" class="btn btn-ghost btn-sm" data-vit-copy-link="{{ route('front.products.shortLink', ['id' => $product->id]) }}">
                                    <svg class="ic ic14"><use href="#i-copy"/></svg> کپی لینک
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- نوار ضمانت‌ها (استاتیک مطابق قالب) --}}
                <div class="guar-strip mt20">
                    <div class="gitem"><span class="gic soft-green"><svg class="ic ic18"><use href="#i-shield"/></svg></span><div><b>اصالت کالا</b><small>ضمانت اصل بودن</small></div></div>
                    <div class="gitem"><span class="gic soft-red"><svg class="ic ic18"><use href="#i-award"/></svg></span><div><b>گارانتی معتبر</b><small>بر اساس تنوع انتخابی</small></div></div>
                    <div class="gitem"><span class="gic soft-orange"><svg class="ic ic18"><use href="#i-headset"/></svg></span><div><b>۷ روز هفته پشتیبانی</b><small>همه‌روزه از ۸ تا ۲۴</small></div></div>
                    <div class="gitem"><span class="gic soft-violet"><svg class="ic ic18"><use href="#i-zap"/></svg></span><div><b>تحویل اکسپرس</b><small>امکان تحویل فوری</small></div></div>
                    <div class="gitem"><span class="gic soft-teal"><svg class="ic ic18"><use href="#i-card"/></svg></span><div><b>پرداخت امن</b><small>درگاه بانکی معتبر</small></div></div>
                </div>
            </article>
        </div>
    </section>

    {{-- ==========================================================
         فروشندگان این کالا — دیتای واقعی get_stores / مکانیزم AJAX حفظ شده
         فاز ۲۵۹: کل بخش فقط وقتی «نمایان» است که تنوعِ انتخابی حداقل ۲
         فروشندهٔ رقیب داشته باشد (تک‌فروشنده ⇒ hidden)؛ چون بخش همیشه رندر
         می‌شود، با تعویض تنوع به ترکیبی که رقابت دارد، JS همان لحظه نشانش
         می‌دهد (has_stores پاسخ get_stores) و برعکس مخفی می‌کند.
         ========================================================== --}}
    @if ($vitMultiVendor)
        <section class="sec reveal" id="sec-stores" @if (!$vitStoresHasStores) hidden @endif>
            <div class="wrap">
                <div class="card r18 p20">
                    <div class="sec-head" style="margin-bottom:6px">
                        <div class="row g10">
                            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-store"/></svg></span>
                            <div>
                                <h2 class="sec-title">فروشندگان این کالا</h2>
                                <div class="sec-sub">انتخاب فروشنده بر اساس قیمت، گارانتی و سرعت ارسال</div>
                            </div>
                        </div>
                        <a href="{{ route('seller.index') }}" target="_blank" class="sec-more">کالای خود را بفروشید <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                    </div>

                    <div class="sellers js-vit-stores-list">
                        @if ($vitStoreRows->count())
                            @foreach ($vitStoreRows as $vitStoreIndex => $vitStore)
                                @php
                                    $vitStoreSellerName = $vitStore['isSite'] ? option('info_site_title', 'اوپاشاپ') : $vitStore['sellerInfo']->business_name;
                                    $vitStoreUrl = !$vitStore['isSite'] ? route('front.showSellerStore', ['seller' => $vitStore['sellerInfo']->seller]) : null;
                                @endphp
                                <div class="seller-row {{ $vitStoreIndex > 2 ? 'vit-store-hidden' : '' }}">
                                    <div class="s-id">
                                        @if (!$vitStore['isSite'] && $vitStore['sellerInfo']->logo)
                                            <img src="{{ vitrin_img($vitStore['sellerInfo']->logo, 120, 120, true) }}" alt="{{ $vitStoreSellerName }}" width="40" height="40" style="border-radius:50%;object-fit:cover">
                                        @else
                                            <span class="avatar av-40" style="background:{{ ['#e62e4d', '#8b5cf6', '#0e9f6e', '#f97316'][$vitStoreIndex % 4] }}">{{ mb_substr($vitStoreSellerName, 0, 1) }}</span>
                                        @endif
                                        <div>
                                            <b class="s-name">
                                                @if ($vitStoreUrl)
                                                    <a href="{{ $vitStoreUrl }}">{{ $vitStoreSellerName }}</a>
                                                @else
                                                    {{ $vitStoreSellerName }}
                                                @endif
                                            </b>
                                            <div class="row g8 mt4">
                                                <span class="badge b-soft-green">کالای اصل</span>
                                                @if ($vitStore['isSite'])
                                                    <span class="badge b-soft-gold">فروشنده منتخب</span>
                                                @elseif ($vitStore['isNew'])
                                                    <span class="badge b-soft-orange">فروشنده جدید</span>
                                                @elseif ($vitStore['operation'])
                                                    <span class="badge b-soft-green">عملکرد {{ vitrin_fa_num($vitStore['operation']) }}</span>
                                                @endif
                                                @if ($vitStore['satisfaction'])
                                                    <span class="badge b-soft-teal">{{ vitrin_fa_num($vitStore['satisfaction']) }}٪ رضایت</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="s-info">
                                        <svg class="ic ic14 green"><use href="#i-shield"/></svg>
                                        {{ count($vitStore['guarantees']) ? implode(' ، ', $vitStore['guarantees']) : '—' }}
                                    </div>
                                    <div class="s-price">
                                        @if ($vitStore['price']->hasDiscount())
                                            <span class="old">{{ vitrin_fa_num(number_format($vitStore['price']->regularPrice())) }}</span>
                                        @endif
                                        <b class="new">{{ vitrin_fa_num(number_format($vitStore['price']->salePrice())) }} <small>تومان</small></b>
                                    </div>
                                    <button type="button"
                                            class="btn btn-red btn-sm btn-add-to-cart add-to-cart"
                                            data-price_id="{{ $vitStore['price']->id }}"
                                            data-action="{{ route('front.cart.store', ['product' => $vitStore['product'] ?? $product]) }}"
                                            data-product="{{ ($vitStore['product'] ?? $product)->slug }}">
                                        افزودن به سبد خرید
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="fs12 sub fw7 js-vit-stores-empty">هیچ فروشنده‌ای برای این تنوع یافت نشد.</div>
                        @endif
                    </div>

                    {{-- هوک‌های قدیمی load فروشندگان (AJAX get_stores) — حفظ شده --}}
                    <span id="get-stores" class="d-none" data-action="{{ route('front.products.get_stores') }}" hidden></span>
                    <input name="count_stores" type="hidden" value="{{ $vitDisplayedStoresCount }}">
                    <input name="count_stores_zero" type="hidden" value="فروشنده {{ option('info_site_title', 'اوپاشاپ') }}">

                    @if ($vitStoreRows->count() > 3)
                        <div class="mt12" data-vit-stores-more-wrap>
                            <button type="button" class="sec-more" data-vit-stores-more>مشاهده فروشندگان بیشتر <svg class="ic ic14"><use href="#i-chevd"/></svg></button>
                        </div>
                    @else
                        {{-- فاز ۲۵۹ — همیشه رندر می‌شود تا پس از AJAX تعویض تنوع،
                             اگر فروشندگان بیشتر از ۳ شدند دکمه بدون رفرش ظاهر شود --}}
                        <div class="mt12" data-vit-stores-more-wrap hidden>
                            <button type="button" class="sec-more" data-vit-stores-more>مشاهده فروشندگان بیشتر <svg class="ic ic14"><use href="#i-chevd"/></svg></button>
                        </div>
                    @endif

                    <div class="sellers-note"><svg class="ic ic14"><use href="#i-info"/></svg> تعهد اصالت و سلامت فیزیکی کالا برای همه فروشندگان {{ option('info_site_title', 'اوپاشاپ') }} الزامی است.</div>
                </div>
            </div>
        </section>
    @endif

    {{-- کلیدواژه‌های مرتبط (تگ‌های واقعی محصول) --}}
    @if (count($vitTags))
        <section class="sec reveal">
            <div class="wrap">
                <div class="card r18 p20">
                    <h2 class="fs15 fw9">کلیدواژه‌های مرتبط</h2>
                    <div class="kw-chips mt14">
                        @foreach (array_slice($vitTags, 0, 10) as $vitTag)
                            <a href="{{ route('front.products.index', ['q' => $vitTag]) }}" class="kw">{{ $vitTag }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($product->description || $product->specificationGroups()->count() || true)
        {{-- نوار تب‌های چسبان — اسکرول نرم به بخش‌ها + scrollspy --}}
        <div class="wrap">
            <div class="ptabs-bar" role="tablist" aria-label="بخش‌های صفحه محصول">
                @if ($product->description)
                    <button type="button" class="ptab on" data-ptarget="sec-intro"><svg class="ic ic16"><use href="#i-news"/></svg> معرفی</button>
                @endif
                @if ($show_prices_chart)
                    <button type="button" class="ptab" data-ptarget="sec-chart"><svg class="ic ic16"><use href="#i-trend"/></svg> نمودار قیمت</button>
                @endif
                @if ($product->specificationGroups()->count())
                    <button type="button" class="ptab {{ $product->description ? '' : 'on' }}" data-ptarget="sec-specs"><svg class="ic ic16"><use href="#i-list"/></svg> مشخصات</button>
                @endif
                <button type="button" class="ptab {{ (!$product->specificationGroups()->count() && !$product->description && !$show_prices_chart) ? 'on' : '' }}" data-ptarget="sec-reviews">
                    <svg class="ic ic16"><use href="#i-star"/></svg> امتیاز و دیدگاه‌ها
                    @if ($vitReviewsCount)<span class="ptab-count">{{ vitrin_fa_num($vitReviewsCount) }}</span>@endif
                </button>
                <button type="button" class="ptab" data-ptarget="sec-questions">
                    <svg class="ic ic16"><use href="#i-help"/></svg> پرسش و پاسخ
                    @if ($vitQuestionsCount)<span class="ptab-count">{{ vitrin_fa_num($vitQuestionsCount) }}</span>@endif
                </button>
                <span class="ptabs-spacer"></span>
                @if (count($related_products))
                    <button type="button" class="ptab" data-ptarget="sec-similar"><svg class="ic ic16"><use href="#i-layers"/></svg> کالاهای مشابه</button>
                @endif
            </div>
        </div>

        {{-- ==========================================================
             چیدمان پایین: محتوا + کارت شناور محصول
             ========================================================== --}}
        <div class="wrap">
            <div class="p3-grid">
                <div class="p3-content">

                    {{-- معرفی --}}
                    @if ($product->description)
                        <section class="sec reveal" id="sec-intro">
                            <div class="card r18 p20" data-seo>
                                <div class="row between g10">
                                    <h2 class="fs15 fw9">معرفی {{ $product->title }}</h2>
                                </div>
                                <div class="seo-block vit-clamp vit-clamped mt12" data-vit-introblock>
                                    <div class="a-body">{!! $product->description !!}</div>
                                </div>
                                <button type="button" class="btn btn-ghost btn-sm mt12" data-moreless="[data-vit-introblock]">نمایش بیشتر</button>
                            </div>
                        </section>
                    @endif

                    {{-- نمودار قیمت — همان endpoint های قدیمی (front.products.priceChart) --}}
                    @if ($show_prices_chart)
                        <section class="sec reveal" id="sec-chart">
                            <div class="card r18 p20">
                                <div class="row between g10">
                                    <h2 class="fs15 fw9">نمودار قیمت فروش</h2>
                                    <span class="fs12 sub fw7" id="selected-chart-price-title">{{ $product->title }}</span>
                                </div>
                                <div class="vit-chart-wrap">
                                    <div id="empty-chart" style="display:none" class="fs12 sub fw7">
                                        در سی روز گذشته تغییر قیمتی برای این کالا ثبت نشده است.
                                    </div>
                                    <div id="chart"></div>
                                </div>
                                <ul class="vit-chart-labels chart-prices-label" id="chart-prices-label" style="list-style:none;padding:0;margin:12px 0 0">
                                    @foreach ($product->prices()->orderBy('stock', 'desc')->get() as $chart_price)
                                        <li>
                                            <label data-action="{{ route('front.products.priceChart', ['price' => $chart_price]) }}"
                                                   data-title="{{ $chart_price->getAttributesName() }}"
                                                   title="{{ $chart_price->getAttributesName() }}"
                                                   @if($loop->first) class="on" @endif>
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
                        <section class="sec reveal" id="sec-specs">
                            <div class="card r18 p20">
                                <div class="row between g10">
                                    <h2 class="fs15 fw9">مشخصات {{ $product->title }}</h2>
                                </div>
                                @php
                                    // FIX مقیاس قدیمی: مشخصات یک‌بار لود می‌شوند (بدون N+1)
                                    $product_specifications = $product->specifications;
                                @endphp
                                {{-- فاز ۲۳۲ — مشخصات در حالت اول جمع است؛ با «نمایش بیشتر» باز می‌شود --}}
                                <div class="vit-clamp vit-clamped mt12" data-vit-specblock>
                                    @foreach ($product->specificationGroups->unique() as $vitSpecGroup)
                                        <div class="spec-group-title mt16"><svg class="ic ic16 red"><use href="#i-package"/></svg> {{ $vitSpecGroup->name }}</div>
                                        <table class="spec-table">
                                            <tbody>
                                                @foreach ($product_specifications->where('pivot.specification_group_id', $vitSpecGroup->id) as $vitSpecification)
                                                    <tr>
                                                        <th>{{ $vitSpecification->name }}</th>
                                                        <td>{!! nl2br(htmlentities($vitSpecification->pivot->value)) !!}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-ghost btn-sm mt12" data-moreless="[data-vit-specblock]">نمایش بیشتر</button>
                            </div>
                        </section>
                    @endif

                    {{-- امتیاز و دیدگاه‌ها --}}
                    <section class="sec reveal" id="sec-reviews">
                        <div class="card r18 p20">
                            <h2 class="fs15 fw9">امتیاز و دیدگاه کاربران</h2>

                            <div class="rev-layout mt14">

                                {{-- ریل سمت راست: خلاصه امتیاز + ثبت دیدگاه --}}
                                <aside class="rev-side" aria-label="خلاصه امتیاز و ثبت دیدگاه">
                                    <div class="rev-side-in">
                                        <div class="rs-big">
                                            @if ($reviews->count())
                                                <div class="v">{{ vitrin_fa_num(number_format($vitRating, 1)) }}<small>از ۵</small></div>
                                                <div class="st">
                                                    @for ($vitStar = 1; $vitStar <= 5; $vitStar++)
                                                        <svg class="ic ic14 {{ $vitStar <= round($vitRating) ? 'gold' : '' }}" style="{{ $vitStar <= round($vitRating) ? 'fill:var(--gold)' : '' }}"><use href="#i-star"/></svg>
                                                    @endfor
                                                </div>
                                                <div class="c">از {{ vitrin_fa_num($vitReviewsCount) }} نظر ثبت‌شده</div>
                                            @else
                                                <div class="v">—</div>
                                                <div class="c">هنوز امتیازی ثبت نشده است</div>
                                            @endif
                                        </div>

                                        @if (count($ProductAbilityScores) && $reviews->count())
                                            <hr class="rs-split">
                                            <div class="rev-bars">
                                                @foreach ($ProductAbilityScores as $vitAbilityScore)
                                                    <div class="rev-bar">
                                                        <span>{{ $vitAbilityScore->name }}</span>
                                                        <span class="track"><i style="width:{{ (100 / 5) * $vitAbilityScore->value }}%"></i></span>
                                                        <span class="pct">{{ vitrin_fa_num($vitAbilityScore->value) }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <hr class="rs-split">
                                        <div class="rs-note">اگر این کالا را خریده‌اید تجربه‌تان برای دیگران بنویسید.</div>
                                        @auth('web')
                                            <button type="button" class="btn btn-red btn-block" data-vit-review-modal><svg class="ic ic16"><use href="#i-star"/></svg> ثبت دیدگاه</button>
                                        @else
                                            <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="btn btn-red btn-block"><svg class="ic ic16"><use href="#i-star"/></svg> ثبت دیدگاه</a>
                                        @endauth
                                    </div>
                                </aside>

                                {{-- ستون اصلی: مرتب‌سازی + فهرست دیدگاه‌ها --}}
                                <div class="rev-main">
                                    @if ($reviews->count())
                                        <div class="minitabs underline mt20" role="tablist" aria-label="مرتب‌سازی دیدگاه‌ها">
                                            <input name="UrlGetComment" type="hidden" value="{{ route('front.products.getComments') }}">
                                            <input name="poduct_id" type="hidden" value="{{ $product->id }}">
                                            <input type="hidden" name="sortComment" value="new">
                                            <button type="button" class="on" data-review-sort="new">جدیدترین</button>
                                            <button type="button" data-review-sort="Buyerscomments">خریداران</button>
                                            <button type="button" data-review-sort="moreLike">مفیدترین</button>
                                        </div>
                                    @endif

                                    {{-- فاز ۲۳۲ — فهرست دیدگاه‌ها در حالت اول جمع است --}}
                                    <div id="product-reviews-list" class="vit-clamp vit-clamped">
                                        <div class="col g12 mt16 js-vit-review-list">
                                            @php
                                                /* یکسان‌سازی دو شاخهٔ تکراری (reviews-comments قدیمی):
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
                                                        $vitAvatarColors = ['#e62e4d', '#0e9f6e', '#f2b420', '#8b5cf6', '#f97316'];
                                                        $vitAvatarColor = $vitAvatarColors[$loop->index % 5];
                                                    @endphp
                                                    <div class="review-card">
                                                        <div class="rhead">
                                                            <div class="ruser">
                                                                <span class="avatar av-32" style="background:{{ $vitAvatarColor }}">{{ mb_substr($vitReviewer, 0, 1) }}</span>
                                                                <div>
                                                                    <div class="rname">{{ $vitReviewer }}</div>
                                                                    <div class="rdate">{{ jdate($review->created_at)->format('%d %B %Y') }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="row g6">
                                                                <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                                                                <span class="fs12 fw8">{{ vitrin_fa_num($review->rating) }}</span>
                                                            </div>
                                                        </div>

                                                        @if ($review->title)
                                                            <div class="fs12 fw9">{{ $review->title }}</div>
                                                        @endif

                                                        @if ($review->suggest || $review->seller?->seller_info?->business_name)
                                                            <div class="rbuy">
                                                                @if ($review->suggest)
                                                                    @if ($review->suggest === 'yes')
                                                                        <span class="rb-chip"><svg class="ic ic12"><use href="#i-thumbup"/></svg> خریدار این کالا را پیشنهاد می‌کند</span>
                                                                    @elseif ($review->suggest === 'no')
                                                                        <span class="rb-chip"><svg class="ic ic12"><use href="#i-thumbdown"/></svg> خریدار این کالا را پیشنهاد نمی‌کند</span>
                                                                    @else
                                                                        <span class="rb-chip"><svg class="ic ic12"><use href="#i-help"/></svg> خریدار مطمئن نیست</span>
                                                                    @endif
                                                                @endif
                                                                @if ($review->seller?->seller_info?->business_name)
                                                                    <span class="rb-chip"><svg class="ic ic12"><use href="#i-store"/></svg> خرید از فروشگاه: <b>{{ $review->seller->seller_info->business_name }}</b></span>
                                                                @endif
                                                            </div>
                                                        @endif

                                                        @if ($review->points->count() && ($review->points->where('type', 'positive')->count() || $review->points->where('type', 'negative')->count()))
                                                            <div class="rattribs">
                                                                @foreach ($review->points->where('type', 'positive') as $vitPoint)
                                                                    <span class="rattr pos"><svg class="ic"><use href="#i-thumbup"/></svg> {{ $vitPoint->text }}</span>
                                                                @endforeach
                                                                @foreach ($review->points->where('type', 'negative') as $vitPoint)
                                                                    <span class="rattr neg"><svg class="ic"><use href="#i-thumbdown"/></svg> {{ $vitPoint->text }}</span>
                                                                @endforeach
                                                            </div>
                                                        @endif

                                                        <p class="rtext">{!! nl2br(htmlentities($review->body)) !!}</p>

                                                        <div class="rfoot">
                                                            <div class="comment-like-container comments-likes">
                                                                <button type="button" class="rhelp btn-like likes-count" data-action="{{ route('front.reviews.like', ['review' => $review]) }}" data-counter="{{ $review->likes_count }}">
                                                                    <svg class="ic ic12"><use href="#i-thumbup"/></svg> مفید بود <span>{{ vitrin_fa_num($review->likes_count) }}</span>
                                                                </button>
                                                                <button type="button" class="rhelp btn-like dislikes-count" data-action="{{ route('front.reviews.dislike', ['review' => $review]) }}" data-counter="{{ $review->dislikes_count }}">
                                                                    <svg class="ic ic12"><use href="#i-thumbdown"/></svg> <span>{{ vitrin_fa_num($review->dislikes_count) }}</span>
                                                                </button>
                                                            </div>
                                                            @if ($review->suggest === 'yes')
                                                                <span class="badge b-soft-green ms-auto">خرید تأییدشده</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="qa-item">
                                                    <div class="q"><svg class="ic ic16 red"><use href="#i-help"/></svg> هنوز هیچ یک از خریداران نظر خود را ارسال نکرده‌اند.</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- فاز ۲۳۲ — دکمهٔ نمایش بیشتر/کمتر فهرست دیدگاه‌ها --}}
                                    <button type="button" class="btn btn-ghost btn-sm mt12" data-moreless="#product-reviews-list">نمایش بیشتر</button>

                                    @include('front::partials.vitrin-pagination', ['paginator' => $reviews])

                                    <div class="rv-cta mt20">
                                        <div class="rv-cta-txt">
                                            <h3 class="fs16">تجربه‌تان از این کالا را با دیگران به اشتراک بگذارید</h3>
                                            <p class="fs12 sub mt6">خریدار این کالا هستید؟ امتیاز بدهید تا دیگران با اطمینان خرید کنند.</p>
                                        </div>
                                        <div class="rv-cta-btns">
                                            @auth('web')
                                                <button type="button" class="btn btn-red" data-vit-review-modal><svg class="ic ic16"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</button>
                                            @else
                                                <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="btn btn-red"><svg class="ic ic16"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</a>
                                            @endauth
                                        </div>
                                    </div>
                                </div><!-- /rev-main -->
                            </div><!-- /rev-layout -->

                            {{-- شناسه کالا (هوک قدیمی footer-product-id) --}}
                            <div class="footer-product-id" data-id="{{ $product->id }}">
                                <span>شناسه کالا:</span>
                                <span>DKP - {{ vitrin_fa_num($product->id) }}</span>
                            </div>
                        </div>
                    </section>

                    {{-- پرسش و پاسخ — کامپوننت قدیمی دست‌نخورده (فرم با روت front.product.comments) --}}
                    <section class="sec reveal" id="sec-questions">
                        <div class="card r18 p20 vit-qa">
                            <h2 class="fs15 fw9">پرسش و پاسخ</h2>
                            <input name="UrlGetQuestions" type="hidden" value="{{ route('front.products.getQuestions') }}">
                            <input type="hidden" name="sortQuestions" value="new">
                            @include('front::components.comments', [
                                'model' => $product,
                                'route_link' => route('front.product.comments', ['product' => $product]),
                                'message' => 'هیچ پرسشی برای این محصول ثبت نشده است. اولین نفر باشید!'
                            ])

                            {{-- فاز ۲۳۲ — دکمهٔ نمایش بیشتر/کمتر فهرست پرسش‌ها --}}
                            <button type="button" class="btn btn-ghost btn-sm mt12" data-moreless="#product-comment-list">نمایش بیشتر</button>
                        </div>
                    </section>

                </div><!-- /p3-content -->

                {{-- کارت شناور محصول --}}
                <aside class="p3-float" aria-label="کارت خرید شناور محصول">
                    <div class="card">
                        <div class="ff-img">
                            <img src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
                            @if ($vitOffPercent && $vitOffPercent > 0)
                                <span class="badge b-red">٪{{ vitrin_fa_num($vitOffPercent) }} تخفیف</span>
                            @endif
                        </div>
                        <div class="ff-title">{{ $product->title }}</div>
                        @if ($vitRating)
                            <div class="ff-rate">
                                <svg class="ic ic14" style="fill:var(--gold);color:var(--gold)"><use href="#i-star"/></svg>
                                {{ vitrin_fa_num(number_format($vitRating, 1)) }}
                                <span class="cnt">({{ vitrin_fa_num($vitReviewsCount) }} نظر)</span>
                            </div>
                        @endif
                        @if ($vitFloatColors->count())
                            <div class="ff-colors">
                                <span class="lbl">رنگ: <span class="js-vit-colorname">{{ $vitSelectedColorName }}</span></span>
                                @foreach ($vitFloatColors as $vitFloatColor)
                                    @php
                                        $vitColorValue = '#cccccc';
                                        try { $vitColorValue = $vitFloatColor->value ?: '#cccccc'; } catch (\Throwable $e) {}
                                        $vitColorIsOn = $selected_price ? (bool) $selected_price->get_attributes()->find($vitFloatColor->id) : false;
                                        $vitColorHasStock = $product->hasAttributeStock($vitFloatColor);
                                    @endphp
                                    {{-- فاز ۲۵۹ — همهٔ رنگ‌های محصول با کلیک، تنوع اصلی را عوض می‌کنند --}}
                                    <button type="button"
                                            class="ff-dot {{ $vitColorIsOn ? 'on' : '' }}"
                                            style="background:{{ $vitColorValue }};{{ $vitColorHasStock ? '' : 'opacity:.4' }}"
                                            title="{{ $vitFloatColor->name }}"
                                            aria-label="{{ $vitFloatColor->name }}"
                                            data-vit-color-id="{{ $vitFloatColor->id }}"></button>
                                @endforeach
                            </div>
                        @endif
                        <div class="ff-price">
                            {{-- فاز ۲۵۹ — المان‌های تخفیف همیشه رندر می‌شوند تا با تغییر تنوع
                                 به‌روز شوند (applyRow)؛ مقدار اولیه بدون تخفیف = hidden --}}
                            <span class="old js-vit-old" @if (!$vitOldPrice) hidden @endif>{{ $vitOldPrice ? vitrin_fa_num(number_format($vitOldPrice)) : '' }}</span>
                            <span class="new js-vit-price">{{ $vitBuyable ? vitrin_fa_num(number_format($vitSalePrice)) : 'ناموجود' }} <small>تومان</small></span>
                            <span class="badge b-red js-vit-off" @if (!($vitOffPercent && $vitOffPercent > 0)) hidden @endif>٪{{ vitrin_fa_num($vitOffPercent ?: 0) }}</span>
                        </div>
                        @if ($vitBuyable)
                            <div>
                                <div class="fs11 sub mt6 js-vit-stocktext">
                                    @if ($vitStock > 0 && $vitStock <= 5)
                                        فقط <b class="red">{{ vitrin_fa_num($vitStock) }} عدد</b> در انبار باقی مانده
                                    @elseif ($vitStock > 0)
                                        <span class="green fw8">موجود در انبار</span>
                                    @else
                                        <span class="red fw8">ناموجود</span>
                                    @endif
                                </div>
                            </div>
                            <button type="button"
                                    class="btn btn-red btn-block btn-add-to-cart add-to-cart js-vit-cart-btn"
                                    data-price_id="{{ $selected_price->id }}"
                                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                                    data-product="{{ $product->slug }}">
                                <svg class="ic ic16"><use href="#i-cart"/></svg> افزودن به سبد خرید
                            </button>
                        @endif
                        <div class="ff-rows">
                            {{-- فاز ۲۵۹ — گارانتی و ارسال کارت شناور هم با تغییر تنوع
                                 همگام می‌شوند (کلاس‌های js-vit-warranty / js-vit-shipping) --}}
                            <div class="ff-row js-vit-warranty"><svg class="ic ic14 green"><use href="#i-shield"/></svg> {{ $vitWarranty }}</div>
                            <div class="ff-row js-vit-shipping" data-vit-ship-site="ارسال از انبار فروشگاه" data-vit-ship-seller="ارسال توسط فروشنده"><svg class="ic ic14 orange"><use href="#i-truck"/></svg> {{ $selected_price && $selected_price->seller ? 'ارسال توسط فروشنده' : 'ارسال از انبار فروشگاه' }}</div>
                            <div class="ff-row"><svg class="ic ic14 green"><use href="#i-checkc"/></svg> ۷ روز ضمانت بازگشت بدون قید و شرط</div>
                        </div>
                        {{-- فاز ۲۳۱ — علاقه‌مندی کارت شناور: همان موتور AJAX تم (یک قلب) --}}
                        <div class="vit-fav-row">
                            @auth('web')
                                <button type="button"
                                        class="btn btn-ghost js-vit-fav {{ !empty($favorite) ? 'on' : '' }}"
                                        data-vit-fav="{{ $product->id }}"
                                        data-action="{{ route('front.favorites.store') }}"
                                        aria-pressed="{{ !empty($favorite) ? 'true' : 'false' }}"
                                        aria-label="افزودن به علاقه‌مندی">
                                    <svg class="ic ic16"><use href="#i-heart"/></svg>
                                    <span class="js-vit-fav-label">{{ !empty($favorite) ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}</span>
                                </button>
                            @else
                                <a class="btn btn-ghost js-vit-fav"
                                   href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}"
                                   aria-label="افزودن به علاقه‌مندی">
                                    <svg class="ic ic16"><use href="#i-heart"/></svg>
                                    <span class="js-vit-fav-label">علاقه‌مندی</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </aside>
            </div><!-- /p3-grid -->
        </div>

        {{-- کالاهای مشابه (ریل واقعی related_products) --}}
        @if (count($related_products))
            <section class="sec reveal" id="sec-similar">
                <div class="wrap">
                    <div class="sec-head" data-rail-scope>
                        <div class="row g10">
                            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
                            <div>
                                <h2 class="sec-title">کالاهای مشابه</h2>
                                <div class="sec-sub">گزینه‌های نزدیک به این کالا</div>
                            </div>
                        </div>
                        <div class="row g8 ms-auto">
                            <div class="dots" data-dots></div>
                            <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                            <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                        </div>
                    </div>
                    <div class="rail pw-6" data-rail>{{-- فاز ۲۴۱ — حداقل ۶ کارت در دید --}}
                        <div class="rail-track">
                            @foreach ($related_products as $related_product)
                                @include('front::partials.product-card', ['product' => $related_product, 'withTimer' => false])
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif

    {{-- ==========================================================
         مودال سایز بندی (دیتای واقعی sizeType)
         ========================================================== --}}
    @if ($product->sizeType)
        <div class="vit-ov" id="vit-size-ov" hidden>
            <div class="rv-modal vit-rv-wide">
                <div class="rv-head">
                    <div class="rv-title">راهنمای سایزبندی</div>
                    <button type="button" class="rv-x" data-vit-ov-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
                </div>
                <div class="rv-body">
                    {!! $product->sizeType->description !!}
                    <div class="vit-chart-wrap">
                        <table class="spec-table">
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
    <div class="vit-ov" id="vit-stock-ov" hidden>
        <div class="rv-modal">
            <div class="rv-head">
                <div class="rv-title">اطلاع از موجودی</div>
                <button type="button" class="rv-x" data-vit-ov-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
            </div>
            <div class="rv-body">
                <div class="rs-note">به‌محض موجود شدن این کالا به شما خبر می‌دهیم.</div>
                <input class="inp" type="text" id="stock-name" name="name" placeholder="نام و نام خانوادگی">
                <input class="inp" type="text" id="stock-mobile" name="mobile" dir="ltr" inputmode="numeric" placeholder="09xxxxxxxxx">
                <button type="button" id="sendStockNotifyBtn" class="btn btn-red btn-block">
                    <svg class="ic ic16"><use href="#i-bell"/></svg> به من خبر بده
                </button>
            </div>
        </div>
    </div>

    {{-- ==========================================================
         مودال ثبت دیدگاه — تبدیل add-review قدیمی به قالب ویترین
         (همهٔ شناسه‌ها/نام فیلدهای قدیمی حفظ شده تا روت/CSRF/AJAX کار کند)
         ========================================================== --}}
    @auth('web')
        <div class="vit-ov" id="add-product-review-modal" data-action="{{ route('front.reviews.show', ['product' => $product]) }}" hidden>
            <div class="rv-modal vit-rv-wide">
                <div class="rv-head">
                    <div class="rv-title">ثبت نظر جدید <span class="fs11 sub fw7">— {{ $product->title }}</span></div>
                    <button type="button" class="rv-x" data-vit-ov-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
                </div>
                <div class="rv-body">
                    <form id="add-product-review-form" action="{{ route('front.reviews.store') }}" method="post">
                        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری --}}
                        {!! \App\Services\CommentProtection::hiddenFields() !!}
                        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
                            <div class="row g10">
                                <x-captcha point="comments" />
                            </div>
                        @endif
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        {{-- امتیاز ستاره‌ای — رادیوهای مخفی + ستاره‌های قالب --}}
                        <div class="rv-label">امتیاز شما به این کالا<b class="req">*</b></div>
                        <div class="vit-stars" role="radiogroup" aria-label="امتیاز از ۵">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="review-star-input-{{ $i }}" value="{{ $i }}" required>
                                <label class="review-star" for="review-star-input-{{ $i }}"
                                       data-value="{{ $i }}" data-text="{{ [1 => 'خیلی بد', 2 => 'بد', 3 => 'معمولی', 4 => 'خوب', 5 => 'عالی'][$i] }}"
                                       aria-label="{{ vitrin_fa_num($i) }} ستاره از ۵">
                                    <svg class="ic ic22"><use href="#i-star"/></svg>
                                </label>
                            @endfor
                        </div>
                        <div class="vit-rv-meta" id="review-rating-text"></div>

                        @if (auth('web')->user()->hasBoughtProduct($product))
                            {{-- پیشنهاد به دیگران — ساختار و شناسه‌های قدیمی حفظ شده --}}
                            <div class="rv-label mt12">خرید این محصول را به دیگران ...</div>
                            <div class="row g8 wrap-f">
                                <label class="btn btn-ghost btn-sm" for="review-suggest-yes">
                                    <input class="d-none" type="radio" id="review-suggest-yes" name="suggest" value="yes" style="display:none">
                                    <svg class="ic ic14 green"><use href="#i-thumbup"/></svg> پیشنهاد می‌کنم
                                </label>
                                <label class="btn btn-ghost btn-sm" for="review-suggest-not-sure">
                                    <input class="d-none" type="radio" id="review-suggest-not-sure" name="suggest" value="not_sure" style="display:none">
                                    <svg class="ic ic14 gold"><use href="#i-help"/></svg> مطمئن نیستم
                                </label>
                                <label class="btn btn-ghost btn-sm" for="review-suggest-no">
                                    <input class="d-none" type="radio" id="review-suggest-no" name="suggest" value="no" style="display:none">
                                    <svg class="ic ic14 red"><use href="#i-thumbdown"/></svg> پیشنهاد نمی‌کنم
                                </label>
                            </div>
                        @endif

                        <div class="rv-label mt12">عنوان نظر شما<b class="req">*</b></div>
                        <input class="inp" name="title" type="text" placeholder="عنوان نظر خود را بنویسید" required>

                        {{-- نقاط قوت/ضعف — ساختار و شناسه‌های قدیمی حفظ شده --}}
                        <div class="row g10 wrap-f mt12">
                            <div class="col g6" id="advantages" style="flex:1;min-width:220px">
                                <div class="rv-label">نقاط قوت</div>
                                <div class="frow g6">
                                    <input class="inp" type="text" id="advantage-input" autocomplete="off" value="" placeholder="یک نقطه قوت بنویسید">
                                    <button class="btn btn-ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px"><svg class="ic ic16"><use href="#i-plus"/></svg></button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-advantages-list"></div>
                            </div>
                            <div class="col g6" id="disadvantages" style="flex:1;min-width:220px">
                                <div class="rv-label">نقاط ضعف</div>
                                <div class="frow g6">
                                    <input class="inp" type="text" id="disadvantage-input" autocomplete="off" value="" placeholder="یک نقطه ضعف بنویسید">
                                    <button class="btn btn-ghost js-icon-form-add" type="button" aria-label="افزودن" style="width:44px"><svg class="ic ic16"><use href="#i-plus"/></svg></button>
                                </div>
                                <div class="vit-chip-add form-comment-dynamic-labels js-disadvantages-list"></div>
                            </div>
                        </div>

                        <div class="rv-label mt12">متن نظر شما<b class="req">*</b></div>
                        <textarea name="body" class="inp" rows="5" placeholder="متن خود را بنویسید" required></textarea>

                        <button type="submit" class="rv-submit ready" style="margin-top:6px">
                            <svg class="ic ic16"><use href="#i-send"/></svg> ثبت نظر
                        </button>
                        <p class="rv-note">با «ثبت نظر» موافقت خود را با قوانین انتشار محتوا در {{ option('info_site_title', 'اوپاشاپ') }} اعلام می‌کنم.</p>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    {{-- ==========================================================
         نوار خرید چسبان پایین صفحه (product-3.html) — theme.js پس از
         گذر از buybox آن را نشان می‌دهد؛ همان موتور افزودن به سبد قدیمی
         ========================================================== --}}
    @if ($vitBuyable)
        <div class="sticky-buy">
            <div class="wrap-w row between g12">
                <div class="row g12 grow">
                    <span class="fs13 fw8 clamp1">{{ $product->title }}</span>
                    <span class="fs15 fw9 red shrink0"><span class="js-vit-price">{{ vitrin_fa_num(number_format($vitSalePrice)) }}</span> <small class="fs11 sub fw7">تومان</small></span>
                </div>
                <button type="button"
                        class="btn btn-red btn-sm shrink0 btn-add-to-cart add-to-cart js-vit-cart-btn"
                        data-price_id="{{ $selected_price->id }}"
                        data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                        data-product="{{ $product->slug }}">
                    <svg class="ic ic16"><use href="#i-cart"/></svg> افزودن به سبد
                </button>
            </div>
        </div>
    @endif

@endif

@endsection

@push('scripts')
    <script>
        /* ---------- داده‌های صفحه برای theme.js (لایت‌باکس گالری و…) ---------- */
        window.VITRIN_GALLERY = @js($vitGallery);
        @if ($vitBuyable)
        window.VITRIN_PRODUCT = {
            title: @js($product->title),
            img: @js($vitGallery['official'][0]['src']),
            color: @js($vitFloatColors->firstWhere(fn ($c) => $selected_price->get_attributes()->find($c->id))?->name),
            seller: @js($vitSellerName),
            price: @js(vitrin_fa_num(number_format($vitSalePrice)) . ' تومان')
        };
        @endif
    </script>

    <script>
        /* =====================================================================
           لایهٔ صفحهٔ تک‌محصول — ویترین (product-3)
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
                if (window.vitrinToast) { window.vitrinToast(msg, null); }
            }

            /* ---------- علاقه‌مندی (فاز ۲۳۱) — یک قلب، یک موتور AJAX مطمئن ----------
               همهٔ دکمه‌های [data-vit-fav] صفحه (باکس خرید + کارت شناور) هم‌زمان
               با هم sync می‌شوند؛ پاسخ سرور مرجع واقعی state است. */
            document.querySelectorAll('[data-vit-fav]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var pid = btn.getAttribute('data-vit-fav');
                    var action = btn.getAttribute('data-action');
                    if (!action || btn.classList.contains('busy')) return;

                    var all = document.querySelectorAll('[data-vit-fav="' + pid + '"]');
                    btn.classList.add('busy');

                    fetch(action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf(),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams({ product_id: pid })
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (d) {
                            btn.classList.remove('busy');
                            if (!d || !d.action) { toast('خطا در ثبت علاقه‌مندی'); return; }
                            var on = d.action === 'create';
                            all.forEach(function (x) {
                                x.classList.toggle('on', on);
                                x.setAttribute('aria-pressed', on ? 'true' : 'false');
                                var lb = x.querySelector('.js-vit-fav-label');
                                if (lb) lb.textContent = on ? 'علاقه‌مندی فعال' : 'علاقه‌مندی';
                                var sv = x.querySelector('svg');
                                if (sv) sv.style.fill = on ? 'var(--red)' : '';
                            });
                        })
                        .catch(function () {
                            btn.classList.remove('busy');
                            toast('خطا در ثبت علاقه‌مندی');
                        });
                });
            });

            /* ---------- گالری: دکمهٔ «گالری کامل» + لایت‌باکس عکس‌ها ---------- */
            var galBtn = document.querySelector('[data-gal-all]');
            if (galBtn) galBtn.addEventListener('click', function () {
                if (typeof window.VitrinLightboxOpen === 'function') window.VitrinLightboxOpen();
            });
            document.querySelectorAll('[data-lb-open]').forEach(function (b) {
                b.addEventListener('click', function () {
                    if (typeof window.VitrinLightboxOpen === 'function') window.VitrinLightboxOpen();
                });
            });

            /* ---------- تب‌های چسبان: اسکرول نرم + scrollspy (لایهٔ product-3) ---------- */
            var bar = document.querySelector('.ptabs-bar');
            if (bar) {
                var tabs = Array.prototype.slice.call(bar.querySelectorAll('.ptab'));
                var secs = tabs
                    .map(function (t) { return document.getElementById(t.getAttribute('data-ptarget')); })
                    .filter(Boolean);
                function setActive(id) {
                    tabs.forEach(function (t) { t.classList.toggle('on', t.getAttribute('data-ptarget') === id); });
                    var on = bar.querySelector('.ptab.on');
                    if (on && bar.scrollWidth > bar.clientWidth + 2) {
                        var r = on.getBoundingClientRect(), b2 = bar.getBoundingClientRect();
                        if (r.left < b2.left - 1 || r.right > b2.right + 1) {
                            var delta = (r.left + r.right) / 2 - (b2.left + b2.right) / 2;
                            bar.scrollTo({ left: bar.scrollLeft + delta, behavior: 'smooth' });
                        }
                    }
                }
                tabs.forEach(function (t) {
                    t.addEventListener('click', function () {
                        var el = document.getElementById(t.getAttribute('data-ptarget'));
                        if (!el) return;
                        setActive(t.getAttribute('data-ptarget'));
                        var top = el.getBoundingClientRect().top + (window.scrollY || document.documentElement.scrollTop) - 88;
                        window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                    });
                });
                if ('IntersectionObserver' in window && secs.length) {
                    var obs = new IntersectionObserver(function (ents) {
                        ents.forEach(function (en) { if (en.isIntersecting) setActive(en.target.id); });
                    }, { rootMargin: '-25% 0px -55% 0px' });
                    secs.forEach(function (s) { obs.observe(s); });
                }
            }

            /* ---------- پوشش‌های صفحه (باز/بستن) ---------- */
            function openOv(id) { var ov = document.getElementById(id); if (ov) ov.hidden = false; }
            function closeOv(ov) { if (ov) ov.hidden = true; }
            document.addEventListener('click', function (e) {
                var closer = e.target.closest('[data-vit-ov-close]');
                if (closer) { closeOv(closer.closest('.vit-ov')); return; }
                if (e.target.classList && e.target.classList.contains('vit-ov')) closeOv(e.target);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') document.querySelectorAll('.vit-ov:not([hidden])').forEach(closeOv);
            });

            var sizeBtn = document.querySelector('[data-vit-size-modal]');
            if (sizeBtn) sizeBtn.addEventListener('click', function () { openOv('vit-size-ov'); });

            /* ---------- اشتراک‌گذاری ---------- */
            var shareBtn = document.querySelector('[data-vit-share]');
            if (shareBtn) shareBtn.addEventListener('click', function () {
                var box = document.querySelector('.vit-share-links');
                if (box) box.hidden = !box.hidden;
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
               موتور تنوع — جزیرهٔ vitrin_variants_payload + endpoint prices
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
            /* فاز ۲۸۵ — «ارزان‌ترین ردیفِ حاوی همهٔ ویژگی‌های انتخاب‌شده» —
               جزیرهٔ payload از قبل ارزان‌ترین‌اول مرتب است ⇒ اولین ردیفِ منطبق.
               (فاز ۲۸۴ «تطبیق دقیق» را اولویت داده بود؛ ریشهٔ ناهماهنگی
               «بار اول ارزان‌ترینِ سایت، بعد از تعویض رنگ ردیف گران‌تر فروشنده» —
               حالا سرور و فرانت هر دو ارزان‌ترین را انتخاب می‌کنند.) */
            function findRow(ids) {
                var rows = payload();
                if (!ids.length) return rows[0] || null;
                var sub = rows.filter(function (r) {
                    return ids.every(function (id) { return (r.attrs || []).map(String).indexOf(id) !== -1; });
                });
                return sub.length ? sub[0] : null;
            }
            function colorNames() {
                return Array.prototype.slice.call(root.querySelectorAll('.vit-vg-color input.variant-selector:checked'))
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
            function setStockUI(stock) {
                var box = root.querySelector('[data-vit-stockbox]');
                if (!box) return;
                var bar = box.querySelector('.stock');
                var txt = box.querySelector('.js-vit-stock');
                var stockText = root.querySelector('.js-vit-stocktext');
                var light = '';
                if (stock > 0 && stock <= 5) {
                    light = '<div class="stock light"><i style="width:' + Math.min(100, Math.max(10, stock * 20)) + '%"></i></div>' +
                            '<div class="fs11 sub mt6">فقط <b class="red js-vit-stock">' + fa(stock) + ' عدد</b> در انبار باقی مانده</div>';
                } else if (stock > 0) {
                    light = '<div class="fs11 mt6 green fw8"><svg class="ic ic14 green"><use href="#i-checkc"/></svg> موجود در انبار — آماده ارسال</div>';
                } else {
                    light = '<div class="fs11 mt6 red fw8">این تنوع در حال حاضر ناموجود است</div>';
                }
                box.innerHTML = light;
                if (stockText) {
                    stockText.innerHTML = stock > 0 && stock <= 5
                        ? 'فقط <b class="red">' + fa(stock) + ' عدد</b> در انبار باقی مانده'
                        : (stock > 0 ? '<span class="green fw8">موجود در انبار</span>' : '<span class="red fw8">ناموجود</span>');
                }
            }
            /* فاز ۲۸۴ — اعمال هویت فروشندهٔ یک ردیف جزیره روی همهٔ نقاط صفحه:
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
                        box.innerHTML = '<img src="' + vitAssetUrl(row.seller_logo) + '" alt="' + name + '" width="32" height="32" style="border-radius:50%;object-fit:cover">';
                    } else {
                        var initial = (name || 'ف').charAt(0);
                        box.innerHTML = '<span class="avatar av-32" style="background:#e62e4d">' + initial + '</span>';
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
                    var icon = el.querySelector('.ic');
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
                /* فاز ۲۵۹ — فقط نود متنیِ عدد عوض می‌شود تا تگ smallِ «تومان»
                   داخل کارت شناور حفظ بماند (قبلاً textContent کل فرزندان را می‌خورد) */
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
                document.querySelectorAll('.js-vit-warranty .ic').forEach(function (ic) { ic.style.display = ''; });
                document.querySelectorAll('.js-vit-warranty').forEach(function (el) {
                    var icon = el.querySelector('.ic');
                    el.textContent = warrantyText(row);
                    if (icon) el.insertBefore(icon, el.firstChild);
                });
                document.querySelectorAll('.js-vit-cart-btn').forEach(function (btn) {
                    btn.setAttribute('data-price_id', row.id);
                    if (+row.stock <= 0) { btn.setAttribute('disabled', 'disabled'); btn.style.opacity = '.6'; }
                    else { btn.removeAttribute('disabled'); btn.style.opacity = ''; }
                });
                /* کارت شناور: هم‌گام‌سازی دات‌های رنگ + نام رنگ انتخابی */
                var vitColorName = colorNames()[0] || '';
                document.querySelectorAll('.js-vit-colorname').forEach(function (el) { el.textContent = vitColorName; });
                document.querySelectorAll('.ff-dot[data-vit-color-id]').forEach(function (dot) {
                    dot.classList.toggle('on', (row.attrs || []).map(String).indexOf(dot.getAttribute('data-vit-color-id')) !== -1);
                });
                /* فاز ۲۸۴ — همگام‌سازی هویت فروشندهٔ تنوع از جزیرهٔ داده.
                   ریشهٔ باگ «قیمتِ تنوع فروشنده می‌آمد ولی نامِ فروشنده نامِ خودِ
                   سایت می‌ماند»: تا پیش از این نام فروشنده فقط از پاسخ AJAX
                   prices می‌آمد که ارزان‌ترین ردیفِ ابرمجموعه را انتخاب می‌کرد،
                   نه دقیقاً همان تنوع؛ حالا ردیف جزیره خودش هویت فروشنده را
                   حمل می‌کند و قیمت و نام همیشه از یک ردیف واحد اعمال می‌شوند. */
                if (row.is_seller !== undefined && row.seller_name) {
                    vitApplySellerIdentity(row);
                }
                /* فاز ۲۸۶ — نشان «N فروشنده دیگر» با تعویض تنوع همان لحظه از
                   ردیف جزیره (row.others) به‌روز می‌شود؛ صفر ⇒ مخفی */
                var vitOthers = +row.others || 0;
                document.querySelectorAll('.js-vit-others').forEach(function (el) {
                    var cnt = el.querySelector('.js-vit-others-count');
                    if (cnt) { cnt.textContent = fa(vitOthers); }
                    if (vitOthers > 0) { el.hidden = false; el.style.display = ''; }
                    else { el.hidden = true; el.style.display = 'none'; }
                });
                /* سربرگ گروه‌ها: نام تنوع انتخاب‌شده */
                root.querySelectorAll('.vit-vg').forEach(function (grp) {
                    var checked = grp.querySelector('input.variant-selector:checked');
                    var strong = grp.querySelector('.variant-label b');
                    if (checked && strong) {
                        var lbl = checked.closest('label');
                        var name = lbl ? lbl.textContent.trim() : '';
                        var headEl = strong.getAttribute('id');
                        var groupName = grp.querySelector('.variant-label').textContent.split(':')[0].trim();
                        if (headEl && name && name.indexOf(groupName + ' ') === 0) name = name.slice(groupName.length + 1);
                        strong.textContent = name;
                    }
                });
            }
            function syncFromIsland() { applyRow(findRow(checkedIds())); }

            /* فاز ۲۵۹ — انتخاب لحظه‌ای چیپ: کلاس on/selected همان لحظهٔ کلیک اعمال
               می‌شود؛ قبلاً فقط در پاسخ سرور (fetchPrices) ست می‌شد و حس تأخیر
               می‌داد (استایل .vchip.on به :checked وابسته نیست) */
            function markChipsInstant(input) {
                if (!input || !input.name) return;
                root.querySelectorAll('input.variant-selector[name="' + input.name + '"]').forEach(function (inp) {
                    var lbl = inp.closest('label');
                    if (!lbl) return;
                    var on = inp.checked && !inp.disabled;
                    lbl.classList.toggle('on', on);
                    lbl.classList.toggle('selected', on);
                });
            }

            root.addEventListener('change', function (e) {
                if (!e.target.matches || !e.target.matches('input.variant-selector')) return;
                markChipsInstant(e.target);
                syncFromIsland();
                fetchPrices(checkedIds());
                refreshSellers();
            });

            /* فاز ۲۵۹ — دات‌های رنگ کارت شناور کلیک‌پذیرند: انتخاب رنگ، همان
               انتخابگر اصلی را به‌کار می‌اندازد (کارتی و صفحه با هم عوض می‌شوند) */
            document.querySelectorAll('.ff-dot[data-vit-color-id]').forEach(function (dot) {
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
                /* فاز ۲۵۹ — به‌جای حذف درخواست هنگام تعویض سریع (priceBusy قبلی
                   آخرین انتخاب را دور می‌ریخت)، شمارهٔ نسخه: همیشه آخرین انتخاب
                   اعمال می‌شود و پاسخ‌های کهنه نادیده گرفته می‌شوند */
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
                                lbl.classList.toggle('on', inp.checked);
                                lbl.classList.toggle('selected', inp.checked);
                                lbl.style.opacity = inp.disabled ? '.45' : '';
                                lbl.style.cursor = inp.disabled ? 'not-allowed' : '';
                            }
                        });
                        /* فاز ۲۹۲ — پنهان‌سازی تنوع‌های ناموجود پس از تعویض تنوع:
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
                                    var grp = mine.closest('.vit-vg');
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
                                        lbl.classList.toggle('on', grplbl.classList.contains('on'));
                                        lbl.classList.toggle('selected', grplbl.classList.contains('selected'));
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
                        /* فاز ۲۵۹ — همگام‌سازی ردیف «ارسال» (باکس خرید + کارت شناور)
                           با فروشندهٔ تنوع جدید (سایت / فروشندهٔ خارجی) */
                        var sellerTypeEl = doc.querySelector('.js-mini-buy-box [data-vit-is-seller]');
                        if (sellerTypeEl) {
                            var isSeller = sellerTypeEl.getAttribute('data-vit-is-seller') === 'seller';
                            document.querySelectorAll('.js-vit-shipping').forEach(function (el) {
                                var t = isSeller ? el.getAttribute('data-vit-ship-seller') : el.getAttribute('data-vit-ship-site');
                                if (t == null) { t = isSeller ? 'توسط فروشنده' : 'از انبار فروشگاه'; }
                                var icon = el.querySelector('.ic');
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
                    var color = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#f97316'][idx % 4];
                    var chips = '<span class="badge b-soft-green">کالای اصل</span>';
                    if (satisEl && satisEl.textContent.trim()) {
                        chips += '<span class="badge b-soft-teal">' + fa(satisEl.textContent.trim()) + '٪ رضایت</span>';
                    }
                    out.push(
                        '<div class="seller-row' + (idx > 2 ? ' vit-store-hidden' : '') + '">' +
                            '<div class="s-id">' +
                                '<span class="avatar av-40" style="background:' + color + '">' + (name ? name.charAt(0) : 'ف') + '</span>' +
                                '<div><b class="s-name">' + (url ? '<a href="' + url + '">' + name + '</a>' : name) + '</b>' +
                                '<div class="row g8 mt4">' + chips + '</div></div>' +
                            '</div>' +
                            '<div class="s-info"><svg class="ic ic14 green"><use href="#i-shield"/></svg> ' + (guarantee || '—') + '</div>' +
                            '<div class="s-price">' +
                                (oldEl ? '<span class="old">' + fa(oldEl.textContent.trim()) + '</span>' : '') +
                                '<b class="new">' + (newEl ? fa(newEl.textContent.trim()) : '—') + ' <small>تومان</small></b>' +
                            '</div>' +
                            '<button type="button" class="btn btn-red btn-sm btn-add-to-cart add-to-cart"' +
                                (btn ? ' data-price_id="' + btn.getAttribute('data-price_id') + '" data-action="' + btn.getAttribute('data-action') + '" data-product="' + (btn.getAttribute('data-product') || '') + '"' : ' disabled') +
                                '>افزودن به سبد خرید</button>' +
                        '</div>'
                    );
                });
                if (out.length) { list.innerHTML = out.join(''); }
                else { list.innerHTML = '<div class="fs12 sub fw7">هیچ فروشنده‌ای برای این تنوع یافت نشد.</div>'; }
                var cnt = doc.querySelector('input[name="count_stores"]');
                setSellerCount(cnt ? (+cnt.value || 0) : out.length);
                /* فاز ۲۵۹ — دکمهٔ «فروشندگان بیشتر» با تعداد ردیف‌های پاسخ هماهنگ
                   می‌شود و حالت باز قبلی ریست می‌شود */
                var moreWrap = document.querySelector('[data-vit-stores-more-wrap]');
                if (moreWrap) {
                    var moreBtn = moreWrap.querySelector('[data-vit-stores-more]');
                    if (moreBtn) { moreBtn.innerHTML = 'مشاهده فروشندگان بیشتر <svg class="ic ic14"><use href="#i-chevd"/></svg>'; }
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
                var first = root.querySelector('.product-variants input.variant-selector:checked');
                if (!first) return;
                var secStores = document.getElementById('sec-stores');
                /* فاز ۲۵۹ — شمارهٔ نسخه به‌جای قفل storesBusy: تعویض سریع تنوع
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
                            /* فاز ۲۵۹ — تنوع تک‌فروشنده: کل بخش به‌جای پیام خالی مخفی می‌شود */
                            if (secStores) { secStores.hidden = true; }
                            setSellerCount(0);
                        }
                    })
                    .catch(function () { /* خطای شبکه نباید صفحه را بشکند */ });
            }

            /* نمایش/بستن فروشندگان بیشتر */
            var moreStoresBtn = document.querySelector('[data-vit-stores-more]');
            if (moreStoresBtn) moreStoresBtn.addEventListener('click', function () {
                var hidden = document.querySelectorAll('.js-vit-stores-list .vit-store-hidden');
                var closing = hidden.length && hidden[0].style.display !== 'flex';
                hidden.forEach(function (row) { row.style.display = closing ? 'flex' : ''; });
                moreStoresBtn.innerHTML = closing
                    ? 'نمایش کمتر <svg class="ic ic14"><use href="#i-chevd"/></svg>'
                    : 'مشاهده فروشندگان بیشتر <svg class="ic ic14"><use href="#i-chevd"/></svg>';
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
                            var cnt = document.querySelector('.hcart .cnt');
                            if (res.cart_count != null) {
                                if (cnt) { cnt.textContent = fa(res.cart_count); }
                                else {
                                    var hcart = document.querySelector('.hcart');
                                    if (hcart) {
                                        cnt = document.createElement('span');
                                        cnt.className = 'cnt';
                                        cnt.textContent = fa(res.cart_count);
                                        hcart.appendChild(cnt);
                                    }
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
                        (sales.length === prices.length && sales.length ? line(sales, 'var(--gold)', true) : '') +
                        '<text x="' + (W - PAD) + '" y="' + (H - 6) + '" text-anchor="end" font-size="10" fill="var(--sub)">' + days[days.length - 1].date + '</text>' +
                        '<text x="' + PAD + '" y="' + (H - 6) + '" font-size="10" fill="var(--sub)">' + days[0].date + '</text>' +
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
                var html = '<div class="review-card">' +
                    '<div class="rhead"><div class="ruser">' +
                    '<span class="avatar av-32" style="background:#e62e4d">' + authorName.charAt(0) + '</span>' +
                    '<div><div class="rname">' + authorName + '</div><div class="rdate">' + date + '</div></div></div>' +
                    '<div class="row g6"><svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>' +
                    '<span class="fs12 fw8">' + fa(rating) + '</span></div></div>';
                if (suggestText || (storeBadge && storeBadge.textContent.trim())) {
                    html += '<div class="rbuy">';
                    if (suggestText) {
                        html += '<span class="rb-chip"><svg class="ic ic12"><use href="#i-' + (suggestNeg ? 'thumbdown' : 'thumbup') + '"/></svg> ' + suggestText + '</span>';
                    }
                    if (storeBadge && storeBadge.textContent.trim()) {
                        html += '<span class="rb-chip"><svg class="ic ic12"><use href="#i-store"/></svg> ' + storeBadge.textContent.trim() + '</span>';
                    }
                    html += '</div>';
                }
                if (points.length) {
                    html += '<div class="rattribs">';
                    points.forEach(function (p) {
                        var neg = p.classList.contains('point-negative');
                        html += '<span class="rattr ' + (neg ? 'neg' : 'pos') + '"><svg class="ic"><use href="#i-' + (neg ? 'thumbdown' : 'thumbup') + '"/></svg> ' + p.textContent.trim() + '</span>';
                    });
                    html += '</div>';
                }
                if (body) html += '<p class="rtext">' + body.innerHTML + '</p>';
                if (likeBtn || dislikeBtn) {
                    html += '<div class="rfoot"><div class="comment-like-container comments-likes">';
                    if (likeBtn) {
                        html += '<button type="button" class="rhelp btn-like likes-count" data-action="' + (likeBtn.getAttribute('data-action') || '') + '" data-counter="' + (likeBtn.getAttribute('data-counter') || '0') + '">' +
                            '<svg class="ic ic12"><use href="#i-thumbup"/></svg> مفید بود <span>' + fa(likeBtn.getAttribute('data-counter') || '0') + '</span></button>';
                    }
                    if (dislikeBtn) {
                        html += '<button type="button" class="rhelp btn-like dislikes-count" data-action="' + (dislikeBtn.getAttribute('data-action') || '') + '" data-counter="' + (dislikeBtn.getAttribute('data-counter') || '0') + '">' +
                            '<svg class="ic ic12"><use href="#i-thumbdown"/></svg> <span>' + fa(dislikeBtn.getAttribute('data-counter') || '0') + '</span></button>';
                    }
                    html += '</div>';
                    if (buyerBadge) html += '<span class="badge b-soft-green ms-auto">خرید تأییدشده</span>';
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
                var nums = links.map(pageNum).filter(function (n) { return n; });
                if (!nums.length) return '';
                var cur = Math.min.apply(null, nums.filter(function (n) { return n > 1; }).concat([nums[0]]));
                var max = Math.max.apply(null, nums);
                var html = '<div class="pagination" style="margin-top:18px">';
                var prev = links.find(function (a) { return a.getAttribute('rel') === 'prev' || /قبلی/.test(a.textContent); });
                if (prev) html += '<a href="' + prev.getAttribute('href') + '" aria-label="قبلی"><svg class="ic ic16"><use href="#i-arrowr"/></svg></a>';
                for (var p = 1; p <= max; p++) {
                    if (p === cur) { html += '<button class="on">' + fa(p) + '</button>'; }
                    else {
                        var match = links.filter(function (a) { return pageNum(a) === p; })[0];
                        html += '<a href="' + (match ? match.getAttribute('href') : '?page=' + p) + '">' + fa(p) + '</a>';
                    }
                }
                var next = links.find(function (a) { return a.getAttribute('rel') === 'next' || /بعدی/.test(a.textContent); });
                if (next) html += '<a href="' + next.getAttribute('href') + '" aria-label="بعدی"><svg class="ic ic16"><use href="#i-arrowl"/></svg></a>';
                html += '</div>';
                return html;
            }
            var reviewList = document.querySelector('.js-vit-review-list');
            var reviewPagerWrap = reviewList ? reviewList.closest('#product-reviews-list').parentElement : null;
            document.querySelectorAll('[data-review-sort]').forEach(function (tabBtn) {
                tabBtn.addEventListener('click', function () {
                    document.querySelectorAll('[data-review-sort]').forEach(function (b) { b.classList.toggle('on', b === tabBtn); });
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
                            var cards = Array.prototype.slice.call(doc.querySelectorAll('.article.review-article'))
                                .map(buildReviewCard);
                            reviewList.innerHTML = cards.length ? cards.join('') :
                                '<div class="qa-item"><div class="q"><svg class="ic ic16 red"><use href="#i-help"/></svg> هنوز هیچ دیدگاهی برای این حالت ثبت نشده است.</div></div>';
                            var pager = doc.querySelector('.paginationPager');
                            var oldPager = reviewPagerWrap ? reviewPagerWrap.querySelector('.pagination') : null;
                            if (oldPager) oldPager.remove();
                            if (reviewPagerWrap && pager) reviewPagerWrap.insertAdjacentHTML('beforeend', buildPagination(pager));
                        })
                        .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                });
            });

            /* =====================================================
               مرتب‌سازی پرسش‌ها — endpoint قدیمی front.products.getQuestions
               ===================================================== */
            var qaBox = document.querySelector('.vit-qa');
            if (qaBox) {
                /* مرتب‌سازی پرسش‌ها — قرارداد کامپوننت قدیمی: ul#myTab > li.nav-item[data-id] > a.nav-link */
                qaBox.querySelectorAll('#myTab .nav-item').forEach(function (item) {
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        var link = item.querySelector('.nav-link');
                        qaBox.querySelectorAll('#myTab .nav-link').forEach(function (l) { l.classList.remove('active'); });
                        if (link) link.classList.add('active');
                        var urlInput = qaBox.querySelector('input[name="UrlGetQuestions"]');
                        if (!urlInput) return;
                        var u = new URL(urlInput.value, window.location.origin);
                        u.searchParams.append('product_id', root.getAttribute('data-product-id'));
                        u.searchParams.append('sortComment', item.getAttribute('data-id') || 'new');
                        fetch(u.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
                            .then(function (r) { return r.text(); })
                            .then(function (html) {
                                var doc = new DOMParser().parseFromString(html, 'text/html');
                                var items = Array.prototype.slice.call(doc.querySelectorAll('.article.qa-article')).map(function (art) {
                                    var q = art.querySelector('.question-body');
                                    var answers = Array.prototype.slice.call(art.querySelectorAll('.answer'));
                                    var meta = art.querySelector('.qa-question-meta');
                                    var likeBtn = art.querySelector('.btn-like.likes-count');
                                    var dislikeBtn = art.querySelector('.btn-like.dislikes-count');
                                    var html2 = '<div class="qa-item"><div class="q"><svg class="ic ic16 red"><use href="#i-help"/></svg> ' + (q ? q.innerHTML : '') + '</div>';
                                    if (meta) html2 += '<div class="qa-question-meta" style="margin:8px 0 0 26px">' + meta.innerHTML + '</div>';
                                    answers.forEach(function (a) {
                                        var p = a.querySelector('p');
                                        var nameEl = a.querySelector('.question-answer-name');
                                        html2 += '<div class="a">' + (nameEl ? nameEl.innerHTML + ' ' : 'پاسخ ') + (p ? p.innerHTML : '') + '</div>';
                                    });
                                    if (likeBtn || dislikeBtn) {
                                        html2 += '<div class="comment-like-container comments-likes" style="margin-top:10px">';
                                        if (likeBtn) html2 += '<button type="button" class="rhelp btn-like likes-count" data-action="' + likeBtn.getAttribute('data-action') + '" data-counter="' + likeBtn.getAttribute('data-counter') + '"><svg class="ic ic12"><use href="#i-thumbup"/></svg> مفید بود <span>' + fa(likeBtn.getAttribute('data-counter')) + '</span></button> ';
                                        if (dislikeBtn) html2 += '<button type="button" class="rhelp btn-like dislikes-count" data-action="' + dislikeBtn.getAttribute('data-action') + '" data-counter="' + dislikeBtn.getAttribute('data-counter') + '"><svg class="ic ic12"><use href="#i-thumbdown"/></svg> <span>' + fa(dislikeBtn.getAttribute('data-counter')) + '</span></button>';
                                        html2 += '</div>';
                                    }
                                    html2 += '</div>';
                                    return html2;
                                });
                                var target = qaBox.querySelector('#product-comment-list');
                                if (target) {
                                    target.innerHTML = items.length ? items.join('') : '<div class="qa-empty">هیچ پرسشی برای این محصول ثبت نشده است.</div>';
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
                            var spanEl = replay.querySelector('span');
                            if (spanEl) spanEl.textContent = 'در پاسخ به ' + (replyBtn.getAttribute('data-name') || 'این پرسش');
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
                        var wrap = btn.closest('.comments-likes');
                        if (rev && wrap) {
                            var lk = wrap.querySelector('.likes-count span'), dk = wrap.querySelector('.dislikes-count span');
                            if (lk) lk.textContent = fa(rev.likes_count != null ? rev.likes_count : btn.getAttribute('data-counter'));
                            if (dk && rev.dislikes_count != null) dk.textContent = fa(rev.dislikes_count);
                        }
                        if (likeBtn) btn.classList.add('on');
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
                            chip.className = 'vit-point js-' + (p.type === 'negative' ? 'disadvantage' : 'advantage') + '-item';
                            chip.innerHTML = p.text + ' <button type="button" class="js-icon-form-remove" aria-label="حذف"><svg class="ic ic12"><use href="#i-x"/></svg></button>';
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
                reviewModal.querySelectorAll('.vit-stars input').forEach(function (inp) {
                    inp.addEventListener('change', function () {
                        var lbl = reviewModal.querySelector('.vit-stars label[for="' + inp.id + '"]');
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
                reviewModal.addEventListener('click', function (e) {
                    var rm = e.target.closest('.js-icon-form-remove');
                    if (rm) { e.preventDefault(); rm.closest('.vit-point').remove(); }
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
                                    reviewModal.querySelectorAll('.vit-point').forEach(function (chip) { chip.remove(); });
                                } else {
                                    toast('خطا در ثبت دیدگاه');
                                }
                            })
                            .catch(function () { toast('خطا در ارتباط با سرور'); });
                    });
                }
            }
        })();
    </script>
@endpush
