{{-- ============================================================
    NexusTheme — NX-29 دوئل آرنا (هیرو دو تیم + رأی‌گیری) — فاز ۹
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: دو طرف دوئل (ولت/ماژنتا) با تصویر،
    نشان، نام تیم، چیپ‌ها و نوار نرخ برد + مرکز VS با کیکر/عنوان/
    دکمه‌های انتخاب تیم + نوار آمار زیر دوئل (شمارش‌های data-count).
    دو طرف از «امکانات قالب ← دوئل آرنا» می‌آیند (دو آیتم اول)؛
    انتخاب تیم با data-nx-duel + nx-widgets.js (تغییر data-side و
    رنگ کل آرنا با توست). یک نمونه در هر صفحه — بخش hero اصلی است.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۹ — دو طرف دوئل از صفحهٔ امکانات قالب */
    $nxSides = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx29-duel-hero') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            if (trim((string) ($nxEntry['name'] ?? '')) === '') {
                continue;
            }
            $nxSides[] = [
                'name'  => trim((string) $nxEntry['name']),
                'badge' => trim((string) ($nxEntry['badge'] ?? '')),
                'desc'  => trim((string) ($nxEntry['desc'] ?? '')),
                'chips' => array_values(array_filter(array_map('trim', explode("\n", (string) ($nxEntry['chips'] ?? ''))), fn ($v) => $v !== '')),
                'win'   => max(0, min(100, (int) preg_replace('/[^0-9]/', '', (string) ($nxEntry['win_rate'] ?? '50')))),
                'image' => trim((string) ($nxEntry['image'] ?? '')),
            ];
            if (count($nxSides) === 2) {
                break;
            }
        }
    }

    /* فالبک — دو طرف پیش‌فرض خود قالب (نصب تازه بدون ذخیرهٔ ادمین) */
    if (count($nxSides) < 2) {
        $nxSides = [
            [
                'name' => 'TEAM VOLT', 'badge' => 'GPU SQUAD',
                'desc' => 'گرافیک‌بازهای فریم‌بالا — پرچم‌دار: Phantom RTX 5080 OC',
                'chips' => ['۱۲٬۴۰۰ عضو', 'نرخ برد ۶۸٪', 'برتری: فریم خام'],
                'win' => 68, 'image' => theme_asset('img/gpu.jpg'),
            ],
            [
                'name' => 'TEAM MAGENTA', 'badge' => 'RGB CREW',
                'desc' => 'نورپردازهای استتارکار — پرچم‌دار: Ryzen 9 9950X3D',
                'chips' => ['۱۰٬۸۵۰ عضو', 'نرخ برد ۶۵٪', 'برتری: همگامی نور'],
                'win' => 65, 'image' => theme_asset('img/cpu.jpg'),
            ],
        ];
    }

    $nxSideKeys = ['volt', 'magenta'];
    $nxSideIcons = ['zap', 'flame'];
    $nxSideFallbackImg = [theme_asset('img/gpu.jpg'), theme_asset('img/cpu.jpg')];

    $nxTitle = trim((string) nexus_copt($widget, 'title', 'طرفت را انتخاب کن،|ریگش را ببر'));
    $nxTitleParts = array_map('trim', explode('|', $nxTitle));
    $nxStats = [];
    foreach (nexus_parse_lines(nexus_copt($widget, 'stats_text', '')) as $nxLine) {
        if (!isset($nxLine[1]) || trim((string) $nxLine[1]) === '') {
            continue;
        }
        $nxStats[] = ['n' => trim((string) $nxLine[0]), 't' => trim((string) $nxLine[1])];
    }

    $nxDuelJson = json_encode([
        'sides'   => array_map(fn ($i) => ['key' => $nxSideKeys[$i], 'name' => $nxSides[$i]['name']], array_keys($nxSides)),
        'subText' => 'رنگ آرنا با پرچم تیم تو هماهنگ شد',
    ], JSON_UNESCAPED_UNICODE);
