{{-- ============================================================
    NexusTheme — b48-sidebar-poll — نظرسنجی (سایدبار)
    زبان طراحی NEXSU: nx-side-card + نوارهای نتایج nxb-pollrow با fill.
    منطق قدیمی عیناً حفظ شده: data-poll + وزن‌های گزینه‌ها + show_percent.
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
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    /* گزینه‌ها — هر خط: «متن گزینه | وزن درصدی» (وزن اختیاری) */
    $vitRaw = trim((string) nexus_copt($widget, 'poll_options', ''));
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
    $vitQuestion = trim((string) nexus_copt($widget, 'question', ''));
    $vitShowPct = $widget->option('show_percent', 'yes') === 'yes';
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'نظرسنجی'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'target'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['target' => 'percent', 'poll' => 'percent', 'chart' => 'trend', 'zap' => 'zap'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" data-poll {!! $vitStyleAttr !!}>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'percent' }}"/></svg> {{ $vitTitle }}</div>
    @if($vitQuestion)
        <div class="nxb-poll-q nxb-poll-q--side">{{ $vitQuestion }}</div>
    @endif
    @foreach($vitParsed as $vitOpt)
        @php $vitPct = $vitTotal > 0 ? round($vitOpt['weight'] / $vitTotal * 100) : 0; @endphp
        <button type="button" class="nxb-pollrow is-result{{ $loop->last ? '' : ' nxb-mb' }}">
            <span class="fill" data-w="{{ $vitPct }}"></span>
            <span>{{ $vitOpt['label'] }}</span>
            @if($vitShowPct)
                <span class="nxb-poll-pct">{{ nexus_fa_num($vitPct) }}٪</span>
            @endif
        </button>
    @endforeach
</div>
