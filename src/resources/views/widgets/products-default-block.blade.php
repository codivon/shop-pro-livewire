{{-- اسلایدر محصولات سانیار (product-slider) --}}
{{-- فاز ۲۱۹ — این بلوک در موبایل به‌صورت «لیست عمودی زیر هم» مثل نمونهٔ دیجی‌کالا
     رندر می‌شود (کلاس snr-home-list + استایل‌های فاز ۲۱۹ در theme-header.css) --}}
@php
    $variables = get_widget($widget);
    $products = $variables['products'];
@endphp

@if(count($products))
    <div class="product-slider site-slider-colorful-block site-slider snr-home-list pb-20">
        @if($widget->option('title'))
            <div class="container-fluid">
                <div class="header-content mb-4 bg-white shadow-box rounded-3 p-3 d-flex align-items-center justify-content-between flex-wrap">
                    <div class="title d-flex align-items-center">
                        <img loading="lazy" decoding="async" src="{{ theme_asset('images/square.png') }}" alt="" class="img-fluid">
                        <h5 class="font-16 ms-3"><span class="main-color-one-color d-inline-block ms-1">{{ $widget->option('title') }}</span></h5>
                    </div>
                    <div class="link">
                        {{-- فاز ۲۱۹ — دکمهٔ «بیشتر» مثل نمونهٔ موبایل --}}
                        <a href="{{ route('front.products.index') }}" class="border-animate fromCenter pb-1 fw-bold">
                            بیشتر
                            <i class="bi bi-chevron-left main-color-one-color"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif


        <div class="parent">
            <div class="container-fluid">
                <div class="swiper product-slider-swiper">
                    <div class="swiper-wrapper">
                        @foreach($products as $product)
                            <div class="swiper-slide">
                                @include('front::partials.product-card', ['product' => $product, 'withTimer' => false, 'hoverBtns' => true])
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-button-next d-lg-flex d-none"></div>
                    <div class="swiper-button-prev d-lg-flex d-none"></div>
                    <!-- <div class="swiper-pagination"></div> -->
                </div>
            </div>
        </div>
    </div>
@endif
