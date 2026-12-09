{{-- ============================================================
    VITRIN Theme — B-24 مجله در یک نگاه (اینفوگرافیک)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > infocard
    سه کارت قالب: bars (روند ماهانه واقعی از دیتابیس) / pie (درصد دلخواه) / steps
    گزینه‌ها: sec-head*, slot1_*, slot2_*, slot3_*, mt, mb
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* کارت ۱ — نمودار میله‌ای: مقالات منتشرشدهٔ ۶ ماه اخیر (واقعی از دیتابیس)
       اگر slot1_data خالی باشد، روند واقعی محاسبه می‌شود */
    $vitBarData = trim((string) vitrin_copt($widget, 'slot1_data', ''));
    if ($vitBarData === '') {
        $vitBarData = collect(range(5, 0))->map(function ($i) {
            return \App\Models\Post::published()
                ->where('created_at', '>=', now()->subMonths($i)->startOfMonth())
                ->where('created_at', '<', now()->subMonths($i - 1)->startOfMonth())
                ->count();
        })->implode(',');
    }
    $vitBars = collect(explode(',', $vitBarData))->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v);
    if ($vitBars->count() > 1 && $vitBars->max() > 0) {
        $vitBars = $vitBars->map(fn ($v) => (int) max(8, round(($v / $vitBars->max()) * 100)));
    }

    /* کارت ۲ — نمودار دایره‌ای (conic-gradient) */
    $vitPie = max(1, min(99, (int) $widget->option('slot2_data', 54)));

    /* کارت ۳ — مراحل */
    $vitStepsData = trim((string) vitrin_copt($widget, 'slot3_data', ''));
    $vitStepBadges = $vitStepsData !== '' ? explode(',', $vitStepsData) : ['۱', '۲', '۳'];
    $vitStepColors = ['b-red', 'b-gold', 'b-green'];
@endphp
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'مجله در یک نگاه', 'آمارهای بصری خوانندگان و محتوا', 'trend') !!}
        <div class="grid gc3">
            <div class="infocard">
                <div class="ifig">
                    <div class="bars">
                        @foreach($vitBars as $vitBar)
                            <i style="height:{{ $vitBar }}%"></i>
                        @endforeach
                    </div>
                </div>
                <div class="fs13 fw9">{{ vitrin_copt($widget, 'slot1_title', 'مقالات منتشرشده در ۶ ماه') }}</div>
                <div class="fs11 sub">{{ vitrin_copt($widget, 'slot1_desc', '') }}</div>
            </div>
            <div class="infocard">
                <div class="ifig">
                    <div style="width:86px;height:86px;border-radius:50%;background:conic-gradient(var(--green) 0 {{ $vitPie }}%,var(--line) {{ $vitPie }}% 100%);display:grid;place-items:center">
                        <span class="fs14 fw9 green" style="background:#fff;width:62px;height:62px;border-radius:50%;display:grid;place-items:center">{{ vitrin_fa_num($vitPie) }}٪</span>
                    </div>
                </div>
                <div class="fs13 fw9">{{ vitrin_copt($widget, 'slot2_title', '') }}</div>
                <div class="fs11 sub">{{ vitrin_copt($widget, 'slot2_desc', '') }}</div>
            </div>
            <div class="infocard">
                <div class="ifig">
                    <div class="row g8">
                        @foreach($vitStepBadges as $vitI => $vitStep)
                            @if($vitI > 0) <svg class="ic ic14 sub"><use href="#i-chevl"/></svg> @endif
                            <span class="badge {{ $vitStepColors[$vitI % 3] }}">{{ trim($vitStep) }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="fs13 fw9">{{ vitrin_copt($widget, 'slot3_title', '') }}</div>
                <div class="fs11 sub">{{ vitrin_copt($widget, 'slot3_desc', '') }}</div>
            </div>
        </div>
    </div>
</section>
