{{-- ============================================================
    VITRIN Theme — W-49 باشگاه مشتریان
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-49) — جعبهٔ CTA .bbox grad-deep با
              آیکون تاج + btitle + bsub + دکمهٔ سفید.
    داده:     vitrin_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → CTA قالب. نوار پیشرفت امتیاز مارک‌آپ
              قالب دادهٔ واقعی ندارد و حذف شد. فال‌بک: fallback_image.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBanners = vitrin_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = $widget->options->where('key', 'fallback_image')->first()->value ?? '';
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback) ? asset($vitFallback) : null;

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
            @if($banner->image)
              <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                 aria-label="{{ $banner->title ?: 'باشگاه مشتریان' }}">
                <img src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->title ?: 'باشگاه مشتریان' }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="bbox grad-deep" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}"
                 aria-label="{{ $banner->title ?: 'باشگاه مشتریان اوپا' }}">
                <div class="col g12" style="position:relative;z-index:2;max-width:520px">
                  <div class="row g10">
                    <svg class="ic ic28 gold"><use href="#i-crown"/></svg>
                    <span class="btitle">{{ $banner->title ?: 'باشگاه مشتریان اوپا' }}</span>
                  </div>
                  @if(trim((string) $banner->description) !== '')
                    <div class="bsub">{{ $banner->description }}</div>
                  @endif
                  <span class="btn btn-white btn-sm" style="width:fit-content">جایزه‌های من</span>
                </div>
              </a>
            @endif
          @endforeach
        @else
          <a class="bbox" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="باشگاه مشتریان">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="باشگاه مشتریان"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
