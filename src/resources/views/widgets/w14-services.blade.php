{{-- ============================================================
    VITRIN Theme — W-14 خدمات فروشگاه
    ------------------------------------------------------------
    مارک‌آپ:  index.html قالب — دو حالت طبق گزینهٔ slot_style:
              card → grid gc5 از .svc (.ico + .t1 + .t2) مطابق W-14
              row  → grid gc4 از .iconline (.ico + .grow/.t1/.t2) مطابق W-44
    گزینه‌ها:  slot_style + slot1..4 (show/title/text/link/icon) — فقط
              اسلات‌های پرشده (vitrin_slot_visible روی title) رندر می‌شوند.
    داده:     vitrin_slot / vitrin_slot_visible ($widget)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitRowStyle = $widget->option('slot_style', 'row') === 'row';

    $vitSlots = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        if (!vitrin_slot_visible($widget, $vitI, ['title'])) {
            continue;
        }
        $vitSlots[] = [
            'title' => (string) vitrin_slot($widget, $vitI, 'title', ''),
            'text'  => (string) vitrin_slot($widget, $vitI, 'text', ''),
            'link'  => (string) vitrin_slot($widget, $vitI, 'link', ''),
            'icon'  => (string) vitrin_slot($widget, $vitI, 'icon', 'star'),
        ];
    }

    $vitSoft = ['soft-green', 'soft-red', 'soft-gold', 'soft-teal', 'soft-orange', 'soft-violet', 'soft-pink', 'soft-ink'];
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($vitRowStyle)
          <div class="grid gc4">
            @foreach($vitSlots as $vitSlot)
              @if($vitSlot['link'] !== '')<a class="iconline" href="{{ $vitSlot['link'] }}">@else<div class="iconline">@endif
                <span class="ico {{ $vitSoft[$loop->index % count($vitSoft)] }}"><svg class="ic ic20"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></span>
                <div class="grow">
                  <div class="t1">{{ $vitSlot['title'] }}</div>
                  @if($vitSlot['text'] !== '')
                    <div class="t2">{{ $vitSlot['text'] }}</div>
                  @endif
                </div>
              @if($vitSlot['link'] !== '')</a>@else</div>@endif
            @endforeach
          </div>
        @else
          <div class="grid gc5">
            @foreach($vitSlots as $vitSlot)
              @if($vitSlot['link'] !== '')<a class="svc" href="{{ $vitSlot['link'] }}">@else<div class="svc">@endif
                <span class="ico {{ $vitSoft[$loop->index % count($vitSoft)] }}"><svg class="ic ic20"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></span>
                <span class="t1">{{ $vitSlot['title'] }}</span>
                @if($vitSlot['text'] !== '')
                  <span class="t2">{{ $vitSlot['text'] }}</span>
                @endif
              @if($vitSlot['link'] !== '')</a>@else</div>@endif
            @endforeach
          </div>
        @endif
      </div>
    </section>
@endif
