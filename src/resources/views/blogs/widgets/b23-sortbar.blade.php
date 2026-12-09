{{-- ============================================================
    VITRIN Theme — B-23 نوار مرتب‌سازی (Sortbar)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — sortbar (sl + sopt + viewtoggle + count)
    داده:    تعداد کل مقالات + cat فعال + sort فعال از request
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    show_sort, default_sort, show_view_toggle, default_view,
    show_count, show_breadcrumb
    ============================================================ --}}
@php
    $vitShowSort = $widget->option('show_sort', 'yes') === 'yes';
    $vitShowView = $widget->option('show_view_toggle', 'yes') === 'yes';
    $vitShowCount = $widget->option('show_count', 'yes') === 'yes';
    $vitShowCrumb = $widget->option('show_breadcrumb', 'yes') === 'yes';
    $vitDefaultSort = $widget->option('default_sort', 'latest');
    $vitDefaultView = $widget->option('default_view', 'grid');
    $vitSort = request('sort', $vitDefaultSort);
    $vitView = request('view', $vitDefaultView);
    $vitCat = request('cat');
    $vitTotal = \App\Models\Post::published()
        ->when($vitCat, fn ($q) => $q->whereHas('categories', fn ($c) => $c->where('slug', $vitCat)))
        ->count();
    $vitSorts = [
        'latest' => 'جدیدترین',
        'most_viewed' => 'پربازدید',
        'most_popular' => 'محبوب‌ترین',
        'most_commented' => 'پرنظرترین',
        'editor_pick' => 'انتخاب سردبیر',
    ];
@endphp
<div class="sortbar">
    @if($vitShowCrumb && $vitCat)
        @php $vitCatObj = \App\Models\Category::where('slug', $vitCat)->first(); @endphp
        @if($vitCatObj)
            <span class="fs11 sub fw7">{{ $vitCatObj->title }} ‹</span>
        @endif
    @endif
    @if($vitShowSort)
        <span class="sl">مرتب‌سازی:</span>
        @foreach($vitSorts as $vitKey => $vitLabel)
            @php $vitUrl = route('front.blog.index', array_filter(['cat' => $vitCat, 'sort' => $vitKey, 'view' => $vitView])); @endphp
            <a class="sopt {{ $vitSort === $vitKey ? 'on' : '' }}" href="{{ $vitUrl }}">{{ $vitLabel }}</a>
        @endforeach
    @endif
    @if($vitShowView)
        <div class="viewtoggle ms-auto">
            @php $vitGridUrl = route('front.blog.index', array_filter(['cat' => $vitCat, 'sort' => $vitSort, 'view' => 'grid'])); @endphp
            @php $vitListUrl = route('front.blog.index', array_filter(['cat' => $vitCat, 'sort' => $vitSort, 'view' => 'list'])); @endphp
            <a class="{{ $vitView === 'grid' ? 'on' : '' }}" href="{{ $vitGridUrl }}" aria-label="نمایش شبکه‌ای"><svg class="ic ic16"><use href="#i-grid"/></svg></a>
            <a class="{{ $vitView === 'list' ? 'on' : '' }}" href="{{ $vitListUrl }}" aria-label="نمایش لیستی"><svg class="ic ic16"><use href="#i-list"/></svg></a>
        </div>
    @endif
    @if($vitShowCount)
        <span class="fs11 sub fw7">{{ vitrin_fa_num($vitTotal) }} مقاله</span>
    @endif
</div>
