{{-- ============================================================
    VITRIN Theme — B-40 واژه‌نامه (Glossary)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > term (fs12 fw8 + fs11 sub)
    داده:    App\Models\GlossaryTerm یا terms از option
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, count, sort_order,
    as_accordion, max_def_length, icon_color
    ============================================================ --}}
@php
    $vitCount = max(1, (int) $widget->option('count', 5));
    $vitSort = $widget->option('sort_order', 'recent');
    $vitAccordion = $widget->option('as_accordion', 'no') === 'yes';
    $vitMaxLen = (int) $widget->option('max_def_length', 120);
    $vitIconColor = $widget->option('icon_color', 'red');
    $vitTitle = trim($widget->option('title', '')) ?: 'واژه‌نامه';

    $vitTerms = collect();
    if (class_exists(\App\Models\GlossaryTerm::class)) {
        $vitQuery = \App\Models\GlossaryTerm::query();
        if ($vitSort === 'alphabetical') $vitQuery->orderBy('term');
        elseif ($vitSort === 'random') $vitQuery->inRandomOrder();
        else $vitQuery->latest();
        $vitTerms = $vitQuery->take($vitCount)->get();
    }
@endphp
@if($vitTerms->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-book"/></svg> {{ $vitTitle }}</div>
    @foreach($vitTerms as $vitLoop => $vitTerm)
        @php $vitDef = mb_substr($vitTerm->definition, 0, $vitMaxLen); @endphp
        <div class="{{ $vitLoop < $vitTerms->count() - 1 ? 'mb10' : '' }}" {{ $vitAccordion ? 'data-accordion' : '' }}>
            <div class="fs12 fw8 {{ $vitIconColor }}">{{ $vitTerm->term }}</div>
            <div class="fs11 sub">{{ $vitDef }}</div>
        </div>
    @endforeach
</div>
@endif
