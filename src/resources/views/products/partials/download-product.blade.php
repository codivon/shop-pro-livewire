{{-- =====================================================================
     NexusTheme — صفحهٔ محصول دانلودی — بازنویسی کامل به زبان طراحی قالب NEXSU
     (هم‌ساخت صفحهٔ مرجع products/show.blade.php — گالری nx-gallery، بخش‌های
      nx-pdp-sec، فایل‌های nx-dfile، ریل دیدگاه‌های nx-review-card)
     ---------------------------------------------------------------------------
     منطق قدیمی download-product عیناً حفظ شده:
       • متغیرهای کنترلر show(): product, related_products, similar_products_count,
         show_prices_chart, ProductAbilityScores, reviews, Buyerscomments,
         questions, favorite (+ show_prices_chart) — این پارشیال از show include می‌شود
       • گالری: product->image + product->gallery()->orderBy('ordering')
         + آرایهٔ window.NX_GALLERY برای لایت‌باکس #nxLightbox (main.js/nx-app.js)
       • گزینه‌های گالری: علاقه‌مندی (front.favorites.store + کلاس قلاب قدیمی
         btn-option-favorites بر اساس $favorite)، مقایسه ($similar_products_count)،
         نمودار قیمت ($show_prices_chart)، اشتراک‌گذاری (option show_product_share_links)
       • ویژگی‌های شاخص: specialSpecifications (۵ ردیف + توگل بیشتر) +
         short_description + suggestionPercent/suggestionCount + برند
       • فایل‌های محصول: product->prices()->whereHas('file')->orderBy('prices.ordering')
         با عنوان فایل، قیمت/تخفیف، formatSizeUnits، isDownloadable:
           - کاربر وارد شده: لینک مستقیم $price->downloadLink()
           - مهمان: route('login', ['redirect' => ...])
           - غیرقابل دانلود: افزودن به سبد (data-price_id + front.cart.store +
             کلاس‌های قلاب قدیمی js-trigger-wallet-modal / add-to-cart)
         + توگل «فایل‌های بیشتر» برای بیش از ۲ فایل
       • محصولات مرتبط: کارت آمادهٔ nx قالب (@include front::partials.product-card)
       • تب‌ها/بخش‌ها: مشخصات کلی (description)، مشخصات فنی (specificationGroups)،
         نظرات (امتیاز کلی + ProductAbilityScores + مرتب‌سازی با endpoint قدیمی
         front.products.getComments + input های UrlGetComment/poduct_id/sortComment
         + پارشیال مشترک reviews-comments)،
         پرسش و پاسخ (front.products.getQuestions + components.comments)
       • شناسه کالا: هوک قدیمی data-id با nx-footer-product-id
       • مودال‌های نمودار قیمت و اشتراک‌گذاری (پوستهٔ nx-modal با همان IDهای
         قدیمی price-changes-modal / shareproduct و هوک‌های data-vit-ov-*)
         + مودال ثبت دیدگاه (front::products.partials.add-review)
     استایل‌ها: assets/css/extra-products.css
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => $product->meta_title ?: $product->title])

