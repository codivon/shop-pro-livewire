{{-- ============================================================
    VITRIN Theme — B-40 واژه‌نامه (فول‌عرض دو ستونه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > stitle + grid gc2 > واژه/تعریف
    داده: واژه‌ها از گزینه‌های slot1..4 (واژه/تعریف) — مدل GlossaryTerm در هسته نیست
    گزینه‌ها: show_title/title, stitle_icon/color, slot*_term/definition,
              count, cols, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 4));
    $vitCols  = max(1, (int) $widget->option('cols', 2));

    $vitTerms = collect();
    for ($vitI = 1; $vitI <= 8 && $vitTerms->count() < $vitCount; $vitI++) {
        $vitTerm = trim((string) vitrin_copt($widget, 'slot' . $vitI . '_term', ''));
        if ($vitTerm === '') continue;
        $vitTerms->push([
            'term' => $vitTerm,
            'definition' => trim((string) vitrin_copt($widget, 'slot' . $vitI . '_definition', '')),
        ]);
    }

    $vitHalf = (int) ceil($vitTerms->count() / 2);
    $vitCol1 = $vitTerms->slice(0, $vitHalf)->values();
    $vitCol2 = $vitTerms->slice($vitHalf)->values();
@endphp
@if($vitTerms->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            {!! vitrin_wfull_head($widget, 'واژه‌نامه', 'book', 'red') !!}
            <div class="grid gc{{ $vitCols }}">
                <div class="col">
                    @foreach($vitCol1 as $vitLoop => $vitTerm)
                        <div class="{{ $vitLoop < $vitCol1->count() - 1 ? 'mb10' : '' }}">
                            <div class="fs12 fw8 red">{{ $vitTerm['term'] }}</div>
                            <div class="fs11 sub">{{ $vitTerm['definition'] }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="col">
                    @foreach($vitCol2 as $vitLoop => $vitTerm)
                        <div class="{{ $vitLoop < $vitCol2->count() - 1 ? 'mb10' : '' }}">
                            <div class="fs12 fw8 red">{{ $vitTerm['term'] }}</div>
                            <div class="fs11 sub">{{ $vitTerm['definition'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
