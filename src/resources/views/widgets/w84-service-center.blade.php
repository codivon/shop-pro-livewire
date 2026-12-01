{{-- ============================================================
    VITRIN Theme — W-84 مرکز خدمات
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-84) — grid gc3 از .iconline قالب
              (ico رنگی + t1/t2 + دکمهٔ btn-ghost btn-sm).
    گزینه‌ها:  ۴ اسلات خدمت (slotN_title/text/link/icon) + head استاندارد
              (در مارک‌آپ قالب سربرگ ندارد و رندر نمی‌شود).
    داده:     فقط اسلات‌های پُر؛ رنگ/آیکون/متن دکمهٔ هر اسلات مطابق ترتیب قالب
              (تعمیر موبایل، گارانتی ال‌سی‌دی، تعویض باتری). slotN_link پر
              باشد دکمه به لینک تبدیل می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* رنگ/آیکون/متن دکمهٔ هر اسلات — مطابق ترتیب مارک‌آپ قالب */
    $vitIcoColors = ['soft-orange', 'soft-red', 'soft-gold', 'soft-teal'];
    $vitIcoIcons  = ['wrench', 'smartphone', 'zap', 'card'];
    $vitBtnTexts  = ['ثبت سفارش', 'جزئیات', 'رزرو نوبت', 'جزئیات'];

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => vitrin_slot($widget, $i, 'title', ''),
                'text'  => vitrin_slot($widget, $i, 'text', ''),
                'link'  => vitrin_slot($widget, $i, 'link', ''),
                'color' => $vitIcoColors[$i - 1],
                'icon'  => vitrin_slot($widget, $i, 'icon', $vitIcoIcons[$i - 1]),
                'btn'   => $vitBtnTexts[$i - 1],
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="grid gc3">
          @foreach($vitSlots as $slot)
            <div class="iconline">
              <span class="ico {{ $slot['color'] }}"><svg class="ic ic20"><use href="#i-{{ $slot['icon'] }}"/></svg></span>
              <div class="grow">
                <div class="t1">{{ $slot['title'] }}</div>
                @if($slot['text'] !== '')
                  <div class="t2">{{ $slot['text'] }}</div>
                @endif
              </div>
              @if($slot['link'] !== '')
                <a class="btn btn-ghost btn-sm" href="{{ $slot['link'] }}">{{ $slot['btn'] }}</a>
              @else
                <button class="btn btn-ghost btn-sm" type="button">{{ $slot['btn'] }}</button>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
