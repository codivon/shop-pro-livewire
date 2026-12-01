@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}" />
@endpush

@section('content')
@php
    /* ============================================================
       مجلهٔ فروشگاه — بازنویسی بر پایهٔ blog.html قالب ویترین
       (B-01 feat-hero + B-02 ticker + B-03 chips + cat-layout)
       ------------------------------------------------------------
       جایگزین رندر ویجت‌محور قدیمی صفحهٔ «posts»؛ همهٔ داده‌ها
       واقعی‌اند: مقالهٔ شاخص (انتخاب سردبیر)، پرخواننده‌ها برای
       تیکر و سایدبار، دسته‌ها با شمارش واقعی و تگ‌های دارای روت.
       ============================================================ */

    /* مرتب‌سازی — همان مقادیر قدیمی sort (latest/most_viewed/most_popular/most_commented/editor_pick) */
    $vitSort = request()->get('sort', 'latest');

    /* دستهٔ فعال از چیپ‌ها (همان پارامتر قدیمی cat) */
    $vitActiveCat = request()->filled('cat')
        ? App\Models\Category::where('slug', request('cat'))->first()
        : null;

    /* فهرست مقالات مجله — گرید صفحه‌بندی‌شده */
    $vitListQuery = App\Models\Post::query()->with(['admin', 'categories'])->published();
    if ($vitActiveCat) {
        $vitListQuery->whereHas('categories', fn ($q) => $q->where('categories.id', $vitActiveCat->id));
    }
    switch ($vitSort) {
        case 'most_viewed':
            $vitListQuery->orderByDesc('view');
            break;
        case 'most_popular':
            $vitListQuery->withCount('likes')->orderByDesc('likes_count');
            break;
        case 'most_commented':
            $vitListQuery->withCount(['acceptedComments' => fn ($q) => $q->where('status', 'accepted')])
                ->orderByDesc('accepted_comments_count');
            break;
        case 'editor_pick':
            $vitListQuery->where('is_editor_pick', true)->latest();
            break;
        default:
            $vitListQuery->latest();
    }
    $vitPosts = $vitListQuery->paginate(9)->withQueryString();

    /* B-01 — مقالهٔ شاخص (انتخاب سردبیر) + دو کارت کناری */
    $vitHeroQuery = App\Models\Post::query()->with(['admin', 'categories'])->published();
    $vitHero      = (clone $vitHeroQuery)->where('is_editor_pick', true)->latest()->first()
        ?? (clone $vitHeroQuery)->latest()->first();
    $vitHeroSide  = (clone $vitHeroQuery)
        ->when($vitHero, fn ($q) => $q->where('id', '!=', $vitHero->id))
        ->latest()
        ->take(2)
        ->get();

    /* B-02 — تیکر داغ‌ترین‌ها: پرخواننده‌ترین مقالات واقعی */
    $vitTickerPosts = App\Models\Post::query()->published()->orderByDesc('view')->limit(6)->get();

    /* B-03/B-19 — دسته‌های مجله با شمارش مقالات منتشرشده
       (رابطهٔ دسته↔مقاله در هسته: Category::post() — belongsToMany) */
    $vitBlogCats = App\Models\Category::query()
        ->whereHas('post', fn ($q) => $q->published())
        ->withCount(['post' => fn ($q) => $q->published()])
        ->orderByDesc('post_count')
        ->get();

    $vitTotalPosts = App\Models\Post::query()->published()->count();

    /* B-07 — پرخواننده‌های هفته (سایدبار) */
    $vitTrending = App\Models\Post::query()->published()->orderByDesc('view')->limit(5)->get();

    /* B-15 — ابر تگ‌ها: تگ‌های واقعی (روت دارند: articles.index?tag=) */
    $vitHotTags = App\Models\Tag::query()->withCount('posts')->orderByDesc('posts_count')->limit(12)->get();

    /* --- کمکی‌های نمایشی (فرمت فشردهٔ بازدید، زمان مطالعه، رنگ آواتار) --- */
    $vitViews = function ($n): string {
        $n = (int) $n;
        $s = $n >= 1000000 ? number_format($n / 1000000, 1, '.', '') . 'M'
            : ($n >= 1000 ? number_format($n / 1000, 1, '.', '') . 'K' : (string) $n);
        return vitrin_fa_num(str_replace('.', '٫', $s));
    };

    $vitReadingMin = fn ($p) => max(1, (int) ceil(str_word_count(strip_tags((string) (($p->body ?: $p->content) ?? ''))) / 200));

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvatarColor = fn ($p) => $vitPalette[($p->id ?? 0) % count($vitPalette)];

    /* آیکون‌های چرخشی فهرست دسته‌ها (مطابق blog.html) */
    $vitCatIcons = [['red', 'book'], ['gold', 'star'], ['orange', 'news'], ['violet', 'layers'], ['teal', 'bulb'], ['green', 'compass'], ['pink', 'home'], ['red', 'tag']];
