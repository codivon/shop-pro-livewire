{{-- گرید محصولات شماره‌دار سانیار (products-row) — ویجت‌ساز وبلاگ --}}
@php
    $variables = get_widget($widget);
    $products  = $variables['products'];
@endphp

@if ($products->count())
    <div class="products-row py-20">
        <div class="container-fluid">
            <div class="header-content mb-4 bg-white shadow-box rounded-3 p-3 d-flex align-items-center justify-content-between flex-wrap">
                <div class="title d-flex align-items-center">
                    <img src="{{ theme_asset('images/square.png') }}" alt="" class="img-fluid" loading="lazy" decoding="async">
                    <h5 class="font-16 ms-3"><span class="main-color-one-color d-inline-block ms-1">{{ $widget->option('title','پیشنهاد شگفت انگیز') }}</span></h5>
                </div>
                @if($widget->option('link'))
                    <div class="link">
                        <a href="{{ $widget->option('link') }}" class="border-animate fromCenter pb-1 fw-bold">
                            {{ $widget->option('link_title', 'مشاهده همه') }}
                            <i class="bi bi-chevron-double-left main-color-one-color"></i>
                        </a>
                    </div>
                @endif
            </div>

            <div class="parent">
                <div class="row g-3">
                    @foreach($products as $product)
                        <div class="col-lg-3 col-sm-6">
                            <div class="item bg-white p-2 shadow-box rounded-3">
                                <div class="row gy-2 align-items-center">
                                    <div class="col-4">
                                        <div class="image">
                                            <img src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}" alt="{{ $product->image_alt ?: $product->title }}" class="img-fluid" loading="lazy" decoding="async">
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="d-flex align-items-center">
                                            <div class="number me-2">
                                                <h4 class="font-22 main-color-one-color">{{ $loop->iteration }}</h4>
                                            </div>
                                            <a href="{{ route('front.products.show', ['product' => $product]) }}">
                                                <div class="title">
                                                    <h6 class="font-14 text-overflow-2">{{ $product->title }}</h6>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif
