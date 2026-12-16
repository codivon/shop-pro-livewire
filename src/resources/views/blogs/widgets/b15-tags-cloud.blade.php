{{-- ============================================================
    NexusTheme — b15-tags-cloud — ابر برچسب‌های داغ
    زبان طراحی NEXSU: nx-chip قالب (blog.html [NB-021]).
    فاز ۲۶۸ — عنوان پویا / فاز ۲۸۸ — حالت سایدبار (vitSidebarMode):
    کارت هم‌اندازهٔ بقیهٔ ابزارک‌های سایدبار (nx-side-card) با عنوانِ
    آیکون‌دار (nx-side-title) — به‌جای section تمام‌عرض با عنوان خالی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* حالت سایدبار تک‌مقاله — از articles/show.blade.php پاس داده می‌شود */
    $vitIsSidebar = ! empty($vitSidebarMode);

    $vitTags = nexus_widget_tags($widget, max(5, (int) $widget->option('count', 14)));
    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'tag'));

    /* در سایدبار: عنوان پیش‌فرض «برچسب‌های داغ» + آیکون تگ + استایل سفارشی پس‌زمینه */
    if ($vitIsSidebar) {
        if ($vitTitle === '') {
            $vitTitle = 'برچسب‌های داغ';
        }

        $vitSStyle = [];

        if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
            $vitSStyle[] = 'background:' . $vitBgC;
        }

        if ((int) nexus_copt($widget, 'mt', 0) > 0) {
            $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
        }

        if ((int) nexus_copt($widget, 'mb', 0) > 0) {
            $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
        }

        $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';
    }
@endphp

@if($vitIsSidebar)
    {{-- کارت سایدبار — دقیقاً هم‌ساخت با b18/b16 (nx-side-card + nx-side-title آیکون‌دار) --}}
    @if($vitTags->count())
        <div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" {!! $vitStyleAttr ?? '' !!}>
            @if($vitShowTitle && $vitTitle !== '')
                <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'tag' }}"/></svg> {{ $vitTitle }}</div>
            @endif
            <div class="flex g8" style="flex-wrap:wrap">
                @foreach($vitTags as $vitTag)
                    <a class="nx-chip nxb-chip-sm" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
                @endforeach
            </div>
        </div>
    @endif
@else
    <section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @if($vitTags->count())
                <div class="nxb-wfull">
                    @if($vitShowTitle && $vitTitle !== '')
                        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'tag' }}"/></svg> {{ $vitTitle }}</div>
                    @endif
                    <div class="flex g8" style="flex-wrap:wrap">
                        @foreach($vitTags as $vitTag)
                            <a class="nx-chip nxb-chip-sm{{ ($loop->iteration % 5 === 0) ? ' nxb-chip-big' : '' }}" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
