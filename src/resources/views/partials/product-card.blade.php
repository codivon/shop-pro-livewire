{{-- VITRIN Theme — کارت محصول مشترک (کارت گرید category.html) + منطق قدیمی --}}
{{-- ============================================================
     مارک‌آپ: عیناً از قالب VITRIN
       • کارت گرید:  category.html → .pcard (pimg / poff / pfav / pname / prate / pfoot / pprice / padd)
       • لینک تصویر: a.pimg-link داخل div.pimg — همان قراردادی که linkifyCards
         در theme.js می‌سازد (اگر a.pimg-link از قبل باشد، JS دست نمی‌زند) و
         هاور بزرگ‌نمایی base.css (.pcard:hover .pimg .pimg-link img) را روشن می‌کند.
       • حالت شگفت‌انگیز: index.html (کارت اسلایدر پیشنهاد ساعتی) →
         نشان .badge کف تصویر + تایمر .timer.light.mt8 در انتهای کارت.
     ------------------------------------------------------------
     منطق قدیمی (عیناً حفظ شده):
       پارامترها:
         $product    — مدل Product
         $withTimer  — تایمر شگفت‌انگیز (اختیاری، پیش‌فرض false)
         $extraBadge — متن نشان اضافه روی تصویر (اختیاری؛ مثل «پیشنهاد ساعتی»)
         $badgeClass — کلاس رنگ نشان (اختیاری؛ پیش‌فرض b-orange قالب)
         $hoverBtns  — پارامتر قدیمی تم پیشین؛ در VITRIN دکمهٔ علاقه‌مندی همیشه
                       روی کارت هست (طبق مارک‌آپ قالب) و این پارامتر دیگر اثر ندارد.
       قیمت/تخفیف: getLowestPrice(true) و getLowestDiscount(true) عدد خام؛
         فال‌بک getLowestPrice() (رشتهٔ فرمت‌شدهٔ خود مدل/«محصول دانلودی») حفظ شده.
       علاقه‌مندی: کامپوننت لایووایر vitrin-favorites-button (خودش دکمهٔ .pfav قالب
         را می‌سازد) + فال‌بک AJAX کلاسیک .pfav.js-card-favorites با همان
         data-product / data-action=route('front.favorites.store').
       تایمر: قرارداد theme.js (initCountdowns) — المنت [data-countdown] با
         ثانیهٔ عددی و سه فرزند .cd-h/.cd-m/.cd-s؛ JS خودش ارقام را فارسی می‌کند.
     ============================================================ --}}

@php
    $withTimer = $withTimer ?? false;
    $extraBadge = $extraBadge ?? null;
    $badgeClass = $badgeClass ?? 'b-orange';
    $hoverBtns = $hoverBtns ?? false; /* سازگاری با فراخوان‌های قدیمی — در VITRIN بی‌اثر */
    $showRating = $showRating ?? true;   /* گزینهٔ ابزارک: نمایش امتیاز روی کارت */
    $showOff    = $showOff ?? true;      /* گزینهٔ ابزارک: نمایش درصد تخفیف */
    $showFav    = $showFav ?? true;      /* گزینهٔ ابزارک: دکمهٔ علاقه‌مندی */
    $showViewBtn = $showViewBtn ?? true; /* گزینهٔ ابزارک: دکمهٔ مشاهده/خرید */

    $vitNewPrice = $product->getLowestPrice(true);
    $vitOldPrice = $product->getLowestDiscount(true);
    $vitOff = front_product_discount_percent($product);
    $vitRating = (float) ($product->rating ?? 0);
    /* فاز ۲۸۵ — تصویر پاسخگو: نسخهٔ WebP ۳۲۰×۳۲۰ (جعبهٔ نمایش ≈۱۷۰px ⇒ ۳۲۰
       برای رتینا کافی است) از خط لولهٔ /img/{preset}/ — فایل غایب/SVG فالبک
       عیناً URL اصلی می‌ماند (هلپر). عرض/ارتفاع صریح برای CLS و PageSpeed. */
    $vitCardImageSrc = $product->image ? vitrin_img($product->image, 320, 320) : asset('/no-image-product.svg');
    $vitTimerLeft = null;
    if ($withTimer && $product->isSpecial() && $product->special_end_date) {
        $vitTimerLeft = now()->diffInSeconds($product->special_end_date, false);
    }
@endphp

<div class="pcard">
    <div class="pimg">
        <a class="pimg-link" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="{{ $product->title }}">
            <img loading="lazy" decoding="async" width="320" height="320"
                 src="{{ $vitCardImageSrc }}"
                 alt="{{ $product->image_alt ?: $product->title }}">
        </a>
        @if($showOff && $vitOff && $vitOff > 0)
            <span class="poff">٪{{ vitrin_fa_num($vitOff) }}</span>
        @endif
        {{-- علاقه‌مندی: کامپوننت لایووایر؛ فال‌بک دکمهٔ AJAX کلاسیک --}}
        @if($showFav)
        @if (class_exists(\Livewire\Livewire::class))
            <livewire:vitrin-favorites-button :product="$product" :key="'vitrin-favorites-'.$product->id" />
        @else
            <button type="button" class="pfav js-card-favorites"
                    data-product="{{ $product->id }}" data-action="{{ route('front.favorites.store') }}"
                    aria-label="علاقه‌مندی"><svg class="ic ic16"><use href="#i-heart"/></svg></button>
        @endif
        @endif
        @if($product->isPreOrder())
            <span class="badge b-ink" style="position:absolute;bottom:8px;inset-inline-start:8px">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
        @elseif($extraBadge)
            <span class="badge {{ $badgeClass }}" style="position:absolute;bottom:8px;inset-inline-start:8px">{{ $extraBadge }}</span>
        @endif
    </div>
    <a class="pname" href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a>
    @if($showRating && $vitRating > 0)
        <div class="prate">
            <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
            {{ vitrin_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) }}
        </div>
    @endif
    <div class="pfoot">
        <div class="pprice">
            @if($vitNewPrice !== null)
                @if($vitOldPrice && $vitOldPrice > $vitNewPrice)
                    <span class="old">{{ vitrin_fa_num(number_format($vitOldPrice)) }}</span>
                @endif
                <span class="new">{{ vitrin_fa_num(number_format($vitNewPrice)) }} <small>تومان</small></span>
            @else
                {{-- فال‌بک منطق قدیمی: رشتهٔ فرمت‌شدهٔ خود مدل («…تومان» / «محصول دانلودی» / «ناموجود») --}}
                <span class="new" style="font-size:13px">{{ vitrin_fa_num($product->getLowestPrice()) }}</span>
            @endif
        </div>
        @if($showViewBtn)
            <a class="padd" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="مشاهده و خرید"><svg class="ic ic18"><use href="#i-cart"/></svg></a>
        @endif
    </div>
    @if($vitTimerLeft !== null && $vitTimerLeft > 0)
        {{-- قرارداد theme.js: initCountdowns روی [data-countdown] با .cd-h/.cd-m/.cd-s --}}
        <div class="timer light mt8" data-countdown="{{ (int) $vitTimerLeft }}" dir="ltr">
            <span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span>
        </div>
    @endif
</div>
