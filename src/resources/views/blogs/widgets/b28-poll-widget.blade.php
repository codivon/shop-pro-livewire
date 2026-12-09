{{-- ============================================================
    VITRIN Theme — B-28 نظرسنجی هفته (فول‌عرض)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull[data-poll] > pollrow
    داده: گزینه‌های دلخواه ویجت (slot1..4_text + weight) — مدل Poll در هسته نیست
    رفتار رأی: JS قالب (initPolls) — با کلیک، نوارها با درصد پر می‌شوند
    گزینه‌ها: title, subtitle, badge_text, slot*_text/weight, icon, head_color, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitTitle = trim($widget->option('title', '')) ?: 'نظرسنجی هفته';
    $vitSub   = trim(vitrin_copt($widget, 'subtitle', ''));
    $vitBadge = trim(vitrin_copt($widget, 'badge_text', ''));
    $vitIcon  = (string) ($widget->option('icon', '') ?: 'target');
    $vitColor = (string) ($widget->option('head_color', '') ?: 'orange');

    $vitOptions = collect();
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        $vitText = trim((string) vitrin_copt($widget, 'slot' . $vitI . '_text', ''));
        if ($vitText === '') continue;
        $vitOptions->push(['text' => $vitText, 'weight' => max(0, (int) vitrin_copt($widget, 'slot' . $vitI . '_weight', 1))]);
    }
    $vitTotal = max(1, $vitOptions->sum('weight'));
@endphp
@if($vitOptions->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull" data-poll>
            <div class="row between wrap-f g14 mb12">
                <div class="row g10">
                    <span class="sec-ico soft-{{ $vitColor }}"><svg class="ic ic18"><use href="#i-{{ $vitIcon }}"/></svg></span>
                    <div><h2 class="sec-title">{{ $vitTitle }}</h2>@if($vitSub) <div class="sec-sub">{{ $vitSub }}</div> @endif</div>
                </div>
                @if($vitBadge) <span class="badge b-soft-ink">{{ $vitBadge }}</span> @endif
            </div>
            @foreach($vitOptions as $vitLoop => $vitOpt)
                @php $vitPct = (int) round(($vitOpt['weight'] / $vitTotal) * 100); @endphp
                <button type="button" class="pollrow {{ $vitLoop < $vitOptions->count() - 1 ? 'mb8' : '' }}">
                    <span class="fill" data-w="{{ $vitPct }}"></span>
                    <span>{{ $vitOpt['text'] }}</span>
                    <span class="pct">{{ vitrin_fa_num($vitPct) }}٪</span>
                </button>
            @endforeach
        </div>
    </div>
</section>
@endif
