{{-- ============================================================
    NexusTheme — NX-20 جعبهٔ شانس (Loot Box) — فاز ۸
    ------------------------------------------------------------
    جوایز از «امکانات قالب ← جعبهٔ شانس» (option با کلید
    theme_page_nx20-lootbox): نوع هر جایزه کالای فروشگاه / کد تخفیف /
    جایزهٔ متنی با وزن شانس. فالبک: کالاهای فروشگاه / خطوط دستی.
    جایزه فقط با POST front.nx-loot.claim سمت سرور انتخاب می‌شود
    (فهرست جوایز در HTML لو نمی‌رود) و هر بازدیدکننده روزی یک‌بار
    می‌تواند جایزه بگیرد (LootboxController).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۸ — منبع جوایز: صفحهٔ امکانات قالب (پیش‌فرض) */
    $nxHasPrizes = false;
    $nxLootSource = (string) nexus_copt($widget, 'source', 'page');
    if ($nxLootSource === 'page') {
        $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx20-lootbox') : null;
        $nxPageEntries = $nxPageDef !== null ? theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) : [];
        /* فقط موجودیِ قابل بردن شمرده می‌شود (وزن > ۰ و payload معتبر) */
        foreach ($nxPageEntries as $nxEntry) {
            $nxWeight = (int) preg_replace('/[^0-9]/', '', (string) ($nxEntry['weight'] ?? '1'));
            if ($nxWeight > 0 && nexus_loot_prize_payload($nxEntry) !== null) {
                $nxHasPrizes = true;
                break;
            }
        }
    } elseif ($nxLootSource === 'products') {
        /* منبع کالاهای فروشگاه — جوایز سمت سرور از همین ویجت ساخته می‌شود؛
           اینجا فقط «داشتن کالا» چک می‌شود */
        $nxHasPrizes = nexus_widget_products($widget, [
            'count' => max(2, (int) nexus_copt($widget, 'count', 6) ?: 6),
        ])->isNotEmpty();
    } else {
        $nxHasPrizes = trim((string) nexus_copt($widget, 'prizes_text', '')) !== '';
    }

    /* محدودیت روزانه — وضعیت فعلی بازدیدکننده (کاربر/کوکی) */
    $nxLootUid = nexus_loot_uid();
    $nxLootRecord = nexus_loot_claim_record($nxLootUid);
    $nxLootClaimed = nexus_loot_is_claimed_today($nxLootRecord);

    /* منبع قدیمی (کالاها/خطوط دستی) — جوایز سمت کاربر انتخاب می‌شوند؛
       منبع «صفحهٔ امکانات قالب» جایزه را فقط سرور می‌سازد (محدودیت روزانه) */
    $nxPrizes = [];
    if ($nxLootSource === 'products') {
        $nxLootProducts = nexus_widget_products($widget, [
            'count' => max(2, (int) nexus_copt($widget, 'count', 6) ?: 6),
        ]);
        foreach ($nxLootProducts as $nxLootProd) {
            $nxLootPrice = $nxLootProd->getLowestPrice(true);
            $nxPrizes[] = [
                'n' => $nxLootProd->title,
                's' => $nxLootProd->category->title ?? 'کالای فروشگاه',
                'p' => (int) ($nxLootPrice ?? 0),
                'type' => 'product',
                'link' => route('front.products.show', ['product' => $nxLootProd]),
            ];
        }
    } elseif ($nxLootSource === 'manual') {
        foreach (nexus_parse_lines(nexus_copt($widget, 'prizes_text', '')) as $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxPrizes[] = [
                'n' => $nxLine[0],
                's' => $nxLine[1] ?? '',
                'p' => (int) preg_replace('/[^0-9]/', '', $nxLine[2] ?? '0'),
                'type' => 'text',
            ];
        }
    }

    $nxLootJson = json_encode([
        'claimUrl'     => route('front.nx-loot.claim'),
        'csrf'         => csrf_token(),
        'source'       => $nxLootSource,
        'prizes'       => $nxPrizes,
        'claimed'      => $nxLootClaimed,
        'claimedPrize' => $nxLootClaimed ? ($nxLootRecord['prize'] ?? null) : null,
        'claimedText'  => trim((string) nexus_copt($widget, 'claimed_text', 'امروز جایزه‌ات را گرفتی! فردا دوباره سر بزن.')),
        'ctaText'      => trim((string) nexus_copt($widget, 'cta_text', 'بردنش')),
        'ctaLink'      => trim((string) nexus_copt($widget, 'cta_link', '/product/specials')),
        'againText'    => trim((string) nexus_copt($widget, 'again_text', 'یک‌بار دیگر')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
@if($nxHasPrizes)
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
