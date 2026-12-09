{{-- ============================================================
    VITRIN Theme — B-28 نظرسنجی (Poll Widget)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget[data-poll] > pollrow (fill + text + pct)
    داده:    فاز ۲۶۴ اصلاحیه ۲ — در هستهٔ سیستم مدل/جدول Poll وجود ندارد؛
             نظرسنجی از گزینه‌های دلخواهِ خود ویجت ساخته می‌شود
             (فیلد «poll_options»: هر خط یک گزینه، قالب «عنوان» یا «عنوان|وزن»).
             رفتار رأی‌گیری همان JS قالب است (theme.js → initPolls):
             با کلیک روی هر گزینه، نوارها با درصدشان پر می‌شوند.
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, poll_options,
    custom_question, show_results, icon_color
    ============================================================ --}}
@php
    $vitQuestion = trim($widget->option('custom_question', ''));
    $vitShowResults = $widget->option('show_results', 'yes') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'orange');
    $vitTitle = trim($widget->option('title', '')) ?: 'نظرسنجی';

    /* گزینه‌های دلخواه از تنظیمات ویجت — هر خط: «عنوان» یا «عنوان|وزن» */
    $vitOptions = collect();
    foreach (preg_split('/\r\n|\r|\n/', (string) $widget->option('poll_options', '')) as $vitLine) {
        $vitLine = trim($vitLine);
        if ($vitLine === '') continue;
        $vitParts = array_map('trim', explode('|', $vitLine, 2));
        $vitOptions->push([
            'text'   => $vitParts[0],
            'weight' => max(1, (int) ($vitParts[1] ?? 1)),
        ]);
    }
    $vitTotalWeight = $vitOptions->sum('weight');
@endphp
@if($vitQuestion && $vitOptions->count())
<div class="swidget" data-poll>
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-target"/></svg> {{ $vitTitle }}</div>
    <div class="fs13 fw8 mb10">{{ $vitQuestion }}</div>
    @foreach($vitOptions as $vitOpt)
        @php
            $vitPct = $vitTotalWeight > 0 ? round(($vitOpt['weight'] / $vitTotalWeight) * 100) : 0;
        @endphp
        <button type="button" class="pollrow mb8">
            <span class="fill" data-w="{{ $vitPct }}"></span>
            <span>{{ $vitOpt['text'] }}</span>
            @if($vitShowResults) <span class="pct">{{ vitrin_fa_num($vitPct) }}٪</span> @endif
        </button>
    @endforeach
</div>
@endif
