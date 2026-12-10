{{-- ============================================================
    VITRIN Theme — b51-sidebar-glossary — واژه‌نامه (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — اصطلاح/تعریف تک‌ستونی
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) vitrin_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }

    /* اصطلاح‌ها — هر خط: «اصطلاح | تعریف» */
    $vitRaw = trim((string) vitrin_copt($widget, 'glossary_terms', ''));
    $vitLines = array_filter(array_map('trim', explode("\n", $vitRaw)));
    $vitTerms = [];
    foreach ($vitLines as $vitLine) {
        $vitParts = explode('|', $vitLine, 2);
        if (count($vitParts) === 2 && trim($vitParts[0]) !== '') {
            $vitTerms[] = ['term' => trim($vitParts[0]), 'def' => trim($vitParts[1])];
        }
    }
    $vitMaxLen = (int) $widget->option('max_def_length', 120);
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'واژه‌نامه'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'book'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitTerms as $vitIdx => $vitT)
        <div class="{{ $vitIdx < count($vitTerms) - 1 ? 'mb10' : '' }}">
            <div class="fs12 fw8 red">{{ $vitT['term'] }}</div>
            <div class="fs11 sub">{{ mb_substr($vitT['def'], 0, $vitMaxLen) }}{{ mb_strlen($vitT['def']) > $vitMaxLen ? '…' : '' }}</div>
        </div>
    @endforeach
</div>
