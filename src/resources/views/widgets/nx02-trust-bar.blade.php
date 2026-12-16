{{-- ============================================================
    NexusTheme — NX-02 نوار اعتماد (سکشن «مزایای خرید»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-trust-row با آیکون رنگی و متن.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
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
        ];
    }
@endphp
@if(count($nxItems))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مزایای خرید">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-trust-row" style="width:100%;justify-content:space-between" data-reveal>
                @foreach($nxItems as $nxI => $nxItem)
                    @php $nxHideM = $nxI === 4 ? ' nx-hide-m' : ''; @endphp
                    @if($nxItem['link'] !== '')
                        <a href="{{ $nxItem['link'] }}" class="nx-trust-item{{ $nxHideM }}"><svg width="18" height="18" style="color:var(--{{ $nxItem['color'] }})"><use href="#i-{{ $nxItem['icon'] }}"/></svg> {{ $nxItem['text'] }}</a>
                    @else
                        <div class="nx-trust-item{{ $nxHideM }}"><svg width="18" height="18" style="color:var(--{{ $nxItem['color'] }})"><use href="#i-{{ $nxItem['icon'] }}"/></svg> {{ $nxItem['text'] }}</div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif
