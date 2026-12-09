{{-- ============================================================
    VITRIN Theme — B-09 پادکست‌ها
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc2 > podcastrow
    داده: مقالات با post_type=podcast (پخش → صفحهٔ مقاله)
    گزینه‌ها: sec-head*, count, grid_cols, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(1, (int) $widget->option('count', 2));
    $vitCols  = max(1, (int) $widget->option('grid_cols', 2));

    $vitPosts = \App\Models\Post::query()
        ->with(['admin', 'categories'])
        ->published()
        ->where('post_type', 'podcast')
        ->latest()
        ->take($vitCount)
        ->get();
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'پادکست', 'شنیدن‌ها؛ هر هفته پنجشنبه‌ها', 'headphones') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitPosts as $vitLoop => $vitPost)
                @php $vitMin = max(1, ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200)); @endphp
                <div class="podcastrow">
                    <span class="pico {{ $vitLoop % 2 === 0 ? 'grad-violet' : 'grad-orange' }}"><svg class="ic ic20"><use href="#i-headphones"/></svg></span>
                    <div><div class="pt">{{ $vitPost->title }}</div><div class="pm">قسمت {{ vitrin_fa_num($vitLoop + 1) }} · {{ vitrin_fa_num($vitMin) }} دقیقه</div></div>
                    <a class="pplay" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" aria-label="پخش"><svg class="ic ic18"><use href="#i-play"/></svg></a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
