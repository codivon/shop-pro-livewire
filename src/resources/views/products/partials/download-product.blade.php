{{-- =====================================================================
     VITRIN Theme — صفحهٔ محصول دانلودی (بازنویسی کامل بر پایهٔ کلاس‌های قالب
     ویترین — هم‌ساخت صفحهٔ مرجع products/show.blade.php محصول فیزیکی)
     ---------------------------------------------------------------------------
     منطق قدیمی download-product عیناً حفظ شده:
       • متغیرهای کنترلر show(): product, related_products, similar_products_count,
         show_prices_chart, ProductAbilityScores, reviews, Buyerscomments,
         questions, favorite (+ show_prices_chart) — این پارشیال از show include می‌شود
       • گالری: product->image + product->gallery()->orderBy('ordering')
       • گزینه‌های گالری: علاقه‌مندی (front.favorites.store + کلاس قدیمی
         btn-option-favorites بر اساس $favorite)، مقایسه ($similar_products_count)،
         نمودار قیمت ($show_prices_chart)، اشتراک‌گذاری (option show_product_share_links)
       • ویژگی‌های شاخص: specialSpecifications (۵ ردیف + توگل بیشتر) +
         short_description + suggestionPercent/suggestionCount + برند
       • فایل‌های محصول: product->prices()->whereHas('file')->orderBy('prices.ordering')
         با عنوان فایل، قیمت/تخفیف، formatSizeUnits، isDownloadable:
           - کاربر وارد شده: لینک مستقیم $price->downloadLink()
           - مهمان: route('login', ['redirect' => ...])
           - غیرقابل دانلود: افزودن به سبد (data-price_id + front.cart.store +
             کلاس‌های قدیمی js-trigger-wallet-modal / add-to-cart)
         + توگل «فایل‌های بیشتر» برای بیش از ۲ فایل
       • محصولات مرتبط: @include('front::partials.product-block') — پارشیال قدیمی
         دست‌نخورده (تغییر نداده‌ایم)؛ تصاویر data-src با JS همین صفحه پر می‌شوند
       • تب‌ها: مشخصات کلی (description)، مشخصات فنی (specificationGroups)،
         نظرات (امتیاز کلی + ProductAbilityScores + مرتب‌سازی با endpoint قدیمی
         front.products.getComments + input های UrlGetComment/poduct_id/sortComment
         + پارشیال مشترک reviews-comments)،
         پرسش و پاسخ (front.products.getQuestions + components.comments)
       • شناسه کالا: footer-product-id با data-id
       • مودال‌های نمودار قیمت و اشتراک‌گذاری + مودال ثبت دیدگاه
         (front::products.partials.add-review — خودش سیم‌کشی کامل دارد)
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => $product->meta_title ?: $product->title])

@push('meta')
    @include('front::products.partials.product-meta')
@endpush

