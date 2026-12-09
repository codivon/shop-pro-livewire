{{-- ============================================================
    VITRIN Theme — B-29 پرسش و پاسخ (QNA Strip)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — qa-item (q + a)
    داده:    vitrin_widget_faqs($widget)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    count, source, post_categories, show_answer, title_link, title_link_text
    ============================================================ --}}
@php
    $vitFaqs = vitrin_widget_faqs($widget, (int) $widget->option('count', 4));
    $vitShowAnswer = $widget->option('show_answer', 'yes') === 'yes';
@endphp
@if($vitFaqs->count())
<div>
    {!! vitrin_section_head($widget, 'پرسش و پاسخ خوانندگان', 'پاسخ کارشناسان به سوال‌های شما', 'chat') !!}
    <div class="grid gc2" style="grid-template-columns:repeat(2,1fr)">
        @foreach($vitFaqs as $vitFaq)
            <div class="qa-item" {{ $vitShowAnswer ? 'data-accordion' : '' }}>
                <div class="q"><svg class="ic ic16 teal"><use href="#i-help"/></svg> {{ $vitFaq->question }}</div>
                @if($vitShowAnswer && $vitFaq->answer)
                    <div class="a">{{ $vitFaq->answer }}</div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif
