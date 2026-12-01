{{-- ============================================================
    VITRIN Theme — B-09 پادکست اوپا (podcast strip)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-09) — sec-head + grid gc2 از
              .podcastrow (آیکون گرادیانی .pico + عنوان/زیرعنوان + دکمهٔ .pplay)
    نوع:      ابزارک ویژهٔ پادکاست است — اگر گزینهٔ post_type «همه» بماند
              (کلید تکراری کانفیگ)، به podcast فالبک می‌شود.
    زیرعنوان: شمارهٔ قسمت در داده نیست؛ تاریخ شمسی انتشار + زمان مطالعه.
    گزینه‌ها: source (فالبک latest)/post_type/count + sec-head
    داده:     vitrin_widget_posts($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitType = (string) $widget->option('post_type', 'podcast');
    if (! in_array($vitType, ['text', 'video', 'podcast'], true)) {
        $vitType = 'podcast';
    }
    $vitPosts = vitrin_widget_posts($widget, ['post_type' => $vitType]);

    /* چرخش آیکون/گرادیان قالب: headphones violet → mic orange */
    $vitPicos = [
        ['icon' => 'headphones', 'grad' => 'grad-violet'],
        ['icon' => 'mic',        'grad' => 'grad-orange'],
    ];
@endphp
@if($vitPosts->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'پادکست اوپا', 'هر هفته یک گفت‌وگوی تخصصی', 'headphones') !!}
      <div class="grid gc2">
        @foreach($vitPosts as $vitP)
          @php $vitPico = $vitPicos[$loop->index % 2]; @endphp
          <div class="podcastrow">
            <span class="pico {{ $vitPico['grad'] }}"><svg class="ic ic20"><use href="#i-{{ $vitPico['icon'] }}"/></svg></span>
            <div>
              <div class="pt">{{ $vitP->title }}</div>
              <div class="pm">{{ jdate($vitP->created_at)->format('d F Y') }} · {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</div>
            </div>
            <button type="button" class="pplay" aria-label="پخش"><svg class="ic ic18"><use href="#i-play"/></svg></button>
          </div>
        @endforeach
      </div>
    </div>
@endif
