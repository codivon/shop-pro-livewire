{{-- ============================================================
    VITRIN Theme — W-31 بنر تازگی هر روز
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-31) — .b2grid با جعبه‌های .bbox متنی
              (grad-green/grad-orange + آیکون سبد + btitle/bsub).
    داده:     vitrin_widget_banners($widget) — عنوان/توضیح/لینک/تصویر هر بنر.
              بنر دارای تصویر → جعبهٔ تصویری (الگوی w04)؛ بنر متنی → جعبهٔ CTA
              قالب با کلاس‌های گرادیان چرخشی. فال‌بک: fallback_image (الگوی w04).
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

    /* گرادیان‌های قالب W-31 به ترتیب */
    $vitGrads = ['grad-green', 'grad-orange'];
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="b2grid">
          @if(count($vitBanners))
            @foreach($vitBanners as $banner)
              @if($banner->image)
                <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                   aria-label="{{ $banner->title ?: 'بنر' }}">
                  <img src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'بنر' }}"
                       style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
              @else
                <a class="bbox {{ $vitGrads[$loop->index % count($vitGrads)] }}" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px"
                   aria-label="{{ $banner->title ?: 'بنر' }}">
                  <div>
                    <div class="row g8">
                      <svg class="ic ic24 white"><use href="#i-basket"/></svg>
                      <div class="btitle">{{ $banner->title ?: 'تازه‌های هر روز' }}</div>
                    </div>
                    @if(trim((string) $banner->description) !== '')
                      <div class="bsub">{{ $banner->description }}</div>
                    @endif
                  </div>
                </a>
              @endif
            @endforeach
          @else
            <a class="bbox" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="بنر">
              <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                   style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
            </a>
          @endif
        </div>
      </div>
    </section>
@endif