@push('styles')
    {{-- استایل‌های مختص همین صفحه — کلاس‌های قالب ویترین + پوشش‌های صفحه --}}
    <style>
        .vit-fav-row > #add-to-favorites {
            flex: 1; min-width: 0; height: 38px; padding-inline: 16px;
            border: 1.5px solid var(--line); border-radius: 12px; background: var(--card);
            color: var(--ink); font-family: inherit; font-size: 12px; font-weight: 800;
            display: flex; align-items: center; justify-content: center; gap: 7px;
            cursor: pointer; transition: border-color .2s, color .2s;
        }
        .vit-fav-row > #add-to-favorites:hover { border-color: var(--red); color: var(--red); }
        .vit-fav-row > #add-to-favorites.btn-option-favorites { color: var(--red); border-color: var(--red); }

        /* امتیاز ستاره‌ای فرم ثبت دیدگاه (mودال add-review قدیمی با شناسه‌های قدیمی) */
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

        /* پوشش‌های صفحه (نمودار قیمت / اشتراک‌گذاری / مودال سایز) — نمایش با JS */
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

        /* فایل‌های محصول — کارت‌محور (جایگزین جدول box-suppliers قدیمی) */
        .dfile-row {
            display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
            border: 1px solid var(--line); border-radius: 16px; background: var(--card);
            padding: 14px 16px; margin-top: 10px;
        }
        .dfile-row .fic { width: 44px; height: 44px; border-radius: 14px; background: var(--red-soft); color: var(--red); display: grid; place-items: center; flex-shrink: 0; }
        .dfile-row .fname { flex: 1; min-width: 180px; font-size: 13px; font-weight: 800; color: var(--ink); line-height: 1.8; }
        .dfile-row .fsize { font-size: 11px; font-weight: 700; color: var(--sub); display: inline-flex; align-items: center; gap: 5px; }
        .dfile-row .fprice { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .dfile-row .fprice .old { font-size: 11.5px; color: var(--sub); text-decoration: line-through; }
        .dfile-row .fprice .new { font-size: 14px; font-weight: 900; color: var(--ink); }
        .dfile-row .fprice .new small { font-size: 10px; font-weight: 700; color: var(--sub); }
        .dfile-row.dfile-hidden { display: none; }

        /* محصولات مرتبط — گرید ویترین روی مارک‌آپ قدیمی product-block */
        .vit-related { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 12px; margin-top: 14px; }
        .vit-related .owl-item { list-style: none; }
        .vit-related .owl-item > .item {
            background: var(--card); border: 1px solid var(--line); border-radius: 16px;
            overflow: hidden; padding-bottom: 10px; transition: border-color .2s;
        }
        .vit-related .owl-item > .item:hover { border-color: var(--red-soft); }
        .vit-related .owl-item > .item > a { display: block; aspect-ratio: 1; background: var(--soft); }
        .vit-related .owl-item > .item > a img { width: 100%; height: 100%; object-fit: contain; }
        .vit-related .post-title { font-size: 11.5px; font-weight: 800; color: var(--ink); line-height: 1.8; padding: 8px 10px 0; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .vit-related .price { display: flex; align-items: center; justify-content: space-between; padding: 6px 10px 0; font-size: 12px; font-weight: 800; }
        .vit-related .price del { color: var(--sub); font-size: 10.5px; font-weight: 700; }

        /* ردیف‌های پنهان ویژگی‌های شاخص */
        .vit-spec-hidden { display: none; }
        .snr-more-toggle { cursor: pointer; }
        .snr-more-toggle .show-less { display: none; }
        .snr-more-toggle.open .show-more { display: none; }
        .snr-more-toggle.open .show-less { display: inline; }

        /* شناسه کالا */
        .footer-product-id { display: flex; justify-content: center; gap: 6px; font-size: 11px; font-weight: 700; color: var(--sub); padding-top: 4px; }

        /* رندر مستقیم پارشیال مشترک reviews-comments (ul.comments-list با کارت‌های ویترین) */
        .rev-main .comments-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
        .rev-main .comments-list > li { list-style: none; }
        .rev-main .comments-list .rating-badge { direction: ltr; display: inline-block; }
    </style>
@endpush

@section('content')

    @php
        /* ---------- breadcrumb (همان مسیر قدیمی: والد‌ها + دسته + کالا) ---------- */
        $vitCrumbs = [];
        if ($product->category) {
            foreach ($product->category->parents() as $vitParent) {
                $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
            }
            $vitCrumbs[] = ['t' => $product->category->title, 'u' => route('front.products.category', ['category' => $product->category])];
        }
        $vitCrumbs[] = ['t' => $product->title, 'u' => null];

        /* ---------- گالری — آرایهٔ window.VITRIN_GALLERY (initGallery قالب) ---------- */
        $vitGallerySlides = collect();
        if ($product->image) {
            $vitGallerySlides->push(['src' => vitrin_img($product->image, 1200, 1200), 'alt' => $product->title]);
        }
        foreach ($product->gallery()->orderBy('ordering')->get() as $vitGalleryItem) {
            $vitGallerySlides->push([
                'src' => $vitGalleryItem->image ? asset($vitGalleryItem->image) : asset('/no-image-product.svg'),
                'alt' => $product->title . '-image-' . $vitGalleryItem->id,
            ]);
        }
        if ($vitGallerySlides->isEmpty()) {
            $vitGallerySlides->push(['src' => asset('/no-image-product.svg'), 'alt' => $product->title]);
        }
        $vitGallery = ['official' => $vitGallerySlides->values()->all(), 'buyers' => []];

        /* ---------- فایل‌های محصول — همان کوئری قدیمی ---------- */
        $vitFiles = $product->prices()->whereHas('file')->orderBy('prices.ordering')->get();

        /* ---------- امتیازها ---------- */
        $vitRating = $product->rating ? (float) $product->rating : null;
        $vitReviewsCount = (int) ($product->reviews_count ?? 0);
    @endphp

    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap">
            <article class="js-product" data-product-id="{{ $product->id }}">

                <div class="prod-layout">

                    {{-- ================= ستون گالری ================= --}}
                    <div data-gallery>
                        <div class="gal-main">
                            <img src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
                            <div class="gal-badges">
                                @if (!$product->addableToCart())
                                    <span class="badge b-soft-ink">ناموجود</span>
                                @elseif($product->isPreOrder())
                                    <span class="badge b-orange">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                @elseif($product->isSpecial())
                                    <span class="badge b-orange">فروش ویژه</span>
                                @endif
                                <span class="badge b-soft-green">نسخهٔ دانلودی</span>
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

                        {{-- گزینه‌های گالری — همان دکمه‌های قدیمی (علاقه‌مندی/مقایسه/نمودار/اشتراک) --}}
                        {{-- فاز ۲۳۱ — علاقه‌مندی static با موتور AJAX خودِ صفحه (بدون لایووایر) --}}
                        <div class="row g8 vit-fav-row mt12">
                            <button id="add-to-favorites" type="button"
                                    class="btn btn-ghost {{ !empty($favorite) ? 'btn-option-favorites' : '' }}"
                                    data-product="{{ $product->id }}"
                                    data-action="{{ route('front.favorites.store') }}"
                                    aria-label="افزودن به علاقه‌مندی">
                                <svg class="ic ic16"><use href="#i-heart"/></svg>
                                {{ !empty($favorite) ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}
                            </button>

                            @if ($similar_products_count)
                                {{-- فاز ۲۸۶.۱ — آیکون‌های مقایسه/نمودار/اشتراک بزرگ‌تر (هم‌قرارداد صفحهٔ فیزیکی) --}}
                                <a href="{{ route('front.products.compare', ['product1' => $product->id]) }}"
                                   class="btn btn-ghost" style="width:62px" aria-label="مقایسه محصول" title="مقایسه محصول">
                                    <svg class="ic ic24"><use href="#i-layers"/></svg>
                                </a>
                            @endif

                            @if ($show_prices_chart)
                                <button type="button" class="btn btn-ghost" style="width:62px"
                                        data-vit-ov-open="price-changes-modal"
                                        data-toggle="modal" data-target="#price-changes-modal"
                                        aria-label="نمودار قیمت" title="نمودار قیمت">
                                    <svg class="ic ic24"><use href="#i-trend"/></svg>
                                </button>
                            @endif

                            @if (option('show_product_share_links', 1) == 1)
                                <button type="button" class="btn btn-ghost" style="width:62px"
                                        data-vit-ov-open="shareproduct"
                                        data-toggle="modal" data-target="#shareproduct"
                                        aria-label="اشتراک‌گذاری" title="اشتراک‌گذاری">
                                    <svg class="ic ic24"><use href="#i-share"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- ================= ستون عنوان و اطلاعات ================= --}}
                    <div>
                        <div class="ptitle">
                            <h1>{{ $product->title }}</h1>
                            @if ($product->title_en)
                                <div class="pen">{{ $product->title_en }}</div>
                            @endif
                        </div>

                        <div class="pmeta-row">
                            @if ($vitRating)
                                <a class="m" href="#sec-reviews" data-activate-tab="comments">
                                    <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                                    {{ vitrin_fa_num(number_format($vitRating, 1)) }}
                                    ({{ vitrin_fa_num($vitReviewsCount) }} نظر)
                                </a>
                            @endif
                            <a class="m" href="#sec-questions" data-activate-tab="questions">
                                <svg class="ic ic14"><use href="#i-help"/></svg>
                                {{ vitrin_fa_num($product->comments()->accepted()->count()) }} پرسش و پاسخ
                            </a>
                            @if ($product->suggestionCount())
                                <span class="m" title="{{ $product->suggestionCount() }} نفر از خریداران این کالا را پیشنهاد کرده‌اند">
                                    <svg class="ic ic14 green"><use href="#i-thumbup"/></svg>
                                    {{ vitrin_fa_num($product->suggestionPercent()) }}٪ رضایت خریداران
                                </span>
                            @endif
                            @if ($product->brand)
                                <a class="m" href="{{ route('front.brands.show', ['brand' => $product->brand]) }}">
                                    <svg class="ic ic14"><use href="#i-tag"/></svg> {{ $product->brand->name }}
                                </a>
                            @endif
                            <span class="m"><svg class="ic ic14 green"><use href="#i-shield"/></svg> اصالت و سلامت کالا</span>
                        </div>

                        {{-- ویژگی‌های شاخص کالا — ۵ ردیف + توگل بیشتر (منطق قدیمی) --}}
                        @if ($product->specialSpecifications()->count())
                            <div class="wfull p12 mt14">
                                <div class="grid gc2">
                                    @foreach ($product->specialSpecifications() as $vitSpec)
                                        <div class="spec-chip {{ $loop->index >= 5 ? 'vit-spec-hidden' : '' }}" {{ $loop->index >= 5 ? 'data-spec-more' : '' }}>
                                            <span class="k">{{ $vitSpec->name }}</span>
                                            <span class="v">{{ $vitSpec->pivot->value }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                @if ($product->specialSpecifications()->count() > 5)
                                    <div class="mt8">
                                        <a role="button" tabindex="0" class="fs11 fw8 red snr-more-toggle">
                                            <span class="show-more">موارد بیشتر... <svg class="ic ic12"><use href="#i-chevd"/></svg></span>
                                            <span class="show-less">موارد کمتر <svg class="ic ic12"><use href="#i-chevd"/></svg></span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- معرفی کوتاه کالا — همان short_description قدیمی با seo-block --}}
                        @if ($product->short_description)
                            <div class="seo-block vit-clamp vit-clamped mt14" id="vit-dl-short-desc">
                                <h2>معرفی {{ $product->title }}</h2>
                                {!! nl2br($product->short_description) !!}
                                <button class="btn btn-ghost btn-sm mt8" data-moreless="#vit-dl-short-desc">نمایش بیشتر</button>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- نوار ضمانت‌ها (استاتیک مطابق قالب — محصول دانلودی) --}}
                <div class="guar-strip mt20">
                    <div class="gitem"><span class="gic soft-green"><svg class="ic ic18"><use href="#i-shield"/></svg></span><div><b>اصالت کالا</b><small>ضمانت اصل بودن</small></div></div>
                    <div class="gitem"><span class="gic soft-violet"><svg class="ic ic18"><use href="#i-download"/></svg></span><div><b>دانلود آنی</b><small>دسترسی فوری پس از خرید</small></div></div>
                    <div class="gitem"><span class="gic soft-orange"><svg class="ic ic18"><use href="#i-headset"/></svg></span><div><b>۷ روز هفته پشتیبانی</b><small>همه‌روزه از ۸ تا ۲۴</small></div></div>
                    <div class="gitem"><span class="gic soft-red"><svg class="ic ic18"><use href="#i-refresh"/></svg></span><div><b>به‌روزرسانی رایگان</b><small>نسخه‌های بعدی فایل</small></div></div>
                    <div class="gitem"><span class="gic soft-teal"><svg class="ic ic18"><use href="#i-card"/></svg></span><div><b>پرداخت امن</b><small>درگاه بانکی معتبر</small></div></div>
                </div>

            </article>
        </div>
    </section>

    {{-- ================= فایل‌های محصول — جایگزین box-suppliers قدیمی ================= --}}
    <section class="sec reveal" id="sec-files">
        <div class="wrap">
            <div class="card r18 p20">
                <div class="sec-head" style="margin-bottom:6px">
                    <div class="row g10">
                        <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-download"/></svg></span>
                        <div>
                            <h2 class="sec-title">فایل‌های محصول</h2>
                            <div class="sec-sub">نسخهٔ مورد نظر را انتخاب و دانلود کنید</div>
                        </div>
                    </div>
                    <a href="{{ route('seller.index') }}" target="_blank" class="sec-more">کالای خود را در {{ option('info_site_title', 'او پی شاپ') }} بفروشید <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                </div>

                @forelse ($vitFiles as $vitPrice)
                    <div class="dfile-row {{ $loop->index >= 2 ? 'dfile-hidden' : '' }}" {{ $loop->index >= 2 ? 'data-file-more' : '' }}>
                        <span class="fic"><svg class="ic ic20"><use href="#i-download"/></svg></span>
                        <div class="fname">
                            {{ $vitPrice->file->title }}
                            <div class="fsize mt4">
                                <svg class="ic ic12"><use href="#i-package"/></svg> حجم فایل: {{ formatSizeUnits($vitPrice->file->size) }}
                            </div>
                        </div>

                        <div class="fprice">
                            @if ($vitPrice->discount)
                                <span class="old">{{ vitrin_fa_num(number_format($vitPrice->tomanPrice())) }}</span>
                                <span class="badge b-red">٪{{ vitrin_fa_num($vitPrice->discount()) }}</span>
                            @endif
                            <span class="new">{{ vitrin_fa_num(number_format($vitPrice->discountPrice())) }} <small>تومان</small></span>
                        </div>

                        @if ($vitPrice->isDownloadable())
                            @if (auth('web')->check())
                                <a href="{{ $vitPrice->downloadLink() }}" class="btn btn-red btn-sm js-btn-add-to-cart">
                                    <svg class="ic ic16"><use href="#i-download"/></svg> دانلود
                                </a>
                            @else
                                <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="btn btn-red btn-sm">
                                    <svg class="ic ic16"><use href="#i-user"/></svg> ورود به حساب کاربری و دانلود
                                </a>
                            @endif
                        @else
                            <button type="button"
                                    class="btn btn-red btn-sm btn-add-to-cart add-to-cart js-trigger-wallet-modal"
                                    data-price_id="{{ $vitPrice->id }}"
                                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                                    data-product="{{ $product->slug }}">
                                <svg class="ic ic16"><use href="#i-cart"/></svg> افزودن به سبد خرید
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="empty-state" style="padding:30px 20px">
                        <div class="eico"><svg class="ic ic32"><use href="#i-download"/></svg></div>
                        <div class="fs14 fw8">فایلی برای این محصول ثبت نشده است</div>
                    </div>
                @endforelse

                @if (count($vitFiles) > 2)
                    <div class="mt12 tc">
                        <a class="btn btn-ghost btn-sm vit-files-toggle" role="button" tabindex="0">
                            <span class="show-more more-suppliers-count">مشاهده فایل‌های بیشتر <svg class="ic ic14"><use href="#i-chevd"/></svg></span>
                            <span class="show-less" style="display:none">نمایش کمتر <svg class="ic ic14"><use href="#i-chevd"/></svg></span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ================= محصولات مرتبط — include قدیمی product-block دست‌نخورده ================= --}}
    @if (count($related_products))
        <section class="sec reveal" id="sec-related">
            <div class="wrap">
                <div class="sec-head">
                    <div class="row g10">
                        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
                        <div>
                            <h2 class="sec-title">محصولات مرتبط</h2>
                            <div class="sec-sub">کالاهای مشابه در همین دسته‌بندی</div>
                        </div>
                    </div>
                </div>
                <div class="vit-related">
                    @php $i = 1; @endphp
                    @foreach ($related_products as $related_product)
                        @include('front::partials.product-block', ['product' => $related_product])
                        @php $i++; @endphp
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= مشخصات کلی (نقد و بررسی) ================= --}}
    @if ($product->description)
        <section class="sec reveal" id="sec-intro">
            <div class="wrap">
                <div class="card r18 p20">
                    <h2 class="fs15 fw9">نقد و بررسی اجمالی <span class="sub">{{ $product->title }}</span></h2>
                    <div class="seo-block vit-clamp vit-clamped mt14" id="vit-dl-desc">
                        {!! $product->description !!}
                        <button class="btn btn-ghost btn-sm mt8" data-moreless="#vit-dl-desc">نمایش بیشتر</button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= مشخصات فنی ================= --}}
    @if ($product->specificationGroups()->count())
        <section class="sec reveal" id="sec-specs">
            <div class="wrap">
                <div class="card r18 p20">
                    <div class="row between g10">
                        <h2 class="fs15 fw9">مشخصات {{ $product->title }}</h2>
                    </div>
                    @php
                        // FIX مقیاس قدیمی: مشخصات یک‌بار لود می‌شوند (بدون N+1)
                        $product_specifications = $product->specifications;
                    @endphp
                    @foreach ($product->specificationGroups->unique() as $vitSpecGroup)
                        <div class="spec-group-title mt16"><svg class="ic ic16 red"><use href="#i-package"/></svg> {{ $vitSpecGroup->name }}</div>
                        <table class="spec-table">
                            <tbody>
                                @foreach ($product->specifications()->where('specification_group_id', $vitSpecGroup->id)->get() as $vitSpecification)
                                    <tr>
                                        <th>{{ $vitSpecification->name }}</th>
                                        <td>{!! nl2br(htmlentities($vitSpecification->pivot->value)) !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= امتیاز و دیدگاه‌ها — هم‌ساخت صفحهٔ مرجع show ================= --}}
    <section class="sec reveal" id="sec-reviews">
        <div class="wrap">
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
                            <div class="rs-note">شما هم درباره این کالا دیدگاه ثبت کنید؛ دیدگاه شما پس از تأیید منتشر می‌شود.</div>
                            @auth('web')
                                <button type="button" class="btn btn-red btn-block" data-vit-review-modal data-bs-toggle="modal" data-bs-target="#add-product-review-modal"><svg class="ic ic16"><use href="#i-star"/></svg> ثبت دیدگاه</button>
                            @else
                                <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="btn btn-red btn-block"><svg class="ic ic16"><use href="#i-star"/></svg> ثبت دیدگاه</a>
                            @endauth
                        </div>
                    </aside>

                    {{-- ستون اصلی: مرتب‌سازی + فهرست دیدگاه‌ها — endpoint های قدیمی --}}
                    <div class="rev-main">
                        @if ($reviews->count())
                            <div class="minitabs underline mt20" role="tablist" aria-label="مرتب‌سازی دیدگاه‌ها">
                                <input name="UrlGetComment" type="hidden" value="{{ route('front.products.getComments') }}">
                                <input name="poduct_id" type="hidden" value="{{ $product->id }}">
                                <input type="hidden" name="sortComment" value="new">
                                <button type="button" class="on" data-review-sort="new" id="Newscomments-tab">جدیدترین</button>
                                <button type="button" data-review-sort="Buyerscomments" id="Buyerscomments-tab">خریداران</button>
                                <button type="button" data-review-sort="moreLike" id="Usefulcomments-tab">مفیدترین</button>
                            </div>
                        @endif

                        {{-- فهرست دیدگاه‌ها — پارشیال مشترک reviews-comments (هم رندر مستقیم
                             و هم پاسخ AJAX مرتب‌سازی) + صفحه‌بندی داخل .paginationPager خودش --}}
                        <div id="product-reviews-list">
                            @include('front::products.partials.reviews-comments')
                        </div>

                        <div class="rv-cta mt20">
                            <div class="rv-cta-txt">
                                <h3 class="fs16">تجربه‌تان از این کالا را با دیگران به اشتراک بگذارید</h3>
                                <p class="fs12 sub mt6">اگر این محصول را قبلا از {{ option('info_site_title', 'او پی شاپ') }} خریده باشید، دیدگاه شما به عنوان خریدار ثبت خواهد شد.</p>
                            </div>
                            <div class="rv-cta-btns">
                                @auth('web')
                                    <button type="button" class="btn btn-red" data-vit-review-modal data-bs-toggle="modal" data-bs-target="#add-product-review-modal"><svg class="ic ic16"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</button>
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
        </div>
    </section>

    {{-- ================= پرسش و پاسخ — کامپوننت قدیمی دست‌نخورده ================= --}}
    <section class="sec reveal" id="sec-questions">
        <div class="wrap">
            <div class="card r18 p20 vit-qa">
                <h2 class="fs15 fw9">پرسش و پاسخ</h2>
                <input name="UrlGetQuestions" type="hidden" value="{{ route('front.products.getQuestions') }}">
                <input type="hidden" name="sortQuestions" value="new">
                @include('front::components.comments', [
                    'model' => $product,
                    'route_link' => route('front.product.comments', ['product' => $product]),
                    'message' => 'هیچ دیدگاهی برای این محصول ثبت نشده است.'
                ])

                {{-- فاز ۲۳۲ — دکمهٔ نمایش بیشتر/کمتر فهرست پرسش‌ها --}}
                <button type="button" class="btn btn-ghost btn-sm mt12" data-moreless="#product-comment-list">نمایش بیشتر</button>
            </div>
        </div>
    </section>

