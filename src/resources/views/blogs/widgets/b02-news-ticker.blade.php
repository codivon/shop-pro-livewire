{{-- ============================================================
    VITRIN Theme — B-02 تیکر داغ‌ترین‌ها (بالای صفحه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > ticker > tlabel + marquee-track
    داده: تازه‌ترین مقالات (دو بار تکرار برای حلقهٔ بی‌پایان مارکی)
    گزینه‌ها: label, source, post_categories, count, mt, mb
    ============================================================ --}}
@php
    $attrs   = vitrin_section_attrs($widget);
    $vitLabel = trim(vitrin_copt($widget, 'label', '')) ?: 'داغ‌ترین‌ها';
    $vitCount = max(3, (int) $widget->option('count', 6));

    $vitPosts = vitrin_widget_posts($widget, ['count' => $vitCount]);
    /* مارکی قالب دو برابر لیست دارد تا حلقه پیوسته باشد */
    $vitLoop = $vitPosts->concat($vitPosts);
@endphp
@if($vitLoop->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="ticker">
            <div class="tlabel"><svg class="ic ic14"><use href="#i-zap"/></svg> {{ $vitLabel }}</div>
            <div class="marquee-wrap grow">
                <div class="marquee-track">
                    @foreach($vitLoop as $vitPost)
                        <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">{{ $vitPost->title }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
