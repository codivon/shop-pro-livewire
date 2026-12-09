{{-- ============================================================
    VITRIN Theme — B-37 برترین مفسران (فول‌عرض دو ستونه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > stitle + grid gc2 > authorrow
    داده: کاربران با بیشترین نظر تأییدشده روی مقالات (واقعی)
    گزینه‌ها: show_title/title, stitle_icon/color, count, cols,
              follow_text, show_follow, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 4));
    $vitCols  = max(1, (int) $widget->option('cols', 2));
    $vitFollowText = trim($widget->option('follow_text', '')) ?: 'دنبال';
    $vitShowFollow = $widget->option('show_follow', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];

    $vitCommenters = \App\Models\Comment::query()
        ->select('user_id', \DB::raw('COUNT(*) as cnt'))
        ->where('status', 'accepted')
        ->where('commentable_type', \App\Models\Post::class)
        ->whereNotNull('user_id')
        ->groupBy('user_id')
        ->orderByDesc('cnt')
        ->take($vitCount)
        ->with('user')
        ->get()
        ->filter(fn ($vitRow) => $vitRow->user)
        ->values();

    $vitHalf = (int) ceil($vitCommenters->count() / 2);
    $vitCol1 = $vitCommenters->slice(0, $vitHalf)->values();
    $vitCol2 = $vitCommenters->slice($vitHalf)->values();
@endphp
@if($vitCommenters->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            {!! vitrin_wfull_head($widget, 'برترین مفسران', 'users', 'green') !!}
            <div class="grid gc{{ $vitCols }}">
                <div class="col">
                    @foreach($vitCol1 as $vitLoop => $vitRow)
                        @include('front::blogs.widgets._authorrow', ['vitRow' => $vitRow, 'vitLoop' => $vitLoop, 'vitShowFollow' => $vitShowFollow, 'vitFollowText' => $vitFollowText])
                    @endforeach
                </div>
                <div class="col">
                    @foreach($vitCol2 as $vitLoop => $vitRow)
                        @include('front::blogs.widgets._authorrow', ['vitRow' => $vitRow, 'vitLoop' => $vitHalf + $vitLoop, 'vitShowFollow' => $vitShowFollow, 'vitFollowText' => $vitFollowText])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