@push('meta')
    @include('front::products.partials.product-meta')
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

        /* ---------- گالری — آرایهٔ window.NX_GALLERY (لایت‌باکس main.js/nx-app.js) ---------- */
        $vitGallerySlides = collect();
        if ($product->image) {
            $vitGallerySlides->push(['src' => nexus_img($product->image, 1200, 1200), 'alt' => $product->image_alt ?: $product->title]);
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

    @include('front::partials.nexus-breadcrumbs')

    {{-- نوار عنوان موبایل تک‌محصول (هم‌ساخت صفحهٔ فیزیکی) --}}
    <div class="nx-pdp-appbar" aria-hidden="false">
        <button type="button" class="nx-icon-btn" style="width:38px;height:38px" onclick="history.back()" aria-label="برگشت">
            <svg width="18" height="18" style="transform:scaleX(-1)"><use href="#i-arrowl"/></svg>
        </button>
        <b>{{ $product->title }}</b>
        <button type="button" class="nx-icon-btn" style="width:38px;height:38px" data-vit-ov-open="shareproduct" aria-label="اشتراک‌گذاری">
            <svg width="18" height="18"><use href="#i-share"/></svg>
        </button>
    </div>

    {{-- ==========================================================
         بخش بالایی: گالری / اطلاعات محصول دانلودی
         =========================================================== --}}
    <section class="nx-section" style="padding-block:16px 0" aria-label="جزئیات محصول دانلودی">
        <div class="nx-container">
            <article class="js-product" data-product-id="{{ $product->id }}">

                <div class="nx-pdp-grid mt24">

                    {{-- ================= ستون گالری ================= --}}
                    <div class="nx-gallery" data-gallery>
                        <div class="nx-gallery-main">
                            <img src="{{ $vitGallery['official'][0]['src'] }}" alt="{{ $vitGallery['official'][0]['alt'] }}">
                            <div class="nx-pdp-badges">
                                @if (!$product->addableToCart())
                                    <span class="nx-badge nx-badge--line">ناموجود</span>
                                @elseif($product->isPreOrder())
                                    <span class="nx-badge nx-badge--cyan">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                @elseif($product->isSpecial())
                                    <span class="nx-badge nx-badge--amber">فروش ویژه</span>
                                @endif
                                <span class="nx-badge nx-badge--green"><svg width="12" height="12"><use href="#i-download"/></svg> نسخهٔ دانلودی</span>
                            </div>
                            <span class="nx-pdp-zoom" aria-hidden="true"><svg width="14" height="14"><use href="#i-cam"/></svg> بزرگ‌نمایی</span>
                        </div>
                        <div class="nx-gallery-thumbs-rail nx-rail mt12" aria-label="تصاویر محصول — برای دیدن بیشتر بکشید">
                            @foreach ($vitGallery['official'] as $vitSlideIndex => $vitSlide)
                                <button type="button" class="nx-gallery-thumb {{ $vitSlideIndex === 0 ? 'is-on' : '' }}" data-src="{{ $vitSlide['src'] }}" aria-label="{{ $vitSlide['alt'] }}">
                                    <img src="{{ $vitSlide['src'] }}" alt="{{ $vitSlide['alt'] }}" loading="lazy" decoding="async">
                                </button>
                            @endforeach
                        </div>

                        {{-- گزینه‌های گالری — همان دکمه‌های قدیمی (علاقه‌مندی/مقایسه/نمودار/اشتراک) --}}
                        {{-- فاز ۲۳۱ — علاقه‌مندی static با موتور AJAX خودِ صفحه (بدون لایووایر) --}}
                        <div class="nx-fav-row mt12">
                            <button id="add-to-favorites" type="button"
                                    class="nx-fav-btn {{ !empty($favorite) ? 'btn-option-favorites is-on' : '' }}"
                                    data-product="{{ $product->id }}"
                                    data-action="{{ route('front.favorites.store') }}"
                                    aria-label="افزودن به علاقه‌مندی">
                                <svg width="16" height="16"><use href="#i-heart"/></svg>
                                {{ !empty($favorite) ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}
                            </button>

                            @if ($similar_products_count)
                                <a href="{{ route('front.products.compare', ['product1' => $product->id]) }}"
                                   class="nx-btn nx-btn--ghost" style="width:52px;flex:none;justify-content:center;padding-inline:0"
                                   aria-label="مقایسه محصول" title="مقایسه محصول">
                                    <svg width="20" height="20"><use href="#i-compare"/></svg>
                                </a>
                            @endif

                            @if ($show_prices_chart)
                                <button type="button" class="nx-btn nx-btn--ghost" style="width:52px;flex:none;justify-content:center;padding-inline:0"
                                        data-vit-ov-open="price-changes-modal"
                                        aria-label="نمودار قیمت" title="نمودار قیمت">
                                    <svg width="20" height="20"><use href="#i-trend"/></svg>
                                </button>
                            @endif

                            @if (option('show_product_share_links', 1) == 1)
                                <button type="button" class="nx-btn nx-btn--ghost" style="width:52px;flex:none;justify-content:center;padding-inline:0"
                                        data-vit-ov-open="shareproduct"
                                        aria-label="اشتراک‌گذاری" title="اشتراک‌گذاری">
                                    <svg width="20" height="20"><use href="#i-share"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- ================= ستون عنوان و اطلاعات ================= --}}
                    <aside class="nx-card nx-card-pad nx-buybox" aria-label="اطلاعات محصول">
                        <div class="nx-pdp-title">
                            <h1 style="font-size:clamp(19px,2.2vw,25px);font-weight:900;line-height:1.7;margin:0">{{ $product->title }}</h1>
                            @if ($product->title_en)
                                <div class="nx-pdp-title-en nx-note" dir="ltr" style="text-align:end">{{ $product->title_en }}</div>
                            @endif
                        </div>

                        <div class="flex aic g10 wrap-f" style="margin-top:10px">
                            @if ($vitRating)
                                <a class="nx-rating" href="#sec-reviews" data-activate-tab="comments">
                                    <svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>
                                    {{ nexus_fa_num(number_format($vitRating, 1)) }}
                                </a>
                                <span class="nx-note">({{ nexus_fa_num($vitReviewsCount) }} نظر)</span>
                            @endif
                            <a class="nx-note" href="#sec-questions" data-activate-tab="questions">
                                <svg width="13" height="13" style="vertical-align:-2px"><use href="#i-help"/></svg>
                                {{ nexus_fa_num($product->comments()->accepted()->count()) }} پرسش و پاسخ
                            </a>
                            @if ($product->suggestionCount())
                                <span class="nx-note" title="{{ $product->suggestionCount() }} نفر از خریداران این کالا را پیشنهاد کرده‌اند">
                                    <svg width="13" height="13" style="vertical-align:-2px;color:var(--green)"><use href="#i-check"/></svg>
                                    {{ nexus_fa_num($product->suggestionPercent()) }}٪ رضایت خریداران
                                </span>
                            @endif
                            @if ($product->brand)
                                <a class="nx-note" href="{{ route('front.brands.show', ['brand' => $product->brand]) }}">
                                    <svg width="13" height="13" style="vertical-align:-2px"><use href="#i-tag"/></svg> {{ $product->brand->name }}
                                </a>
                            @endif
                            <span class="nx-note"><svg width="13" height="13" style="vertical-align:-2px;color:var(--green)"><use href="#i-shield"/></svg> اصالت و سلامت کالا</span>
                        </div>

                        <div class="flex g8 wrap-f" style="margin-top:10px">
                            <span class="nx-badge nx-badge--green"><svg width="12" height="12"><use href="#i-check"/></svg> اصالت کالا</span>
                            <span class="nx-badge nx-badge--cyan"><svg width="12" height="12"><use href="#i-download"/></svg> دانلود آنی</span>
                        </div>

                        {{-- ویژگی‌های شاخص کالا — ۵ ردیف + توگل بیشتر (منطق قدیمی) --}}
                        @if ($product->specialSpecifications()->count())
                            <div class="nx-pdp-specs mt16">
                                @foreach ($product->specialSpecifications() as $vitSpec)
                                    <div class="nx-spec-chip {{ $loop->index >= 5 ? 'nx-spec-hidden' : '' }}" {{ $loop->index >= 5 ? 'data-spec-more' : '' }}>
                                        <span class="k">{{ $vitSpec->name }}</span>
                                        <span class="v">{{ $vitSpec->pivot->value }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @if ($product->specialSpecifications()->count() > 5)
                                <div class="mt8">
                                    <button type="button" class="nx-more-toggle nx-btn nx-btn--ghost nx-btn--sm">
                                        <span class="show-more">موارد بیشتر... <svg width="12" height="12"><use href="#i-chev-down"/></svg></span>
                                        <span class="show-less">موارد کمتر <svg width="12" height="12"><use href="#i-chev-down"/></svg></span>
                                    </button>
                                </div>
                            @endif
                        @endif

                        {{-- معرفی کوتاه کالا — همان short_description قدیمی --}}
                        @if ($product->short_description)
                            <div class="mt16">
                                <b style="font-size:13px;display:flex;align-items:center;gap:7px"><svg width="15" height="15" style="color:var(--volt)"><use href="#i-news"/></svg> معرفی کوتاه</b>
                                <div class="nx-clamp mt8" data-vit-seoblock>
                                    <div class="nx-note" style="font-size:12.5px;line-height:2.1;color:var(--text-2)">{!! nl2br($product->short_description) !!}</div>
                                </div>
                                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="[data-vit-seoblock]">نمایش بیشتر</button>
                            </div>
                        @endif

                        <a href="#sec-files" class="nx-btn nx-btn--primary nx-btn--block mt16" style="scroll-behavior:smooth">
                            <svg width="16" height="16"><use href="#i-download"/></svg> مشاهده و دانلود فایل‌ها
                        </a>
                    </aside>
                </div>

                {{-- نوار ضمانت‌ها (استاتیک مطابق قالب — محصول دانلودی) --}}
                <div class="nx-trust-row mt24">
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--green)"><use href="#i-shield"/></svg> اصالت کالا — ضمانت اصل بودن</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--cyan)"><use href="#i-download"/></svg> دانلود آنی — دسترسی فوری پس از خرید</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--amber)"><use href="#i-headset"/></svg> ۷ روز هفته پشتیبانی — همه‌روزه ۸ تا ۲۴</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--volt)"><use href="#i-refresh"/></svg> به‌روزرسانی رایگان نسخه‌های بعدی فایل</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--magenta)"><use href="#i-card"/></svg> پرداخت امن — درگاه بانکی معتبر</div>
                </div>

            </article>
        </div>
    </section>

    {{-- ================= فایل‌های محصول ================= --}}
    <section class="nx-pdp-sec" id="sec-files" aria-label="فایل‌های محصول">
        <div class="nx-container">
            <div class="nx-card nx-card-pad">
                <div class="nx-sec-head" style="margin-bottom:6px">
                    <div>
                        <span class="nx-sec-tag">DOWNLOADS</span>
                        <h2 class="nx-sec-title" style="font-size:18px">فایل‌های محصول</h2>
                        <div class="nx-sec-sub">نسخهٔ مورد نظر را انتخاب و دانلود کنید</div>
                    </div>
                    <a href="{{ route('seller.index') }}" target="_blank" class="nx-sec-link" style="font-size:12px">کالای خود را در {{ option('info_site_title', 'او پی شاپ') }} بفروشید <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                </div>

                @forelse ($vitFiles as $vitPrice)
                    <div class="nx-dfile {{ $loop->index >= 2 ? 'nx-file-hidden' : '' }}" {{ $loop->index >= 2 ? 'data-file-more' : '' }}>
                        <span class="nx-dfile-ico"><svg width="20" height="20"><use href="#i-download"/></svg></span>
                        <div class="nx-dfile-name">
                            {{ $vitPrice->file->title }}
                            <div class="nx-dfile-size">
                                <svg width="12" height="12"><use href="#i-package"/></svg> حجم فایل: {{ formatSizeUnits($vitPrice->file->size) }}
                            </div>
                        </div>

                        <div class="nx-dfile-price">
                            @if ($vitPrice->discount)
                                <span class="old">{{ nexus_fa_num(number_format($vitPrice->tomanPrice())) }}</span>
                                <span class="nx-badge nx-badge--magenta"><svg width="12" height="12"><use href="#i-percent"/></svg> ٪{{ nexus_fa_num($vitPrice->discount()) }}</span>
                            @endif
                            <span class="new">{{ nexus_fa_num(number_format($vitPrice->discountPrice())) }} <small>تومان</small></span>
                        </div>

                        @if ($vitPrice->isDownloadable())
                            @if (auth('web')->check())
                                <a href="{{ $vitPrice->downloadLink() }}" class="nx-btn nx-btn--primary nx-btn--sm js-btn-add-to-cart">
                                    <svg width="14" height="14"><use href="#i-download"/></svg> دانلود
                                </a>
                            @else
                                <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="nx-btn nx-btn--primary nx-btn--sm">
                                    <svg width="14" height="14"><use href="#i-user"/></svg> ورود به حساب کاربری و دانلود
                                </a>
                            @endif
                        @else
                            <button type="button"
                                    class="nx-btn nx-btn--primary nx-btn--sm add-to-cart js-trigger-wallet-modal"
                                    data-price_id="{{ $vitPrice->id }}"
                                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                                    data-product="{{ $product->slug }}">
                                <svg width="14" height="14"><use href="#i-basket"/></svg> افزودن به سبد خرید
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="nx-empty" style="padding:30px 20px">
                        <svg><use href="#i-download"/></svg>
                        <b>فایلی برای این محصول ثبت نشده است</b>
                    </div>
                @endforelse

                @if (count($vitFiles) > 2)
                    <div class="mt12" style="text-align:center">
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm nx-files-toggle">
                            <span class="show-more more-suppliers-count">مشاهده فایل‌های بیشتر <svg width="14" height="14"><use href="#i-chev-down"/></svg></span>
                            <span class="show-less" style="display:none">نمایش کمتر <svg width="14" height="14"><use href="#i-chev-down"/></svg></span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ================= محصولات مرتبط — کارت آمادهٔ nx قالب ================= --}}
    @if (count($related_products))
        <section class="nx-pdp-sec" id="sec-related" aria-label="محصولات مرتبط">
            <div class="nx-container">
                <div class="nx-sec-head">
                    <div>
                        <span class="nx-sec-tag">RELATED PRODUCTS</span>
                        <h2 class="nx-sec-title" style="font-size:18px">محصولات مرتبط</h2>
                        <div class="nx-sec-sub">کالاهای مشابه در همین دسته‌بندی</div>
                    </div>
                </div>
                <div class="nx-pgrid nx-pgrid--wide">
                    @foreach ($related_products as $related_product)
                        @include('front::partials.product-card', ['product' => $related_product, 'withTimer' => false])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= مشخصات کلی (نقد و بررسی) ================= --}}
    @if ($product->description)
        <section class="nx-pdp-sec" id="sec-intro" aria-label="نقد و بررسی">
            <div class="nx-container">
                <div class="nx-card nx-card-pad">
                    <h2 style="font-size:15px;font-weight:900">نقد و بررسی اجمالی <span class="nx-note">{{ $product->title }}</span></h2>
                    <div class="nx-clamp mt12" data-vit-introblock>
                        <div class="nx-article-body">{!! $product->description !!}</div>
                    </div>
                    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="[data-vit-introblock]">نمایش بیشتر</button>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= مشخصات فنی ================= --}}
    @if ($product->specificationGroups()->count())
        <section class="nx-pdp-sec" id="sec-specs" aria-label="مشخصات فنی">
            <div class="nx-container">
                <div class="nx-card nx-card-pad">
                    <h2 style="font-size:15px;font-weight:900">مشخصات {{ $product->title }}</h2>
                    @php
                        // FIX مقیاس قدیمی: مشخصات یک‌بار لود می‌شوند (بدون N+1)
                        $product_specifications = $product->specifications;
                    @endphp
                    @foreach ($product->specificationGroups->unique() as $vitSpecGroup)
                        <div class="nx-spec-group"><svg><use href="#i-package"/></svg> {{ $vitSpecGroup->name }}</div>
                        <div class="nx-spec-table-wrap">
                            <table class="nx-table">
                                <tbody>
                                    @foreach ($product->specifications()->where('specification_group_id', $vitSpecGroup->id)->get() as $vitSpecification)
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
            </div>
        </section>
    @endif

    {{-- ================= امتیاز و دیدگاه‌ها — هم‌ساخت صفحهٔ مرجع show ================= --}}
    <section class="nx-pdp-sec" id="sec-reviews" aria-label="امتیاز و دیدگاه‌ها">
        <div class="nx-container">
            <div class="nx-card nx-card-pad">
                <h2 style="font-size:15px;font-weight:900">امتیاز و دیدگاه کاربران</h2>

                <div class="nx-rev-layout mt16">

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

                            <p class="nx-rev-note" style="margin-top:14px">شما هم درباره این کالا دیدگاه ثبت کنید؛ دیدگاه شما پس از تأیید منتشر می‌شود.</p>
                            @auth('web')
                                <button type="button" class="nx-btn nx-btn--primary nx-btn--block mt12" data-vit-review-modal data-modal-open="add-product-review-modal"><svg width="15" height="15"><use href="#i-star"/></svg> ثبت دیدگاه</button>
                            @else
                                <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="nx-btn nx-btn--primary nx-btn--block mt12"><svg width="15" height="15"><use href="#i-star"/></svg> ثبت دیدگاه</a>
                            @endauth
                        </div>
                    </aside>

                    {{-- ستون اصلی: مرتب‌سازی + فهرست دیدگاه‌ها — endpoint های قدیمی --}}
                    <div class="nx-rev-main">
                        @if ($reviews->count())
                            <div class="nx-tabs mt8" role="tablist" aria-label="مرتب‌سازی دیدگاه‌ها">
                                <input name="UrlGetComment" type="hidden" value="{{ route('front.products.getComments') }}">
                                <input name="poduct_id" type="hidden" value="{{ $product->id }}">
                                <input type="hidden" name="sortComment" value="new">
                                <button type="button" class="is-on" data-review-sort="new" id="Newscomments-tab">جدیدترین</button>
                                <button type="button" data-review-sort="Buyerscomments" id="Buyerscomments-tab">خریداران</button>
                                <button type="button" data-review-sort="moreLike" id="Usefulcomments-tab">مفیدترین</button>
                            </div>
                        @endif

                        {{-- فهرست دیدگاه‌ها — پارشیال مشترک reviews-comments (هم رندر مستقیم
                             و هم پاسخ AJAX مرتب‌سازی) + صفحه‌بندی داخل .paginationPager خودش --}}
                        <div id="product-reviews-list" class="mt16">
                            @include('front::products.partials.reviews-comments')
                        </div>

                        <div class="nx-rev-cta mt20">
                            <div>
                                <h3>تجربه‌تان از این کالا را با دیگران به اشتراک بگذارید</h3>
                                <p class="nx-note mt8">اگر این محصول را قبلا از {{ option('info_site_title', 'او پی شاپ') }} خریده باشید، دیدگاه شما به عنوان خریدار ثبت خواهد شد.</p>
                            </div>
                            @auth('web')
                                <button type="button" class="nx-btn nx-btn--primary" data-vit-review-modal data-modal-open="add-product-review-modal"><svg width="15" height="15"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</button>
                            @else
                                <a href="{{ route('login', ['redirect' => route('front.products.show', ['product' => $product])]) }}" class="nx-btn nx-btn--primary"><svg width="15" height="15"><use href="#i-star"/></svg> ثبت امتیاز و دیدگاه</a>
                            @endauth
                        </div>
                    </div><!-- /nx-rev-main -->
                </div><!-- /nx-rev-layout -->

                {{-- شناسه کالا (هوک قدیمی data-id) --}}
                <div class="nx-footer-product-id" data-id="{{ $product->id }}">
                    <span>شناسه کالا:</span>
                    <span>DKP - {{ nexus_fa_num($product->id) }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= پرسش و پاسخ — کامپوننت مشترک ================= --}}
    <section class="nx-pdp-sec" id="sec-questions" aria-label="پرسش و پاسخ">
        <div class="nx-container">
            <div class="nx-card nx-card-pad nx-qa">
                <h2 style="font-size:15px;font-weight:900">پرسش و پاسخ</h2>
                <input name="UrlGetQuestions" type="hidden" value="{{ route('front.products.getQuestions') }}">
                <input type="hidden" name="sortQuestions" value="new">
                @include('front::components.comments', [
                    'model' => $product,
                    'route_link' => route('front.product.comments', ['product' => $product]),
                    'message' => 'هیچ دیدگاهی برای این محصول ثبت نشده است.'
                ])

                {{-- فاز ۲۳۲ — دکمهٔ نمایش بیشتر/کمتر فهرست پرسش‌ها --}}
                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt12" data-moreless="#product-comment-list">نمایش بیشتر</button>
            </div>
        </div>
    </section>

    {{-- ================= مودال نمودار قیمت (پوستهٔ nx-modal — همان ID قدیمی) ================= --}}
