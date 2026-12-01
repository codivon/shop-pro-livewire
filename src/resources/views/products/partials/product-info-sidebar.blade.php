{{-- =====================================================================
    باکس اقدام خرید — ستون خرید (buybox) قالب ویترین، بر پایهٔ product-3.html
    ---------------------------------------------------------------------------
    هوک‌های JS قدیمی حفظ شده:
      .product-seller-info / .js-seller-info-changable / .product-seller-row
      button[data-price_id][data-action][data-product] / #price-real /
      .product-seller-price-prev / #stock_notify_btn[data-user][data-product]
      هشدار کاهش قیمت: #dt_price_alert_btn / #dt_pa_inject_config (عیناً قدیمی)
    متغیرها از پاسخ AJAX prices: $product, $selected_price (+option()های تنظیمات)
    ===================================================================== --}}
@if ($product->addableToCart() && $selected_price)

    <div class="product-seller-info buybox">
        <div class="js-seller-info-changable product-actions">

            @php
                /*
                | /۸۱/۸۳ — هشدار کاهش قیمت
                | متن/آیکون/رنگ/اندازه/گردی/موقعیت همه از «تنظیمات دیگر» سایت
                | (تب قابلیت‌های فروشگاه) قابل شخصی‌سازی است.
                */
                $paEnabled    = option('dt_price_alert_status', '1') == '1';
                $paText       = option('dt_price_alert_button_text', 'هشدار کاهش قیمت') ?: 'هشدار کاهش قیمت';
                $paIcon       = option('dt_price_alert_button_icon', 'mdi mdi-bell-ring-outline') ?: 'mdi mdi-bell-ring-outline';
                $paColor      = option('dt_price_alert_button_color', 'red') ?: 'red';
                $paSize       = (string) (option('dt_price_alert_button_size', 'md') ?: 'md');
                $paSize       = in_array($paSize, ['sm', 'md', 'lg', 'custom'], true) ? $paSize : 'md';
                $paRadius     = (int) (option('dt_price_alert_button_radius', '10') ?: 10);
                $paPlacement  = option('dt_price_alert_button_placement', 'below-cart') ?: 'below-cart';

                /*
                | /۱۸۲ — رنگ دلخواه + رنگ متن + /۱۸۳ — اندازهٔ دلخواه (طول/عرض پیکسلی) (هم‌قرارداد با پنل):
                | همه به‌صورت «متغیر CSS اینلاین» روی خود دکمه اعمال می‌شوند تا مستقل از
                | نسخهٔ CSS هاست قطعاً اثر کنند (ادامهٔ رویکرد فاز ۱۸۱):
                |  - رنگ دلخواه (سواچ آخر پنل): --dt-pa-bg/--dt-pa-bg2 (استپ دوم = تیره‌شدهٔ خودکار ۱۸٪)
                |  - رنگ متن:  --dt-pa-fg (پیش‌فرض سفید؛ در CSS با var مصرف می‌شود)
                |  - اندازه:   --dt-pa-h/--dt-pa-fs (پیش‌فرض ۳۸/۴۸/۵۸ یا طول/عرضِ دلخواه پیکسلی /۱۸۳)
                */
                $paHexSan = function (string $v, string $fallback): string {
                    $v = trim($v);
                    if ($v === '') return $fallback;
                    if (! str_starts_with($v, '#')) $v = '#' . $v;
                    if (preg_match('/^#([0-9a-fA-F]{3})$/', $v)) {
                        $v = '#' . $v[1] . $v[1] . $v[2] . $v[2] . $v[3] . $v[3];
                    }
                    return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtolower($v) : $fallback;
                };
                $paDarken = function (string $hex, float $amt = 0.18): string {
                    $hex = ltrim($hex, '#');
                    if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
                    if (! preg_match('/^[0-9a-fA-F]{6}$/', $hex)) return '#c8102e';
                    $out = '#';
                    for ($i = 0; $i < 3; $i++) {
                        $out .= str_pad(dechex((int) max(0, min(255, (int) round(hexdec(substr($hex, $i * 2, 2)) * (1 - $amt))))), 2, '0', STR_PAD_LEFT);
                    }
                    return $out;
                };

                $paColorCustom = $paHexSan((string) option('dt_price_alert_button_color_custom', '#ef394e'), '#ef394e');
                $paTextColor   = $paHexSan((string) option('dt_price_alert_button_text_color', '#ffffff'), '#ffffff');

                $paSizeHeight  = (int) min(150, max(24, (int) (option('dt_price_alert_button_height', '48') ?: 48)));
                $paSizeWidth   = (int) min(500, max(0, (int) (option('dt_price_alert_button_width', '0') ?: 0)));
                $paSizeMap     = [
                    'sm' => ['h' => '38', 'fs' => '12.5'],
                    'md' => ['h' => '48', 'fs' => '14'],
                    'lg' => ['h' => '58', 'fs' => '16'],
                ];
                $paSizeCss = $paSize === 'custom'
                    ? [
                        'h'  => (string) $paSizeHeight,
                        'fs' => (string) max(7, min(24, round($paSizeHeight * 14 / 48, 1))),
                    ]
                    : $paSizeMap[$paSize];

                // موقعیت دکمهٔ شناور (۹گانه) + سلکتورهای «تگ دلخواه»
                $paFloatPos   = (string) (option('dt_price_alert_float_pos', 'bottom-right') ?: 'bottom-right');
                if (! in_array($paFloatPos, ['top-left', 'top-center', 'top-right', 'middle-left', 'middle-center', 'middle-right', 'bottom-left', 'bottom-center', 'bottom-right'], true)) {
                    $paFloatPos = 'bottom-right';
                }

                /* ۱۸۴ — پوزیشن افقی دکمه در باکس فروش (راست/وسط/چپ):
                   فقط جاسازی‌های داخل باکس (below/above/under-price)؛ در RTL
                   right = flex-start · left = flex-end (هم‌قرارداد با پنل) */
                $paAlign      = (string) (option('dt_price_alert_button_align', 'center') ?: 'center');
                if (! in_array($paAlign, ['right', 'center', 'left'], true)) {
                    $paAlign = 'center';
                }

                $paSelectors  = [];
                $paSelRaw     = trim((string) option('dt_price_alert_selectors', ''));
                if ($paSelRaw !== '') {
                    $decoded     = str_starts_with($paSelRaw, '[') ? json_decode($paSelRaw, true) : preg_split('/[\r\n,]+/', $paSelRaw);
                    $paSelectors = collect(is_array($decoded) ? $decoded : [])
                        ->map(fn ($s) => trim(preg_replace('/[^A-Za-z0-9\-_\.\#\[\]\:"\' >+~*(),=\$]/', '', (string) $s)))
                        ->filter()->unique()->take(10)->values()->all();
                }

                $paStyleParts = [
                    '--dt-pa-radius: ' . e((string) $paRadius) . 'px',
                    '--dt-pa-h: ' . e($paSizeCss['h']) . 'px',
                    '--dt-pa-fs: ' . e($paSizeCss['fs']) . 'px',
                    '--dt-pa-fg: ' . e($paTextColor),
                /* /۱۸۳ — رنگ متن (عنوان دکمه) با !important «اینلاین» روی خود دکمه:
                   هیچ قاعدهٔ CSS هاست (حتی با !important) نمی‌تواند بازنویسیش کند */
                'color: ' . e($paTextColor) . ' !important',
                ];
                if ($paSize === 'custom' && $paSizeWidth > 0) {
                    $paStyleParts[] = 'width: ' . e((string) $paSizeWidth) . 'px; min-width: 0';
                }
                if ($paColor === 'custom') {
                    $paStyleParts[] = '--dt-pa-bg: ' . e($paColorCustom);
                    $paStyleParts[] = '--dt-pa-bg2: ' . e($paDarken($paColorCustom));
                }

                $paBtnHtml    = '<button type="button" id="dt_price_alert_btn" class="dt-pa-btn dt-pa-btn--'.e($paSize).' dt-pa-btn--'.e($paColor).'" style="'.implode('; ', $paStyleParts).'">'
                    .'<i class="'.e($paIcon).'" style="color: '.e($paTextColor).' !important" aria-hidden="true"></i>'
                    .'<span style="color: '.e($paTextColor).' !important">'.e($paText).'</span></button>';
            @endphp

            @if($paEnabled && $paPlacement === 'above-cart')
                {{-- ۱۸۴ — پوزیشن افقی (راست/وسط/چپ) داخل باکس فروش --}}
                <div class="dt-pa-wrap dt-pa-wrap--{{ e($paAlign) }}">{!! $paBtnHtml !!}</div>
            @endif

            <div class="product-seller-row product-meta-action">

                @if ($selected_price->hasDiscount())
                    {{-- قیمت با تخفیف — price-now قالب ویترین: v (قیمت فعلی) + lt
                         (قیمت قبل) + badge b-red (درصد)؛ هوک‌های قدیمی
                         product-seller-price-real / product-seller-price-prev /
                         show-discount و id=price-real حفظ شده --}}
                    <div class="price-now wrap-f product-seller-price-real">
                        <span class="lt fs12 sub product-seller-price-prev">
                            {{ vitrin_fa_num(number_format($selected_price->regularPrice())) }}
                        </span>
                        <span class="badge b-red show-discount">٪{{ vitrin_fa_num($selected_price->discount()) }}</span>
                        <span class="v product-seller-price-real" id="price-real">
                            <span class="product-seller-price-prev">{{ vitrin_fa_num(number_format($selected_price->salePrice())) }}</span>
                        </span>
                        <small>تومان</small>
                    </div>
                @else
                    <div class="brow">
                        <span class="bl product-seller-price-label">
                            @if($selected_price->seller)
                                قیمت فروشنده
                            @else
                                قیمت
                            @endif
                        </span>
                    </div>
                    <div class="price-now wrap-f">
                        <span class="v product-seller-price-real" id="price-real">
                            <span class="product-seller-price-prev">{{ vitrin_fa_num(number_format($selected_price->salePrice())) }}</span>
                        </span>
                        <small>تومان</small>
                    </div>
                @endif

                @php $vitSidebarStock = (int) $selected_price->stock; @endphp
                <div>
                    @if ($vitSidebarStock > 0 && $vitSidebarStock <= 5)
                        {{-- نوار موجودی قالب ویترین (product-3.html) --}}
                        <div class="stock light"><i style="width:{{ min(100, max(10, $vitSidebarStock * 20)) }}%"></i></div>
                        <div class="fs11 sub mt6">فقط <b class="red">{{ vitrin_fa_num($vitSidebarStock) }} عدد</b> در انبار باقی مانده</div>
                    @elseif ($vitSidebarStock > 0)
                        <div class="fs11 mt6 green fw8"><svg class="ic ic14 green"><use href="#i-checkc"/></svg> موجود در انبار — آماده ارسال</div>
                    @else
                        <div class="fs11 mt6 red fw8">این تنوع در حال حاضر ناموجود است</div>
                    @endif
                </div>

                {{-- افزودن به سبد — btn btn-red btn-block قالب ویترین؛
                     data-price_id/data-action/data-product و متن پیش‌فروش عیناً قدیمی --}}
                <button data-price_id="{{ $selected_price->id }}"
                        data-action="{{ route('front.cart.store', ['product' => $product]) }}"
                        data-product="{{ $product->slug }}" type="button"
                        class="btn btn-red btn-block btn-lg btn-add-to-cart btn-show-product add-to-cart">
                    <svg class="ic ic18"><use href="#i-cart"/></svg>
                    {{ $product->pre_order && option('dt_pre_order_status', '1') == '1' ? option('dt_pre_order_button_text', 'ثبت پیش‌فروش') : 'افزودن به سبد خرید' }}
                </button>

                @if($paEnabled && $paPlacement !== 'above-cart')
                    @if($paPlacement === 'under-price')
                        <div class="dt-pa-under-price dt-pa-wrap dt-pa-wrap--{{ e($paAlign) }}">{!! $paBtnHtml !!}</div>
                    @elseif($paPlacement === 'float')
                        {{-- دکمهٔ شناور (fixed) در گوشهٔ انتخابی صفحه --}}
                        <div class="dt-pa-float dt-pa-float--{{ e($paFloatPos) }}">{!! $paBtnHtml !!}</div>
                    @elseif($paPlacement === 'custom-selector')
                        {{-- تزریق در تگ دلخواه --}}
                        <span id="dt_pa_inject_config" data-selectors="{{ json_encode($paSelectors) }}" hidden aria-hidden="true"></span>
                        {!! str_replace('<button type="button" id="dt_price_alert_btn"', '<button type="button" id="dt_price_alert_btn" hidden', $paBtnHtml) !!}
                    @else
                        {{-- ۱۸۴ — پوزیشن افقی (راست/وسط/چپ) داخل باکس فروش --}}
                        <div class="mt12 dt-pa-wrap dt-pa-wrap--{{ e($paAlign) }}">{!! $paBtnHtml !!}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>

@elseif (!$product->addableToCart() || !$selected_price)
    {{-- حالت ناموجودی — کارت قالب ویترین؛ هوک‌های قدیمی stock_notify_btn /
         product-stock-title / product-stock-body / product-stock-action حفظ شده --}}
    <div class="product-seller-info">
        <div class="buybox product-stock-status">
            <div class="product-stock-title row g10">
                <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-info"/></svg></span>
                <div class="grow">
                    <span class="badge b-soft-ink">ناموجود</span>
                </div>
            </div>
            <div class="product-stock-body fs12 sub fw7">
                متاسفانه این کالا در حال حاضر موجود نیست. می‌توانید از طریق لیست بالای
                صفحه، از محصولات مشابه این کالا دیدن نمایید
            </div>
            <button id="stock_notify_btn" data-user="{{ auth('web')->check() ? auth('web')->user()->id : '' }}"
                    data-product="{{ $product->id }}"
                    class="product-stock-action btn btn-ghost btn-block" type="button">
                <svg class="ic ic16"><use href="#i-bell"/></svg>
                موجود شد به من اطلاع بده
            </button>
        </div>
    </div>
@endif
