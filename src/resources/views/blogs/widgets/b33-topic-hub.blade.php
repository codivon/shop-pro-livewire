{{-- ============================================================
    VITRIN Theme — B-33 هاب‌های موضوعی
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > card p20 > fitem
    داده: هر دستهٔ انتخاب‌شده = یک کارت؛ لینک‌ها = تازه‌ترین مقالات همان دسته
    گزینه‌ها: sec-head*, post_categories, per_cat, count, mt, mb
    ============================================================ --}}
@php
    $attrs   = vitrin_section_attrs($widget);
    $vitPerCat = max(2, (int) $widget->option('per_cat', 3));
    $vitMax  = max(2, (int) $widget->option('count', 3));

    $vitCatIds = vitrin_widget_category_ids($widget, 'post_categories');
    $vitQuery = \App\Models\Category::query()->where('type', 'postcat');
    if (!empty($vitCatIds)) $vitQuery->whereIn('id', $vitCatIds);
    $vitCats = $vitQuery->orderBy('ordering')->take($vitMax)->get();
    $vitColors = ['red', 'violet', 'green', 'orange', 'teal', 'pink'];
    $vitIcons  = ['smartphone', 'laptop', 'home', 'headphones', 'camera', 'game'];
@endphp
@if($vitCats->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'هاب‌های موضوعی', 'دسترسی سریع به کلکسیون مطالب هر موضوع', 'compass') !!}
        <div class="grid gc{{ min(4, $vitCats->count()) }}">
            @foreach($vitCats as $vitLoop => $vitCat)
                @php
                    $vitColor = $vitColors[$vitLoop % 6];
                    $vitIcon = $vitIcons[$vitLoop % 6];
                    $vitHubPosts = \App\Models\Post::query()->published()
                        ->whereHas('categories', fn ($q) => $q->where('categories.id', $vitCat->id))
                        ->latest()->take($vitPerCat)->get();
                @endphp
                <div class="card p20">
                    <div class="row g10 mb12"><span class="sec-ico soft-{{ $vitColor }}"><svg class="ic ic18"><use href="#i-{{ $vitIcon }}"/></svg></span><span class="fs15 fw9">{{ $vitCat->title }}</span></div>
                    @foreach($vitHubPosts as $vitHubPost)
                        <a class="fitem" href="{{ route('front.articles.show', ['slug' => $vitHubPost->slug]) }}"><svg class="ic ic12 {{ $vitColor }}"><use href="#i-chevl"/></svg> {{ $vitHubPost->title }}</a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
