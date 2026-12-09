{{-- ============================================================
    VITRIN Theme — B-36 مقالات بر اساس دسته (Articles by Category)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — برای هر دسته: sec-head + grid gc{N} + postcard
    داده:    دسته‌های انتخاب‌شده + مقالات هر دسته
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    post_categories, count, grid_cols, block_layout, card_style,
    image_ratio, show_excerpt, show_author, show_date, show_comments,
    excerpt_length, title_link, title_link_text
    ============================================================ --}}
@php
    $vitCatIds = vitrin_widget_category_ids($widget, 'post_categories');
    $vitPerCat = max(1, (int) $widget->option('count', 4));
    $vitCols = (int) $widget->option('grid_cols', '4');
    $vitLayout = $widget->option('block_layout', 'grid');
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';

    /* رابطهٔ مقالات روی Category «post» است (تک‌واژه) — فاز ۲۶۴ اصلاحیه ۲ */
    $vitQuery = \App\Models\Category::query()->whereHas('post', fn ($q) => $q->published());
    if (!empty($vitCatIds)) $vitQuery->whereIn('id', $vitCatIds);
    $vitCats = $vitQuery->orderBy('ordering')->get();
    $vitColors = ['pink', 'teal', 'red', 'violet', 'orange', 'green', 'gold', 'blue'];
    $vitIcons = ['home', 'book', 'news', 'star', 'layers', 'bulb', 'compass', 'users'];
@endphp
@if($vitCats->count())
<div>
    @foreach($vitCats as $vitLoop => $vitCat)
        @php
            $vitCatPosts = $vitCat->post()->published()->latest()->take($vitPerCat)->get();
            if ($vitCatPosts->isEmpty()) continue;
            $vitColor = $vitColors[$vitLoop % 8];
            $vitIcon = $vitIcons[$vitLoop % 8];
        @endphp
        <div class="mb20">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-{{ $vitColor }}"><svg class="ic ic18"><use href="#i-{{ $vitIcon }}"/></svg></span>
                    <div><h2 class="sec-title">{{ $vitCat->title }}</h2></div>
                </div>
                <a class="sec-more" href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">همه مقالات دسته <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
            </div>
            <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
                @foreach($vitCatPosts as $vitPost)
                    @include('front::partials.blog-card', [
                        'post' => $vitPost,
                        'showCat' => $vitShowCat,
                        'showAuthor' => $vitShowAuthor,
                        'showViews' => $vitShowViews,
                        'showReading' => $vitShowReading,
                        'showExcerpt' => $vitShowExcerpt,
                    ])
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endif
