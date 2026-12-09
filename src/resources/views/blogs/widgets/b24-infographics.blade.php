{{-- ============================================================
    VITRIN Theme — B-24 اینفوگرافیک‌ها (Infographics)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — infocard (ifig + bars + title + desc + link)
    داده:    vitrin_widget_posts($widget) با source=category
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, grid_cols, image_ratio,
    show_excerpt, show_author, show_date, show_views,
    title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'اینفوگرافیک', 'اطلاع‌های بصری از رفتار خوانندگان', 'trend') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitPosts as $vitPost)
            @php
                $vitImg = $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/chart.jpg');
                $vitViews = $vitPost->view ?? 0;
            @endphp
            <a class="infocard" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                <div class="ifig">
                    <img src="{{ $vitImg }}" alt="{{ $vitPost->title }}" style="width:100%;height:120px;object-fit:cover;border-radius:14px" loading="lazy">
                </div>
                <div class="fs13 fw9">{{ $vitPost->title }}</div>
                @if($vitShowExcerpt)
                    <div class="fs11 sub clamp2">{{ trim(strip_tags($vitPost->description ?? $vitPost->short_description ?? '')) }}</div>
                @endif
                <span class="fs11 red fw8">مشاهده @if($vitViews) {{ vitrin_fa_num($vitViews) }} بازدید @endif</span>
            </a>
        @endforeach
    </div>
</div>
@endif
