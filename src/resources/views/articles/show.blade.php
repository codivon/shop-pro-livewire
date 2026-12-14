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
       تک‌صفحهٔ مقاله — بازطراحی کامل فاز ۲۴۴
       ------------------------------------------------------------
       • چیدمان دوستونی .article-layout: ستون اصلی (راست) +
         سایدبار چپ با ابزارک‌های واقعی مجله (B-18/B-19/B-07/B-17/B-15/
         B-16/B-20/B-21) از طریق vitrin_widget_stub
       • سربرگ مدرن گرادیانی + نوار پیشرفت مطالعه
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
        return vitrin_fa_num(str_replace('.', '٫', $s));
    };

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAuthorColor = $vitPalette[($post->admin->id ?? $post->id ?? 0) % count($vitPalette)];

    /* شبکه‌های اجتماعی نویسنده — فقط آیکون‌های مجاز قالب؛ بقیه با آیکون external */
    $vitSocialIcons = ['instagram' => 'instagram', 'telegram' => 'send', 'whatsapp' => 'message'];

    /* اشتراک‌گذاری واقعی — همان لینک‌های قدیمی */
    $vitShareUrl = urlencode(request()->url());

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

    /* فاز ۲۶۹ — پربحث‌ترین‌ها + آخرین مقالات با تصویر (ساخت سفارشی برای سایدبار تک‌مقاله) */
    $vitShowMostCommented = \App\Models\Post::query()
        ->published()
        ->withCount(['acceptedComments' => fn ($q) => $q->where('status', 'accepted')])
        ->having('accepted_comments_count', '>', 0)
        ->orderByDesc('accepted_comments_count')
        ->limit(5)
        ->get();

    $vitShowLatest = \App\Models\Post::query()
        ->published()
        ->where('id', '!=', $post->id)
        ->latest()
        ->limit(5)
        ->get();
@endphp

{{-- نوار پیشرفت مطالعه (رفتار در theme.js قالب) --}}
<div class="read-progress"><i></i></div>

<div class="wrap">
    {{-- مسیر راهنما — همان مسیر قدیمی (مجله / دسته / عنوان) --}}
    @php
        $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => route('front.articles.index')]];
        if ($vitFirstCat) {
            $vitCrumbs[] = ['t' => $vitFirstCat->title, 'u' => route('front.articles.index', ['cat' => $vitFirstCat->slug])];
        }
        $vitCrumbs[] = ['t' => $post->title, 'u' => null];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')
</div>

