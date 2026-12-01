{{-- ============================================================
     سبد خرید خالی — مارک‌آپ قالب ویترین (empty-state کارت cart.html)
     ریشهٔ #cart-main-area برای رندر مجدد AJAX (پاسخ حذف آخرین آیتم) حفظ شده است.
============================================================ --}}
<div id="cart-main-area">
    <div class="card r20 empty-state" style="padding:36px 24px">
        <div class="eico"><svg class="ic ic32"><use href="#i-cart"/></svg></div>
        <div class="fs14 fw8 mt8">سبد خرید شما خالی است!</div>
        <p class="fs12 sub mt8">می‌توانید برای مشاهده محصولات بیشتر به صفحه اصلی بروید.</p>
        <a href="{{ route('front.index') }}" class="btn btn-red btn-sm mt16">
            <svg class="ic ic16"><use href="#i-home"/></svg> بازگشت به فروشگاه
        </a>
    </div>
</div>
