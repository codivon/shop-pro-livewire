{{-- ============================================================
    VITRIN Theme — B-23 نوار مرتب‌سازی (بالای صفحه)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sortbar > sl + sopt + viewtoggle
    داده: پارامترهای ?sort= و ?view= آدرس صفحه + شمارندهٔ کل مقالات
    گزینه‌ها: label, default_sort, show_sort, show_view_toggle,
              default_view, show_count, mt, mb
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitShowSort = $widget->option('show_sort', 'yes') === 'yes';
    $vitShowView = $widget->option('show_view_toggle', 'yes') === 'yes';
    $vitShowCount = $widget->option('show_count', 'yes') === 'yes';
    $vitLabel = trim($widget->option('label', '')) ?: 'مرتب‌سازی:';
    $vitDefaultSort = $widget->option('default_sort', 'latest');
    $vitDefaultView = $widget->option('default_view', 'grid');
    $vitSort = request('sort', $vitDefaultSort);
    $vitView = request('view', $vitDefaultView);
    $vitTotal = \App\Models\Post::published()->count();

    /* ساخت لینک با حفظ پارامترهای فعلی (cat) و جایگزینی sort/view */
    $vitQs = request()->query();
    $vitSortUrl = function ($sort) use ($vitQs) {
        $vitQs['sort'] = $sort;
        return route('front.blog.index', $vitQs);
    };
    $vitViewUrl = function ($view) use ($vitQs) {
        $vitQs['view'] = $view;
        return route('front.blog.index', $vitQs);
    };
@endphp
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="sortbar">
            @if($vitShowSort)
                <span class="sl">{{ $vitLabel }}</span>
                <a class="sopt {{ $vitSort === 'latest' ? 'on' : '' }}" href="{{ $vitSortUrl('latest') }}">جدیدترین</a>
                <a class="sopt {{ $vitSort === 'most_viewed' ? 'on' : '' }}" href="{{ $vitSortUrl('most_viewed') }}">پربازدید</a>
                <a class="sopt {{ $vitSort === 'most_popular' ? 'on' : '' }}" href="{{ $vitSortUrl('most_popular') }}">محبوب‌ترین</a>
            @endif
            @if($vitShowView)
                <div class="viewtoggle ms-auto">
                    <a class="{{ $vitView !== 'list' ? 'on' : '' }}" href="{{ $vitViewUrl('grid') }}" aria-label="نمایش شبکه‌ای"><svg class="ic ic16"><use href="#i-grid"/></svg></a>
                    <a class="{{ $vitView === 'list' ? 'on' : '' }}" href="{{ $vitViewUrl('list') }}" aria-label="نمایش لیستی"><svg class="ic ic16"><use href="#i-list"/></svg></a>
                </div>
            @endif
            @if($vitShowCount)
                <span class="fs11 sub fw7">{{ vitrin_fa_num($vitTotal) }} مقاله</span>
            @endif
        </div>
    </div>
</section>
