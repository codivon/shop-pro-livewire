{{-- ============================================================
    NexusTheme — NX-03 نوار متحرک برندها (سکشن «برندها»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: مسیر nx-marquee-track با انیمیشن بی‌درز nxTick
    (main.js محتوا را برای حلقهٔ بی‌پایان دوبار می‌کند؛ حرکت تا ۵۰٪ عرض مسیر
    — CSS فاز ۶ — تا حلقه بدون گاپ خالی باشد) + نام برندها با nx-mono. منبع:
    برندهای فروشگاه یا فهرست دستی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxShowLogos = nexus_copt($widget, 'show_logos', 'yes') === 'yes';

    $nxBrands = collect();
    if ($nxSource === 'db') {
        $nxCount = max(1, (int) nexus_copt($widget, 'brand_count', 10) ?: 10);
        $nxBrands = nexus_widget_brands($widget, $nxCount)->filter(fn ($nxBrand) => trim((string) ($nxBrand->name ?? '')) !== '')->values();
    }

    $nxNames = [];
    if ($nxBrands->isEmpty()) {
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
@if($nxBrands->isNotEmpty() || count($nxNames))
    <section class="nx-wsec{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="برندها">
        <div class="nx-container{{ $attrs['wrap'] ? '' : ' nx-container--full' }}" style="max-width:none">
            <div class="nx-brands-strip{{ $nxShowBg ? ' nx-brands-strip--bg' : '' }}" style="padding-inline:0">
                <div class="nx-marquee-track" style="--nx-marquee-gap:70px;--tick-dur:{{ $nxSpeed }}s;display:flex;padding-block:18px;white-space:nowrap">
                    @if($nxBrands->isNotEmpty())
                        @foreach($nxBrands as $nxBrand)
                            <a href="{{ route('front.brands.show', ['brand' => $nxBrand]) }}" style="display:flex;align-items:center;gap:10px;text-decoration:none" aria-label="{{ $nxBrand->name }}">
                                @if($nxShowLogos && trim((string) $nxBrand->image) !== '')
                                    <img src="{{ nexus_img($nxBrand->image, 120, 60) }}" alt="{{ $nxBrand->name }}" loading="lazy" style="height:34px;width:auto;max-width:130px;object-fit:contain;filter:grayscale(1) brightness(1.7);opacity:.72;transition:.25s">
                                @else
                                    <span class="nx-mono" style="font-size:{{ $nxFont }}px;color:var(--muted);opacity:.7">{{ $nxBrand->name }}</span>
                                @endif
                            </a>
                        @endforeach
                    @else
                        @foreach($nxNames as $nxName)
                            <span class="nx-mono" style="font-size:{{ $nxFont }}px;color:var(--muted);opacity:.7">{{ $nxName }}</span>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
