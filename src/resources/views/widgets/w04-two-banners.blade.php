{{-- ============================================================
    NexusTheme — W-04 دو بنر (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-wbanner-row--2 با جعبه‌های nx-wbanner قالب NEXSU.
    داده:     nexus_widget_banners($widget) — گروه بنر/تعداد/ترتیب از گزینه‌ها.
              فال‌بک: اگر گروه خالی بود، فایل فال‌بک (fallback_image) نشان داده می‌شود.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست */
    $vitFallback = nexus_fallback_image($widget);
    if ($banners->isEmpty() && $vitFallback) {
        $vitFallbackUrl = asset($vitFallback);
    } else {
        $vitFallbackUrl = null;
    }

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wbanner-row nx-wbanner-row--2">
          @foreach($banners as $banner)
            <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
               style="border-radius:{{ $vitRadius }}px"
               aria-label="{{ $banner->title ?: 'بنر' }}">
              {{-- نسخهٔ پاسخگو WebP تا ۱۲۸۰px --}}
              <img src="{{ nexus_img($banner->image, 1280, 1280) }}"
                   @if(!$loop->first) loading="lazy" @endif decoding="async"
                   alt="{{ $banner->image_alt ?: ($banner->title ?: 'بنر') }}"
                   style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wbanner-row nx-wbanner-row--2">
          <a class="nx-wbanner" href="{{ $widget->option('fallback_link', '#') }}" style="border-radius:{{ $vitRadius }}px" aria-label="بنر">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        </div>
      </div>
    </section>
@endif
