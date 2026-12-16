{{-- ============================================================
    NexusTheme — W-27 دسترسی سریع به دسته‌ها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-catgrid از nx-catcircle
              با دایرهٔ کوچک ۶۰ پیکسلی قالب NEXSU.
    گزینه‌ها:  head + product_categories/count (لایهٔ helpers) + show_icons + cols
    داده:     nexus_widget_product_categories($widget) — title/image/icon/slug
              لینک دسته: front.products.category (slug)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $cats = nexus_widget_product_categories($widget);
    $head = nexus_head_data($widget, 'دسترسی سریع به دسته‌ها', 'با یک کلیک وارد بازار مورد علاقه‌ات شو', 'zap');

    $vitIcons = $widget->option('show_icons', 'yes') === 'yes';
    $vitCols = (int) $widget->option('cols', 6) ?: 6;
@endphp
@if(count($cats))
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
        <div class="nx-catgrid nx-catgrid-{{ max(3, min(6, $vitCols)) }}">
          @foreach($cats as $cat)
            <a class="nx-catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}">
              @if($vitIcons)
                <span class="nx-catcircle-img" data-hue="{{ ($loop->index % 5) }}" style="width:60px;height:60px">
                  @if($cat->image)
                    {{-- نسخهٔ پاسخگو ۱۴۰×۱۴۰ cover (دایرهٔ ۶۰px + رتینا) --}}
                    <img src="{{ nexus_img($cat->image, 140, 140, true) }}" width="140" height="140" alt="{{ $cat->title }}"
                         loading="lazy" decoding="async">
                  @else
                    <svg width="22" height="22"><use href="#i-{{ nexus_cat_icon($cat->icon) }}"/></svg>
                  @endif
                </span>
              @endif
              <span class="nx-catcircle-label">{{ $cat->title }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
