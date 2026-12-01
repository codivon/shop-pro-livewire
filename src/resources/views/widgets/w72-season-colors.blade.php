{{-- ============================================================
    VITRIN Theme — W-72 رنگ‌های پرطرفدار فصل
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-72) — sec-head با data-rail-scope و
              فلش‌ها/دات‌ها + rail pw-6 با کارت‌های card p12 tc (swatch
              colorrow 48px + نام رنگ + خط توضیح).
    گزینه‌ها:  ۶ اسلات رنگ (slotN_title نام، slotN_code کد HEX پس‌زمینهٔ
              swatch، slotN_link لینک جستجو) + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ swatch اول کلاس «on» قالب را می‌گیرد. خط زیر
              نام رنگ در قالب درصد محبوبیت دارد که فیلد داده ندارد — کد HEX
              رنگ نشان داده می‌شود. لینک‌دار → کل کارت لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'رنگ‌های پرطرفدار پاییز', 'بر اساس سفارش‌های دو هفته اخیر', 'sparkles');

    $vitSlots = [];
    for ($i = 1; $i <= 6; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => vitrin_slot($widget, $i, 'title', ''),
                'code'  => vitrin_slot($widget, $i, 'code', '#e62e4d'),
                'link'  => vitrin_slot($widget, $i, 'link', ''),
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($head)
          <div class="sec-head" data-rail-scope>
            <div class="row g10">
              <span class="sec-ico soft-pink"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                <div class="sec-sub">{{ $head['subtitle'] }}</div>
              </div>
            </div>
            <div class="row g8">
              <div class="dots" data-dots></div>
              <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
              <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
            </div>
          </div>
        @endif
        <div class="rail pw-6" data-rail>
          <div class="rail-track">
            @foreach($vitSlots as $slot)
              @if($slot['link'] !== '')
                <a class="card p12 tc col g8" href="{{ $slot['link'] }}">
              @else
                <div class="card p12 tc col g8">
              @endif
                <div class="row jc-center">
                  <span class="colorrow"><span class="c {{ $loop->first ? 'on' : '' }}" style="width:48px;height:48px;background:{{ $slot['code'] }}"></span></span>
                </div>
                <div class="fs12 fw8 ink">{{ $slot['title'] }}</div>
                <div class="fs10 sub fw6" dir="ltr">{{ $slot['code'] }}</div>
              @if($slot['link'] !== '')
                </a>
              @else
                </div>
              @endif
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
