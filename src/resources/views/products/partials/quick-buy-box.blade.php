{{-- =====================================================================
    کارت «خرید سریع» — بازنویسی با واژگان قالب ویترین (product-3.html)
    ---------------------------------------------------------------------------
    قالب VITRIN کارت اختصاصی «خرید سریع» ندارد؛ ساختار از همان واژگان
    ستون خرید product-3.html ساخته شده است: buybox / brow+bl+bv /
    price-now+lt+v / badge b-red / btn btn-red btn-block / آیکون‌های اسپرایت.
    منطق قدیمی ۱۰۰٪ حفظ شده.
    هوک‌های JS:
      • show.blade.php (fetchPrices پس از AJAX تعویض تنوع):
          doc.querySelector('.js-mini-buy-box .qbm-value') → نام فروشندهٔ
          تنوع جدید (اولین .qbm-value در سند باید «فروشنده» باشد) و با
          .js-vit-seller صفحه جایگزین می‌شود. ← حیاتی، نباید بشکند.
      • هوک‌های قدیمی حفظ‌شده: js-mini-variant-label / js-mini-stock /
        js-mini-old-price / js-mini-discount / js-mini-price /
        .btn-add-to-cart.add-to-cart[data-price_id][data-action][data-product]
    بوت‌استرپ قدیمی حذف شد: fw-bold→fw8 ، text-success→green ، text-danger→red ،
    d-none→hidden.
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

    <div class="js-mini-buy-box quick-buy-box buybox">
        {{-- سربرگ — آیکون برق قالب (sec-ico soft-red + i-zap) --}}
        <div class="row g10 quick-buy-head">
            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-zap"/></svg></span>
            <div class="grow">
                <div class="fs14 fw9">خرید سریع</div>
                <div class="fs11 sub">ثبت سفارش در چند ثانیه</div>
            </div>
        </div>

        {{-- محصول انتخابی --}}
        <div class="row g10 quick-buy-product">
            {{-- فاز ۲۸۵ — نسخهٔ پاسخگو ۱۴۰×۱۴۰ cover (جعبهٔ ۵۶px + رتینا) --}}
            <img src="{{ $product->image ? vitrin_img($product->image, 140, 140, true) : asset('/no-image-product.svg') }}"
                 width="140" height="140"
                 alt="{{ $product->title }}" loading="lazy" decoding="async"
                 style="width:56px;height:56px;border-radius:12px;object-fit:cover">
            <div class="grow quick-buy-product-info">
                <a href="{{ route('front.products.show', ['product' => $product]) }}" class="quick-buy-title fs12 fw8">
                    {{ $product->title }}
                </a>
                <span class="quick-buy-variant js-mini-variant-label fs11 sub mt4" title="تنوع انتخاب‌شده">
                    {{ $quickBuyAttrs->implode(' ، ') ?: 'تنوع پیش‌فرض' }}
                </span>
            </div>
        </div>

        {{-- فروشنده / عملکرد / موجودی — ردیف‌های brow قالب؛
             اولین .qbm-value باید «فروشنده» بماند (قرارداد show.blade.php) --}}
        <div class="quick-buy-meta">
            <div class="brow">
                <span class="bl qbm-label"><svg class="ic ic14"><use href="#i-store"/></svg> فروشنده:</span>
                {{-- فاز ۲۵۹ — مارکر نوع فروشنده (سایت/فروشندهٔ خارجی) + لینک فروشگاه
                     برای همگام‌سازی ردیف «ارسال» و لینک فروشندهٔ باکس خرید پس از تعویض تنوع؛
                     قرارداد: اولین .qbm-value باید «فروشنده» بماند --}}
                <span class="bv qbm-value fw8"
                      data-vit-is-seller="{{ $selected_price->seller ? 'seller' : 'site' }}"
                      data-vit-seller-url="{{ $selected_price->seller ? route('front.showSellerStore', $selected_price->seller) : route('front.index') }}">
                    {{ $quickBuySeller ?: option('info_site_title', 'او پی شاپ') }}
                </span>
            </div>
            <div class="brow">
                <span class="bl qbm-label"><svg class="ic ic14 gold"><use href="#i-trend"/></svg> عملکرد:</span>
                <span class="bv qbm-value green fw8">عالی</span>
            </div>
            <div class="brow">
                <span class="bl qbm-label"><svg class="ic ic14"><use href="#i-package"/></svg> موجودی:</span>
                <span class="bv qbm-value js-mini-stock {{ $selected_price->stock > 0 ? 'green' : 'red' }}">
                    {{ $selected_price->stock > 0 ? 'موجود در انبار' : 'ناموجود' }}
                </span>
            </div>
        </div>

        {{-- قیمت — price-now قالب ویترین با تخفیف (lt + badge b-red)؛
             هوک‌های قدیمی js-mini-old-price / js-mini-discount / js-mini-price حفظ شده --}}
        <div class="price-now wrap-f quick-buy-price">
            @if ($selected_price->hasDiscount())
                <span class="lt fs12 sub js-mini-old-price quick-buy-old">{{ vitrin_fa_num(number_format($selected_price->regularPrice())) }}</span>
                <span class="badge b-red js-mini-discount quick-buy-discount">٪{{ vitrin_fa_num($selected_price->discount()) }}</span>
            @else
                <span class="lt fs12 sub js-mini-old-price quick-buy-old" hidden></span>
                <span class="badge b-red js-mini-discount quick-buy-discount" hidden></span>
            @endif
            <span class="v quick-buy-new"><span class="js-mini-price">{{ vitrin_fa_num(number_format($selected_price->salePrice())) }}</span></span>
            <small>تومان</small>
        </div>

        <div class="quick-buy-action">
            {{-- کنترل تعداد از خرید سریع حذف شد (نیاز محصول)؛
                 تعداد همیشه ۱ در نظر گرفته می‌شود (show.blade.php) --}}
            <button type="button"
                    class="btn btn-red btn-block btn-add-to-cart add-to-cart"
                    data-price_id="{{ $selected_price->id }}"
                    data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                    data-product="{{ $product->slug }}">
                <svg class="ic ic16"><use href="#i-basket"/></svg>
                افزودن به سبد
            </button>
        </div>
    </div>
@endif
