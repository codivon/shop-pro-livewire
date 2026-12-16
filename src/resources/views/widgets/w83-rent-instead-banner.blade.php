{{-- ============================================================
    NexusTheme — W-83 اجاره به‌جای خرید (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  بنر تصویری تکی a.nx-wbanner (زبان NEXSU) — بنا بر پیکربندی
              ابزارک (گروه بنر + fallback_image) با الگوی w04-two-banners.
    داده:     nexus_widget_banners($widget) — گروه w83_rent_instead_banner /
              تعداد / ترتیب / ارتفاع / گردی / fit / تب جدید. فال‌بک: اگر
              گروه خالی بود فایل fallback_image نشان داده می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? nexus_img($vitFallback, 1280, 1280) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
    $vitBoxStyle = 'border-radius:' . $vitRadius . 'px;' . ($vitHeight > 0 ? 'height:' . $vitHeight . 'px;' : '');
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @foreach($banners as $banner)
          <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
             style="{{ $vitBoxStyle }}"
             aria-label="{{ $banner->title ?: 'اجاره به‌جای خرید' }}">
            <img src="{{ nexus_img($banner->image, 1280, 1280) }}"
                 @if(!$loop->first) loading="lazy" @endif decoding="async"
                 alt="{{ $banner->image_alt ?: ($banner->title ?: 'اجاره به‌جای خرید') }}"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endforeach
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wbanner" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="{{ $vitBoxStyle }}" aria-label="اجاره به‌جای خرید">
          <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="اجاره به‌جای خرید"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@endif
