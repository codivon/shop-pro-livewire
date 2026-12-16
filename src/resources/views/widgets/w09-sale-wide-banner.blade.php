{{-- ============================================================
    NexusTheme — W-09 بنر عریض حراج پایان فصل (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  یک nx-wbanner عریض تمام‌ردیف قالب NEXSU.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab + fallback_image
              (اگر گروه بنر خالی بود فایل فال‌بک نشان داده می‌شود)
    داده:     nexus_widget_banners($widget)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? nexus_img($vitFallback, 1280, 1280) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @php $vitBanner = $banners->first(); @endphp
        @php
            $vitStyle = 'border-radius:' . $vitRadius . 'px;';
            if ((int) $widget->option('banner_height', 0) > 0) {
                $vitStyle .= 'height:' . (int) $widget->option('banner_height', 0) . 'px;';
            }
        @endphp
        <a class="nx-wbanner" href="{{ $vitBanner->link ?: '#' }}"{!! $vitTarget !!}
           style="{{ $vitStyle }}" aria-label="{{ $vitBanner->title ?: 'حراج پایان فصل' }}">
          <img src="{{ nexus_img($vitBanner->image, 1280, 1280) }}" loading="lazy" decoding="async"
               alt="{{ $vitBanner->image_alt ?: ($vitBanner->title ?: 'حراج پایان فصل') }}"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wbanner" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="border-radius:{{ $vitRadius }}px" aria-label="حراج پایان فصل">
          <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="حراج پایان فصل"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@endif