@endsection

{{-- ================= پوشش نمودار قیمت (مودال قدیمی price-changes-modal) ================= --}}
@if ($show_prices_chart)
    <div class="vit-ov" id="price-changes-modal" hidden>
        <div class="rv-modal vit-rv-wide">
            <div class="rv-head">
                <div class="rv-title">نمودار قیمت فروش <span class="fs11 sub fw7">— {{ $product->title }}</span></div>
                <button type="button" class="rv-x" data-vit-ov-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
            </div>
            <div class="rv-body">
                <strong class="fs13 sub fw8">{{ $product->title }}</strong>
                <p class="mt4 fs12 sub fw7" id="selected-chart-price-title"></p>
                <div class="vit-chart-wrap">
                    <div id="empty-chart" style="display:none" class="fs12 sub fw7">
                        در سی روز گذشته تغییر قیمتی برای این کالا ثبت نشده است.
                    </div>
                    <div id="chart" class="ltr"></div>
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
        </div>
    </div>
@endif

{{-- ================= پوشش اشتراک‌گذاری (مودال قدیمی shareproduct) ================= --}}
@if (option('show_product_share_links', 1) == 1)
    <div class="vit-ov" id="shareproduct" hidden>
        <div class="rv-modal">
            <div class="rv-head">
                <div class="rv-title">اشتراک‌گذاری</div>
                <button type="button" class="rv-x" data-vit-ov-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
            </div>
            <div class="rv-body">
                <p class="fs12 sub" style="line-height:2">با استفاده از روش‌های زیر می‌توانید این صفحه را با دوستان خود به اشتراک بگذارید.</p>
                <div class="row g8 wrap-f mt12">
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
                </div>
                <div class="row g8 mt16">
                    <input id="shareLink" class="inp grow" type="text" dir="ltr" value="{{ route('front.products.shortLink', ['id' => $product->id]) }}" readonly>
                    <button type="button" class="btn btn-red copy-text-btn"
                            data-vit-copy-link="{{ route('front.products.shortLink', ['id' => $product->id]) }}">
                        <svg class="ic ic16"><use href="#i-link"/></svg> کپی لینک
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- ================= مودال ثبت دیدگاه — پارشیال قدیمی دست‌نخورده ================= --}}
@if (auth('web')->check())
    @include('front::products.partials.add-review')
