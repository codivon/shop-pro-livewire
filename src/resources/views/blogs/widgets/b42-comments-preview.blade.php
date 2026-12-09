{{-- ============================================================
    VITRIN Theme — B-42 آخرین نظرات مجله (Comments Preview)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > row-s (avatar + name + comment)
    داده:    نظرات تأییدشدهٔ مقالات (Comment مدل — commentable_type=Post)
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, count, status,
    show_avatar, show_date, excerpt_length, icon_color
    ============================================================ --}}
@php
    $vitCount = max(1, (int) $widget->option('count', 4));
    $vitShowAvatar = $widget->option('show_avatar', 'yes') === 'yes';
    $vitShowDate = $widget->option('show_date', 'yes') === 'yes';
    $vitExcerptLen = (int) $widget->option('excerpt_length', 100);
    $vitIconColor = $widget->option('icon_color', 'green');
    $vitTitle = trim($widget->option('title', '')) ?: 'آخرین نظرات';

    /* نظرات مقالات مجله — فقط کامنت‌های ریشه (نه پاسخ‌ها) */
    $vitComments = \App\Models\Comment::query()
        ->where('commentable_type', \App\Models\Post::class)
        ->where('status', 'accepted')
        ->whereNull('comment_id')
        ->whereNotNull('user_id')
        ->with('user:id,first_name,last_name')
        ->latest()
        ->take($vitCount)
        ->get();

    $vitPalette = ['#14b8a6', '#f2b420', '#ec4899', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#e62e4d', '#3b82f6'];
@endphp
@if($vitComments->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-chat"/></svg> {{ $vitTitle }}</div>
    @foreach($vitComments as $vitLoop => $vitComment)
        @php
            $vitName = $vitComment->user?->full_name ?: ($vitComment->name ?? 'کاربر');
            $vitInitial = mb_substr($vitName, 0, 1);
            $vitText = mb_substr(strip_tags($vitComment->body ?? ''), 0, $vitExcerptLen);
        @endphp
        <div class="row-s g8 {{ $vitLoop > 0 ? 'mt10' : '' }}">
            @if($vitShowAvatar)
                <span class="avatar av-32 shrink0" style="background:{{ $vitPalette[$vitLoop % 8] }}">{{ $vitInitial }}</span>
            @endif
            <div>
                <div class="fs12 fw8">{{ $vitName }} @if($vitShowDate) <span class="fs10 sub fw6">· {{ jdate($vitComment->created_at)->ago() }}</span> @endif</div>
                <div class="fs11 sub clamp2 fw5 mt4">{{ $vitText }}</div>
            </div>
        </div>
    @endforeach
</div>
@endif
