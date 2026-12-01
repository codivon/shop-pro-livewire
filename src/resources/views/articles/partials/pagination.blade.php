{{-- ============================================================
    VITRIN Theme — صفحه‌بندی آرشیو مقالات
    (پوستهٔ قالب ویترین؛ پارشیال آمادهٔ front::partials.vitrin-pagination)
    ============================================================ --}}
@if($posts->hasPages())
    @php $vitPagePosts = $posts->appends(request()->query()); @endphp
    @include('front::partials.vitrin-pagination', ['paginator' => $vitPagePosts])
@endif
