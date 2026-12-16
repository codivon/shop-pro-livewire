{{-- ============================================================
    NexusTheme — b07-trending-week — ردیف‌های پرخواننده شماره‌دار N ستونی
    زبان طراحی NEXSU: سربرگ nx-side-title + ردیف‌های شماره‌دار nxb-poprow
    (هم‌خانوادهٔ nx-pop-row قالب در blog.html). منطق قدیمی حفظ شده:
    تقسیم ستونی با slice + گزینه‌های show_views/show_reading.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitTrend = nexus_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
    $vitCols = (int) $widget->option('grid_cols', 2);
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitHalf = ceil($vitTrend->count() / $vitCols);

    $vitTrendTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitTrendShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitTrendIcon = (string) (nexus_copt($widget, 'stitle_icon', '') ?: 'trend');
    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['trend' => 'trend', 'flame' => 'flame', 'fire' => 'flame', 'zap' => 'zap', 'bolt' => 'zap', 'chart' => 'trend'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        <div class="nxb-wfull">
            @if($vitTrendShowTitle && $vitTrendTitle !== '')
                <div class="nx-side-title">
                    <svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitTrendIcon] ?? 'trend' }}"/></svg> {{ $vitTrendTitle }}
                    <a class="nx-wsec-more nxb-side-more" href="{{ route('front.articles.index') }}">نمایش همه <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                </div>
            @endif
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @for($vitC = 0; $vitC < $vitCols; $vitC++)
                    <div class="nxb-col">
                        @foreach($vitTrend->slice($vitC * $vitHalf, $vitHalf) as $vitP)
                            <a class="nxb-poprow" href="{{ nexus_article_url($vitP) }}">
                                <span class="nxb-pop-n">{{ nexus_fa_num($loop->index + 1 + $vitC * $vitHalf) }}</span>
                                <span class="nxb-pop-body">
                                    <span class="nxb-pop-t">{{ $vitP->title }}</span>
                                    <span class="nxb-pop-m">
                                        @if($vitShowViews)<span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ nexus_views_fmt((int)($vitP->view ?? 0)) }}</span>@endif
                                        @if($vitShowReading)<span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(nexus_reading_min($vitP)) }} دقیقه</span>@endif
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
