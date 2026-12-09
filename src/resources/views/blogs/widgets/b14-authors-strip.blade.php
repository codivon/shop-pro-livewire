{{-- ============================================================
    VITRIN Theme — B-14 نوار نویسندگان (Authors Strip)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grid gc5 > card p16 tc col g6
    داده:    نویسندگان از App\Models\Admin (نقش نویسنده/سردبیر)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    count, strip_layout, sort_by, show_avatar, show_rank,
    show_article_count, title_link, title_link_text
    ============================================================ --}}
@php
    $vitCount = max(1, (int) $widget->option('count', 6));
    $vitSortBy = $widget->option('sort_by', 'articles');
    $vitShowAvatar = $widget->option('show_avatar', 'yes') === 'yes';
    $vitShowCount = $widget->option('show_article_count', 'yes') === 'yes';
    $vitCols = min(5, max(3, $vitCount));

    $vitQuery = \App\Models\Admin::query()
        ->whereHas('posts', fn ($q) => $q->published())
        ->withCount(['posts' => fn ($q) => $q->published()]);

    switch ($vitSortBy) {
        case 'views': $vitQuery->withSum('posts', 'view')->orderByDesc('posts_sum_view'); break;
        case 'recent': $vitQuery->orderByDesc('updated_at'); break;
        /* جدول admins ستون name ندارد (first_name / last_name) — فاز ۲۶۴ اصلاحیه ۲ */
        case 'alphabetical': $vitQuery->orderBy('first_name')->orderBy('last_name'); break;
        default: $vitQuery->orderByDesc('posts_count'); break;
    }
    $vitAuthors = $vitQuery->take($vitCount)->get();
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitAuthors->count())
<div>
    {!! vitrin_section_head($widget, 'نویسندگان مجله', 'تیم تحریریه', 'users') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitAuthors as $vitLoop => $vitAuthor)
            @php $vitName = trim(($vitAuthor->first_name ?? '') . ' ' . ($vitAuthor->last_name ?? '')) ?: ($vitAuthor->username ?? ''); @endphp
            <div class="card p16 tc col g6">
                @if($vitShowAvatar)
                    <span class="avatar av-48 ms-auto me-auto" style="background:{{ $vitPalette[$vitLoop % 8] }}">{{ mb_substr($vitName, 0, 1) }}</span>
                @endif
                <span class="fs12 fw8">{{ $vitName }}</span>
                @if(($vitAuthor->roles->first()->name ?? null)) <span class="fs10 sub">{{ $vitAuthor->roles->first()->name }}</span> @endif
                @if($vitShowCount)
                    <span class="fs10 sub">{{ vitrin_fa_num($vitAuthor->posts_count) }} مقاله</span>
                @endif
                @if($vitAuthor->username)
                    <a class="btn btn-soft-red btn-sm ms-auto me-auto mt4" href="{{ route('front.articles.index', ['profile' => $vitAuthor->username]) }}">صفحه نویسنده</a>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif
