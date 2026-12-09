{{-- ============================================================
    VITRIN Theme — B-37 برترین مفسران (Top Commenters)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > authorrow (avatar + an + ar + afollow)
    داده:    کاربران با بیشترین تعداد نظرات
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, count, period,
    show_avatar, show_rank, show_count, show_follow, icon_color
    ============================================================ --}}
@php
    $vitCount = max(1, (int) $widget->option('count', 5));
    $vitShowAvatar = $widget->option('show_avatar', 'yes') === 'yes';
    $vitShowRank = $widget->option('show_rank', 'yes') === 'yes';
    $vitShowCount = $widget->option('show_count', 'yes') === 'yes';
    $vitShowFollow = $widget->option('show_follow', 'yes') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'green');
    $vitTitle = trim($widget->option('title', '')) ?: 'برترین مفسران';

    $vitCommenters = \App\Models\Comment::query()
        ->select('user_id', \DB::raw('COUNT(*) as cnt'))
        ->where('status', 'accepted')
        ->where('commentable_type', \App\Models\Post::class)
        ->whereNotNull('user_id')
        ->groupBy('user_id')
        ->orderByDesc('cnt')
        ->take($vitCount)
        ->with('user')
        ->get();
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitCommenters->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-users"/></svg> {{ $vitTitle }}</div>
    @foreach($vitCommenters as $vitLoop => $vitRow)
        @php $vitUser = $vitRow->user; @endphp
        @if(!$vitUser) @continue @endif
        @php $vitName = $vitUser->full_name ?? $vitUser->name ?? $vitUser->username ?? ''; @endphp
        <div class="authorrow">
            @if($vitShowAvatar)
                <span class="avatar av-32" style="background:{{ $vitPalette[$vitLoop % 8] }}">{{ mb_substr($vitName, 0, 1) }}</span>
            @endif
            <div>
                <div class="an">{{ $vitName }}</div>
                @if($vitShowCount) <div class="ar">{{ vitrin_fa_num($vitRow->cnt) }} نظر ثبت‌شده</div> @endif
            </div>
            @if($vitShowFollow)
                <button class="afollow" data-toggle data-user="{{ $vitUser->id }}">دنبال</button>
            @endif
        </div>
    @endforeach
</div>
@endif
