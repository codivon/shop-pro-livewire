{{-- ============================================================
    NexusTheme — NX-30 نبرد بنچمارک — فاز ۱۰
    ------------------------------------------------------------
    مارک‌آپ پایه از index-2.html: دو کارت طرف (nx-pcard ar-duel-card)
    با نوارهای فریم هر بازی + ستون میانی چیپ‌های رزولوشن (۱۰۸۰p/2K/4K)
    + نشان برتری (ar-adv).
    فاز ۱۰ — طرف‌ها از «امکانات قالب ← نبرد بنچمارک» می‌آیند: هر طرف یا
    کالای فروشگاه (تصویر/عنوان/قیمت/لینک از خود کالا) یا تصویر + عنوان دستی.
    دو آیتم = یک نبرد؛ چهار آیتم (۲×۲) = دو نبرد که اسلایدر رندر می‌شود.
    فریم‌های هر طرف (بازی|۱۰۸۰p|2K|4K) در همان آیتم ثبت می‌شود و ردیف‌های
    مقایسه از اتحاد نام بازی‌های دو طرف ساخته می‌شود.
    سوییچ رزولوشن با data-nx-bench + سوییچ نبردها با data-nx-bench-slider.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'نبرد بنچمارک', 'BENCHMARK WAR', 'دو غول‌آجر، یک میدان؛ میانگین فریم عنوان‌های رقابتی با تنظیمات یکسان', '', '');

    /* فاز ۱۰ — طرف‌های نبرد فقط از صفحهٔ امکانات قالب */
    $nxSides = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx30-bench-war') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            $nxBadge = trim((string) ($nxEntry['badge'] ?? ''));
            if ($nxBadge === '') {
                continue;
            }

            $nxMode = trim((string) ($nxEntry['mode'] ?? 'product')) === 'image' ? 'image' : 'product';
            $nxProd = null;
            $nxTitle = '';
            $nxImg = '';
            $nxLink = '';
            $nxPrice = null;
            $nxOld = null;

            if ($nxMode === 'product') {
                $nxProd = nexus_product_by_id_strict($nxEntry['product_id'] ?? '');
            }

            if ($nxProd) {
                $nxTitle = (string) $nxProd->title;
                $nxImg = $nxProd->image ? nexus_img($nxProd->image, 800, 500) : theme_asset('img/gpu.jpg');
                $nxLink = route('front.products.show', ['product' => $nxProd]);
                $nxPrice = $nxProd->getLowestPrice(true);
                $nxOld = $nxProd->getLowestDiscount(true);
            } else {
                $nxManualImg = trim((string) ($nxEntry['image'] ?? ''));
                $nxImg = $nxManualImg !== '' ? nexus_img($nxManualImg, 800, 500) : theme_asset('img/gpu2.jpg');
                $nxTitle = trim((string) ($nxEntry['title'] ?? ''));
                if ($nxTitle === '') {
                    $nxTitle = $nxBadge;
                }
            }

            /* فریم‌های این طرف: هر خط «بازی|۱۰۸۰p|2K|4K» */
            $nxGames = [];
            foreach (preg_split('/\r\n|\r|\n/', (string) ($nxEntry['games_text'] ?? '')) as $nxLine) {
                $nxParts = array_map('trim', explode('|', $nxLine));
                if (count($nxParts) < 2 || $nxParts[0] === '') {
                    continue;
                }
                $nxGames[$nxParts[0]] = [
                    (float) ($nxParts[1] ?? 0),
                    (float) ($nxParts[2] ?? 0),
                    (float) ($nxParts[3] ?? 0),
                ];
            }

            $nxSides[] = [
                'badge' => $nxBadge,
                'name'  => trim((string) ($nxEntry['battle_name'] ?? '')),
                'title' => $nxTitle,
                'img'   => $nxImg,
                'link'  => $nxLink,
                'price' => $nxPrice,
                'old'   => $nxOld,
                'prod'  => $nxProd,
                'games' => $nxGames,
            ];
        }
    }

    /* جفت‌جفت طرف‌ها = نبردها (طرف فردِ آخر ناقص است و رندر نمی‌شود) */
    $nxBattles = [];
    for ($nxI = 0; $nxI + 1 < count($nxSides); $nxI += 2) {
        $nxA = $nxSides[$nxI];
        $nxB = $nxSides[$nxI + 1];

        /* اتحاد نام بازی‌های دو طرف — فقط بازی‌هایی که دست‌کم یک فریم دارند */
        $nxRows = [];
        $nxMax = 0;
        foreach (array_unique(array_merge(array_keys($nxA['games']), array_keys($nxB['games']))) as $nxName) {
            $ga = $nxA['games'][$nxName] ?? [0, 0, 0];
            $gb = $nxB['games'][$nxName] ?? [0, 0, 0];
            if (max($ga) <= 0 && max($gb) <= 0) {
                continue;
            }
            $nxRows[] = ['t' => $nxName, 'a' => $ga, 'b' => $gb];
            $nxMax = max($nxMax, max($ga), max($gb));
        }

        if ($nxRows === []) {
            continue;
        }

        $nxBattles[] = [
            'a' => $nxA, 'b' => $nxB, 'games' => $nxRows,
            'name' => trim((string) ($nxA['name'] ?? '')) !== '' ? trim((string) $nxA['name']) : 'نبرد ' . nexus_fa_num(count($nxBattles) + 1),
            'max' => max(1, (int) ceil($nxMax)),
        ];
    }

    $nxLayout = trim((string) nexus_copt($widget, 'layout', 'bench'));
