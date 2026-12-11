{{-- ============================================================
    VITRIN Theme — دیدگاه‌های مقاله (articles/partials/comments)
    فاز ۲۶۹ — بازطراحی مدرن + AJAX (ثبت و پاسخ بدون رفرش)
    ============================================================ --}}
@php
    $vitLikedComments = json_decode(request()->cookie('comment_likes', '[]'), true);
    $vitMainComments  = $post->mainComments()->orderby('created_at', 'desc')->paginate(10)->withQueryString();

    $vitCommentName = function ($vitC) {
        if ($vitC->user) return $vitC->user->full_name ?? 'ناشناس';
        return $vitC->admin->full_name ?? ($vitC->name ?? 'ناشناس');
    };

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvColor = fn ($vitC) => $vitPalette[($vitC->id ?? 0) % count($vitPalette)];

    $vitAuthUser = auth('web')->user();
@endphp

<section id="comments" class="sec reveal" x-data="vitComments()">
    <div class="sec-head">
        <div class="row g10">
            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-chat"/></svg></span>
            <div>
                <h2 class="sec-title">دیدگاه‌های کاربران (<span x-text="faNum(count)">{{ vitrin_fa_num($post->acceptedComments()->count()) }}</span>)</h2>
                <div class="sec-sub">دیدگاه خود را دربارهٔ «{{ $post->title }}» بنویسید</div>
            </div>
        </div>
    </div>

    {{-- فرم ثبت دیدگاه — AJAX --}}
    <form id="comment-form" class="cm-form mt20" @submit.prevent="submitComment">
        @csrf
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
            <button class="btn btn-red" type="submit" :disabled="submitting">
                <span x-show="!submitting">ثبت دیدگاه <svg class="ic ic14"><use href="#i-send"/></svg></span>
                <span x-show="submitting" x-cloak>در حال ثبت...</span>
            </button>
        </div>
        <div x-show="message" x-cloak class="mt8 fs12 fw7 p10 r10"
             :style="success ? 'background:var(--green-soft,#e6f7ee);color:var(--green,#0e9f6e)' : 'background:var(--red-soft,#fdecef);color:var(--red,#e62e4d)'"
             x-text="message"></div>
    </form>

    {{-- دیدگاه‌های در انتظار تاییدِ خود کاربر (از سشن) --}}
    @if($userPendingComments->count())
        <div class="mt20" id="user-pending-comments">
            @foreach($userPendingComments as $comment)
                <div class="cm vit-cm-pending" id="comment-{{ $comment->id }}">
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

    {{-- فهرست دیدگاه‌های تاییدشده — محتوا با AJAX به‌روز می‌شود --}}
    <div class="mt20" id="comments-list">
        @forelse($vitMainComments as $comment)
            @include('front::articles.partials.comment-item', [
                'comment' => $comment,
                'vitCommentName' => $vitCommentName,
                'vitAvColor' => $vitAvColor,
                'vitLikedComments' => $vitLikedComments,
                'vitPalette' => $vitPalette,
            ])
        @empty
            <div class="card p24 tc">
                <svg class="ic ic28 sub"><use href="#i-chat"/></svg>
                <div class="fs13 fw8 mt8">هنوز دیدگاهی ثبت نشده است.</div>
                <div class="fs11 sub mt4">اولین نفر باشید؛ فرم بالا را پر کنید.</div>
            </div>
        @endforelse

        @include('front::partials.vitrin-pagination', ['paginator' => $vitMainComments])
    </div>

    {{-- فرم پاسخ (AJAX) --}}
    <form id="reply-form" class="cm-form reply-form mt12" @submit.prevent="submitReply" hidden>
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
            <textarea class="inp" name="content" id="replyContent" rows="3" placeholder="پاسختان را بنویسید ..." required></textarea>
        </div>
        <div class="row between g8 mt12">
            <button type="button" class="btn btn-ghost btn-sm" data-reply-cancel>لغو پاسخ</button>
            <button type="submit" class="btn btn-red btn-sm" :disabled="replying">
                <span x-show="!replying">ثبت پاسخ <svg class="ic ic14"><use href="#i-send"/></svg></span>
                <span x-show="replying" x-cloak>در حال ثبت...</span>
            </button>
        </div>
        <div x-show="replyMessage" x-cloak class="mt8 fs12 fw7 p10 r10"
             :style="replySuccess ? 'background:var(--green-soft,#e6f7ee);color:var(--green,#0e9f6e)' : 'background:var(--red-soft,#fdecef);color:var(--red,#e62e4d)'"
             x-text="replyMessage"></div>
    </form>
</section>

