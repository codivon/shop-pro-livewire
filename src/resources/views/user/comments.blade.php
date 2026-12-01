@extends('front::user.layouts.master')

@section('pf-title', 'دیدگاه‌ها و پرسش‌ها')

@section('panel')

    {{-- دیدگاه‌های من — مارک‌آپ profile-comments.html قالب ویترین + منطق قدیمی (وضعیت/امتیاز/نقاط + حذف) --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-chat"/></svg></span>
        <div>
            <h2>دیدگاه‌های من</h2>
            <p>نقدها و نظراتی که برای محصولات ثبت کرده‌اید</p>
        </div>
    </div>

    @if($comments->count())
        @foreach($comments as $comment)
            <div class="pf-comment">
                <div class="ch-top-row">
                    <span class="prodref">
                        <a href="{{ $comment->product->link() }}">
                            <img src="{{ $comment->product->image ? asset($comment->product->image) : asset('/no-image-product.svg') }}" alt="{{ $comment->product->title }}" loading="lazy" decoding="async">
                        </a>
                        <a href="{{ $comment->product->link() }}" style="color:inherit;text-decoration:none"><b class="fs12 fw8">{{ $comment->product->title }}</b></a>
                    </span>
                    @if($comment->status == 'pending')
                        <span class="badge b-soft-gold ms-auto"><svg class="ic ic12"><use href="#i-clock"/></svg> منتظر تایید</span>
                    @elseif($comment->status == 'accepted')
                        <span class="badge b-soft-green ms-auto"><svg class="ic ic12"><use href="#i-check"/></svg> تایید شده</span>
                    @else
                        <span class="badge b-soft-red ms-auto"><svg class="ic ic12"><use href="#i-x"/></svg> تایید نشده</span>
                    @endif
                </div>

                @if($comment->title)
                    <p class="fs12 fw9 mt10">{{ $comment->title }}</p>
                @endif

                <p class="cbody">{!! nl2br(htmlentities($comment->body)) !!}</p>

                {{-- نقاط قوت و ضعف — همان دیتای قدیمی --}}
                @if ($comment->points->where('type', 'positive')->count() or $comment->points->where('type', 'negative')->count())
                    <div class="row g10 mt10 wrap-f fs11 fw7">
                        <ul class="list-none row g6 wrap-f" style="list-style:none;padding:0;margin:0">
                            @foreach ($comment->points->where('type', 'positive') as $vitPoint)
                                <li class="green"><b>+</b> {{ $vitPoint->text }}</li>
                            @endforeach
                        </ul>
                        <ul class="list-none row g6 wrap-f" style="list-style:none;padding:0;margin:0">
                            @foreach ($comment->points->where('type', 'negative') as $vitPoint)
                                <li style="color:var(--red)"><b>−</b> {{ $vitPoint->text }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g10 mt10 fs11 fw7 sub">
                    <span><svg class="ic ic12 gold"><use href="#i-star"/></svg> امتیاز: {{ vitrin_fa_num($comment->rating) }} از ۵</span>
                    <span>{{ vitrin_fa_num(jdate($comment->created_at)->format('%d %B %Y')) }}</span>
                    <span class="ms-auto">
                        {{-- حذف واقعی — همان route DELETE قدیمی --}}
                        <form action="{{ route('front.comments.destroy', ['comment' => $comment]) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('آیا تمایل به حذف این نظر دارید؟')">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)">حذف</button>
                        </form>
                    </span>
                </div>
            </div>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $comments])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-chat"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">هنوز دیدگاهی ثبت نکرده‌اید</h6>
            <p class="fs11 fw7" style="margin-top:6px">اولین نقد و نظر خود را دربارهٔ یکی از محصولات بنویسید تا اینجا نمایش داده شود.</p>
        </div>
    @endif

@endsection
