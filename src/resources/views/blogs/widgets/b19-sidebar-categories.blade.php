{{-- ============================================================
    VITRIN Theme — B-19 دسته‌های مجله (Sidebar Categories)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > stitle + fitem (icon + title + cnt)
    داده:    vitrin_widget_blog_categories($widget, $count)
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, post_categories,
    sort_order, count, show_count, show_icon, as_dropdown, icon_color
    ============================================================ --}}
@php
    $vitCats = vitrin_widget_blog_categories($widget, (int) $widget->option('count', 8));
    $vitSort = $widget->option('sort_order', 'default');
    $vitShowCount = $widget->option('show_count', 'yes') === 'yes';
    $vitShowIcon = $widget->option('show_icon', 'yes') === 'yes';
    $vitAsDropdown = $widget->option('as_dropdown', 'no') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'red');
    $vitTitle = trim($widget->option('title', '')) ?: 'دسته‌های مجله';

    if ($vitSort === 'alphabetical') $vitCats = $vitCats->sortBy('title');
    elseif ($vitSort === 'most_articles') $vitCats = $vitCats->sortByDesc(fn ($c) => $c->posts_count ?? 0);

    $vitColors = ['red', 'gold', 'orange', 'violet', 'teal', 'green', 'pink', 'blue'];
    $vitIcons = ['book', 'star', 'news', 'layers', 'bulb', 'compass', 'home', 'users'];
@endphp
@if($vitCats->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-grid"/></svg> {{ $vitTitle }}</div>
    @if($vitAsDropdown)
        <select class="inp" onchange="if(this.value)window.location=this.value">
            <option value="">انتخاب دسته…</option>
            @foreach($vitCats as $vitCat)
                <option value="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">{{ $vitCat->title }}@if($vitShowCount) ({{ vitrin_fa_num($vitCat->posts_count ?? 0) }}) @endif</option>
            @endforeach
        </select>
    @else
        @foreach($vitCats as $vitLoop => $vitCat)
            @php
                $vitColor = $vitColors[$vitLoop % 8];
                $vitIcon = $vitIcons[$vitLoop % 8];
                $vitCnt = $vitCat->posts_count ?? $vitCat->posts()->published()->count();
            @endphp
            <a class="fitem" href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">
                @if($vitShowIcon) <svg class="ic ic14 {{ $vitColor }}"><use href="#i-{{ $vitIcon }}"/></svg> @endif
                {{ $vitCat->title }}
                @if($vitShowCount) <span class="cnt">{{ vitrin_fa_num($vitCnt) }}</span> @endif
            </a>
        @endforeach
    @endif
</div>
@endif
