{{-- ============================================================
    NexusTheme — NX-30 نبرد بنچمارک (دو کالا + رزولوشن) — فاز ۹
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: دو کارت کالا (nx-pcard ar-duel-card)
    با نوارهای فریم هر بازی + ستون میانی چیپ‌های رزولوشن (۱۰۸۰p/2K/4K)
    + نشان برتری (ar-adv). بازی‌ها و فریم‌ها از «امکانات قالب ← نبرد
    بنچمارک»؛ دو کالا از تنظیمات خود ویجت (تصویر/قیمت/لینک واقعی).
    سوییچ رزولوشن با data-nx-bench + nx-widgets.js.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'نبرد بنچمارک', 'BENCHMARK WAR', 'دو غول‌آجر، یک میدان؛ میانگین فریم سه عنوان رقابتی با تنظیمات یکسان', '', '');

    /* فاز ۹ — بازی‌ها فقط از صفحهٔ امکانات قالب */
    $nxGames = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx30-bench-war') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            if (trim((string) ($nxEntry['title'] ?? '')) === '') {
                continue;
            }
            $nxA = [(float) ($nxEntry['fhd_a'] ?? 0), (float) ($nxEntry['qhd_a'] ?? 0), (float) ($nxEntry['uhd_a'] ?? 0)];
            $nxB = [(float) ($nxEntry['fhd_b'] ?? 0), (float) ($nxEntry['qhd_b'] ?? 0), (float) ($nxEntry['uhd_b'] ?? 0)];
            if (max($nxA) <= 0 && max($nxB) <= 0) {
                continue;
            }
            $nxGames[] = ['t' => trim((string) $nxEntry['title']), 'a' => $nxA, 'b' => $nxB];
        }
    }

    /* دو کالای واقعی طرفین از تنظیمات ویجت */
    $nxProdA = nexus_widget_product_by_id($widget, 'product_a_id', 'mostviewed');
    $nxProdB = nexus_widget_product_by_id($widget, 'product_b_id', 'mostviewed');

    $nxMaxFps = 0;
    foreach ($nxGames as $nxG) {
        $nxMaxFps = max($nxMaxFps, max($nxG['a']), max($nxG['b']));
    }
    $nxMaxFps = max(1, (int) ceil($nxMaxFps));

    $nxSides = [
        'a' => ['key' => 'volt', 'badge' => trim((string) nexus_copt($widget, 'side_a_label', 'تیم ولت')), 'icon' => 'zap', 'color' => 'volt', 'prod' => $nxProdA, 'fallbackImg' => theme_asset('img/gpu.jpg')],
        'b' => ['key' => 'magenta', 'badge' => trim((string) nexus_copt($widget, 'side_b_label', 'تیم ماژنتا')), 'icon' => 'flame', 'color' => 'magenta', 'prod' => $nxProdB, 'fallbackImg' => theme_asset('img/gpu2.jpg')],
    ];

    /* دادهٔ JSON برای سوییچ رزولوشن سمت کاربر */
    $nxBenchJson = json_encode([
        'games'   => $nxGames,
        'maxFps'  => $nxMaxFps,
        'labels'  => ['برتری ' . $nxSides['a']['badge'], 'برتری ' . $nxSides['b']['badge']],
    ], JSON_UNESCAPED_UNICODE);

    /* میانگین فریم اولیه (۱۰۸۰p) برای رندر سروری نوارها */
    $nxInitA = [];
    $nxInitB = [];
    foreach ($nxGames as $nxG) {
        $nxInitA[] = $nxG['a'][0];
        $nxInitB[] = $nxG['b'][0];
    }
@endphp
@if(count($nxGames))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="نبرد بنچمارک">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="ar-bench" data-bench data-nx-bench="{{ $nxBenchJson }}" data-reveal="zoom">

                @foreach(['a', 'b'] as $nxSideKey)
                    @php
                        $nxSide = $nxSides[$nxSideKey];
                        $nxVals = $nxSideKey === 'a' ? $nxInitA : $nxInitB;
                        $nxProd = $nxSide['prod'];
                        $nxPrice = $nxProd ? $nxProd->getLowestPrice(true) : null;
                        $nxOld = $nxProd ? $nxProd->getLowestDiscount(true) : null;
                        $nxImg = $nxProd && $nxProd->image ? nexus_img($nxProd->image, 800, 500) : $nxSide['fallbackImg'];
                    @endphp
                    <article class="nx-pcard ar-duel-card" data-bench-side="{{ $nxSide['key'] }}">
                        <div class="nx-pcard-media">
                            <span class="nx-badge nx-badge--{{ $nxSide['color'] }}" style="position:absolute;top:12px;inset-inline-start:12px;z-index:2"><svg width="11" height="11"><use href="#i-{{ $nxSide['icon'] }}"/></svg> {{ $nxSide['badge'] }}</span>
                            <a href="{{ $nxProd ? route('front.products.show', ['product' => $nxProd]) : '#' }}" aria-label="{{ $nxProd ? $nxProd->title : $nxSide['badge'] }}"><img src="{{ $nxImg }}" alt="{{ $nxProd ? $nxProd->title : 'کالای ' . $nxSide['badge'] }}" loading="lazy"></a>
                        </div>
                        <div class="nx-pcard-body">
                            <div class="nx-pcard-title">
                                @if($nxProd)
                                    <a href="{{ route('front.products.show', ['product' => $nxProd]) }}">{{ $nxProd->title }}</a>
                                @else
                                    <span>کالای {{ $nxSide['badge'] }} — از تنظیمات ویجت انتخاب کنید</span>
                                @endif
                            </div>
                            @foreach($nxGames as $nxGi => $nxGame)
                                <div class="ar-game" style="{{ $nxGi === 0 ? 'margin-top:14px' : '' }}">
                                    <div class="ar-bar-row"><span>{{ $nxGame['t'] }}</span><b data-bench-val>{{ nexus_fa_num($nxVals[$nxGi]) }}</b></div>
                                    <div class="ar-bar" data-reveal><i style="--w:{{ min(100, (int) round($nxVals[$nxGi] / $nxMaxFps * 100)) }}%"></i></div>
                                </div>
                            @endforeach
                            <div class="nx-pcard-foot" style="margin-top:16px">
                                @if($nxProd)
                                    <div class="nx-price{{ $nxOld && $nxOld > $nxPrice ? ' nx-price--special' : '' }}">
                                        @if($nxOld && $nxOld > $nxPrice)<del>{{ nexus_fa_num(number_format($nxOld)) }}</del>@endif
                                        @if($nxPrice !== null)<b>{{ nexus_fa_num(number_format($nxPrice)) }}<small>تومان</small></b>@endif
                                    </div>
                                    <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.products.show', ['product' => $nxProd]) }}" aria-label="مشاهده و خرید {{ $nxProd->title }}"><svg width="15" height="15"><use href="#i-cart"/></svg></a>
                                @endif
                            </div>
                        </div>
                    </article>

                    @if($nxSideKey === 'a')
                        <!-- ستون میانی — چیپ‌های رزولوشن + نشان برتری -->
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
                    @endif
                @endforeach

            </div>
        </div>
    </section>
@endif
