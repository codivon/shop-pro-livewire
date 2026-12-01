{{-- ============================================================
    VITRIN Theme — کارت مقاله (POSTCARD قالب ویترین)
    ------------------------------------------------------------
    بازنویسی کامل با مارک‌آپ قالب (blog.html / docs WIDGETS §3.3).
    مشترک بین: گرید مجله (blogs/index)، آرشیو مقالات (articles/*)
    و مقالات مرتبط تک‌صفحهٔ مقاله.
    استفاده: @include('front::partials.blog-card', ['post' => $post])
    منطق قدیمی حفظ شده: لینک front.articles.show + slug، نشان
    ویدیو/پادکست (post_type)، فالبک دسته/نویسنده/توضیح، ل lazy اولین کارت.
    ============================================================ --}}
@php
    /* دستهٔ مقاله — همان زنجیرهٔ فالبک قدیمی (category تک‌رابطه‌ای → اولین categories) */
    $vitCardCat        = $post->category->title ?? ($post->categories->first()->title ?? null);

    /* نویسنده — $post->author (اکسسور) با فالبک به رابطهٔ admin */
    $vitCardAuthor     = $post->author ?? $post->admin;
    $vitCardAuthorName = $vitCardAuthor->full_name ?? ($vitCardAuthor->name ?? null);

    /* خلاصهٔ دو خطی — زنجیرهٔ فیلدهای قدیمی */
    $vitCardDesc       = trim(strip_tags((string) ($post->description ?? $post->short_description ?? $post->summary ?? '')));

    /* بازدید با فرمت فشردهٔ قالب (۴۸٫۲K) */
    $vitCardViews      = (int) ($post->view ?? 0);
    $vitCardViewTxt    = $vitCardViews >= 1000000
        ? rtrim(rtrim(number_format($vitCardViews / 1000000, 1, '.', ''), '0'), '.') . 'M'
        : ($vitCardViews >= 1000
            ? rtrim(rtrim(number_format($vitCardViews / 1000, 1, '.', ''), '0'), '.') . 'K'
            : (string) $vitCardViews);
    $vitCardViewTxt    = vitrin_fa_num(str_replace('.', '٫', $vitCardViewTxt));

    /* زمان مطالعه — همان فرمول قدیمی (۲۰۰ واژه در دقیقه) */
    $vitCardReadMin    = max(1, (int) ceil(str_word_count(strip_tags((string) (($post->body ?: $post->content) ?? ''))) / 200));

    /* رنگ آواتار نویسنده — چرخش پالت قالب بر اساس شناسهٔ مقاله */
    $vitPalette        = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvatarColor    = $vitPalette[($post->id ?? 0) % count($vitPalette)];

    /* اولین کارتِ هر گرید lazy نمی‌شود (رفتار قدیمی) */
    $vitShowLazy       = !($loop ?? null) || ! $loop->first;
@endphp
<article class="postcard">
    <a href="{{ route('front.articles.show', ['slug' => $post->slug]) }}" class="pimg" aria-label="{{ $post->title }}">
        @if($post->image)
            <img src="{{ asset($post->image) }}"
                 alt="{{ $post->title }}"
                 @if($vitShowLazy) loading="lazy" decoding="async" @endif>
        @endif
        @if($vitCardCat)
            <span class="pcat">{{ $vitCardCat }}</span>
        @endif
        @if($post->post_type === 'video')
            <span class="ptype" title="ویدیو"><svg class="ic ic16"><use href="#i-video"/></svg></span>
        @elseif($post->post_type === 'podcast')
            <span class="ptype" title="پادکست"><svg class="ic ic16"><use href="#i-headphones"/></svg></span>
        @endif
    </a>
    <div class="pbody">
        <a href="{{ route('front.articles.show', ['slug' => $post->slug]) }}" class="ptitle">{{ $post->title }}</a>
        @if($vitCardDesc !== '')
            <p class="pdesc">{{ $vitCardDesc }}</p>
        @endif
        <div class="pfoot">
            <div class="pauthor">
                @if($vitCardAuthorName)
                    <span class="avatar av-24" style="background:{{ $vitAvatarColor }}">{{ mb_substr($vitCardAuthorName, 0, 1) }}</span>
                    <span class="n">{{ $vitCardAuthorName }}</span>
                @endif
            </div>
            <div class="pmeta">
                <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitCardReadMin) }} دقیقه</span>
                <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ $vitCardViewTxt }}</span>
            </div>
        </div>
    </div>
</article>
