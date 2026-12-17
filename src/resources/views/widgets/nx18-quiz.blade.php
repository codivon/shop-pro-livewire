{{-- ============================================================
    NexusTheme — NX-18 کوییز تعاملی (تو چه نوعی هستی؟) — فاز ۸
    ------------------------------------------------------------
    گزینه‌های کوییز نامحدود از «امکانات قالب ← کوییز تعاملی»
    (option با کلید theme_page_nx18-quiz) با فالبک به تنظیمات دستی
    قبلی (opt1..4). هر گزینه: متن + آیکون + نتیجهٔ اختصاصی
    (عنوان/توضیح) + کالای پیشنهادی (کارت کالا) + لینک دکمهٔ نتیجه.
    نتیجه‌ها JSON (data-nx-quiz) — nx-widgets.js.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۸ — منبع گزینه‌ها: صفحهٔ امکانات قالب (پیش‌فرض) با فالبک کامل به خطوط دستی */
    $nxPageEntries = [];
    if ((string) nexus_copt($widget, 'source', 'page') === 'page') {
        $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx18-quiz') : null;
        if ($nxPageDef !== null) {
            $nxPageEntries = theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']);
        }
    }

    $nxOpts = [];
    foreach ($nxPageEntries as $nxEntry) {
        $nxTxt = trim((string) ($nxEntry['text'] ?? ''));
        if ($nxTxt === '') {
            continue;
        }

        /* کالای پیشنهادی گزینه — کارت کالا داخل جعبهٔ نتیجه */
        $nxProd = null;
        $nxProdModel = nexus_product_by_id_strict($nxEntry['product_id'] ?? '');
        if ($nxProdModel) {
            $nxProdPrice = $nxProdModel->getLowestPrice(true);
            $nxProd = [
                'title' => $nxProdModel->title,
                'img'   => $nxProdModel->image ? nexus_img($nxProdModel->image, 120, 120) : '',
                'price' => $nxProdPrice !== null ? nexus_fa_num(number_format($nxProdPrice)) : '',
                'link'  => route('front.products.show', ['product' => $nxProdModel]),
            ];
        }

        $nxOpts[] = [
            'key'       => 'a' . (count($nxOpts) + 1),
            'text'      => $nxTxt,
            'icon'      => trim((string) ($nxEntry['icon'] ?? '')) !== '' ? trim((string) $nxEntry['icon']) : 'gamepad',
            'color'     => trim((string) ($nxEntry['color'] ?? 'v1')),
            'resTitle'  => trim((string) ($nxEntry['result_title'] ?? '')),
            'resText'   => trim((string) ($nxEntry['result_text'] ?? '')),
            'prod'      => $nxProd,
            'link'      => trim((string) ($nxEntry['link'] ?? '')),
            'linkText'  => trim((string) ($nxEntry['link_text'] ?? '')) !== '' ? trim((string) $nxEntry['link_text']) : 'مشاهدهٔ پیشنهادها',
        ];
    }

    /* فالبک — تنظیمات دستی قبلی (opt1..4 با res و لینک) */
    if (empty($nxOpts)) {
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxTxt = trim((string) nexus_copt($widget, 'opt' . $nxI, ''));
            if ($nxTxt === '') {
                continue;
            }
            $nxOpts[] = [
                'key'      => chr(96 + $nxI), /* a..d */
                'text'     => $nxTxt,
                'icon'     => 'gamepad',
                'color'    => 'v1',
                'resTitle' => '',
                'resText'  => trim((string) nexus_copt($widget, 'res' . $nxI, '')),
                'prod'     => null,
                'link'     => trim((string) nexus_copt($widget, 'opt' . $nxI . '_link', '')),
                'linkText' => 'مشاهدهٔ پیشنهادها',
            ];
        }
    }

    $nxQuizJson = json_encode([
        'options' => $nxOpts,
        'title'   => trim((string) nexus_copt($widget, 'title', '')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
@if(count($nxOpts))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="کوییز">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-card nx-card-pad" data-reveal data-quiz data-nx-quiz="{{ $nxQuizJson }}" style="background:radial-gradient(ellipse at 90% 0%,rgba(255,45,120,.08),transparent 50%),var(--surface)">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px">
                    <div>
                        @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                            <span class="nx-sec-tag">{{ nexus_copt($widget, 'head_tag') }}</span>
                        @endif
                        <h2 style="font-size:22px;font-weight:900">{{ nexus_copt($widget, 'title') }}</h2>
                        @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                            <p class="text-muted" style="font-size:13px;margin-top:8px">{{ nexus_copt($widget, 'subtitle') }}</p>
                        @endif
                    </div>
                    <div>
                        @foreach($nxOpts as $nxOpt)
                            <button class="nx-quiz-opt" data-quiz-opt="{{ $nxOpt['key'] }}"><i>{{ strtoupper(mb_substr($nxOpt['key'], 0, 1)) }}</i><svg width="14" height="14"><use href="#i-{{ $nxOpt['icon'] }}"/></svg> {{ $nxOpt['text'] }}</button>
                        @endforeach
                        <div data-quiz-result style="display:none;margin-top:14px" class="nx-card nx-card-pad"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
