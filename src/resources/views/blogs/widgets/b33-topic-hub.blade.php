{{-- ============================================================
    VITRIN Theme — B-33 هاب موضوعی (Topic Hub)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — card p20 (sec-ico + title + fitem links)
    داده:    دسته‌های مجله + مقالات هر دسته
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    topic_slug, count, grid_cols, card_style, image_ratio,
    show_excerpt, show_author, show_date, show_comments,
    title_link, title_link_text
    ============================================================ --}}
@php
    $vitCats = vitrin_widget_blog_categories($widget, (int) $widget->option('count', 6));
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitPerCat = max(1, (int) $widget->option('count', 4));
    $vitColors = ['red', 'violet', 'teal', 'orange', 'green', 'pink', 'gold', 'blue'];
    $vitIcons = ['smartphone', 'laptop', 'headphones', 'watch', 'camera', 'gaming', 'home', 'book'];
@endphp
@if($vitCats->count())
<div>
    {!! vitrin_section_head($widget, 'هاب‌های موضوعی', 'همه مطالب هر موضوع در یک صفحه', 'compass') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitCats as $vitLoop => $vitCat)
            @php
                $vitColor = $vitColors[$vitLoop % 8];
                $vitIcon = $vitIcons[$vitLoop % 8];
                $vitCatPosts = $vitCat->posts()->published()->latest()->take($vitPerCat)->get();
            @endphp
            <div class="card p20">
                <div class="row g10 mb12">
                    <span class="sec-ico soft-{{ $vitColor }}"><svg class="ic ic18"><use href="#i-{{ $vitIcon }}"/></svg></span>
                    <span class="fs15 fw9">{{ $vitCat->title }}</span>
                </div>
                @foreach($vitCatPosts as $vitPost)
                    <a class="fitem" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                        <svg class="ic ic12 {{ $vitColor }}"><use href="#i-chevl"/></svg> {{ $vitPost->title }}
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
@endif
