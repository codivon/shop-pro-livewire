{{-- ============================================================
    VITRIN Theme — B-13 شاخص قیمت بازار (فول‌عرض دو ستونه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > sec-head + grid gc2 > priceidx
    داده: vitrin_price_index — میانگین «قیمت مؤثر» جدول prices هر دسته کالا
          (products ستون price ندارد) + تغییر٪ واقعی از price_changes
    گزینه‌ها: sec-head* (لینک مشاهده همه = title_link), product_categories,
              count, show_change, change_period, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 8));
    $vitShowChange = $widget->option('show_change', 'yes') === 'yes';
    $vitPeriod = max(1, (int) $widget->option('change_period', 7));

    $vitIdx = vitrin_price_index($widget, $vitCount, $vitPeriod, $vitShowChange);
    $vitRows = $vitIdx['cats']->map(function ($vitCat) use ($vitIdx) {
        $vitPrice = (float) ($vitIdx['now'][$vitCat->id] ?? 0);
        $vitPast = isset($vitIdx['past'][$vitCat->id]) ? (float) $vitIdx['past'][$vitCat->id] : null;
        $vitChange = ($vitPrice > 0 && $vitPast > 0 && abs($vitPrice - $vitPast) >= 0.5)
            ? (int) round((($vitPrice - $vitPast) / $vitPast) * 100)
            : 0;
        return ['cat' => $vitCat, 'price' => $vitPrice, 'change' => $vitChange];
    })->filter(fn ($vitRow) => $vitRow['price'] > 0)->take($vitCount)->values();

    /* دو ستون قالب: نصف ردیف‌ها در هر ستون */
    $vitHalf = (int) ceil($vitRows->count() / 2);
    $vitCol1 = $vitRows->slice(0, $vitHalf)->values();
    $vitCol2 = $vitRows->slice($vitHalf)->values();
@endphp
@if($vitRows->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            {!! vitrin_section_head($widget, 'شاخص قیمت بازار', 'میانگین قیمت گروه‌های کالایی؛ به‌روزرسانی روزانه', 'coins') !!}
            <div class="grid gc2">
                <div class="col">
                    @foreach($vitCol1 as $vitRow)
                        <div class="priceidx">
                            <span class="fs12 fw7">{{ $vitRow['cat']->title }}</span>
                            <span class="p-cur">{{ vitrin_fa_num(number_format($vitRow['price'])) }}</span>
                            @if($vitShowChange)
                                @if($vitRow['change'] > 0)
                                    <span class="chg up">{{ vitrin_fa_num(abs($vitRow['change'])) }}٪+</span>
                                @elseif($vitRow['change'] < 0)
                                    <span class="chg down">{{ vitrin_fa_num(abs($vitRow['change'])) }}٪−</span>
                                @else
                                    <span class="chg" style="background:var(--soft);color:var(--sub)">ثابت</span>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="col">
                    @foreach($vitCol2 as $vitRow)
                        <div class="priceidx">
                            <span class="fs12 fw7">{{ $vitRow['cat']->title }}</span>
                            <span class="p-cur">{{ vitrin_fa_num(number_format($vitRow['price'])) }}</span>
                            @if($vitShowChange)
                                @if($vitRow['change'] > 0)
                                    <span class="chg up">{{ vitrin_fa_num(abs($vitRow['change'])) }}٪+</span>
                                @elseif($vitRow['change'] < 0)
                                    <span class="chg down">{{ vitrin_fa_num(abs($vitRow['change'])) }}٪−</span>
                                @else
                                    <span class="chg" style="background:var(--soft);color:var(--sub)">ثابت</span>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