@endphp

<div class="wrap">
    {{-- مسیر راهنما --}}
    @php $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => null]]; @endphp
    @include('front::partials.vitrin-breadcrumbs')
</div>

@if($vitHero)
    {{-- B-01 : featured hero --}}
    <section class="sec reveal">
        <div class="wrap">
            <div class="feat-hero" @if($vitHeroSide->isEmpty()) style="grid-template-columns:1fr" @endif>
                <a href="{{ route('front.articles.show', ['slug' => $vitHero->slug]) }}" class="feat-main">
                    @if($vitHero->image)
                        <img src="{{ asset($vitHero->image) }}" alt="{{ $vitHero->title }}">
                    @endif
                    <span class="shade"></span>
                    <div class="fbody">
                        <div class="ftags">
                            @if($vitHero->categories->first())
                                <span class="ftag">{{ $vitHero->categories->first()->title }}</span>
                            @endif
                            @if($vitHero->is_editor_pick)
                                <span class="ftag">انتخاب سردبیر</span>
                            @endif
                        </div>
                        <h2 class="ftitle">{{ $vitHero->title }}</h2>
                        <div class="fmeta">
                            @if($vitHero->admin)
                                <span class="m">
                                    <span class="avatar av-24" style="background:{{ $vitAvatarColor($vitHero) }}">{{ mb_substr($vitHero->admin->full_name ?? 'ن', 0, 1) }}</span>
                                    {{ $vitHero->admin->full_name ?? 'ناشناس' }}
                                </span>
                            @endif
                            <span class="m"><svg class="ic ic14"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitReadingMin($vitHero)) }} دقیقه</span>
                            <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ $vitViews($vitHero->view) }} بازدید</span>
                        </div>
                    </div>
                </a>
                <div class="feat-side">
                    @foreach($vitHeroSide as $vitMini)
                        <a href="{{ route('front.articles.show', ['slug' => $vitMini->slug]) }}" class="feat-mini" @if(! $vitMini->image) style="background:var(--grad-deep)" @endif>
                            @if($vitMini->image)
                                <img src="{{ asset($vitMini->image) }}" alt="{{ $vitMini->title }}" loading="lazy" decoding="async">
                            @endif
                            <span class="shade"></span>
                            <div class="ft">{{ $vitMini->title }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

@if($vitTickerPosts->isNotEmpty())
    {{-- B-02 : news ticker — پرخواننده‌ترین مقالات واقعی (دوبار تکرار برای حلقهٔ مارکی) --}}
    <section class="sec reveal">
        <div class="wrap">
            <div class="ticker">
                <div class="tlabel"><svg class="ic ic14"><use href="#i-zap"/></svg> داغ‌ترین‌ها</div>
                <div class="marquee-wrap grow">
                    <div class="marquee-track">
                        @foreach([0, 1] as $vitTickerPass)
                            @foreach($vitTickerPosts as $vitTick)
                                <a href="{{ route('front.articles.show', ['slug' => $vitTick->slug]) }}">{{ $vitTick->title }}</a>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- B-03 : category chips — دسته‌های واقعی با شمارش --}}
@if($vitBlogCats->isNotEmpty())
    <section class="sec reveal">
        <div class="wrap">
            <div class="blogchips">
                <a class="chip {{ $vitActiveCat ? '' : 'on' }}" href="{{ route('front.blog.index') }}">
                    همه مقالات <span class="ccnt">{{ vitrin_fa_num($vitTotalPosts) }}</span>
                </a>
                @foreach($vitBlogCats as $vitChipCat)
                    <a class="chip {{ $vitActiveCat?->id === $vitChipCat->id ? 'on' : '' }}"
                       href="{{ route('front.blog.index', ['cat' => $vitChipCat->slug]) }}">
                        {{ $vitChipCat->title }} <span class="ccnt">{{ vitrin_fa_num($vitChipCat->post_count) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- cat-layout : سایدبار + ستون فهرست --}}