@if ($show_prices_chart)
    <div class="nx-modal" id="price-changes-modal" role="dialog" aria-modal="true" aria-label="نمودار قیمت فروش">
        <div class="nx-modal-panel" style="width:min(760px,94vw)">
            <div class="nx-modal-head">
                <span style="width:34px;height:34px;border-radius:11px;background:var(--cyan-dim);color:var(--cyan);display:grid;place-items:center;flex-shrink:0"><svg width="17" height="17"><use href="#i-trend"/></svg></span>
                نمودار قیمت فروش
                <button type="button" class="nx-icon-btn" style="width:38px;height:38px;margin-inline-start:auto" data-overlay-close data-vit-ov-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            <div class="nx-modal-body">
                <strong style="font-size:13px;font-weight:800;color:var(--text-2)">{{ $product->title }}</strong>
                <p class="nx-note mt8" id="selected-chart-price-title"></p>
                <div class="nx-chart-wrap">
                    <div id="empty-chart" style="display:none" class="nx-note">
                        در سی روز گذشته تغییر قیمتی برای این کالا ثبت نشده است.
                    </div>
                    <div id="chart" class="ltr" dir="ltr"></div>
                </div>
                <ul class="nx-chart-labels chart-prices-label" id="chart-prices-label">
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
        </div>
    </div>
