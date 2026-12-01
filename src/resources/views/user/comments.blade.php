@extends('front::user.layouts.master')

@section('pf-title', 'دیدگاه‌ها و پرسش‌ها')

@section('panel')

    {{-- دیدگاه‌های من — مارک‌آپ profile-comments.html قالب ویترین + منطق قدیمی کامل:
         وضعیت/امتیاز/نقاط + ویرایش (.add-product-review-modal-btn → مودال edit-review)
         + حذف (.comment-remove-btn + data-action → مودال #comment-delete-modal
         با فرم #comment-remove-form — همان هوک comment.js قدیمی) --}}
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
                    <span class="ms-auto row g6">
                        {{-- ویرایش — همان data-url/data-productid قدیمی (مودال edit-review پایین صفحه) --}}
                        <button type="button" class="btn btn-ghost btn-sm add-product-review-modal-btn"
                                data-url="{{ route('front.reviews.show', $comment->product->slug) }}"
                                data-productid="{{ $comment->product->id }}">
                            <svg class="ic ic14"><use href="#i-config"/></svg> ویرایش
                        </button>
                        {{-- حذف — همان data-action قدیمی (مودال #comment-delete-modal) --}}
                        <button type="button" class="btn btn-ghost btn-sm comment-remove-btn"
                                data-action="{{ route('front.comments.destroy', ['comment' => $comment]) }}"
                                style="color:var(--red)">
                            <svg class="ic ic14"><use href="#i-trash"/></svg> حذف
                        </button>
                    </span>
                </div>
            </div>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $comments])

        {{-- مودال ویرایش دیدگاه — همان پارشال قدیمی با product آخرین دیدگاه --}}
        @include('front::user.partials.edit-review', ['product' => $comment->product])

        {{-- مودال حذف دیدگاه — همان markup قدیمی (#comment-delete-modal / #comment-remove-form) با پوستهٔ قالب --}}
        <div class="rv-ov" id="comment-delete-modal" style="display:none" role="dialog" aria-modal="true" aria-label="حذف دیدگاه">
            <div class="rv-modal" style="width:min(420px,94vw)">
                <div class="rv-head">
                    <span class="rv-title"><svg class="ic ic16" style="color:var(--red);vertical-align:-2px"><use href="#i-trash"/></svg> حذف نقد و نظر</span>
                    <button type="button" class="rv-x" data-comment-modal-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
                </div>
                <div class="rv-body">
                    <p class="fs12 fw7 sub" style="line-height:2.2;text-align:center;margin:0">آیا تمایل به حذف این نظر دارید؟</p>
                    <form id="comment-remove-form" action="#" method="POST">
                        @csrf
                        @method('delete')
                        <div class="row g8" style="justify-content:center">
                            <button type="submit" class="btn btn-red"><svg class="ic ic16"><use href="#i-trash"/></svg> بله، حذف شود</button>
                            <button type="button" class="btn btn-ghost" data-comment-modal-close>لغو</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-chat"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">هنوز دیدگاهی ثبت نکرده‌اید</h6>
            <p class="fs11 fw7" style="margin-top:6px">اولین نقد و نظر خود را دربارهٔ یکی از محصولات بنویسید تا اینجا نمایش داده شود.</p>
        </div>
    @endif

@endsection

@push('scripts')
    @if($comments->count())
        <script>
            (function () {
                'use strict';

                /* مودال حذف دیدگاه — همان هوک قدیمی comment.js:
                   کلیک .comment-remove-btn → اکشن #comment-remove-form از data-action → باز شدن مودال
                   سابمیت عادی فرم (DELETE) — کنترلر ریدایرکت به front.comments.index */
                var ov = document.getElementById('comment-delete-modal');
                var form = document.getElementById('comment-remove-form');

                function open() {
                    ov.style.display = 'grid';
                    document.documentElement.style.overflow = 'hidden';
                }
                function close() {
                    ov.style.display = 'none';
                    document.documentElement.style.overflow = '';
                }

                document.addEventListener('click', function (e) {
                    var btn = e.target.closest('.comment-remove-btn');
                    if (!btn) return;
                    e.preventDefault();
                    if (form && btn.getAttribute('data-action')) {
                        form.setAttribute('action', btn.getAttribute('data-action'));
                    }
                    open();
                });

                ov.addEventListener('click', function (e) {
                    if (e.target === ov || e.target.closest('[data-comment-modal-close]')) close();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && ov.style.display !== 'none') close();
                });
            })();
        </script>
    @endif
@endpush
