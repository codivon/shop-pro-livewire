{{-- ============================================================
     VITRIN Theme — کارت محصول (PCARD قالب ویترین)
     ------------------------------------------------------------
     پارامترها:
       $product    — مدل Product
       $withTimer  — نمایش تایمر شگفت‌انگیز (اختیاری، پیش‌فرض false)
       $extraBadge — متن نشان اضافه روی تصویر (اختیاری؛ مثل «پیشنهاد ساعتی»)
       $badgeClass — کلاس رنگ نشان (اختیاری؛ پیش‌فرض b-orange)
     ------------------------------------------------------------
     عدد قیمت‌ها: getLowestPrice(true)/getLowestDiscount(true) عدد خام است؛
     قالب ارقام فارسی با vitrin_fa_num(number_format(...)).
     ============================================================ --}}

@php
    $withTimer = $withTimer ?? false;
    $extraBadge = $extraBadge ?? null;
    $badgeClass = $badgeClass ?? 'b-orange';

    $vitNewPrice = $product->getLowestPrice(true);
    $vitOldPrice = $product->getLowestDiscount(true);
    $vitOff = $product->discount;
    $vitRating = (float) ($product->rating ?? 0);
    $vitTimerLeft = null;
    if ($withTimer && $product->isSpecial() && $product->special_end_date) {
        $vitTimerLeft = now()->diffInSeconds($product->special_end_date, false);
    }
@endphp

<div class="pcard">
    <div class="pimg">
        <a href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="{{ $product->title }}">
            <img loading="lazy" decoding="async"
                 src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                 alt="{{ $product->image_alt ?: $product->title }}">
        </a>
        @if($vitOff && $vitOff > 0)
            <span class="poff">٪{{ vitrin_fa_num($vitOff) }}</span>
        @endif
        {{-- علاقه‌مندی: کامپوننت لایووایر؛ فال‌بک دکمهٔ AJAX کلاسیک --}}
        @if (class_exists(\Livewire\Livewire::class))
            <livewire:vitrin-favorites-button :product="$product" :key="'vitrin-favorites-'.$product->id" />
        @else
            <button type="button" class="pfav js-card-favorites"
                    data-product="{{ $product->id }}" data-action="{{ route('front.favorites.store') }}"
                    aria-label="علاقه‌مندی"><svg class="ic ic16"><use href="#i-heart"/></svg></button>
        @endif
        @if($product->isPreOrder())
            <span class="badge b-violet" style="position:absolute;bottom:8px;inset-inline-start:8px">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
        @elseif($extraBadge)
            <span class="badge {{ $badgeClass }}" style="position:absolute;bottom:8px;inset-inline-start:8px">{{ $extraBadge }}</span>
        @endif
    </div>
    <a class="pname" href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a>
    @if($vitRating > 0)
        <div class="prate">
            <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
            {{ vitrin_fa_num(number_format($vitRating, 1)) }}
        </div>
    @endif
    <div class="pfoot">
        @if($vitNewPrice !== null)
            <div class="pprice">
                @if($vitOldPrice && $vitOldPrice > $vitNewPrice)
                    <span class="old">{{ vitrin_fa_num(number_format($vitOldPrice)) }}</span>
                @endif
                <span class="new">{{ vitrin_fa_num(number_format($vitNewPrice)) }} <small>تومان</small></span>
            </div>
        @else
            <div class="pprice"><span class="new" style="font-size:13px">{{ $product->getLowestPrice() }}</span></div>
        @endif
        <a class="padd" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="مشاهده و خرید"><svg class="ic ic18"><use href="#i-cart"/></svg></a>
    </div>
    @if($vitTimerLeft !== null && $vitTimerLeft > 0)
        <div class="timer light mt8" data-countdown="{{ $vitTimerLeft }}" dir="ltr">
            <span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span>
        </div>
    @endif
</div>
