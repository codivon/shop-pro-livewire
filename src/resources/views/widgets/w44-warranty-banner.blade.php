{{-- ============================================================
    VITRIN Theme — W-44 گارانتی و ضمانت
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-44) — grid gc3 با آیتم‌های .iconline
              (ico رنگی + t1/t2).
    داده:     vitrin_widget_banners($widget) — بنر دارای تصویر → جعبهٔ تصویری
              (الگوی w04)؛ بنر متنی → iconline قالب (t1=عنوان، t2=توضیح) با
              آیکون/رنگ چرخشی قالب. فال‌بک: fallback_image (الگوی w04).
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

    /* آیکون/رنگ‌های قالب W-44 به ترتیب */
    $vitIcons = [
        ['i-shield',  'soft-green'],
        ['i-refresh', 'soft-orange'],
        ['i-wrench',  'soft-red'],
    ];
@endphp
@if(count($vitBanners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if(count($vitBanners))
          <div class="grid gc3">
            @foreach($vitBanners as $banner)
              @php $vitIco = $vitIcons[$loop->index % count($vitIcons)]; @endphp
              @if($banner->image)
                <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}"
                   aria-label="{{ $banner->title ?: 'گارانتی' }}">
                  <img src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'گارانتی' }}"
                       style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
              @else
                <div class="iconline">
                  <span class="ico {{ $vitIco[1] }}"><svg class="ic ic20"><use href="#{{ $vitIco[0] }}"/></svg></span>
                  <div class="grow">
                    <div class="t1">{{ $banner->title ?: 'ضمانت اوپاشاپ' }}</div>
                    @if(trim((string) $banner->description) !== '')
                      <div class="t2">{{ $banner->description }}</div>
                    @endif
                  </div>
                </div>
              @endif
            @endforeach
          </div>
        @else
          <a class="bbox" href="#"{!! $vitTarget !!} style="border-radius:{{ $vitRadius }}px{{ $vitHeight > 0 ? ';height:' . $vitHeight . 'px' : '' }}" aria-label="گارانتی">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="گارانتی"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endif
      </div>
    </section>
@endif
