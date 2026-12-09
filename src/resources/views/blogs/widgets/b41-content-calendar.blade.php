{{-- ============================================================
    VITRIN Theme — B-41 تقویم محتوایی هفته
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc4 > card p14 tc
    داده: برنامهٔ هفته از گزینه‌های slot1..4 (روز/عنوان/زیرعنوان/رنگ)
    گزینه‌ها: sec-head*, slot*_day/title/sub/color, count, grid_cols, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 4));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 4));

    $vitCards = collect();
    for ($vitI = 1; $vitI <= 8 && $vitCards->count() < $vitCount; $vitI++) {
        $vitDay = trim((string) vitrin_copt($widget, 'slot' . $vitI . '_day', ''));
        $vitCardTitle = trim((string) vitrin_copt($widget, 'slot' . $vitI . '_title', ''));
        if ($vitDay === '' && $vitCardTitle === '') continue;
        $vitCards->push([
            'day'   => $vitDay,
            'title' => $vitCardTitle,
            'sub'   => trim((string) vitrin_copt($widget, 'slot' . $vitI . '_sub', '')),
            'color' => (string) (vitrin_copt($widget, 'slot' . $vitI . '_color', '') ?: 'red'),
        ]);
    }
@endphp
@if($vitCards->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'تقویم محتوایی هفته', 'بدانید هر روز چه چیزی منتشر می‌شود', 'calendar') !!}
        <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ min($vitCols, $vitCards->count()) }},1fr)">
            @foreach($vitCards as $vitCard)
                <div class="card p14 tc">
                    @if($vitCard['day'])
                        <span class="badge b-{{ $vitCard['color'] }} mb8">{{ $vitCard['day'] }}</span>
                    @endif
                    <div class="fs12 fw8 {{ $vitCard['day'] ? 'mt6' : '' }}">{{ $vitCard['title'] }}</div>
                    @if($vitCard['sub']) <div class="fs11 sub mt4">{{ $vitCard['sub'] }}</div> @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
