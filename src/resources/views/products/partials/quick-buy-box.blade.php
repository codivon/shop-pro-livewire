{{-- =====================================================================
    کارت «خرید سریع» — زبان طراحی NEXSU
    ---------------------------------------------------------------------------
    ساختار از واژگان باکس خرید NEXSU (nx-card / nx-buy-row / nx-price) ساخته
    شده است. منطق قدیمی ۱۰۰٪ حفظ شده.
    هوک‌های JS:
      • show.blade.php (fetchPrices پس از AJAX تعویض تنوع):
          doc.querySelector('.js-mini-buy-box .qbm-value') → نام فروشندهٔ
          تنوع جدید (اولین .qbm-value در سند باید «فروشنده» باشد) و با
          .js-vit-seller صفحه جایگزین می‌شود. ← حیاتی، نباید بشکند.
      • هوک‌های قدیمی حفظ‌شده: js-mini-variant-label / js-mini-stock /
        js-mini-old-price / js-mini-discount / js-mini-price /
        .btn-add-to-cart.add-to-cart[data-price_id][data-action][data-product]
    ===================================================================== --}}
@if ($product->addableToCart() && $selected_price)
    @php
        $quickBuySeller = $selected_price->seller?->seller_info?->business_name;
        $quickBuyAttrs = collect();
        try {
            $quickBuyAttrs = $selected_price->get_attributes()->pluck('name')->filter()->values();
        } catch (\Throwable $quickBuyException) {
            $quickBuyAttrs = collect();
        }
    @endphp

    <div class="js-mini-buy-box nx-card nx-card-pad">
        {{-- سربرگ — آیکون برق --}}
        <div class="flex aic g10">
            <span style="width:40px;height:40px;border-radius:12px;background:var(--volt-dim);color:var(--volt);display:grid;place-items:center;flex-shrink:0"><svg width="18" height="18"><use href="#i-zap"/></svg></span>
            <div class="nx-grow">
                <b style="font-size:14px;font-weight:900;display:block">خرید سریع</b>
                <span class="nx-note">ثبت سفارش در چند ثانیه</span>
            </div>
        </div>

        {{-- محصول انتخابی --}}
        <div class="flex aic g10" style="margin-top:12px">
            {{-- نسخهٔ پاسخگو ۱۴۰×۱۴۰ cover (جعبهٔ ۵۶px + رتینا) --}}
            <img src="{{ $product->image ? nexus_img($product->image, 140, 140, true) : asset('/no-image-product.svg') }}"
                 width="140" height="140"
                 alt="{{ $product->title }}" loading="lazy" decoding="async"
                 style="width:56px;height:56px;border-radius:12px;object-fit:cover">
            <div class="nx-grow">
                <a href="{{ route('front.products.show', ['product' => $product]) }}" class="nx-seller-name" style="display:block">
                    {{ $product->title }}
                </a>
                <span class="nx-note js-mini-variant-label mt4" style="display:block" title="تنوع انتخاب‌شده">
                    {{ $quickBuyAttrs->implode(' ، ') ?: 'تنوع پیش‌فرض' }}
                </span>
            </div>
        </div>

        {{-- فروشنده / عملکرد / موجودی — ردیف‌های nx-buy-row؛
             اولین .qbm-value باید «فروشنده» بماند (قرارداد show.blade.php) --}}
        <div class="quick-buy-meta" style="margin-top:12px">
            <div class="nx-buy-row">
                <span class="nx-bl qbm-label"><svg width="14" height="14"><use href="#i-store"/></svg> فروشنده:</span>
                {{-- مارکر نوع فروشنده (سایت/فروشندهٔ خارجی) + لینک فروشگاه
                     برای همگام‌سازی ردیف «ارسال» و لینک فروشندهٔ باکس خرید پس از تعویض تنوع؛
                     قرارداد: اولین .qbm-value باید «فروشنده» بماند --}}
                <span class="nx-bv qbm-value"
                      data-vit-is-seller="{{ $selected_price->seller ? 'seller' : 'site' }}"
                      data-vit-seller-url="{{ $selected_price->seller ? route('front.showSellerStore', $selected_price->seller) : route('front.index') }}">
                    {{ $quickBuySeller ?: option('info_site_title', 'او پی شاپ') }}
                </span>
            </div>
            <div class="nx-buy-row">
                <span class="nx-bl qbm-label"><svg width="14" height="14"><use href="#i-trend"/></svg> عملکرد:</span>
                <span class="nx-bv qbm-value nx-t-green">عالی</span>
            </div>
            <div class="nx-buy-row">
                <span class="nx-bl qbm-label"><svg width="14" height="14"><use href="#i-package"/></svg> موجودی:</span>
                <span class="nx-bv qbm-value js-mini-stock {{ $selected_price->stock > 0 ? 'nx-t-green' : 'nx-t-red' }}">
                    {{ $selected_price->stock > 0 ? 'موجود در انبار' : 'ناموجود' }}
                </span>
            </div>
        </div>

        {{-- قیمت — هوک‌های قدیمی js-mini-old-price / js-mini-discount / js-mini-price حفظ شده --}}
        <div class="nx-price-row quick-buy-price">
            @if ($selected_price->hasDiscount())
                <div class="nx-price nx-price--special">
                    <del class="nx-num js-mini-old-price quick-buy-old">{{ nexus_fa_num(number_format($selected_price->regularPrice())) }}</del>
                    <b class="nx-num quick-buy-new"><span class="js-mini-price">{{ nexus_fa_num(number_format($selected_price->salePrice())) }}</span><small>تومان</small></b>
                </div>
                <span class="nx-badge nx-badge--magenta js-mini-discount quick-buy-discount">٪{{ nexus_fa_num($selected_price->discount()) }}</span>
            @else
                <div class="nx-price">
                    <b class="nx-num quick-buy-new"><span class="js-mini-price">{{ nexus_fa_num(number_format($selected_price->salePrice())) }}</span><small>تومان</small></b>
                </div>
                <span class="nx-badge nx-badge--magenta js-mini-discount quick-buy-discount" hidden></span>
            @endif
        </div>

        <div class="quick-buy-action">
            {{-- کنترل تعداد از خرید سریع حذف شد (نیاز محصول)؛
                 تعداد همیشه ۱ در نظر گرفته می‌شود (show.blade.php) --}}
            <button type="button"
                    class="nx-btn nx-btn--primary nx-btn--block add-to-cart"
                    data-price_id="{{ $selected_price->id }}"
                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                    data-product="{{ $product->slug }}">
                <svg width="16" height="16"><use href="#i-basket"/></svg>
                افزودن به سبد
            </button>
        </div>
    </div>
@endif
