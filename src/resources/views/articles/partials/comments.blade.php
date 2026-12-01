{{-- ============================================================
    VITRIN Theme — دیدگاه‌های مقاله (articles/partials/comments)
    ------------------------------------------------------------
    بازنویسی کامل با مارک‌آپ کامنت قالب ویترین (article-2.html:
    sec-head + cmt-summary + cm / cm-replies + فرم cm-form).
    منطق و روت‌های قدیمی عیناً حفظ شده:
      • ثبت دیدگاه  → POST front.articles.comments.store  (+@csrf + حفاظت ربات‌گیر + کپچای اختیاری)
      • پاسخ        → POST front.articles.comments.reply  (+@csrf)
      • لایک/دیسلایک → POST front.articles.comments.like  (JSON; {type})
      • کوکی comment_likes برای وضعیت رأی کاربر + آرایه‌های
        $userPendingComments / $userPendingReplies کنترلر
      • صفحه‌بندی $mainComments با پارشیال قالب ویترین
    ============================================================ --}}
@php
    /* دریافت کوکی لایک‌ها + لیست دیدگاه‌های اصلی — منطق قدیمی */
    $vitLikedComments = json_decode(request()->cookie('comment_likes', '[]'), true);
    $vitMainComments  = $post->mainComments()->orderby('created_at', 'desc')->paginate(10)->withQueryString();

    /* زنجیرهٔ نام نمایشی — عضو → مدیر → نام مهمان (منطق قدیمی) */
    $vitCommentName = function ($vitC) {
        if ($vitC->user) return $vitC->user->full_name ?? 'ناشناس';
        return $vitC->admin->full_name ?? ($vitC->name ?? 'ناشناس');
    };

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvColor = fn ($vitC) => $vitPalette[($vitC->id ?? 0) % count($vitPalette)];

    $vitAuthUser = auth('web')->user();
@endphp