<div class="wrap">
    <div class="article-layout mt20">

        {{-- ========================================================
             ستون اصلی مقاله (راست در RTL)
             ======================================================== --}}
        <div class="col g16">

            {{-- ================= سربرگ مدرن مقاله ================= --}}
            <header class="art-herohead">
                <span class="art-deco" aria-hidden="true"><svg class="ic"><use href="#i-quote"/></svg></span>
                <div class="row g8 wrap-f">
                    @if($vitFirstCat)
                        <a class="chip chip-sm on" href="{{ route('front.articles.index', ['cat' => $vitFirstCat->slug]) }}">{{ $vitFirstCat->title }}</a>
                    @endif
                    @if($post->is_editor_pick)
                        <span class="badge b-gold"><svg class="ic ic12"><use href="#i-award"/></svg> انتخاب سردبیر</span>
                    @endif
                    <span class="badge b-soft-ink"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($readingTime) }} دقیقه مطالعه</span>
                </div>
                <h1>{{ $post->title }}</h1>
                @if($post->short_description)
                    <p class="aexcerpt">{{ $post->short_description }}</p>
                @endif
                <div class="ameta">
                    @if($post->admin)
                        <a class="m" href="{{ route('front.articles.index', ['profile' => $post->admin->username]) }}">
                            <span class="avatar av-24" style="background:{{ $vitAuthorColor }}">{{ mb_substr($post->admin->full_name ?? 'ن', 0, 1) }}</span>
                            {{ $post->admin->full_name ?? 'ناشناس' }}
                        </a>
                    @endif
                    <span class="m"><svg class="ic ic14"><use href="#i-calendar"/></svg> {{ jdate($post->created_at)->format('d F Y') }}</span>
                    <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ $vitViews($post->view) }} بازدید</span>
                    <a class="m" href="#comments"><svg class="ic ic14"><use href="#i-chat"/></svg> {{ vitrin_fa_num($post->acceptedComments()->count()) }} دیدگاه</a>
                </div>
            </header>

            {{-- ================= تصویر شاخص / پخش ویدیو ================= --}}
            @if($isMedia)
                <figure class="ahero art-heromedia">
                    <video controls preload="metadata"
                           style="width:100%;max-height:460px;display:block;background:#000"
                           poster="{{ $post->image ? vitrin_img($post->image, 1200, 1200) : theme_asset('img/logo.png') }}">
                        <source src="{{ asset($mediaUrl) }}" type="video/mp4">
                        مرورگر شما از ویدیو پشتیبانی نمی‌کند.
                    </video>
                </figure>
            @elseif($post->image)
                <figure class="ahero art-heromedia">
                    <img src="{{ vitrin_img($post->image, 1200, 1200) }}" alt="{{ $post->title }}" loading="eager" decoding="async">
                </figure>
            @endif

            {{-- ================= اشتراک‌گذاری واقعی (لینک‌های قدیمی) ================= --}}
            <div class="share-row">
                <span class="sl">اشتراک‌گذاری:</span>
                <a class="sharebtn tg" href="https://telegram.me/share/url?url={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="تلگرام"><svg class="ic ic16"><use href="#i-send"/></svg></a>
                <a class="sharebtn wa" href="https://wa.me/?text={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="واتساپ"><svg class="ic ic16"><use href="#i-message"/></svg></a>
                <a class="sharebtn" href="https://www.facebook.com/sharer/sharer.php?u={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="فیسبوک"><svg class="ic ic16"><use href="#i-external"/></svg></a>
                <a class="sharebtn" href="https://twitter.com/intent/tweet?text={{ $vitShareUrl }}" target="_blank" rel="noopener" aria-label="توییتر"><svg class="ic ic16"><use href="#i-external"/></svg></a>
                <button type="button" class="sharebtn" aria-label="کپی لینک" data-url="{{ request()->url() }}" data-copy-link><svg class="ic ic16"><use href="#i-link"/></svg></button>
                <button type="button" class="sharebtn" aria-label="چاپ مقاله" onclick="window.print()"><svg class="ic ic16"><use href="#i-printer"/></svg></button>
            </div>

            {{-- ================= بدنهٔ مقاله ================= --}}
            <div class="a-body art-bodycard">
                {!! $post->content !!}
            </div>

            {{-- منبع — منطق قدیمی --}}
            @if($post->source)
                <div class="fs11 sub fw7 mt12 row g6">
                    <svg class="ic ic14"><use href="#i-link"/></svg> منبع: {{ $post->source }}
                </div>
            @endif

            {{-- ================= رأی مفید بودن — همان لایک قدیمی مقاله ================= --}}
            <div class="ratingbox">
                <div>
                    <div class="rq">این مقاله به شما کمک کرد؟</div>
                    <div class="rh">{{ vitrin_fa_num($post->likes_count ?? 0) }} نفر به این مقاله رأی مثبت داده‌اند</div>
                </div>
                <div class="votebtns">
                    <button type="button" class="votebtn like-button {{ ($isLiked ?? false) ? 'on' : '' }}"
                            data-action="{{ route('front.articles.like') }}" data-post-id="{{ $post->id }}">
                        <svg class="ic ic16 {{ ($isLiked ?? false) ? 'liked' : '' }}"><use href="#i-thumbup"/></svg>
                        بله، مفید بود
                        <span class="likes-count sub">{{ vitrin_fa_num($post->likes_count ?? 0) }}</span>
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
                <div class="tagrow">
                    <span class="tagl"><svg class="ic ic14"><use href="#i-tag"/></svg> برچسب‌ها:</span>
                    <div class="tagcloud">
                        @foreach($vitTags as $tag)
                            <a class="tg" href="{{ route('front.articles.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ================= کارت نویسنده ================= --}}
            @if($post->admin)
                <div class="authorbox">
                    <span class="avatar av-64" style="background:{{ $vitAuthorColor }}">{{ mb_substr($post->admin->full_name ?? 'ن', 0, 1) }}</span>
                    <div class="grow">
                        <div class="row g8 wrap-f">
                            <span class="fs14 fw9"><a href="{{ route('front.articles.index', ['profile' => $post->admin->username]) }}">{{ $post->admin->full_name ?? 'ناشناس' }}</a></span>
                            <span class="badge b-red"><svg class="ic ic12"><use href="#i-checkc"/></svg> مدیریت</span>
                        </div>
                        <p class="adesc">{{ $post->admin->bio ?? 'توضیحاتی برای نویسنده ثبت نشده است.' }}</p>
                        <div class="astats">
                            <span class="m"><svg class="ic ic14"><use href="#i-news"/></svg> {{ vitrin_fa_num($post->admin->published_posts_count) }} مقاله</span>
                            <span class="m"><svg class="ic ic14"><use href="#i-calendar"/></svg> عضویت: {{ jdate($post->admin->created_at)->format('d F Y') }}</span>
                            <span class="m row g8">
                                @foreach(['instagram', 'whatsapp', 'telegram', 'twitter', 'facebook', 'rubika', 'eitaa', 'bale'] as $vitPlatform)
                                    @php $vitSocialLink = $post->admin->getSocialLink($vitPlatform); @endphp
                                    @if($vitSocialLink)
                                        <a href="{{ $vitSocialLink }}" class="sharebtn" style="width:30px;height:30px"
                                           title="{{ $vitPlatform }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $vitPlatform }}">
                                            <svg class="ic ic14"><use href="#i-{{ $vitSocialIcons[$vitPlatform] ?? 'external' }}"/></svg>
                                        </a>
                                    @endif
                                @endforeach
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ================= مقالات مرتبط — گرید کارت‌های POSTCARD ================= --}}
            @if(($relatedPosts ?? collect())->isNotEmpty())
                <section class="sec reveal">
                    <div class="sec-head">
                        <div class="row g10">
                            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                            <div><h2 class="sec-title">مقالات مرتبط</h2><div class="sec-sub">بیشتر بخوانید از مجله {{ option('info_site_title', 'اوپاشاپ') }}</div></div>
                        </div>
                        <a class="sec-more" href="{{ route('front.articles.index') }}">همه مقالات <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                    </div>
                    <div class="grid gc3">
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
             سایدبار چپ (فاز ۲۴۴) — ابزارک‌های واقعی مجله با شیء سبک
             ======================================================== --}}
        <aside class="article-side col g16" aria-label="ابزارک‌های کناری مجله">
            {{-- ابزارک‌های بالای سایدبار (جستجو / دسته‌های مجله) --}}
            @foreach($vitSideWidgets as $vitSwKey)
                @if(view()->exists('front::blogs.widgets.' . $vitSwKey))
                    @php $vitSwWidget = vitrin_widget_stub($vitSwKey); @endphp
                    @unless($vitSwWidget->disabled())
                        @include('front::blogs.widgets.' . $vitSwKey, ['widget' => $vitSwWidget])
                    @endunless
                @endif
            @endforeach

            {{-- فاز ۲۸۸ — آخرین مقالات با تصویر (لیست مدرن) — پیش از پربحث‌ترین‌ها طبق ترتیب درخواست کاربر --}}
            @if($vitShowLatest->isNotEmpty())
                <div class="swidget">
                    <div class="stitle"><svg class="ic ic16 orange"><use href="#i-news"/></svg> تازه‌ترین مقالات</div>
                    @foreach($vitShowLatest as $vitLP)
                        <a class="miniblog" href="{{ route('front.articles.show', ['slug' => $vitLP->slug]) }}">
                            <img src="{{ $vitLP->image ? vitrin_img($vitLP->image, 320, 320) : theme_asset('img/blog/news.jpg') }}"
                                 alt="{{ $vitLP->title }}" loading="lazy">
                            <span>
                                <span class="mbt">{{ $vitLP->title }}</span>
                                <span class="mbm">{{ jdate($vitLP->created_at)->format('d F Y') }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- فاز ۲۶۹ — پربحث‌ترین‌ها (لیست مدرن با شماره) --}}
            @if($vitShowMostCommented->isNotEmpty())
                <div class="swidget">
                    <div class="stitle"><svg class="ic ic16 teal"><use href="#i-chat"/></svg> پربحث‌ترین‌ها</div>
                    @foreach($vitShowMostCommented as $vitMC)
                        <a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitMC->slug]) }}">
                            <span class="tnum">{{ vitrin_fa_num($loop->iteration) }}</span>
                            <span>
                                <span class="tt">{{ $vitMC->title }}</span>
                                <span class="tm">
                                    <span class="m"><svg class="ic ic12"><use href="#i-chat"/></svg> {{ vitrin_fa_num($vitMC->accepted_comments_count) }} نظر</span>
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- ابزارک‌های پایین سایدبار (خبرنامه مجله) --}}
            @foreach($vitSideWidgetsBottom as $vitSwKey)
                @if(view()->exists('front::blogs.widgets.' . $vitSwKey))
                    @php $vitSwWidget = vitrin_widget_stub($vitSwKey); @endphp
                    @unless($vitSwWidget->disabled())
                        @include('front::blogs.widgets.' . $vitSwKey, ['widget' => $vitSwWidget])
                    @endunless
                @endif
            @endforeach

            {{-- فاز ۲۸۸ — برچسب‌های داغ (b15 در حالت سایدبار: کارت هم‌اندازهٔ بقیه + عنوان با آیکون) --}}
            @if(view()->exists('front::blogs.widgets.b15-tags-cloud'))
                @php $vitSwWidget = vitrin_widget_stub('b15-tags-cloud'); @endphp
                @unless($vitSwWidget->disabled())
                    @include('front::blogs.widgets.b15-tags-cloud', ['widget' => $vitSwWidget, 'vitSidebarMode' => true])
                @endunless
            @endif
        </aside>
    </div>
