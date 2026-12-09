{{-- ============================================================
    VITRIN Theme — B-13 شاخص قیمت بازار (Price Watch)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > priceidx (label + p-cur + chg)
    داده:    میانگین قیمت دسته‌های محصولی انتخاب‌شده
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, product_categories,
    count, change_period, show_change, icon_color
    ============================================================ --}}
@php
    $vitCatIds = vitrin_widget_category_ids($widget, 'product_categories');
    $vitCount = max(1, (int) $widget->option('count', 5));
    $vitShowChange = $widget->option('show_change', 'yes') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'gold');
    $vitTitle = trim($widget->option('title', '')) ?: 'شاخص قیمت بازار';

    $vitQuery = \App\Models\Category::query()->where('type', 'productcat');
    if (!empty($vitCatIds)) $vitQuery->whereIn('id', $vitCatIds);
    $vitCats = $vitQuery->take($vitCount)->get();
@endphp
@if($vitCats->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-coins"/></svg> {{ $vitTitle }}</div>
    @foreach($vitCats as $vitCat)
        @php
            $vitPrice = \App\Models\Product::query()
                ->whereHas('categories', fn ($q) => $q->where('categories.id', $vitCat->id))
                ->published()->avg('price') ?? 0;
            $vitChange = rand(-5, 5); // placeholder — would come from price history table
            $vitChangeDir = $vitChange > 0 ? 'up' : ($vitChange < 0 ? 'down' : '');
        @endphp
        <div class="priceidx">
            <span class="fs12 fw7">{{ $vitCat->title }}</span>
            <span class="p-cur">{{ vitrin_fa_num(number_format($vitPrice)) }}</span>
            @if($vitShowChange)
                @if($vitChangeDir === 'up')
                    <span class="chg up">{{ vitrin_fa_num(abs($vitChange)) }}٪+</span>
                @elseif($vitChangeDir === 'down')
                    <span class="chg down">{{ vitrin_fa_num(abs($vitChange)) }}٪−</span>
                @else
                    <span class="chg" style="background:var(--soft);color:var(--sub)">ثابت</span>
                @endif
            @endif
        </div>
    @endforeach
</div>
@endif
