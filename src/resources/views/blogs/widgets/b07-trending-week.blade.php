{{-- ============================================================
    VITRIN Theme — B-07 پرخواننده‌ترین‌ها (فول‌عرض دو ستونه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > stitle + grid gc2 > trendrow
    داده: مقالات با بیشترین بازدید در بازهٔ انتخابی (ستون view واقعی)
    گزینه‌ها: show_title/title, stitle_icon/color, period, count, cols,
              show_reading, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 6));
    $vitCols  = max(1, (int) $widget->option('cols', 2));
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitPeriod = (string) $widget->option('period', 'week');

    $vitQuery = \App\Models\Post::query()->with(['admin', 'categories'])->published()->orderByDesc('view');
    if ($vitPeriod === 'week') $vitQuery->where('created_at', '>=', now()->subWeek());
    elseif ($vitPeriod === 'month') $vitQuery->where('created_at', '>=', now()->subMonth());
    $vitPosts = $vitQuery->take($vitCount)->get()->values();

    $vitHalf = (int) ceil($vitPosts->count() / 2);
    $vitCol1 = $vitPosts->slice(0, $vitHalf)->values();
    $vitCol2 = $vitPosts->slice($vitHalf)->values();
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            {!! vitrin_wfull_head($widget, 'پرخواننده‌های هفته', 'trend', 'red') !!}
            <div class="grid gc{{ $vitCols }}">
                <div class="col">
                    @foreach($vitCol1 as $vitLoop => $vitPost)
                        @include('front::blogs.widgets._trendrow', ['vitPost' => $vitPost, 'vitNum' => $vitLoop + 1, 'vitShowTime' => $vitShowReading, 'vitMeta' => 'views'])
                    @endforeach
                </div>
                <div class="col">
                    @foreach($vitCol2 as $vitLoop => $vitPost)
                        @include('front::blogs.widgets._trendrow', ['vitPost' => $vitPost, 'vitNum' => $vitHalf + $vitLoop + 1, 'vitShowTime' => $vitShowReading, 'vitMeta' => 'views'])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
