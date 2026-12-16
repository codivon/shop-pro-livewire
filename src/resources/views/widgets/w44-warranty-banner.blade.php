{{-- ============================================================
    NexusTheme — W-44 گارانتی و ضمانت (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید nx-wgrid-3 — بنر تصویری → nx-wbanner؛ بنر متنی →
              کارت خطی nx-card با آیکون‌باکس nx-wico + عنوان/توضیح.
    داده:     nexus_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → آیتم خطی (عنوان/توضیح) با آیکون/رنگ
              چرخشی. فال‌بک: fallback_image (الگوی w04).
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

    /* آیکون/رنگ هر آیتم به ترتیب (آیکون‌های اسپرایت نکسو) */
    $vitIcons = [
        ['i-shield',  'nx-wico--green'],
        ['i-refresh', 'nx-wico--amber'],
        ['i-wrench',  'nx-wico--magenta'],
    ];
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if(count($vitBanners))
          <div class="nx-wgrid nx-wgrid-3" data-reveal>
            @foreach($vitBanners as $banner)
              @php $vitIco = $vitIcons[$loop->index % count($vitIcons)]; @endphp
              @if($banner->image)
                <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                   aria-label="{{ $banner->title ?: 'گارانتی' }}">
                  <img src="{{ nexus_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'گارانتی' }}"
                       style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
              @else
                <div class="nx-card nx-card-pad flex aic" style="gap:12px">
                  <span class="nx-wico {{ $vitIco[1] }}"><svg width="20" height="20"><use href="#{{ $vitIco[0] }}"/></svg></span>
                  <div style="min-width:0">
                    <div style="font-size:13.5px;font-weight:800;line-height:1.6">{{ $banner->title ?: 'ضمانت فروشگاه' }}</div>
                    @if(trim((string) $banner->description) !== '')
                      <div style="font-size:12px;color:var(--text-2);line-height:1.9;margin-top:4px">{{ $banner->description }}</div>
                    @endif
                  </div>
                </div>
              @endif
            @endforeach
          </div>
        @else
          <a class="nx-wbanner" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="گارانتی">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="گارانتی"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
