{{-- ============================================================
    VITRIN Theme — B-29 پرسش و پاسخ خوانندگان (qna strip)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-29) — sec-head + grid gc2 از
              .qa-item (سؤال .q با آیکون + پاسخ .a)
    گزینه‌ها: slot1..3_show/question/answer — فقط اسلات‌های پرُر رندر می‌شوند.
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitQas = [];
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitQ = trim((string) $widget->option('slot' . $vitI . '_question', ''));
        $vitA = trim((string) $widget->option('slot' . $vitI . '_answer', ''));
        if ($vitQ === '' && $vitA === '') {
            continue;
        }
        $vitQas[] = ['q' => $vitQ, 'a' => $vitA];
    }
@endphp
@if($vitQas)
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'پرسش و پاسخ خوانندگان', 'پاسخ کارشناسان اوپا به سوال‌های شما', 'chat') !!}
      <div class="grid gc2">
        @foreach($vitQas as $vitQa)
          <div class="qa-item">
            @if($vitQa['q'] !== '')
              <div class="q"><svg class="ic ic16 teal"><use href="#i-help"/></svg> {{ $vitQa['q'] }}</div>
            @endif
            @if($vitQa['a'] !== '')
              <div class="a">{{ $vitQa['a'] }}</div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
@endif
