{{-- ============================================================
    VITRIN Theme — B-06 انتخاب سردبیر (Editors Pick)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grad-dark r24 p24 > grid gc3 > col g10
    داده:    vitrin_widget_posts($widget) با source=editor_pick
    آپشن‌ها: title, subtitle, bg_style, bg_custom, container, mt, mb,
    source, post_type, count, post_categories, grid_cols, card_style,
    image_ratio, show_excerpt, show_author, show_date, show_comments,
    show_cat_badge, show_reading, excerpt_length, title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitPosts->count())
<div>
    <div class="grad-dark r24 p24">
        <div class="row between mb16 wrap-f g10">
            <span class="badge b-gold"><svg class="ic ic12"><use href="#i-crown"/></svg> {{ trim($widget->option('title', '')) ?: 'انتخاب سردبیر' }}</span>
            @if($widget->option('title_link', ''))
                <a class="sec-more" href="{{ $widget->option('title_link') }}" style="color:#fff">{{ $widget->option('title_link_text', 'مشاهده همه') }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
            @endif
        </div>
        <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
            @foreach($vitPosts as $vitPost)
                @php
                    $vitImg = $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/ai.jpg');
                    $vitAu = $vitPost->author ?? $vitPost->admin;
                    $vitAuName = $vitAu->full_name ?? $vitAu->name ?? '';
                    $vitReadMin = max(1, ceil(str_word_count(strip_tags($vitPost->content ?? '')) / 200));
                @endphp
                <a class="col g10" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                    <img class="r14" style="height:120px;width:100%;object-fit:cover" src="{{ $vitImg }}" alt="{{ $vitPost->title }}" loading="lazy">
                    <div class="fs13 fw8 white clamp2">{{ $vitPost->title }}</div>
                    <div class="fs10" style="color:rgba(255,255,255,.5)">
                        @if($vitShowAuthor && $vitAuName) {{ $vitAuName }} · @endif
                        @if($vitShowReading) {{ vitrin_fa_num($vitReadMin) }} دقیقه @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif
