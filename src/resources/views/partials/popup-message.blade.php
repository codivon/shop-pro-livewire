{{-- =====================================================================
    پاپ‌آپ اعلان‌های ادمین + زیرساخت realtime — مارک‌آپ VITRIN
    ------------------------------------------------------------
    ⚠ نکتهٔ قدیمی: Auth::check روی گارد پیش‌فرض چک می‌کرد که روی مسیرهای پنل
    (ResolveDefaultGuard) به adminPanel تغییر می‌کند → ادمین وارد شاخه می‌شد
    ولی auth('web')->user() null بود و صفحه ۵۰۰ می‌داد؛ به همین دلیل چک گارد
    صریح auth('web') است — عیناً حفظ شده.
    ------------------------------------------------------------
    • کلاس‌ها همان قرارداد CSS موجود (assets/css/notifications-popup.css) است:
      npop-overlay / npop / npop__banner / npop__counter / npop__body /
      npop__icon / npop__badge / npop__title / npop__msg / npop__foot / npop__btn
    • منطق/تایمر/روت‌ها در js/popup-notifications.js است که لایهٔ layouts/master
      آن را لود می‌کند (فاز ۱۹۴ — دارایی‌ها مرکزی لود می‌شوند)؛ پس تگ <script>
      این پارشیال حذف شد ولی همهٔ idها (npop-data، npop-overlay، npop،
      npop-counter، npop-icon، npop-badge، npop-title، npop-msg، npop-ack)
      عیناً حفظ شده‌اند.
    • فونت mdi در تم ویترین لود نمی‌شود → گلیف‌های mdi که JS داخل
      #npop-icon/#npop-badge می‌نویسد بی‌ریخت‌اند؛ قلاب JS به‌صورت <i> مخفی
      حفظ شده و گلیف ثابت اسپرایت (#i-bell) نمایش داده می‌شود. رنگ هر اعلان
      (--c1/--c2/--soft) همچنان توسط JS روی #npop ست می‌شود.
====================================================================== --}}
@if(auth('web')->check())
    {{-- فاز ۲۳۸ — pusher از دارایی‌های خود تم سرو می‌شود (theme_asset): دیگر
         وابسته به وجود public/vendor/pusher در هسته نیست و اگر فایل هسته
         حذف/جابه‌جا شده باشد دیگر ۴۰۴ نمی‌دهد. data-navigate-once مثل قبل. --}}
    <script src="{{ theme_asset('vendor/pusher/pusher.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <audio id="alert-sound" src="{{ asset('back/app-assets/sounds/notification.ogg') }}" preload="auto"></audio>

    {{-- فاز ۲۳۸ — jquery.qrcode حذف شد: هیچ اسکریپتی در تم از آن استفاده
         نمی‌کند و لود آن بدون jQuery خطای «jQuery is not defined» در کنسول
         همهٔ صفحات کاربرِ لاگین‌شده (از جمله سبد خرید) می‌ساخت. --}}

    {{-- استایل و منطق پاپ‌آپ در فایل‌های جدا (بدون inline) — CSS در <head> و
        popup-notifications.js در انتهای body لایهٔ layouts/master لود می‌شوند --}}

    @php
        $notifications = auth('web')->user()->unreadNotifications;
        $unreadCount = $notifications->count();
        $notificationsRoute = route('front.notifications.index');

        // فیلتر اعلان‌های پاپ‌آپی
        $popupNotifications = $notifications->filter(function($notification) {
            return isset($notification->popup) && $notification->popup == true;
        });
    @endphp

@php /* {{-- جزیرهٔ داده اعلان‌ها — JS بیرونی (popup-notifications.js) این را می‌خواند؛ حتی بدون اعلان پاپ‌آپی باید موجود باشد (کانتر بلادرنگ Pusher از آن تغذیه می‌شود) */ @endphp
    <script type="application/json" id="npop-data"
            data-notifications-route="{{ $notificationsRoute }}"
            data-mark-read-url="{{ route('front.notifications.mark-as-read') }}"
            data-pusher-key="{{ config('broadcasting.connections.pusher.key') }}"
            data-pusher-cluster="{{ config('broadcasting.connections.pusher.options.cluster') }}"
            data-user-id="{{ auth('web')->id() }}">@json($popupNotifications->values())</script>

    @if($popupNotifications->count() > 0)
        {{-- پاپ‌آپ اعلان‌های اجباری — در master سایت include می‌شود --}}
        <div class="npop-overlay" id="npop-overlay">
            <div class="npop" id="npop" role="dialog" aria-modal="true" aria-labelledby="npop-title">
                <span class="npop__banner"></span>
                <span class="npop__counter" id="npop-counter" style="display:none"></span>

                <div class="npop__body">
                    <div class="npop__icon">
                        {{-- گلیف ثابت اسپرایت؛ JS کلاس #npop-icon را با نام mdi بازنویسی می‌کند —
                            قلاب با <i> مخفی حفظ شده تا منطق popup-notifications.js دست‌نخورده بماند --}}
                        <svg class="ic ic32" aria-hidden="true"><use href="#i-bell"/></svg>
                        <i id="npop-icon" hidden></i>
                    </div>
                    <span class="npop__badge" id="npop-badge"></span>
                    <h3 class="npop__title" id="npop-title"></h3>
                    <p class="npop__msg" id="npop-msg"></p>
                </div>

                <div class="npop__foot">
                    <button type="button" class="npop__btn" id="npop-ack">
                        <svg class="ic ic18"><use href="#i-checkc"/></svg>
                        متوجه شدم
                    </button>
                </div>
            </div>
        </div>
    @endif

@endif
