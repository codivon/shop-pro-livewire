{{-- ============================================================
     سایدبار «سفارش شما» — مارک‌آپ قالب NEXSU (.nx-card + .nx-fact-row در cart.html/checkout.html)
     • منطق قدیمی کامل حفظ شده: subtotal/totalDiscount/هزینه ارسال تفکیکی/
       جمع نهایی و هوک‌های پکیج CreditPay
     • متغیر $cart از کامپوزر تم (ThemeServiceProvider → front::carts.partials.checkout-sidebar)
       و متغیرهای ای‌جکسی از MainController::getPrices
       (subtotal / discount / totalShippingCost / sellerShippingCosts / finalPrice)
     • ریشهٔ #checkout-sidebar برای رندر مجدد AJAX (PUT سبد و checkout-prices)
     • دکمهٔ پایانی: در صفحهٔ سبد لینک به چک‌اوت؛ در صفحهٔ چک‌اوت submit واقعی
       فرم #checkout-form (اکتشن قدیمی POST front.orders.store با @csrf)
============================================================ --}}
<div id="checkout-sidebar">
    <div class="nx-card nx-card-pad nxc-summary">
        <b class="nxc-summary-title"><svg width="17" height="17" style="color:var(--volt)"><use href="#i-basket"/></svg> سفارش شما</b>

        <div class="nxc-summary-rows">
            <div class="nx-fact-row"><span class="text-2">مبلغ کل ({{ nexus_fa_num($cart->quantity) }} کالا)</span><b class="nx-num">{{ nexus_fa_num(number_format($subtotal ?? $cart->priceWithoutDiscount())) }} <small class="nxc-unit">تومان</small></b></div>

            @if(($discount ?? $cart->totalDiscount()) > 0)
                <div class="nx-fact-row"><span class="text-2">تخفیف:</span><b class="nx-num" style="color:var(--magenta)">{{ nexus_fa_num(number_format($discount ?? $cart->totalDiscount())) }} تومان</b></div>
            @endif

            {{-- هزینه ارسال تفکیک شده --}}
            @if(isset($sellerShippingCosts) && count($sellerShippingCosts) > 0)
                @foreach($sellerShippingCosts as $sellerName => $cost)
                    @if($cost > 0)
                        <div class="nx-fact-row"><span class="text-2" style="font-size:11.5px">هزینه ارسال {{ $sellerName }}</span><b class="nx-num" style="font-size:12px">{{ nexus_fa_num(number_format($cost)) }} تومان</b></div>
                    @endif
                @endforeach
                <div class="nx-fact-row"><span class="text-2">جمع هزینه ارسال</span><b class="nx-num">{{ nexus_fa_num(number_format($totalShippingCost ?? 0)) }} تومان</b></div>
            @elseif(isset($totalShippingCost) && $totalShippingCost > 0)
                <div class="nx-fact-row"><span class="text-2">هزینه ارسال</span><b class="nx-num">{{ nexus_fa_num(number_format($totalShippingCost)) }} تومان</b></div>
            @endif
        </div>

        {{-- Hook برای نمایش اطلاعات اقساط در sidebar : پکیج ادغامی CreditPay جایگزین پکیج قدیمی اقساطی شد --}}
        @if(function_exists('module_is_active') && module_is_active('CreditPay'))
            @include('credit-pay::front.installment_sidebar_hook')
        @endif

        @if(function_exists('module_is_active') && module_is_active('CreditPay'))
            @include('credit-pay::front.sidebar_hook')
        @endif

        <div class="nxc-summary-total">
            <span>مبلغ قابل پرداخت</span>
            <span class="nx-num" id="final-price" data-value="{{ $finalPrice ?? $cart->finalPrice() }}">{{ nexus_fa_num(number_format($finalPrice ?? $cart->finalPrice())) }} <small class="nxc-unit">تومان</small></span>
        </div>

        <div class="text-muted" style="font-size:10.5px;text-align:center;margin-top:6px">قابلیت پرداخت اقساطی برای این سفارش فعال است</div>

        @if(request()->routeIs('front.checkout'))
            {{-- صفحهٔ چک‌اوت: submit واقعی فرم سفارش (فرم بیرون از این پارشیال است؛ اتصال با اتریبیوت form) --}}
            <button type="submit" form="checkout-form" id="checkout-link"
                class="nx-btn nx-btn--primary nx-btn--lg nx-btn--block nxc-submit" style="margin-top:16px">
                <span class="when-state"><svg width="15" height="15"><use href="#i-clock"/></svg> انتخاب روش ارسال</span>
                <span class="ready-state"><svg width="17" height="17"><use href="#i-check"/></svg> ثبت سفارش</span>
            </button>
        @else
            {{-- صفحهٔ سبد: ادامهٔ فرایند خرید به چک‌اوت --}}
            <a href="{{ route('front.checkout') }}" id="checkout-link" class="nx-btn nx-btn--primary nx-btn--lg nx-btn--block" style="margin-top:16px">
                <svg width="17" height="17"><use href="#i-zap"/></svg> تأیید و تکمیل سفارش
            </a>
        @endif

        <div class="flex aic text-muted" style="font-size:10.5px;margin-top:10px;justify-content:center;gap:6px">
            <svg width="13" height="13" style="color:var(--green)"><use href="#i-shield"/></svg> پرداخت شما در درگاه امن انجام می‌شود
        </div>

        <div class="nxc-summary-note" style="border-top:1px solid var(--line);padding-top:14px">
            <svg width="14" height="14"><use href="#i-help"/></svg>
            <span>کالاهای موجود در سبد شما ثبت و رزرو نشده‌اند، برای ثبت سفارش مراحل بعدی را تکمیل کنید.</span>
        </div>
    </div>
</div>
