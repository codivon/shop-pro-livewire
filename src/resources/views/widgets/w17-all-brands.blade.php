{{-- ============================================================
    VITRIN Theme — W-17 همه برندها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-17) — sec-head استاندارد (با sec-more)
              + grid gc6 از کارت‌های .brandcard (تصویر + .bname).
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link/title_link_text)
              + count + show_name
    داده:     vitrin_widget_brands($widget) — name/image/slug
              لینک برند: front.brands.show (slug)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $brands = vitrin_widget_brands($widget);
    $vitShowName = $widget->option('show_name', 'yes') === 'yes';
@endphp
@if(count($brands))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'همه برندها', 'برندهای معتبر دنیا یک‌جا', 'store') !!}
        <div class="grid gc6">
          @foreach($brands as $brand)
            <a class="brandcard" href="{{ route('front.brands.show', ['brand' => $brand]) }}">
              @if($brand->image)
                <img src="{{ asset($brand->image) }}" alt="{{ $brand->name }}" loading="lazy" decoding="async">
              @endif
              @if($vitShowName || !$brand->image)
                <span class="bname">{{ $brand->name }}</span>
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