</div>
@endsection

@push('styles')
    {{-- استایل‌های مختص همین صفحه — سربرگ مدرن تک‌مقاله (فاز ۲۴۴) --}}
    <style>
        /* سربرگ گرادیانی مقاله — جایگزین سربرگ سادهٔ قبلی */
        .art-herohead {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(120% 150% at 100% 0%, rgba(230, 46, 77, .11), transparent 55%),
                linear-gradient(165deg, var(--red-soft), transparent 62%);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 24px 26px 18px;
        }
        .art-herohead .art-deco {
            position: absolute; inset-inline-end: -26px; top: -26px;
            width: 130px; height: 130px; color: var(--red);
            opacity: .07; transform: rotate(-14deg); pointer-events: none;
        }
        .art-herohead h1 {
            position: relative; font-size: 26px; font-weight: 900; line-height: 1.85;
            margin-top: 14px; color: var(--ink);
        }
        .art-herohead .aexcerpt {
            position: relative; font-size: 13.5px; color: var(--sub); line-height: 2.3; margin-top: 10px;
        }
        .art-herohead .ameta {
            position: relative;
            display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
            margin-top: 16px; padding-top: 14px;
            border-top: 1px dashed rgba(230, 46, 77, .28);
            font-size: 11.5px; font-weight: 700; color: var(--sub);
        }
        .art-herohead .ameta .m { display: flex; align-items: center; gap: 6px; }
        .art-herohead .ameta a.m:hover { color: var(--red); }

        /* تصویر شاخص با سایهٔ نرم */
        .art-heromedia {
            border-radius: 24px; overflow: hidden; margin-top: 0;
            box-shadow: 0 14px 34px -22px rgba(23, 10, 30, .45);
            border: 1px solid var(--line);
        }
        .art-heromedia img { width: 100%; max-height: 480px; object-fit: cover; display: block; }

        /* بدنهٔ مقاله داخل کارتِ خوانا (مثل مجله‌های مدرن) */
        .art-bodycard {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 26px;
        }

        /* سایدبار چپ — فاصلهٔ یکسان با ستون اصلی */
        .article-side { min-width: 0; }

        @media (max-width: 1100px) {
            .art-herohead h1 { font-size: 21px; }
            .art-herohead { padding: 18px 16px 14px; }
            .art-bodycard { padding: 16px; }
        }
    </style>
@endpush

@push('scripts')
    {{-- لایک مقاله (front.articles.like) + کپی لینک — قراردادهای قدیمی حفظ شده
         (.like-button / data-action / data-post-id / .likes-count) --}}
    <script>
        (function () {
            /* ارقام فارسی در کلاینت (هم‌راستا با vitrin_fa_num سمت سرور) */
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
                        var ic = likeBtn.querySelector('.ic');
                        if (ic) ic.classList.toggle('liked', !!res.liked);
                        var c = likeBtn.querySelector('.likes-count');
                        if (c) c.textContent = vitFaNum(res.likes_count);
                        if (window.vitrinToast) {
                            window.vitrinToast(res.liked ? 'رأی شما ثبت شد؛ ممنون از بازخوردتان' : 'رأی شما حذف شد', null);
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
                            if (window.vitrinToast) window.vitrinToast('لینک مقاله کپی شد', null);
                        });
                    } else if (window.vitrinToast) {
                        window.vitrinToast(url, null);
                    }
                });
            }
        })();
    </script>
@endpush
