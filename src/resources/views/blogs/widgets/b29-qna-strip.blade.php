{{-- ============================================================
    VITRIN Theme — b29-qna-strip — کارت‌های پرسش و پاسخ
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitFaqs = vitrin_widget_faqs($widget, max(1, (int) $widget->option('count', 2)));
            $vitCols = (int) $widget->option('grid_cols', 2);
        @endphp
        {!! vitrin_section_head($widget, 'پرسش و پاسخ خوانندگان', 'پاسخ کارشناسان به سوال‌های پرتکرار', 'chat') !!}
        @if($vitFaqs->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitFaqs as $vitFaq)
                    <div class="qa-item">
                        <div class="q"><svg class="ic ic16 teal"><use href="#i-help"/></svg> {{ $vitFaq->question }}</div>
                        <div class="a">{{ $vitFaq->answer }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
