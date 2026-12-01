{{-- ============================================================
    VITRIN Theme — W-43 گیفت‌کارت
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-43) — جعبهٔ CTA .bbox grad-gold ink
              (آیکون هدیه + btitle + bsub + دکمهٔ خرید).
    داده:     vitrin_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → CTA قالب. چیپ کد تخفیف مارک‌آپ قالب
              دادهٔ واقعی ندارد و حذف شد. فال‌بک: fallback_image (الگوی w04).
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
                 aria-label="{{ $banner->title ?: 'گیفت‌کارت' }}">
                <img src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->title ?: 'گیفت‌کارت' }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="bbox grad-gold ink" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px"
                 aria-label="{{ $banner->title ?: 'گیفت‌کارت اوپاشاپ' }}">
                <div class="col g12" style="position:relative;z-index:2">
                  <div class="row g10">
                    <svg class="ic ic28"><use href="#i-gift"/></svg>
                    <span class="btitle">{{ $banner->title ?: 'گیفت‌کارت اوپاشاپ' }}</span>
                  </div>
                  @if(trim((string) $banner->description) !== '')
                    <div class="bsub" style="color:rgba(23,20,28,.75)">{{ $banner->description }}</div>
                  @endif
                  <div class="row g10 wrap-f">
                    <span class="btn btn-ink btn-sm">خرید گیفت‌کارت</span>
                  </div>
                </div>
              </a>
            @endif
          @endforeach
        @else
          <a class="bbox" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="گیفت‌کارت">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="گیفت‌کارت"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
