{{-- ============================================================
    NexusTheme — NX-03 نوار متحرک برندها (سکشن «برندها»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: مسیر nx-marquee-track با انیمیشن tick
    (main.js محتوا را برای حلقهٔ بی‌پایان دوبار می‌کند) + نام برندها
    با nx-mono. منبع: برندهای فروشگاه یا فهرست دستی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxSource = (string) nexus_copt($widget, 'source', 'db');

    $nxNames = [];
    if ($nxSource === 'db') {
        $nxCount = max(1, (int) nexus_copt($widget, 'brand_count', 10) ?: 10);
        $nxBrands = nexus_widget_brands($widget, $nxCount);
        foreach ($nxBrands as $nxBrand) {
            $nxName = $nxBrand->name ?? ($nxBrand->title ?? '');
            if ($nxName !== '') {
                $nxNames[] = $nxName;
            }
        }
    }
    if (empty($nxNames)) {
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'brands_text', '')) as $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine !== '') {
                $nxNames[] = $nxLine;
            }
        }
    }

    $nxSpeed = max(8, (int) nexus_copt($widget, 'speed', 30) ?: 30);
    $nxFont = max(12, (int) nexus_copt($widget, 'font_size', 22) ?: 22);
    $nxShowBg = nexus_copt($widget, 'show_bg', 'yes') === 'yes';
@endphp
@if(count($nxNames))
    <section class="nx-wsec{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="برندها">
        <div class="nx-container{{ $attrs['wrap'] ? '' : ' nx-container--full' }}" style="max-width:none">
            <div class="nx-brands-strip{{ $nxShowBg ? ' nx-brands-strip--bg' : '' }}" style="padding-inline:0">
                <div class="nx-marquee-track" style="display:flex;gap:70px;padding-block:18px;white-space:nowrap;animation:tick {{ $nxSpeed }}s linear infinite">
                    @foreach($nxNames as $nxName)
                        <span class="nx-mono" style="font-size:{{ $nxFont }}px;color:var(--muted);opacity:.7">{{ $nxName }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
