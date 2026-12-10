{{-- ============================================================
    VITRIN Theme — b48-sidebar-poll — نظرسنجی (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — pollrow با data-poll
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
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    /* گزینه‌ها — هر خط: «متن گزینه | وزن درصدی» (وزن اختیاری) */
    $vitRaw = trim((string) vitrin_copt($widget, 'poll_options', ''));
    $vitLines = array_filter(array_map('trim', explode("\n", $vitRaw)));
    $vitTotal = 0;
    $vitParsed = [];
    foreach ($vitLines as $vitLine) {
        $vitParts = explode('|', $vitLine, 2);
        $vitLabel = trim($vitParts[0]);
        if ($vitLabel === '') {
            continue;
        }
        $vitWeight = isset($vitParts[1]) ? max(0, (int) trim($vitParts[1])) : rand(10, 50);
        $vitParsed[] = ['label' => $vitLabel, 'weight' => $vitWeight];
        $vitTotal += $vitWeight;
    }
    $vitQuestion = trim((string) vitrin_copt($widget, 'question', ''));
    $vitShowPct = $widget->option('show_percent', 'yes') === 'yes';
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'نظرسنجی'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'target'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" data-poll{!! $vitStyleAttr !!}>
    <div class="stitle"><svg class="ic ic16 orange"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @if($vitQuestion)
        <div class="fs13 fw8 mb10">{{ $vitQuestion }}</div>
    @endif
    @foreach($vitParsed as $vitOpt)
        @php $vitPct = $vitTotal > 0 ? round($vitOpt['weight'] / $vitTotal * 100) : 0; @endphp
        <button class="pollrow{{ $loop->last ? '' : ' mb8' }}">
            <span class="fill" data-w="{{ $vitPct }}"></span>
            <span>{{ $vitOpt['label'] }}</span>
            @if($vitShowPct)
                <span class="pct">{{ vitrin_fa_num($vitPct) }}٪</span>
            @endif
        </button>
    @endforeach
</div>