@endphp
<section class="ar-hero nx-scanlines{{ $nxCustom ? ' ' . $nxCustom : '' }} {{ $attrs['class'] }}" data-side="volt" data-nx-duel="{{ $nxDuelJson }}" style="@if($attrs['style']){{ $attrs['style'] }};@endif padding-block:0" aria-label="آرنا — نبرد دو تیم">
    <div class="nx-grid-bg"></div>
    <div class="nx-glow-orb nx-glow-orb--volt ar-orb--a" style="width:460px;height:460px"></div>
    <div class="nx-glow-orb nx-glow-orb--magenta ar-orb--b" style="width:420px;height:420px"></div>
    <div class="ar-duel">

        @foreach($nxSides as $nxI => $nxSide)
            <div class="ar-duel-side ar-side--{{ $nxSideKeys[$nxI] }}">
                <img src="{{ $nxSide['image'] !== '' ? nexus_img($nxSide['image'], 900, 1200) : $nxSideFallbackImg[$nxI] }}" alt="طرف {{ $nxSide['name'] }}" loading="eager">
                <div class="ar-side-info" data-reveal="{{ $nxI === 0 ? 'right' : 'left' }}">
                    @if($nxSide['badge'] !== '')
                        <span class="nx-badge nx-badge--{{ $nxSideKeys[$nxI] }}" style="width:max-content"><svg width="11" height="11"><use href="#i-{{ $nxSideIcons[$nxI] }}"/></svg> {{ $nxSide['badge'] }}</span>
                    @endif
                    <b class="ar-team-name">{{ $nxSide['name'] }}</b>
                    @if($nxSide['desc'] !== '')
                        <span class="text-2" style="font-size:12.5px">{{ $nxSide['desc'] }}</span>
                    @endif
                    @if(count($nxSide['chips']))
                        <div class="flex aic g8" style="flex-wrap:wrap">
                            @foreach($nxSide['chips'] as $nxChip)
                                <span class="nx-chip" style="min-height:30px">{{ $nxChip }}</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="ar-winbar" role="img" aria-label="نرخ برد تیم {{ $nxSide['name'] }} {{ nexus_fa_num($nxSide['win']) }} درصد"><i style="--ar-win:{{ $nxSide['win'] }}%"></i></div>
                </div>
            </div>

            @if($nxI === 0)
                <!-- مرکز دوئل — VS + عنوان + دکمه‌های انتخاب -->
                <div class="ar-center">
                    <div class="ar-vs-badge" aria-hidden="true">VS</div>
                    <div data-reveal>
                        @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                            <span class="nx-hero-kicker"><i></i> {{ nexus_copt($widget, 'head_tag') }}</span>
                        @endif
                        <h1 class="ar-title">{{ $nxTitleParts[0] }}@if(isset($nxTitleParts[1]) && $nxTitleParts[1] !== '')<br><span>{{ $nxTitleParts[1] }}</span>@endif</h1>
                        @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                            <p class="text-2" style="font-size:14px;max-width:460px;margin:14px auto 0;line-height:2">{{ nexus_copt($widget, 'subtitle') }}</p>
                        @endif
                    </div>
                    <div class="flex g12" style="flex-wrap:wrap;justify-content:center" data-reveal>
                        @foreach($nxSides as $nxPI => $nxPickSide)
                            <button type="button" class="nx-btn nx-btn--lg ar-pick{{ $nxPI === 0 ? ' is-on' : '' }}" data-side-pick="{{ $nxSideKeys[$nxPI] }}"><svg width="18" height="18"><use href="#i-{{ $nxSideIcons[$nxPI] }}"/></svg> {{ $nxPickSide['name'] }}</button>
                        @endforeach
                    </div>
                    @if(trim((string) nexus_copt($widget, 'pick_note', '')) !== '')
                        <span class="nx-mono text-muted" style="font-size:10.5px;letter-spacing:1px" data-reveal>{{ nexus_copt($widget, 'pick_note') }}</span>
                    @endif
                </div>
            @endif
        @endforeach

    </div>

    @if(count($nxStats))
        <!-- نوار آمار آرنا — رنگ عدد با تیم انتخابی هماهنگ می‌شود -->
        <div class="ar-statbar" data-reveal>
            @foreach($nxStats as $nxStat)
                <div class="ar-stat"><b data-count="{{ (int) preg_replace('/[^0-9]/', '', $nxStat['n']) }}">۰</b><span>{{ $nxStat['t'] }}</span></div>
            @endforeach
        </div>
    @endif
</section>
