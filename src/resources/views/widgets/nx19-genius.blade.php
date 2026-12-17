{{-- ============================================================
    NexusTheme — NX-19 پیشنهادگر هوشمند (Build Genius) — فاز ۸
    ------------------------------------------------------------
    پیشنهادها نامحدود از «امکانات قالب ← پیشنهادگر هوشمند»
    (option با کلید theme_page_nx19-genius) با فالبک به خطوط دستی.
    چیپ‌های بودجه/کاربرد به‌طور خودکار از برچسب‌های آیتم‌ها ساخته
    می‌شوند (اولین تکرار = ترتیب). هر پیشنهاد می‌تواند کالای متصل
    داشته باشد؛ دکمهٔ سفارش به همان کالا می‌رود. JSON (data-nx-genius).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'هوش پیشنهادگر', 'BUILD GENIUS', 'بودجه و کاربردت را بگو؛ همان لحظه بهترین ترکیب را می‌سازیم', '', '', true);

    /* فاز ۸ — منبع پیشنهادها: صفحهٔ امکانات قالب (پیش‌فرض) با فالبک به خطوط دستی */
    $nxPageEntries = [];
    if ((string) nexus_copt($widget, 'source', 'page') === 'page') {
        $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx19-genius') : null;
        if ($nxPageDef !== null) {
            $nxPageEntries = theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']);
        }
    }

    $nxRigs = [];
    $nxBudgets = [];
    $nxUses = [];
    $nxUseIcons = ['gamepad', 'twitch', 'wrench', 'cpu', 'monitor', 'video', 'rocket', 'zap', 'gift', 'star'];

    foreach ($nxPageEntries as $nxEntry) {
        $nxBudget = trim((string) ($nxEntry['budget_label'] ?? ''));
        $nxUse = trim((string) ($nxEntry['use_label'] ?? ''));
        $nxName = trim((string) ($nxEntry['name'] ?? ''));
        if ($nxBudget === '' || $nxUse === '' || $nxName === '') {
            continue;
        }

        if (!in_array($nxBudget, $nxBudgets, true)) {
            $nxBudgets[] = $nxBudget;
        }
        if (!in_array($nxUse, $nxUses, true)) {
            $nxUses[] = $nxUse;
        }

        /* کالای متصل — قیمت واقعی جای قیمت دستی + لینک سفارش به کالا */
        $nxProd = null;
        $nxPrice = (int) preg_replace('/[^0-9]/', '', (string) ($nxEntry['price'] ?? '0'));
        $nxProdModel = nexus_product_by_id_strict($nxEntry['product_id'] ?? '');
        if ($nxProdModel) {
            $nxProdPrice = $nxProdModel->getLowestPrice(true);
            if ($nxProdPrice !== null) {
                $nxPrice = (int) $nxProdPrice;
            }
            $nxProd = [
                'title' => $nxProdModel->title,
                'img'   => $nxProdModel->image ? nexus_img($nxProdModel->image, 120, 120) : '',
                'price' => $nxProdPrice !== null ? nexus_fa_num(number_format($nxProdPrice)) : '',
                'link'  => route('front.products.show', ['product' => $nxProdModel]),
            ];
        }

        $nxRigs[] = [
            'budget' => $nxBudget,
            'use'    => $nxUse,
            'name'   => $nxName,
            'badge'  => trim((string) ($nxEntry['badge'] ?? '')),
            'tag'    => trim((string) ($nxEntry['tagline'] ?? '')),
            'specs'  => array_values(array_filter(array_map('trim', explode("\n", (string) ($nxEntry['specs'] ?? ''))), fn ($v) => $v !== '')),
            'price'  => $nxPrice,
            'prod'   => $nxProd,
            'link'   => trim((string) ($nxEntry['link'] ?? '')),
        ];
    }

    /* فالبک — خطوط دستی قبلی (کد بودجه|کد کاربرد|نام|شعار|مشخصات|قیمت) */
    if (empty($nxRigs)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'budgets_text', '')) as $nxLine) {
            if (empty($nxLine[0])) continue;
            $nxBudgets[] = $nxLine[0];
        }
        foreach (nexus_parse_lines(nexus_copt($widget, 'uses_text', '')) as $nxLine) {
            if (empty($nxLine[0])) continue;
            $nxUses[] = $nxLine[0];
        }
        foreach (nexus_parse_lines(nexus_copt($widget, 'rigs_text', '')) as $nxLine) {
            if (count($nxLine) < 4) continue;
            $nxRigs[] = [
                'budget' => $nxLine[0],
                'use'    => $nxLine[1],
                'name'   => $nxLine[2],
                'badge'  => '',
                'tag'    => $nxLine[3],
                'specs'  => isset($nxLine[4]) && $nxLine[4] !== '' ? array_map('trim', explode(',', $nxLine[4])) : [],
                'price'  => (int) preg_replace('/[^0-9]/', '', $nxLine[5] ?? '0'),
                'prod'   => null,
                'link'   => '',
            ];
        }
    }

    $nxGeniusJson = json_encode([
        'rigs'     => $nxRigs,
        'ctaText'  => trim((string) nexus_copt($widget, 'cta_text', 'مشاهده و سفارش')),
        'ctaLink'  => trim((string) nexus_copt($widget, 'cta_link', '/products')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="پیشنهادگر هوشمند">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        <div class="nx-genius" data-genius data-nx-genius="{{ $nxGeniusJson }}" data-reveal>
            <div>
                <h3>{{ nexus_copt($widget, 'intro_title', 'دو انتخاب، یک پیشنهاد کامل') }}</h3>
                <p>{{ nexus_copt($widget, 'intro_desc') }}</p>
                @if(count($nxBudgets))
                    <span class="nx-genius-lbl">۱. بودجه‌ات چقدر است؟</span>
                    <div class="nx-genius-opts">
                        @foreach($nxBudgets as $nxBudget)
                            <button class="nx-chip" data-genius-budget="{{ $nxBudget }}">{{ $nxBudget }}</button>
                        @endforeach
                    </div>
                @endif
                @if(count($nxUses))
                    <span class="nx-genius-lbl">۲. با سیستم چی‌کار می‌کنی؟</span>
                    <div class="nx-genius-opts">
                        @foreach($nxUses as $nxUi => $nxUse)
                            <button class="nx-chip" data-genius-use="{{ $nxUse }}"><svg width="14" height="14"><use href="#i-{{ $nxUseIcons[$nxUi % count($nxUseIcons)] }}"/></svg> {{ $nxUse }}</button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="nx-genius-res">
                <p style="font-size:12.5px;color:var(--muted)">{{ nexus_copt($widget, 'placeholder_text', 'دو گزینه را انتخاب کن تا پیشنهاد اختصاصی‌ات را همین‌جا ببینی...') }}</p>
            </div>
        </div>
    </div>
</section>
