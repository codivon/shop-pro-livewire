{{-- ============================================================
    VITRIN Theme — W-35 بنرهای دونیمه
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-35) — .b2grid با جعبه‌های .bbox متنی
              (grad-deep/grad-dark + btitle/bsub).
    داده:     vitrin_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → جعبهٔ CTA قالب با گرادیان چرخشی.
    فال‌بک:   گروه بنر خالی → دو جعبهٔ تصویری با fallback_image (الگوی w43)؛
              بدون ردیف گزینه، تصویر واقعی قالب به‌عنوان فال‌بک استفاده می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBanners = vitrin_widget_banners($widget);

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* گرادیان‌های قالب W-35 به ترتیب */
    $vitGrads = ['grad-deep', 'grad-dark'];

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w43)؛
       بدون ردیف گزینه، تصویر قالب به‌عنوان پیش‌فرض استفاده می‌شود */
    /* فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شد؛ فقط «تصویر فال‌بک» ست‌شدهٔ مدیر */
    $vitFallback = trim((string) (vitrin_fallback_image($widget)));
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback !== '') ? vitrin_img($vitFallback, 1280, 1280) : null;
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
                  {{-- فاز ۲۸۵ — نسخهٔ پاسخگو WebP تا ۱۲۸۰px (پیش از این تا ۲۵۶۰px اصلی سرو می‌شد) --}}
                  <img src="{{ vitrin_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'بنر' }}"
                       style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
              @else
                <a class="bbox {{ $vitGrads[$loop->index % count($vitGrads)] }}" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px"
                   aria-label="{{ $banner->title ?: 'بنر' }}">
                  <div>
                    <div class="btitle">{{ $banner->title ?: 'پیشنهاد ویژهٔ اوپا' }}</div>
                    @if(trim((string) $banner->description) !== '')
                      <div class="bsub">{{ $banner->description }}</div>
                    @endif
                  </div>
                </a>
              @endif
            @endforeach
          @else
            @for($vitI = 0; $vitI < 2; $vitI++)
              <a class="bbox" href="#"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                 aria-label="بنر">
                <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @endfor
          @endif
        </div>
      </div>
    </section>
@endif
