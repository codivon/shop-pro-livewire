{{-- ============================================================
    NexusTheme — NX-06 ریگ هفته (اسلایدر دیتابیس‌محور با نقاط داغ)
    ------------------------------------------------------------
    فاز ۶ — مثل NX-01 «خالص per-slide» شد: هر رکورد اسلایدر گروه
    rig_week_slider = یک پنِ کامل ریگ هفته و همهٔ محتوای هر پن مالِ
    همان اسلاید است — هیچ فیلد ثابت ابزارکی وجود ندارد:
      • تصویر / عنوان / متن معرفی → ستون‌های خود رکورد اسلایدر
        (motionTitle به‌عنوان نشان بالای عنوان؛ لینک رکورد فالبک دکمهٔ
        اصلی؛ واژهٔ تاکیدی عنوان از شخصی‌سازی همان اسلاید)
      • چیپ‌های مشخصات / قیمت‌ها / دکمه‌ها / سه نقطهٔ داغ دور تصویر
        → «شخصی‌سازی گروه» همان اسلاید (group_settings فرم ادمین)
    پن‌ها با nx-hv-panes (گرید همان‌خانه‌ای بدون پرش ارتفاع) و همان
    چرخانندهٔ هیرو (nxBindHeroSliders) با نقاط شماره‌دار می‌چرخند.
    در نبودِ هر اسلایدرِ منتشرشده، یک پنِ فالبک با محتوای ثابت خودِ
    قالب (نه تنظیمات ابزارک) رندر می‌شود تا سکشن هرگز خالی نماند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxImgSide = (string) nexus_copt($widget, 'image_side', 'start');

    /* ---------- پن‌ها از اسلایدرهای فروشگاه (فاز ۶ — خالص per-slide) ---------- */
    $nxSlides = nexus_widget_sliders($widget, 'rig_week_slider', 4);

    $nxPanes = [];
    foreach ($nxSlides as $nxS) {
        $nxGs = method_exists($nxS, 'groupSettingsFor') ? $nxS->groupSettingsFor('rig_week_slider') : [];
        $nxGv = fn (string $nxK, string $nxFb = '') => isset($nxGs[$nxK]) && trim((string) $nxGs[$nxK]) !== ''
            ? trim((string) $nxGs[$nxK])
            : $nxFb;

        /* چیپ‌های مشخصات — فقط از شخصی‌سازی همین اسلاید */
        $nxSpecs = [];
        foreach (preg_split('/\r\n|\r|\n/', $nxGv('specs_text')) as $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine !== '') {
                $nxSpecs[] = $nxLine;
            }
        }

        /* نقاط داغ دور تصویر — فقط از شخصی‌سازی همین اسلاید */
        $nxSpots = [];
        for ($nxI = 1; $nxI <= 3; $nxI++) {
            $nxT = $nxGv('spot' . $nxI . '_title');
            if ($nxT === '') {
                continue;
            }
            $nxSpots[] = [
                'top'   => (int) ($nxGv('spot' . $nxI . '_top', '30') ?: 30),
                'start' => (int) ($nxGv('spot' . $nxI . '_start', '30') ?: 30),
                'title' => $nxT,
                'desc'  => $nxGv('spot' . $nxI . '_desc', ''),
            ];
        }

        $nxSlideTitle = trim((string) $nxS->title);
        $nxAccent = $nxGv('title_accent');
        $nxTitlePlain = ($nxAccent !== '' && str_contains($nxSlideTitle, $nxAccent))
            ? trim(str_replace($nxAccent, '', $nxSlideTitle))
            : $nxSlideTitle;

        $nxPanes[] = [
            'tag'     => trim((string) $nxS->motionTitle),
            'title'   => $nxSlideTitle !== '' ? $nxSlideTitle : 'ریگ هفته',
            'accent'  => $nxAccent,
            'plain'   => $nxTitlePlain,
            'sub'     => trim((string) $nxS->description),
            'specs'   => $nxSpecs,
            'old'     => $nxGv('old_price'),
            'price'   => $nxGv('price'),
            'badge'   => $nxGv('badge_text'),
            'btn1'    => ['text' => $nxGv('btn1_text'), 'link' => $nxGv('btn1_url', (string) $nxS->link), 'icon' => $nxGv('btn1_icon', 'cart')],
            'btn2'    => ['text' => $nxGv('btn2_text'), 'link' => $nxGv('btn2_url'), 'icon' => $nxGv('btn2_icon', 'play')],
            'spots'   => $nxSpots,
            'image'   => (string) $nxS->image,
            'alt'     => $nxSlideTitle !== '' ? $nxSlideTitle : 'ریگ هفته',
        ];
    }

    /* فالبک — بدون هیچ اسلایدر منتشرشده: پنِ ثابت خود قالب (متن index.html) */
    if (count($nxPanes) < 1) {
        $nxPanes[] = [
            'tag'     => 'RIG OF THE WEEK',
            'title'   => 'ریگ هفته: NEXSU Titan 5080',
            'accent'  => 'NEXSU Titan',
            'plain'   => 'ریگ هفته:',
            'sub'     => 'ساخته‌شده برای فریم‌های بی‌رحم؛ ۲۴ ساعت تست استرس، کابل‌منیجمنت سفارشی، ویندوز اکتیو + درایورهای بهینه‌شده. نتیجه‌ی بنچمارک چاپ‌شده داخل جعبه.',
            'specs'   => ['Ryzen 9 9950X3D', 'RTX 5080 16GB', '64GB DDR5 6400', '2TB NVMe Gen5', 'AIO 360'],
            'old'     => '۲۱۴,۰۰۰,۰۰۰',
            'price'   => '۱۹۷,۵۰۰,۰۰۰ تومان',
            'badge'   => 'آماده ارسال',
            'btn1'    => ['text' => 'سفارش ریگ', 'link' => '/products', 'icon' => 'cart'],
            'btn2'    => ['text' => 'تور سه‌بعدی', 'link' => '/blog', 'icon' => 'play'],
            'spots'   => [
                ['top' => 18, 'start' => 16, 'title' => 'کارت گرافیک', 'desc' => 'Phantom RTX 5080 OC با خنک‌کار سه‌فن Vapor-X'],
                ['top' => 46, 'start' => 62, 'title' => 'خنک‌کننده آب', 'desc' => 'AIO 360 میلی‌متری با پمپ بی‌صدا زیر ۲۲ دسی‌بل'],
                ['top' => 74, 'start' => 30, 'title' => 'منبع تغذیه', 'desc' => '850 وات طلایی ماژولار با کابل‌های تاشو'],
            ],
            'image'   => 'themes/NexusTheme/img/hero-rig.jpg',
            'alt'     => 'ریگ هفته نکسو',
        ];
    }

    $nxIsSlider = count($nxPanes) > 1;
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سیستم هفته">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        {{-- پن‌های ریگ هفته: با بیش از یک پن، همان چرخانندهٔ هیرو
             (nxBindHeroSliders) پن‌ها را با فِید می‌چرخاند؛ تک‌پن = ثابت --}}
        <div class="nx-hv-panes" data-nx-hero-slider style="--nxf-interval:{{ (int) nexus_copt($widget, 'slider_interval', 7000) }}ms">
            @foreach($nxPanes as $nxP)
                <article class="nx-hv-pane{{ $loop->first ? ' is-on' : '' }}">
                    <div style="display:grid;grid-template-columns:1.15fr .85fr;gap:40px;align-items:center">
                        <div class="nx-hotspot-wrap"@if($nxImgSide === 'end') style="order:2"@endif>
                            <img src="{{ nexus_img($nxP['image'], 900, 700) }}" alt="{{ $nxP['alt'] }}" style="border-radius:24px;border:1px solid var(--line-2);width:100%">
                            @foreach($nxP['spots'] as $nxI => $nxSpot)
                                <button class="nx-hotspot" style="top:{{ $nxSpot['top'] }}%;inset-inline-start:{{ $nxSpot['start'] }}%" aria-label="نقطه {{ nexus_fa_num($nxI + 1) }}">
                                    <b></b>
                                    <span class="nx-hotspot-tip"><b>{{ $nxSpot['title'] }}</b>{{ $nxSpot['desc'] }}</span>
                                </button>
                            @endforeach
                        </div>
                        <div @if($nxImgSide === 'end') style="order:1"@endif>
                            @if(trim((string) $nxP['tag']) !== '')
                                <span class="nx-sec-tag">{{ $nxP['tag'] }}</span>
                            @endif
                            <h2 style="font-size:clamp(22px,3vw,34px);font-weight:900;line-height:1.4">
                                @if($nxP['accent'] !== '' && $nxP['plain'] !== $nxP['title'])
                                    {{ $nxP['plain'] }} <span class="volt">{{ $nxP['accent'] }}</span>
                                @else
                                    {{ $nxP['title'] }}
                                @endif
                            </h2>
                            @if(trim((string) $nxP['sub']) !== '')
                                <p class="text-2" style="font-size:14px;margin-top:12px">{{ $nxP['sub'] }}</p>
                            @endif
                            @if(count($nxP['specs']))
                                <div class="nx-pcard-specs mt16">
                                    @foreach($nxP['specs'] as $nxSpec)<span>{{ $nxSpec }}</span>@endforeach
                                </div>
                            @endif
                            <div class="flex aic mt24 g16">
                                @if(trim((string) $nxP['old']) !== '')
                                    <div class="nx-price nx-price--special"><del>{{ $nxP['old'] }}</del></div>
                                @endif
                                @if(trim((string) $nxP['price']) !== '')
                                    <div class="nx-price"><b style="font-size:26px">{{ $nxP['price'] }}</b></div>
                                @endif
                                @if(trim((string) $nxP['badge']) !== '')
                                    <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> {{ $nxP['badge'] }}</span>
                                @endif
                            </div>
                            <div class="flex g12 mt24">
                                @if(trim((string) $nxP['btn1']['text']) !== '' && trim((string) $nxP['btn1']['link']) !== '')
                                    <a href="{{ $nxP['btn1']['link'] }}" class="nx-btn nx-btn--primary" data-magnetic><svg width="17" height="17"><use href="#i-{{ $nxP['btn1']['icon'] }}"/></svg> {{ $nxP['btn1']['text'] }}</a>
                                @endif
                                @if(trim((string) $nxP['btn2']['text']) !== '' && trim((string) $nxP['btn2']['link']) !== '')
                                    <a href="{{ $nxP['btn2']['link'] }}" class="nx-btn nx-btn--outline"><svg width="17" height="17"><use href="#i-{{ $nxP['btn2']['icon'] }}"/></svg> {{ $nxP['btn2']['text'] }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- نقاط چرخش اسلایدها (فقط حالت چندپن؛ JS روی آن‌ها کلیک می‌خورد) --}}
        @if($nxIsSlider)
            <div class="nx-hv-dots" data-nx-hero-dots role="tablist" aria-label="انتخاب ریگ هفته">
                @foreach($nxPanes as $nxP)
                    <button type="button" data-nx-pane="{{ $loop->index }}" class="{{ $loop->first ? 'on' : '' }}" aria-label="ریگ {{ $loop->iteration }}"><span class="fa-digits">{{ nexus_fa_num($loop->iteration) }}</span></button>
                @endforeach
            </div>
        @endif
    </div>
</section>
