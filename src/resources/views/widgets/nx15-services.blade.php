{{-- ============================================================
    NexusTheme — NX-15 خدمات ویژه (سکشن «خدمات پس از احتراق»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: کارت‌های nx-serv-card با آیکون رنگی
    چهارگانهٔ قالب (v1 سبز / v2 آبی / v3 صورتی / v4 زرد).
    فاز ۷ — محتوا از «امکانات قالب ← خدمات ویژه (NX-15)» خوانده می‌شود
    (آیتم‌های نامحدود: عنوان/توضیح/آیکون/رنگ/لینک)؛ نبود صفحه = فالبک به
    اسلات‌های قدیمی ابزارک. چیدمان: زیر هم (گرید ردیفی) یا اسلایدر ریل.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'خدمات پس از احتراق', 'NEXSU CARE', '', '', '', false);
    $nxLayout = (string) nexus_copt($widget, 'layout', 'stack');
    $nxRailId = 'nxServ' . ($widget->id ?? uniqid());

    /* فاز ۷ — منبع اصلی: صفحهٔ اختصاصی قالب (آیتم‌های نامحدود پنل).
       نبود صفحه یا خالی بودنش = فالبک به اسلات‌های ۱..۴ خود ابزارک. */
    $nxSlots = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx15-services') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            $nxT = trim((string) ($nxEntry['title'] ?? ''));
            if ($nxT === '') {
                continue;
            }
            $nxColor = (string) ($nxEntry['color'] ?? 'v1');
            $nxSlots[] = [
                'title' => $nxT,
                'desc'  => trim((string) ($nxEntry['desc'] ?? '')),
                'icon'  => trim((string) ($nxEntry['icon'] ?? 'wrench')) ?: 'wrench',
                'color' => in_array($nxColor, ['v1', 'v2', 'v3', 'v4'], true) ? $nxColor : 'v1',
                'link'  => trim((string) ($nxEntry['link'] ?? '')),
            ];
        }
    }
    if (empty($nxSlots)) {
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxT = trim((string) nexus_copt($widget, 'slot' . $nxI . '_title', ''));
            if ($nxT === '') {
                continue;
            }
            $nxSlots[] = [
                'title' => $nxT,
                'desc'  => trim((string) nexus_copt($widget, 'slot' . $nxI . '_desc', '')),
                'icon'  => (string) nexus_copt($widget, 'slot' . $nxI . '_icon', 'wrench'),
                'color' => 'v' . ((($nxI - 1) % 4) + 1),
                'link'  => '',
            ];
        }
    }
@endphp
@if(count($nxSlots))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="خدمات">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            @if($nxLayout === 'slider')
                {{-- اسلایدر ریل افقی — مناسب خدمت‌های زیاد --}}
                <div class="nx-sec-head" data-reveal>
                    <div></div>
                    <div class="nx-rail-nav">
                        <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                        <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                    </div>
                </div>
                <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                    @foreach($nxSlots as $nxSlot)
                        @if($nxSlot['link'] !== '')
                            <a href="{{ $nxSlot['link'] }}" class="nx-serv-card" style="width:min(300px,86vw);flex-shrink:0">
                        @else
                            <div class="nx-serv-card" style="width:min(300px,86vw);flex-shrink:0">
                        @endif
                            <i class="{{ $nxSlot['color'] }}"><svg width="24" height="24"><use href="#i-{{ $nxSlot['icon'] }}"/></svg></i>
                            <b>{{ $nxSlot['title'] }}</b>
                            @if($nxSlot['desc'] !== '')<p>{{ $nxSlot['desc'] }}</p>@endif
                        @if($nxSlot['link'] !== '')</a>@else</div>@endif
                    @endforeach
                </div>
            @else
                {{-- زیر هم — گرید ردیفی (رفتار همیشگی قالب) --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px" data-reveal>
                    @foreach($nxSlots as $nxSlot)
                        @if($nxSlot['link'] !== '')
                            <a href="{{ $nxSlot['link'] }}" class="nx-serv-card">
                        @else
                            <div class="nx-serv-card">
                        @endif
                            <i class="{{ $nxSlot['color'] }}"><svg width="24" height="24"><use href="#i-{{ $nxSlot['icon'] }}"/></svg></i>
                            <b>{{ $nxSlot['title'] }}</b>
                            @if($nxSlot['desc'] !== '')<p>{{ $nxSlot['desc'] }}</p>@endif
                        @if($nxSlot['link'] !== '')</a>@else</div>@endif
                    @endforeach
                </div>
            @endif
            @php
                /* نوار بنر زیر خدمات از گروه بنرهای فروشگاه */
                $nxServBanner = null;
                $nxServGroup = trim((string) nexus_copt($widget, 'banner_group', ''));
                if ($nxServGroup !== '') {
                    $nxServBanner = nexus_widget_banners($widget, $nxServGroup, 1)->first();
                }
            @endphp
            @if($nxServBanner && trim((string) $nxServBanner->image) !== '')
                <div class="nx-services-banner" data-reveal>
                    <a class="bbox" href="{{ $nxServBanner->link ?: '#' }}" aria-label="{{ $nxServBanner->title ?: 'بنر خدمات' }}">
                        <img src="{{ nexus_img($nxServBanner->image, 1280, 420) }}" alt="{{ $nxServBanner->image_alt ?: ($nxServBanner->title ?: 'بنر خدمات') }}" loading="lazy">
                    </a>
                </div>
            @endif
        </div>
    </section>
@endif
