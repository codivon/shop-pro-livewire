{{-- ============================================================
     NexusTheme — بلوک فشردهٔ محصول (نسخهٔ قدیمی owl-item عیناً
     حفظ شده بود؛ حالا با کارت فشردهٔ NEXSU رندر می‌شود)
     استفاده‌کنندگان: ویجت‌های محصول (w-products و مشابه)
     ============================================================ --}}
@php
    $nxBlockImage = $product->image ? nexus_img($product->image, 320, 320) : asset('/no-image-product.svg');
    $nxBlockPrice = $product->getLowestPrice(true);
    $nxBlockOld = $product->getLowestDiscount(true);
@endphp
<div class="nx-item">
    <a href="{{ route('front.products.show', ['product' => $product]) }}" class="image-data-src" aria-label="{{ $product->title }}">
        <img loading="lazy" decoding="async" width="320" height="320"
             src="{{ $nxBlockImage }}" data-src="{{ $nxBlockImage }}"
             alt="{{ $product->image_alt ?: $product->title }}">
    </a>
    <h2 class="post-title">
        <a href="{{ route('front.products.show', ['product' => $product]) }}">
            {{ $product->title }}
        </a>
    </h2>
    <div class="price">
        {{-- نشان پیش‌فروش --}}
        @if($product->isPreOrder())
            <span class="nx-badge nx-badge--cyan">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
        @endif
        @if($nxBlockOld && $nxBlockOld > $nxBlockPrice)
            <del><span>{{ nexus_fa_num(number_format($nxBlockOld)) }}</span></del>
        @endif
        <ins><span>{{ $nxBlockPrice !== null ? nexus_fa_num(number_format($nxBlockPrice)) : nexus_fa_num($product->getLowestPrice()) }}</span></ins>
    </div>
</div>
