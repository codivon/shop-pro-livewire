{{-- ============================================================
    NexusTheme — W-13 کاشی‌های دسته‌بندی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-catgrid از کاشی‌های
              nx-catcircle قالب NEXSU (با شمارش کالا و زیرشاخه‌ها).
    گزینه‌ها:  head + product_categories/count (لایهٔ helpers) +
              show_counts (شمارش کالا) + show_subcats (۳ زیرشاخهٔ اول) +
              tile_bg (soft → پالت رنگی چرخشی، white → خنثی) + cols
    داده:     nexus_widget_product_categories($widget) — children برای زیرشاخه‌ها
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $cats = nexus_widget_product_categories($widget);
    $head = nexus_head_data($widget, 'همه دسته‌بندی‌ها', 'هر چه لازم داری، این‌جا دسته‌بندی شده', 'grid');

    $vitCounts = $widget->option('show_counts', 'yes') === 'yes';
    $vitSubs   = $widget->option('show_subcats', 'yes') === 'yes';
    $vitSoftTile = $widget->option('tile_bg', 'soft') === 'soft';
    $vitCols = (int) $widget->option('cols', 5) ?: 5;

    if ($vitCounts && count($cats)) {
        $cats->loadCount('products');
    }
    if ($vitSubs && count($cats)) {
        $cats->load(['children' => fn ($q) => $q->select('id', 'category_id', 'title', 'ordering')->orderBy('ordering')]);
    }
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
              <span class="nx-catcircle-img" @if($vitSoftTile) data-hue="{{ ($loop->index % 5) }}" @endif
                    style="width:96px;height:96px">
                @if($cat->image)
                  {{-- نسخهٔ پاسخگو ۳۲۰×۳۲۰ cover --}}
                  <img src="{{ nexus_img($cat->image, 320, 320, true) }}" width="320" height="320" alt="{{ $cat->title }}"
                       loading="lazy" decoding="async">
                @else
                  <svg width="26" height="26"><use href="#i-{{ nexus_cat_icon($cat->icon) }}"/></svg>
                @endif
              </span>
              <span class="nx-catcircle-label">{{ $cat->title }}</span>
              @if($vitCounts && (int) $cat->products_count > 0)
                <span class="nx-catcircle-count">{{ nexus_fa_num($cat->products_count) }} کالا</span>
              @endif
              @if($vitSubs && $cat->children->count())
                <span class="nx-catcircle-sub">{{ $cat->children->take(3)->pluck('title')->implode('، ') }}</span>
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
