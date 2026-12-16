{{-- ============================================================
    NexusTheme — W-43 گیفت‌کارت (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  بنر تصویری → nx-wbanner؛ بنر متنی → جعبهٔ CTA
              nx-wcta nx-wcta--gold (آیکون هدیه + عنوان + توضیح +
              دکمهٔ nx-btn--dark).
    داده:     nexus_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → CTA قالب. چیپ کد تخفیف مارک‌آپ قالب
              دادهٔ واقعی ندارد و حذف شد. فال‌بک: fallback_image (الگوی w04).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitBanners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback) ? asset($vitFallback) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if(count($vitBanners))
          @foreach($vitBanners as $banner)
            @if($banner->image)
              <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                 aria-label="{{ $banner->title ?: 'گیفت‌کارت' }}">
                <img src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->title ?: 'گیفت‌کارت' }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="nx-wcta nx-wcta--gold" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px"
                 aria-label="{{ $banner->title ?: 'گیفت‌کارت' }}">
                <span class="nx-wcta-ico"><svg width="26" height="26"><use href="#i-gift"/></svg></span>
                <div class="nx-wcta-main">
                  <span class="nx-wcta-title">{{ $banner->title ?: 'گیفت‌کارت فروشگاه' }}</span>
                  @if(trim((string) $banner->description) !== '')
                    <span class="nx-wcta-sub">{{ $banner->description }}</span>
                  @endif
                  <div class="flex g10" style="flex-wrap:wrap">
                    <span class="nx-btn nx-btn--dark nx-btn--sm">خرید گیفت‌کارت</span>
                  </div>
                </div>
              </a>
            @endif
          @endforeach
        @else
          <a class="nx-wbanner" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="گیفت‌کارت">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="گیفت‌کارت"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
