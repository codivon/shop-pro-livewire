{{-- ============================================================
    NexusTheme — W-52 بنر فلاش سیل (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  بنر خالص تصویری → nx-wbanner؛ بنر متنی → جعبهٔ CTA
              nx-wcta nx-wcta--fire با عنوان/توضیح + دکمهٔ کاغذی و
              تصویر جانبی nx-wcta-media.
    داده:     nexus_widget_banners($widget) — عنوان/توضیح/لینک/تصویر بنر؛
              تایمر مارک‌آپ قالب دادهٔ واقعی ندارد و حذف شد.
              فال‌بک: fallback_image (الگوی w04).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitBanners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback) ? nexus_img($vitFallback, 1280, 1280) : null;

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
            @if($banner->image && trim((string) $banner->title) === '' && trim((string) $banner->description) === '')
              {{-- بنر خالص تصویری — جعبهٔ تصویری الگوی w04 --}}
              <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}"
                 aria-label="فلاش سیل">
                <img src="{{ nexus_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async" alt="فلاش سیل"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="nx-wcta nx-wcta--fire" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}"
                 aria-label="{{ $banner->title ?: 'فلاش سیل' }}">
                <div class="nx-wcta-main" style="max-width:58%">
                  @if(trim((string) $banner->title) !== '')
                    <span class="nx-wcta-title">{{ $banner->title }}</span>
                  @endif
                  @if(trim((string) $banner->description) !== '')
                    <span class="nx-wcta-sub">{{ $banner->description }}</span>
                  @endif
                  <span class="nx-btn nx-btn--paper nx-btn--sm" style="width:fit-content">خرید با تخفیف</span>
                </div>
                @if($banner->image)
                  <span class="nx-wcta-media"><img src="{{ nexus_img($banner->image, 640, 640) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'فلاش سیل' }}"></span>
                @endif
              </a>
            @endif
          @endforeach
        @else
          <a class="nx-wbanner" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : ';min-height:170px' }}" aria-label="فلاش سیل">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="فلاش سیل"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
