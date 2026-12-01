{{-- ============================================================
    VITRIN Theme — W-45 خرید سازمانی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-45) — جعبهٔ CTA .bbox grad-violet
              (آیکون فروشگاه + btitle/bsub + دکمهٔ سفید).
    داده:     vitrin_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → CTA قالب. فال‌بک: fallback_image.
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
                 aria-label="{{ $banner->title ?: 'خرید سازمانی' }}">
                <img src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->title ?: 'خرید سازمانی' }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="bbox grad-violet" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px"
                 aria-label="{{ $banner->title ?: 'خرید سازمانی و عمده' }}">
                <div class="row g14" style="position:relative;z-index:2">
                  <span class="sec-ico" style="background:rgba(255,255,255,.2);color:#fff"><svg class="ic ic20"><use href="#i-store"/></svg></span>
                  <div>
                    <div class="btitle">{{ $banner->title ?: 'خرید سازمانی و عمده' }}</div>
                    @if(trim((string) $banner->description) !== '')
                      <div class="bsub">{{ $banner->description }}</div>
                    @endif
                  </div>
                </div>
                <span class="btn btn-white btn-sm ms-auto">دریافت پیش‌فاکتور</span>
              </a>
            @endif
          @endforeach
        @else
          <a class="bbox" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="خرید سازمانی">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="خرید سازمانی"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
