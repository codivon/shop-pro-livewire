{{-- ============================================================
    VITRIN Theme — B-13 شاخص قیمت بازار (Price Watch)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > priceidx (label + p-cur + chg)
    داده:    میانگین قیمتِ مؤثرِ کالاهای دسته‌های انتخاب‌شده
             فاز ۲۶۴ اصلاحیه ۲ — جدول products ستون price ندارد؛
             قیمت‌ها در جدول prices هستند (regular_price / discount_price).
             «قیمت مؤثر» = اگر تخفیف فعال است discount_price وگرنه regular_price
             (همان فرمول syncStockAndMinPrice در مدل Product).
             درصد تغییر هم واقعی است: مقایسه با میانگین ثبت‌شده‌های
             جدول price_changes در بازهٔ change_period روز گذشته.
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, product_categories,
    count, change_period, show_change, icon_color
    ============================================================ --}}
@php
    $vitCatIds = vitrin_widget_category_ids($widget, 'product_categories');
    $vitCount = max(1, (int) $widget->option('count', 5));
    $vitShowChange = $widget->option('show_change', 'yes') === 'yes';
    $vitPeriod = max(1, (int) $widget->option('change_period', 7));
    $vitIconColor = $widget->option('icon_color', 'gold');
    $vitTitle = trim($widget->option('title', '')) ?: 'شاخص قیمت بازار';

    $vitQuery = \App\Models\Category::query()->where('type', 'productcat');
    if (!empty($vitCatIds)) $vitQuery->whereIn('id', $vitCatIds);
    $vitCats = $vitQuery->take($vitCount)->get();

    /* میانگین قیمت مؤثر هر دسته + میانگین تاریخچهٔ هر دسته —
       همه در ۳ کوئری (کش ۵ دقیقه‌ای با vitrin_widget_remember) */
    $vitIdx = vitrin_widget_remember($widget, 'priceidx.' . $vitCount . '.' . $vitPeriod, function () use ($vitCats, $vitShowChange, $vitPeriod) {
        $vitAvgNow = collect();
        $vitAvgPast = collect();

        if ($vitCats->count()) {
            $vitCatIdList = $vitCats->pluck('id');

            /* کالاهای منتشرشدهٔ این دسته‌ها — همان scope published (شامل publish_date) */
            $vitProductIds = \App\Models\Product::query()
                ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $vitCatIdList))
                ->published()
                ->pluck('id');

            if ($vitProductIds->count()) {
                /* میانگین قیمتِ مؤثر ردیف‌های قابل‌فروش (موجود، منتشرشده) از جدول prices */
                $vitAvgNow = \Illuminate\Support\Facades\DB::table('prices')
                    ->join('category_product', 'category_product.product_id', '=', 'prices.product_id')
                    ->whereIn('prices.product_id', $vitProductIds)
                    ->whereIn('category_product.category_id', $vitCatIdList)
                    ->where('prices.published', 1)
                    ->whereNull('prices.deleted_at')
                    ->where('prices.stock', '>', 0)
                    ->groupBy('category_product.category_id')
                    ->selectRaw("category_product.category_id as cid, AVG(IF(prices.discount_expire_at IS NULL OR DATE(prices.discount_expire_at) > NOW(), prices.discount_price, prices.regular_price)) as avg_price")
                    ->pluck('avg_price', 'cid');

                /* میانگین قیمت ثبت‌شدهٔ بازهٔ گذشته از تاریخچهٔ price_changes */
                if ($vitShowChange) {
                    $vitAvgPast = \Illuminate\Support\Facades\DB::table('price_changes')
                        ->join('category_product', 'category_product.product_id', '=', 'price_changes.product_id')
                        ->whereIn('price_changes.product_id', $vitProductIds)
                        ->whereIn('category_product.category_id', $vitCatIdList)
                        ->where('price_changes.created_at', '>=', now()->subDays($vitPeriod))
                        ->groupBy('category_product.category_id')
                        ->selectRaw("category_product.category_id as cid, AVG(price_changes.price) as avg_price")
                        ->pluck('avg_price', 'cid');
                }
            }
        }

        return ['now' => $vitAvgNow, 'past' => $vitAvgPast];
    });
@endphp
@if($vitCats->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-coins"/></svg> {{ $vitTitle }}</div>
    @foreach($vitCats as $vitCat)
        @php
            $vitPrice = (float) ($vitIdx['now'][$vitCat->id] ?? 0);
            $vitPast = isset($vitIdx['past'][$vitCat->id]) ? (float) $vitIdx['past'][$vitCat->id] : null;
            /* تغییر٪ = مقایسهٔ میانگین فعلی با میانگین تاریخچهٔ بازه — بدون دادهٔ تاریخچه = «ثابت» */
            $vitChange = ($vitPrice > 0 && $vitPast > 0 && abs($vitPrice - $vitPast) >= 0.5)
                ? (int) round((($vitPrice - $vitPast) / $vitPast) * 100)
                : 0;
            $vitChangeDir = $vitChange > 0 ? 'up' : ($vitChange < 0 ? 'down' : '');
        @endphp
        <div class="priceidx">
            <span class="fs12 fw7">{{ $vitCat->title }}</span>
            <span class="p-cur">{{ $vitPrice > 0 ? vitrin_fa_num(number_format($vitPrice)) : '—' }}</span>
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
