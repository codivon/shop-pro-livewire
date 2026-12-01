{{-- ============================================================
    VITRIN Theme — W-28 کیف پول
    ------------------------------------------------------------
    مارک‌آپ:  index.html قالب (W-28) یک .iconline متنی است؛ دادهٔ ابزارک بنر
              است (تصویر + لینک) پس مثل سایر ویجت‌های بنر تک‌تصویری،
              .bbox تصویری رندر می‌شود.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab + fallback_image
    داده:     vitrin_widget_banners($widget) + vitrin_widget_banner_box($widget, $banner)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست */
    $vitFallback = $widget->options->where('key', 'fallback_image')->first()->value ?? '';
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? asset($vitFallback) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_widget_banner_box($widget, $banners->first()) !!}
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="border-radius:{{ $vitRadius }}px" aria-label="کیف پول">
          <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="کیف پول"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@endif
