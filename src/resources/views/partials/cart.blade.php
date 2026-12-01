{{-- ============================================================
     VITRIN Theme — سبد خرید کشویی (mini cart) — پاسخ AJAX سبد
     ------------------------------------------------------------
     کنترلر CartController::store این ویو را در کلید «cart» پاسخ
     JSON رندر می‌کند؛ همهٔ هوک‌های JS عیناً حفظ شده‌اند:
       data-cart-count • js-mini-cart-item • js-mini-cart-link
       js-mini-cart-remove[data-action] • js-mini-counter
       js-mini-qty-btn[data-dir] • js-mini-qty[data-min][data-max]
       js-mini-qty-label • js-mini-item-price • js-mini-item-old
     مارک‌آپ با کلاس‌های قالب ویترین (کارت آیتم سبد خرید cart.html)
     ============================================================ --}}
@php
    $render_cart = $cart ?? get_cart();
    $cart_count = $render_cart ? $render_cart->products()->count() : 0;
@endphp
<div class="vit-minicart" id="offcanvasCart" data-cart-count="{{ $cart_count }}"
     style="position:fixed;inset-block:0;inset-inline-start:auto;inset-inline-end:0;z-index:1000;width:min(360px,92vw);background:var(--bg,#fff);box-shadow:-8px 0 40px rgba(0,0,0,.14);display:flex;flex-direction:column;transform:translateX(105%);">

    <div class="vit-minicart-head" style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid rgba(0,0,0,.08)">
        <div class="t1" style="font-weight:800;display:flex;align-items:center;gap:8px">
            <svg class="ic ic20 red"><use href="#i-cart"/></svg>
            سبد خرید
            @if($cart_count)
                <span class="cnt b-red" style="background:var(--red);color:#fff;border-radius:99px;padding:1px 10px;font-size:12px">{{ vitrin_fa_num($cart_count) }}</span>
            @endif
        </div>
        <a href="{{ route('front.cart') }}" class="sec-more" style="font-size:13px">مشاهدهٔ سبد</a>
    </div>

    <div class="cart-canvases vit-minicart-body" style="flex:1;overflow-y:auto;padding:12px 16px;display:flex;flex-direction:column;gap:12px">
        @if($render_cart && $cart_count)
            @foreach ($render_cart->products as $product)
                @php
                    $cart_product_price = $product->prices()->find($product->pivot->price_id);
                @endphp
                <div class="item card-v p12 js-mini-cart-item" data-pivot="{{ $product->pivot->id }}"
                    data-qty="{{ $product->pivot->quantity }}"
                    style="display:flex;gap:12px;align-items:stretch">
                    {{-- تصویر و عنوان به صفحهٔ محصول لینک می‌شوند؛ حذف و تعداد ای‌جکسی‌اند --}}
                    <a href="{{ route('front.products.show', ['product' => $product]) }}"
                        class="js-mini-cart-link" title="{{ $product->title }}"
                        style="flex:0 0 84px;display:block;border-radius:10px;overflow:hidden;background:var(--canvas,#f7f6f9)">
                        <img src="{{ $product->image ? asset($product->image) : asset('no-image-product.svg') }}"
                             alt="{{ $product->title }}" loading="lazy" decoding="async"
                             style="width:100%;height:84px;object-fit:contain">
                    </a>
                    <div style="flex:1;min-width:0;display:flex;flex-direction:column;gap:6px">
                        <a href="{{ route('front.products.show', ['product' => $product]) }}"
                            class="js-mini-cart-link pname" style="font-weight:700;font-size:13px;line-height:1.7;color:inherit;text-decoration:none;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
                            {{ $product->title }}
                        </a>
                        <div class="pmeta js-mini-qty-label" style="font-size:12px;opacity:.7">{{ vitrin_fa_num($product->pivot->quantity) }} عدد</div>
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:auto">
                            <div style="text-align:start">
                                @if($cart_product_price->hasDiscount())
                                    <div class="pprice old js-mini-item-old" style="font-size:12px;text-decoration:line-through;opacity:.55">{{ vitrin_fa_num(number_format($cart_product_price->regularPrice() * $product->pivot->quantity)) }} <small>تومان</small></div>
                                @endif
                                <div class="pprice new js-mini-item-price" style="font-weight:800;color:var(--ink,#17141c)">{{ vitrin_fa_num(number_format($cart_product_price->salePrice() * $product->pivot->quantity)) }} <small>تومان</small></div>
                            </div>
                            <div class="counter js-mini-counter" style="display:flex;align-items:center;gap:4px">
                                <button type="button"
                                    class="js-mini-cart-remove" data-action="{{ route('front.cart.destroy', $product->pivot->id) }}"
                                    aria-label="حذف از سبد خرید"
                                    style="border:0;background:var(--canvas,#f7f6f9);border-radius:8px;width:28px;height:28px;cursor:pointer">
                                    <svg class="ic ic14 red"><use href="#i-x"/></svg>
                                </button>
                                <button type="button"
                                    class="js-mini-qty-btn" data-dir="down" aria-label="کاهش تعداد"
                                    style="border:0;background:var(--canvas,#f7f6f9);border-radius:8px;width:26px;height:26px;cursor:pointer">−</button>
                                <input type="text" name="count" class="js-mini-qty"
                                    value="{{ $product->pivot->quantity }}" readonly
                                    data-min="{{ max(1, (int) cart_min($cart_product_price)) }}"
                                    data-max="{{ max(1, (int) cart_max($cart_product_price)) }}"
                                    style="width:34px;height:26px;border:1px solid rgba(0,0,0,.1);border-radius:8px;text-align:center;font-size:13px;background:transparent;color:inherit">
                                <button type="button"
                                    class="js-mini-qty-btn" data-dir="up" aria-label="افزایش تعداد"
                                    style="border:0;background:var(--canvas,#f7f6f9);border-radius:8px;width:26px;height:26px;cursor:pointer">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if(isset($render_cart))
                <div class="item card-v p12" style="display:flex;flex-direction:column;gap:8px">
                    @php
                        $vit_total = 0;
                        foreach ($render_cart->products as $vit_p) {
                            $vit_price = $vit_p->prices()->find($vit_p->pivot->price_id);
                            if ($vit_price) {
                                $vit_total += $vit_price->salePrice() * $vit_p->pivot->quantity;
                            }
                        }
                    @endphp
                    <div style="display:flex;justify-content:space-between;font-size:13px;opacity:.75">
                        <span>مبلغ قابل پرداخت</span>
                        <span class="fw8">{{ vitrin_fa_num(number_format($vit_total)) }} تومان</span>
                    </div>
                    <a href="{{ route('front.cart') }}" class="btn btn-red btn-block" style="text-decoration:none;justify-content:center">ادامهٔ خرید</a>
                </div>
            @endif
        @else
            <div class="ot-empty" style="display:flex;flex-direction:column;align-items:center;gap:10px;padding:36px 8px;text-align:center">
                <svg class="ic ic44" style="width:44px;height:44px;opacity:.35"><use href="#i-cart"/></svg>
                <div class="t1" style="font-weight:800">سبد خرید شما خالی است</div>
                <a href="{{ route('front.products.index') }}" class="btn btn-red" style="text-decoration:none;justify-content:center;margin-top:4px">شروع خرید</a>
            </div>
        @endif
    </div>
</div>
