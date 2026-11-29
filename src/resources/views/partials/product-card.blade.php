{{-- کارت محصول سانیار (product-box) — قابل استفاده در اسلایدرها و گریدها --}}
{{-- پارامترها: $product، $withTimer (شمارنده ویژه)، $hoverBtns --}}
@php
    $withTimer = $withTimer ?? false;
    $hoverBtns = $hoverBtns ?? false;
@endphp
<div class="product-box">
{{-- کانتینر .product-timer همیشه رندر می‌شود (حتی خالی) تا
     ارتفاع ردیف نشان تخفیف/دکمه‌ها در همهٔ کارت‌ها یکسان بماند و کارتِ
     تخفیف‌دار از بقیه بزرگ‌تر نشود (استایل min-height در style.css) --}}
<div class="product-timer">
    @if($product->getLowestDiscount())
        {{-- فاز ۲۱۹ — نشان تخفیف قرمز جمع‌وجور مثل نمونهٔ دیجی‌کالا (٪۷) --}}
        <div class="timer-label">
            <span>{{ $product->discount }}٪</span>
        </div>
    @endif

    @if($withTimer && $product->isSpecial() && $product->special_end_date)
        <div class="timer">
            <div class='countdown' data-date="{{ $product->special_end_date->format('Y-m-d') }}" data-time="{{ $product->special_end_date->format('H:i') }}"></div>
        </div>
    @endif

    @if($hoverBtns)
        <div class="product-header-btn">
            {{-- فاز ۲۰۱ — قلب علاقه‌مندی روی کارت‌ها دیگر «لینک به پنل» نیست؛
                 کلیک = افزودن/حذف واقعی (کامپوننت لایووایر، هم‌قرارداد با تک‌صفحه).
                 فال‌بک: بدون Livewire، دکمهٔ AJAX کلاسیک (#add-to-favorites در show.js). --}}
            @if (class_exists(\Livewire\Livewire::class))
                <livewire:saniar-favorites-button :product="$product" :key="'saniar-favorites-'.$product->id" />
            @else
                {{-- فال‌بک بدون Livewire — هندلر: main.js (.js-card-favorites) --}}
                <button type="button" class="js-card-favorites bg-transparent border-0 p-0"
                        data-product="{{ $product->id }}" data-action="{{ route('front.favorites.store') }}"
                        aria-label="افزودن به علاقه‌مندی">
                    <i class="bi bi-heart"></i>
                </button>
            @endif
            <a href="{{ route('front.products.show', ['product' => $product]) }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="مشاهده"><i class="bi bi-eye"></i></a>
        </div>
    @endif
</div>

    <div class="product-image">
        {{-- تصویر و عنوان کارت به صفحهٔ محصول لینک شدند --}}
        <a href="{{ route('front.products.show', ['product' => $product]) }}" class="product-image-link d-block" aria-label="{{ $product->title }}">
            <img loading="lazy" decoding="async" src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                 alt="{{ $product->image_alt ?: $product->title }}" class="img-fluid">
        </a>
    </div>

    <div class="product-title">
        <a href="{{ route('front.products.show', ['product' => $product]) }}" class="product-title-link d-block text-decoration-none">
            <div class="title">
                <p class="text-overflow-1">{{ $product->title }}</p>
                <span class="text-muted text-overflow-1">{{ $product->category->title ?? '' }}</span>
            </div>
        </a>
    </div>

    <div class="product-action">
        <div class="price">
            @if($product->isPreOrder())
                <span class="badge rounded-pill mb-1 pre-order-badge">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
            @endif
            <p class="new-price">{{ $product->getLowestPrice() }}</p>
            @if($product->getLowestDiscount())
                <p class="old-price">{{ $product->getLowestDiscount() }}</p>
            @endif
        </div>
        {{-- فاز ۲۱۹ — امتیاز ستاره‌دار؛ فقط در حالت لیستی موبایل دیده می‌شود.
             نکته: در این فایل بلوک @php وجود دارد، پس از دستور @php درون‌خطی
             (ترکیب ممنوع طبق تجربهٔ storePhpBlocks لاراول) استفاده نشده است. --}}
        @if((float) ($product->rating ?? 0) > 0)
            <div class="snr-card-rate" aria-label="امتیاز {{ $product->rating }} از ۵">
                <span class="snr-card-rate-num">{{ $product->rating }}</span>
                <i class="bi bi-star-fill" aria-hidden="true"></i>
            </div>
        @endif
        <div class="link">
            <a href="{{ route('front.products.show', ['product' => $product]) }}" class="btn border-0 rounded-3 main-color-one-bg">
                <i class="bi bi-basket text-white"></i>
                <span class="text-white">خرید محصول</span>
            </a>
        </div>
    </div>
</div>
