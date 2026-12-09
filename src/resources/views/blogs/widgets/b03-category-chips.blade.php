{{-- ============================================================
    VITRIN Theme — B-03 تراشه‌های دسته‌بندی (بالای صفحه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > blogchips > chip > ccnt
    داده: دسته‌های مقاله (postcat) با شمارندهٔ مقالات منتشرشده
    گزینه‌ها: count, show_count, show_total, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(1, (int) $widget->option('count', 8));
    $vitShowCount = $widget->option('show_count', 'yes') === 'yes';
    $vitShowTotal = $widget->option('show_total', 'yes') === 'yes';
    $vitTotal = \App\Models\Post::published()->count();
    $vitCats  = vitrin_widget_blog_categories($widget, $vitCount);
    $vitActiveCat = request('cat');
@endphp
@if($vitCats->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="blogchips">
            @if($vitShowTotal)
                <a class="chip {{ !$vitActiveCat ? 'on' : '' }}" href="{{ route('front.blog.index') }}">
                    همه مقالات
                    @if($vitShowCount) <span class="ccnt">{{ vitrin_fa_num($vitTotal) }}</span> @endif
                </a>
            @endif
            @foreach($vitCats as $vitCat)
                <a class="chip {{ $vitActiveCat === $vitCat->slug ? 'on' : '' }}" href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">
                    {{ $vitCat->title }}
                    @if($vitShowCount) <span class="ccnt">{{ vitrin_fa_num($vitCat->post_count ?? 0) }}</span> @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
