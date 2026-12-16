{{-- ============================================================
    NexusTheme — W-17 همه برندها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-brandsgrid از کارت‌های
              nx-brandcard قالب NEXSU (تصویر + nx-bname).
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link/title_link_text)
              + count + show_name
    داده:     nexus_widget_brands($widget) — name/image/slug
              لینک برند: front.brands.show (slug)
    فال‌بک:   بدون برند در دیتابیس → ۱۲ کارت متنی برندهای نمونه
              (nx-brandcard بدون تصویر).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $brands = nexus_widget_brands($widget);
    $head   = nexus_head_data($widget, 'همه برندها', 'برندهای معتبر دنیا یک‌جا', 'store');
    $vitShowName = $widget->option('show_name', 'yes') === 'yes';

    /* فال‌بک محتوایی — بدون برند، کارت‌های متنی نمونه */
    $vitFallback = $brands->isEmpty();
    $vitFallbackBrands = [
        'اپل', 'سامسونگ', 'شیائومی', 'هوآوی', 'رنسو', 'انرژیزر',
        'جی‌بی‌ال', 'انکر', 'لاجیتک', 'ال‌جی', 'سونی', 'نوکیا',
    ];
@endphp
@if(count($brands) || $vitFallback)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title"@if($head['color'] !== '') data-hue="{{ $head['color'] }}"@endif>
              <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $head['icon'] }}"></use></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
              </div>
            </div>
            @if($head['link'] !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-brandsgrid">
          @if(count($brands))
            @foreach($brands as $brand)
              <a class="nx-brandcard" href="{{ route('front.brands.show', ['brand' => $brand]) }}">
                @if($brand->image)
                  <img src="{{ nexus_img($brand->image, 200, 200) }}" alt="{{ $brand->name }}" loading="lazy" decoding="async">
                @endif
                @if($vitShowName || !$brand->image)
                  <span class="nx-bname">{{ $brand->name }}</span>
                @endif
              </a>
            @endforeach
          @else
            @foreach($vitFallbackBrands as $vitBrand)
              <a class="nx-brandcard" href="#">
                <span class="nx-bname">{{ $vitBrand }}</span>
              </a>
            @endforeach
          @endif
        </div>
      </div>
    </section>
@endif
