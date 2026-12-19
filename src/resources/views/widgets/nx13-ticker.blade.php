{{-- ============================================================
    NexusTheme — NX-13 تیکر اخبار لحظه‌ای (بالای اسلایدر)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html قالب NEXSU (سکشن NX-004): نوار ولت با
    آیتم‌های «آیکون + متن» در حرکت مارکی. RTL با انیمیشن tickR (از CSS).
    آیتم‌ها (متن + آیکون، نامحدود) از صفحهٔ «تیکر اخبار (ابزارک NX-13)»
    امکانات قالب می‌آیند؛ خالی بودن ذخیره = اخبار پیش‌فرض کاتالوگ.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۲۰ — سرعت هر دور (ثانیه) + توقف با هاور */
    $nxSpeed = max(8, (int) nexus_copt($widget, 'speed', 28) ?: 28);
    $nxPause = (string) nexus_copt($widget, 'pause_hover', 'yes') === 'yes';

    /* فاز ۲۱ — رنگ اولیه: پیروی از پوستهٔ رنگی پنل (var(--volt)) یا سبز ولت
       پیش‌فرض خود قالب؛ رنگ دلخواه (bg_custom) همچنان بر هر دو اولویت دارد. */
    $nxFixedColor = (string) nexus_copt($widget, 'panel_color', 'yes') === 'no';

    /* آیتم‌های صفحهٔ امکانات قالب */
    $nxPage = function_exists('theme_admin_page') ? theme_admin_page('nx13-ticker') : null;
    $nxNews = [];
    if ($nxPage) {
        $nxNews = theme_admin_page_entries($nxPage['option_key'], $nxPage['entries']['defaults']);
        $nxNews = array_values(array_filter($nxNews, fn ($e) => trim((string) ($e['text'] ?? '')) !== ''));
    }
@endphp
@if(count($nxNews))
    <div class="nx-ticker{{ $nxCustom ? ' ' . $nxCustom : '' }}{{ $nxPause ? ' nx-ticker--pause' : '' }}{{ $nxFixedColor ? ' nx-ticker--fixed' : '' }}"
         @if($attrs['style']) style="{{ $attrs['style'] }}"@endif
         role="marquee" aria-label="اخبار لحظه‌ای">
        <div class="nx-ticker-track" style="animation-duration:{{ $nxSpeed }}s">
            @foreach($nxNews as $nxItem)
                <span><svg width="13" height="13"><use href="#i-{{ trim((string) ($nxItem['icon'] ?? 'zap')) ?: 'zap' }}"/></svg> {{ $nxItem['text'] }}</span>
            @endforeach
        </div>
    </div>
@endif
