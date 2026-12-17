{{-- ============================================================
    NexusTheme — NX-22 آزمایشگاه VRAM — فاز ۸
    ------------------------------------------------------------
    بازی‌ها نامحدود از «امکانات قالب ← آزمایشگاه VRAM»
    (option با کلید theme_page_nx22-vram-lab): برچسب چیپ، نام کامل،
    نیاز VRAM در 1080p/1440p/4K و آیکون. فالبک: خطوط دستی قبلی و بعد
    بازی‌های نمونه. کالای پیشنهادی آزمایشگاه از تنظیمات ویجت می‌آید.
    دادهٔ بازی‌ها JSON (data-nx-vram) — nx-widgets.js.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'آیا رم گرافیکت کافی است؟', 'VRAM LAB', 'بازی و رزولوشن را انتخاب کن؛ آزمایشگاه جواب دقیق می‌دهد', '', '', true);

    /* فاز ۸ — منبع بازی‌ها: صفحهٔ امکانات قالب (پیش‌فرض) */
    $nxGames = [];
    $nxPageEntries = [];
    if ((string) nexus_copt($widget, 'source', 'page') === 'page') {
        $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx22-vram-lab') : null;
        if ($nxPageDef !== null) {
            $nxPageEntries = theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']);
        }
    }

    foreach ($nxPageEntries as $nxEntry) {
        $nxLabel = trim((string) ($nxEntry['label'] ?? ''));
        if ($nxLabel === '') {
            continue;
        }
        $nxGames[] = [
            'label' => $nxLabel,
            'name'  => trim((string) ($nxEntry['name'] ?? '')) !== '' ? trim((string) $nxEntry['name']) : $nxLabel,
            'need'  => [
                max(0.5, (float) preg_replace('/[^0-9.]/', '', (string) ($nxEntry['need_1080'] ?? '8')) ?: 8),
                max(0.5, (float) preg_replace('/[^0-9.]/', '', (string) ($nxEntry['need_1440'] ?? '10')) ?: 10),
                max(0.5, (float) preg_replace('/[^0-9.]/', '', (string) ($nxEntry['need_4k'] ?? '14')) ?: 14),
            ],
            'icon'  => trim((string) ($nxEntry['icon'] ?? '')) !== '' ? trim((string) $nxEntry['icon']) : 'gamepad',
        ];
    }

    /* فالبک — خطوط دستی قبلی (برچسب|نام کامل|1080p|1440p|4K) */
    if (empty($nxGames)) {
        $nxIcons = ['gamepad', 'swords', 'trophy', 'rocket'];
        foreach (nexus_parse_lines(nexus_copt($widget, 'games_text', '')) as $nxI => $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxGames[] = [
                'label' => $nxLine[0],
                'name'  => !empty($nxLine[1]) ? $nxLine[1] : $nxLine[0],
                'need'  => [(float) ($nxLine[2] ?? 8), (float) ($nxLine[3] ?? 10), (float) ($nxLine[4] ?? 14)],
                'icon'  => $nxIcons[$nxI % count($nxIcons)],
            ];
        }
    }

    /* فالبک دوم — بازی‌های نمونهٔ قالب */
    if (empty($nxGames)) {
        $nxGames = [
            ['label' => 'بازی نمونه ۱', 'name' => 'بازی نمونه ۱', 'need' => [7, 9, 12], 'icon' => 'gamepad'],
            ['label' => 'بازی نمونه ۲', 'name' => 'بازی نمونه ۲', 'need' => [8, 10, 14], 'icon' => 'swords'],
        ];
    }

    $nxVramJson = json_encode([
        'games'     => $nxGames,
        'prefix'    => trim((string) nexus_copt($widget, 'sentence_prefix', 'مصرف VRAM تخمینی برای')),
        'suffix'    => trim((string) nexus_copt($widget, 'sentence_suffix', 'در این تنظیمات:')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="آزمایشگاه VRAM">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        <div class="nx-vram" data-vram data-nx-vram="{{ $nxVramJson }}" data-reveal>
            <div class="nx-genius-opts" style="margin-bottom:12px">
                @foreach($nxGames as $nxI => $nxGame)
                    <button class="nx-chip{{ $nxI === 1 || count($nxGames) === 1 ? ' is-on' : '' }}" data-vram-game="{{ $nxI }}"><svg width="14" height="14"><use href="#i-{{ $nxGame['icon'] }}"/></svg> {{ $nxGame['label'] }}</button>
                @endforeach
            </div>
            <div class="nx-genius-opts" style="margin-bottom:12px">
                <button class="nx-chip" data-vram-res="0">1080p</button>
                <button class="nx-chip is-on" data-vram-res="1">1440p</button>
                <button class="nx-chip" data-vram-res="2">4K</button>
                <span style="width:10px"></span>
                <button class="nx-chip" data-vram-q="0.8">متوسط</button>
                <button class="nx-chip is-on" data-vram-q="1">بالا</button>
                <button class="nx-chip" data-vram-q="1.25">اولترا</button>
            </div>
            <div style="font-size:12px;color:var(--muted)">
                {{ nexus_copt($widget, 'sentence_prefix', 'مصرف VRAM تخمینی برای') }}
                <b class="nx-vram-game-lbl" style="color:var(--text)">{{ $nxGames[min(1, count($nxGames) - 1)]['name'] }}</b>
                {{ nexus_copt($widget, 'sentence_suffix', 'در این تنظیمات:') }}
            </div>
            <div class="nx-vram-scale">
                <i>2GB</i><i>4GB</i><i>6GB</i><i>8GB</i><i>12GB</i><i>16GB</i><i>24GB</i>
            </div>
            <div class="nx-vram-verdict warn"><svg width="15" height="15"><use href="#i-bell"/></svg> در حال محاسبه...</div>
            @php
                /* کارت پیشنهادی آزمایشگاه: کالای واقعی فروشگاه */
                $nxVramProd = nexus_widget_product_by_id($widget, 'product_id', 'mostviewed');
            @endphp
            @if($nxVramProd)
                @php
                    $nxVramPrice = $nxVramProd->getLowestPrice(true);
                    $nxVramOff = front_product_discount_percent($nxVramProd);
                @endphp
                <a class="nx-prod-chip" href="{{ route('front.products.show', ['product' => $nxVramProd]) }}">
                    <img src="{{ $nxVramProd->image ? nexus_img($nxVramProd->image, 120, 120) : asset('/no-image-product.svg') }}" alt="{{ $nxVramProd->image_alt ?: $nxVramProd->title }}" loading="lazy">
                    <div>
                        <b>{{ $nxVramProd->title }}</b>
                        <span>پیشنهاد آزمایشگاه{{ $nxVramProd->category ? ' — ' . $nxVramProd->category->title : '' }}{{ $nxVramOff && $nxVramOff > 0 ? ' — ' . nexus_fa_num($nxVramOff) . '٪ تخفیف' : '' }}</span>
                    </div>
                    @if($nxVramPrice !== null)<span class="nx-price">{{ nexus_fa_num(number_format($nxVramPrice)) }}<small>تومان</small></span>@endif
                </a>
            @endif
        </div>
    </div>
</section>
