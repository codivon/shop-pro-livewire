{{-- ============================================================
    VITRIN Theme — اسلایدر اصلی + بنرهای کنار (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: W-01 اسلایدر hero + بنرهای گروه
    index_slider_banners به‌صورت b2grid زیر اسلایدر (الگوی ویجت
    main-slider صفحهٔ اصلی همین تم)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['main_sliders' / 'mobile_sliders' / 'index_slider_banners']
      (اسلاید اول eager برای LCP، بقیه lazy — رفتار قدیمی)
    ============================================================ --}}
@php
    $variables            = get_widget($widget);
    $main_sliders         = $variables['main_sliders'];
    $mobile_sliders       = $variables['mobile_sliders'];
    $index_slider_banners = $variables['index_slider_banners'];
    $vitBlobColors        = ['#ff7a1a', '#0e9f6e', '#8b5cf6', '#e62e4d', '#f2b420'];
@endphp

@if(count($main_sliders))
    <section class="sec reveal">
        <div class="wrap">
            <div class="hero grad-deep" data-hero>
                @foreach($main_sliders as $slider)
                    <div class="hero-slide{{ $loop->first ? ' on' : '' }}">
                        <span class="hero-blob" style="background:{{ $vitBlobColors[$loop->index % count($vitBlobColors)] }};top:-70px;inset-inline-start:{{ 12 + ($loop->index * 16) }}%"></span>
                        <div class="htxt">
                            @if($slider->title)
                                <h2 class="htitle">{{ $slider->title }}</h2>
                            @endif
                            @if($slider->description)
                                <p class="hdesc">{{ \Illuminate\Support\Str::limit($slider->description, 160) }}</p>
                            @endif
                            @if($slider->link)
                                <a class="btn btn-white mt16" href="{{ $slider->link }}">مشاهده کنید</a>
                            @endif
                        </div>
                        {{-- اسلاید اول eager (LCP)، بقیه lazy — رفتار قدیمی --}}
                        <img class="himg"
                             @if(!$loop->first) loading="lazy" decoding="async" @endif
                             src="{{ asset($slider->image) }}"
                             alt="{{ $slider->title ?: $slider->image }}">
                    </div>
                @endforeach
                <div class="hero-dots"></div>
                <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
                <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
            </div>

            @if(count($index_slider_banners))
                <div class="b2grid" style="margin-top:14px">
                    @foreach($index_slider_banners as $banner)
                        <a class="bbox" href="{{ $banner->link }}" title="{{ $banner->title ?: $banner->image }}"
                           aria-label="{{ $banner->title ?: $banner->image }}">
                            <img src="{{ asset($banner->image) }}"
                                 alt="{{ $banner->title ?: $banner->image }}"
                                 loading="lazy" decoding="async"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
