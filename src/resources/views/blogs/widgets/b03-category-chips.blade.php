{{-- ============================================================
    VITRIN Theme — B-03 تراشه‌های دسته‌بندی (Category Chips)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — blogchips > chip > ccnt
    داده:    vitrin_widget_blog_categories($widget, $count)
    آپشن‌ها: title, bg_style, container, mt, mb, post_categories,
    chips_style, show_count, count, icon_color
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCats = vitrin_widget_blog_categories($widget, (int) $widget->option('count', 12));
    $vitStyle = $widget->option('chips_style', 'pills');
    $vitShowCount = $widget->option('show_count', 'yes') === 'yes';
    $vitShowIcon = $widget->option('show_icon', 'yes') === 'yes';
    $vitTotal = \App\Models\Post::published()->count();
    $vitActiveCat = request('cat');
@endphp
@if($vitCats->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <div class="blogchips" data-style="{{ $vitStyle }}">
            <a class="chip {{ !$vitActiveCat ? 'on' : '' }}" href="{{ route('front.blog.index') }}">
                @if($vitShowIcon) <svg class="ic ic14"><use href="#i-grid"/></svg> @endif
                همه مقالات
                @if($vitShowCount) <span class="ccnt">{{ vitrin_fa_num($vitTotal) }}</span> @endif
            </a>
            @foreach($vitCats as $vitCat)
                @php $vitCnt = $vitCat->posts_count ?? $vitCat->posts()->published()->count(); @endphp
                <a class="chip {{ $vitActiveCat === $vitCat->slug ? 'on' : '' }}" href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">
                    @if($vitShowIcon) <svg class="ic ic14"><use href="#i-{{ $vitCat->icon ?? 'book' }}"/></svg> @endif
                    {{ $vitCat->title }}
                    @if($vitShowCount) <span class="ccnt">{{ vitrin_fa_num($vitCnt) }}</span> @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
