{{-- ============================================================
    NexusTheme — NX-15 خدمات ویژه (سکشن «خدمات پس از احتراق»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: گرید nx-serv-card با آیکون چرخشی v1..v4.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'خدمات پس از احتراق', 'NEXSU CARE', '', '', '', false);

    $nxSlots = [];
    for ($nxI = 1; $nxI <= 4; $nxI++) {
        $nxT = trim((string) nexus_copt($widget, 'slot' . $nxI . '_title', ''));
        if ($nxT === '') {
            continue;
        }
        $nxSlots[] = [
            'title' => $nxT,
            'desc'  => trim((string) nexus_copt($widget, 'slot' . $nxI . '_desc', '')),
            'icon'  => (string) nexus_copt($widget, 'slot' . $nxI . '_icon', 'wrench'),
        ];
    }
@endphp
@if(count($nxSlots))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="خدمات">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px" data-reveal>
                @foreach($nxSlots as $nxI => $nxSlot)
                    <div class="nx-serv-card">
                        <i class="v{{ ($nxI % 4) + 1 }}"><svg width="24" height="24"><use href="#i-{{ $nxSlot['icon'] }}"/></svg></i>
                        <b>{{ $nxSlot['title'] }}</b>
                        @if($nxSlot['desc'] !== '')<p>{{ $nxSlot['desc'] }}</p>@endif
                    </div>
                @endforeach
            </div>
            @php
                /* فاز ۳ — نوار بنر زیر خدمات از گروه بنرهای فروشگاه */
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
