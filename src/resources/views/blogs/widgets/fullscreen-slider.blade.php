{{-- ============================================================
    VITRIN Theme — اسلایدر تمام‌عرض (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: W-01 اسلایدر hero تمام‌عرض (wrap-w + data-hero)
    ناوبری/ناخنکی/سوایپ با theme.js (hero-dots + a-next/a-prev)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['fullscreen_slider'] + $variables['mobile_sliders']
      (اسلاید اول eager برای LCP، بقیه lazy — رفتار قدیمی)
    ============================================================ --}}
@php
    $variables      = get_widget($widget);
    $main_sliders   = $variables['fullscreen_slider'];
    $mobile_sliders = $variables['mobile_sliders'];
    $vitBlobColors  = ['#ff7a1a', '#0e9f6e', '#8b5cf6', '#f2b420'];
@endphp

@if(count($main_sliders))
    <section class="sec reveal">
        <div class="wrap-w">
            <div class="hero grad-deep" data-hero style="border-radius:0">
                @foreach($main_sliders as $slider)
                    <div class="hero-slide{{ $loop->first ? ' on' : '' }}">
                        <span class="hero-blob" style="background:{{ $vitBlobColors[$loop->index % count($vitBlobColors)] }};top:-80px;inset-inline-start:{{ 10 + ($loop->index * 18) }}%"></span>
                        <div class="htxt">
                            <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> پیشنهاد ویژه</span>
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
                             alt="{{ $slider->title ?: 'Slider Image' }}">
                    </div>
                @endforeach
                <div class="hero-dots"></div>
                <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
                <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
            </div>
        </div>
    </section>
@endif
