{{-- ============================================================
    NexusTheme — سایدبار پنل مشتری (زبان profile.html قالب NEXSU)
    ------------------------------------------------------------
    • کارت شناسنامهٔ کاربر (nx-profile-user قالب) با آواتار واقعی + لینک ویرایش
    • کارت کیف پول (nxu-wallet) با موجودی واقعی
    • منوی عمودی پنل (.pf-menu — قلاب nx-profile.css/nx-profile-spa.js عیناً حفظ)
      با همان آیتم‌های منوی قدیمی (profile/orders/wallet/addresses/favorites/
      comments/tickets/notifications/user-history/messages/edit-profile + خروج + ادمین)
    • حالت فعال با @$active (متغیر قدیمی کنترلرها) — کلاس .on
    • آیکون‌ها فقط اسپرایت i-* قالب NEXSU
    استفاده: @include('front::user.partials.panel-sidebar')
============================================================= --}}
<div class="nx-profile-user">
    <a href="{{ route('front.user.profile.edit') }}" class="nxu-edit" aria-label="ویرایش اطلاعات شخصی">
        <svg width="14" height="14"><use href="#i-cam"/></svg>
    </a>
    @if(auth('web')->user()->image_url)
        <img src="{{ auth('web')->user()->image_url }}"
             alt="{{ $user->fullname }}" width="52" height="52" loading="lazy" decoding="async"
             style="width:52px;height:52px;object-fit:cover;border-radius:16px"
             onerror="this.style.visibility='hidden'">
    @else
        <span class="nxu-av" aria-hidden="true"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
    @endif
    <div>
        <b>{{ $user->fullname }}</b>
        <span>{{ nexus_fa_num($user->mobile) }} • {{ $user->username }}</span>
        <span class="nxu-level"><svg width="11" height="11"><use href="#i-award"/></svg> حساب کاربری اوپا</span>
    </div>
</div>

<div class="nxu-wallet">
    <span class="nxu-wallet-ico"><svg width="19" height="19"><use href="#i-wallet"/></svg></span>
    <div class="nxu-wallet-body">
        <span class="k">اعتبار کیف پول</span>
        <span class="v">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} <small>تومان</small></span>
    </div>
    <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.wallet.index') }}">شارژ</a>
</div>

<nav class="pf-menu" aria-label="منوی پروفایل">
    <div class="mtitle">حساب کاربری من</div>
    <ul>
        <li><a href="{{ route('front.user.profile') }}" @if(@$active=="profile") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-grid"/></svg></span> داشبورد <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.orders.index') }}" @if(@$active=="orders") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-package"/></svg></span> سفارش‌های من <span class="cnt">{{ nexus_fa_num($user->orders()->count()) }}</span></a></li>

        {{-- منوهای ماژول‌های افزودنی — همان رجیستری قدیمی --}}
        @if(class_exists(\App\Services\FrontModuleMenuRegistry::class))
            @foreach(\App\Services\FrontModuleMenuRegistry::all() as $menuView)
                @if(view()->exists($menuView))
                    @include($menuView)
                @endif
            @endforeach
        @endif

        <li><a href="{{ route('front.wallet.index') }}" @if(@$active=="wallet") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-wallet"/></svg></span> پرداخت‌ها و کیف پول <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.addresses.index') }}" @if(@$active=="addresses") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-pin"/></svg></span> آدرس‌های من <span class="cnt">{{ nexus_fa_num($user->addresses()->count()) }}</span></a></li>
        <li><a href="{{ route('front.favorites.index') }}" @if(@$active=="favorites") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-heart"/></svg></span> علاقه‌مندی‌ها <span class="cnt">{{ nexus_fa_num($user->favorites()->count()) }}</span></a></li>
        <li><a href="{{ route('front.comments.index') }}" @if(@$active=="comments") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-chat"/></svg></span> دیدگاه‌ها و پرسش‌ها <span class="cnt">{{ nexus_fa_num($user->reviews()->count()) }}</span></a></li>
        <li><a href="{{ route('front.messages.index') }}" @if(@$active=="messages") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-bell"/></svg></span> پیام‌ها و اطلاعیه‌ها <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.user.user-history') }}" @if(@$active=="user-history") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-history"/></svg></span> بازدیدهای اخیر <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.tickets.index') }}" @if(@$active=="tickets") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-headset"/></svg></span> تیکت‌های پشتیبانی <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        <li><a href="{{ route('front.user.profile.edit') }}" @if(@$active=="profileEdit") class="on" @endif><span class="mic"><svg class="ic ic18"><use href="#i-user"/></svg></span> اطلاعات حساب <svg class="ic ic14 chev"><use href="#i-chevl"/></svg></a></li>
        @if (auth('web')->user()->level == 'admin' || auth('web')->user()->level == 'creator')
            <li><a href="{{ route('np.dashboard') }}" target="_blank" rel="noopener"><span class="mic"><svg class="ic ic18"><use href="#i-wrench"/></svg></span> پنل مدیریت <svg class="ic ic14 chev"><use href="#i-external"/></svg></a></li>
        @endif
        <hr>
        <li><a class="danger nx-logout" href="{{ route('logout') }}" data-no-navigate><span class="mic"><svg class="ic ic18"><use href="#i-x"/></svg></span> خروج از حساب</a></li>
    </ul>
</nav>
