@extends('front::user.layouts.master')

@section('pf-title', 'دیدگاه‌ها و پرسش‌ها')

@section('panel')

    {{-- دیدگاه‌های من — زبان profile-comments.html قالب NEXSU + منطق قدیمی کامل:
         وضعیت/امتیاز/نقاط + ویرایش (.add-product-review-modal-btn → مودال edit-review)
         + حذف (.comment-remove-btn + data-action → مودال #comment-delete-modal
         با فرم #comment-remove-form — همان هوک comment.js قدیمی) --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-chat"/></svg></span> دیدگاه‌های من</h1>
            <p class="nx-page-sub">نقدها و نظراتی که برای محصولات ثبت کرده‌اید</p>
        </div>
    </div>

    @if($comments->count())
        <div class="nx-cm-list">
        @foreach($comments as $comment)
            <article class="nx-review-card">
                <a href="{{ $comment->product->link() }}" class="nx-cm-product">
                    <img src="{{ $comment->product->image ? asset($comment->product->image) : asset('/no-image-product.svg') }}" alt="{{ $comment->product->title }}" loading="lazy" decoding="async">
                    <div style="flex:1;min-width:0"><b>{{ $comment->product->title }}</b><small>مشاهده محصول</small></div>
                    @if($comment->status == 'pending')
                        <span class="nx-badge nx-badge--amber"><svg width="11" height="11"><use href="#i-clock"/></svg> منتظر تایید</span>
                    @elseif($comment->status == 'accepted')
                        <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> تایید شده</span>
                    @else
                        <span class="nx-badge nx-badge--red"><svg width="11" height="11"><use href="#i-x"/></svg> تایید نشده</span>
                    @endif
                </a>

                @if($comment->title)
                    <p style="font-size:12.5px;font-weight:800;margin-top:10px">{{ $comment->title }}</p>
                @endif

                <p class="nx-cm-text">{!! nl2br(htmlentities($comment->body)) !!}</p>

                {{-- نقاط قوت و ضعف — همان دیتای قدیمی --}}
                @if ($comment->points->where('type', 'positive')->count() or $comment->points->where('type', 'negative')->count())
                    <div class="nx-cm-points">
                        @foreach ($comment->points->where('type', 'positive') as $vitPoint)
                            <li class="nxu-green"><b>+</b> {{ $vitPoint->text }}</li>
                        @endforeach
                        @foreach ($comment->points->where('type', 'negative') as $vitPoint)
                            <li class="nxu-red"><b>−</b> {{ $vitPoint->text }}</li>
                        @endforeach
                    </div>
                @endif

                <div class="nx-cm-foot">
                    <span class="flex aic g8" style="font-size:11px;color:var(--muted)">
                        <svg width="12" height="12" style="fill:var(--amber);color:var(--amber)"><use href="#i-star"/></svg> امتیاز: {{ nexus_fa_num($comment->rating) }} از ۵
                        <svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(jdate($comment->created_at)->format('%d %B %Y')) }}
                    </span>
                    <span class="flex aic g8">
                        {{-- ویرایش — همان data-url/data-productid قدیمی (مودال edit-review پایین صفحه) --}}
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm add-product-review-modal-btn"
                                data-url="{{ route('front.reviews.show', $comment->product->slug) }}"
                                data-productid="{{ $comment->product->id }}">
                            <svg width="14" height="14"><use href="#i-edit"/></svg> ویرایش
                        </button>
                        {{-- حذف — همان data-action قدیمی (مودال #comment-delete-modal) --}}
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm comment-remove-btn" style="color:var(--red)"
                                data-action="{{ route('front.comments.destroy', ['comment' => $comment]) }}">
                            <svg width="14" height="14"><use href="#i-trash"/></svg> حذف
                        </button>
                    </span>
                </div>
            </article>
        @endforeach
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $comments])

        {{-- مودال ویرایش دیدگاه — همان پارشال قدیمی با product آخرین دیدگاه --}}
        @include('front::user.partials.edit-review', ['product' => $comment->product])

        {{-- مودال حذف دیدگاه — همان markup قدیمی (#comment-delete-modal / #comment-remove-form) با پوستهٔ مودال پنل --}}
        <div class="rv-ov" id="comment-delete-modal" style="display:none" role="dialog" aria-modal="true" aria-label="حذف دیدگاه">
            <div class="rv-modal" style="width:min(420px,94vw)">
                <div class="rv-head">
                    <span class="rv-title"><svg width="16" height="16" style="color:var(--red);vertical-align:-2px"><use href="#i-trash"/></svg> حذف نقد و نظر</span>
                    <button type="button" class="rv-x" data-comment-modal-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
                </div>
                <div class="rv-body">
                    <p style="font-size:12px;font-weight:700;color:var(--text-2);line-height:2.2;text-align:center;margin:0">آیا تمایل به حذف این نظر دارید؟</p>
                    <form id="comment-remove-form" action="#" method="POST">
                        @csrf
                        @method('delete')
                        <div class="flex g8 mt16" style="justify-content:center">
                            <button type="submit" class="nx-btn nx-btn--danger"><svg width="16" height="16"><use href="#i-trash"/></svg> بله، حذف شود</button>
                            <button type="button" class="nx-btn nx-btn--ghost" data-comment-modal-close>لغو</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-chat"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">هنوز دیدگاهی ثبت نکرده‌اید</h6>
            <p style="font-size:11.5px;margin-top:6px">اولین نقد و نظر خود را دربارهٔ یکی از محصولات بنویسید تا اینجا نمایش داده شود.</p>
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
