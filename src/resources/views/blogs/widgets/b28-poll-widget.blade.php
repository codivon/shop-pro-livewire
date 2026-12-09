{{-- ============================================================
    VITRIN Theme — B-28 نظرسنجی (Poll Widget)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget[data-poll] > pollrow (fill + text + pct)
    داده:    نظرسنجی از App\Models\Poll یا گزینه‌های دلخواه
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, poll_id,
    custom_question, show_results, allow_change, icon_color
    ============================================================ --}}
@php
    $vitPollId = $widget->option('poll_id', '');
    $vitQuestion = trim($widget->option('custom_question', ''));
    $vitShowResults = $widget->option('show_results', 'yes') === 'yes';
    $vitAllowChange = $widget->option('allow_change', 'no') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'orange');
    $vitTitle = trim($widget->option('title', '')) ?: 'نظرسنجی';

    $vitPoll = null;
    if (class_exists(\App\Models\Poll::class) && $vitPollId) {
        $vitPoll = \App\Models\Poll::with('options')->find($vitPollId);
    }
    if ($vitPoll && !$vitQuestion) $vitQuestion = $vitPoll->question;
    $vitOptions = $vitPoll ? $vitPoll->options : collect();
    $vitTotalVotes = $vitOptions->sum('votes_count') ?? 0;
@endphp
@if($vitQuestion && $vitOptions->count())
<div class="swidget" data-poll data-poll-id="{{ $vitPoll->id ?? '' }}" data-show-results="{{ $vitShowResults ? '1' : '0' }}" data-allow-change="{{ $vitAllowChange ? '1' : '0' }}">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-target"/></svg> {{ $vitTitle }}</div>
    <div class="fs13 fw8 mb10">{{ $vitQuestion }}</div>
    @foreach($vitOptions as $vitOpt)
        @php
            $vitPct = $vitTotalVotes > 0 ? round(($vitOpt->votes_count / $vitTotalVotes) * 100) : 0;
        @endphp
        <button class="pollrow mb8" data-option="{{ $vitOpt->id }}">
            <span class="fill" data-w="{{ $vitPct }}"></span>
            <span>{{ $vitOpt->text }}</span>
            @if($vitShowResults) <span class="pct">{{ vitrin_fa_num($vitPct) }}٪</span> @endif
        </button>
    @endforeach
</div>
@endif
