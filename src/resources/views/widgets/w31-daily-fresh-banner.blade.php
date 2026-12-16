{{-- ============================================================
    NexusTheme — W-31 بنر تازگی هر روز (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-wbanner-row--2 با جعبه‌های قالب NEXSU:
              بنر دارای تصویر → جعبهٔ تصویری nx-wbanner؛
              بنر متنی → جعبهٔ CTA گرادیانی nx-wbanner--cta
              (grad-green/grad-orange چرخشی + آیکون سبد + عنوان/توضیح).
    داده:     nexus_widget_banners($widget) — عنوان/توضیح/لینک/تصویر هر بنر.
              فال‌بک: fallback_image (فقط وقتی مدیر ست کرده باشد).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitBanners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback) ? nexus_img($vitFallback, 1280, 1280) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* گرادیان‌های چرخشی جعبه‌های متنی */
    $vitGrads = ['nx-wbanner--grad-green', 'nx-wbanner--grad-orange'];
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wbanner-row nx-wbanner-row--2">
          @if(count($vitBanners))
            @foreach($vitBanners as $banner)
              @if($banner->image)
                <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                   aria-label="{{ $banner->title ?: 'بنر' }}">
                  <img src="{{ nexus_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'بنر' }}"
                       style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
              @else
                <a class="nx-wbanner nx-wbanner--cta {{ $vitGrads[$loop->index % count($vitGrads)] }}" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px"
                   aria-label="{{ $banner->title ?: 'تازه‌های هر روز' }}">
                  <svg width="26" height="26"><use href="#i-basket"/></svg>
                  <div>
                    <div class="nx-wb-title">{{ $banner->title ?: 'تازه‌های هر روز' }}</div>
                    @if(trim((string) $banner->description) !== '')
                      <div class="nx-wb-sub">{{ $banner->description }}</div>
                    @endif
                  </div>
                </a>
              @endif
            @endforeach
          @else
            <a class="nx-wbanner" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="بنر">
              <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                   style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
            </a>
          @endif
        </div>
      </div>
    </section>
@endif
