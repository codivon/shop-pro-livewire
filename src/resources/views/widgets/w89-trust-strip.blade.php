{{-- ============================================================
    VITRIN Theme — W-89 نوار اعتماد (trust-strip)
    ------------------------------------------------------------
    فاز ۲۳۷ — نوار اعتمادِ فوتر به یک ابزارک مستقل تبدیل شد تا در
    هر صفحه‌ای قابل استفاده باشد؛ خود فوتر هم با کلید
    «vitrin_footer_trust_status» (تنظیمات قالب ← فوتر) خاموش/روشن می‌شود.
    مارک‌آپ:  ردیف .trust از فوتر قالب (.ico + .t1 + .t2)
    گزینه‌ها:  bg/container/mt + slot1..5 (show/icon/title/sub)
              هر اسلات خالی رندر نمی‌شود (vitrin_slot_visible).
    داده:     vitrin_slot / vitrin_slot_visible ($widget)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitSlots = [];
    for ($vitI = 1; $vitI <= 5; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        if (!vitrin_slot_visible($widget, $vitI, ['title'])) {
            continue;
        }
        $vitSlots[] = [
            'title' => (string) vitrin_slot($widget, $vitI, 'title', ''),
            'sub'   => (string) vitrin_slot($widget, $vitI, 'sub', ''),
            'icon'  => (string) vitrin_slot($widget, $vitI, 'icon', 'shield'),
            'tone'  => (string) vitrin_slot($widget, $vitI, 'tone', ''),
        ];
    }

    /* تُنِ رنگ آیکون‌ها — چرخش بین رنگ‌های ملایم تم وقتی مدیر رنگی انتخاب نکرده باشد */
    $vitTones = ['soft-green', 'soft-red', 'soft-orange', 'soft-violet', 'soft-teal'];
@endphp
@if(count($vitSlots))
    <section class="trust-strip {{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
        <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
            @foreach($vitSlots as $vitSlot)
                <div class="trust">
                    <span class="ico {{ $vitSlot['tone'] !== '' ? $vitSlot['tone'] : $vitTones[$loop->index % count($vitTones)] }}"><svg class="ic ic20"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></span>
                    <div>
                        <div class="t1">{{ $vitSlot['title'] }}</div>
                        @if($vitSlot['sub'] !== '')
                            <div class="t2">{{ $vitSlot['sub'] }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
