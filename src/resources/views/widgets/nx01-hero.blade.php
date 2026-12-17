{{-- ============================================================
    NexusTheme — NX-01 اسلایدر هیرو (سکشن «معرفی فروشگاه» قالب NEXSU)
    ------------------------------------------------------------
    فاز ۵ — ابزارک به «اسلایدر دیتابیس‌محور خالص» تبدیل شد: هر رکورد
    اسلایدرِ گروه انتخاب‌شده (پیش‌فرض hero_slider) = یک پنِ کامل هیرو و
    «همهٔ» محتوای هر اسلاید مالِ همان اسلاید است — هیچ فیلد ثابت
    ابزارکی وجود ندارد تا محتوا برای همهٔ اسلایدها یکسان نماند:
      • تصویر/عنوان/توضیحات → ستون‌های خود رکورد اسلایدر (عنوان با «|» به
        اجزای کینتیک تقسیم می‌شود؛ motionTitle به‌عنوان کیکر)
      • دکمه‌های CTA / سه کارت شناور دور تصویر / آیتم‌های آماری زیر دکمه‌ها
        → «شخصی‌سازی گروه» همان اسلاید (group_settings که در فرم افزودن/
        ویرایش اسلایدر پنل با تیک‌خوردن گروه هیرو باز می‌شود)
      • اسلایدی که شخصی‌سازی ندارد فقط اجزای خودش (تصویر/عنوان/توضیح)
        را نشان می‌دهد — نه محتوای مشترک.
    در نبودِ هر اسلایدرِ منتشرشده، یک پنِ فالبک با محتوای ثابت خودِ قالب
    (نه تنظیمات ابزارک) رندر می‌شود تا صفحهٔ اصلی هرگز خالی نماند.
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

    /* ---------- پن‌ها از اسلایدرهای فروشگاه (فاز ۵ — خالص per-slide) ---------- */
    $nxSlides = nexus_widget_sliders($widget, (string) nexus_copt($widget, 'hero_slider_group', 'hero_slider'), 6)
        ->filter(fn ($nxS) => trim((string) $nxS->image) !== '')
        ->values();

    $nxPanes = [];
    foreach ($nxSlides as $nxS) {
        /* شخصی‌سازی گروه هیرو برای همین اسلاید (از فرم اسلایدر پنل) */
        $nxGs = method_exists($nxS, 'groupSettingsFor') ? $nxS->groupSettingsFor('hero_slider') : [];

        $nxGv = fn (string $nxK, string $nxFb = '') => isset($nxGs[$nxK]) && trim((string) $nxGs[$nxK]) !== ''
            ? trim((string) $nxGs[$nxK])
            : $nxFb;

        /* عنوان اسلاید — تقسیم با «|» به اجزای کینتیک (جزء میانی توخالی)؛
           بدون «|» = یک جزء ساده */
        $nxSlideTitle = trim((string) $nxS->title);
        $nxTitleParts = array_values(array_filter(array_map('trim', explode('|', $nxSlideTitle)), fn ($nxP) => $nxP !== ''));

        /* دکمه‌ها — فقط از شخصی‌سازی همین اسلاید (فیلد link رکورد هم فالبک دکمهٔ اصلی است) */
        $nxBtn1 = [
            'text' => $nxGv('btn1_text'),
            'link' => $nxGv('btn1_url', (string) $nxS->link),
            'icon' => $nxGv('btn1_icon', 'rocket'),
        ];
        $nxBtn2 = [
            'text' => $nxGv('btn2_text'),
            'link' => $nxGv('btn2_url'),
            'icon' => $nxGv('btn2_icon', 'play'),
        ];

        /* کارت‌های شناور دور تصویر — فقط از شخصی‌سازی همین اسلاید */
        $nxFloats = [];
        for ($nxI = 1; $nxI <= 3; $nxI++) {
            $nxT = $nxGv('float' . $nxI . '_title');
            if ($nxT === '') {
                continue;
            }
            $nxIco = $nxGv('float' . $nxI . '_icon', 'zap');
            $nxFloats[] = ['title' => $nxT, 'sub' => $nxGv('float' . $nxI . '_sub', ''), 'icon' => $nxIco, 'color' => $nxFColor[$nxIco] ?? 'volt'];
        }

        /* آیتم‌های آماری زیر دکمه‌ها — فقط از شخصی‌سازی همین اسلاید */
        $nxStats = [];
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxVal = $nxGv('stat' . $nxI . '_value');
            $nxLbl = $nxGv('stat' . $nxI . '_label');
            if ($nxVal !== '' && $nxLbl !== '') {
                $nxStats[] = ['value' => $nxVal, 'label' => $nxLbl];
            }
        }

        $nxPanes[] = [
            'kicker'      => trim((string) $nxS->motionTitle),
            'title_parts' => $nxTitleParts,
            'sub'         => trim((string) $nxS->description),
            'btn1'        => $nxBtn1,
            'btn2'        => $nxBtn2,
            'stats'       => $nxStats,
            'floats'      => $nxFloats,
            'image'       => (string) $nxS->image,
            'alt'         => $nxSlideTitle !== '' ? $nxSlideTitle : option('info_site_title', 'فروشگاه'),
        ];
    }

    /* فالبک — بدون هیچ اسلایدر منتشرشده: پنِ ثابت خود قالب (متن index.html)
       تا صفحهٔ اصلی در نصب تازه هم کامل دیده شود؛ به‌محض افزودن اولین
       اسلایدر گروه هیرو در پنل، همین پن کنار گذاشته می‌شود. */
    if (count($nxPanes) < 1) {
        $nxPanes[] = [
            'kicker'      => 'سرویس آنلاین — ۲۴/۷ پشتیبانی فنی',
            'title_parts' => ['قدرتِ', 'خام', 'را بساز.'],
            'sub'         => 'نکسو فقط فروشگاه نیست؛ آزمایشگاه سخت‌افزار توست. سیستم آماده، قطعه‌ی پرچمدار یا ریگ سفارشی — با تست استرس واقعی، بنچمارک چاپ‌شده و مونتاژ متخصص.',
            'btn1'        => ['text' => 'ساخت ریگ تو', 'link' => '/search', 'icon' => 'rocket'],
            'btn2'        => ['text' => 'تماشای شاهکارها', 'link' => '/blog', 'icon' => 'play'],
            'stats'       => [
                ['value' => '18400', 'label' => 'سیستم مونتاژ شده'],
                ['value' => '96', 'label' => 'برند رسمی'],
                ['value' => '24', 'label' => 'ساعت تست استرس'],
                ['value' => '780', 'label' => 'تخصص فنی ثبت‌شده'],
            ],
            'floats'      => [
                ['title' => 'پرفروش +۲۸۰', 'sub' => 'محبوب‌ترین ریگ ماه', 'icon' => 'zap', 'color' => 'amber'],
                ['title' => 'مونتاژ سایت', 'sub' => '۲۴ ساعته', 'icon' => 'cpu', 'color' => 'cyan'],
                ['title' => 'گارانتی طلایی', 'sub' => '۲۴ ماه گارانتی قطعات', 'icon' => 'shield', 'color' => 'magenta'],
            ],
            'image'       => 'themes/NexusTheme/img/hero-rig.jpg',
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
        {{-- پن‌های هیرو: با بیش از یک پن، چرخانندهٔ nx-widgets.js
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
                                @if(trim((string) $nxP['btn1']['text']) !== '' && trim((string) $nxP['btn1']['link']) !== '')
                                    <a href="{{ $nxP['btn1']['link'] }}" class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" data-magnetic><svg width="18" height="18"><use href="#i-{{ $nxP['btn1']['icon'] }}"/></svg> {{ $nxP['btn1']['text'] }}</a>
                                @endif
                                @if(trim((string) $nxP['btn2']['text']) !== '' && trim((string) $nxP['btn2']['link']) !== '')
                                    <a href="{{ $nxP['btn2']['link'] }}" class="nx-btn nx-btn--outline nx-btn--lg" data-magnetic><svg width="18" height="18"><use href="#i-{{ $nxP['btn2']['icon'] }}"/></svg> {{ $nxP['btn2']['text'] }}</a>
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
