{{-- ============================================================
    VITRIN Theme — ردیف trendrow قالب (استفادهٔ مشترک b17 و b07)
    مارک‌آپ دقیق blog-2.html — trendrow > tnum + tt + tm
    پارامترها: vitPost, vitNum, vitShowTime, vitMeta (comments|views)
    ============================================================ --}}
<a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
    <span class="tnum">{{ vitrin_fa_num($vitNum) }}</span>
    <span><span class="tt">{{ $vitPost->title }}</span>
    <span class="tm">
        @if($vitMeta === 'comments')
            <span class="m"><svg class="ic ic12"><use href="#i-chat"/></svg> {{ vitrin_fa_num($vitPost->accepted_comments_count ?? 0) }} نظر</span>
        @else
            <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num($vitPost->view ?? 0) }}</span>
        @endif
        @if(!empty($vitShowTime))
            @if($vitMeta === 'comments')
                <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitPost->created_at)->ago() }}</span>
            @else
                <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(max(1, ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))) }} دقیقه</span>
            @endif
        @endif
    </span></span>
</a>
