{{-- ============================================================
    NexusTheme — W-89 نوار اعتماد (trust-strip) — زبان طراحی NEXSU
    ------------------------------------------------------------
    فاز ۲۳۷ — نوار اعتمادِ فوتر به یک ابزارک مستقل تبدیل شد تا در
    هر صفحه‌ای قابل استفاده باشد؛ خود فوتر هم با کلید
    «nexus_footer_trust_status» (تنظیمات قالب ← فوتر) خاموش/روشن می‌شود.
    مارک‌آپ:  نوار اعتماد فوتر NEXSU — nx-trust-strip/nx-trust-strip-in با
              آیتم‌های nx-trust (nx-trust-ico + b/small)؛ تُن رنگ آیکون‌ها
              با متغیرهای رنگ تم به‌صورت درون‌خطی (سبز/قرمز/کهربایی/…).
    گزینه‌ها:  bg/container/mt + slot1..5 (show/icon/title/sub/tone)
              هر اسلات خالی رندر نمی‌شود (nexus_slot_visible).
    داده:     nexus_slot / nexus_slot_visible ($widget)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت تُن‌های قدیمی (soft-*) به رنگ‌های توکن تم NEXSU */
    $vitToneMap = [
        'soft-green' => 'var(--green)',  'green'  => 'var(--green)',
        'soft-red'   => 'var(--red)',    'red'    => 'var(--red)',
        'soft-orange'=> 'var(--amber)',  'orange' => 'var(--amber)',
        'soft-gold'  => 'var(--amber)',  'gold'   => 'var(--amber)',
        'soft-violet'=> 'var(--magenta)','violet' => 'var(--magenta)',
        'soft-teal'  => 'var(--cyan)',   'teal'   => 'var(--cyan)',
        'soft-pink'  => 'var(--magenta)','pink'   => 'var(--magenta)',
        'volt'       => 'var(--volt)',   'cyan'   => 'var(--cyan)',
    ];
    $vitTone = fn (string $c) => $vitToneMap[$c] ?? '';

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitSlots = [];
    for ($vitI = 1; $vitI <= 5; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        if (!nexus_slot_visible($widget, $vitI, ['title'])) {
            continue;
        }
        $vitSlots[] = [
            'title' => (string) nexus_slot($widget, $vitI, 'title', ''),
            'sub'   => (string) nexus_slot($widget, $vitI, 'sub', ''),
            'icon'  => (string) nexus_slot($widget, $vitI, 'icon', 'shield'),
            'tone'  => (string) nexus_slot($widget, $vitI, 'tone', ''),
        ];
    }

    /* تُنِ رنگ آیکون‌ها — چرخش بین رنگ‌های ملایم تم وقتی مدیر رنگی انتخاب نکرده باشد */
    $vitTones = ['soft-green', 'soft-red', 'soft-orange', 'soft-violet', 'soft-teal'];
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }} nx-wtrust" style="{{ $attrs['style'] }}">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-trust-strip">
                <div class="nx-trust-strip-in">
                    @foreach($vitSlots as $vitSlot)
                        @php
                            $vitToneCss = $vitTone($vitSlot['tone'] !== '' ? $vitSlot['tone'] : $vitTones[$loop->index % count($vitTones)]);
                        @endphp
                        <div class="nx-trust">
                            <span class="nx-trust-ico"@if($vitToneCss !== '') style="color:{{ $vitToneCss }}" @endif><svg width="20" height="20"><use href="#i-{{ $vitIco($vitSlot['icon'], 'shield') }}"/></svg></span>
                            <div>
                                <b>{{ $vitSlot['title'] }}</b>
                                @if($vitSlot['sub'] !== '')
                                    <small>{{ $vitSlot['sub'] }}</small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
