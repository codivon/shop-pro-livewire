@extends('front::layouts.master', ['title' => $post->meta_title ?: $post->title])

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:image" content="{{ asset($post->image) }}">
    <meta property="og:description" content="{{ $post->meta_description ?? $post->short_description }}">
    <meta name="description" content="{{ $post->meta_description ?? $post->short_description }}">
    <meta name="twitter:description" content="{{ $post->meta_description ?? $post->short_description }}">
    <meta name="twitter:image" content="{{ asset($post->image) }}">
    <link rel="canonical" href="{{ route('front.articles.show', $post) }}">
@endpush

@section('content')
@php
    /* ============================================================
       تک‌صفحهٔ مقاله — زبان طراحی NEXSU (article.html / article-2.html)
       ------------------------------------------------------------
       • چیدمان دوستونی nx-art-layout: ستون اصلی (راست) + سایدبار چپ با
         ابزارک‌های واقعی مجله (B-18/B-19/B-16/B-15) از طریق nexus_widget_stub
       • سربرگ مقاله + فهرست مطالب چسبان (nx-side-card sticky) — شناسهٔ
         تیترها از محتوای مقاله استخراج و تزریق می‌شود (بدون تغییر متن)
       • بدنهٔ تایپوگرافی nxb-prose (استایل prose در extra-blogs.css)
       • منطق قدیمی حفظ شده: زمان مطالعه، ویدیو/پادکست، لایک مقاله
         (front.articles.like)، منبع، هشتگ‌ها، نویسنده، مقالات مرتبط، نظرات
       ============================================================ */
    $readingTime = ceil(str_word_count(strip_tags($post->body ?: $post->content)) / 200);
    $isVideo = $post->post_type == 'video' && $post->video_url;
    $isPodcast = $post->post_type == 'podcast' && $post->podcast_url;
    $isMedia = $isVideo || $isPodcast;
    $mediaUrl = $isVideo ? $post->video_url : ($isPodcast ? $post->podcast_url : null);

    $vitFirstCat = $post->categories->first();

    $vitViews = function ($n): string {
        $n = (int) $n;
        $s = $n >= 1000000 ? number_format($n / 1000000, 1, '.', '') . 'M'
            : ($n >= 1000 ? number_format($n / 1000, 1, '.', '') . 'K' : (string) $n);
        return nexus_fa_num(str_replace('.', '٫', $s));
    };

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAuthorColor = $vitPalette[($post->admin->id ?? $post->id ?? 0) % count($vitPalette)];

    /* شبکه‌های اجتماعی نویسنده — فقط آیکون‌های مجاز قالب؛ بقیه با آیکون external */
    $vitSocialIcons = ['instagram' => 'instagram', 'telegram' => 'send', 'whatsapp' => 'message'];

    /* اشتراک‌گذاری واقعی — همان لینک‌های قدیمی */
    $vitShareUrl = urlencode(request()->url());

    /* فهرست مطالب — تزریق شناسه به تیترهای h2/h3 محتوا (متن عوض نمی‌شود) */
    $vitBody = (string) ($post->content ?? '');
    $vitToc = [];
    $vitSecIdx = 0;
    $vitBody = preg_replace_callback('/<h([23])((?:[^>]*)?)>(.*?)<\/h\1>/is', function ($vitM) use (&$vitToc, &$vitSecIdx) {
        $vitSecIdx++;
        $vitId = 'sec-' . $vitSecIdx;
        $vitAttrs = $vitM[2];
        if (preg_match('/\sid\s*=\s*([\'"]).*?\1/', $vitAttrs)) {
            $vitAttrs = preg_replace('/\sid\s*=\s*([\'"]).*?\1/', ' id="' . $vitId . '"', $vitAttrs);
        } else {
            $vitAttrs = rtrim($vitAttrs) . ' id="' . $vitId . '"';
        }
        $vitT = trim(strip_tags($vitM[3]));
        if ($vitT !== '') {
            $vitToc[] = ['id' => $vitId, 't' => $vitT, 'lvl' => (int) $vitM[1]];
        }
        return '<h' . $vitM[1] . $vitAttrs . '>' . $vitM[3] . '</h' . $vitM[1] . '>';
    }, $vitBody);

    /* فاز ۲۶۹ — ابزارک‌های سایدبار چپ (بدون بنر حذف‌شده b20)
       فاز ۲۸۸ — ترتیب جدید درخواست کاربر + حذف «مجله را دنبال کنید» (b21):
       ۱) جستجو در مجله (b18)  ۲) دسته‌های مجله (b19)
       ۳) تازه‌ترین مقالات (ساخت سفارشی)  ۴) پربحث‌ترین‌ها (ساخت سفارشی)
       ۵) خبرنامه مجله (b16)   ۶) برچسب‌های داغ (b15 در حالت سایدبار) */
    $vitSideWidgets = [
        'b18-sidebar-search',
        'b19-sidebar-categories',
    ];

    $vitSideWidgetsBottom = [
        'b16-newsletter-mini',
    ];

    /* فاز ۲۶۹ — پربحث‌ترین‌ها + آخرین مقالات با تصویر (ساخت سفارشی برای سایدبار تک‌مقاله)
       اصلاح: HAVING روی alias در SQLite «non-aggregate» خطا می‌دهد — فیلتر با
       whereHas روی رابطه (هم‌معنا و سازگار با همهٔ درایورها). */
    $vitShowMostCommented = \App\Models\Post::query()
        ->published()
        ->whereHas('acceptedComments', fn ($q) => $q->where('status', 'accepted'))
        ->withCount(['acceptedComments' => fn ($q) => $q->where('status', 'accepted')])
        ->orderByDesc('accepted_comments_count')
        ->limit(5)
        ->get();

    $vitShowLatest = \App\Models\Post::query()
        ->published()
        ->where('id', '!=', $post->id)
        ->latest()
        ->limit(5)
        ->get();

    /* فاز ۱۳ — «پرطرفدارترین مطالب» سایدبار (پربازدیدترین مقالات منتشرشده)
       مطابق تصویر مرجع کاربر؛ کارت هم‌سبک «تازه‌ترین مقالات» با شمارندهٔ بازدید */
    $vitShowPopular = \App\Models\Post::query()
        ->published()
        ->where('id', '!=', $post->id)
        ->orderByDesc('view')
        ->limit(5)
        ->get();
