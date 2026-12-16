{{-- ============================================================
    NexusTheme — سایدبار مجله/مقالات (articles/partials/sidebar)
    ------------------------------------------------------------
    زبان طراحی NEXSU: کارت‌های nx-side-card قالب (blog.html [NB-019..022])
    — جستجو / دسته‌ها / تازه‌ترین مقالات / پرخواننده‌ها / برچسب‌ها / خبرنامه.
    متغیرها:
      • $latest_posts — اگر کامپوزر تم (ThemeServiceProvider) ارسال کند
        استفاده می‌شود؛ در غیر این صورت با همان کوئری/کلید کش کامپوزر
        ('front.blog.latest_posts') ساخته می‌شود تا ویجت همیشه پر باشد.
      • بقیهٔ داده‌ها مستقل از کنترلر با کوئری واقعی ساخته می‌شوند تا در
        آرشیو و دستهٔ مقالات همیشه پر باشند.
    منطق قدیمی حفظ شده: جستجو → front.articles.index?search ،
    دسته‌ها → ?cat=slug ، تگ‌ها → ?tag=slug ، لینک مقاله → show+slug.
    استفاده: @include('front::articles.partials.sidebar')
    ============================================================ --}}
@php
    /* تازه‌ترین مقالات — متغیر کامپوزر تم ($latest_posts) یا همان کوئریِ
       کش‌شدهٔ کامپوزر (کلید مشترک front.blog.latest_posts) */
    $vitSideLatest = ($latest_posts ?? null)
        ?: Cache::remember('front.blog.latest_posts', 300, function () {
            return App\Models\Post::where('published', true)->latest()->take(6)->get();
        });

    /* دسته‌های مقالات با شمارش منتشرشده‌ها
       (رابطهٔ دسته↔مقاله در هسته: Category::post() — belongsToMany) */
    $vitSideCats = App\Models\Category::query()
        ->whereHas('post', fn ($q) => $q->published())
        ->withCount(['post' => fn ($q) => $q->published()])
        ->orderByDesc('post_count')
        ->get();

    $vitSideTotal = App\Models\Post::query()->published()->count();

    /* پرخواننده‌های مجله */
    $vitSideTrending = App\Models\Post::query()->published()->orderByDesc('view')->limit(5)->get();

    /* تگ‌های داغ — تگ‌ها روت دارند (articles.index?tag=) */
    $vitSideTags = App\Models\Tag::query()->withCount('posts')->orderByDesc('posts_count')->limit(12)->get();

    /* --- کمکی‌های نمایشی --- */
    $vitSideViews = function ($n): string {
        $n = (int) $n;
        $s = $n >= 1000000 ? number_format($n / 1000000, 1, '.', '') . 'M'
            : ($n >= 1000 ? number_format($n / 1000, 1, '.', '') . 'K' : (string) $n);
        return nexus_fa_num(str_replace('.', '٫', $s));
    };

    $vitSideReading = fn ($p) => max(1, (int) ceil(str_word_count(strip_tags((string) (($p->body ?: $p->content) ?? ''))) / 200));
@endphp

