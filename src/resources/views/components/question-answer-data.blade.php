{{-- =====================================================================
    VITRIN Theme — کارت‌های پرسش و پاسخ (کامپوننت مشترک محصول)
    ------------------------------------------------------------
    بازنویسی با مارک‌آپ کامنت قالب ویترین (.article + .question-body +
    پاسخ‌ها با .cm-replies/.cm + لایک/دیسلایک cact).
    کلاس‌های متصل به JS (comments.js) عیناً حفظ شده‌اند:
    .comments-list / .article / .question-body / .comment-replay.js-add-answer-btn
    (data-id) / .comments-likes button.btn-like.likes-count & .dislikes-count
    (data-action, data-counter) / .paginationPager
    توجه: comments.js از $(a).parent('.article').find('.question-body')
    استفاده می‌کند — دکمهٔ پاسخ باید فرزند مستقیم .article بماند.
    توجه۲: این فایل به‌تنهایی هم رندر می‌شود (پاسخ AJAX
    ProductController::getQuestionAjax) — باید کامل و مستقل باشد.
    ===================================================================== --}}
@php
    $vitQaPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
<ul class="comments-list qa-list" style="list-style:none;padding:0;margin:0">
    @foreach($questions as $comment)
        <li>
            <section>
                <div class="article qa-article card p20 mt14">
                    <div class="row g10">
                        <span class="avatar av-40 shrink0" style="background:{{ $vitQaPalette[($comment->id ?? 0) % count($vitQaPalette)] }}">؟</span>
                        <div class="grow">
                            <div class="cmhead">
                                <span class="cname">پرسش</span>
                                {{-- منطق قدیمی نام کاربر --}}
                                <span class="cdate">{{ @$comment->user->fullname ? 'کاربر '. option('info_site_title', 'او پی شاپ') : 'کاربر مهمان' }} · {{ jdate($comment->created_at)->format('%d %B %Y') }}</span>
                            </div>
                            <div class="question-body ctext">
                                {!! nl2br(htmlentities($comment->body)) !!}
                            </div>
                        </div>
                    </div>

                    @php
                        $child_comments = $comment->comments()->where('status', 'accepted')->get()
                    @endphp
                    @foreach($child_comments as $child_comment)
                        <div class="cm-replies answer qa-answer mt12">
                            <div class="cm">
                                <span class="avatar av-32 shrink0" style="background:var(--grad-red)">پ</span>
                                <div class="grow">
                                    <div class="cmhead">
                                        <span class="cname">پاسخ</span>
                                        <span class="badge b-soft-gold">{{ @$child_comment->user->fullname ?  'کاربر '. option('info_site_title', 'او پی شاپ') : @$child_comment->admin->fullname }}</span>
                                    </div>
                                    <p class="ctext">
                                        {!! nl2br(htmlentities($child_comment->body)) !!}
                                    </p>
                                    {{-- لایک/دیسلایک پاسخ — روت‌ها و قرارداد data-counter قدیمی --}}
                                    <div class="cfoot comments-likes">
                                        <span class="fs11 sub">آیا این پاسخ مفید بود؟</span>
                                        <button class="btn-like likes-count cact" data-action="{{ route('front.comments.like', ['comment' => $child_comment]) }}"
                                                data-counter="{{ $child_comment->likes_count }}">
                                            <svg class="ic ic14"><use href="#i-thumbup"/></svg> بله
                                        </button>
                                        <button class="btn-like dislikes-count cact"
                                                data-action="{{ route('front.comments.dislike', ['comment' => $child_comment]) }}"
                                                data-counter="{{ $child_comment->dislikes_count }}">
                                            <svg class="ic ic14"><use href="#i-thumbdown"/></svg> خیر
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- دکمهٔ پاسخ — باید فرزند مستقیم .article بماند (قرارداد comments.js) --}}
                    @auth
                        <a class="js-add-answer-btn comment-replay qa-reply-btn mt12"
                           style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;color:var(--sub);cursor:pointer"
                           data-name="{{ $comment->user->fullname }}" data-id="{{ $comment->id }}"><svg class="ic ic14"><use href="#i-chat"/></svg> به این پرسش پاسخ دهید</a>
                    @else
                        <a class="js-add-answer-btn comment-replay qa-reply-btn mt12"
                           style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;color:var(--sub);cursor:pointer"><svg class="ic ic14"><use href="#i-chat"/></svg> به این پرسش پاسخ دهید</a>
                    @endauth

                </div>
            </section>
        </li>
    @endforeach
</ul>
<div class="paginationPager mt20">
    @include('front::partials.vitrin-pagination', ['paginator' => $questions])
</div>
