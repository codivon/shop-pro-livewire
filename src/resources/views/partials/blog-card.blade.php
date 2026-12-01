{{-- ============================================================
    VITRIN Theme — کارت مقاله (POSTCARD قالب ویترین)
    ------------------------------------------------------------
    بازنویسی کامل با مارک‌آپ قالب (blog.html / article-2.html —
    docs WIDGETS §3.3). کلاس‌ها دقیقاً همان کلاس‌های کارت مقالهٔ
    مجلهٔ تبدیل‌شده (blogs/index.blade.php) است تا همه‌جا یکدست بماند.
    استفاده‌کنندگان: گرید مجله (blogs/index)، آرشیو مقالات
    (articles/partials/articles-list)، دستهٔ مقالات (articles/category)
    و مقالات مرتبط تک‌صفحهٔ مقاله (articles/show).
    استفاده: @include('front::partials.blog-card', ['post' => $post])
    منطق قدیمی حفظ شده: لینک front.articles.show + slug، فالبک تصویر،
    فالبک دسته، نشان ویدیو/پادکست (post_type)، تاریخ jdate،
    لینک پروفایل نویسنده و lazy نبودن اولین کارت هر گرید.
    ============================================================ --}}
@php
    /* دستهٔ مقاله — همان زنجیرهٔ فالبک قدیمی (category تک‌رابطه‌ای → اولین categories)
       + فالبک متنی قدیمی «دسته بندی نشده» (فاز ۲۰۶) */
    $vitCardCat        = $post->category->title ?? ($post->categories->first()->title ?? null);

    /* تصویر — asset() با فالبک قدیمی (تصویر جایگزین قالب) */
    $vitCardImage      = $post->image ? asset($post->image) : theme_asset('img/blog/hero1.jpg');

    /* تاریخ — همان فرمت jdate قدیمی (d F Y) */
    $vitCardDate       = jdate($post->created_at)->format('d F Y');

    /* نویسنده — $post->author (اکسسور) با فالبک به رابطهٔ admin؛
       لینک پروفایل همان لینک قدیمی آرشیو نویسنده (articles.index?profile=) */
    $vitCardAuthor     = $post->author ?? $post->admin;
    $vitCardAuthorName = $vitCardAuthor->full_name ?? ($vitCardAuthor->name ?? null);
    $vitCardAuthorUrl  = ($vitCardAuthor && ($vitCardAuthor->username ?? null))
        ? route('front.articles.index', ['profile' => $vitCardAuthor->username])
        : null;

    /* خلاصهٔ دو خطی — زنجیرهٔ فیلدهای قدیمی */
    $vitCardDesc       = trim(strip_tags((string) ($post->description ?? $post->short_description ?? $post->summary ?? '')));

    /* بازدید با فرمت فشردهٔ قالب (۴۸٫۲k) — ارقام فارسی */
    $vitCardViews      = (int) ($post->view ?? 0);
    $vitCardViewTxt    = $vitCardViews >= 1000000
        ? rtrim(rtrim(number_format($vitCardViews / 1000000, 1, '.', ''), '0'), '.') . 'M'
        : ($vitCardViews >= 1000
            ? rtrim(rtrim(number_format($vitCardViews / 1000, 1, '.', ''), '0'), '.') . 'K'
            : (string) $vitCardViews);
    $vitCardViewTxt    = vitrin_fa_num(str_replace('.', '٫', $vitCardViewTxt));

    /* زمان مطالعه — همان فرمول قدیمی (۲۰۰ واژه در دقیقه) */
    $vitCardReadMin    = max(1, (int) ceil(str_word_count(strip_tags((string) (($post->body ?: $post->content) ?? ''))) / 200));

    /* رنگ آواتار نویسنده — چرخش پالت قالب بر اساس شناسهٔ مقاله (هم‌راستا با blogs/index) */
    $vitPalette        = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvatarColor    = $vitPalette[($post->id ?? 0) % count($vitPalette)];

    /* اولین کارتِ هر گرید lazy نمی‌شود (رفتار قدیمی) */
    $vitShowLazy       = !($loop ?? null) || ! $loop->first;

    /* toggles ابزارک‌های مجله — پیش‌فرض همه روشن؛ ویجت‌ها با گزینهٔ خودشان می‌فرستند */
    $vitOptCat     = $showCat ?? true;
    $vitOptAuthor  = $showAuthor ?? true;
    $vitOptViews   = $showViews ?? true;
    $vitOptReading = $showReading ?? true;
    $vitOptDesc    = $showExcerpt ?? true;
@endphp
<article class="postcard">
    <a href="{{ route('front.articles.show', ['slug' => $post->slug]) }}" class="pimg" aria-label="{{ $post->title }}">
        <img src="{{ $vitCardImage }}"
             alt="{{ $post->title }}"
             @if($vitShowLazy) loading="lazy" decoding="async" @endif>
        @if($vitOptCat)
            <span class="pcat">{{ $vitCardCat ?? 'دسته بندی نشده' }}</span>
        @endif
        @if($post->post_type === 'video')
            <span class="ptype" title="ویدیو"><svg class="ic ic16"><use href="#i-video"/></svg></span>
        @elseif($post->post_type === 'podcast')
            <span class="ptype" title="پادکست"><svg class="ic ic16"><use href="#i-headphones"/></svg></span>
        @endif
    </a>
    <div class="pbody">
        <a href="{{ route('front.articles.show', ['slug' => $post->slug]) }}" class="ptitle">{{ $post->title }}</a>
        @if($vitOptDesc && $vitCardDesc !== '')
            <p class="pdesc">{{ $vitCardDesc }}</p>
        @endif
        <div class="pfoot">
            <div class="pauthor">
                @if($vitOptAuthor && $vitCardAuthorName)
                    <span class="avatar av-24" style="background:{{ $vitAvatarColor }}">{{ mb_substr($vitCardAuthorName, 0, 1) }}</span>
                    @if($vitCardAuthorUrl)
                        <a class="n" href="{{ $vitCardAuthorUrl }}">{{ $vitCardAuthorName }}</a>
                    @else
                        <span class="n">{{ $vitCardAuthorName }}</span>
                    @endif
                @endif
            </div>
            <div class="pmeta">
                <span class="m"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ $vitCardDate }}</span>
                @if($vitOptReading)
                    <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitCardReadMin) }} دقیقه</span>
                @endif
                @if($vitOptViews)
                    <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ $vitCardViewTxt }}</span>
                @endif
            </div>
        </div>
    </div>
</article>
