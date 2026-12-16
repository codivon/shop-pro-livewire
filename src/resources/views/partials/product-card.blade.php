{{-- ============================================================
     NexusTheme — کارت محصول مشترک (کارت گرید category.html)
     ------------------------------------------------------------
     مارک‌آپ: عیناً زبان قالب NEXSU — article.nx-pcard با
     media/badges/actions/body/title/meta/foot/price
     ------------------------------------------------------------
     پارامترها (قرارداد قدیمی عیناً حفظ شده):
       $product    — مدل Product
       $withTimer  — تایمر شگفت‌انگیز (اختیاری، پیش‌فرض false)
       $extraBadge — متن نشان اضافه روی تصویر (اختیاری؛ مثل «پیشنهاد ساعتی»)
       $badgeClass — کلاس رنگ نشان قدیمی تم پیشین؛ در NEXSU نشان‌ها با
                     nx-badge--volt/--magenta/--cyan/--amber/--red هستند؛
                     این پارامتر به رنگ نشان نگاشت می‌شود (b-orange=amber و ...)
       $hoverBtns  — پارامتر قدیمی تم پیشین؛ در NEXSU دکمهٔ علاقه‌مندی همیشه
                     روی کارت هست و این پارامتر اثر ندارد.
       $showRating / $showOff / $showFav / $showViewBtn — گزینه‌های ابزارک
     قیمت/تخفیف: getLowestPrice(true) و getLowestDiscount(true) عدد خام؛
       فال‌بک getLowestPrice() (رشتهٔ فرمت‌شدهٔ خود مدل/«محصول دانلودی») حفظ شده.
     علاقه‌مندی: کامپوننت لایووایر nexus-favorites-button (خودش دکمهٔ
       nx-fav را می‌سازد) + فال‌بک AJAX کلاسیک .js-card-favorites با
       data-product / data-action=route('front.favorites.store').
     تایمر: قرارداد main.js — المنت [data-countdown] با ثانیهٔ عددی
       و خانه‌های .cd-d/.cd-h/.cd-m/.cd-s؛ JS خودش ارقام را فارسی می‌کند.
     ============================================================ --}}

@php
    $withTimer = $withTimer ?? false;
    $extraBadge = $extraBadge ?? null;
    $badgeClass = $badgeClass ?? 'b-orange';
    $hoverBtns = $hoverBtns ?? false; /* سازگاری با فراخوان‌های قدیمی — در NEXSU بی‌اثر */
    $showRating = $showRating ?? true;   /* گزینهٔ ابزارک: نمایش امتیاز روی کارت */
    $showOff    = $showOff ?? true;      /* گزینهٔ ابزارک: نمایش درصد تخفیف */
    $showFav    = $showFav ?? true;      /* گزینهٔ ابزارک: دکمهٔ علاقه‌مندی */
    $showViewBtn = $showViewBtn ?? true; /* گزینهٔ ابزارک: دکمهٔ مشاهده/خرید */

    $nxCPrice = $product->getLowestPrice(true);
    $nxCOldPrice = $product->getLowestDiscount(true);
    $nxCOff = front_product_discount_percent($product);
    $nxCRating = (float) ($product->rating ?? 0);
    /* تصویر پاسخگو: نسخهٔ WebP ۳۲۰×۳۲۰ از خط لولهٔ /img/{preset}/ —
       فایل غایب/SVG فالبک عیناً URL اصلی می‌ماند (هلپر). */
    $nxCImageSrc = $product->image ? nexus_img($product->image, 320, 320) : asset('/no-image-product.svg');
    $nxCTimerLeft = null;
    if ($withTimer && $product->isSpecial() && $product->special_end_date) {
        $nxCTimerLeft = now()->diffInSeconds($product->special_end_date, false);
    }

    /* نگاشت کلاس نشان قدیمی → رنگ نشان NEXSU */
    $nxBadgeColor = match (true) {
        str_contains($badgeClass, 'orange') => 'nx-badge--amber',
        str_contains($badgeClass, 'green')  => 'nx-badge--ok',
        str_contains($badgeClass, 'red')    => 'nx-badge--red',
        str_contains($badgeClass, 'blue')   => 'nx-badge--cyan',
        default => 'nx-badge--volt',
    };
@endphp

<article class="nx-pcard">
    <div class="nx-pcard-media">
        <div class="nx-pcard-badges">
            @if($showOff && $nxCOff && $nxCOff > 0)
                <span class="nx-badge nx-badge--magenta">٪{{ nexus_fa_num($nxCOff) }}</span>
            @endif
        </div>
        <a href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="{{ $product->title }}">
            <img loading="lazy" decoding="async" width="320" height="320"
                 src="{{ $nxCImageSrc }}"
                 alt="{{ $product->image_alt ?: $product->title }}">
        </a>
        {{-- علاقه‌مندی: کامپوننت لایووایر؛ فال‌بک دکمهٔ AJAX کلاسیک --}}
        @if($showFav)
        @if (class_exists(\Livewire\Livewire::class))
            <livewire:nexus-favorites-button :product="$product" :key="'nexus-favorites-'.$product->id" />
        @else
            <button type="button" class="nx-fav js-card-favorites"
                    data-product="{{ $product->id }}" data-action="{{ route('front.favorites.store') }}"
                    aria-label="علاقه‌مندی"><svg width="16" height="16"><use href="#i-heart"/></svg></button>
        @endif
        @endif
        @if($product->isPreOrder())
            <span class="nx-badge nx-badge--cyan" style="position:absolute;bottom:8px;inset-inline-start:8px">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
        @elseif($extraBadge)
            <span class="nx-badge {{ $nxBadgeColor }}" style="position:absolute;bottom:8px;inset-inline-start:8px">{{ $extraBadge }}</span>
        @endif
    </div>
    <div class="nx-pcard-body">
        <div class="nx-pcard-title"><a href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a></div>
        @if($showRating && $nxCRating > 0)
            <div class="nx-pcard-meta"><span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ nexus_fa_num(str_replace('.', '٫', number_format($nxCRating, 1))) }}</span></div>
        @endif
        <div class="nx-pcard-foot">
            <div class="nx-price">
                @if($nxCPrice !== null)
                    @if($nxCOldPrice && $nxCOldPrice > $nxCPrice)
                        <s>{{ nexus_fa_num(number_format($nxCOldPrice)) }}</s>
                    @endif
                    <b>{{ nexus_fa_num(number_format($nxCPrice)) }}<small>تومان</small></b>
                @else
                    {{-- فال‌بک منطق قدیمی: رشتهٔ فرمت‌شدهٔ خود مدل («…تومان» / «محصول دانلودی» / «ناموجود») --}}
                    <b style="font-size:13px">{{ nexus_fa_num($product->getLowestPrice()) }}</b>
                @endif
            </div>
            @if($showViewBtn)
                <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="مشاهده و خرید"><svg width="15" height="15"><use href="#i-cart"/></svg></a>
            @endif
        </div>
        @if($nxCTimerLeft !== null && $nxCTimerLeft > 0)
            {{-- قرارداد main.js: [data-countdown] با .cd-h/.cd-m/.cd-s --}}
            <div class="nx-countdown nx-countdown--card mt8" data-countdown="{{ (int) $nxCTimerLeft }}" dir="ltr">
                <span class="nx-cd-cell"><b class="cd-h">۰۰</b><i>ساعت</i></span>
                <span class="nx-cd-cell"><b class="cd-m">۰۰</b><i>دقیقه</i></span>
                <span class="nx-cd-cell"><b class="cd-s">۰۰</b><i>ثانیه</i></span>
            </div>
        @endif
    </div>
</article>
