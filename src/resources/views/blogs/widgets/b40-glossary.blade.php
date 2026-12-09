{{-- ============================================================
    VITRIN Theme — B-40 واژه‌نامه (Glossary)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > term (fs12 fw8 + fs11 sub)
    داده:    فاز ۲۶۴ اصلاحیه ۲ — در هستهٔ سیستم مدل GlossaryTerm
             وجود ندارد؛ واژه‌ها از گزینهٔ دلخواهِ خود ویجت خوانده
             می‌شود (فیلد «glossary_terms»: هر خط «واژه|تعریف»).
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, glossary_terms,
    count, sort_order (as_entered / alphabetical), as_accordion,
    max_def_length, icon_color
    ============================================================ --}}
@php
    $vitCount = max(1, (int) $widget->option('count', 5));
    $vitSort = $widget->option('sort_order', 'as_entered');
    $vitAccordion = $widget->option('as_accordion', 'no') === 'yes';
    $vitMaxLen = (int) $widget->option('max_def_length', 120);
    $vitIconColor = $widget->option('icon_color', 'red');
    $vitTitle = trim($widget->option('title', '')) ?: 'واژه‌نامه';

    /* واژه‌نامه از تنظیمات ویجت — هر خط: «واژه|تعریف» */
    $vitTerms = collect();
    foreach (preg_split('/\r\n|\r|\n/', (string) $widget->option('glossary_terms', '')) as $vitLine) {
        $vitLine = trim($vitLine);
        if ($vitLine === '') continue;
        $vitParts = array_map('trim', explode('|', $vitLine, 2));
        $vitTerms->push([
            'term'       => $vitParts[0],
            'definition' => $vitParts[1] ?? '',
        ]);
    }
    if ($vitSort === 'alphabetical') {
        $vitTerms = $vitTerms->sortBy('term', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }
    $vitTerms = $vitTerms->take($vitCount);
@endphp
@if($vitTerms->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-book"/></svg> {{ $vitTitle }}</div>
    @foreach($vitTerms as $vitLoop => $vitTerm)
        @php $vitDef = mb_substr($vitTerm['definition'], 0, $vitMaxLen); @endphp
        <div class="{{ $vitLoop < $vitTerms->count() - 1 ? 'mb10' : '' }}" {{ $vitAccordion ? 'data-accordion' : '' }}>
            <div class="fs12 fw8 {{ $vitIconColor }}">{{ $vitTerm['term'] }}</div>
            <div class="fs11 sub">{{ $vitDef }}</div>
        </div>
    @endforeach
</div>
@endif
