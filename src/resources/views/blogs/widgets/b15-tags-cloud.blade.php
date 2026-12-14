{{-- ============================================================
    VITRIN Theme — b15-tags-cloud — ابر برچسب‌های داغ
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ / فاز ۲۶۸ — عنوان پویا
    فاز ۲۸۸ — حالت سایدبار (vitSidebarMode): کارت هم‌اندازهٔ بقیهٔ
    ابزارک‌های سایدبار (div.swidget) با عنوانِ آیکون‌دار و فونت/فاصلهٔ
    یکسان (.stitle مشترک) — به‌جای section تمام‌عرض با عنوان خالی.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* حالت سایدبار تک‌مقاله — از articles/show.blade.php پاس داده می‌شود */
    $vitIsSidebar = ! empty($vitSidebarMode);

    $vitTags = vitrin_widget_tags($widget, max(5, (int) $widget->option('count', 14)));
    $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
    $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'tag'));

    /* در سایدبار: عنوان پیش‌فرض «برچسب‌های داغ» + آیکون تگ + استایل سفارشی پس‌زمینه */
    if ($vitIsSidebar) {
        if ($vitTitle === '') {
            $vitTitle = 'برچسب‌های داغ';
        }

        $vitSStyle = [];

        if (($vitBgC = trim((string) vitrin_copt($widget, 'bg_custom', ''))) !== '') {
            $vitSStyle[] = 'background:' . $vitBgC;
        }

        if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
            $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
        }

        if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
            $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
        }

        $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';
    }
@endphp

@if($vitIsSidebar)
    {{-- کارت سایدبار — دقیقاً هم‌ساخت با b18/b16 (swidget + stitle آیکون‌دار) --}}
    @if($vitTags->count())
        <div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" {!! $vitStyleAttr ?? '' !!}>
            @if($vitShowTitle && $vitTitle !== '')
                <div class="stitle"><svg class="ic ic16 violet"><use href="#i-{{ $vitIcon ?: 'tag' }}"/></svg> {{ $vitTitle }}</div>
            @endif
            <div class="tagcloud">
                @foreach($vitTags as $vitTag)
                    <a class="tg" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
                @endforeach
            </div>
        </div>
    @endif
@else
    <section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
        <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
            @if($vitTags->count())
                <div class="wfull">
                    @if($vitShowTitle && $vitTitle !== '')
                        <div class="stitle"><svg class="ic ic16 violet"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
                    @endif
                    <div class="tagcloud">
                        @foreach($vitTags as $vitTag)
                            <a class="tg{{ ($loop->iteration % 5 === 0) ? ' big' : '' }}" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
