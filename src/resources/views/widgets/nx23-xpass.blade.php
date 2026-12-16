{{-- ============================================================
    NexusTheme — NX-23 پاس فصل (XP)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-xpass با حلقهٔ SVG (stroke-dashoffset
    انیمیت با data-dash)، نوار پیشرفت، پاداش‌ها و دکمهٔ جایزهٔ روزانه.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxRing = min(100, max(0, (int) nexus_copt($widget, 'ring_percent', 72) ?: 72));
    $nxDash = (int) round(326.7 * (1 - $nxRing / 100)); /* محیط r=52 */
    /* فاز ۳ — منبع مایلستون‌ها: آمار واقعی فروشگاه یا دستی */
    $nxMiles = [];
    if ((string) nexus_copt($widget, 'source', 'db') === 'db') {
        $nxCounts = nexus_shop_counts($widget);
        $nxMileMap = [
            ['products', 'کالا در ویترین', 1],
            ['orders',   'سفارش موفق', 0],
            ['reviews',  'دیدگاه تأییدشده', 0],
        ];
        foreach ($nxMileMap as $nxMilePair) {
            $nxVal = (int) ($nxCounts[$nxMilePair[0]] ?? 0);
            if ($nxVal > 0) {
                $nxMiles[] = [
                    'text'  => nexus_fa_num($nxVal) . ' ' . $nxMilePair[1],
                    'state' => $nxVal >= max(1, $nxMilePair[2]) ? 'got' : 'lock',
                ];
            }
        }
    }
    if (count($nxMiles) < 3) {
        $nxMiles = [];
        for ($nxI = 1; $nxI <= 3; $nxI++) {
            $nxTxt = trim((string) nexus_copt($widget, 'mile' . $nxI . '_text', ''));
            if ($nxTxt === '') {
                continue;
            }
            $nxMiles[] = [
                'text'  => $nxTxt,
                'state' => (string) nexus_copt($widget, 'mile' . $nxI . '_state', 'lock') === 'got' ? 'got' : 'lock',
            ];
        }
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="پاس فصل">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-xpass" data-xpass data-reveal>
            <div class="nx-xp-ring">
                <svg width="120" height="120" viewBox="0 0 120 120">
                    <circle cx="60" cy="60" r="52" fill="none" stroke="var(--surface-2)" stroke-width="9"/>
                    <circle data-dash="{{ $nxDash }}" cx="60" cy="60" r="52" fill="none" stroke="var(--volt)" stroke-width="9" stroke-linecap="round" stroke-dasharray="326.7" stroke-dashoffset="326.7" style="transition:stroke-dashoffset 1.2s var(--ease)"/>
                </svg>
                <b>{{ nexus_fa_num(nexus_copt($widget, 'level', '72')) }}</b>
                <small>{{ nexus_copt($widget, 'level_label', 'سطح مشتری') }}</small>
            </div>
            <div class="nx-xp-info">
                <b style="font-size:16px">{{ nexus_copt($widget, 'title') }}</b>
                @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                    <p style="font-size:12px;color:var(--muted);margin-top:4px">{{ nexus_copt($widget, 'subtitle') }}</p>
                @endif
                <div class="nx-xp-bar"><i></i></div>
                <div style="display:flex;justify-content:space-between;font-size:10.5px;color:var(--muted);margin-top:6px">
                    <span>{{ nexus_copt($widget, 'xp_text') }}</span><span class="nx-mono">{{ nexus_copt($widget, 'season_label', 'SEASON') }}</span>
                </div>
                @if(count($nxMiles))
                    <div class="nx-xp-mile">
                        @foreach($nxMiles as $nxMile)
                            <span class="{{ $nxMile['state'] === 'got' ? 'got' : '' }}">
                                <svg width="12" height="12"><use href="#i-{{ $nxMile['state'] === 'got' ? 'check' : 'lock' }}"/></svg> {{ $nxMile['text'] }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
            @if(trim((string) nexus_copt($widget, 'claim_text', '')) !== '')
                <button class="nx-btn nx-btn--primary" data-xp-claim data-claim-done="{{ nexus_copt($widget, 'claim_done', 'دریافت شد') }}"><svg width="16" height="16"><use href="#i-gift"/></svg> {{ nexus_copt($widget, 'claim_text') }}</button>
            @endif
        </div>
    </div>
</section>