<section class="sec reveal">
    <div class="wrap">
        <div class="cat-layout">

            {{-- ================= سایدبار ================= --}}
            <aside class="col g16">

                {{-- B-18 : sidebar search — فرم واقعی جستجوی مجله --}}
                <div class="swidget">
                    <div class="stitle"><svg class="ic ic16 red"><use href="#i-search"/></svg> جستجو در مجله</div>
                    <form method="get" action="{{ route('front.blog.search') }}" role="search" class="pos-rel"
                          onsubmit="var q=this.querySelector('[name=q]'); var s=this.querySelector('[name=search]'); if(s){s.value=q.value;}">
                        <input class="inp" style="padding-inline-start:42px" type="text" name="q"
                               value="{{ request('q') }}" placeholder="مثلاً: خرید گوشی اقساطی" aria-label="جستجوی مقالات">
                        {{-- سازگاری با کنترلرهای جستجوی تم (پارامتر قدیمی search) --}}
                        <input type="hidden" name="search" value="">
                        <svg class="ic ic18 sub pos-abs" style="top:14px;inset-inline-start:14px"><use href="#i-search"/></svg>
                    </form>
                </div>

                {{-- B-19 : sidebar categories — دسته‌ها با شمارش (لینک به آرشیو مقالات؛ رفتار قدیمی) --}}
                @if($vitBlogCats->isNotEmpty())
                    <div class="swidget">
                        <div class="stitle"><svg class="ic ic16 red"><use href="#i-grid"/></svg> دسته‌های مجله</div>
                        <a class="fitem" href="{{ route('front.articles.index') }}">
                            <svg class="ic ic14 red"><use href="#i-news"/></svg> همه مقالات
                            <span class="cnt">{{ vitrin_fa_num($vitTotalPosts) }}</span>
                        </a>
                        @foreach($vitBlogCats as $vitSideCat)
                            @php $vitCatIcon = $vitCatIcons[$loop->index % count($vitCatIcons)]; @endphp
                            <a class="fitem" href="{{ route('front.articles.index', ['cat' => $vitSideCat->slug]) }}">
                                <svg class="ic ic14 {{ $vitCatIcon[0] }}"><use href="#i-{{ $vitCatIcon[1] }}"/></svg>
                                {{ $vitSideCat->title }}
                                <span class="cnt">{{ vitrin_fa_num($vitSideCat->post_count) }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- B-07 : trending week — پرخواننده‌های واقعی --}}
                @if($vitTrending->isNotEmpty())
                    <div class="swidget">
                        <div class="stitle"><svg class="ic ic16 red"><use href="#i-trend"/></svg> پرخواننده‌های هفته</div>
                        @foreach($vitTrending as $vitTrendPost)
                            <a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitTrendPost->slug]) }}">
                                <span class="tnum">{{ vitrin_fa_num($loop->iteration) }}</span>
                                <span>
                                    <span class="tt">{{ $vitTrendPost->title }}</span>
                                    <span class="tm">
                                        <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ $vitViews($vitTrendPost->view) }}</span>
                                        <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitReadingMin($vitTrendPost)) }} دقیقه</span>
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- B-15 : tags cloud — تگ‌های واقعی با روت فیلتر مقالات --}}
                @if($vitHotTags->isNotEmpty())
                    <div class="swidget">
                        <div class="stitle"><svg class="ic ic16 violet"><use href="#i-tag"/></svg> برچسب‌های داغ</div>
                        <div class="tagcloud">
                            @foreach($vitHotTags as $vitHotTag)
                                <a class="tg {{ $loop->iteration <= 2 ? 'big' : '' }}"
                                   href="{{ route('front.articles.index', ['tag' => $vitHotTag->slug]) }}">{{ $vitHotTag->name }}</a>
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
                    <div class="fs11 sub mb10">تازه‌ترین نقد و بررسی‌ها و راهنماهای خرید، هفته‌ای یک ایمیل.</div>
                    @include('front::partials.vitrin-newsletter')
                </div>

            </aside>

            {{-- ================= ستون فهرست ================= --}}
            <div class="col g16">

                {{-- B-23 : sortbar — همان مرتب‌سازی قدیمی (با پارامتر sort) --}}
                <div class="sortbar">
                    <span class="sl">مرتب‌سازی:</span>
                    <button type="button" class="sopt {{ $vitSort === 'latest' ? 'on' : '' }}" data-sort="latest">جدیدترین</button>
                    <button type="button" class="sopt {{ $vitSort === 'most_viewed' ? 'on' : '' }}" data-sort="most_viewed">پربازدید</button>
                    <button type="button" class="sopt {{ $vitSort === 'most_popular' ? 'on' : '' }}" data-sort="most_popular">محبوب‌ترین</button>
                    <button type="button" class="sopt {{ $vitSort === 'most_commented' ? 'on' : '' }}" data-sort="most_commented">پربحث‌ترین</button>
                    <button type="button" class="sopt {{ $vitSort === 'editor_pick' ? 'on' : '' }}" data-sort="editor_pick">انتخاب سردبیر</button>
                    <div class="viewtoggle ms-auto">
                        <button type="button" class="on" aria-label="نمایش شبکه‌ای"><svg class="ic ic16"><use href="#i-grid"/></svg></button>
                        <button type="button" aria-label="نمایش لیستی"><svg class="ic ic16"><use href="#i-list"/></svg></button>
                    </div>
                    <span class="fs11 sub fw7">{{ vitrin_fa_num($vitPosts->total()) }} مقاله</span>
                </div>

                {{-- B-04 : latest grid — گرید کارت‌های مقاله --}}
                <div>
                    <div class="sec-head">
                        <div class="row g10">
                            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                            <div>
                                <h2 class="sec-title">{{ $vitActiveCat ? $vitActiveCat->title : 'تازه‌ترین مقالات' }}</h2>
                                <div class="sec-sub">{{ $vitActiveCat ? 'مقالات این دسته از مجله' : 'آخرین مطالب منتشرشده در مجله' }}</div>
                            </div>
                        </div>
                        <a class="sec-more" href="{{ route('front.articles.index') }}">آرشیو مقالات <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                    </div>

                    @if($vitPosts->isNotEmpty())
                        <div class="grid gc3">
                            @foreach($vitPosts as $post)
                                @include('front::partials.blog-card', ['post' => $post])
                            @endforeach
                        </div>
                    @else
                        <div class="card p24 tc">
                            <svg class="ic ic28 sub"><use href="#i-news"/></svg>
                            <div class="fs13 fw8 mt8">مقاله‌ای برای نمایش وجود ندارد.</div>
                            <div class="fs11 sub mt4">به‌زودی مطالب تازه در مجله منتشر می‌شود.</div>
                        </div>
                    @endif
                </div>

                {{-- صفحه‌بندی قالب ویترین --}}
                @include('front::partials.vitrin-pagination', ['paginator' => $vitPosts])

            </div>

        </div>
    </div>
