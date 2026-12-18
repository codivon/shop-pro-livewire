{{-- ============================================================
     NexusTheme — کارت مقاله (nx-post-card قالب NEXSU — blog.html)
     ------------------------------------------------------------
     استفاده: @include('front::partials.blog-card', ['post' => $post])
     منطق قدیمی حفظ شده: لینک front.articles.show + slug، فالبک تصویر،
     فالبک دسته، نشان ویدیو/پادکست (post_type)، تاریخ jdate،
     لینک پروفایل نویسنده، lazy نبودن اولین کارت هر گرید
     و toggles ابزارک‌های مجله ($showCat/$showAuthor/$showViews/$showReading).
     ============================================================ --}}
@php
    /* دستهٔ مقاله — همان زنجیرهٔ فالبک قدیمی (category تک‌رابطه‌ای → اولین categories)
       + فالبک متنی قدیمی «دسته بندی نشده» */
    $nxCardCat        = $post->category->title ?? ($post->categories->first()->title ?? null);

    /* تصویر — asset() با فالبک (تصویر جایگزین قالب نکسو) */
    $nxCardImage      = $post->image ? asset($post->image) : theme_asset('img/blog-1.jpg');

    /* تاریخ — همان فرمت jdate قدیمی (d F Y) */
    $nxCardDate       = jdate($post->created_at)->format('d F Y');

    /* نویسنده — $post->author (اکسسور) با فالبک به رابطهٔ admin؛
       لینک پروفایل همان لینک قدیمی آرشیو نویسنده (articles.index?profile=) */
    $nxCardAuthor     = $post->author ?? $post->admin;
    $nxCardAuthorName = $nxCardAuthor->full_name ?? ($nxCardAuthor->name ?? null);
    $nxCardAuthorUrl  = ($nxCardAuthor && ($nxCardAuthor->username ?? null))
        ? route('front.articles.index', ['profile' => $nxCardAuthor->username])
        : null;

    /* بازدید با فرمت فشردهٔ قالب (۴۸٫۲k) — ارقام فارسی */
    $nxCardViews      = (int) ($post->view ?? 0);
    $nxCardViewTxt    = $nxCardViews >= 1000000
        ? rtrim(rtrim(number_format($nxCardViews / 1000000, 1, '.', ''), '0'), '.') . 'M'
        : ($nxCardViews >= 1000
            ? rtrim(rtrim(number_format($nxCardViews / 1000, 1, '.', ''), '0'), '.') . 'K'
            : (string) $nxCardViews);
    $nxCardViewTxt    = nexus_fa_num(str_replace('.', '٫', $nxCardViewTxt));

    /* زمان مطالعه — همان فرمول قدیمی (۲۰۰ واژه در دقیقه) */
    $nxCardReadMin    = max(1, (int) ceil(str_word_count(strip_tags((string) ($post->content ?? ''))) / 200));

    /* اولین کارتِ هر گرید lazy نمی‌شود (رفتار قدیمی) */
    $nxShowLazy       = !($loop ?? null) || ! $loop->first;

    /* toggles ابزارک‌های مجله — پیش‌فرض همه روشن؛ ویجت‌ها با گزینهٔ خودشان می‌فرستند */
    $nxOptCat     = $showCat ?? true;
    $nxOptAuthor  = $showAuthor ?? true;
    $nxOptViews   = $showViews ?? true;
    $nxOptReading = $showReading ?? true;

    /* رنگ نشان بر اساس نوع پست */
    $nxCardBadgeColor = match ($post->post_type ?? '') {
        'video'    => 'nx-badge--magenta',
        'podcast'  => 'nx-badge--cyan',
        default    => 'nx-badge--volt',
    };
@endphp

<article class="nx-post-card" data-reveal>
    <div class="nx-post-media">
        <a href="{{ route('front.articles.show', ['slug' => $post->slug ?? $post->id]) }}" aria-label="{{ $post->title }}">
            <img src="{{ $nxCardImage }}" alt="{{ $post->image_alt ?: $post->title }}"
                 @if($nxShowLazy) loading="lazy" decoding="async" @endif>
        </a>
        {{-- فاز ۷ — نشان پخش وسط تصویر برای مقالهٔ ویدیویی + نشان پادکست (هدست) --}}
        @if(($post->post_type ?? '') === 'video')
            <span class="nx-video-play"><svg width="18" height="18"><use href="#i-play"/></svg></span>
        @elseif(($post->post_type ?? '') === 'podcast')
            <span class="nx-video-play nx-podcast-play"><svg width="18" height="18"><use href="#i-headset"/></svg></span>
        @endif
    </div>
    <div class="nx-post-body">
        @if($nxOptCat && $nxCardCat)
            <span class="nx-badge {{ $nxCardBadgeColor }}" style="width:max-content">{{ $nxCardCat }}</span>
        @elseif(($post->post_type ?? '') === 'video')
            <span class="nx-badge nx-badge--magenta" style="width:max-content">ویدیو</span>
        @elseif(($post->post_type ?? '') === 'podcast')
            <span class="nx-badge nx-badge--cyan" style="width:max-content">پادکست</span>
        @endif
        <h3><a href="{{ route('front.articles.show', ['slug' => $post->slug ?? $post->id]) }}">{{ $post->title }}</a></h3>
        {{-- فاز ۱۴ — خلاصهٔ اختیاری مطابق تصویر مرجع کارت‌های «مطالب مرتبط» --}}
        @if(!empty($showExcerpt) && ($post->short_description ?? '') !== '')
            <p class="nx-post-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($post->short_description), 110) }}</p>
        @endif
        <div class="nx-post-meta">
            @if($nxOptReading)
                <span><svg width="13" height="13"><use href="#i-clock"/></svg> {{ nexus_fa_num($nxCardReadMin) }} دقیقه</span>
            @endif
            @if($nxOptViews)
                <span><svg width="13" height="13"><use href="#i-eye"/></svg> {{ $nxCardViewTxt }}</span>
            @endif
            @if($nxOptAuthor && $nxCardAuthorName)
                <span>
                    @if($nxCardAuthorUrl)
                        <a href="{{ $nxCardAuthorUrl }}" style="color:inherit;text-decoration:none">{{ $nxCardAuthorName }}</a>
                    @else
                        {{ $nxCardAuthorName }}
                    @endif
                </span>
            @endif
            <span>{{ nexus_fa_num($nxCardDate) }}</span>
        </div>
    </div>
</article>
