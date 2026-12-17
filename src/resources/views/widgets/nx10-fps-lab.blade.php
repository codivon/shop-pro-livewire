{{-- ============================================================
    NexusTheme — NX-10 آزمایشگاه فریم (FPS Lab)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-fps-lab با چیپ انتخاب کارت/کیفیت،
    مقدار زنده، کشوی درگ‌پذیر و کارت بازی‌ها. دادهٔ فریم‌ها به‌صورت
    JSON درون صفحه (<script data-nx-fps>) — nx-widgets.js می‌خواند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'آزمایشگاه فریم — کشو را بکش', 'FPS LAB', '', '', '', false);

    /* فاز ۶ — منبع اصلی: صفحهٔ اختصاصی قالب در پنل مدیریت (آیتم‌های نامحدود).
       اگر صفحهٔ «nx10-fps-lab» در AdminPages قالب تعریف و در پنل پر شده باشد،
       کارت‌ها و بازی‌ها از همان‌جا خوانده می‌شوند؛ نبودش = فالبک کامل به
       تنظیمات خود ابزارک (کارت‌های ۱..۳ و فهرست بازی‌ها). */
    $nxGpus = [];
    $nxGames = [];

    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx10-fps-lab') : null;
    if ($nxPageDef !== null) {
        $nxEntries = theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']);
        foreach ($nxEntries as $nxEntry) {
            $nxName = trim((string) ($nxEntry['title'] ?? ''));
            if ($nxName === '') {
                continue;
            }
            if (($nxEntry['type'] ?? 'gpu') === 'game') {
                $nxGames[] = ['name' => $nxName, 'factor' => (float) (is_numeric($nxEntry['data'] ?? '') ? $nxEntry['data'] : 1)];
            } else {
                $nxVals = array_values(array_filter(array_map('trim', explode(',', (string) ($nxEntry['data'] ?? ''))), fn ($v) => $v !== '' && is_numeric($v)));
                if (count($nxVals) < 5) {
                    $nxVals = [240, 165, 144, 112, 86];
                }
                $nxProd = null;
                if ((int) ($nxEntry['product_id'] ?? 0) > 0) {
                    try {
                        $nxProd = \App\Models\Product::query()->published()->find((int) $nxEntry['product_id']);
                    } catch (\Throwable $e) {
                        $nxProd = null;
                    }
                }
                $nxGpus[] = [
                    'name'  => $nxName,
                    'data'  => array_map('floatval', $nxVals),
                    'link'  => $nxProd ? route('front.products.show', ['product' => $nxProd]) : '',
                    'price' => $nxProd ? ($nxProd->getLowestPrice(true) !== null ? nexus_fa_num(number_format($nxProd->getLowestPrice(true))) . ' تومان' : '') : '',
                ];
            }
        }
    }

    /* فالبک — بدون آیتم در صفحهٔ اختصاصی: تنظیمات خود ابزارک (رفتار قبلی) */
    if (empty($nxGpus)) {
        $nxDefault = (int) nexus_copt($widget, 'default_gpu', 2) ?: 2;
        for ($nxI = 1; $nxI <= 3; $nxI++) {
            $nxName = trim((string) nexus_copt($widget, 'gpu' . $nxI . '_name', ''));

            /* هر GPU می‌تواند به یک کالای واقعی وصل شود (نام و لینک از کالا) */
            $nxProd = nexus_widget_product_by_id($widget, 'gpu' . $nxI . '_product_id', 'newest');
            if ($nxProd) {
                $nxName = $nxProd->title;
            }
            if ($nxName === '') {
                continue;
            }
            $nxRaw = (string) nexus_copt($widget, 'gpu' . $nxI . '_data', '');
            $nxVals = array_values(array_filter(array_map('trim', explode(',', $nxRaw)), fn ($v) => $v !== '' && is_numeric($v)));
            if (count($nxVals) < 5) {
                $nxVals = [240, 165, 144, 112, 86];
            }
            $nxGpus[] = [
                'name' => $nxName,
                'data' => array_map('floatval', $nxVals),
                'link' => $nxProd ? route('front.products.show', ['product' => $nxProd]) : '',
                'price' => $nxProd ? ($nxProd->getLowestPrice(true) !== null ? nexus_fa_num(number_format($nxProd->getLowestPrice(true))) . ' تومان' : '') : '',
            ];
        }
        if (empty($nxGpus)) {
            $nxGpus = [
                ['name' => 'کارت پایه', 'data' => [240, 165, 144, 112, 86], 'link' => '', 'price' => ''],
                ['name' => 'کارت میانه', 'data' => [300, 210, 178, 140, 108], 'link' => '', 'price' => ''],
                ['name' => 'کارت پرچمدار', 'data' => [380, 290, 240, 190, 150], 'link' => '', 'price' => ''],
            ];
        }
    }

    if (empty($nxGames)) {
        $nxFactors = array_map('trim', explode(',', (string) nexus_copt($widget, 'game_factors', '1,.92,1.25,.68,1.1,.82')));
        $nxGameNames = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'games_text', '')) as $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine !== '') {
                $nxGameNames[] = $nxLine;
            }
        }
        foreach ($nxGameNames as $nxI => $nxName) {
            $nxGames[] = ['name' => $nxName, 'factor' => (float) ($nxFactors[$nxI] ?? 1)];
        }
        if (empty($nxGames)) {
            $nxGames = [
                ['name' => 'بازی نمونه ۱', 'factor' => 1],
                ['name' => 'بازی نمونه ۲', 'factor' => .92],
                ['name' => 'بازی نمونه ۳', 'factor' => 1.25],
            ];
        }
    }

    $nxDefault = (int) nexus_copt($widget, 'default_gpu', 2) ?: 2;
    $nxFpsJson = json_encode([
        'default' => min(count($nxGpus), max(1, $nxDefault)) - 1,
        'gpus' => $nxGpus,
        'games' => $nxGames,
    ], JSON_UNESCAPED_UNICODE);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="آزمایشگاه فریم">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        <div class="nx-fps-lab" data-reveal data-nx-fps="{{ $nxFpsJson }}">
            <div class="flex aic jbc" style="flex-wrap:wrap;gap:14px">
                @if($head)
                    <div>
                        @if($head['tag'] !== '')<span class="nx-sec-tag">{{ $head['tag'] }}</span>@endif
                        <h2 class="nx-sec-title" style="font-size:24px">{{ $head['title'] }}</h2>
                    </div>
                @endif
                <div class="flex g8" role="group" aria-label="انتخاب کارت گرافیک">
                    @foreach($nxGpus as $nxI => $nxGpu)
                        <button class="nx-chip{{ $nxI === (min(count($nxGpus), max(1, $nxDefault)) - 1) ? ' is-on' : '' }}" data-fps-gpu="{{ $nxI }}">{{ $nxGpu['name'] }}@if($nxGpu['price'] !== '') <small style="color:var(--volt);font-size:10px">{{ $nxGpu['price'] }}</small>@endif</button>
                    @endforeach
                </div>
                <a id="nxFpsBuyLink" class="nx-btn nx-btn--primary nx-btn--sm" href="{{ $nxGpus[min(count($nxGpus), max(1, $nxDefault)) - 1]['link'] ?: '/products' }}" aria-label="خرید کارت انتخابی"><svg width="15" height="15"><use href="#i-cart"/></svg> خرید کارت انتخابی</a>
            </div>
            <div class="flex g8 mt16" role="group" aria-label="انتخاب کیفیت">
                <button class="nx-chip" data-fps-quality="low">Low</button>
                <button class="nx-chip" data-fps-quality="mid">Medium</button>
                <button class="nx-chip is-on" data-fps-quality="high">High</button>
                <button class="nx-chip" data-fps-quality="ultra">Ultra</button>
            </div>
            <div class="nx-fps-value"><b>۰</b><small>تنظیمات بالا | رزولوشن ۱۰۸۰p</small></div>
            <div class="nx-fps-slider" aria-hidden="true">
                <div class="nx-fps-fill" style="width:60%"></div>
                <div class="nx-fps-thumb" style="--fps:60%"></div>
            </div>
            <div class="nx-fps-games">
                @foreach($nxGames as $nxGame)
                    <div class="nx-fps-game" data-fps-game="{{ $nxGame['factor'] }}"><b>۰</b><span>{{ $nxGame['name'] }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
</section>
