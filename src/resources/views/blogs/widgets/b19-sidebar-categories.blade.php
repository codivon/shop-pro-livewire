{{-- ============================================================
    VITRIN Theme — b19-sidebar-categories — فهرست دسته‌های سایدبار با تعداد
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}">

        @php
            $vitCats = vitrin_widget_blog_categories($widget, max(3, (int) $widget->option('count', 7)));
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'دسته‌های مجله'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'grid'));
            $vitColorMap = ['red', 'gold', 'orange', 'violet', 'teal', 'green', 'pink'];
        @endphp
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
        @foreach($vitCats as $vitCat)
            <a class="fitem" href="{{ route('front.articles.category', ['slug' => $vitCat->slug]) }}">
                <svg class="ic ic14 {{ $vitColorMap[$loop->iteration % 7] }}"><use href="#i-book"/></svg>
                {{ $vitCat->title }}
                <span class="cnt">{{ vitrin_fa_num($vitCat->posts_count ?? 0) }}</span>
            </a>
        @endforeach
</div>
