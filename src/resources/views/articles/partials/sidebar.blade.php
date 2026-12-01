{{-- ============================================================
    VITRIN Theme — سایدبار مجله/مقالات (articles/partials/sidebar)
    ------------------------------------------------------------
    بازنویسی با ویجت‌های سایدبار blog.html قالب ویترین:
    B-18 جستجو / B-19 دسته‌ها / تازه‌ترین مقالات / B-07 پرخواننده‌ها /
    B-15 برچسب‌ها / B-20 بنر / B-16 خبرنامه (docs/WIDGETS.md §7).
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
        return vitrin_fa_num(str_replace('.', '٫', $s));
    };

    $vitSideReading = fn ($p) => max(1, (int) ceil(str_word_count(strip_tags((string) (($p->body ?: $p->content) ?? ''))) / 200));

    $vitSideCatIcons = [['red', 'book'], ['gold', 'star'], ['orange', 'news'], ['violet', 'layers'], ['teal', 'bulb'], ['green', 'compass'], ['pink', 'home'], ['red', 'tag']];
@endphp

<aside class="col g16">

    {{-- B-18 : sidebar search — جستجوی واقعی مقالات (پارامتر search کنترلر قدیمی) --}}
    <div class="swidget">
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-search"/></svg> جستجو در مجله</div>
        <form method="get" action="{{ route('front.articles.index') }}" role="search" class="pos-rel">
            <input class="inp" style="padding-inline-start:42px" type="text" name="search"
                   value="{{ request('search') }}" placeholder="مثلاً: راهنمای خرید لپ‌تاپ" aria-label="جستجوی مقالات">
            <svg class="ic ic18 sub pos-abs" style="top:14px;inset-inline-start:14px"><use href="#i-search"/></svg>
        </form>
    </div>

    {{-- B-19 : sidebar categories — دسته‌ها با شمارش واقعی (لینک ?cat=slug قدیمی) --}}
    @if($vitSideCats->isNotEmpty())
        <div class="swidget">
            <div class="stitle"><svg class="ic ic16 red"><use href="#i-grid"/></svg> دسته‌های مجله</div>
            <a class="fitem" href="{{ route('front.articles.index') }}">
                <svg class="ic ic14 red"><use href="#i-news"/></svg> همه مقالات
                <span class="cnt">{{ vitrin_fa_num($vitSideTotal) }}</span>
            </a>
            @foreach($vitSideCats as $vitSideCat)
                @php $vitSideIcon = $vitSideCatIcons[$loop->index % count($vitSideCatIcons)]; @endphp
                <a class="fitem" href="{{ route('front.articles.index', ['cat' => $vitSideCat->slug]) }}">
                    <svg class="ic ic14 {{ $vitSideIcon[0] }}"><use href="#i-{{ $vitSideIcon[1] }}"/></svg>
                    {{ $vitSideCat->title }}
                    <span class="cnt">{{ vitrin_fa_num($vitSideCat->post_count) }}</span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- تازه‌ترین مقالات — ویجت قدیمی سایدبار (mini-blog-item) با متغیر کامپوزر --}}
    @if($vitSideLatest->isNotEmpty())
        <div class="swidget">
            <div class="stitle"><svg class="ic ic16 orange"><use href="#i-clock"/></svg> تازه‌ترین مقالات</div>
            @foreach($vitSideLatest->take(5) as $vitSidePost)
                <a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitSidePost->slug]) }}">
                    <span>
                        <span class="tt">{{ $vitSidePost->title }}</span>
                        <span class="tm">
                            <span class="m"><svg class="ic ic12"><use href="#i-user"/></svg> {{ $vitSidePost->admin->full_name ?? 'ناشناس' }}</span>
                            <span class="m"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ jdate($vitSidePost->created_at)->format('d F Y') }}</span>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- B-07 : trending week — پرخواننده‌های واقعی --}}
    @if($vitSideTrending->isNotEmpty())
        <div class="swidget">
            <div class="stitle"><svg class="ic ic16 red"><use href="#i-trend"/></svg> پرخواننده‌های هفته</div>
            @foreach($vitSideTrending as $vitSidePost)
                <a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitSidePost->slug]) }}">
                    <span class="tnum">{{ vitrin_fa_num($loop->iteration) }}</span>
                    <span>
                        <span class="tt">{{ $vitSidePost->title }}</span>
                        <span class="tm">
                            <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ $vitSideViews($vitSidePost->view) }}</span>
                            <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitSideReading($vitSidePost)) }} دقیقه</span>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- B-15 : tags cloud — تگ‌های واقعی با روت فیلتر (?tag=slug قدیمی) --}}
    @if($vitSideTags->isNotEmpty())
        <div class="swidget">
            <div class="stitle"><svg class="ic ic16 violet"><use href="#i-tag"/></svg> برچسب‌های داغ</div>
            <div class="tagcloud">
                @foreach($vitSideTags as $vitSideTag)
                    <a class="tg {{ $loop->iteration <= 2 ? 'big' : '' }}"
                       href="{{ route('front.articles.index', ['tag' => $vitSideTag->slug]) }}">{{ $vitSideTag->name }}</a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- B-20 : sidebar banner --}}
    <a class="swidget grad-deep" href="{{ route('front.index') }}" style="color:#fff;border:0">
        <div class="row g8"><svg class="ic ic18 gold"><use href="#i-crown"/></svg><span class="fs14 fw9">باشگاه مشتریان</span></div>
        <div class="fs11 fw6 mt6" style="color:rgba(255,255,255,.75)">امتیاز بگیر، با تخفیف خرید کن</div>
        <span class="btn btn-white btn-sm mt12" style="width:fit-content">مشاهده</span>
    </a>

    {{-- B-16 : newsletter mini — کامپوننت لایووایر تم داخل ویجت قالب --}}
    <div class="swidget">
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-mail"/></svg> خبرنامه {{ option('info_site_title', 'اوپاشاپ') }}</div>
        <div class="fs11 sub mb10">تازه‌ترین مقالات و راهنماهای خرید، هفته‌ای یک ایمیل.</div>
        @include('front::partials.vitrin-newsletter')
    </div>

</aside>
