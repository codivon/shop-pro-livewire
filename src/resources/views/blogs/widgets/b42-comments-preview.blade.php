{{-- ============================================================
    VITRIN Theme — B-42 آخرین نظرات خوانندگان (فول‌عرض)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > stitle + grid gc3 > row-s
    داده: آخرین نظرات تأییدشدهٔ مقالات (Comment + user واقعی)
    گزینه‌ها: show_title/title, stitle_icon/color, count, grid_cols,
              excerpt_length, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 3));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 3));
    $vitExcerptLen = (int) $widget->option('excerpt_length', 100);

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
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            {!! vitrin_wfull_head($widget, 'آخرین نظرات خوانندگان', 'chat', 'green') !!}
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitComments as $vitLoop => $vitComment)
                    @php
                        $vitName = $vitComment->user?->full_name ?: ($vitComment->name ?? 'کاربر');
                        $vitText = mb_substr(strip_tags($vitComment->body ?? ''), 0, $vitExcerptLen);
                    @endphp
                    <div class="row-s g8">
                        <span class="avatar av-32 shrink0" style="background:{{ $vitPalette[$vitLoop % 8] }}">{{ mb_substr($vitName, 0, 1) }}</span>
                        <div>
                            <div class="fs12 fw8">{{ $vitName }} <span class="fs10 sub fw6">· {{ jdate($vitComment->created_at)->ago() }}</span></div>
                            <div class="fs11 sub clamp2 fw5 mt4">{{ $vitText }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
