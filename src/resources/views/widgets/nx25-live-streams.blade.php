{{-- ============================================================
    NexusTheme — NX-25 استریمرهای زنده (LIVE)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ + nx-rail از nx-stream-card با
    بج LIVE، شمارندهٔ بینندهٔ زنده (data-stream-viewers) و متن.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'استریمرها، همین حالا زنده', 'LIVE NOW', 'پخش‌های امشب — برو تماشا کن', '/blog', 'همه‌ی پخش‌ها', true);
    $nxRailId = 'nxStream' . ($widget->id ?? uniqid());

    $nxSlots = [];
    for ($nxI = 1; $nxI <= 4; $nxI++) {
        $nxT = trim((string) nexus_copt($widget, 'slot' . $nxI . '_title', ''));
        if ($nxT === '') {
            continue;
        }
        $nxSlots[] = [
            'image' => nexus_widget_file($widget, 'slot' . $nxI . '_image', 'esports.jpg'),
            'title' => $nxT,
            'sub'   => trim((string) nexus_copt($widget, 'slot' . $nxI . '_sub', '')),
        ];
    }
@endphp
@if(count($nxSlots))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="استریم‌های زنده">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
            <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxSlots as $nxSlot)
                    <article class="nx-stream-card">
                        <div class="nx-stream-thumb">
                            <img src="{{ $nxSlot['image'] }}" alt="{{ $nxSlot['title'] }}" loading="lazy">
                            <span class="nx-live-badge"><i></i>LIVE</span>
                            <span class="nx-stream-viewers" data-stream-viewers>۰ بیننده</span>
                        </div>
                        <div class="nx-stream-body"><b>{{ $nxSlot['title'] }}</b>@if($nxSlot['sub'] !== '')<span>{{ $nxSlot['sub'] }}</span>@endif</div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
