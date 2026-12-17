{{-- ============================================================
    NexusTheme — NX-21 نبض قیمت بازار (نمودار زندهٔ قیمت) — فاز ۸
    ------------------------------------------------------------
    منبع پیش‌فرض: «امکانات قالب ← نبض قیمت بازار» (option با کلید
    theme_page_nx21-price-pulse) — چند کالا با عنوان نمایشی دلخواه؛
    نمودار هر کالا از تاریخچهٔ واقعی قیمت (price_changes) در بازه‌های
    ۷/۳۰/۹۱ روز + قیمت امروز از خود کالا. بازدیدکننده با چیپ‌های کالا
    بین محصولات جابه‌جا می‌شود و بازهٔ نمودار را عوض می‌کند.
    فالبک کامل: تک‌کالای فروشگاه (pulse_product_id) و بعد دادهٔ دستی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'نبض قیمت بازار', 'PRICE PULSE', 'روند قیمت پرتقاضاترین کالای بازار را زنده ببین و تصمیم هوشمند بگیر', '', '', true);

    $nxLabels = array_map('trim', explode(',', (string) nexus_copt($widget, 'range_labels', 'هفته گذشته,ماه گذشته,سه ماه')));
    $nxLabelMap = ['7' => $nxLabels[0] ?? 'هفته گذشته', '30' => $nxLabels[1] ?? 'ماه گذشته', '91' => $nxLabels[2] ?? 'سه ماه'];

    /* فاز ۸ — منبع کالاها: صفحهٔ امکانات قالب (پیش‌فرض) با چند کالا */
    $nxPulseProducts = [];
    if ((string) nexus_copt($widget, 'source', 'page') === 'page') {
        $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx21-price-pulse') : null;
        $nxPageEntries = $nxPageDef !== null ? theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) : [];
        foreach ($nxPageEntries as $nxEntry) {
            $nxProd = nexus_product_by_id_strict($nxEntry['product_id'] ?? '');
            if (!$nxProd) {
                continue;
            }
            $nxHist = nexus_price_history_for($nxProd, [7, 30, 91]);
            if (!$nxHist) {
                continue;
            }
            $nxPulseProducts[] = [
                'title'  => trim((string) ($nxEntry['title_display'] ?? '')) !== '' ? trim((string) $nxEntry['title_display']) : $nxProd->title,
                'badge'  => trim((string) ($nxEntry['badge'] ?? '')),
                'img'    => $nxProd->image ? nexus_img($nxProd->image, 96, 96) : '',
                'link'   => route('front.products.show', ['product' => $nxProd]),
                'price'  => nexus_fa_num(number_format($nxHist['current'])),
                'change' => (int) $nxHist['change'],
                'data'   => $nxHist['data'],
            ];
        }
    }

    /* حالت چندکالا — چیپ‌های جابه‌جایی بالای نمودار */
    $nxPulseMulti = count($nxPulseProducts) > 0;

    /* دادهٔ نمایش فعلی — اولین کالای صفحه یا فالبک تک‌کالا/دستی */
    $nxPulseTitle = trim((string) nexus_copt($widget, 'product_title', ''));
    $nxPulsePrice = trim((string) nexus_copt($widget, 'price_text', ''));
    $nxPulseDelta = null;
    $nxData = [];
    $nxPulseImg = '';
    $nxPulseLink = '';

    if ($nxPulseMulti) {
        $nxFirst = $nxPulseProducts[0];
        $nxPulseTitle = $nxFirst['title'];
        $nxPulsePrice = $nxFirst['price'];
        $nxPulseDelta = $nxFirst['change'];
        $nxData = $nxFirst['data'];
        $nxPulseImg = $nxFirst['img'];
        $nxPulseLink = $nxFirst['link'];
    } elseif ((string) nexus_copt($widget, 'source', 'page') !== 'manual') {
        /* فالبک قدیمی — تک‌کالا از فروشگاه */
        $nxHist = nexus_widget_price_history($widget, 'pulse_product_id');
        if ($nxHist) {
            $nxData = $nxHist['data'];
            $nxPulseTitle = $nxHist['product']->title;
            $nxPulsePrice = nexus_fa_num(number_format($nxHist['current']));
            $nxPulseDelta = $nxHist['change'];
            $nxPulseImg = $nxHist['product']->image ? nexus_img($nxHist['product']->image, 96, 96) : '';
            $nxPulseLink = route('front.products.show', ['product' => $nxHist['product']]);
        }
    }

    /* فالبک دوم — دادهٔ دستی تنظیمات ویجت */
    if (empty($nxData))
    foreach ([7 => 'data_7', 30 => 'data_30', 90 => 'data_90'] as $nxRange => $nxKey) {
        $nxRaw = array_map('trim', explode(',', (string) nexus_copt($widget, $nxKey, '')));
        $nxVals = array_values(array_filter($nxRaw, fn ($v) => $v !== '' && is_numeric($v)));
        if (count($nxVals) >= 2) {
            $nxData[(string) $nxRange] = array_map('floatval', $nxVals);
        }
    }

    $nxDefaultRange = '30';

    $nxPulseJson = json_encode([
        'products'   => $nxPulseProducts,
        'multi'      => $nxPulseMulti,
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
                @if($nxPulseMulti)
                    <div class="nx-genius-opts nx-pulse-prods" style="margin-bottom:12px">
                        @foreach($nxPulseProducts as $nxPi => $nxProdItem)
                            <button class="nx-chip{{ $nxPi === 0 ? ' is-on' : '' }}" data-pulse-prod="{{ $nxPi }}">
                                @if($nxProdItem['badge'] !== '')<b>{{ $nxProdItem['badge'] }}</b>@endif
                                {{ $nxProdItem['title'] }}
                            </button>
                        @endforeach
                    </div>
                @endif
                <div class="nx-pulse-head">
                    <div style="display:flex;align-items:center;gap:10px;min-width:0">
                        @if($nxPulseImg !== '')
                            <img src="{{ $nxPulseImg }}" alt="" width="38" height="38" loading="lazy" style="border-radius:10px;border:1px solid var(--line)">
                        @endif
                        <div style="min-width:0">
                            <b style="font-size:15px">
                                {{ $nxPulseTitle !== '' ? $nxPulseTitle : nexus_copt($widget, 'product_title') }}
                                @if($nxPulseLink !== '') <a href="{{ $nxPulseLink }}" aria-label="مشاهدهٔ کالا" style="color:var(--muted)"><svg width="13" height="13" style="vertical-align:-2px"><use href="#i-external"/></svg></a>@endif
                            </b>
                            <span class="nx-pulse-sub" style="font-size:11.5px;color:var(--muted);display:block;margin-top:4px">{{ $nxLabelMap[$nxDefaultRange] }}</span>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                        <div class="nx-genius-opts" style="margin:0">
                            <button class="nx-chip" data-pulse-range="7">{{ $nxLabelMap['7'] }}</button>
                            <button class="nx-chip is-on" data-pulse-range="30">{{ $nxLabelMap['30'] }}</button>
                            <button class="nx-chip" data-pulse-range="91">{{ $nxLabelMap['91'] }}</button>
                        </div>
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
