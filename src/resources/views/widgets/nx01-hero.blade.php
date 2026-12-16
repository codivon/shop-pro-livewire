{{-- ============================================================
    NexusTheme — NX-01 هیرو نکسو (سکشن «معرفی فروشگاه» قالب NEXSU)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-hero با گرید/هاله/اسکن‌لاین، عنوان
    کینتیک سه‌پاره (خط دوم توخالی)، CTA دوتایی مغناطیسی، آمار شمارشی
    (data-count) و ستون تصویر با کارت‌های شناور پارالاکسی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxHeroImg = nexus_widget_file($widget, 'hero_image', 'hero-rig.jpg');

    /* فاز ۳ — منبع آمار: واقعی (تعداد کالا/برند/مقاله/کاربر فروشگاه) یا دستی */
    $nxStats = [];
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
                $nxStats[] = ['value' => $nxCounts[$nxK], 'label' => $nxPair[0]];
            }
        }
    }
    if (count($nxStats) < 2) {
        $nxStats = [];
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxVal = trim((string) nexus_copt($widget, 'stat' . $nxI . '_value', ''));
            $nxLbl = trim((string) nexus_copt($widget, 'stat' . $nxI . '_label', ''));
            if ($nxVal !== '' && $nxLbl !== '') {
                $nxStats[] = ['value' => $nxVal, 'label' => $nxLbl];
            }
        }
    }

    /* فاز ۳ — منبع تصویر هیرو: اسلایدر فروشگاه (چرخش تصاویر گروه) یا فایل ثابت */
    $nxHeroSlides = collect();
    if ((string) nexus_copt($widget, 'media_source', 'file') === 'slider') {
        $nxHeroSlides = nexus_widget_sliders($widget, (string) nexus_copt($widget, 'hero_slider_group', 'main_sliders'), 5)
            ->filter(fn ($nxS) => trim((string) $nxS->image) !== '')
            ->values();
    }

    $nxFloats = [];
    $nxFColor = ['monitor' => 'volt', 'fan' => 'cyan', 'shield' => 'magenta', 'zap' => 'amber', 'cpu' => 'cyan', 'gpu-sym' => 'volt', 'trophy' => 'amber'];
    for ($nxI = 1; $nxI <= 3; $nxI++) {
        $nxT = trim((string) nexus_copt($widget, 'float' . $nxI . '_title', ''));
        $nxS = trim((string) nexus_copt($widget, 'float' . $nxI . '_sub', ''));
        if ($nxT === '') {
            continue;
        }
        $nxIco = (string) nexus_copt($widget, 'float' . $nxI . '_icon', 'zap');
        $nxFloats[] = [
            'title' => $nxT,
            'sub'   => $nxS,
            'icon'  => $nxIco,
            'color' => $nxFColor[$nxIco] ?? 'volt',
        ];
    }
@endphp
<section class="nx-hero nx-wsec{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="معرفی فروشگاه">
    @if(nexus_copt($widget, 'show_grid', 'yes') === 'yes')<div class="nx-grid-bg"></div>@endif
    @if(nexus_copt($widget, 'show_glow', 'yes') === 'yes')
        <div class="nx-glow-orb nx-glow-orb--volt" style="width:480px;height:480px;top:-120px;inset-inline-start:-100px"></div>
        <div class="nx-glow-orb nx-glow-orb--magenta" style="width:380px;height:380px;bottom:-80px;inset-inline-end:-60px"></div>
    @endif
    <div class="nx-container nx-hero-inner">
        <div data-reveal>
            @if(trim((string) nexus_copt($widget, 'kicker', '')) !== '')
                <span class="nx-hero-kicker"><i></i> {{ nexus_copt($widget, 'kicker') }}</span>
            @endif
            <h1 class="nx-hero-title">
                @foreach([1 => 'title_1', 2 => 'title_2', 3 => 'title_3'] as $nxI => $nxKey)
                    @php $nxPart = trim((string) nexus_copt($widget, $nxKey, '')); @endphp
                    @if($nxPart !== '')
                        <span class="nx-kinetic"><span style="animation-delay:.{{ 5 + ($nxI - 1) * 10 }}s"@if($nxI === 2) class="nx-outline"@endif>{{ $nxPart }}</span> </span>
                    @endif
                @endforeach
            </h1>
            @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                <p class="nx-hero-sub">{{ nexus_copt($widget, 'subtitle') }}</p>
            @endif
            <div class="nx-hero-cta">
                @php $nxBtn1 = trim((string) nexus_copt($widget, 'btn1_text', '')); $nxBtn2 = trim((string) nexus_copt($widget, 'btn2_text', '')); @endphp
                @if($nxBtn1 !== '')
                    <a href="{{ nexus_copt($widget, 'btn1_link', '/products') }}" class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" data-magnetic><svg width="18" height="18"><use href="#i-{{ nexus_copt($widget, 'btn1_icon', 'rocket') }}"/></svg> {{ $nxBtn1 }}</a>
                @endif
                @if($nxBtn2 !== '')
                    <a href="{{ nexus_copt($widget, 'btn2_link', '/blog') }}" class="nx-btn nx-btn--outline nx-btn--lg" data-magnetic><svg width="18" height="18"><use href="#i-{{ nexus_copt($widget, 'btn2_icon', 'play') }}"/></svg> {{ $nxBtn2 }}</a>
                @endif
            </div>
            @if(count($nxStats))
                <div class="nx-hero-stats">
                    @foreach($nxStats as $nxStat)
                        <div class="nx-hstat"><b data-count="{{ $nxStat['value'] }}">۰</b><span>{{ $nxStat['label'] }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="nx-hero-visual" data-reveal="zoom">
            <div data-parallax="14" class="nx-hv-img">
                @if(count($nxHeroSlides) > 1)
                    <div class="nx-hv-slider" style="--nxf-dur:{{ count($nxHeroSlides) * 3.2 }}s">
                        @foreach($nxHeroSlides as $nxSlide)
                            <img src="{{ nexus_img($nxSlide->image, 900, 700) }}" alt="{{ $nxSlide->title ?: option('info_site_title', 'فروشگاه') }}" loading="eager" style="animation-delay:{{ ($loop->index * 3.2) }}s">
                        @endforeach
                    </div>
                @else
                    <img src="{{ $nxHeroImg }}" alt="{{ option('info_site_title', 'فروشگاه') }}" loading="eager">
                @endif
            </div>
            @foreach($nxFloats as $nxI => $nxFloat)
                <div class="nx-hv-float nx-hv-float--{{ ['a', 'b', 'c'][$nxI] }}" data-parallax="{{ 34 - $nxI * 7 }}">
                    <span class="nx-f-ico" style="background:var(--{{ $nxFloat['color'] }}-dim);color:var(--{{ $nxFloat['color'] }})"><svg width="18" height="18"><use href="#i-{{ $nxFloat['icon'] }}"/></svg></span>
                    <div><b>{{ $nxFloat['title'] }}</b><span>{{ $nxFloat['sub'] }}</span></div>
                </div>
            @endforeach
        </div>
    </div>
    @if(nexus_copt($widget, 'show_hint', 'yes') === 'yes')
        <div class="nx-scroll-hint">SCROLL<i></i></div>
    @endif
</section>
