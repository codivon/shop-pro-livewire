{{-- ============================================================
    VITRIN Theme — B-41 تقویم محتوایی هفته (content calendar)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-41) — sec-head + grid gc4 از
              .card.p14.tc (نشان روز با چرخش رنگ b-red/b-orange/b-gold/
              b-green + عنوان + توضیح)
    گزینه‌ها: slot1..6_show/date/title/text — فقط اسلات‌های پرُر
              (اسلات ۵ و ۶ هم پشتیبانی می‌شود؛ رنگ‌ها چرخشی ادامه می‌یابند).
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitBadges = ['b-red', 'b-orange', 'b-gold', 'b-green'];

    $vitDays = [];
    for ($vitI = 1; $vitI <= 6; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        if ($vitT === '') {
            continue;
        }
        $vitDays[] = [
            'date'  => trim((string) $widget->option('slot' . $vitI . '_date', '')),
            'title' => $vitT,
            'text'  => trim((string) $widget->option('slot' . $vitI . '_text', '')),
        ];
    }
@endphp
@if($vitDays)
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'تقویم محتوایی هفته', 'بدانید هر روز چه چیزی منتشر می‌شود', 'calendar') !!}
      <div class="grid gc4">
        @foreach($vitDays as $vitDay)
          <div class="card p14 tc">
            @if($vitDay['date'] !== '')
              <span class="badge {{ $vitBadges[$loop->index % 4] }} mb8">{{ $vitDay['date'] }}</span>
            @endif
            <div class="fs12 fw8 mt6">{{ $vitDay['title'] }}</div>
            @if($vitDay['text'] !== '')
              <div class="fs11 sub mt4">{{ $vitDay['text'] }}</div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
@endif
