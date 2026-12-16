@extends('front::layouts.master')

{{-- ============================================================
    NexusTheme — لایوت پنل مشتری (زبان profile.html قالب NEXSU)
    ------------------------------------------------------------
    • فرزندان: @section('pf-mode','data-pf-hub') برای داشبورد + @section('pf-title', '…') برای اپ‌بار/بردکرامب + @section('panel') محتوا
    • سازگاری: اگر ویویی هنوز @section('user-content') بدهد هم نمایش داده می‌شود
    • موبایل: اپ‌بار با دکمهٔ بازگشت (hub فقط منو — مطابق رفتار قالب)
    • header/فوتر سایت از front::layouts.master می‌آید
    • فاز ۲۳۵ — SPA پنل مشتری: هر درخواست ای‌جکسی با هدر «X-Vitrin-Panel: 1»
      در ناحیهٔ content فقط قطعهٔ [data-pf-frag] را می‌گیرد (محتوای داخل
      main[data-profile] + اسکریپت‌های صفحه)؛ nx-profile-spa.js همین قطعه را
      بدون رفرش صفحه جابه‌جا می‌کند و مابقی پاسخ نادیده گرفته می‌شود.
    • قلاب‌های رفتاری عیناً حفظ شده: main[data-profile] / data-pf-hub /
      data-pf-sub / [data-pf-frag] / .pf-layout / .pf-side / .pf-main /
      .pf-panel / .pf-appbar / .pf-back / .pf-menu (nx-profile.css + nx-profile-spa.js)
============================================================= --}}

@section('content')
    @php
        /* عنوان صفحه (اپ‌بار موبایل + بردکرامب) — از بخش pf-title فرزند */
        $vitPfTitle = trim($__env->yieldContent('pf-title'));

        /* hub = فقط منو در موبایل؛ sub = فقط محتوا + اپ‌بار بازگشت */
        $vitPfMode = trim($__env->yieldContent('pf-mode'));
        $vitIsHub  = ($vitPfMode === 'data-pf-hub');

        /* محتوای پنل — یک‌بار محاسبه تا هر دو شاخه استفاده کنند */
        $vitPanel = $__env->yieldContent('panel') ?: $__env->yieldContent('user-content');

        /* فاز ۲۳۵ — درخواست SPA پنل مشتری؟ */
        $vitIsPanelAjax = request()->header('X-Vitrin-Panel') === '1' && request()->ajax();
    @endphp

    @if($vitIsPanelAjax)
        {{-- ====================================================
             فاز ۲۳۵ — پاسخ SPA: فقط محتوای داخل main[data-profile]
             header/فوتر پاسخ توسط nx-profile-spa.js نادیده گرفته می‌شود.
             ==================================================== --}}
        <div data-pf-frag
             data-pf-hub="{{ $vitIsHub ? '1' : '0' }}"
             data-pf-title="{{ $vitPfTitle }}">
            <div class="nx-container"><nav class="nx-crumbs" aria-label="مسیر صفحه"><a href="{{ route('front.index') }}">خانه</a><span class="sep">/</span><a href="{{ route('front.user.profile') }}">پروفایل من</a>@if($vitPfTitle !== '')<span class="sep">/</span><span class="here">{{ $vitPfTitle }}</span>@endif</nav></div>

            <section class="nx-section" style="padding-top:26px">
                <div class="nx-container">
                    <div class="pf-layout">

                        {{-- سایدبار پنل — در هر ناوبری SPA با وضعیت فعال تازه از سرور می‌آید --}}
                        <aside class="pf-side" aria-label="منوی پنل کاربری">
                            @include('front::user.partials.panel-sidebar')
                        </aside>

                        {{-- محتوای پنل --}}
                        <div class="pf-main">
                            <div class="pf-panel on">
                                {!! $vitPanel !!}
                            </div>

                            {{-- محصولات پیشنهادی — زبان سربرگ قالب NEXSU --}}
                            @if(isset($random_products) && $random_products->count())
                                <div class="nx-sec-mini mt24">
                                    <h2>محصولات پیشنهادی برای شما</h2>
                                    <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.products.index') }}">مشاهده همه <svg width="14" height="14"><use href="#i-chevl"/></svg></a>
                                </div>
                                <div class="nxu-grid5">
                                    @foreach ($random_products as $vitRandomProduct)
                                        @include('front::partials.product-card', ['product' => $vitRandomProduct])
                                    @endforeach
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </section>

            {{-- بلوک پایینی اختصاصی صفحه (پیشنهاد ویژه/بنرها) --}}
            @yield('panel-bottom')

            {{-- استایل‌ها و اسکریپت‌های page-specific داخل قطعهٔ SPA می‌آیند
                 تا nx-profile-spa.js بعد از جایگزینی محتوا دقیقاً همین‌ها را اجرا کند --}}
            @stack('styles')
            @stack('scripts')
        </div>
    @else
        @unless($vitIsHub)
            {{-- اپ‌بار موبایل پنل (در دسکتاپ با CSS مخفی می‌شود) — قلاب pf-appbar/pf-back حفظ --}}
            <div class="pf-appbar">
                <a class="pf-back" href="{{ route('front.user.profile') }}" aria-label="بازگشت به منوی پروفایل"><svg width="18" height="18"><use href="#i-chevr"/></svg></a>
                <b>{{ $vitPfTitle ?: 'پروفایل من' }}</b>
                @yield('pf-appbar-extra')
            </div>
        @endunless

        <main data-profile {{ $vitIsHub ? 'data-pf-hub' : 'data-pf-sub' }}>
            <div class="nx-container"><nav class="nx-crumbs" aria-label="مسیر صفحه"><a href="{{ route('front.index') }}">خانه</a><span class="sep">/</span><a href="{{ route('front.user.profile') }}">پروفایل من</a>@if($vitPfTitle !== '')<span class="sep">/</span><span class="here">{{ $vitPfTitle }}</span>@endif</nav></div>

            <section class="nx-section" style="padding-top:26px">
                <div class="nx-container">
                    <div class="pf-layout">

                        {{-- سایدبار پنل (در موبایلِ صفحات sub با CSS مخفی می‌شود) --}}
                        <aside class="pf-side" aria-label="منوی پنل کاربری">
                            @include('front::user.partials.panel-sidebar')
                        </aside>

                        {{-- محتوای پنل --}}
                        <div class="pf-main">
                            <div class="pf-panel on">
                                {!! $vitPanel !!}
                            </div>

                            {{-- محصولات پیشنهادی — زبان سربرگ قالب NEXSU --}}
                            @if(isset($random_products) && $random_products->count())
                                <div class="nx-sec-mini mt24">
                                    <h2>محصولات پیشنهادی برای شما</h2>
                                    <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.products.index') }}">مشاهده همه <svg width="14" height="14"><use href="#i-chevl"/></svg></a>
                                </div>
                                <div class="nxu-grid5">
                                    @foreach ($random_products as $vitRandomProduct)
                                        @include('front::partials.product-card', ['product' => $vitRandomProduct])
                                    @endforeach
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </section>

            {{-- بلوک پایینی اختصاصی صفحه (پیشنهاد ویژه/بنرها) — همان user-content-bottom قدیمی --}}
            @yield('panel-bottom')
        </main>
    @endif
@endsection
