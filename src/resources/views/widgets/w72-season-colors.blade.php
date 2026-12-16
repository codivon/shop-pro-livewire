{{-- ============================================================
    NexusTheme — W-72 رنگ‌های پرطرفدار فصل (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + سربرگ nx-wsec-head با فلش‌های
              nx-rail-nav (قرارداد main.js: data-rail-prev/next="id") +
              ریل درگ‌پذیر .nx-rail از کارت‌های nx-wcolor (سواچ گرد +
              نام رنگ + کد HEX).
    گزینه‌ها:  ۶ اسلات رنگ (slotN_title نام، slotN_code کد HEX پس‌زمینهٔ
              سواچ، slotN_link لینک جستجو) + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ سواچ اول حالت is-on می‌گیرد. خط زیر نام
              رنگ کد HEX است. لینک‌دار → کل کارت لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'رنگ‌های پرطرفدار پاییز', 'بر اساس سفارش‌های دو هفته اخیر', 'sparkles');

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    /* شناسهٔ یکتای ریل برای فلش‌های main.js */
    $vitRailId = 'nx-w72-rail-' . ($widget->id ?? '0');

    $vitSlots = [];
    for ($i = 1; $i <= 6; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => nexus_slot($widget, $i, 'title', ''),
                'code'  => nexus_slot($widget, $i, 'code', '#e62e4d'),
                'link'  => nexus_slot($widget, $i, 'link', ''),
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'sparkles') }}"/></svg>
              <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
            </div>
            <div class="nx-rail-nav">
              <button type="button" class="nx-icon-btn" data-rail-prev="{{ $vitRailId }}" aria-label="قبلی"><svg width="16" height="16"><use href="#i-chev-right"/></svg></button>
              <button type="button" class="nx-icon-btn" data-rail-next="{{ $vitRailId }}" aria-label="بعدی"><svg width="16" height="16"><use href="#i-chev-left"/></svg></button>
            </div>
          </div>
        @endif
        <div class="nx-rail nx-wcolor-rail" id="{{ $vitRailId }}">
          @foreach($vitSlots as $slot)
            @if($slot['link'] !== '')
              <a class="nx-wcolor" href="{{ $slot['link'] }}">
            @else
              <div class="nx-wcolor">
            @endif
              <span class="nx-wcolor-dot{{ $loop->first ? ' is-on' : '' }}" style="background:{{ $slot['code'] }}"></span>
              <b>{{ $slot['title'] }}</b>
              <span dir="ltr">{{ $slot['code'] }}</span>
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
