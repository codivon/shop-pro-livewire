{{-- ============================================================
    NexusTheme — NX-01 اسلایدر هیرو (سکشن «معرفی فروشگاه» قالب NEXSU)
    ------------------------------------------------------------
    فاز ۴ — ابزارک به «اسلایدر کامل» تبدیل شد: هر رکورد اسلایدرِ گروه
    انتخاب‌شده (پیش‌فرض hero_slider) = یک پنِ کامل هیرو شامل تصویر + عنوان +
    توضیحات + دکمه‌های CTA + کارت‌های شناور + آمار. عنوان/توضیح از خود رکورد
    اسلایدر می‌آیند؛ بقیهٔ اجزا از «شخصی‌سازی گروه» (group_settings که در فرم
    اسلایدر پنل با تیک‌خوردن گروه هیرو باز می‌شود) و در نبودشان از تنظیمات
    دستی همین ابزارک (فالبک کامل — رفتار قدیمی) تغذیه می‌شوند.
    مارک‌آپ عیناً index.html: nx-hero با گرید/هاله/اسکن‌لاین، عنوان کینتیک،
    CTA دوتایی مغناطیسی، آمار شمارشی (data-count) و ستون تصویر با کارت‌های
    شناور پارالاکسی؛ پن‌ها با nx-hv-panes (CSS فاز ۴) و JS چرخانندهٔ
    nx-widgets.js (data-nx-hero-slider) جابه‌جا می‌شوند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* نقشهٔ رنگ آیکون‌ها (هالهٔ رنگی کارت‌های شناور) */
    $nxFColor = ['monitor' => 'volt', 'fan' => 'cyan', 'shield' => 'magenta', 'zap' => 'amber', 'cpu' => 'cyan', 'gpu-sym' => 'volt', 'trophy' => 'amber', 'rocket' => 'volt', 'play' => 'magenta', 'news' => 'cyan', 'user' => 'amber', 'wallet' => 'amber'];

    /* ---------- تنظیمات دستی ابزارک (فالبک همهٔ اجزا) ---------- */
    $nxKicker0 = trim((string) nexus_copt($widget, 'kicker', ''));
    $nxTitleParts0 = [];
    foreach ([1 => 'title_1', 2 => 'title_2', 3 => 'title_3'] as $nxKey) {
        $nxPart = trim((string) nexus_copt($widget, $nxKey, ''));
        if ($nxPart !== '') {
            $nxTitleParts0[] = $nxPart;
        }
    }
    $nxSub0 = trim((string) nexus_copt($widget, 'subtitle', ''));
    $nxBtn10 = ['text' => trim((string) nexus_copt($widget, 'btn1_text', '')), 'link' => (string) nexus_copt($widget, 'btn1_link', '/products'), 'icon' => (string) nexus_copt($widget, 'btn1_icon', 'rocket')];
    $nxBtn20 = ['text' => trim((string) nexus_copt($widget, 'btn2_text', '')), 'link' => (string) nexus_copt($widget, 'btn2_link', '/blog'), 'icon' => (string) nexus_copt($widget, 'btn2_icon', 'play')];
    $nxFloats0 = [];
    for ($nxI = 1; $nxI <= 3; $nxI++) {
        $nxT = trim((string) nexus_copt($widget, 'float' . $nxI . '_title', ''));
        if ($nxT === '') {
            continue;
        }
        $nxIco = (string) nexus_copt($widget, 'float' . $nxI . '_icon', 'zap');
        $nxFloats0[] = ['title' => $nxT, 'sub' => trim((string) nexus_copt($widget, 'float' . $nxI . '_sub', '')), 'icon' => $nxIco, 'color' => $nxFColor[$nxIco] ?? 'volt'];
    }

    /* منبع آمار — واقعی (شمارش فروشگاه) یا دستی (فقط حالت دستی هیرو) */
    $nxStats0 = [];
    if ((string) nexus_copt($widget, 'stats_source', 'db') === 'db') {
        $nxCounts = nexus_shop_counts($widget);
        $nxStatMap = [
            'products' => ['کالای اورجینال', 'cpu'],
            'brands'   => ['برند رسمی', 'trophy'],
            'posts'    => ['مقالهٔ تخصصی', 'news'],
            'users'    => ['کاربر فعال', 'user'],
        ];
        foreach ($nxStatMap as $nxK => $nxPair) {
            if (($nxCounts[$nxK] ?? 0) > 0) {
                $nxStats0[] = ['value' => $nxCounts[$nxK], 'label' => $nxPair[0]];
            }
        }
    }
    if (count($nxStats0) < 2) {
        $nxStats0 = [];
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxVal = trim((string) nexus_copt($widget, 'stat' . $nxI . '_value', ''));
            $nxLbl = trim((string) nexus_copt($widget, 'stat' . $nxI . '_label', ''));
            if ($nxVal !== '' && $nxLbl !== '') {
                $nxStats0[] = ['value' => $nxVal, 'label' => $nxLbl];
            }
        }
    }

    /* ---------- پن‌ها از اسلایدرهای فروشگاه (فاز ۴) ---------- */
    $nxSlides = collect();
    if ((string) nexus_copt($widget, 'media_source', 'slider') === 'slider') {
        $nxSlides = nexus_widget_sliders($widget, (string) nexus_copt($widget, 'hero_slider_group', 'hero_slider'), 6)
            ->filter(fn ($nxS) => trim((string) $nxS->image) !== '')
            ->values();
    }

    $nxPanes = [];
    foreach ($nxSlides as $nxS) {
        /* شخصی‌سازی گروه هیرو برای همین اسلاید (از فرم اسلایدر پنل) */
        $nxGs = method_exists($nxS, 'groupSettingsFor') ? $nxS->groupSettingsFor('hero_slider') : [];

        $nxGv = fn (string $nxK, ?string $nxFb = '') => isset($nxGs[$nxK]) && trim((string) $nxGs[$nxK]) !== ''
            ? trim((string) $nxGs[$nxK])
            : $nxFb;

        /* عنوان اسلاید — تقسیم با «|» به اجزای کینتیک (جزء میانی توخالی)؛
           بدون «|» = یک جزء ساده. فالبک: تنظیمات دستی ابزارک. */
        $nxSlideTitle = trim((string) $nxS->title);
        if ($nxSlideTitle !== '') {
            $nxTitleParts = array_values(array_filter(array_map('trim', explode('|', $nxSlideTitle)), fn ($nxP) => $nxP !== ''));
        } else {
            $nxTitleParts = $nxTitleParts0;
        }

        /* دکمه‌ها — شخصی‌سازی گروه ← فالبک تنظیمات ابزارک */
        $nxBtn1 = [
            'text' => $nxGv('btn1_text', $nxBtn10['text']),
            'link' => $nxGv('btn1_url', $nxBtn10['link']),
            'icon' => $nxGv('btn1_icon', $nxBtn10['icon']),
        ];
        $nxBtn2 = [
            'text' => $nxGv('btn2_text', $nxBtn20['text']),
            'link' => $nxGv('btn2_url', $nxBtn20['link']),
            'icon' => $nxGv('btn2_icon', $nxBtn20['icon']),
        ];

        /* کارت‌های شناور — شخصی‌سازی گروه ← فالبک تنظیمات ابزارک */
        $nxFloats = [];
        for ($nxI = 1; $nxI <= 3; $nxI++) {
            $nxT = $nxGv('float' . $nxI . '_title');
            if ($nxT === '') {
                continue;
            }
            $nxIco = $nxGv('float' . $nxI . '_icon', 'zap');
            $nxFloats[] = ['title' => $nxT, 'sub' => $nxGv('float' . $nxI . '_sub', ''), 'icon' => $nxIco, 'color' => $nxFColor[$nxIco] ?? 'volt'];
        }
        if (count($nxFloats) < 1) {
            $nxFloats = $nxFloats0;
        }

        /* آمار — شخصی‌سازی گروه ← فالبک آمار واقعی/دستی ابزارک */
        $nxStats = [];
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxVal = $nxGv('stat' . $nxI . '_value');
            $nxLbl = $nxGv('stat' . $nxI . '_label');
            if ($nxVal !== '' && $nxLbl !== '') {
                $nxStats[] = ['value' => $nxVal, 'label' => $nxLbl];
            }
        }
        if (count($nxStats) < 2) {
            $nxStats = $nxStats0;
        }

        $nxPanes[] = [
            'kicker'      => trim((string) $nxS->motionTitle) !== '' ? trim((string) $nxS->motionTitle) : $nxKicker0,
            'title_parts' => $nxTitleParts,
            'sub'         => trim((string) $nxS->description) !== '' ? trim((string) $nxS->description) : $nxSub0,
            'btn1'        => $nxBtn1,
            'btn2'        => $nxBtn2,
            'stats'       => $nxStats,
            'floats'      => $nxFloats,
            'image'       => (string) $nxS->image,
            'alt'         => $nxSlideTitle !== '' ? $nxSlideTitle : option('info_site_title', 'فروشگاه'),
        ];
    }

    /* حالت دستی — بدون اسلایدر فروشگاه: یک پن از تنظیمات خود ابزارک */
    if (count($nxPanes) < 1) {
        $nxPanes[] = [
            'kicker'      => $nxKicker0,
            'title_parts' => $nxTitleParts0,
            'sub'         => $nxSub0,
            'btn1'        => $nxBtn10,
            'btn2'        => $nxBtn20,
            'stats'       => $nxStats0,
            'floats'      => $nxFloats0,
            'image'       => nexus_widget_file($widget, 'hero_image', 'hero-rig.jpg'),
            'alt'         => option('info_site_title', 'فروشگاه'),
        ];
    }

    $nxIsSlider = count($nxPanes) > 1;
