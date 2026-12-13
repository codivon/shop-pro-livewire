{{-- ============================================================
    VITRIN Theme — W-85 خدمات اپراتوری
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-85) — sec-head + grid gc4 از کارت‌های
              .svc قالب (ico رنگی + t1/t2 + chip chip-sm).
    گزینه‌ها:  ۴ اسلات اپراتور (slotN_title نام، slotN_text خدمات، slotN_link،
              slotN_image لوگو) + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ رنگ/آیکون/متن chip هر اسلات مطابق ترتیب قالب
              (سیمکارت، اینترنت، شارژ، قبض). تصویر اسلات جای آیکون در .ico
              می‌نشیند؛ slotN_link پر باشد chip لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* رنگ/آیکون/متن chip هر اسلات — مطابق ترتیب مارک‌آپ قالب */
    $vitIcoColors = ['soft-red', 'soft-teal', 'soft-green', 'soft-gold'];
    $vitIcoIcons  = ['smartphone', 'globe', 'phone', 'card'];
    $vitChipTexts = ['خرید', 'خرید', 'خرید', 'پرداخت'];

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => vitrin_slot($widget, $i, 'title', ''),
                'text'  => vitrin_slot($widget, $i, 'text', ''),
                'link'  => vitrin_slot($widget, $i, 'link', ''),
                'image' => trim((string) $widget->option('slot' . $i . '_image', '')),
                'color' => $vitIcoColors[$i - 1],
                'icon'  => $vitIcoIcons[$i - 1],
                'chip'  => $vitChipTexts[$i - 1],
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'خدمات اپراتوری اوپا', 'سیمکارت، اینترنت و شارژ؛ همه از یک جا', 'smartphone') !!}
        <div class="grid gc4">
          @foreach($vitSlots as $slot)
            <div class="svc">
              @if($slot['image'] !== '')
                <span class="ico {{ $slot['color'] }}" style="overflow:hidden">
                  <img src="{{ vitrin_img($slot['image'], 320, 320) }}" alt="{{ $slot['title'] }}" loading="lazy" decoding="async"
                       style="width:26px;height:26px;object-fit:contain">
                </span>
              @else
                <span class="ico {{ $slot['color'] }}"><svg class="ic ic20"><use href="#i-{{ $slot['icon'] }}"/></svg></span>
              @endif
              <span class="t1">{{ $slot['title'] }}</span>
              @if($slot['text'] !== '')
                <span class="t2">{{ $slot['text'] }}</span>
              @endif
              @if($slot['link'] !== '')
                <a class="chip chip-sm" href="{{ $slot['link'] }}">{{ $slot['chip'] }}</a>
              @else
                <span class="chip chip-sm">{{ $slot['chip'] }}</span>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