@endphp

{{-- نوار پیشرفت مطالعه (article-2.html قالب — nx-progress) --}}
<div class="nx-progress" id="nx-read-progress" aria-hidden="true"></div>

{{-- مسیر راهنما — همان مسیر قدیمی (مجله / دسته / عنوان) --}}
@php
    $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => route('front.articles.index')]];
    if ($vitFirstCat) {
        $vitCrumbs[] = ['t' => $vitFirstCat->title, 'u' => route('front.articles.index', ['cat' => $vitFirstCat->slug])];
    }
    $vitCrumbs[] = ['t' => $post->title, 'u' => null];
@endphp
@include('front::partials.nexus-breadcrumbs')

<div class="nx-container">
    <div class="nx-art-layout">

        {{-- ========================================================
             ستون اصلی مقاله (راست در RTL)
             ======================================================== --}}
        <div class="nx-blog-main">

            {{-- ================= سربرگ مقاله ================= --}}
            <header class="nxb-arthead">
                <div class="flex aic g8" style="flex-wrap:wrap">
                    @if($vitFirstCat)
                        <a class="nx-chip is-on" href="{{ route('front.articles.index', ['cat' => $vitFirstCat->slug]) }}">{{ $vitFirstCat->title }}</a>
                    @endif
                    @if($post->is_editor_pick)
                        <span class="nx-badge nx-badge--amber" style="width:max-content"><svg width="12" height="12"><use href="#i-award"/></svg> انتخاب سردبیر</span>
                    @endif
                    <span class="nx-badge nx-badge--line" style="width:max-content"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num($readingTime) }} دقیقه مطالعه</span>
                </div>
                <h1>{{ $post->title }}</h1>
                @if($post->short_description)
                    <p class="nxb-artex">{{ $post->short_description }}</p>
                @endif
                <div class="nxb-artmeta">
                    @if($post->admin)
                        <a class="m" href="{{ route('front.articles.index', ['profile' => $post->admin->username]) }}">
                            <span class="nxb-av nxb-av--sm" style="background:{{ $vitAuthorColor }}">{{ mb_substr($post->admin->full_name ?? 'ن', 0, 1) }}</span>
                            {{ $post->admin->full_name ?? 'ناشناس' }}
                        </a>
                    @endif
                    <span class="m"><svg width="14" height="14"><use href="#i-clock"/></svg> {{ jdate($post->created_at)->format('d F Y') }}</span>
                    <span class="m"><svg width="14" height="14"><use href="#i-eye"/></svg> {{ $vitViews($post->view) }} بازدید</span>
                    <a class="m" href="#comments"><svg width="14" height="14"><use href="#i-chat"/></svg> {{ nexus_fa_num($post->acceptedComments()->count()) }} دیدگاه</a>
                </div>
            </header>

            {{-- ================= تصویر شاخص / پخش ویدیو ================= --}}
            @if($isMedia)
                <figure style="margin:0">
                    <video controls preload="metadata"
                           style="width:100%;max-height:460px;display:block;border-radius:24px;border:1px solid var(--line-2);background:var(--bg-2)"
                           poster="{{ $post->image ? nexus_img($post->image, 1200, 1200) : theme_asset('img/logo.png') }}">
                        <source src="{{ asset($mediaUrl) }}" type="video/mp4">
                        مرورگر شما از ویدیو پشتیبانی نمی‌کند.
                    </video>
                </figure>
            @elseif($post->image)
                <div class="nx-article-cover">
                    <img src="{{ nexus_img($post->image, 1200, 1200) }}" alt="{{ $post->title }}" loading="eager" decoding="async">
                </div>
            @endif

            {{-- ================= اشتراک‌گذاری واقعی (لینک‌های قدیمی) ================= --}}
            <div class="nxb-sharerow">
                <span class="l">اشتراک‌گذاری:</span>
                <a class="nxb-sharebtn" href="https://telegram.me/share/url?url={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="تلگرام"><svg width="16" height="16"><use href="#i-send"/></svg></a>
                <a class="nxb-sharebtn" href="https://wa.me/?text={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="واتساپ"><svg width="16" height="16"><use href="#i-message"/></svg></a>
                <a class="nxb-sharebtn" href="https://www.facebook.com/sharer/sharer.php?u={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="فیسبوک"><svg width="16" height="16"><use href="#i-external"/></svg></a>
                <a class="nxb-sharebtn" href="https://twitter.com/intent/tweet?text={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="توییتر"><svg width="16" height="16"><use href="#i-external"/></svg></a>
                <button type="button" class="nxb-sharebtn" aria-label="کپی لینک" data-url="{{ request()->url() }}" data-copy-link><svg width="16" height="16"><use href="#i-external"/></svg></button>
                <button type="button" class="nxb-sharebtn" aria-label="چاپ مقاله" onclick="window.print()"><svg width="16" height="16"><use href="#i-print"/></svg></button>
            </div>

            {{-- ================= بدنهٔ مقاله (تایپوگرافی prose) ================= --}}
            <article class="nxb-prose">
                {!! $vitBody !!}
            </article>

            {{-- منبع — منطق قدیمی --}}
            @if($post->source)
                <div class="nxb-side-note" style="display:flex;align-items:center;gap:6px;margin:0">
                    <svg width="14" height="14"><use href="#i-external"/></svg> منبع: {{ $post->source }}
                </div>
            @endif

            {{-- ================= رأی مفید بودن — همان لایک قدیمی مقاله ================= --}}
            <div class="nxb-votebox">
                <div>
                    <div class="rq">این مقاله به شما کمک کرد؟</div>
                    <div class="rh">{{ nexus_fa_num($post->likes_count ?? 0) }} نفر به این مقاله رأی مثبت داده‌اند</div>
                </div>
                <div class="flex">
                    <button type="button" class="nxb-votebtn like-button {{ ($isLiked ?? false) ? 'on' : '' }}"
                            data-action="{{ route('front.articles.like') }}" data-post-id="{{ $post->id }}">
                        <svg width="16" height="16" class="{{ ($isLiked ?? false) ? 'liked' : '' }}"><use href="#i-check"/></svg>
                        بله، مفید بود
                        <span class="likes-count">{{ nexus_fa_num($post->likes_count ?? 0) }}</span>
                    </button>
                </div>
            </div>

            {{-- ================= برچسب‌ها — همان هشتگ‌های قدیمی ================= --}}
            {{-- Post مدل تگ ندارد؛ از جدول taggables (همان الگوی Get_All_Tags در helpers) --}}
            @php
                $vitTagIds = \DB::table('taggables')
                    ->where('taggable_type', \App\Models\Post::class)
                    ->where('taggable_id', $post->id)
                    ->pluck('tag_id')->all();
                $vitTags = $vitTagIds ? \App\Models\Tag::whereIn('id', $vitTagIds)->get() : collect();
            @endphp
            @if($vitTags->isNotEmpty())
                <div class="nxb-tagrow">
                    <span class="tagl"><svg width="14" height="14"><use href="#i-tag"/></svg> برچسب‌ها:</span>
                    <div class="tags">
                        @foreach($vitTags as $tag)
                            <a class="nx-chip nxb-chip-sm" href="{{ route('front.articles.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ================= کارت نویسنده ================= --}}
            @if($post->admin)
                <div class="nxb-authorbox">
                    <span class="nxb-av nxb-av--lg" style="background:{{ $vitAuthorColor }}">{{ mb_substr($post->admin->full_name ?? 'ن', 0, 1) }}</span>
                    <div style="flex:1;min-width:0">
                        <div class="flex aic g8" style="flex-wrap:wrap">
                            <span style="font-size:14px;font-weight:900;color:var(--text)"><a href="{{ route('front.articles.index', ['profile' => $post->admin->username]) }}">{{ $post->admin->full_name ?? 'ناشناس' }}</a></span>
                            <span class="nx-badge nx-badge--magenta" style="width:max-content"><svg width="12" height="12"><use href="#i-check"/></svg> مدیریت</span>
                        </div>
                        <p class="bio">{{ $post->admin->bio ?? 'توضیحاتی برای نویسنده ثبت نشده است.' }}</p>
                        <div class="stats">
                            <span class="m"><svg width="14" height="14"><use href="#i-news"/></svg> {{ nexus_fa_num($post->admin->published_posts_count) }} مقاله</span>
                            <span class="m"><svg width="14" height="14"><use href="#i-clock"/></svg> عضویت: {{ jdate($post->admin->created_at)->format('d F Y') }}</span>
                            <span class="m socials">
                                @foreach(['instagram', 'whatsapp', 'telegram', 'twitter', 'facebook', 'rubika', 'eitaa', 'bale'] as $vitPlatform)
                                    @php $vitSocialLink = $post->admin->getSocialLink($vitPlatform); @endphp
                                    @if($vitSocialLink)
                                        <a href="{{ $vitSocialLink }}"
                                           title="{{ $vitPlatform }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $vitPlatform }}">
                                            <svg width="14" height="14"><use href="#i-{{ $vitSocialIcons[$vitPlatform] ?? 'external' }}"/></svg>
                                        </a>
                                    @endif
                                @endforeach
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ================= مقالات مرتبط — گرید کارت‌های مقاله ================= --}}
            @if(($relatedPosts ?? collect())->isNotEmpty())
                <section aria-label="مقالات مرتبط">
                    <div class="nx-sec-head">
                        <div>
                            <span class="nx-sec-tag">RELATED</span>
                            <h2 class="nx-sec-title">مقالات مرتبط</h2>
                            <p class="nx-sec-sub">بیشتر بخوانید از مجله {{ option('info_site_title', 'اوپاشاپ') }}</p>
                        </div>
                        <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.articles.index') }}">همه مقالات <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
                    </div>
                    <div class="nxb-grid nxb-grid-3">
                        @foreach($relatedPosts->take(6) as $relatedPost)
                            @include('front::partials.blog-card', ['post' => $relatedPost])
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- ================= نظرات کاربران ================= --}}
            @include('front::articles.partials.comments', ['post' => $post])
        </div>

        {{-- ========================================================
             سایدبار چپ — ابزارک‌های واقعی مجله با شیء سبک + فهرست مطالب چسبان
             ======================================================== --}}
        <aside class="nx-art-side" aria-label="ابزارک‌های کناری مجله">
            {{-- فهرست مطالب چسبان — nx-side-card sticky (فقط وقتی تیتر وجود دارد) --}}
            @if(count($vitToc) > 1)
                <div class="nx-side-card" style="position:sticky;top:calc(var(--header-h, 88px) + 16px)">
                    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-menu"/></svg> فهرست مطالب</div>
                    <div class="nxb-toc-list">
                        @foreach($vitToc as $vitTocItem)
                            <a href="#{{ $vitTocItem['id'] }}" class="{{ $vitTocItem['lvl'] === 3 ? 'nxb-toc-sub' : '' }}">{{ $vitTocItem['t'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ابزارک‌های بالای سایدبار (جستجو / دسته‌های مجله) --}}
            @foreach($vitSideWidgets as $vitSwKey)
                @if(view()->exists('front::blogs.widgets.' . $vitSwKey))
                    @php $vitSwWidget = nexus_widget_stub($vitSwKey); @endphp
                    @unless($vitSwWidget->disabled())
                        @include('front::blogs.widgets.' . $vitSwKey, ['widget' => $vitSwWidget])
                    @endunless
                @endif
            @endforeach

            {{-- فاز ۲۸۸ — آخرین مقالات با تصویر (لیست مدرن) — پیش از پربحث‌ترین‌ها طبق ترتیب درخواست کاربر --}}
            @if($vitShowLatest->isNotEmpty())
                <div class="nx-side-card">
                    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-news"/></svg> تازه‌ترین مقالات</div>
                    @foreach($vitShowLatest as $vitLP)
                        <a class="nxb-minipost" href="{{ route('front.articles.show', ['slug' => $vitLP->slug]) }}">
                            <img src="{{ $vitLP->image ? nexus_img($vitLP->image, 320, 320) : theme_asset('img/blog-2.jpg') }}"
                                 alt="{{ $vitLP->title }}" loading="lazy">
                            <span>
                                <span class="t">{{ $vitLP->title }}</span>
                                <span class="m">{{ jdate($vitLP->created_at)->format('d F Y') }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- فاز ۱۳ — پرطرفدارترین مطالب (پربازدیدترین) — طبق تصویر مرجع --}}
            @if($vitShowPopular->isNotEmpty())
                <div class="nx-side-card">
                    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-flame"/></svg> پرطرفدارترین مطالب</div>
                    @foreach($vitShowPopular as $vitPP)
                        <a class="nxb-minipost" href="{{ route('front.articles.show', ['slug' => $vitPP->slug]) }}">
                            <img src="{{ $vitPP->image ? nexus_img($vitPP->image, 320, 320) : theme_asset('img/blog-2.jpg') }}"
                                 alt="{{ $vitPP->title }}" loading="lazy">
                            <span>
                                <span class="t">{{ $vitPP->title }}</span>
                                <span class="m"><svg width="12" height="12" style="vertical-align:-2px"><use href="#i-eye"/></svg> {{ $vitViews($vitPP->view) }} بازدید</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- فاز ۲۶۹ — پربحث‌ترین‌ها (لیست مدرن با شماره) --}}
            @if($vitShowMostCommented->isNotEmpty())
                <div class="nx-side-card">
                    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-chat"/></svg> پربحث‌ترین‌ها</div>
                    @foreach($vitShowMostCommented as $vitMC)
                        <a class="nxb-poprow" href="{{ route('front.articles.show', ['slug' => $vitMC->slug]) }}">
                            <span class="nxb-pop-n">{{ nexus_fa_num($loop->iteration) }}</span>
                            <span class="nxb-pop-body">
                                <span class="nxb-pop-t">{{ $vitMC->title }}</span>
                                <span class="nxb-pop-m">
                                    <span><svg width="12" height="12"><use href="#i-chat"/></svg> {{ nexus_fa_num($vitMC->accepted_comments_count) }} نظر</span>
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- ابزارک‌های پایین سایدبار (خبرنامه مجله) --}}
            @foreach($vitSideWidgetsBottom as $vitSwKey)
                @if(view()->exists('front::blogs.widgets.' . $vitSwKey))
                    @php $vitSwWidget = nexus_widget_stub($vitSwKey); @endphp
                    @unless($vitSwWidget->disabled())
                        @include('front::blogs.widgets.' . $vitSwKey, ['widget' => $vitSwWidget])
                    @endunless
                @endif
            @endforeach

            {{-- فاز ۲۸۸ — برچسب‌های داغ (b15 در حالت سایدبار: کارت هم‌اندازهٔ بقیه + عنوان با آیکون) --}}
            @if(view()->exists('front::blogs.widgets.b15-tags-cloud'))
                @php $vitSwWidget = nexus_widget_stub('b15-tags-cloud'); @endphp
                @unless($vitSwWidget->disabled())
                    @include('front::blogs.widgets.b15-tags-cloud', ['widget' => $vitSwWidget, 'vitSidebarMode' => true])
                @endunless
            @endif
        </aside>
    </div>
