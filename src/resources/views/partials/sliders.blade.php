<!-- Start Main-Slider -->
<div class="row mb-5">

    @if ($index_slider_banners->count())
        <aside class="sidebar col-lg-4 hidden-md order-2 pr-0 hidden-md">
            <!-- Start banner -->
            <div class="sidebar-inner dt-sl">
                <div class="sidebar-banner">
                    <div class="row">
                        @foreach ($index_slider_banners as $banner)
                            <div class="col-12 mb-1">
                                <div class="widget-banner">
                                    <a href="{{ $banner->link }}">
                                        {{-- فاز ۲۲۴ — بنرهای کنار اسلایدر در دسکتاپ بالای فولد هستند: eager؛ در موبایل خارج از دید‌اند: lazy --}}
                                        <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}"
                                             @if($loop->first) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- End banner -->
        </aside>
    @endif

    <div class="col-lg-8 col-md-12 order-1">
        <!-- Start main-slider -->
        @if ($main_sliders->count())
            <section id="main-slider" class="main-slider main-slider-cs mt-1 carousel slide carousel-fade card hidden-sm" data-ride="carousel">
                <ol class="carousel-indicators">
                    @foreach ($main_sliders as $slider)
                        <li data-target="#main-slider" data-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
                    @endforeach
                </ol>
                <div class="carousel-inner">
                    @foreach ($main_sliders as $slider)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <a class="main-slider-slide" href="{{ $slider->link }}">
                                {{-- فاز ۲۲۴ — اسلاید اول LCP صفحهٔ خانه است: eager + fetchpriority=high؛
                                     بقیهٔ اسلایدها lazy تا تصویر اول سریع رندر شود --}}
                                <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}" class="img-fluid"
                                     @if($loop->first) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif>
                            </a>
                        </div>
                    @endforeach

                </div>
                <a class="carousel-control-prev" href="#main-slider" role="button" data-slide="prev">
                    <i class="mdi mdi-chevron-right"></i>
                </a>
                <a class="carousel-control-next" href="#main-slider" data-slide="next">
                    <i class="mdi mdi-chevron-left"></i>
                </a>
            </section>
        @endif

        @if ($mobile_sliders->count())
            <section id="main-slider-res" class="main-slider carousel slide carousel-fade card d-none show-sm" data-ride="carousel">
                <ol class="carousel-indicators">
                    @foreach ($mobile_sliders as $slider)
                        <li data-target="#main-slider-res" data-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
                    @endforeach
                </ol>
                <div class="carousel-inner">
                    @foreach ($mobile_sliders as $slider)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <a class="main-slider-slide" href="{{ $slider->link }}">
                                {{-- فاز ۲۲۴ — اسلاید اول موبایل LCP است: eager + fetchpriority=high --}}
                                <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}" class="img-fluid"
                                     @if($loop->first) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif>
                            </a>
                        </div>
                    @endforeach
                </div>
                <a class="carousel-control-prev" href="#main-slider-res" role="button" data-slide="prev">
                    <i class="mdi mdi-chevron-right"></i>
                </a>
                <a class="carousel-control-next" href="#main-slider-res" data-slide="next">
                    <i class="mdi mdi-chevron-left"></i>
                </a>
            </section>
        @endif
        <!-- End main-slider -->
    </div>
</div>
