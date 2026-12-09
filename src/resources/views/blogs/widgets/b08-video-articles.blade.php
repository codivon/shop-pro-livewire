{{-- ============================================================
    VITRIN Theme — B-08 ویدیوهای مجله
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > videocard
    داده: مقالات با post_type=video (play + مدت‌زمان از زمان مطالعه)
    گزینه‌ها: sec-head*, count, grid_cols, show_duration, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 3));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 3));
    $vitShowDur = $widget->option('show_duration', 'yes') === 'yes';

    $vitPosts = \App\Models\Post::query()
        ->with(['admin', 'categories'])
        ->published()
        ->where('post_type', 'video')
        ->latest()
        ->take($vitCount)
        ->get();
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'ویدیوهای مجله', 'تازه‌ترین تولیدات تصویری تیم', 'video') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitPosts as $vitPost)
                @php $vitMin = max(1, ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200)); @endphp
                <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="videocard">
                    <img src="{{ $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/video.jpg') }}" alt="{{ $vitPost->title }}" loading="lazy" decoding="async">
                    <span class="play"><svg class="ic ic20"><use href="#i-play"/></svg></span>
                    @if($vitShowDur)
                        <span class="vdur" dir="ltr">{{ sprintf('%02d:00', min(99, $vitMin)) }}</span>
                    @endif
                    <div class="vt">{{ $vitPost->title }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
