{{-- ============================================================
    VITRIN Theme — فهرست مقالات (articles-list)
    ------------------------------------------------------------
    گرید کارت‌های POSTCARD قالب (grid gc3) + حالت خالی هم‌شکل قالب.
    «فقط گرید»: صفحه‌بندی داخل این پارشیال نیست چون کنترلر مقالات در
    پاسخ AJAX، دو پارشیال را جدا رندر می‌کند (data و pagination) و
    articles/index هم آن را جداگانه با articles/partials/pagination
    می‌گنجاند — دقیقاً مثل ساختار قدیمی. صفحه‌بندی با پوستهٔ قالب:
    front::partials.vitrin-pagination.
    استفاده: @include('front::articles.partials.articles-list', ['posts' => $posts])
    ============================================================ --}}
<div class="articles-list-container">
    @if($posts->isNotEmpty())
        <div class="grid gc3">
            @foreach($posts as $post)
                @include('front::partials.blog-card', ['post' => $post])
            @endforeach
        </div>
    @else
        <div class="card p24 tc">
            <svg class="ic ic28 sub"><use href="#i-news"/></svg>
            <div class="fs13 fw8 mt8">مقاله‌ای برای نمایش وجود ندارد.</div>
            <div class="fs11 sub mt4">عبارت جستجو را تغییر دهید یا دستهٔ دیگری را انتخاب کنید.</div>
            <a class="btn btn-ghost btn-sm mt12" style="width:fit-content" href="{{ route('front.articles.index') }}">همه مقالات</a>
        </div>
    @endif
</div>
