{{-- ============================================================
    NexusTheme — b51-sidebar-glossary — واژه‌نامه (سایدبار)
    زبان طراحی NEXSU: nx-side-card + واژه/تعریف با تُن ولت (قالب).
    منطق قدیمی حفظ شده: glossary_terms + max_def_length.
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }

    /* اصطلاح‌ها — هر خط: «اصطلاح | تعریف» */
    $vitRaw = trim((string) nexus_copt($widget, 'glossary_terms', ''));
    $vitLines = array_filter(array_map('trim', explode("\n", $vitRaw)));
    $vitTerms = [];
    foreach ($vitLines as $vitLine) {
        $vitParts = explode('|', $vitLine, 2);
        if (count($vitParts) === 2 && trim($vitParts[0]) !== '') {
            $vitTerms[] = ['term' => trim($vitParts[0]), 'def' => trim($vitParts[1])];
        }
    }
    $vitMaxLen = (int) $widget->option('max_def_length', 120);
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'واژه‌نامه'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'book'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['book' => 'news', 'news' => 'news', 'file' => 'file', 'help' => 'help'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'news' }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitTerms as $vitIdx => $vitT)
        <div class="{{ $vitIdx < count($vitTerms) - 1 ? 'nxb-mb' : '' }}">
            <div class="nxb-gloss-t">{{ $vitT['term'] }}</div>
            <div class="nxb-gloss-d">{{ mb_substr($vitT['def'], 0, $vitMaxLen) }}{{ mb_strlen($vitT['def']) > $vitMaxLen ? '…' : '' }}</div>
        </div>
    @endforeach
</div>
