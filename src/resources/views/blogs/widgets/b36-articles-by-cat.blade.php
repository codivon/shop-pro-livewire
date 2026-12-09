{{-- ============================================================
    VITRIN Theme — B-36 مقالات هر دسته (بلوک جدا)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > postcard
    در blog-2 همین ویجت دو بار با دو دستهٔ مختلف چیده شده؛ اگر چند دسته
    در گزینه انتخاب شود، برای هر دسته یک بلوک مستقل با عنوان خودش رندر می‌شود.
    گزینه‌ها: show_title, subtitle, post_categories, count, grid_cols,
              show_more, show_* (toggleها), mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(1, (int) $widget->option('count', 3));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 3));
    $vitShowTitle = $widget->option('show_title', 'yes') === 'yes';
    $vitSavedSub = trim($widget->option('subtitle', ''));
    $vitShowMore = $widget->option('show_more', 'yes') === 'yes';

    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat'     => $vitOpt('show_cat_badge', 'yes') === 'yes',
        'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor'  => $vitOpt('show_author', 'yes') === 'yes',
        'showDate'    => $vitOpt('show_date', 'no') === 'yes',
        'showViews'   => $vitOpt('show_views', 'yes') === 'yes',
        'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
    ];

    $vitCatIds = vitrin_widget_category_ids($widget, 'post_categories');
    $vitCats = \App\Models\Category::query()
        ->where('type', 'postcat')
        ->when(!empty($vitCatIds), fn ($q) => $q->whereIn('id', $vitCatIds))
        ->orderBy('ordering')
        ->get();
    $vitColors = ['gold', 'teal', 'violet', 'red', 'green', 'orange', 'pink'];
    $vitIcons  = ['star', 'book', 'compass', 'news', 'bulb', 'video', 'image'];
@endphp
@if($vitCats->count())
    @foreach($vitCats as $vitLoop => $vitCat)
        @php
            $vitCatPosts = \App\Models\Post::query()
                ->with(['admin', 'categories'])
                ->published()
                ->whereHas('categories', fn ($q) => $q->where('categories.id', $vitCat->id))
                ->latest()->take($vitCount)->get();
            if ($vitCatPosts->isEmpty()) continue;
            $vitColor = $vitColors[$vitLoop % 7];
            $vitIcon = $vitIcons[$vitLoop % 7];
            $vitCatLink = $vitShowMore ? route('front.blog.index', ['cat' => $vitCat->slug]) : '';
        @endphp
        <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
            <div class="wrap">
                @if($vitShowTitle)
                    <div class="sec-head">
                        <div class="row g10">
                            <span class="sec-ico soft-{{ $vitColor }}"><svg class="ic ic18"><use href="#i-{{ $vitIcon }}"/></svg></span>
                            <div>
                                <h2 class="sec-title">{{ $vitCat->title }}</h2>
                                @if($vitSavedSub !== '') <div class="sec-sub">{{ $vitSavedSub }}</div> @endif
                            </div>
                        </div>
                        @if($vitCatLink)
                            <a class="sec-more" href="{{ $vitCatLink }}">همه مقالات دسته <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                        @endif
                    </div>
                @endif
                <div class="grid gc{{ $vitCols }}">
                    @foreach($vitCatPosts as $vitPost)
                        @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach
@else
    @php $vitPosts = vitrin_widget_posts($widget, ['count' => $vitCount]); @endphp
    @if($vitPosts->count())
        <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
            <div class="wrap">
                {!! vitrin_section_head($widget, 'مقالات دسته‌ها', '', 'star') !!}
                <div class="grid gc{{ $vitCols }}">
                    @foreach($vitPosts as $vitPost)
                        @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endif
