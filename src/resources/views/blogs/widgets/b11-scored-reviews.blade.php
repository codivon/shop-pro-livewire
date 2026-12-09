{{-- ============================================================
    VITRIN Theme — B-11 نقد و بررسی‌های امتیازدار
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > scorecard > score + postcard
    داده: مقالات نقد و بررسی + امتیاز دستی از گزینهٔ scores («کد:امتیاز | کد۲:امتیاز۲»)
    گزینه‌ها: sec-head*, count, grid_cols, scores, show_*, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 3));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 3));

    /* امتیازهای دستی: «slug:امتیاز | slug۲:امتیاز۲» */
    $vitScores = collect();
    foreach (preg_split('/\s*\|\s*/', (string) $widget->option('scores', '')) as $vitPart) {
        $vitPart = trim($vitPart);
        if ($vitPart === '') continue;
        $vitPair = explode(':', $vitPart, 2);
        if (count($vitPair) === 2 && is_numeric(trim($vitPair[1]))) {
            $vitScores[trim($vitPair[0])] = (float) trim($vitPair[1]);
        }
    }

    $vitQuery = \App\Models\Post::query()->with(['admin', 'categories'])->published()->latest();
    $vitCatIds = vitrin_widget_category_ids($widget, 'post_categories');
    if (!empty($vitCatIds)) $vitQuery->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $vitCatIds));
    $vitPosts = $vitQuery->take($vitCount)->get();

    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat'     => $vitOpt('show_cat_badge', 'yes') === 'yes',
        'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor'  => $vitOpt('show_author', 'yes') === 'yes',
        'showDate'    => $vitOpt('show_date', 'no') === 'yes',
        'showViews'   => $vitOpt('show_views', 'yes') === 'yes',
        'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
    ];
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'نقد و بررسی‌های امتیازدار', 'امتیاز نهایی تحریریه بعد از تست عملی', 'star') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitPosts as $vitPost)
                <div class="scorecard">
                    @if($vitScores->has($vitPost->slug))
                        <span class="score"><svg class="ic ic14"><use href="#i-star"/></svg> {{ vitrin_fa_num(str_replace('.', '٫', (string) $vitScores[$vitPost->slug])) }}</span>
                    @endif
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
