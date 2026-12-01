{{-- ============================================================
    VITRIN Theme — صفحه‌بندی آرشیو مقالات (articles/partials/pagination)
    ------------------------------------------------------------
    API قدیمی حفظ شده: متغیر $posts + hasPages() + appends(request()->query())
    (همان رفتار links() قدیمی که کوئری‌استرینگ فیلترها را حفظ می‌کرد).
    پوسته: پارشیال آمادهٔ قالب front::partials.vitrin-pagination
    (کلاس .pagination ویترین — shop.css) و به‌صورت جداگانه هم توسط
    پاسخ AJAX کنترلر مقالات رندر می‌شود (کلید pagination).
    استفاده: @include('front::articles.partials.pagination', ['posts' => $posts])
    ============================================================ --}}
@if($posts->hasPages())
    @php $vitPagePosts = $posts->appends(request()->query()); @endphp
    @include('front::partials.vitrin-pagination', ['paginator' => $vitPagePosts])
@endif
