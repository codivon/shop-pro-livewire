@extends('front::layouts.master', ['title' => 'محصولات'])

@push('meta')
    <meta name="description" content="{{ option('info_short_description') }}">
    <meta name="keywords" content="{{ option('info_tags') }}">
    <link rel="canonical" href="{{ route('front.products.index') }}" />
@endpush

@section('content')
    <!-- Start main-content -->
    <main class="main-content">
        <div class="container-fluid">

            <!-- start breadcroumb -->
            <div class="bread-crumb pt-3">
                <div class="container-fluid">
                    <div class="content-box">
                        <div class="container-fluid">
                            <nav aria-label="breadcrumb" class="my-lg-0 my-2">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="font-14 text-muted">خانه</a></li>
                                    <li class="breadcrumb-item active main-color-one-color font-14" aria-current="page">محصولات</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end breadcroumb -->

            <!-- start content -->
            <div class="content py-20">
                <div class="container-fluid">
                    <div class="content-box">
                        <div class="container-fluid">

                            @if($categories->count())
                                <div class="header-content mb-4 bg-white shadow-box rounded-3 p-3 d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="title d-flex align-items-center">
                                        <img src="{{ theme_asset('images/square.png') }}" alt="" class="img-fluid">
                                        <h5 class="font-16 ms-3">دسته <span class="main-color-one-color d-inline-block">بندی ها</span></h5>
                                    </div>
                                </div>

                                {{-- فاز ۲۲۰ — کاشی‌های دسته‌بندی مثل نمونهٔ باسلام:
                                     تصویر مربع بالا + نام زیر آن (حداکثر دو خط با رزرو ارتفاع)؛
                                     همهٔ کاشی‌ها هم‌قد می‌مانند و نام دوخطی دیگر چیدمان را خراب نمی‌کند.
                                     ۴ کاشی در هر ردیف موبایل و ۶ کاشی در دسکتاپ؛ بدون دکمهٔ اضافه. --}}
                                <div class="category-items snr-cat-grid">
                                    <div class="row g-2 g-md-3 justify-content-center">

                                        @foreach($categories as $category)
                                            <div class="col-3 col-md-3 col-lg-2">
                                                <a href="{{ route('front.products.category', ['category' => $category]) }}"
                                                   class="snr-cat-tile"
                                                   aria-label="{{ $category->title }}">
                                                    <span class="snr-cat-tile-img">
                                                        <img src="{{ $category->image ?: asset('/no-image-product.svg') }}"
                                                             loading="lazy" decoding="async"
                                                             alt="{{ $category->title }}" class="img-fluid">
                                                    </span>
                                                    <span class="snr-cat-tile-title">{{ $category->title }}</span>
                                                </a>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            @else
                                @include('front::partials.empty')
                            @endif

                        </div>
                    </div>
                </div>
            </div>
            <!-- end content -->

        </div>
    </main>
    <!-- End main-content -->
@endsection
