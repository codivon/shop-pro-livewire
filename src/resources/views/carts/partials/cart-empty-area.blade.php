{{-- ============================================================
     سبد خرید خالی — مارک‌آپ قالب NEXSU (empty-state کارت cart.html)
     ریشهٔ #cart-main-area برای رندر مجدد AJAX (پاسخ حذف آخرین آیتم) حفظ شده است.
============================================================ --}}
<div id="cart-main-area">
    <div class="nx-card" style="text-align:center;padding:52px 24px">
        <div class="nx-empty-ico"><svg width="34" height="34"><use href="#i-cart"/></svg></div>
        <b style="font-size:17px;display:block">سبد خرید شما خالی است!</b>
        <p class="text-muted" style="font-size:13px;margin:10px auto 20px;max-width:420px;line-height:2">می‌توانید برای مشاهده محصولات بیشتر به صفحه اصلی بروید.</p>
        <a href="{{ route('front.index') }}" class="nx-btn nx-btn--primary" style="margin-inline:auto">
            <svg width="16" height="16"><use href="#i-home"/></svg> بازگشت به فروشگاه
        </a>
    </div>
</div>
