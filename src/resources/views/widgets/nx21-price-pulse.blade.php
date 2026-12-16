{{-- ============================================================
    NexusTheme — NX-21 نبض قیمت بازار (نمودار زندهٔ قیمت)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ با چیپ بازهٔ زمانی + nx-pulse با
    نمودار SVG، دلتا، دکمهٔ هشدار. دادهٔ بازه‌ها JSON (data-nx-pulse).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'نبض قیمت بازار', 'PRICE PULSE', 'روند قیمت پرتقاضاترین کالای بازار را زنده ببین و تصمیم هوشمند بگیر', '', '', true);

    /* فاز ۳ — منبع نمودار: تاریخچهٔ واقعی قیمت از price_changes یا دادهٔ دستی */
    $nxPulseTitle = trim((string) nexus_copt($widget, 'product_title', ''));
    $nxPulsePrice = trim((string) nexus_copt($widget, 'price_text', ''));
    $nxPulseDelta = null;
    $nxData = [];
    if ((string) nexus_copt($widget, 'source', 'db') === 'db') {
        $nxHist = nexus_widget_price_history($widget, 'pulse_product_id');
        if ($nxHist) {
            $nxData = $nxHist['data'];
            $nxPulseTitle = $nxHist['product']->title;
            $nxPulsePrice = nexus_fa_num(number_format($nxHist['current']));
            $nxPulseDelta = $nxHist['change'];
        }
    }
    if (empty($nxData))
    foreach ([7 => 'data_7', 30 => 'data_30', 90 => 'data_90'] as $nxRange => $nxKey) {
        $nxRaw = array_map('trim', explode(',', (string) nexus_copt($widget, $nxKey, '')));
        $nxVals = array_values(array_filter($nxRaw, fn ($v) => $v !== '' && is_numeric($v)));
        if (count($nxVals) >= 2) {
            $nxData[(string) $nxRange] = array_map('floatval', $nxVals);
        }
    }

    $nxLabels = array_map('trim', explode(',', (string) nexus_copt($widget, 'range_labels', 'هفته گذشته,ماه گذشته,سه ماه')));
    $nxLabelMap = ['7' => $nxLabels[0] ?? 'هفته گذشته', '30' => $nxLabels[1] ?? 'ماه گذشته', '90' => $nxLabels[2] ?? 'سه ماه'];
    $nxDefaultRange = '30';

    $nxPulseJson = json_encode([
        'data'       => $nxData,
        'labels'     => $nxLabelMap,
        'default'    => $nxDefaultRange,
        'alertOn'    => 'خبرم کن فعال شد',
        'alertOff'   => trim((string) nexus_copt($widget, 'alert_text', 'خبرم کن وقتی موجود شد')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
@if(count($nxData))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="نبض قیمت بازار">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nx-pulse" data-pulse data-nx-pulse="{{ $nxPulseJson }}" data-reveal>
                <div class="nx-pulse-head">
                    <div>
                        <b style="font-size:15px">{{ $nxPulseTitle !== '' ? $nxPulseTitle : nexus_copt($widget, 'product_title') }}</b>
                        <span class="nx-pulse-sub" style="font-size:11.5px;color:var(--muted);display:block;margin-top:4px">{{ $nxLabelMap[$nxDefaultRange] }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                        <div style="text-align:end">
                            <b style="font-family:var(--font-display);font-size:22px">{{ $nxPulsePrice !== '' ? $nxPulsePrice : nexus_copt($widget, 'price_text') }}</b>
                            <small style="font-size:10.5px;color:var(--muted);display:block">{{ nexus_copt($widget, 'price_label', 'قیمت امروز — تومان') }}</small>
                        </div>
                        @php
                            $nxDeltaVal = $nxPulseDelta !== null ? $nxPulseDelta : 0;
                            $nxDeltaUp = $nxDeltaVal > 0;
                        @endphp
                        <span class="nx-pulse-delta {{ $nxDeltaUp ? 'up' : 'down' }}">{{ $nxDeltaUp ? '▲' : '▼' }} {{ nexus_fa_num(abs($nxDeltaVal)) }}٪</span>
                        <button class="nx-btn nx-btn--ghost nx-btn--sm" data-pulse-alert><svg width="15" height="15"><use href="#i-bell"/></svg> {{ nexus_copt($widget, 'alert_text', 'خبرم کن وقتی موجود شد') }}</button>
                    </div>
                </div>
                <div class="nx-pulse-chart">
                    <svg class="nx-pulse-svg" height="170" preserveAspectRatio="none"></svg>
                    <span class="nx-pulse-dot"></span>
                    <span class="nx-pulse-tip"></span>
                </div>
            </div>
        </div>
    </section>
@endif
