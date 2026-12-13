{{-- ============================================================
    VITRIN Theme — W-13 کاشی‌های دسته‌بندی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-13) — sec-head استاندارد +
              grid gc5 از .catcircle (.cimg + .clabel).
    گزینه‌ها:  head + product_categories/count (لایهٔ helpers) +
              show_counts (شمارش کالا) + show_subcats (۳ زیرشاخهٔ اول) +
              tile_bg (soft → پالت رنگی چرخشی، white → سفید)
    داده:     vitrin_widget_product_categories($widget) — children برای زیرشاخه‌ها
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $cats = vitrin_widget_product_categories($widget);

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

    $vitSoft = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp
@if(count($cats))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'همه دسته‌بندی‌ها', 'هر چه لازم داری، این‌جا دسته‌بندی شده', 'grid') !!}
        <div class="grid gc{{ max(3, min(8, $vitCols)) }}">
          @foreach($cats as $cat)
            <a class="catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}">
              <span class="cimg @if($vitSoftTile) {{ $vitSoft[$loop->index % count($vitSoft)] }} @endif">
                @if($cat->image)
                  {{-- فاز ۲۸۵ — نسخهٔ پاسخگو ۳۲۰×۳۲۰ cover --}}
                  <img src="{{ vitrin_img($cat->image, 320, 320, true) }}" width="320" height="320" alt="{{ $cat->title }}"
                       loading="lazy" decoding="async"
                       style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                @else
                  <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($cat->icon) }}"/></svg>
                @endif
              </span>
              <span class="clabel">{{ $cat->title }}</span>
              @if($vitCounts && (int) $cat->products_count > 0)
                <span class="clabel" style="font-size:11px;font-weight:600;opacity:.7">{{ vitrin_fa_num($cat->products_count) }} کالا</span>
              @endif
              @if($vitSubs && $cat->children->count())
                <span style="font-size:11px;font-weight:500;color:var(--sub)">{{ $cat->children->take(3)->pluck('title')->implode('، ') }}</span>
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
