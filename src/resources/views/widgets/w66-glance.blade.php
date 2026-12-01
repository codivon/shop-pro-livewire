{{-- ============================================================
    VITRIN Theme — W-66 فروشگاه در یک نگاه
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-66) — grid gc4 از کارت‌های .stat قالب
              (num + ردیف ستاره‌های طلایی + lbl). بدون sec-head در قالب.
    گزینه‌ها:  ۴ اسلات شاخص (slotN_title عدد، slotN_text برچسب، slotN_link،
              slotN_icon آیکون) + head (در قالب سربرگ ندارد؛ نمایش داده نمی‌شود).
    داده:     فقط اسلات‌های پُر (vitrin_slot_visible)؛ اگر آیکون اسلات «star»
              باشد ردیف ۵ ستارهٔ قالب رندر می‌شود، وگرنه همان آیکون. لینک‌دار →
              کل کارت .stat لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'num'  => vitrin_slot($widget, $i, 'title', ''),
                'lbl'  => vitrin_slot($widget, $i, 'text', ''),
                'link' => vitrin_slot($widget, $i, 'link', ''),
                'icon' => vitrin_slot($widget, $i, 'icon', 'star'),
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="grid gc4">
          @foreach($vitSlots as $slot)
            @if($slot['link'] !== '')
              <a class="stat" href="{{ $slot['link'] }}" style="display:block">
            @else
              <div class="stat">
            @endif
                <div class="num ink">{{ $slot['num'] }}</div>
                <div class="row g2 jc-center mt6">
                  @if($slot['icon'] === 'star')
                    @for($s = 0; $s < 5; $s++)
                      <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                    @endfor
                  @else
                    <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-{{ $slot['icon'] }}"/></svg>
                  @endif
                </div>
                @if($slot['lbl'] !== '')
                  <div class="lbl">{{ $slot['lbl'] }}</div>
                @endif
            @if($slot['link'] !== '')
              </a>
            @else
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </section>
@endif
