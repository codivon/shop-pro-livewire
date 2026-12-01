{{-- ============================================================
    VITRIN Theme — ویجت اسلایدر + بنرهای کنار آن (W-01 قالب ویترین)
    ------------------------------------------------------------
    مارک‌آپ:
      • اسلایدر → hero قالب ویترین (.hero.grad-deep[data-hero] با
        hero-slide / htxt / himg / hero-dots / hero-arrow) — همان موتور
        theme.js (initHeroes: اتوپلی + سوایپ)
      • بنرها → ستون کنار hero با .bbox (کف‌به‌کف زیر هم)
    منطق قدیمی (عیناً حفظ شده):
      • $variables['main_sliders'] + $variables['index_slider_banners']
        (هندلر helper: فالبک گروه fullscreen_slider + سقف banner_number)
      • جایگاه ستون بنرها از option('banner_position', 'right') —
        «left» یعنی بنرها سمت چپ؛ در RTL ستون اول گرید = سمت راست
      • اسلاید اول eager (LCP) و بقیه lazy — تصویر/لینک/alt خود اسلایدر
      • alt بنرها: $banner->title ?: 'بنر تبلیغاتی'
      • شرط بیرونی: نمایش فقط وقتی اسلایدر یا بنر موجود باشد
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $main_sliders         = $variables['main_sliders'] ?? collect();
    $index_slider_banners = $variables['index_slider_banners'] ?? collect();

    // جایگاه بنرها — پیش‌فرض راست (مطابق ترتیب قالب؛ RTL: ستون اول = راست)
    $side_position = $widget->option('banner_position', 'right') === 'left' ? 'left' : 'right';
    $vitBlobColors = ['#ff7a1a', '#0e9f6e', '#8b5cf6', '#e62e4d', '#f2b420'];
@endphp
@if(count($main_sliders) || count($index_slider_banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="vit-side-hero{{ $side_position === 'left' ? ' vit-side-hero--left' : '' }}{{ count($main_sliders) ? '' : ' vit-side-hero--banners-only' }}">
          @if(count($index_slider_banners))
            {{-- بنرها زیر هم در ستون کنار اسلایدر --}}
            <div class="vit-side-hero-banners">
              @foreach($index_slider_banners as $banner)
                <a class="bbox" href="{{ $banner->link ?: '#' }}"
                   aria-label="{{ $banner->title ?: 'بنر تبلیغاتی' }}">
                  <img src="{{ asset($banner->image) }}"
                       loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'بنر تبلیغاتی' }}"
                       style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                </a>
              @endforeach
            </div>
          @endif

          @if(count($main_sliders))
            {{-- اسلایدر اصلی — hero قالب ویترین --}}
            <div class="vit-side-hero-slider hero grad-deep" data-hero>
              @foreach($main_sliders as $slider)
                <div class="hero-slide{{ $loop->first ? ' on' : '' }}">
                  <span class="hero-blob" style="background:{{ $vitBlobColors[$loop->index % count($vitBlobColors)] }};top:-70px;inset-inline-start:{{ 12 + ($loop->index * 16) }}%"></span>
                  <div class="htxt">
                    @if($slider->title)
                      <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> {{ \Illuminate\Support\Str::limit($slider->title, 40, '') }}</span>
                    @endif
                    <h2 class="htitle">{{ $slider->title ?: 'پیشنهاد ویژه' }}</h2>
                    @if($slider->description)
                      <p class="hdesc">{{ \Illuminate\Support\Str::limit($slider->description, 160) }}</p>
                    @endif
                    <a class="btn btn-white mt16" href="{{ $slider->link ?: '#' }}">مشاهده کنید</a>
                  </div>
                  <img class="himg"
                       src="{{ asset($slider->image) }}"
                       @if(!$loop->first) loading="lazy" decoding="async" @endif
                       alt="{{ $slider->title ?: 'اسلایدر' }}">
                </div>
              @endforeach
              <div class="hero-dots"></div>
              <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
              <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
            </div>
          @endif
        </div>
      </div>
    </section>

    <style>
        /* اسپلیت اسلایدر + ستون بنرها (فقط برای همین ویجت) */
        /* RTL: ستون اول گرید = سمت راست صفحه */
        .vit-side-hero { display: grid; gap: 14px; grid-template-columns: 1fr 3fr; align-items: stretch; }
        /* جایگاه چپ: اسلایدر ستون اول (راست) و بنرها ستون دوم (چپ) */
        .vit-side-hero--left { grid-template-columns: 3fr 1fr; }
        .vit-side-hero--left .vit-side-hero-banners { order: 2; }
        /* فقط بنر، بدون اسلایدر → ستون بنرها تمام‌عرض */
        .vit-side-hero--banners-only { grid-template-columns: 1fr; }
        .vit-side-hero-banners { display: grid; gap: 14px; align-content: stretch; }
        .vit-side-hero-banners .bbox { height: 100%; }
        @media (max-width: 992px) {
            .vit-side-hero,
            .vit-side-hero--left { grid-template-columns: 1fr; }
            /* در موبایل اسلایدر بالای بنرها می‌آید (مثل نسخهٔ قبل) */
            .vit-side-hero .vit-side-hero-slider { order: -1; }
        }
    </style>
@endif
