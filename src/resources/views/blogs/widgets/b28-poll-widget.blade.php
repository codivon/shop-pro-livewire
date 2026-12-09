{{-- ============================================================
    VITRIN Theme — b28-poll-widget — ویجت نظرسنجی با گزینه‌های متن
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitRaw = trim((string) vitrin_copt($widget, 'poll_options', ''));
            $vitLines = array_filter(array_map('trim', explode("\n", $vitRaw)));
            $vitTotal = 0;
            $vitParsed = [];
            foreach ($vitLines as $vitLine) {
                $vitParts = explode('|', $vitLine, 2);
                $vitLabel = trim($vitParts[0]);
                $vitWeight = isset($vitParts[1]) ? (int) trim($vitParts[1]) : rand(10, 50);
                $vitParsed[] = ['label' => $vitLabel, 'weight' => $vitWeight];
                $vitTotal += $vitWeight;
            }
            $vitShowPct = $widget->option('show_percent', 'yes') === 'yes';
        @endphp
        <div class="wfull" data-poll>
            <div class="row between wrap-f g14 mb12">
                <div class="row g10">
                    <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-target"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ vitrin_copt($widget, 'title', 'نظرسنجی هفته') }}</h2>
                        <div class="sec-sub">{{ vitrin_copt($widget, 'subtitle', 'کدام دسته را بیشتر در مجله می‌خواهید؟') }}</div>
                    </div>
                </div>
                <span class="badge b-soft-ink">رأی شما ثبت می‌شود</span>
            </div>
            @foreach($vitParsed as $vitIdx => $vitOpt)
                @php $vitPct = $vitTotal > 0 ? round($vitOpt['weight'] / $vitTotal * 100) : 0; @endphp
                <button class="pollrow{{ $loop->last ? '' : ' mb8' }}">
                    <span class="fill" data-w="{{ $vitPct }}"></span>
                    <span>{{ $vitOpt['label'] }}</span>
                    @if($vitShowPct)<span class="pct">{{ vitrin_fa_num($vitPct) }}٪</span>@endif
                </button>
            @endforeach
        </div>
    </div>
</section>