@endphp
@if(count($nxBattles))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="نبرد بنچمارک">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])

            @if(count($nxBattles) > 1)
                {{-- فاز ۱۰ — چند نبرد = اسلایدر (هر اسلاید یک نبرد کامل) --}}
                <div class="ar-bench-slider" data-nx-bench-slider>
                    <div class="ar-bench-track">
                        @foreach($nxBattles as $nxBi => $nxBattle)
                            @php
                                $nxBenchJson = json_encode([
                                    'games'  => $nxBattle['games'],
                                    'maxFps' => $nxBattle['max'],
                                    'labels' => ['برتری ' . $nxBattle['a']['badge'], 'برتری ' . $nxBattle['b']['badge']],
                                ], JSON_UNESCAPED_UNICODE);
                            @endphp
                            <div class="ar-bench-slide{{ $nxBi === 0 ? ' is-on' : '' }}">
                                <div class="ar-bench-name"><svg width="15" height="15"><use href="#i-zap"/></svg> {{ $nxBattle['name'] }}</div>
                                <div class="ar-bench" data-bench data-nx-bench="{{ $nxBenchJson }}">
                                    @include('front::widgets.partials.nx30-side', ['side' => $nxBattle['a'], 'key' => 'a', 'battle' => $nxBattle])
                                    <div class="ar-bench-mid">
                                        <b style="font-size:13.5px">رزولوشن نبرد</b>
                                        <div class="flex g8" style="flex-wrap:wrap;justify-content:center" role="group" aria-label="انتخاب رزولوشن">
                                            <button class="nx-chip is-on" data-bench-mode="0">۱۰۸۰p</button>
                                            <button class="nx-chip" data-bench-mode="1">2K</button>
                                            <button class="nx-chip" data-bench-mode="2">4K</button>
                                        </div>
                                        <div class="nx-divider" style="width:100%"></div>
                                        <span class="ar-adv-note" data-bench-adv style="color:var(--volt)">—</span>
                                        <div class="ar-adv" aria-hidden="true"><i></i></div>
                                        <span class="text-muted" style="font-size:10.5px;line-height:1.9">نشان را دنبال کن؛ هرچه به رنگ تیمی نزدیک شود، برتری آن تیم در میانگین فریم بیشتر است</span>
                                        @if(trim((string) nexus_copt($widget, 'update_note', '')) !== '')
                                            <span class="nx-badge nx-badge--line" style="width:max-content"><svg width="11" height="11"><use href="#i-clock"/></svg> {{ nexus_copt($widget, 'update_note') }}</span>
                                        @endif
                                    </div>
                                    @include('front::widgets.partials.nx30-side', ['side' => $nxBattle['b'], 'key' => 'b', 'battle' => $nxBattle])
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="ar-bench-nav" role="tablist" aria-label="انتخاب نبرد">
                        @foreach($nxBattles as $nxBi => $nxBattle)
                            <button class="nx-chip{{ $nxBi === 0 ? ' is-on' : '' }}" data-bench-slide="{{ $nxBi }}">نبرد {{ nexus_fa_num($nxBi + 1) }}</button>
                        @endforeach
                    </div>
                </div>
            @else
                {{-- تک‌نبرد — چیدمان سه‌ستونهٔ قالب (یا دو کارت ساده) --}}
                @php
                    $nxBattle = $nxBattles[0];
                    $nxBenchJson = json_encode([
                        'games'  => $nxBattle['games'],
                        'maxFps' => $nxBattle['max'],
                        'labels' => ['برتری ' . $nxBattle['a']['badge'], 'برتری ' . $nxBattle['b']['badge']],
                    ], JSON_UNESCAPED_UNICODE);
                @endphp
                @if($nxLayout === 'bench')
                    <div class="ar-bench-name"><svg width="15" height="15"><use href="#i-zap"/></svg> {{ $nxBattle['name'] }}</div>
                    <div class="ar-bench" data-bench data-nx-bench="{{ $nxBenchJson }}" data-reveal="zoom">
                        @include('front::widgets.partials.nx30-side', ['side' => $nxBattle['a'], 'key' => 'a', 'battle' => $nxBattle])
                        <div class="ar-bench-mid">
                            <b style="font-size:13.5px">رزولوشن نبرد</b>
                            <div class="flex g8" style="flex-wrap:wrap;justify-content:center" role="group" aria-label="انتخاب رزولوشن">
                                <button class="nx-chip is-on" data-bench-mode="0">۱۰۸۰p</button>
                                <button class="nx-chip" data-bench-mode="1">2K</button>
                                <button class="nx-chip" data-bench-mode="2">4K</button>
                            </div>
                            <div class="nx-divider" style="width:100%"></div>
                            <span class="ar-adv-note" data-bench-adv style="color:var(--volt)">—</span>
                            <div class="ar-adv" aria-hidden="true"><i></i></div>
                            <span class="text-muted" style="font-size:10.5px;line-height:1.9">نشان را دنبال کن؛ هرچه به رنگ تیمی نزدیک شود، برتری آن تیم در میانگین فریم بیشتر است</span>
                            @if(trim((string) nexus_copt($widget, 'update_note', '')) !== '')
                                <span class="nx-badge nx-badge--line" style="width:max-content"><svg width="11" height="11"><use href="#i-clock"/></svg> {{ nexus_copt($widget, 'update_note') }}</span>
                            @endif
                        </div>
                        @include('front::widgets.partials.nx30-side', ['side' => $nxBattle['b'], 'key' => 'b', 'battle' => $nxBattle])
                    </div>
                @else
                    <div class="flex g16" style="flex-wrap:wrap;align-items:stretch">
                        @include('front::widgets.partials.nx30-side', ['side' => $nxBattle['a'], 'key' => 'a', 'battle' => $nxBattle])
                        @include('front::widgets.partials.nx30-side', ['side' => $nxBattle['b'], 'key' => 'b', 'battle' => $nxBattle])
                    </div>
                @endif
            @endif
        </div>
    </section>
@endif
