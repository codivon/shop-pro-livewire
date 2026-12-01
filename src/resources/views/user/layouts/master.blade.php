@extends('front::layouts.master')

{{-- ============================================================
    VITRIN Theme — لایوت پنل مشتری (شل profile.html / profile-orders.html)
    ------------------------------------------------------------
    • فرزندان: @section('pf-mode','data-pf-hub') برای داشبورد + @section('pf-title', '…') برای اپ‌بار/بردکرامب + @section('panel') محتوا
    • سازگاری: اگر ویویی هنوز @section('user-content') بدهد هم نمایش داده می‌شود
    • موبایل: اپ‌بار با دکمهٔ بازگشت (hub فقط منو — مطابق قالب)
    • header/fوتر سایت از front::layouts.master می‌آید
============================================================= --}}

@section('content')

    @php
        /* عنوان صفحه (اپ‌بار موبایل + بردکرامب) — از بخش pf-title فرزند */
        $vitPfTitle = trim($__env->yieldContent('pf-title'));

        /* hub = فقط منو در موبایل؛ sub = فقط محتوا + اپ‌بار بازگشت */
        $vitPfMode = trim($__env->yieldContent('pf-mode'));
        $vitIsHub  = ($vitPfMode === 'data-pf-hub');
    @endphp

    @unless($vitIsHub)
        {{-- اپ‌بار موبایل قالب (در دسکتاپ با CSS مخفی می‌شود) --}}
        <div class="pf-appbar">
            <a class="pf-back" href="{{ route('front.user.profile') }}" aria-label="بازگشت به منوی پروفایل"><svg class="ic ic16"><use href="#i-chevr"/></svg></a>
            <b>{{ $vitPfTitle ?: 'پروفایل من' }}</b>
            @yield('pf-appbar-extra')
        </div>
    @endunless

    <main data-profile {{ $vitIsHub ? 'data-pf-hub' : 'data-pf-sub' }}>
        <div class="wrap-w"><nav class="crumb" aria-label="مسیر صفحه"><a href="{{ route('front.index') }}">خانه</a><span class="sep">/</span><a href="{{ route('front.user.profile') }}">پروفایل من</a>@if($vitPfTitle !== '')<span class="sep">/</span><span class="here">{{ $vitPfTitle }}</span>@endif</nav></div>

        <section class="sec">
            <div class="wrap">
                <div class="pf-layout">

                    {{-- سایدبار پنل (در موبایلِ صفحات sub با CSS مخفی می‌شود) --}}
                    <aside class="pf-side">
                        @include('front::user.partials.panel-sidebar')
                    </aside>

                    {{-- محتوای پنل --}}
                    <div class="pf-main">
                        <div class="pf-panel on">
                            @php $vitPanel = $__env->yieldContent('panel') ?: $__env->yieldContent('user-content'); @endphp
                            {!! $vitPanel !!}
                        </div>

                        {{-- محصولات پیشنهادی — همان بلوک قدیمی master با مارک‌آپ گرید قالب --}}
                        @if(isset($random_products) && $random_products->count())
                            <div class="row between mb12 mt16">
                                <b class="fs14 fw9">محصولات پیشنهادی برای شما</b>
                                <a class="sec-more" href="{{ route('front.products.index') }}">مشاهده همه <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                            </div>
                            <div class="grid gc5 pgrid">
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

@endsection
