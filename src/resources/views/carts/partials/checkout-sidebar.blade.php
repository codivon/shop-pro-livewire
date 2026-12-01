{{-- ============================================================
     سایدبار «سفارش شما» — مارک‌آپ قالب ویترین (.summary-box / .srow در checkout.html)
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
    <div class="summary-box">
        <div class="fs13 fw9 mb10 row g8"><span class="sec-ico soft-red"><svg class="ic ic16"><use href="#i-basket"/></svg></span> سفارش شما</div>

        <div class="srow"><span class="k">مبلغ کل ({{ vitrin_fa_num($cart->quantity) }} کالا)</span><span class="v">{{ vitrin_fa_num(number_format($subtotal ?? $cart->priceWithoutDiscount())) }} <small class="fs10 sub fw7">تومان</small></span></div>

        @if(($discount ?? $cart->totalDiscount()) > 0)
            <div class="srow"><span class="k">تخفیف:</span><span class="v green">{{ vitrin_fa_num(number_format($discount ?? $cart->totalDiscount())) }} تومان</span></div>
        @endif

        {{-- هزینه ارسال تفکیک شده --}}
        @if(isset($sellerShippingCosts) && count($sellerShippingCosts) > 0)
            @foreach($sellerShippingCosts as $sellerName => $cost)
                @if($cost > 0)
                    <div class="srow"><span class="k fs11">هزینه ارسال {{ $sellerName }}</span><span class="v fs11">{{ vitrin_fa_num(number_format($cost)) }} تومان</span></div>
                @endif
            @endforeach
            <div class="srow"><span class="k">جمع هزینه ارسال</span><span class="v">{{ vitrin_fa_num(number_format($totalShippingCost ?? 0)) }} تومان</span></div>
        @elseif(isset($totalShippingCost) && $totalShippingCost > 0)
            <div class="srow"><span class="k">هزینه ارسال</span><span class="v">{{ vitrin_fa_num(number_format($totalShippingCost)) }} تومان</span></div>
        @endif

        {{-- Hook برای نمایش اطلاعات اقساط در sidebar : پکیج ادغامی CreditPay جایگزین پکیج قدیمی اقساطی شد --}}
        @if(function_exists('module_is_active') && module_is_active('CreditPay'))
            @include('credit-pay::front.installment_sidebar_hook')
        @endif

        @if(function_exists('module_is_active') && module_is_active('CreditPay'))
            @include('credit-pay::front.sidebar_hook')
        @endif

        <div class="srow total"><span class="k">مبلغ قابل پرداخت</span><span class="v" id="final-price" data-value="{{ $finalPrice ?? $cart->finalPrice() }}">{{ vitrin_fa_num(number_format($finalPrice ?? $cart->finalPrice())) }} <small class="fs10 fw7">تومان</small></span></div>

        <div class="fs10 sub mt4 tc">قابلیت پرداخت اقساطی برای این سفارش فعال است</div>

        @if(request()->routeIs('front.checkout'))
            {{-- صفحهٔ چک‌اوت: submit واقعی فرم سفارش (فرم بیرون از این پارشیال است؛ اتصال با اتریبیوت form) --}}
            <button type="submit" form="checkout-form" id="checkout-link"
                class="btn co-submit btn-block btn-lg mt16">
                <span class="when-state"><svg class="ic ic16"><use href="#i-clock"/></svg> انتخاب روش ارسال</span>
                <span class="ready-state"><svg class="ic ic18"><use href="#i-check"/></svg> ثبت سفارش</span>
            </button>
        @else
            {{-- صفحهٔ سبد: ادامهٔ فرایند خرید به چک‌اوت --}}
            <a href="{{ route('front.checkout') }}" id="checkout-link" class="btn btn-red btn-block btn-lg mt16">
                <svg class="ic ic18"><use href="#i-check"/></svg> تأیید و تکمیل سفارش
            </a>
        @endif

        <div class="fs10 sub mt10 tc row g6" style="justify-content:center"><svg class="ic ic12 green"><use href="#i-shield"/></svg> پرداخت شما در درگاه امن انجام می‌شود</div>

        <hr class="divider mt14 mb14">

        <div class="checkout-summary-content row g8 fs11 sub" style="align-items:flex-start">
            <svg class="ic ic14 shrink0 orange"><use href="#i-info"/></svg>
            <span>کالاهای موجود در سبد شما ثبت و رزرو نشده‌اند، برای ثبت سفارش مراحل بعدی را تکمیل کنید.</span>
        </div>
    </div>
</div>