@endif

@push('scripts')
    <script>
        /* ---------- داده‌های صفحه برای theme.js (لایت‌باکس گالری) ---------- */
        window.VITRIN_GALLERY = @js($vitGallery);
    </script>

    <script>
        /* =====================================================================
           لایهٔ محصول دانلودی — ویترین
           منطق AJAX قدیمی حفظ شده: cart.store / favorites.store /
           getComments / getQuestions / reviews.like|dislike /
           priceChart / reviews.show / reviews.store
           ===================================================================== */
        (function () {
            'use strict';

            var root = document.querySelector('.js-product');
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

            /* ---------- پوشش‌های صفحه (نمودار قیمت / اشتراک‌گذاری) ---------- */
            function openOv(id) { var ov = document.getElementById(id); if (ov) ov.hidden = false; }
            function closeOv(ov) { if (ov) ov.hidden = true; }
            document.addEventListener('click', function (e) {
                var opener = e.target.closest('[data-vit-ov-open]');
                if (opener) { e.preventDefault(); openOv(opener.getAttribute('data-vit-ov-open')); return; }
                var closer = e.target.closest('[data-vit-ov-close]');
                if (closer) { closeOv(closer.closest('.vit-ov')); return; }
                if (e.target.classList && e.target.classList.contains('vit-ov')) closeOv(e.target);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') document.querySelectorAll('.vit-ov:not([hidden])').forEach(closeOv);
            });

            /* ---------- اشتراک‌گذاری: کپی لینک ---------- */
            document.querySelectorAll('[data-vit-copy-link]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var link = b.getAttribute('data-vit-copy-link');
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(link).then(function () { toast('لینک صفحه کپی شد'); });
                    } else {
                        var inp = document.getElementById('shareLink');
                        if (inp) { inp.select(); document.execCommand('copy'); toast('لینک صفحه کپی شد'); }
                    }
                });
            });

            /* ---------- تصاویر با data-src (مارک‌آپ قدیمی product-block) ---------- */
            document.querySelectorAll('.vit-related img[data-src]').forEach(function (img) {
                if (img.getAttribute('data-src')) img.src = img.getAttribute('data-src');
            });

            /* ---------- فارسی‌سازی امتیاز لاتین رندر مستقیم reviews-comments ---------- */
            document.querySelectorAll('.rev-main .rating-badge').forEach(function (el) {
                el.textContent = fa(el.textContent.trim());
            });

            /* ---------- توگل ویژگی‌های شاخص (snr-more-toggle قدیمی) ---------- */
            var specToggle = root.querySelector('.snr-more-toggle');
            if (specToggle) specToggle.addEventListener('click', function () {
                var open = specToggle.classList.toggle('open');
                root.querySelectorAll('[data-spec-more]').forEach(function (chip) {
                    chip.classList.toggle('vit-spec-hidden', !open);
                });
            });

            /* ---------- توگل فایل‌های بیشتر (more-suppliers-count قدیمی) ---------- */
            var filesToggle = document.querySelector('.vit-files-toggle');
            if (filesToggle) filesToggle.addEventListener('click', function () {
                var opening = root.dataset.filesOpen !== '1';
                root.dataset.filesOpen = opening ? '1' : '0';
                document.querySelectorAll('[data-file-more]').forEach(function (row) {
                    row.classList.toggle('dfile-hidden', !opening);
                });
                var more = filesToggle.querySelector('.show-more');
                var less = filesToggle.querySelector('.show-less');
                if (more) more.style.display = opening ? 'none' : '';
                if (less) less.style.display = opening ? '' : 'none';
            });

            /* =====================================================
               افزودن به سبد — endpoint قدیمی front.cart.store
               (دکمه‌های غیردانلودی فایل‌ها؛ شامل کلاس‌های قدیمی
               js-trigger-wallet-modal و add-to-cart)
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

            /* ---------- علاقه‌مندی — فال‌بک AJAX کلاسیک (endpoint قدیمی) ---------- */
            var favBtn = document.getElementById('add-to-favorites');
            if (favBtn) {
                favBtn.addEventListener('click', function () {
                    var fd = new FormData();
                    fd.append('product_id', favBtn.getAttribute('data-product'));
                    fetch(favBtn.getAttribute('data-action'), {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: fd
                    })
                        .then(function (r) { return r.json(); })
                        .then(function () {
                            favBtn.classList.toggle('btn-option-favorites');
                            toast('وضعیت علاقه‌مندی به‌روزرسانی شد');
                        })
                        .catch(function () { toast('برای علاقه‌مندی باید وارد حساب کاربری شوید'); });
                });
            }

            /* =====================================================
               نمودار قیمت — endpoint قدیمی front.products.priceChart
               ===================================================== */
            var chartBox = document.getElementById('chart');
            if (chartBox) {
                var chartLabels = document.querySelectorAll('#chart-prices-label label');
                function drawChart(data) {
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
                    if (!label) return;
                    chartLabels.forEach(function (l) { l.classList.toggle('on', l === label); });
                    var titleEl = document.getElementById('selected-chart-price-title');
                    if (titleEl) titleEl.textContent = label.getAttribute('data-title') || titleEl.textContent;
                    fetch(label.getAttribute('data-action'), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                        .then(function (r) { return r.json(); })
                        .then(function (res) { drawChart(res.data || {}); })
                        .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                }
                chartLabels.forEach(function (l) { l.addEventListener('click', function () { loadChart(l); }); });

                /* دکمهٔ «نمودار قیمت» داخل گالری، پس از باز شدن پوشش، نمودار را لود می‌کند */
                var chartTrigger = document.querySelector('[data-vit-ov-open="price-changes-modal"]');
                if (chartTrigger) chartTrigger.addEventListener('click', function () {
                    var first = document.querySelector('#chart-prices-label label');
                    if (first) loadChart(first);
                });
            }

            /* =====================================================
               مرتب‌سازی دیدگاه‌ها — endpoint قدیمی front.products.getComments
               (پاسخ سرور مارک‌آپ قدیمی reviews-comments است؛ همین‌جا به کارت
               ویترین تبدیل می‌شود — همان روش صفحهٔ مرجع show)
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
            var reviewList = document.getElementById('product-reviews-list');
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
                            reviewList.insertAdjacentHTML('beforeend', buildPagination(pager));
                        })
                        .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                });
            });

            /* =====================================================
               مرتب‌سازی پرسش‌ها — endpoint قدیمی front.products.getQuestions
               (قرارداد کامپوننت قدیمی: ul#myTab > li.nav-item[data-id] > a.nav-link)
               ===================================================== */
            var qaBox = document.querySelector('.vit-qa');
            if (qaBox) {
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
                                var target = qaBox.querySelector('#product-comment-list');
                                if (!target) return;
                                var doc = new DOMParser().parseFromString(html, 'text/html');
                                /* پاسخ سرور کارت‌های .article.qa-article دارد؛ محتوای لیست
                                   مستقیم جابه‌جا می‌شود (کامپوننت پرسش و پاسخ ویترین است) */
                                var freshList = doc.querySelector('.qa-list');
                                if (freshList) {
                                    target.innerHTML = '';
                                    while (freshList.firstChild) target.appendChild(freshList.firstChild);
                                }
                                var pager = doc.querySelector('.paginationPager');
                                var oldPager = target.querySelector('.pagination');
                                if (oldPager) oldPager.remove();
                                if (pager) {
                                    var links = Array.prototype.slice.call(pager.querySelectorAll('a[href]'));
                                    if (links.length) target.insertAdjacentHTML('beforeend', buildPagination(doc.querySelector('.paginationPager')));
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
               مودال ثبت دیدگاه — پارشیال add-review خودش کاملاً سیم‌کشی‌شده است
               (باز/بستن با data-vit-review-modal و data-bs-target قدیمی،
               پیش‌بارگذاری front.reviews.show، نقاط قوت/ضعف و سابمیت
               front.reviews.store با گارد data-vitWired) — اینجا کاری نمی‌کنیم
               تا شنونده‌ها دوبار بسته نشوند.
               ===================================================================== */
        })();
    </script>
@endpush
