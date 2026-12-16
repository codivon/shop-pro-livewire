{{-- ============================================================
     ناحیهٔ اصلی سبد خرید — مارک‌آپ قالب NEXSU (cart.html)
     • کارت هر گروه فروشنده (مرسوله) با nx-card + cartline های واقعی سبد
     • استپر تعداد واقعی (.nx-qty — PUT فرم سبد با product-{pivotId})
     • حذف واقعی آیتم (DELETE front.cart.destroy)
     • خلاصهٔ سفارش واقعی (منطق قدیمی checkout-sidebar)
     ریشهٔ #cart-main-area برای رندر مجدد AJAX حفظ شده است.
     سلکتورهای JS: .nxc-cartline / .nx-qty / .nxc-remove / #update-cart
============================================================ --}}
<div id="cart-main-area">
    @if(!check_cart_quantity())
        <div class="nxc-alert nxc-alert--warn" role="alert" style="margin-bottom:16px">
            <svg width="16" height="16"><use href="#i-help"/></svg>
            <span>موجودی برخی از محصولات اضافه شده به سبد خرید به اتمام رسیده و یا کمتر از تعداد اضافه شده به سبد خرید است، لطفا سبد خریدتان را ویرایش کنید.</span>
        </div>
    @endif

    @php
        /* ---- گروه‌بندی واقعی آیتم‌ها بر اساس فروشنده (همان منطق MainController::checkout) ---- */
        $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#0ea5e9', '#b45309'];
        $vitGroups = [];
        $vitGroupIndex = 0;

        foreach ($cart->products as $product) {
            $price_to_stock = $product->prices()->find($product->pivot->price_id);
            $vitSellerId = $price_to_stock?->seller_id;
            $vitGroupId = $vitSellerId ? 'seller_' . $vitSellerId : 'store';

            if (! isset($vitGroups[$vitGroupId])) {
                $vitSellerName = option('info_site_title');
                try {
                    if ($vitSellerId && $price_to_stock->seller) {
                        $vitSellerName = $price_to_stock->seller->seller_info->business_name ?? $price_to_stock->seller->name;
                    }
                } catch (\Throwable $vitSellerError) { /* فروشنده حذف شده؛ نام فروشگاه */ }

                $vitGroups[$vitGroupId] = [
                    'name'    => $vitSellerName,
                    'initial' => mb_substr(trim($vitSellerName), 0, 1),
                    'color'   => $vitPalette[$vitGroupIndex++ % count($vitPalette)],
                    'products' => collect(),
                ];
            }

            $vitGroups[$vitGroupId]['products']->push($product);
        }
    @endphp

    {{-- سربرگ: عنوان + بروزرسانی سبد (رفتار قدیمی #update-cart) --}}
    <div class="nxc-page-head">
        <h1 class="nxc-page-title">
            <svg width="24" height="24"><use href="#i-cart"/></svg>
            سبد خرید
            <span class="nx-badge nx-badge--volt">{{ nexus_fa_num($cart->products()->count()) }} کالا</span>
        </h1>
        <button id="update-cart" data-action="{{ route('front.cart') }}" data-redirect="{{ route('front.cart') }}"
            type="button" class="nx-btn nx-btn--ghost nx-btn--sm">
            <svg width="14" height="14"><use href="#i-refresh"/></svg> بروزرسانی سبد خرید
        </button>
    </div>

    <div class="nx-cart-grid">
        <div>
            <form id="cart-update-form" action="{{ route('front.cart') }}" method="POST" class="nxc-groups">
                @method('put')
                @csrf

                @foreach($vitGroups as $vitGroupId => $vitGroup)
                    <section class="nx-card nxc-group">
                        <header class="nxc-group-head">
                            <div class="nxc-group-title">
                                <span class="nxc-avatar" style="background:{{ $vitGroup['color'] }}">{{ $vitGroup['initial'] }}</span>
                                {{ $vitGroup['name'] }}
                            </div>
                            <span class="nxc-group-count">{{ nexus_fa_num($vitGroup['products']->count()) }} کالا</span>
                        </header>

                        <div class="nxc-group-body">
                            @foreach($vitGroup['products'] as $product)
                                @php
                                    $price_to_stock = $product->prices()->find($product->pivot->price_id);
                                    // پیش‌فروش: بدون هشدار کمبود موجودی
                                    $has_stock = $product->pre_order ? ['status' => true] : $price_to_stock->hasStock($product->pivot->quantity);
                                @endphp
                                <article class="nxc-cartline" data-pivot-id="{{ $product->pivot->id }}">
                                    <a href="{{ route('front.products.show', ['product' => $product]) }}" class="nxc-thumb">
                                        <img src="{{ $product->image ? nexus_img($product->image, 160, 160) : asset('empty.svg') }}"
                                            alt="{{ $product->title }}" loading="lazy" decoding="async">
                                    </a>
                                    <div class="nx-cart-info">
                                        <a href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a>
                                        <div class="nx-cart-tags">
                                            @if (!$product->isPhysical())
                                                <span class="nx-badge nx-badge--line"><svg width="12" height="12"><use href="#i-download"/></svg> دانلودی</span>
                                            @elseif ($product->isPreOrder())
                                                <span class="nx-badge nx-badge--amber"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                            @endif
                                            @if ($product->isPhysical())
                                                @foreach ($price_to_stock->get_attributes as $attribute)
                                                    <span class="nx-chip">
                                                        @if ($attribute->group->type == 'color')
                                                            <i class="nx-color-dot" style="background:{{ $attribute->value }};"></i>
                                                            {{ $attribute->group->name }}: {{ $attribute->name }}
                                                        @else
                                                            <svg width="12" height="12" style="color:var(--volt)"><use href="#i-shield"/></svg>
                                                            {{ $attribute->group->name }}: {{ $attribute->name }}
                                                        @endif
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="nx-chip"><svg width="12" height="12" style="color:var(--volt)"><use href="#i-download"/></svg> {{ $price_to_stock->file->title }}</span>
                                            @endif
                                            @if (!$has_stock['status'])
                                                <span class="nx-badge nx-badge--red"><svg width="12" height="12"><use href="#i-help"/></svg> {{ $has_stock['message'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if ($product->isPhysical())
                                        <div class="nx-qty" aria-label="تعداد">
                                            <input type="number" hidden aria-hidden="true" tabindex="-1"
                                                class="cart_quantity count"
                                                min="{{ cart_min($price_to_stock) }}"
                                                max="{{ cart_max($price_to_stock) }}"
                                                name="product-{{ $product->pivot->id }}" step="1"
                                                value="{{ $product->pivot->quantity }}" required>
                                            <button type="button" data-d="-1" aria-label="کاهش تعداد">−</button>
                                            <span class="qv">{{ nexus_fa_num($product->pivot->quantity) }}</span>
                                            <button type="button" data-d="1" aria-label="افزایش تعداد">+</button>
                                        </div>
                                    @endif
                                    <div class="nxc-cart-price">
                                        @php $vitUnit = (float) $price_to_stock->discountPrice(); @endphp
                                        @if($price_to_stock->hasDiscount())
                                            <del class="nxc-old">{{ nexus_fa_num(number_format($price_to_stock->regularPrice() * $product->pivot->quantity)) }}</del>
                                        @endif
                                        <b class="nx-num" data-line-total data-unit="{{ $vitUnit }}">{{ nexus_fa_num(number_format($vitUnit * $product->pivot->quantity)) }} <small class="nxc-unit">تومان</small></b>
                                    </div>
                                    <div class="nxc-cart-acts">
                                        <button type="button" class="nxc-remove"
                                            data-action="{{ route('front.cart.destroy', ['id' => $product->pivot->id]) }}"
                                            aria-label="حذف از سبد خرید">
                                            <svg width="14" height="14"><use href="#i-trash"/></svg> حذف
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </form>

            {{-- فاز ۲۳۵ — کد تخفیف از صفحهٔ سبد خرید حذف شد (درخواست کاربر)؛
                 ثبت کد تخفیف در مرحلهٔ پرداخت (checkout) انجام می‌شود --}}
        </div>

        {{-- خلاصهٔ سفارش — منطق قدیمی checkout-sidebar --}}
        @include('front::carts.partials.checkout-sidebar')
    </div>
</div>
