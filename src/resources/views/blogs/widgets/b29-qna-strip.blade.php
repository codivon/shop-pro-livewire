{{-- ============================================================
    VITRIN Theme — B-29 پرسش و پاسخ خوانندگان
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc2 > qa-item (q + a)
    داده: پرسش‌های متداول منتشرشدهٔ پنل (Faq::question/answer)
    گزینه‌ها: sec-head* (لینک «پرسیدن سوال» = title_link/title_link_text),
              count, grid_cols, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(1, (int) $widget->option('count', 2));
    $vitCols  = max(1, (int) $widget->option('grid_cols', 2));

    $vitFaqs = \App\Models\Faq::query()
        ->where('published', true)
        ->orderBy('order', 'asc')
        ->take($vitCount)
        ->get();
@endphp
@if($vitFaqs->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'پرسش و پاسخ خوانندگان', 'پاسخ کارشناسان به سوال‌های پرتکرار', 'chat') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitFaqs as $vitFaq)
                <div class="qa-item">
                    <div class="q"><svg class="ic ic16 teal"><use href="#i-help"/></svg> {{ $vitFaq->question }}</div>
                    <div class="a">{{ $vitFaq->answer }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