<aside class="nx-blog-side" aria-label="ابزارک‌های کناری مجله">

    {{-- جستجو در مجله — جستجوی واقعی مقالات (پارامتر search کنترلر قدیمی) --}}
    <div class="nx-side-card">
        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-search"/></svg> جستجو در مجله</div>
        <form method="get" action="{{ route('front.articles.index') }}" role="search">
            <div class="nx-input-wrap">
                <svg class="nx-input-icon"><use href="#i-search"/></svg>
                <input class="nx-input" type="text" name="search"
                       value="{{ request('search') }}" placeholder="مثلاً: راهنمای خرید لپ‌تاپ" aria-label="جستجوی مقالات">
            </div>
        </form>
    </div>

    {{-- دسته‌های مجله — دسته‌ها با شمارش واقعی (لینک ?cat=slug قدیمی) --}}
    @if($vitSideCats->isNotEmpty())
        <div class="nx-side-card">
            <div class="nx-side-title"><svg width="17" height="17"><use href="#i-grid"/></svg> دسته‌های مجله</div>
            <a class="nxb-fitem" href="{{ route('front.articles.index') }}">
                <svg class="nxm" width="14" height="14"><use href="#i-news"/></svg>
                <span class="nxb-fitem-t">همه مقالات</span>
                <span class="nxb-fitem-cnt nx-num">{{ nexus_fa_num($vitSideTotal) }}</span>
            </a>
            @foreach($vitSideCats as $vitSideCat)
                <a class="nxb-fitem" href="{{ route('front.articles.index', ['cat' => $vitSideCat->slug]) }}">
                    <svg class="nxm" width="14" height="14"><use href="#i-{{ $loop->even ? 'news' : 'tag' }}"/></svg>
                    <span class="nxb-fitem-t">{{ $vitSideCat->title }}</span>
                    <span class="nxb-fitem-cnt nx-num">{{ nexus_fa_num($vitSideCat->post_count) }}</span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- تازه‌ترین مقالات — ویجت قدیمی سایدبار با متغیر کامپوزر --}}
    @if($vitSideLatest->isNotEmpty())
        <div class="nx-side-card">
            <div class="nx-side-title"><svg width="17" height="17"><use href="#i-clock"/></svg> تازه‌ترین مقالات</div>
            @foreach($vitSideLatest->take(5) as $vitSidePost)
                <a class="nxb-minipost" href="{{ route('front.articles.show', ['slug' => $vitSidePost->slug]) }}">
                    <img src="{{ $vitSidePost->image ? nexus_img($vitSidePost->image, 320, 320) : theme_asset('img/blog-2.jpg') }}"
                         alt="{{ $vitSidePost->title }}" loading="lazy">
                    <span>
                        <span class="t">{{ $vitSidePost->title }}</span>
                        <span class="m">{{ jdate($vitSidePost->created_at)->format('d F Y') }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- پرخواننده‌های هفته — پرخواننده‌های واقعی --}}
    @if($vitSideTrending->isNotEmpty())
        <div class="nx-side-card">
            <div class="nx-side-title"><svg width="17" height="17"><use href="#i-flame"/></svg> پرخواننده‌های هفته</div>
            @foreach($vitSideTrending as $vitSidePost)
                <a class="nxb-poprow" href="{{ route('front.articles.show', ['slug' => $vitSidePost->slug]) }}">
                    <span class="nxb-pop-n">{{ nexus_fa_num($loop->iteration) }}</span>
                    <span class="nxb-pop-body">
                        <span class="nxb-pop-t">{{ $vitSidePost->title }}</span>
                        <span class="nxb-pop-m">
                            <span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ $vitSideViews($vitSidePost->view) }}</span>
                            <span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num($vitSideReading($vitSidePost)) }} دقیقه</span>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- برچسب‌های داغ — تگ‌های واقعی با روت فیلتر (?tag=slug قدیمی) --}}
    @if($vitSideTags->isNotEmpty())
        <div class="nx-side-card">
            <div class="nx-side-title"><svg width="17" height="17"><use href="#i-tag"/></svg> برچسب‌های داغ</div>
            <div class="flex g8" style="flex-wrap:wrap">
                @foreach($vitSideTags as $vitSideTag)
                    <a class="nx-chip nxb-chip-sm{{ $loop->iteration <= 2 ? ' nxb-chip-big' : '' }}"
                       href="{{ route('front.articles.index', ['tag' => $vitSideTag->slug]) }}">{{ $vitSideTag->name }}</a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- خبرنامه — کامپوننت لایووایر تم داخل کارت سایدبار قالب --}}
    <div class="nx-side-card">
        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-send"/></svg> خبرنامه {{ option('info_site_title', 'اوپاشاپ') }}</div>
        <div class="nxb-side-note">تازه‌ترین مقالات و راهنماهای خرید، هفته‌ای یک ایمیل.</div>
        @include('front::partials.nexus-newsletter')
    </div>

</aside>
