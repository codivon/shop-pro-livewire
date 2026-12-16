{{-- ============================================================
    NexusTheme — b31-gallery-post — گرید گالری تصاویر کاربران
    زبان طراحی NEXSU: کاشی‌های گالری nxb-ugc با نشان بازدید.
    منطق قدیمی حفظ شده: nexus_widget_posts + footer_text + grid_cols.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitGallery = nexus_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
    $vitCols = max(2, (int) $widget->option('grid_cols', 3));
    $vitFooter = trim((string) nexus_copt($widget, 'footer_text', ''));

    $head = nexus_head_data($widget, 'گالری خوانندگان', 'عکس‌های واقعی محصولات از دست خریداران', 'cam');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'cam' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitGallery->count())
            <div class="nxb-ugc-grid nxb-ugc-grid-{{ $vitCols }}">
                @foreach($vitGallery as $vitP)
                    <a class="nxb-ugc" href="{{ nexus_article_url($vitP) }}">
                        <img src="{{ $vitP->image ? nexus_img($vitP->image, 320, 320) : theme_asset('img/blog-3.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                        <span class="nxb-ugc-like"><svg width="12" height="12"><use href="#i-heart"/></svg> {{ nexus_views_fmt((int)($vitP->view ?? 0)) }}</span>
                    </a>
                @endforeach
            </div>
            @if($vitFooter)
                <div class="nxb-side-note tc mt12">{!! $vitFooter !!}</div>
            @endif
        @endif
    </div>
</section>
