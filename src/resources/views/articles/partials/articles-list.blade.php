{{-- ============================================================
    NexusTheme — فهرست مقالات (articles-list)
    ------------------------------------------------------------
    گرید کارت‌های مقاله (nxb-grid nxb-grid-3 از partial مشترک
    front::partials.blog-card) + حالت خالی nx-empty قالب.
    «فقط گرید»: صفحه‌بندی داخل این پارشیال نیست چون کنترلر مقالات در
    پاسخ AJAX، دو پارشیال را جدا رندر می‌کند (data و pagination) و
    articles/index هم آن را جداگانه با articles/partials/pagination
    می‌گنجاند — دقیقاً مثل ساختار قدیمی. صفحه‌بندی با پوستهٔ قالب:
    front::partials.nexus-pagination.
    استفاده: @include('front::articles.partials.articles-list', ['posts' => $posts])
    ============================================================ --}}
<div class="articles-list-container">
    @if($posts->isNotEmpty())
        <div class="nxb-grid nxb-grid-3">
            @foreach($posts as $post)
                @include('front::partials.blog-card', ['post' => $post])
            @endforeach
        </div>
    @else
        <div class="nx-empty" style="padding:34px;flex-direction:column">
            <svg width="28" height="28"><use href="#i-news"/></svg>
            <div class="nxb-empty-t">مقاله‌ای برای نمایش وجود ندارد.</div>
            <div class="nxb-empty-s">عبارت جستجو را تغییر دهید یا دستهٔ دیگری را انتخاب کنید.</div>
            <a class="nx-btn nx-btn--ghost nx-btn--sm mt16" style="width:fit-content" href="{{ route('front.articles.index') }}">همه مقالات</a>
        </div>
    @endif
</div>
