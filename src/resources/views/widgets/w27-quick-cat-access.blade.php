{{-- ============================================================
    VITRIN Theme — W-27 دسترسی سریع به دسته‌ها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-27) — sec-head استاندارد +
              grid gc6 از .catcircle با دایرهٔ کوچک ۶۰ پیکسلی.
    گزینه‌ها:  head + product_categories/count (لایهٔ helpers) + show_icons
    داده:     vitrin_widget_product_categories($widget) — title/image/icon/slug
              لینک دسته: front.products.category (slug)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $cats = vitrin_widget_product_categories($widget);

    $vitIcons = $widget->option('show_icons', 'yes') === 'yes';
    $vitCols = (int) $widget->option('cols', 6) ?: 6;
    $vitSoft  = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp
@if(count($cats))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'دسترسی سریع به دسته‌ها', 'با یک کلیک وارد بازار مورد علاقه‌ات شو', 'zap') !!}
        <div class="grid gc{{ max(3, min(8, $vitCols)) }}">
          @foreach($cats as $cat)
            <a class="catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}">
              @if($vitIcons)
                <span class="cimg {{ $vitSoft[$loop->index % count($vitSoft)] }}" style="width:60px;height:60px">
                  @if($cat->image)
                    {{-- فاز ۲۸۵ — نسخهٔ پاسخگو ۱۴۰×۱۴۰ cover (دایرهٔ ۶۰px + رتینا) --}}
                    <img src="{{ vitrin_img($cat->image, 140, 140, true) }}" width="140" height="140" alt="{{ $cat->title }}"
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
        </div>
      </div>
    </section>
@endif
