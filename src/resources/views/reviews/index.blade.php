{{-- ============================================================
     VITRIN Theme — «دیدگاه‌های من» (روت front.reviews.index)
     ------------------------------------------------------------
     کنترلر: ReviewController::index — متغیر: $reviews (paginate 20)
     کارت دیدگاه با الگوی review-card قالب (product-3.html)
     ============================================================ --}}
@extends('front::layouts.master', ['title' => 'دیدگاه‌های من'])

@push('meta')
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="noindex, follow">
@endpush

@section('content')
    <section class="sec reveal">
        <div class="wrap-w">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-star"/></svg></span>
                    <div>
                        <h2 class="sec-title">دیدگاه‌های من</h2>
                        <div class="sec-sub">نقد و امتیازهایی که برای کالاها ثبت کرده‌اید</div>
                    </div>
                </div>
            </div>

            @if ($reviews->count())
                <div class="grid gc2" style="margin-top:16px">
                    @foreach ($reviews as $review)
                        @php
                            $vitRating = (float) ($review->rating ?? 0);
                        @endphp
                        <article class="card-v p16">
                            <div class="row g10" style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                                @if ($review->product)
                                    <a class="pname" href="{{ route('front.products.show', ['product' => $review->product]) }}"
                                       style="font-weight:800;color:inherit;text-decoration:none;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden">
                                        {{ $review->product->title }}
                                    </a>
                                @else
                                    <span class="pname">{{ $review->title ?: 'دیدگاه' }}</span>
                                @endif
                                <span class="prate" style="display:flex;align-items:center;gap:4px">
                                    <svg class="ic ic14 gold"><use href="#i-star"/></svg>
                                    {{ vitrin_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) }}
                                </span>
                            </div>

                            @if ($review->title)
                                <div class="fw8" style="margin-top:10px">{{ $review->title }}</div>
                            @endif

                            @if ($review->body)
                                <p class="pdesc" style="margin-top:6px;line-height:1.9;opacity:.85">{{ $review->body }}</p>
                            @endif

                            <div class="pfoot" style="margin-top:10px;font-size:12px;opacity:.6">
                                {{ jdate($review->created_at)->format('d F Y') }}
                            </div>
                        </article>
                    @endforeach
                </div>

                @include('front::partials.vitrin-pagination', ['paginator' => $reviews])
            @else
                <div class="card-v p20" style="margin-top:16px;display:flex;flex-direction:column;align-items:center;gap:10px;text-align:center">
                    <svg class="ic ic44" style="width:44px;height:44px;opacity:.35"><use href="#i-star"/></svg>
                    <div class="fw8">هنوز دیدگاهی ثبت نکرده‌اید</div>
                    <div class="fs13 sub">با خرید و ثبت نقد، به تصمیم‌گیری دیگران کمک کنید</div>
                    <a href="{{ route('front.products.index') }}" class="btn btn-red" style="text-decoration:none;justify-content:center;margin-top:4px">مشاهدهٔ محصولات</a>
                </div>
            @endif
        </div>
    </section>
@endsection
