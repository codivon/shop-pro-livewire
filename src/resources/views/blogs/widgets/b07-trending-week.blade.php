{{-- ============================================================
    VITRIN Theme — b07-trending-week — ردیف‌های پرخواننده شماره‌دار ۲ ستونی
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTrend = vitrin_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
            $vitCols = (int) $widget->option('grid_cols', 2);
            $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
            $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
            $vitHalf = ceil($vitTrend->count() / $vitCols);
        @endphp
        <div class="wfull">
            <div class="stitle"><svg class="ic ic16 red"><use href="#i-trend"/></svg> {{ vitrin_copt($widget, 'title', 'پرخواننده‌های هفته') }}</div>
            <div class="grid gc{{ $vitCols }}">
                @for($vitC = 0; $vitC < $vitCols; $vitC++)
                    <div class="col">
                        @foreach($vitTrend->slice($vitC * $vitHalf, $vitHalf) as $vitP)
                            <a class="trendrow" href="{{ vitrin_article_url($vitP) }}">
                                <span class="tnum">{{ vitrin_fa_num($loop->index + 1 + $vitC * $vitHalf) }}</span>
                                <span>
                                    <span class="tt">{{ $vitP->title }}</span>
                                    <span class="tm">
                                        @if($vitShowViews)<span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt((int)($vitP->view ?? 0)) }}</span>@endif
                                        @if($vitShowReading)<span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</span>@endif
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