@endif

{{-- ================= مودال اشتراک‌گذاری (پوستهٔ nx-modal — همان ID قدیمی) ================= --}}
@if (option('show_product_share_links', 1) == 1)
    <div class="nx-modal" id="shareproduct" role="dialog" aria-modal="true" aria-label="اشتراک‌گذاری">
        <div class="nx-modal-panel">
            <div class="nx-modal-head">
                <span style="width:34px;height:34px;border-radius:11px;background:var(--magenta-dim);color:var(--magenta);display:grid;place-items:center;flex-shrink:0"><svg width="17" height="17"><use href="#i-share"/></svg></span>
                اشتراک‌گذاری
                <button type="button" class="nx-icon-btn" style="width:38px;height:38px;margin-inline-start:auto" data-overlay-close data-vit-ov-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            <div class="nx-modal-body">
                <p class="nx-note" style="line-height:2">با استفاده از روش‌های زیر می‌توانید این صفحه را با دوستان خود به اشتراک بگذارید.</p>
                <div class="flex g8 wrap-f mt12">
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
                </div>
                <div class="flex aic g8 mt16">
                    <input id="shareLink" class="nx-input" type="text" dir="ltr" style="flex:1;min-width:0" value="{{ route('front.products.shortLink', ['id' => $product->id]) }}" readonly>
                    <button type="button" class="nx-btn nx-btn--primary" style="flex:none"
                            data-vit-copy-link="{{ route('front.products.shortLink', ['id' => $product->id]) }}">
                        <svg width="16" height="16"><use href="#i-share"/></svg> کپی لینک
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- ================= مودال ثبت دیدگاه — پارشیال nx مشترک ================= --}}
@if (auth('web')->check())
    @include('front::products.partials.add-review')
