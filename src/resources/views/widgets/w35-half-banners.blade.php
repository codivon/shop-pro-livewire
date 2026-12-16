{{-- ============================================================
    NexusTheme — W-35 بنرهای دونیمه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید دونیمهٔ nx-wb2 — بنر تصویری → nx-wbanner؛
              بنر متنی → جعبهٔ CTA گرادیانی nx-wcta (گرادیان‌های
              توکن‌محور نکسو به ترتیب چرخش می‌شوند).
    داده:     nexus_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → CTA قالب.
    فال‌بک:   گروه بنر خالی → دو جعبهٔ تصویری با fallback_image (الگوی w43)؛
              فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شده است.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitBanners = nexus_widget_banners($widget);

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* گرادیان‌های CTA به ترتیب (توکن‌های نکسو) */
    $vitGrads = ['nx-wcta--deep', 'nx-wcta--dark'];

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w43) */
    $vitFallback = trim((string) (nexus_fallback_image($widget)));
    $vitFallbackUrl = ($vitBanners->isEmpty() && $vitFallback !== '') ? nexus_img($vitFallback, 1280, 1280) : null;
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wb2">
          @if(count($vitBanners))
            @foreach($vitBanners as $banner)
              @if($banner->image)
                <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                   aria-label="{{ $banner->title ?: 'بنر' }}">
                  {{-- فاز ۲۸۵ — نسخهٔ پاسخگو WebP تا ۱۲۸۰px (پیش از این تا ۲۵۶۰px اصلی سرو می‌شد) --}}
                  <img src="{{ nexus_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'بنر' }}"
                       style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
              @else
                <a class="nx-wcta {{ $vitGrads[$loop->index % count($vitGrads)] }}" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px"
                   aria-label="{{ $banner->title ?: 'بنر' }}">
                  <div class="nx-wcta-main">
                    <span class="nx-wcta-title">{{ $banner->title ?: 'پیشنهاد ویژه' }}</span>
                    @if(trim((string) $banner->description) !== '')
                      <span class="nx-wcta-sub">{{ $banner->description }}</span>
                    @endif
                  </div>
                </a>
              @endif
            @endforeach
          @else
            @for($vitI = 0; $vitI < 2; $vitI++)
              <a class="nx-wbanner" href="#"{!! $vitTarget !!}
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
