{{-- ============================================================
    NexusTheme — NX-02 نوار اعتماد (سکشن «مزایای خرید»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-trust-row با آیکون رنگی و متن.
    فاز ۲۰ — منبع آیتم‌ها فقط صفحهٔ «نوار اعتماد (ابزارک NX-02)»
    امکانات قالب است (متن + آیکون + رنگ + لینک + مخفی‌در-موبایل،
    نامحدود)؛ خالی بودن ذخیره = پیش‌فرض‌های کاتالوگ قالب.
    فیلدهای item1..item5 از تنظیمات ویجت حذف شدند — ولی برای دورهٔ
    گذار، رکوردهای قدیمی که آیتم‌هایشان هنوز در optionهای خود ویجت است
    تا وقتی صفحه ذخیره نشده همان‌ها را نشان می‌دهند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    $nxItems = [];

    /* فاز ۲۰ — آیتم‌های صفحهٔ امکانات قالب (نامحدود؛ خالی = پیش‌فرض کاتالوگ) */
    $nxPage = function_exists('theme_admin_page') ? theme_admin_page('nx02-trust-bar') : null;
    if ($nxPage) {
        foreach (theme_admin_page_entries($nxPage['option_key'], $nxPage['entries']['defaults']) as $nxEntry) {
            $nxTxt = trim((string) ($nxEntry['text'] ?? ''));
            if ($nxTxt === '') {
                continue;
            }
            $nxItems[] = [
                'text'  => $nxTxt,
                'icon'  => trim((string) ($nxEntry['icon'] ?? 'shield')) ?: 'shield',
                'color' => trim((string) ($nxEntry['color'] ?? 'volt')) ?: 'volt',
                'link'  => trim((string) ($nxEntry['link'] ?? '')),
                'hide'  => trim((string) ($nxEntry['hide_mobile'] ?? 'no')) === 'yes' ? 'yes' : 'no',
            ];
        }
    }

    /* دورهٔ گذار — رکورد قدیمی که آیتم‌هایش هنوز در optionهای item1..item5 خودش است
       و صفحهٔ امکانات قالب هنوز ذخیره نشده (option خالی) */
    if (count($nxItems) < 3 && $nxPage) {
        $nxPageSaved = trim((string) option($nxPage['option_key'], ''));
        if ($nxPageSaved === '') {
            $nxHasLegacy = false;
            for ($nxI = 1; $nxI <= 5; $nxI++) {
                if (trim((string) nexus_copt($widget, 'item' . $nxI . '_text', '')) !== '') {
                    $nxHasLegacy = true;
                    break;
                }
            }
            if ($nxHasLegacy) {
                $nxItems = [];
                for ($nxI = 1; $nxI <= 5; $nxI++) {
                    $nxTxt = trim((string) nexus_copt($widget, 'item' . $nxI . '_text', ''));
                    if ($nxTxt === '') {
                        continue;
                    }
                    $nxItems[] = [
                        'text'  => $nxTxt,
                        'icon'  => (string) nexus_copt($widget, 'item' . $nxI . '_icon', 'shield'),
                        'color' => (string) nexus_copt($widget, 'item' . $nxI . '_color', 'volt'),
                        'link'  => trim((string) nexus_copt($widget, 'item' . $nxI . '_link', '')),
                        'hide'  => $nxI === 5 ? 'yes' : 'no',
                    ];
                }
            }
        }
    }
@endphp
@if(count($nxItems))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مزایای خرید">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-trust-row" style="width:100%;justify-content:space-between" data-reveal>
                @foreach($nxItems as $nxItem)
                    @php $nxHideM = ($nxItem['hide'] ?? 'no') === 'yes' ? ' nx-hide-m' : ''; @endphp
                    @if(($nxItem['link'] ?? '') !== '')
                        <a href="{{ $nxItem['link'] }}" class="nx-trust-item{{ $nxHideM }}"><svg width="18" height="18" style="color:var(--{{ $nxItem['color'] }})"><use href="#i-{{ $nxItem['icon'] }}"/></svg> {{ $nxItem['text'] }}</a>
                    @else
                        <div class="nx-trust-item{{ $nxHideM }}"><svg width="18" height="18" style="color:var(--{{ $nxItem['color'] }})"><use href="#i-{{ $nxItem['icon'] }}"/></svg> {{ $nxItem['text'] }}</div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif
