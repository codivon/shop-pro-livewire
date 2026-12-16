{{-- ============================================================
     فهرست دیدگاه‌ها — پاسخ AJAX مرتب‌سازی «front.products.getComments»
     (getCommentsAjax: $reviews = paginator(20)، $Buyerscomments = 'yes'|null)
     این ویو هم به‌عنوان پاسخ AJAX خوانده می‌شود (buildReviewCard در show.blade.php)
     و هم به‌صورت مستقیم در صفحهٔ محصولِ دانلودی رندر می‌شود؛ مارک‌آپ: زبان
     طراحی NEXSU (کارت nx-review-card).
     ---------------------------------------------------------------------------
     هوک‌های حیاتی JS صفحهٔ show — عیناً حفظ شده:
       .review-article → هر کارت دیدگاه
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
    $vitAvatarColors = ['#ff2d78', '#2ef08e', '#ffb020', '#38e1ff', '#ff4757'];
@endphp

<ul class="nx-comments-list">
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
                    <div class="nx-review-card review-article">
                        <div class="nx-review-head">
                            <span class="nx-avatar" style="background:{{ $vitAvatarColors[$loop->index % 5] }};color:var(--volt-ink)">{{ mb_substr(trim($fullname ?: 'کاربر مهمان'), 0, 1) }}</span>
                            <div>
                                <b class="review-author">{{ $fullname ?: 'کاربر مهمان' }}</b>
                                <span class="review-meta">{{ jdate($review->created_at)->format('%d %B %Y') }}</span>
                            </div>
                            <span class="nx-rating">
                                <svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>
                                {{-- متن «N.0» با ارقام لاتین عمداً حفظ شده — parseFloat در buildReviewCard --}}
                                <b class="rating-badge rating-{{ $review->rating }}-0" style="font-family:var(--font)">{{ $review->rating }}.0</b>
                            </span>
                        </div>

                        @if ($review->title)
                            <div class="nx-review-title review-title">{{ $review->title }}</div>
                        @endif

                        @if ($review->suggest || $review->seller?->seller_info?->business_name)
                            <div class="nx-rbuy">
                                @switch($review->suggest)
                                    @case('yes')
                                        <span class="nx-rb-chip is-ok user-suggest suggest-yes"><svg><use href="#i-check"/></svg> خریدار این کالا را پیشنهاد می‌کند</span>
                                        @break
                                    @case('not_sure')
                                        <span class="nx-rb-chip is-neutral user-suggest suggest-neutral"><svg><use href="#i-help"/></svg> مطمئن نیستم</span>
                                        @break
                                    @case('no')
                                        <span class="nx-rb-chip is-no user-suggest suggest-no"><svg><use href="#i-x"/></svg> خریدار این کالا را پیشنهاد نمی‌کند</span>
                                        @break
                                @endswitch

                                @if ($review->seller?->seller_info?->business_name)
                                    <b class="nx-rb-chip store-badge"><svg><use href="#i-store"/></svg> خرید از فروشگاه: {{ $review->seller->seller_info->business_name }}</b>
                                @endif
                            </div>
                        @endif

                        @if ($review->points->count() && ($review->points->where('type', 'positive')->count() || $review->points->where('type', 'negative')->count()))
                            <div class="nx-rattribs review-points">
                                @foreach ($review->points->where('type', 'positive') as $point)
                                    <span class="nx-rattr pos review-point point-positive"><svg><use href="#i-check"/></svg> {{ $point->text }}</span>
                                @endforeach
                                @foreach ($review->points->where('type', 'negative') as $point)
                                    <span class="nx-rattr neg review-point point-negative"><svg><use href="#i-x"/></svg> {{ $point->text }}</span>
                                @endforeach
                            </div>
                        @endif

                        <p class="nx-review-body review-body">{!! nl2br(htmlentities($review->body)) !!}</p>

                        <div class="nx-review-foot review-footer">
                            <div class="nx-comments-likes">
                                <span class="nx-note">آیا این دیدگاه مفید بود؟</span>
                                <button type="button" class="nx-like btn-like likes-count" data-action="{{ route('front.reviews.like', ['review' => $review]) }}"
                                        data-counter="{{ $review->likes_count }}"><svg><use href="#i-check"/></svg> مفید بود <span>{{ nexus_fa_num($review->likes_count) }}</span></button>
                                <button type="button" class="nx-like btn-like dislikes-count" data-action="{{ route('front.reviews.dislike', ['review' => $review]) }}"
                                        data-counter="{{ $review->dislikes_count }}"><svg><use href="#i-x"/></svg> <span>{{ nexus_fa_num($review->dislikes_count) }}</span></button>
                            </div>
                            @if ($review->suggest)
                                <b class="nx-badge nx-badge--green buyer-badge"><svg width="12" height="12"><use href="#i-check"/></svg> خریدار</b>
                            @endif
                        </div>
                    </div>
                </section>
            </li>
        @endforeach
    @else
        <li>
            <section>
                <div class="nx-qa-item">
                    <div class="q"><svg><use href="#i-help"/></svg> هنوز هیچ یک از خریداران نظر خود را ارسال نکرده‌اند.</div>
                </div>
            </section>
        </li>
    @endif
</ul>
<div class="paginationPager">
    @include('front::partials.nexus-pagination', ['paginator' => $reviews])
</div>