</div>
@endsection

@push('scripts')
    {{-- لایک مقاله (front.articles.like) + کپی لینک — قراردادهای قدیمی حفظ شده
         (.like-button / data-action / data-post-id / .likes-count) --}}
    <script>
        (function () {
            /* ارقام فارسی در کلاینت (هم‌راستا با nexus_fa_num سمت سرور) */
            function vitFaNum(v) {
                return String(v).replace(/[0-9]/g, function (d) {
                    return '۰۱۲۳۴۵۶۷۸۹'[+d];
                });
            }

            var likeBtn = document.querySelector('.like-button[data-action]');
            if (likeBtn) {
                likeBtn.addEventListener('click', function () {
                    fetch(likeBtn.dataset.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ post_id: likeBtn.dataset.postId })
                    }).then(function (r) { return r.json(); }).then(function (res) {
                        if (!res || res.success === false) return;
                        likeBtn.classList.toggle('on', !!res.liked);
                        var ic = likeBtn.querySelector('svg');
                        if (ic) ic.classList.toggle('liked', !!res.liked);
                        var c = likeBtn.querySelector('.likes-count');
                        if (c) c.textContent = vitFaNum(res.likes_count);
                        if (window.nxToast) {
                            window.nxToast(res.liked ? 'رأی شما ثبت شد؛ ممنون از بازخوردتان' : 'رأی شما حذف شد', null);
                        }
                    }).catch(function () { /* بی‌صدا */ });
                });
            }

            var copyBtn = document.querySelector('[data-copy-link]');
            if (copyBtn) {
                copyBtn.addEventListener('click', function () {
                    var url = copyBtn.dataset.url || window.location.href;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(url).then(function () {
                            if (window.nxToast) window.nxToast('لینک مقاله کپی شد', null);
                        });
                    } else if (window.nxToast) {
                        window.nxToast(url, null);
                    }
                });
            }

            /* نوار پیشرفت مطالعه (nx-progress — هم‌رفتار article-2.html قالب) */
            var vitBar = document.getElementById('nx-read-progress');
            if (vitBar) {
                var vitUpd = function () {
                    var vitH = document.documentElement.scrollHeight - window.innerHeight;
                    var vitP = vitH > 0 ? Math.min(100, Math.round(window.scrollY / vitH * 100)) : 0;
                    vitBar.style.width = vitP + '%';
                };
                vitUpd();
                window.addEventListener('scroll', vitUpd, { passive: true });
                window.addEventListener('resize', vitUpd);
            }
        })();
    </script>
@endpush
