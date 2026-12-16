{{-- ============================================================
    NexusTheme — «دیدگاه‌های من» (روت front.reviews.index)
    ------------------------------------------------------------
    کنترلر: ReviewController::index — متغیر: $reviews (paginate 20)
    زبان طراحی NEXSU: کارت دیدگاه nx-review-card قالب (index.html —
    سکشن «نظرات مشتریان») + امتیاز nx-rating.
    ============================================================ --}}
@extends('front::layouts.master', ['title' => 'دیدگاه‌های من'])

@push('meta')
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="noindex, follow">
@endpush

@section('content')
    <section class="nx-section">
        <div class="nx-container">
            <div class="nx-sec-head">
                <div>
                    <span class="nx-sec-tag">MY REVIEWS</span>
                    <h2 class="nx-sec-title">دیدگاه‌های من</h2>
                    <p class="nx-sec-sub">نقد و امتیازهایی که برای کالاها ثبت کرده‌اید</p>
                </div>
            </div>

            @if ($reviews->count())
                <div class="nxb-grid nxb-grid-2" style="margin-top:16px">
                    @foreach ($reviews as $review)
                        @php
                            $vitRating = (float) ($review->rating ?? 0);
                        @endphp
                        <article class="nx-review-card">
                            <div class="nx-review-head" style="justify-content:space-between">
                                @if ($review->product)
                                    <a href="{{ route('front.products.show', ['product' => $review->product]) }}"
                                       style="font-weight:800;color:var(--text);text-decoration:none;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden">
                                        {{ $review->product->title }}
                                    </a>
                                @else
                                    <b>{{ $review->title ?: 'دیدگاه' }}</b>
                                @endif
                                <span class="nx-rating">
                                    <svg><use href="#i-star"/></svg>
                                    {{ nexus_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) }}
                                </span>
                            </div>

                            @if ($review->title)
                                <div style="font-weight:800;margin-top:10px;color:var(--text)">{{ $review->title }}</div>
                            @endif

                            @if ($review->body)
                                <p style="margin-top:6px;line-height:1.9;color:var(--text-2);font-size:12.5px">{{ $review->body }}</p>
                            @endif

                            <div class="nx-review-foot" style="margin-top:10px">
                                <span style="font-size:12px;color:var(--muted)">{{ jdate($review->created_at)->format('d F Y') }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('front::partials.nexus-pagination', ['paginator' => $reviews])
            @else
                <div class="nx-empty" style="margin-top:16px;padding:44px 24px;flex-direction:column;gap:10px">
                    <svg width="44" height="44"><use href="#i-star"/></svg>
                    <div class="nxb-empty-t">هنوز دیدگاهی ثبت نکرده‌اید</div>
                    <div class="nxb-empty-s">با خرید و ثبت نقد، به تصمیم‌گیری دیگران کمک کنید</div>
                    <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary" style="margin-top:4px">مشاهدهٔ محصولات</a>
                </div>
            @endif
        </div>
    </section>
@endsection
