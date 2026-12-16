{{-- ============================================================
    NexusTheme — NX-20 جعبه شانس (Loot Box)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-loot با صحنهٔ جعبهٔ سه‌بعدی (کلیک →
    تکون و باز شدن) و جایزهٔ تصادفی از data-nx-loot (JSON).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۳ — منبع جوایز: کالاهای واقعی فروشگاه (با فیلتر دسته) یا خطوط دستی */
    $nxPrizes = [];
    if ((string) nexus_copt($widget, 'source', 'products') === 'products') {
        $nxLootProducts = nexus_widget_products($widget, [
            'count' => max(2, (int) nexus_copt($widget, 'count', 6) ?: 6),
        ]);
        foreach ($nxLootProducts as $nxLootProd) {
            $nxLootPrice = $nxLootProd->getLowestPrice(true);
            $nxPrizes[] = [
                'n' => $nxLootProd->title,
                's' => $nxLootProd->category->title ?? 'کالای فروشگاه',
                'p' => (int) ($nxLootPrice ?? 0),
                'link' => route('front.products.show', ['product' => $nxLootProd]),
            ];
        }
    }
    if (empty($nxPrizes)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'prizes_text', '')) as $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxPrizes[] = [
                'n' => $nxLine[0],
                's' => $nxLine[1] ?? '',
                'p' => (int) preg_replace('/[^0-9]/', '', $nxLine[2] ?? '0'),
            ];
        }
    }
    $nxLootJson = json_encode([
        'prizes'    => $nxPrizes,
        'ctaText'   => trim((string) nexus_copt($widget, 'cta_text', 'بردنش')),
        'ctaLink'   => trim((string) nexus_copt($widget, 'cta_link', '/product/specials')),
        'againText' => trim((string) nexus_copt($widget, 'again_text', 'یک‌بار دیگر')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
@if(count($nxPrizes))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="جعبه شانس">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-loot" data-loot data-nx-loot="{{ $nxLootJson }}" data-reveal>
                <div class="nx-loot-scene">
                    <div class="nx-loot-box" role="button" tabindex="0" aria-label="باز کردن جعبه شانس">
                        <div class="lid"></div>
                        <div class="base"><svg width="34" height="34"><use href="#i-gift"/></svg></div>
                    </div>
                </div>
                <div>
                    @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                        <span class="nx-sec-tag">{{ nexus_copt($widget, 'head_tag') }}</span>
                    @endif
                    <h2 class="nx-sec-title" style="font-size:20px">{{ nexus_copt($widget, 'title') }}</h2>
                    @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                        <p class="nx-sec-sub" style="margin-bottom:14px">{{ nexus_copt($widget, 'subtitle') }}</p>
                    @endif
                    <div class="nx-loot-prize">
                        <p style="font-size:12.5px;color:var(--muted)">{{ nexus_copt($widget, 'closed_text', 'هنوز بسته است...') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
