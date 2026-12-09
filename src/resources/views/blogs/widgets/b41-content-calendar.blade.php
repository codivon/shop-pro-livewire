{{-- ============================================================
    VITRIN Theme — B-41 تقویم محتوایی (Content Calendar)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grid gc4 > card p14 tc (badge + title + sub)
    داده:    مقالات پیش‌رو + رویدادها
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    count, range, show_type, post_categories
    ============================================================ --}}
@php
    $vitCount = max(1, (int) $widget->option('count', 8));
    $vitRange = $widget->option('range', 'month');
    $vitShowType = $widget->option('show_type', 'yes') === 'yes';
    $vitCatIds = vitrin_widget_category_ids($widget, 'post_categories');

    $vitQuery = \App\Models\Post::query()->published()->latest();
    if (!empty($vitCatIds)) $vitQuery->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $vitCatIds));
    switch ($vitRange) {
        case 'week': $vitQuery->where('created_at', '>=', now()->startOfWeek()); break;
        case 'next_month': $vitQuery->where('created_at', '>=', now()->startOfMonth()->addMonth()); break;
        case 'all': break;
        default: $vitQuery->where('created_at', '>=', now()->startOfMonth()); break;
    }
    $vitPosts = $vitQuery->take($vitCount)->get();
    $vitColors = ['red', 'orange', 'gold', 'teal', 'green', 'violet', 'pink', 'blue'];
    $vitDays = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'تقویم محتوا', 'بدانید هر روز چه چیزی منتشر می‌شود', 'calendar') !!}
    <div class="grid gc4" style="grid-template-columns:repeat(4,1fr)">
        @foreach($vitPosts as $vitLoop => $vitPost)
            @php
                $vitColor = $vitColors[$vitLoop % 8];
                $vitDay = $vitDays[(int) jdate($vitPost->created_at)->format('w')];
            @endphp
            <div class="card p14 tc">
                <span class="badge b-{{ $vitColor }} mb8">{{ $vitDay }}</span>
                <div class="fs12 fw8 mt6">{{ $vitPost->title }}</div>
                @if($vitShowType)
                    <div class="fs11 sub mt4">
                        @if($vitPost->post_type === 'video') ویدیو
                        @elseif($vitPost->post_type === 'podcast') پادکست
                        @else مقاله @endif
                    </div>
                @endif
                <a class="stretched-link" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}"></a>
            </div>
        @endforeach
    </div>
</div>
@endif
