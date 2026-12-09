{{-- ============================================================
    VITRIN Theme — B-32 شبکه اخبار فشرده (News Grid Compact)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — newscard (img + nt + nd)
    داده:    vitrin_widget_posts($widget)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, grid_cols, card_style,
    image_ratio, show_date, show_comments, show_cat_badge,
    excerpt_length, title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitCols = (int) $widget->option('grid_cols', '2');
    $vitShowDate = $widget->option('show_date', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'اخبار کوتاه', 'تازه‌ترین خبرهای بازار تکنولوژی', 'news') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitPosts as $vitPost)
            @php $vitImg = $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/news.jpg'); @endphp
            <a class="newscard" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                <img src="{{ $vitImg }}" alt="{{ $vitPost->title }}" loading="lazy">
                <div>
                    <div class="nt clamp2">{{ $vitPost->title }}</div>
                    @if($vitShowDate)
                        <div class="nd"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitPost->created_at)->ago() }}</div>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif
