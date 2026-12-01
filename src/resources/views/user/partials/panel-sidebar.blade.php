{{-- ============================================================
    VITRIN Theme — سایدبار پنل مشتری (.pf-side قالب profile.html)
    ------------------------------------------------------------
    • کارت شناسنامهٔ کاربر (.pf-id) با آواتار واقعی + لینک ویرایش
    • کارت کیف پول (.card.pf-wallet.r18) با موجودی واقعی
    • منوی عمودی پنل (.pf-menu) با همان آیتم‌های منوی قدیمی
      (profile/orders/wallet/addresses/favorites/comments/tickets/
       notifications/user-history/messages/edit-profile + خروج + ادمین)
    • حالت فعال با @$active (متغیر قدیمی کنترلرها) — کلاس .on
    استفاده: @include('front::user.partials.panel-sidebar')
============================================================= --}}
<div class="pf-id">
    <div class="pf-avwrap">
        <span class="pf-avatar">
            @if(auth('web')->user()->image_url)
                <img src="{{ auth('web')->user()->image_url }}" alt="{{ $user->fullname }}"
                     style="width:100%;height:100%;object-fit:cover" loading="lazy" decoding="async">
            @else
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            @endif
        </span>
        <a href="{{ route('front.user.profile.edit') }}" class="pf-avedit" aria-label="ویرایش اطلاعات شخصی">
            <svg class="ic ic16"><use href="#i-camera"/></svg>
        </a>
    </div>
    <div class="pf-name">{{ $user->fullname }}</div>
    <div class="pf-phone">{{ vitrin_fa_num($user->mobile) }} • {{ $user->username }}</div>
    <span class="pf-level"><svg class="ic ic14"><use href="#i-medal"/></svg> حساب کاربری اوپا</span>
</div>

<div class="card pf-wallet r18">
    <span class="wico"><svg class="ic ic20"><use href="#i-wallet"/></svg></span>
    <div>
        <div class="wk">اعتبار کیف پول</div>
        <div class="wv">{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} <small>تومان</small></div>
    </div>
    <a class="btn btn-red btn-sm" href="{{ route('front.wallet.index') }}">شارژ</a>
</div>

<nav class="pf-menu" aria-label="منوی پروفایل">
    <div class="mtitle">حساب کاربری من</div>
    <ul>
        <li><a href="{{ route('front.user.profile') }}" @if(@$active=="profile") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-grid"/></svg></span> داشبورد <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.orders.index') }}" @if(@$active=="orders") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-package"/></svg></span> سفارش‌های من <span class="cnt">{{ vitrin_fa_num($user->orders()->count()) }}</span></a></li>

        {{-- منوهای ماژول‌های افزودنی — همان رجیستری قدیمی --}}
        @if(class_exists(\App\Services\FrontModuleMenuRegistry::class))
            @foreach(\App\Services\FrontModuleMenuRegistry::all() as $menuView)
                @if(view()->exists($menuView))
                    @include($menuView)
                @endif
            @endforeach
        @endif

        <li><a href="{{ route('front.wallet.index') }}" @if(@$active=="wallet") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-wallet"/></svg></span> پرداخت‌ها و کیف پول <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.addresses.index') }}" @if(@$active=="addresses") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-pin"/></svg></span> آدرس‌های من <span class="cnt">{{ vitrin_fa_num($user->addresses()->count()) }}</span></a></li>
        <li><a href="{{ route('front.favorites.index') }}" @if(@$active=="favorites") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-heart"/></svg></span> علاقه‌مندی‌ها <span class="cnt">{{ vitrin_fa_num($user->favorites()->count()) }}</span></a></li>
        <li><a href="{{ route('front.comments.index') }}" @if(@$active=="comments") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-chat"/></svg></span> دیدگاه‌ها و پرسش‌ها <span class="cnt">{{ vitrin_fa_num($user->reviews()->count()) }}</span></a></li>
        <li><a href="{{ route('front.messages.index') }}" @if(@$active=="messages") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-bell"/></svg></span> پیام‌ها و اطلاعیه‌ها <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.user.user-history') }}" @if(@$active=="user-history") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-history"/></svg></span> بازدیدهای اخیر <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.tickets.index') }}" @if(@$active=="tickets") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-headset"/></svg></span> تیکت‌های پشتیبانی <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.user.profile.edit') }}" @if(@$active=="profileEdit") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-user"/></svg></span> اطلاعات حساب <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        @if (auth('web')->user()->level == 'admin' || auth('web')->user()->level == 'creator')
            <li><a href="{{ route('np.dashboard') }}" target="_blank" rel="noopener"><span class="mic"><svg class="ic ic18"><use href="#i-layers"/></svg></span> پنل مدیریت <svg class="ic ic14 chev"><use href="#i-external"/></svg></a></li>
        @endif
        <hr>
        <li><a class="danger" href="{{ route('logout') }}" data-no-navigate><span class="mic"><svg class="ic ic18"><use href="#i-arrowl"/></svg></span> خروج از حساب</a></li>
    </ul>
</nav>
