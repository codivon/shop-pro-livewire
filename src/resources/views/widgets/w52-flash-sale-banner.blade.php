{{-- ============================================================
    VITRIN Theme — W-52 بنر فلاش سیل
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-52) — جعبهٔ CTA .bbox grad-red با
              عنوان + تایمر + bsub + دکمهٔ خرید و تصویر جانبی .bimg.
    داده:     vitrin_widget_banners($widget) — عنوان/توضیح/لینک/تصویر بنر؛
              تصویر بنر → .bimg کنار متن. تایمر مارک‌آپ قالب دادهٔ واقعی
              ندارد و حذف شد. فال‌بک: fallback_image (الگوی w04).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBanners = vitrin_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = vitrin_fallback_image($widget);
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback) ? vitrin_img($vitFallback, 1280, 1280) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if(count($vitBanners))
          @foreach($vitBanners as $banner)
            @if($banner->image && trim((string) $banner->title) === '' && trim((string) $banner->description) === '')
              {{-- بنر خالص تصویری — جعبهٔ تصویری الگوی w04 --}}
              <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}"
                 aria-label="فلاش سیل">
                <img src="{{ vitrin_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async" alt="فلاش سیل"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="bbox grad-red" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}"
                 aria-label="{{ $banner->title ?: 'فلاش سیل اوپا' }}">
                <div class="col g10" style="position:relative;z-index:2">
                  @if(trim((string) $banner->title) !== '')
                    <div class="row g10 wrap-f">
                      <span class="btitle">{{ $banner->title }}</span>
                    </div>
                  @endif
                  @if(trim((string) $banner->description) !== '')
                    <div class="bsub">{{ $banner->description }}</div>
                  @endif
                  <span class="btn btn-white btn-sm" style="width:fit-content">خرید با تخفیف</span>
                </div>
                @if($banner->image)
                  <img class="bimg" src="{{ vitrin_img($banner->image, 640, 640) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'فلاش سیل' }}">
                @endif
              </a>
            @endif
          @endforeach
        @else
          <a class="bbox" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}" aria-label="فلاش سیل">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="فلاش سیل"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
