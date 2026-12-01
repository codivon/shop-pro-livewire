{{-- ============================================================
    VITRIN Theme — W-02 نوار دسته‌بندی‌های دایره‌ای
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-02) — .rail.pw-6[data-rail] با
              .catcircle (.cimg + .clabel). سربرگ ندارد (طبق قالب).
    موتور ریل: theme.js → initRails روی .rail-track.
    گزینه‌ها:  product_categories/count (لایهٔ helpers) + show_icons + icon_size
    داده:     vitrin_widget_product_categories($widget) — title/image/icon/slug
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $cats = vitrin_widget_product_categories($widget);

    $vitIcons = $widget->option('show_icons', 'yes') === 'yes';
    $vitSize  = max(48, (int) $widget->option('icon_size', 88) ?: 88);
    $vitDisplay = $widget->option('display', 'rail') === 'grid' ? 'grid' : 'rail';
    $vitCols    = (int) $widget->option('cols', 6) ?: 6;
    $vitSoft  = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp
@if(count($cats))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($vitDisplay === 'grid')
        {{-- فاز ۲۲۶ — حالت گرید چندردیفه (مثل «دسته‌بندی‌های پرطرفدار» نسخهٔ ۲ صفحهٔ اصلی قالب) --}}
        <div class="grid gc{{ max(3, min(8, $vitCols)) }}">
        @else
        <div class="rail pw-6" data-rail>
          <div class="rail-track">
        @endif
            @foreach($cats as $cat)
              <a class="catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}">
                @if($vitIcons)
                  <span class="cimg {{ $vitSoft[$loop->index % count($vitSoft)] }}" style="width:{{ $vitSize }}px;height:{{ $vitSize }}px">
                    @if($cat->image)
                      <img src="{{ asset($cat->image) }}" alt="{{ $cat->title }}"
                           loading="lazy" decoding="async"
                           style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                    @else
                      <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($cat->icon) }}"/></svg>
                    @endif
                  </span>
                @endif
                <span class="clabel">{{ $cat->title }}</span>
              </a>
            @endforeach
        @if($vitDisplay !== 'grid')
          </div>
        @endif
        </div>
      </div>
    </section>
@endif
