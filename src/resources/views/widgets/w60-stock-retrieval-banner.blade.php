{{-- ============================================================
    NexusTheme — W-60 استوک‌برد و تحویل دستگاه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  بنر تصویری → nx-wbanner؛ بنر متنی → جعبهٔ CTA
              nx-wcta nx-wcta--dark (آیکون‌باکس کهربایی + عنوان/توضیح +
              دکمهٔ کاغذی nx-btn--paper).
    داده:     nexus_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → CTA قالب. فال‌بک: fallback_image.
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
                 aria-label="{{ $banner->title ?: 'استوک‌برد' }}">
                <img src="{{ nexus_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->title ?: 'استوک‌برد و تحویل دستگاه' }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @else
              <a class="nx-wcta nx-wcta--dark" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px"
                 aria-label="{{ $banner->title ?: 'دستگاه قدیمی‌ات را بده، تخفیف بگیر' }}">
                <span class="nx-wcta-ico" style="background:var(--amber-dim);color:var(--amber)"><svg width="20" height="20"><use href="#i-return"/></svg></span>
                <div class="nx-wcta-main">
                  <span class="nx-wcta-title">{{ $banner->title ?: 'دستگاه قدیمی‌ات را بده، تخفیف بگیر' }}</span>
                  @if(trim((string) $banner->description) !== '')
                    <span class="nx-wcta-sub">{{ $banner->description }}</span>
                  @endif
                </div>
                <span class="nx-btn nx-btn--paper nx-btn--sm" style="position:relative;z-index:2">ارزیابی کن</span>
              </a>
            @endif
          @endforeach
        @else
          <a class="nx-wbanner" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="استوک‌برد">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="استوک‌برد"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