@push('scripts')
    <script>
        function vitComments() {
            return {
                count: {{ $post->acceptedComments()->count() }},
                submitting: false,
                success: false,
                message: '',
                replying: false,
                replySuccess: false,
                replyMessage: '',

                faNum(n) {
                    return String(n).replace(/[0-9]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; });
                },

                submitComment() {
                    var form = document.getElementById('comment-form');
                    var data = new FormData(form);
                    this.submitting = true;
                    this.message = '';
                    fetch('{{ route("front.articles.comments.store", $post) }}', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: data
                    }).then(function (r) { return r.json(); }).then(function (res) {
                        if (res.success) {
                            this.success = true;
                            this.message = res.message || 'دیدگاه شما ثبت شد و در انتظار تایید است.';
                            this.count++;
                            form.querySelector('[name="content"]').value = '';
                            if (res.html) {
                                var list = document.getElementById('comments-list');
                                var tmp = document.createElement('div');
                                tmp.innerHTML = res.html;
                                var newCm = tmp.firstChild;
                                if (list.firstChild) {
                                    list.insertBefore(newCm, list.firstChild);
                                } else {
                                    list.appendChild(newCm);
                                }
                                newCm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                this.bindCommentActions(newCm);
                            }
                        } else if (res.errors) {
                            this.success = false;
                            var first = Object.values(res.errors)[0];
                            this.message = Array.isArray(first) ? first[0] : first;
                        } else if (res.message) {
                            this.success = false;
                            this.message = res.message;
                        }
                    }.bind(this)).catch(function () {
                        this.success = false;
                        this.message = 'خطا در ارتباط با سرور.';
                    }.bind(this)).finally(function () {
                        this.submitting = false;
                    }.bind(this));
                },

                submitReply() {
                    var form = document.getElementById('reply-form');
                    var data = new FormData(form);
                    this.replying = true;
                    this.replyMessage = '';
                    fetch('{{ route("front.articles.comments.reply") }}', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: data
                    }).then(function (r) { return r.json(); }).then(function (res) {
                        if (res.success) {
                            this.replySuccess = true;
                            this.replyMessage = res.message || 'پاسخ شما ثبت شد و در انتظار تایید است.';
                            form.querySelector('[name="content"]').value = '';
                            if (res.html) {
                                var parentCm = document.getElementById('comment-' + form.querySelector('[name="comment_id"]').value);
                                if (parentCm) {
                                    var repliesContainer = parentCm.querySelector('.cm-replies');
                                    if (!repliesContainer) {
                                        repliesContainer = document.createElement('div');
                                        repliesContainer.className = 'cm-replies';
                                        parentCm.appendChild(repliesContainer);
                                    }
                                    var tmp = document.createElement('div');
                                    tmp.innerHTML = res.html;
                                    repliesContainer.appendChild(tmp.firstChild);
                                    this.bindCommentActions(repliesContainer.lastElementChild);
                                }
                            }
                            setTimeout(function () { form.hidden = true; this.replyMessage = ''; }.bind(this), 2000);
                        } else if (res.errors) {
                            this.replySuccess = false;
                            var first = Object.values(res.errors)[0];
                            this.replyMessage = Array.isArray(first) ? first[0] : first;
                        } else if (res.message) {
                            this.replySuccess = false;
                            this.replyMessage = res.message;
                        }
                    }.bind(this)).catch(function () {
                        this.replySuccess = false;
                        this.replyMessage = 'خطا در ارتباط با سرور.';
                    }.bind(this)).finally(function () {
                        this.replying = false;
                    }.bind(this));
                },

                bindCommentActions(root) {
                    if (!root) return;
                    var self = this;
                    root.querySelectorAll('.vit-cact[data-action]').forEach(function (btn) {
                        if (btn._vitBound) return;
                        btn._vitBound = true;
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
                                    if (b.dataset.type === 'like' && n) n.textContent = self.faNum(res.likes_count);
                                    if (b.dataset.type === 'dislike' && n) n.textContent = self.faNum(res.dislikes_count);
                                });
                                if (window.vitrinToast) {
                                    window.vitrinToast(res.liked ? 'رأی شما ثبت شد' : 'رأی قبلی شما حذف شد', null);
                                }
                            }).catch(function () {});
                        });
                    });

                    root.querySelectorAll('.cm-reply-btn').forEach(function (btn) {
                        if (btn._vitBound) return;
                        btn._vitBound = true;
                        btn.addEventListener('click', function () {
                            var replyForm = document.getElementById('reply-form');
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
                }
            };
        }

        (function () {
            function vitFaNum(v) {
                return String(v).replace(/[0-9]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; });
            }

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
                    }).catch(function () {});
                });
            });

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

            document.addEventListener('click', function (e) {
                if (e.target.closest('[data-reply-cancel]') && replyForm) {
                    replyForm.hidden = true;
                    replyForm.querySelector('[name="comment_id"]').value = '';
                }
            });
        })();
    </script>
@endpush
