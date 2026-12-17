{{-- ============================================================
    NexusTheme — NX-28 تیکر خبری آرنا — فاز ۹ (از index-2.html)
    ------------------------------------------------------------
    دو حالت: «strip» = نوار خبر سبز بالای صفحه (آیکون + متن، تک‌گذر)
    و «feed» = مارکی زندهٔ آرنا (برچسب بولد + متن، حلقهٔ بی‌درنگ با
    دوبرابرکردن محتوا — قاعدهٔ فاز ۶ nx-marquee-track/nxTick).
    آیتم‌ها: هر خط «آیکون یا برچسب|متن».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxStyle = (string) nexus_copt($widget, 'style', 'feed');
    $nxDur = (int) nexus_copt($widget, 'speed', 36) ?: 36;

    $nxItems = [];
    foreach (nexus_parse_lines(nexus_copt($widget, 'items_text', '')) as $nxLine) {
        if (!isset($nxLine[1]) || trim((string) $nxLine[1]) === '') {
            continue;
        }
        $nxItems[] = ['k' => trim((string) $nxLine[0]), 't' => trim((string) $nxLine[1])];
    }
@endphp
@if(count($nxItems))
    @if($nxStyle === 'strip')
        <div class="{{ $nxCustom }}" role="marquee" aria-label="تیکر خبری آرنا"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
            <div class="nx-ticker">
                <div class="nx-ticker-track" style="animation-duration:{{ $nxDur }}s">
                    @foreach($nxItems as $nxItem)
                        <span>@if($nxItem['k'] !== '')<svg width="13" height="13"><use href="#i-{{ $nxItem['k'] }}"/></svg>@endif {{ $nxItem['t'] }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <section class="nx-arena-feed{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="خبرگیر زندهٔ آرنا" style="border-block:1px solid var(--line);background:var(--bg-2);overflow:hidden">
            <div style="display:flex;overflow:hidden">
                <div class="nx-marquee-track" style="--tick-dur:{{ $nxDur }}s;--nx-marquee-gap:44px;font-size:12px;color:var(--muted);padding-block:13px;white-space:nowrap">
                    @foreach(array_merge($nxItems, $nxItems) as $nxItem)
                        <span>@if($nxItem['k'] !== '')<b class="volt nx-mono">{{ $nxItem['k'] }}</b> @endif{{ $nxItem['t'] }}</span>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endif
