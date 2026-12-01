{{-- ============================================================
     فهرست دیدگاه‌ها — پاسخ AJAX مرتب‌سازی «front.products.getComments»
     (getCommentsAjax: $reviews = paginator(20)، $Buyerscomments = 'yes'|null)
     این ویو هم به‌عنوان پاسخ AJAX خوانده می‌شود (buildReviewCard در show.blade.php)
     و هم به‌صورت مستقیم در صفحهٔ محصولِ دانلودی رندر می‌شود؛ مارک‌آپ بر پایهٔ
     بخش «امتیاز و دیدگاه کاربران» در product-3.html قالب ویترین (.review-card).
     ---------------------------------------------------------------------------
     هوک‌های حیاتی JS صفحهٔ show — عیناً حفظ شده:
       .article.review-article → هر کارت دیدگاه
       .review-author (نام) / .review-meta (تاریخ) / .rating-badge (متن لاتین «N.0»
         — buildReviewCard با parseFloat می‌خواند؛ فارسی‌سازی با JS انجام می‌شود)
       .user-suggest + suggest-yes|suggest-neutral|suggest-no / .store-badge
       .review-body / .review-point + point-positive|point-negative
       .btn-like.likes-count / .btn-like.dislikes-count با data-action و data-counter
       .buyer-badge / پوستهٔ صفحه‌بندی: .paginationPager
     ============================================================ --}}
@php
    /* یکسان‌سازی دو شاخهٔ تکراری: حالت «نظر خریداران» فقط دیدگاه‌های
       دارای suggest را نشان می‌دهد؛ بقیهٔ حالت‌ها همهٔ دیدگاه‌های تأییدشده را. */
    $displayedReviews = $Buyerscomments == 'yes'
        ? $reviews->filter(fn ($review) => (bool) $review->suggest)
        : $reviews;

    /* رنگ آواتار چرخشی — هم‌الگوی رندر استاتیک صفحهٔ show */
    $vitAvatarColors = ['#e62e4d', '#0e9f6e', '#f2b420', '#8b5cf6', '#f97316'];
@endphp

<ul class="comments-list">
    @if ($displayedReviews->count())
        @foreach ($displayedReviews as $review)
            @php
                $fullname = $review->user->fullname;
                if ($fullname) {
                    $fullname = 'کاربر ' . option('info_site_title', 'او پی شاپ');
                }
            @endphp
            <li>
                <section>
                    <div class="article review-card review-article">
                        <div class="rhead review-header">
                            <div class="ruser">
                                <span class="avatar av-32" style="background:{{ $vitAvatarColors[$loop->index % 5] }}">{{ mb_substr(trim($fullname ?: 'کاربر مهمان'), 0, 1) }}</span>
                                <div>
                                    <div class="rname review-author">{{ $fullname ?: 'کاربر مهمان' }}</div>
                                    <div class="rdate review-meta">{{ jdate($review->created_at)->format('%d %B %Y') }}</div>
                                </div>
                            </div>
                            <div class="row g6">
                                <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                                {{-- متن «N.0» با ارقام لاتین عمداً حفظ شده — parseFloat در buildReviewCard --}}
                                <span class="fs12 fw8 rating-badge rating-{{ $review->rating }}-0">{{ $review->rating }}.0</span>
                            </div>
                        </div>

                        @if ($review->title)
                            <div class="fs12 fw9 review-title">{{ $review->title }}</div>
                        @endif

                        @if ($review->suggest || $review->seller?->seller_info?->business_name)
                            <div class="rbuy">
                                @switch($review->suggest)
                                    @case('yes')
                                        <span class="rb-chip user-suggest suggest-yes"><svg class="ic ic12 green"><use href="#i-thumbup"/></svg> خریدار این کالا را پیشنهاد می‌کند</span>
                                        @break
                                    @case('not_sure')
                                        <span class="rb-chip user-suggest suggest-neutral"><svg class="ic ic12 gold"><use href="#i-help"/></svg> مطمئن نیستم</span>
                                        @break
                                    @case('no')
                                        <span class="rb-chip user-suggest suggest-no"><svg class="ic ic12 red"><use href="#i-thumbdown"/></svg> خریدار این کالا را پیشنهاد نمی‌کند</span>
                                        @break
                                @endswitch

                                @if ($review->seller?->seller_info?->business_name)
                                    <b class="badge b-soft-ink store-badge"><svg class="ic ic12"><use href="#i-store"/></svg> خرید از فروشگاه: {{ $review->seller->seller_info->business_name }}</b>
                                @endif
                            </div>
                        @endif

                        @if ($review->points->count() && ($review->points->where('type', 'positive')->count() || $review->points->where('type', 'negative')->count()))
                            <div class="rattribs review-points">
                                @foreach ($review->points->where('type', 'positive') as $point)
                                    <span class="rattr pos review-point point-positive"><svg class="ic"><use href="#i-thumbup"/></svg> {{ $point->text }}</span>
                                @endforeach
                                @foreach ($review->points->where('type', 'negative') as $point)
                                    <span class="rattr neg review-point point-negative"><svg class="ic"><use href="#i-thumbdown"/></svg> {{ $point->text }}</span>
                                @endforeach
                            </div>
                        @endif

                        <p class="rtext review-body">{!! nl2br(htmlentities($review->body)) !!}</p>

                        <div class="rfoot review-footer">
                            <div class="comment-like-container comments-likes">
                                <span class="like-question fs11 sub">آیا این دیدگاه مفید بود؟</span>
                                <button type="button" class="rhelp btn-like likes-count" data-action="{{ route('front.reviews.like', ['review' => $review]) }}"
                                        data-counter="{{ $review->likes_count }}"><svg class="ic ic12"><use href="#i-thumbup"/></svg> مفید بود <span>{{ vitrin_fa_num($review->likes_count) }}</span></button>
                                <button type="button" class="rhelp btn-like dislikes-count" data-action="{{ route('front.reviews.dislike', ['review' => $review]) }}"
                                        data-counter="{{ $review->dislikes_count }}"><svg class="ic ic12"><use href="#i-thumbdown"/></svg> <span>{{ vitrin_fa_num($review->dislikes_count) }}</span></button>
                            </div>
                            @if ($review->suggest)
                                <b class="badge b-soft-green buyer-badge"><svg class="ic ic12"><use href="#i-checkc"/></svg> خریدار</b>
                            @endif
                        </div>
                    </div>
                </section>
            </li>
        @endforeach
    @else
        <li>
            <section>
                <div class="qa-item">
                    <div class="q"><svg class="ic ic16 red"><use href="#i-help"/></svg> هنوز هیچ یک از خریداران نظر خود را ارسال نکرده‌اند.</div>
                </div>
            </section>
        </li>
    @endif
</ul>
<div class="paginationPager">
    @include('front::partials.vitrin-pagination', ['paginator' => $reviews])
</div>
