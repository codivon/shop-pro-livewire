{{-- ============================================================
    VITRIN Theme — B-31 گالری تصاویر (Gallery Post)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — ugc (img + ulike)
    داده:    vitrin_widget_posts($widget) با source=category
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, grid_cols,
    gallery_layout, image_ratio, show_author, show_date, show_views,
    title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitLayout = $widget->option('gallery_layout', 'masonry');
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'گالری', 'عکس‌های واقعی محصولات', 'image') !!}
    <div class="grid gc{{ $vitCols }} {{ $vitLayout === 'masonry' ? 'masonry' : '' }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitPosts as $vitPost)
            @php
                $vitImg = $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/kitchen.jpg');
                $vitViews = $vitPost->view ?? 0;
                $vitViewTxt = $vitViews >= 1000 ? rtrim(rtrim(number_format($vitViews / 1000, 1), '0'), '.') . 'k' : $vitViews;
            @endphp
            <a class="ugc" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                <img src="{{ $vitImg }}" alt="{{ $vitPost->title }}" loading="lazy">
                @if($vitShowViews) <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg> {{ vitrin_fa_num(str_replace('.', '٫', $vitViewTxt)) }}</span> @endif
            </a>
        @endforeach
    </div>
</div>
@endif
