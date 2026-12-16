{{-- ============================================================
    NexusTheme — NX-06 ریگ هفته (سکشن «سیستم هفته» با نقاط داغ)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: گرید دوستونه؛ تصویر nx-hotspot-wrap با
    دکمه‌های nx-hotspot (tip با کلیک باز می‌شود — nx-widgets.js) و
    ستون متن با tag/title/متن/چیپ مشخصات/قیمت/نشان/دکمه‌ها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxImg = nexus_widget_file($widget, 'main_image', 'hero-rig.jpg');
    $nxImgSide = (string) nexus_copt($widget, 'image_side', 'start');

    $nxSpecs = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'specs_text', '')) as $nxLine) {
        $nxLine = trim($nxLine);
        if ($nxLine !== '') {
            $nxSpecs[] = $nxLine;
        }
    }

    $nxSpots = [];
    for ($nxI = 1; $nxI <= 3; $nxI++) {
        $nxT = trim((string) nexus_copt($widget, 'spot' . $nxI . '_title', ''));
        if ($nxT === '') {
            continue;
        }
        $nxSpots[] = [
            'top'   => (int) nexus_copt($widget, 'spot' . $nxI . '_top', 30),
            'start' => (int) nexus_copt($widget, 'spot' . $nxI . '_start', 30),
            'title' => $nxT,
            'desc'  => trim((string) nexus_copt($widget, 'spot' . $nxI . '_desc', '')),
        ];
    }

    $nxTitle = trim((string) nexus_copt($widget, 'title', ''));
    $nxAccent = trim((string) nexus_copt($widget, 'title_accent', ''));
    /* عنوان با واژهٔ تاکیدی رنگی — اگر واژهٔ تاکیدی داخل عنوان باشد جدا می‌شود */
    $nxTitlePlain = ($nxAccent !== '' && str_contains($nxTitle, $nxAccent)) ? trim(str_replace($nxAccent, '', $nxTitle)) : $nxTitle;
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سیستم هفته">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div style="display:grid;grid-template-columns:1.15fr .85fr;gap:40px;align-items:center">
            <div class="nx-hotspot-wrap" data-reveal="right"@if($nxImgSide === 'end') style="order:2"@endif>
                <img src="{{ $nxImg }}" alt="{{ $nxTitle }}" style="border-radius:24px;border:1px solid var(--line-2);width:100%">
                @foreach($nxSpots as $nxI => $nxSpot)
                    <button class="nx-hotspot" style="top:{{ $nxSpot['top'] }}%;inset-inline-start:{{ $nxSpot['start'] }}%" aria-label="نقطه {{ nexus_fa_num($nxI + 1) }}">
                        <b></b>
                        <span class="nx-hotspot-tip"><b>{{ $nxSpot['title'] }}</b>{{ $nxSpot['desc'] }}</span>
                    </button>
                @endforeach
            </div>
            <div data-reveal="left"@if($nxImgSide === 'end') style="order:1"@endif>
                @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                    <span class="nx-sec-tag">{{ nexus_copt($widget, 'head_tag') }}</span>
                @endif
                <h2 style="font-size:clamp(22px,3vw,34px);font-weight:900;line-height:1.4">
                    @if($nxAccent !== '' && $nxTitlePlain !== $nxTitle)
                        {{ $nxTitlePlain }} <span class="volt">{{ $nxAccent }}</span>
                    @else
                        {{ $nxTitle }}
                    @endif
                </h2>
                @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                    <p class="text-2" style="font-size:14px;margin-top:12px">{{ nexus_copt($widget, 'subtitle') }}</p>
                @endif
                @if(count($nxSpecs))
                    <div class="nx-pcard-specs mt16">
                        @foreach($nxSpecs as $nxSpec)<span>{{ $nxSpec }}</span>@endforeach
                    </div>
                @endif
                <div class="flex aic mt24 g16">
                    @if(trim((string) nexus_copt($widget, 'old_price', '')) !== '')
                        <div class="nx-price nx-price--special"><del>{{ nexus_copt($widget, 'old_price') }}</del></div>
                    @endif
                    @if(trim((string) nexus_copt($widget, 'price', '')) !== '')
                        <div class="nx-price"><b style="font-size:26px">{{ nexus_copt($widget, 'price') }}</b></div>
                    @endif
                    @if(trim((string) nexus_copt($widget, 'badge_text', '')) !== '')
                        <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> {{ nexus_copt($widget, 'badge_text') }}</span>
                    @endif
                </div>
                <div class="flex g12 mt24">
                    @if(trim((string) nexus_copt($widget, 'btn1_text', '')) !== '')
                        <a href="{{ nexus_copt($widget, 'btn1_link', '/products') }}" class="nx-btn nx-btn--primary" data-magnetic><svg width="17" height="17"><use href="#i-cart"/></svg> {{ nexus_copt($widget, 'btn1_text') }}</a>
                    @endif
                    @if(trim((string) nexus_copt($widget, 'btn2_text', '')) !== '')
                        <a href="{{ nexus_copt($widget, 'btn2_link', '/blog') }}" class="nx-btn nx-btn--outline"><svg width="17" height="17"><use href="#i-play"/></svg> {{ nexus_copt($widget, 'btn2_text') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
