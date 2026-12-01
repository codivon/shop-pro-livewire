{{-- ============================================================
    VITRIN Theme — گرید مقالات (articles-list)
    ------------------------------------------------------------
    بازنویسی با کارت POSTCARD قالب + حالت خالی هم‌شکل قالب.
    نسخهٔ AJAX قدیمی (articles/index.js) دیگر وجود ندارد؛ این پارشیال
    رندر سراسری گرید است و در articles/index و articles/category و
    پاسخ JSON کنترلر استفاده می‌شود.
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