@endphp
<section class="nx-hero nx-wsec{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="معرفی فروشگاه">
    @if(nexus_copt($widget, 'show_grid', 'yes') === 'yes')<div class="nx-grid-bg"></div>@endif
    @if(nexus_copt($widget, 'show_glow', 'yes') === 'yes')
        <div class="nx-glow-orb nx-glow-orb--volt" style="width:480px;height:480px;top:-120px;inset-inline-start:-100px"></div>
        <div class="nx-glow-orb nx-glow-orb--magenta" style="width:380px;height:380px;bottom:-80px;inset-inline-end:-60px"></div>
    @endif
    <div class="nx-container">
        {{-- فاز ۴ — پن‌های هیرو: با بیش از یک پن، چرخانندهٔ nx-widgets.js
             (data-nx-hero-slider) پن‌ها را با فِید می‌چرخاند؛ تک‌پن = رندر ثابت --}}
        <div class="nx-hv-panes" data-nx-hero-slider style="--nxf-interval:{{ (int) nexus_copt($widget, 'slider_interval', 6500) }}ms">
            @foreach($nxPanes as $nxP)
                <article class="nx-hv-pane{{ $loop->first ? ' is-on' : '' }}">
                    <div class="nx-hero-inner">
                        <div data-reveal>
                            @if(trim((string) $nxP['kicker']) !== '')
                                <span class="nx-hero-kicker"><i></i> {{ $nxP['kicker'] }}</span>
                            @endif
                            <h1 class="nx-hero-title">
                                @foreach($nxP['title_parts'] as $nxI => $nxPart)
                                    <span class="nx-kinetic"><span style="animation-delay:.{{ 5 + $nxI * 10 }}s"@if(count($nxP['title_parts']) === 3 && $nxI === 1) class="nx-outline"@endif>{{ $nxPart }}</span> </span>
                                @endforeach
                            </h1>
                            @if(trim((string) $nxP['sub']) !== '')
                                <p class="nx-hero-sub">{{ $nxP['sub'] }}</p>
                            @endif
                            <div class="nx-hero-cta">
                                @if(trim((string) $nxP['btn1']['text']) !== '')
                                    <a href="{{ $nxP['btn1']['link'] ?: '/products' }}" class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" data-magnetic><svg width="18" height="18"><use href="#i-{{ $nxP['btn1']['icon'] }}"/></svg> {{ $nxP['btn1']['text'] }}</a>
                                @endif
                                @if(trim((string) $nxP['btn2']['text']) !== '')
                                    <a href="{{ $nxP['btn2']['link'] ?: '/blog' }}" class="nx-btn nx-btn--outline nx-btn--lg" data-magnetic><svg width="18" height="18"><use href="#i-{{ $nxP['btn2']['icon'] }}"/></svg> {{ $nxP['btn2']['text'] }}</a>
                                @endif
                            </div>
                            @if(count($nxP['stats']))
                                <div class="nx-hero-stats">
                                    @foreach($nxP['stats'] as $nxStat)
                                        <div class="nx-hstat"><b data-count="{{ $nxStat['value'] }}">۰</b><span>{{ $nxStat['label'] }}</span></div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="nx-hero-visual" data-reveal="zoom">
                            <div data-parallax="14" class="nx-hv-img">
                                <img src="{{ nexus_img($nxP['image'], 900, 700) }}" alt="{{ $nxP['alt'] }}" loading="eager">
                            </div>
                            @foreach($nxP['floats'] as $nxFI => $nxFloat)
                                <div class="nx-hv-float nx-hv-float--{{ ['a', 'b', 'c'][$nxFI] }}" data-parallax="{{ 34 - $nxFI * 7 }}">
                                    <span class="nx-f-ico" style="background:var(--{{ $nxFloat['color'] }}-dim);color:var(--{{ $nxFloat['color'] }})"><svg width="18" height="18"><use href="#i-{{ $nxFloat['icon'] }}"/></svg></span>
                                    <div><b>{{ $nxFloat['title'] }}</b><span>{{ $nxFloat['sub'] }}</span></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- نقاط چرخش اسلایدها (فقط حالت چندپن؛ JS روی آن‌ها کلیک می‌خورد) --}}
        @if($nxIsSlider)
            <div class="nx-hv-dots" data-nx-hero-dots role="tablist" aria-label="انتخاب اسلاید هیرو">
                @foreach($nxPanes as $nxP)
                    <button type="button" data-nx-pane="{{ $loop->index }}" class="{{ $loop->first ? 'on' : '' }}" aria-label="اسلاید {{ $loop->iteration }}"><span class="fa-digits">{{ nexus_fa_num($loop->iteration) }}</span></button>
                @endforeach
            </div>
        @endif
    </div>
    @if(nexus_copt($widget, 'show_hint', 'yes') === 'yes')
        <div class="nx-scroll-hint">SCROLL<i></i></div>
    @endif
</section>
