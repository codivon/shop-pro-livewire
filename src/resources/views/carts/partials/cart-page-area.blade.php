{{-- ============================================================
     ناحیهٔ اصلی سبد خرید — مارک‌آپ قالب ویترین (cart.html)
     • کارت هر گروه فروشنده (مرسوله) + cartline های واقعی سبد
     • استپر تعداد واقعی (PUT فرم سبد با product-{pivotId})
     • حذف واقعی آیتم (DELETE front.cart.destroy)
     • summary-box واقعی (منطق قدیمی checkout-sidebar)
     • کد تخفیف واقعی (POST front.discount.store / DELETE front.discount.destroy)
     ریشهٔ #cart-main-area برای رندر مجدد AJAX حفظ شده است.
============================================================ --}}
<div id="cart-main-area">
    @if(!check_cart_quantity())
        <div class="pay-failbox mb16" role="alert">
            <svg class="ic ic16 shrink0"><use href="#i-info"/></svg>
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

    {{-- نوار عنوان + بروزرسانی سبد (رفتار قدیمی #update-cart) --}}
    <div class="row g10 between mb16">
        <div class="row g10">
            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-cart"/></svg></span>
            <div>
                <h2 class="sec-title fs16">سبد خرید</h2>
                <div class="sec-sub">{{ vitrin_fa_num($cart->products()->count()) }} کالا در سبد شما</div>
            </div>
        </div>
        <button id="update-cart" data-action="{{ route('front.cart') }}" data-redirect="{{ route('front.cart') }}"
            type="button" class="btn btn-ghost btn-sm">
            <svg class="ic ic14"><use href="#i-refresh"/></svg> بروزرسانی سبد خرید
        </button>
    </div>

    <div class="cart-layout">
        <div class="col g16">
            <form id="cart-update-form" action="{{ route('front.cart') }}" method="POST">
                @method('put')
                @csrf

                @foreach($vitGroups as $vitGroupId => $vitGroup)
                    <div class="card r20 ov-h">
                        <div class="row g10 between p16" style="border-bottom:1px solid var(--line)">
                            <div class="row g10">
                                <span class="avatar av-32" style="background:{{ $vitGroup['color'] }}">{{ $vitGroup['initial'] }}</span>
                                <span class="fs13 fw8">{{ $vitGroup['name'] }}</span>
                            </div>
                            <span class="fs11 sub">{{ vitrin_fa_num($vitGroup['products']->count()) }} کالا</span>
                        </div>

                        <div class="col g12 p16">
                            @foreach($vitGroup['products'] as $product)
                                @php
                                    $price_to_stock = $product->prices()->find($product->pivot->price_id);
                                    // پیش‌فروش: بدون هشدار کمبود موجودی
                                    $has_stock = $product->pre_order ? ['status' => true] : $price_to_stock->hasStock($product->pivot->quantity);
                                @endphp
                                <div class="cartline" data-pivot-id="{{ $product->pivot->id }}">
                                    <a href="{{ route('front.products.show', ['product' => $product]) }}">
                                        <img src="{{ $product->image ? asset($product->image) : asset('empty.svg') }}"
                                            alt="{{ $product->title }}" loading="lazy" decoding="async">
                                    </a>
                                    <div class="grow">
                                        <a href="{{ route('front.products.show', ['product' => $product]) }}" class="cn">{{ $product->title }}</a>
                                        @if (!$product->isPhysical())
                                            <span class="badge b-soft-ink mt8"><svg class="ic ic12"><use href="#i-download"/></svg> دانلودی</span>
                                        @elseif ($product->isPreOrder())
                                            <span class="badge b-soft-gold mt8"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                        @endif
                                        <div class="cmeta">
                                            @if ($product->isPhysical())
                                                @foreach ($price_to_stock->get_attributes as $attribute)
                                                    <span>
                                                        @if ($attribute->group->type == 'color')
                                                            <i style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $attribute->value }};"></i>
                                                            {{ $attribute->group->name }}: {{ $attribute->name }}
                                                        @else
                                                            <svg class="ic ic12"><use href="#i-checkc"/></svg>
                                                            {{ $attribute->group->name }}: {{ $attribute->name }}
                                                        @endif
                                                    </span>
                                                @endforeach
                                            @else
                                                <span><svg class="ic ic12"><use href="#i-download"/></svg> {{ $price_to_stock->file->title }}</span>
                                            @endif
                                            @if (!$has_stock['status'])
                                                <span class="x"><svg class="ic ic12"><use href="#i-info"/></svg> {{ $has_stock['message'] }}</span>
                                            @endif
                                        </div>
                                        <div class="cart-actions">
                                            <button type="button" class="remove-card"
                                                data-action="{{ route('front.cart.destroy', ['id' => $product->pivot->id]) }}"
                                                aria-label="حذف از سبد خرید">
                                                <svg class="ic ic14"><use href="#i-trash"/></svg> حذف
                                            </button>
                                        </div>
                                    </div>
                                    <div class="cprice col g8">
                                        @if($price_to_stock->hasDiscount())
                                            <span class="fs11 sub lt">{{ vitrin_fa_num(number_format($price_to_stock->regularPrice() * $product->pivot->quantity)) }}</span>
                                        @endif
                                        <span class="fs15 fw9">{{ vitrin_fa_num(number_format($price_to_stock->discountPrice() * $product->pivot->quantity)) }} <small class="fs10 sub fw7">تومان</small></span>
                                        @if ($product->isPhysical())
                                            <div class="qty">
                                                <input type="number" hidden aria-hidden="true" tabindex="-1"
                                                    class="cart_quantity count"
                                                    min="{{ cart_min($price_to_stock) }}"
                                                    max="{{ cart_max($price_to_stock) }}"
                                                    name="product-{{ $product->pivot->id }}" step="1"
                                                    value="{{ $product->pivot->quantity }}" required>
                                                <button type="button" data-d="1" aria-label="افزایش تعداد"><svg class="ic ic14"><use href="#i-plus"/></svg></button>
                                                <span class="qv">{{ vitrin_fa_num($product->pivot->quantity) }}</span>
                                                <button type="button" data-d="-1" aria-label="کاهش تعداد"><svg class="ic ic14"><use href="#i-minus"/></svg></button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </form>

            {{-- کد تخفیف واقعی (POST front.discount.store) — در صورت داشتن تخفیف، حذف واقعی (DELETE) --}}
            @php $vitCartDiscount = $cart->discount; @endphp
            <div class="card r20 ov-h">
                <div class="co-disc">
                    <span class="dico"><svg class="ic ic20"><use href="#i-percent"/></svg></span>
                    <div class="grow">
                        <b>کد تخفیف یا گیفت‌کارت</b>
                        <p>اگر کد تخفیف دارید، برای اعمال تخفیف وارد کنید</p>
                    </div>
                    @if($vitCartDiscount)
                        <form action="{{ route('front.discount.destroy') }}" method="POST" class="row g8">
                            @method('delete')
                            @csrf
                            <span class="badge b-soft-green"><svg class="ic ic12"><use href="#i-check"/></svg> {{ $vitCartDiscount->code }}</span>
                            <button type="submit" class="btn btn-ghost btn-sm">حذف کد تخفیف</button>
                        </form>
                    @else
                        <form action="{{ route('front.discount.store') }}" method="POST" class="co-disc-form" id="cart-discount-form">
                            @csrf
                            <input class="inp" type="text" name="code" placeholder="مثلاً OPASHOP14" autocomplete="off">
                            <button class="btn btn-red btn-sm" type="submit">اعمال کد</button>
                        </form>
                    @endif
                </div>
                @if($errors->any())
                    <div class="co-disc-msg err" style="border-top:1px solid var(--line)">
                        <svg class="ic ic16"><use href="#i-info"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @else
                    {{-- پیام خطای ای‌جکسی اعمال کد تخفیف --}}
                    <div id="cart-discount-msg" class="co-disc-msg" hidden style="border-top:1px solid var(--line)">
                        <svg class="ic ic16"><use href="#i-info"/></svg>
                        <span></span>
                    </div>
                @endif
            </div>
        </div>

        {{-- خلاصهٔ سفارش — منطق قدیمی checkout-sidebar --}}
        @include('front::carts.partials.checkout-sidebar')
    </div>
</div>