@endif

    {{-- ==========================================================
         لایت‌باکس گالری — عین مارک‌آپ مرجع product.html قالب NEXSU
         (main.js با [data-gallery] خودش بازش می‌کند؛ nx-app.js هم
          window.nxLightboxOpen برای بازکردن دستی پشتیبانی می‌کند)
         =========================================================== --}}
    {{-- فاز ۱۳ — گالری کامل سبک دیجی‌کالا (هم‌قرارداد با show.blade.php) --}}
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
    </script>

    <script>
        /* =====================================================================
           لایهٔ محصول دانلودی — NexusTheme
           منطق AJAX قدیمی حفظ شده: cart.store / favorites.store /
           getComments / getQuestions / reviews.like|dislike /
           priceChart / reviews.show / product.comments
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

            /* ---------- پوشش‌های صفحه (نمودار قیمت / اشتراک‌گذاری) — پوستهٔ nx-modal ---------- */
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
            document.addEventListener('click', function (e) {
                var opener = e.target.closest('[data-vit-ov-open]');
                if (opener) { e.preventDefault(); openOv(opener.getAttribute('data-vit-ov-open')); return; }
                var closer = e.target.closest('[data-vit-ov-close]');
                if (closer) { closeOv(closer.closest('.nx-modal')); }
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

            /* ---------- فارسی‌سازی امتیاز لاتین رندر مستقیم reviews-comments ---------- */
            document.querySelectorAll('.rating-badge').forEach(function (el) {
                el.textContent = fa(el.textContent.trim());
            });

            /* ---------- توگل ویژگی‌های شاخص (nx-more-toggle) ---------- */
            var specToggle = root.querySelector('.nx-more-toggle');
            if (specToggle) specToggle.addEventListener('click', function () {
                var open = specToggle.classList.toggle('is-open');
                root.querySelectorAll('[data-spec-more]').forEach(function (chip) {
                    chip.classList.toggle('nx-spec-hidden', !open);
                });
            });

            /* ---------- توگل فایل‌های بیشتر (more-suppliers-count قدیمی) ---------- */
            var filesToggle = document.querySelector('.nx-files-toggle');
            if (filesToggle) filesToggle.addEventListener('click', function () {
                var opening = root.dataset.filesOpen !== '1';
                root.dataset.filesOpen = opening ? '1' : '0';
                document.querySelectorAll('[data-file-more]').forEach(function (row) {
                    row.classList.toggle('nx-file-hidden', !opening);
                });
                var more = filesToggle.querySelector('.show-more');
                var less = filesToggle.querySelector('.show-less');
                if (more) more.style.display = opening ? 'none' : '';
                if (less) less.style.display = opening ? '' : 'none';
            });

            /* =====================================================
               افزودن به سبد — endpoint قدیمی front.cart.store
               (دکمه‌های غیردانلودی فایل‌ها؛ شامل کلاس‌های قلاب قدیمی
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
                            favBtn.classList.toggle('is-on');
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
                        (sales.length === prices.length && sales.length ? line(sales, 'var(--amber)', true) : '') +
                        '<text x="' + (W - PAD) + '" y="' + (H - 6) + '" text-anchor="end" font-size="10" fill="var(--muted)">' + days[days.length - 1].date + '</text>' +
                        '<text x="' + PAD + '" y="' + (H - 6) + '" font-size="10" fill="var(--muted)">' + days[0].date + '</text>' +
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

                /* دکمهٔ «نمودار قیمت» داخل گالری، پس از باز شدن مودال، نمودار را لود می‌کند */
                var chartTrigger = document.querySelector('[data-vit-ov-open="price-changes-modal"]');
                if (chartTrigger) chartTrigger.addEventListener('click', function () {
                    var first = document.querySelector('#chart-prices-label label');
                    if (first) loadChart(first);
                });
            }

            /* =====================================================
               مرتب‌سازی دیدگاه‌ها — endpoint قدیمی front.products.getComments
               (پاسخ سرور کارت‌های nx reviews-comments است؛ با هوک‌های
               review-article/review-author/... به کارت nx-review-card بازسازی می‌شود)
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
            var reviewList = document.getElementById('product-reviews-list');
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
                            var oldPager = reviewList.querySelector('.nx-pagination');
                            if (oldPager) oldPager.remove();
                            if (pager) reviewList.insertAdjacentHTML('beforeend', buildPagination(pager));
                        })
                        .catch(function () { /* شکست شبکه نباید صفحه را بشکند */ });
                });
            });

            /* =====================================================
               مرتب‌سازی پرسش‌ها — endpoint قدیمی front.products.getQuestions
               (قرارداد کامپوننت: ul#myTab > li[data-id] > a)
               ===================================================== */
            var qaBox = document.querySelector('.nx-qa');
            if (qaBox) {
                qaBox.querySelectorAll('#myTab [data-id]').forEach(function (item) {
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        var link = item.querySelector('a');
                        qaBox.querySelectorAll('#myTab a').forEach(function (l) { l.classList.remove('is-on', 'active'); });
                        if (link) link.classList.add('is-on', 'active');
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
                                /* پاسخ سرور کارت‌های .qa-article دارد؛ به آیتم‌های nx-qa-item
                                   بازسازی می‌شود (همان روش صفحهٔ مرجع show) */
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
                                target.innerHTML = items.length ? items.join('') : '<div class="nx-empty" style="margin-top:14px"><svg><use href="#i-help"/></svg>هیچ پرسشی برای این محصول ثبت نشده است.</div>';
                                var pager = doc.querySelector('.paginationPager');
                                if (pager) target.insertAdjacentHTML('beforeend', buildPagination(pager));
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
               مودال ثبت دیدگاه — پارشیال add-review (پوستهٔ nx-modal):
               باز کردن دکمه‌ها با data-modal-open (main.js) + هوک قدیمی
               data-vit-review-modal؛ پیش‌بارگذاری نظر قبلی کاربر
               (reviews.show قدیمی) همین‌جا انجام می‌شود.
               ===================================================== */
            var reviewModal = document.getElementById('add-product-review-modal');
            if (reviewModal) {
                /* هوک قدیمی data-vit-review-modal — باز کردن پوستهٔ nx-modal */
                document.querySelectorAll('[data-vit-review-modal]').forEach(function (b) {
                    if (b.__nxBound) return; b.__nxBound = true;
                    b.addEventListener('click', function () { openOv('add-product-review-modal'); });
                });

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
            }
        })();
    </script>
@endpush