<section id="comments" class="sec reveal">

    <div class="sec-head">
        <div class="row g10">
            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-chat"/></svg></span>
            <div>
                <h2 class="sec-title">دیدگاه‌های کاربران ({{ vitrin_fa_num($post->acceptedComments()->count()) }})</h2>
                <div class="sec-sub">دیدگاه خود را دربارهٔ «{{ $post->title }}» بنویسید</div>
            </div>
        </div>
    </div>

    {{-- خلاصهٔ دیدگاه‌ها — بدون دادهٔ امتیاز ستاره‌ای (منطق قدیمی امتیاز ندارد) --}}
    <div class="cmt-summary">
        <div class="cmt-score">
            <div class="v">{{ vitrin_fa_num($post->acceptedComments()->count()) }}</div>
            <div class="c">دیدگاه تاییدشده برای این مقاله</div>
        </div>
        <div class="fs12 sub fw6">
            دیدگاه‌ها پس از تایید مدیر نمایش داده می‌شوند؛ برای پاسخ به یک دیدگاه روی دکمهٔ «پاسخ» زیر همان دیدگاه بزنید.
            ثبت دیدگاه به منزلهٔ قبول <a href="#" class="red" target="_blank">قوانین و شرایط</a> است.
        </div>
    </div>

    {{-- فرم ثبت دیدگاه — ارسال واقعی POST با روت و CSRF قدیمی --}}
    <form id="comment-form" class="cm-form mt20" method="POST" action="{{ route('front.articles.comments.store', $post) }}">
        @csrf
        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری — منطق قدیمی --}}
        {!! \App\Services\CommentProtection::hiddenFields() !!}
        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
            <div class="mt12">
                <x-captcha point="comments" />
            </div>
        @endif
        <div class="fs14 fw9">دیدگاه شما دربارهٔ این مقاله</div>
        <div class="frow mt12">
            <div class="field">
                <label for="commentName">نام شما <span class="red">*</span></label>
                <input class="inp" type="text" name="name" id="commentName"
                       value="{{ $vitAuthUser ? ($vitAuthUser->fullname ?? $vitAuthUser->full_name ?? '') : '' }}"
                       placeholder="مثلاً: علی رضایی" maxlength="60" required>
            </div>
            <div class="field">
                <label for="commentEmail">ایمیل (منتشر نمی‌شود)</label>
                <input class="inp" type="email" name="email" id="commentEmail" dir="ltr"
                       value="{{ $vitAuthUser ? ($vitAuthUser->email ?? '') : '' }}"
                       placeholder="you@example.com" maxlength="120">
            </div>
        </div>
        <div class="field mt12">
            <label for="commentContent">دیدگاه <span class="red">*</span></label>
            <textarea class="inp" name="content" id="commentContent" placeholder="نظرت را بنویس..." required></textarea>
        </div>
        <div class="row between g8 wrap-f mt12">
            <span class="fs11 sub">فیلدهای نام و ایمیل برای کاربر مهمان اجباری است.</span>
            <button class="btn btn-red" type="submit">ثبت دیدگاه <svg class="ic ic14"><use href="#i-send"/></svg></button>
        </div>
    </form>

    {{-- دیدگاه‌های در انتظار تاییدِ خود کاربر — منطق قدیمی کنترلر --}}
    @if($userPendingComments->count())
        <div class="mt20">
            @foreach($userPendingComments as $comment)
                <div class="cm" id="comment-{{ $comment->id }}" style="opacity:.55">
                    <span class="avatar av-40" style="background:{{ $vitAvColor($comment) }}">{{ mb_substr($vitCommentName($comment), 0, 1) }}</span>
                    <div class="grow">
                        <div class="cmhead">
                            <span class="cname">{{ $vitCommentName($comment) }}</span>
                            <span class="badge b-gold"><svg class="ic ic12"><use href="#i-clock"/></svg> در انتظار تایید</span>
                            <span class="cdate">{{ jdate($comment->created_at)->format('d F Y') }}</span>
                        </div>
                        <p class="ctext">{{ $comment->body }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- فهرست دیدگاه‌های تاییدشده --}}
    <div class="mt20">
        @forelse($vitMainComments as $comment)
            @php
                $vitUserLiked    = isset($vitLikedComments[$comment->id . '_like']);
                $vitUserDisliked = isset($vitLikedComments[$comment->id . '_dislike']);
            @endphp
            <div class="cm" id="comment-{{ $comment->id }}">
                <span class="avatar av-40" style="background:{{ $vitAvColor($comment) }}">{{ mb_substr($vitCommentName($comment), 0, 1) }}</span>
                <div class="grow">
                    <div class="cmhead">
                        <span class="cname">{{ $vitCommentName($comment) }}</span>
                        @if($comment->admin)
                            <span class="badge b-soft-gold">نویسنده مقاله</span>
                        @endif
                        <span class="cdate">{{ jdate($comment->created_at)->format('d F Y') }}</span>
                    </div>
                    <p class="ctext">{{ $comment->body }}</p>
                    <div class="cfoot">
                        <button type="button" class="cact vit-cact {{ $vitUserLiked ? 'liked' : '' }}"
                                data-action="{{ route('front.articles.comments.like', $comment) }}"
                                data-comment-id="{{ $comment->id }}" data-type="like">
                            <svg class="ic ic14"><use href="#i-thumbup"/></svg> مفید بود <span>{{ vitrin_fa_num($comment->likes_count ?? 0) }}</span>
                        </button>
                        <button type="button" class="cact vit-cact {{ $vitUserDisliked ? 'liked' : '' }}"
                                data-action="{{ route('front.articles.comments.like', $comment) }}"
                                data-comment-id="{{ $comment->id }}" data-type="dislike">
                            <svg class="ic ic14"><use href="#i-thumbdown"/></svg> <span>{{ vitrin_fa_num($comment->dislikes_count ?? 0) }}</span>
                        </button>
                        <button type="button" class="cact cm-reply-btn" data-comment-id="{{ $comment->id }}"
                                data-user-name="{{ $vitCommentName($comment) }}">
                            <svg class="ic ic14"><use href="#i-chat"/></svg> پاسخ
                        </button>
                    </div>

                    {{-- پاسخ‌های تاییدشده — منطق قدیمی --}}
                    @foreach($comment->comments()->where('status','accepted')->get() as $reply)
                        @php
                            $vitReplyLiked    = isset($vitLikedComments[$reply->id . '_like']);
                            $vitReplyDisliked = isset($vitLikedComments[$reply->id . '_dislike']);
                        @endphp
                        <div class="cm-replies">
                            <div class="cm" id="comment-{{ $reply->id }}">
                                <span class="avatar av-32" style="background:{{ $vitAvColor($reply) }}">{{ mb_substr($vitCommentName($reply), 0, 1) }}</span>
                                <div class="grow">
                                    <div class="cmhead">
                                        <span class="cname">{{ $vitCommentName($reply) }}</span>
                                        @if($reply->admin)
                                            <span class="badge b-soft-gold">نویسنده مقاله</span>
                                        @endif
                                        <span class="cdate">{{ jdate($reply->created_at)->format('d F Y') }}</span>
                                    </div>
                                    <p class="ctext">{{ $reply->body }}</p>
                                    <div class="cfoot">
                                        <button type="button" class="cact vit-cact {{ $vitReplyLiked ? 'liked' : '' }}"
                                                data-action="{{ route('front.articles.comments.like', $reply) }}"
                                                data-comment-id="{{ $reply->id }}" data-type="like">
                                            <svg class="ic ic14"><use href="#i-thumbup"/></svg> مفید بود <span>{{ vitrin_fa_num($reply->likes_count ?? 0) }}</span>
                                        </button>
                                        <button type="button" class="cact vit-cact {{ $vitReplyDisliked ? 'liked' : '' }}"
                                                data-action="{{ route('front.articles.comments.like', $reply) }}"
                                                data-comment-id="{{ $reply->id }}" data-type="dislike">
                                            <svg class="ic ic14"><use href="#i-thumbdown"/></svg> <span>{{ vitrin_fa_num($reply->dislikes_count ?? 0) }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- پاسخ‌های در انتظار تاییدِ خود کاربر — منطق قدیمی --}}
                    @if(isset($userPendingReplies[$comment->id]) && $userPendingReplies[$comment->id]->count() > 0)
                        <div class="cm-replies">
                            @foreach($userPendingReplies[$comment->id] as $pendingReply)
                                <div class="cm" id="comment-{{ $pendingReply->id }}" style="opacity:.55">
                                    <span class="avatar av-32" style="background:{{ $vitAvColor($pendingReply) }}">{{ mb_substr($vitCommentName($pendingReply), 0, 1) }}</span>
                                    <div class="grow">
                                        <div class="cmhead">
                                            <span class="cname">{{ $vitCommentName($pendingReply) }}</span>
                                            <span class="badge b-gold"><svg class="ic ic12"><use href="#i-clock"/></svg> در انتظار تایید</span>
                                            <span class="cdate">{{ jdate($pendingReply->created_at)->format('d F Y') }}</span>
                                        </div>
                                        <p class="ctext">{{ $pendingReply->body }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card p24 tc">
                <svg class="ic ic28 sub"><use href="#i-chat"/></svg>
                <div class="fs13 fw8 mt8">هنوز دیدگاهی ثبت نشده است.</div>
                <div class="fs11 sub mt4">اولین نفر باشید؛ فرم بالا را پر کنید.</div>
            </div>
        @endforelse

        {{-- صفحه‌بندی دیدگاه‌ها — پوستهٔ قالب ویترین --}}
        @include('front::partials.vitrin-pagination', ['paginator' => $vitMainComments])
    </div>

    {{-- فرم پاسخ (تک‌نمونه؛ با JS زیر دیدگاهِ مقصد جابه‌جا می‌شود — جایگزین مودال قدیمی) --}}
    <form id="reply-form" class="cm-form reply-form mt12" method="POST" action="{{ route('front.articles.comments.reply') }}" hidden>
        @csrf
        <input type="hidden" name="comment_id" value="">
        <div class="fs13 fw9">پاسخ به: <span class="reply-user-name red"></span></div>
        <div class="frow mt12">
            <div class="field">
                <label for="replyName">نام شما <span class="red">*</span></label>
                <input class="inp" type="text" name="name" id="replyName"
                       value="{{ $vitAuthUser ? ($vitAuthUser->fullname ?? $vitAuthUser->full_name ?? '') : '' }}"
                       placeholder="مثلاً: علی رضایی" maxlength="60" required>
            </div>
            <div class="field">
                <label for="replyEmail">ایمیل</label>
                <input class="inp" type="email" name="email" id="replyEmail" dir="ltr"
                       value="{{ $vitAuthUser ? ($vitAuthUser->email ?? '') : '' }}"
                       placeholder="you@example.com" maxlength="120">
            </div>
        </div>
        <div class="field mt12">
            <label for="replyContent">پاسخ شما <span class="red">*</span></label>
            <textarea class="inp" name="content" id="replyContent" rows="3" placeholder="پاسختان را بنویسید ..."></textarea>
        </div>
        <div class="row between g8 mt12">
            <button type="button" class="btn btn-ghost btn-sm" data-reply-cancel>لغو پاسخ</button>
            <button type="submit" class="btn btn-red btn-sm">ثبت پاسخ <svg class="ic ic14"><use href="#i-send"/></svg></button>
        </div>
    </form>

</section>

@push('scripts')
    {{-- چسب JS دیدگاه‌ها: لایک/دیسلایک (front.articles.comments.like) + بازکردن فرم پاسخ
         قراردادهای قدیمی: data-action / data-comment-id / data-type + توست سراسری قالب --}}
    <script>
        (function () {
            function vitFaNum(v) {
                return String(v).replace(/[0-9]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; });
            }

            /* لایک / دیسلایک دیدگاه */
            document.querySelectorAll('.vit-cact[data-action]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    fetch(btn.dataset.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ type: btn.dataset.type, comment_id: btn.dataset.commentId })
                    }).then(function (r) { return r.json(); }).then(function (res) {
                        if (!res || res.success === false) return;
                        var box = btn.closest('.cfoot');
                        if (!box) return;
                        box.querySelectorAll('.vit-cact[data-comment-id="' + btn.dataset.commentId + '"]').forEach(function (b) {
                            b.classList.toggle('liked', !!(res.liked && res.type === b.dataset.type));
                            var n = b.querySelector('span');
                            if (b.dataset.type === 'like' && n) n.textContent = vitFaNum(res.likes_count);
                            if (b.dataset.type === 'dislike' && n) n.textContent = vitFaNum(res.dislikes_count);
                        });
                        if (window.vitrinToast) {
                            window.vitrinToast(res.liked ? 'رأی شما ثبت شد' : 'رأی قبلی شما حذف شد', null);
                        }
                    }).catch(function () { /* بی‌صدا */ });
                });
            });

            /* بازکردن فرم پاسخ زیر دیدگاه مقصد */
            var replyForm = document.getElementById('reply-form');
            document.querySelectorAll('.cm-reply-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!replyForm) return;
                    var host = btn.closest('.cm');
                    if (!host) return;
                    replyForm.querySelector('[name="comment_id"]').value = btn.dataset.commentId || '';
                    var nameEl = replyForm.querySelector('.reply-user-name');
                    if (nameEl) nameEl.textContent = btn.dataset.userName || '';
                    host.appendChild(replyForm);
                    replyForm.hidden = false;
                    replyForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    var ta = replyForm.querySelector('textarea');
                    if (ta) ta.focus();
                });
            });

            /* لغو پاسخ */
            document.addEventListener('click', function (e) {
                if (e.target.closest('[data-reply-cancel]') && replyForm) {
                    replyForm.hidden = true;
                    replyForm.querySelector('[name="comment_id"]').value = '';
                }
            });
        })();
    </script>
@endpush
