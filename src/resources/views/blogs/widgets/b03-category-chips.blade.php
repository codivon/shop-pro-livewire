{{-- ============================================================
    VITRIN Theme — b03-category-chips — چیپ‌های فیلتر دسته‌بندی با تعداد
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitCats = vitrin_widget_blog_categories($widget, max(3, (int) $widget->option('count', 8)));
        @endphp
        @if($vitCats->count())
            <div class="blogchips">
                @foreach($vitCats as $vitCat)
                    <a class="chip{{ $loop->first ? ' on' : '' }}" href="{{ route('front.articles.category', ['slug' => $vitCat->slug]) }}">
                        {{ $vitCat->title }} <span class="ccnt">{{ vitrin_fa_num($vitCat->posts_count ?? 0) }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
