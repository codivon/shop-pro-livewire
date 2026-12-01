{{-- ============================================================
    VITRIN Theme — W-26 جستجوهای پرطرفدار
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-26) — .wfull با sec-head استاندارد +
              ردیف چیپ‌های .chip.chip-sm.
    گزینه‌ها:  head + slot1..10 (show/title/link) — فقط اسلات‌های پرشده
              (vitrin_slot_visible روی title) رندر می‌شوند؛ اگر لینک اسلات
              خالی باشد جستجوی همین عنوان (front.products.index?q=) می‌گیرد.
    داده:     vitrin_slot / vitrin_slot_visible ($widget)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitChips = [];
    for ($vitI = 1; $vitI <= 10; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        if (!vitrin_slot_visible($widget, $vitI, ['title'])) {
            continue;
        }
        $vitChips[] = [
            'title' => (string) vitrin_slot($widget, $vitI, 'title', ''),
            'link'  => (string) vitrin_slot($widget, $vitI, 'link', ''),
        ];
    }
@endphp
@if(count($vitChips))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          {!! vitrin_section_head($widget, 'جستجوهای پرطرفدار', 'چیزی که دیگران دنبالش بودند', 'search') !!}
          <div class="row g8 wrap-f">
            @foreach($vitChips as $vitChip)
              <a class="chip chip-sm" href="{{ $vitChip['link'] !== '' ? $vitChip['link'] : route('front.products.index', ['q' => $vitChip['title']]) }}">{{ $vitChip['title'] }}</a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