</section>

{{-- W-18 : newsletter — ویجت خبرنامهٔ قالب + کامپوننت لایووایر تم --}}
<section class="sec reveal">
    <div class="wrap">
        <div class="newsletter">
            <div>
                <div class="ntitle">از تخفیف‌ها جا نمان!</div>
                <div class="ndesc">عضو خبرنامهٔ {{ option('info_site_title', 'اوپاشاپ') }} شو؛ اولین نفری باش که از حراج‌ها، کدهای تخفیف و تازه‌های مجله باخبر می‌شوی.</div>
                <div class="row g8 mt16">
                    <span class="chip chip-sm" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff"><svg class="ic ic14"><use href="#i-gift"/></svg> هدیه‌ها</span>
                    <span class="chip chip-sm" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff"><svg class="ic ic14"><use href="#i-tag"/></svg> کد تخفیف</span>
                    <span class="chip chip-sm" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff"><svg class="ic ic14"><use href="#i-percent"/></svg> حراج فصل</span>
                </div>
            </div>
            <div class="nform">
                @include('front::partials.vitrin-newsletter')
            </div>
        </div>
    </div>
</section>

@push('scripts')
    {{-- مرتب‌سازی: همان مقادیر قدیمی sort — ناوبری با حفظ بقیهٔ پارامترها (cat و…) --}}
    <script>
        document.querySelectorAll('.sortbar .sopt[data-sort]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var url = new URL(window.location.href);
                if (btn.dataset.sort === 'latest') { url.searchParams.delete('sort'); }
                else { url.searchParams.set('sort', btn.dataset.sort); }
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });
        });
    </script>
@endpush
@endsection
