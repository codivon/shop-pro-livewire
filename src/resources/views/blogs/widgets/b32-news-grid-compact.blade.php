{{-- ============================================================
    VITRIN Theme — B-32 گرید فشرده خبری
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc2 > newscard
    داده: تازه‌ترین مقالات (عکس + عنوان + زمان نسبی)
    گزینه‌ها: sec-head*, source, post_categories, count, grid_cols, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 4));
    $vitCols  = max(1, (int) $widget->option('grid_cols', 2));

    $vitPosts = vitrin_widget_posts($widget, ['count' => $vitCount]);
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'اخبار کوتاه', 'تازه‌ترین خبرهای بازار', 'news') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitPosts as $vitPost)
                <a class="newscard" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                    <img src="{{ $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/news.jpg') }}" alt="{{ $vitPost->title }}" loading="lazy" decoding="async">
                    <div>
                        <div class="nt clamp2">{{ $vitPost->title }}</div>
                        <div class="nd"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitPost->created_at)->ago() }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
