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
            $vitActiveCat = (string) request('cat', '');
        @endphp
        @if($vitCats->count())
            <div class="blogchips">
                @foreach($vitCats as $vitCat)
                    @php $vitChipOn = $vitActiveCat !== '' ? $vitActiveCat === $vitCat->slug : $loop->first; @endphp
                    <a class="chip{{ $vitChipOn ? ' on' : '' }}" href="{{ route('front.articles.index', ['cat' => $vitCat->slug]) }}">
                        {{ $vitCat->title }} <span class="ccnt">{{ vitrin_fa_num($vitCat->post_count ?? 0) }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
