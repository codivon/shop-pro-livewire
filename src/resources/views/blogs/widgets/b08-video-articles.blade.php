{{-- ============================================================
    VITRIN Theme — B-08 مقالات ویدیویی (Video Articles)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — videocard (img + play + vdur + vt)
    داده:    vitrin_widget_posts($widget) با post_type=video
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, grid_cols, card_style,
    image_ratio, show_excerpt, show_author, show_date, show_comments,
    show_duration, show_views, show_play_icon, title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget, ['post_type' => 'video']);
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitShowDuration = $widget->option('show_duration', 'yes') === 'yes';
    $vitShowPlay = $widget->option('show_play_icon', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'ویدیوهای مجله', 'نقد و آموزش به زبان تصویر', 'video') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitPosts as $vitPost)
            @php $vitImg = $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/video.jpg'); @endphp
            <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="videocard">
                <img src="{{ $vitImg }}" alt="{{ $vitPost->title }}" loading="lazy">
                @if($vitShowPlay) <span class="play"><svg class="ic ic20"><use href="#i-play"/></svg></span> @endif
                @if($vitShowDuration && isset($vitPost->video_duration)) <span class="vdur">{{ $vitPost->video_duration }}</span> @endif
                <div class="vt">{{ $vitPost->title }}</div>
            </a>
        @endforeach
    </div>
</div>
@endif
