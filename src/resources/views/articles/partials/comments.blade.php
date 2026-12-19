{{-- ============================================================
    NexusTheme — دیدگاه‌های مقاله (articles/partials/comments)
    فاز ۲۶۹ — بازطراحی مدرن + AJAX (ثبت و پاسخ بدون رفرش)
    زبان طراحی NEXSU: nx-sec-head + فرم nx-card با nx-input/nx-textarea +
    کارت‌های دیدگاه nxb-cm. قراردادهای AJAX قدیمی عیناً حفظ شده
    (idها، data-*ها و سلکتورهای JS با مارک‌آپ جدید هماهنگ شده‌اند).
    ============================================================ --}}
@php
    $vitLikedComments = json_decode(request()->cookie('comment_likes', '[]'), true);
    $vitMainComments  = $post->mainComments()->orderby('created_at', 'desc')->paginate(10)->withQueryString();

    /* فاز ۲۲ — اولویت: نام کامل پروفایل، سپس نام ثبت‌شدهٔ خود دیدگاه
       (مهمان/عضو بدون نام پروفایل)، در نهایت «ناشناس»؛ ?-> برای جلوگیری
       از وارنینگ read property on null وقتی رابطه خالی است */
    $vitCommentName = function ($vitC) {
        if ($vitC->user) return trim((string) $vitC->user->full_name) ?: ($vitC->name ?: 'ناشناس');
        return trim((string) ($vitC->admin?->full_name ?? '')) ?: ($vitC->name ?: 'ناشناس');
    };

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvColor = fn ($vitC) => $vitPalette[($vitC->id ?? 0) % count($vitPalette)];

    $vitAuthUser = auth('web')->user();
@endphp

<section id="comments" class="nx-section" x-data="vitComments()" aria-label="دیدگاه‌های مقاله">
    <div class="nx-sec-head">
        <div>
            <span class="nx-sec-tag">DISCUSSION</span>
            <h2 class="nx-sec-title">دیدگاه‌های کاربران (<span x-text="faNum(count)">{{ nexus_fa_num($post->acceptedComments()->count()) }}</span>)</h2>
            <p class="nx-sec-sub">دیدگاه خود را دربارهٔ «{{ $post->title }}» بنویسید</p>
        </div>
    </div>

    {{-- فرم ثبت دیدگاه — AJAX --}}
    <form id="comment-form" class="nxb-cm-form mt24" @submit.prevent="submitComment">
        @csrf
        {!! \App\Services\CommentProtection::hiddenFields() !!}
        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
            <div class="mt16">
                <x-captcha point="comments" />
            </div>
        @endif
        <div style="font-size:14px;font-weight:900;color:var(--text)">دیدگاه شما دربارهٔ این مقاله</div>
        <div class="nxb-frow mt16">
            <div class="nx-field">
                <label class="nx-label" for="commentName">نام شما <span style="color:var(--red,#ff4757)">*</span></label>
                {{-- فاز ۲۲ — همگام‌سازی فرانت/بک: برای کاربر عضو، نام کامل یا در نبودش
                     نام کاربری پیش‌پر می‌شود تا ستون name دیدگاه همیشه پر بماند و
                     پنل مدیریت (با فال‌بک جدید comment->name) هرگز خالی نبیند --}}
                <input class="nx-input" type="text" name="name" id="commentName"
                       value="{{ $vitAuthUser ? (trim((string) $vitAuthUser->fullname) ?: $vitAuthUser->username) : '' }}"
                       placeholder="مثلاً: علی رضایی" maxlength="60" required>
            </div>
            <div class="nx-field">
                <label class="nx-label" for="commentEmail">ایمیل (منتشر نمی‌شود)</label>
                <input class="nx-input" type="email" name="email" id="commentEmail" dir="ltr"
                       value="{{ $vitAuthUser ? ($vitAuthUser->email ?? '') : '' }}"
                       placeholder="you@example.com" maxlength="120">
            </div>
        </div>
        <div class="nx-field mt16">
            <label class="nx-label" for="commentContent">دیدگاه <span style="color:var(--red,#ff4757)">*</span></label>
            <textarea class="nx-input" name="content" id="commentContent" placeholder="نظرت را بنویس..." required></textarea>
        </div>
        <div class="nxb-cm-actions mt16">
            <span class="nxb-side-note" style="margin:0">فیلدهای نام و ایمیل برای کاربر مهمان اجباری است.</span>
            <button class="nx-btn nx-btn--primary" type="submit" :disabled="submitting">
                <span x-show="!submitting">ثبت دیدگاه <svg width="14" height="14"><use href="#i-send"/></svg></span>
                <span x-show="submitting" x-cloak>در حال ثبت...</span>
            </button>
        </div>
        <div x-show="message" x-cloak class="nxb-form-msg mt12"
             :style="success ? 'background:var(--green-soft,var(--volt-dim));color:var(--green,var(--volt))' : 'background:var(--red-soft,rgba(255,71,87,.12));color:var(--red,#ff4757)'"
             x-text="message"></div>
    </form>

    {{-- دیدگاه‌های در انتظار تاییدِ خود کاربر (از سشن) --}}
    @if($userPendingComments->count())
        <div class="mt24" id="user-pending-comments" style="display:flex;flex-direction:column;gap:12px">
            @foreach($userPendingComments as $comment)
                <div class="nxb-cm vit-cm-pending" id="comment-{{ $comment->id }}">
                    <span class="nxb-av" style="background:{{ $vitAvColor($comment) }}">{{ mb_substr($vitCommentName($comment), 0, 1) }}</span>
                    <div style="flex:1;min-width:0">
                        <div class="nxb-cmhead">
                            <span class="nxb-cname">{{ $vitCommentName($comment) }}</span>
                            <span class="nx-badge nx-badge--amber"><svg width="12" height="12"><use href="#i-clock"/></svg> در انتظار تایید</span>
                            <span class="nxb-cdate">{{ jdate($comment->created_at)->format('d F Y') }}</span>
                        </div>
                        <p class="nxb-ctext">{{ $comment->body }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- فهرست دیدگاه‌های تاییدشده — محتوا با AJAX به‌روز می‌شود --}}
    <div class="mt24" id="comments-list" style="display:flex;flex-direction:column;gap:12px">
        @forelse($vitMainComments as $comment)
            @include('front::articles.partials.comment-item', [
                'comment' => $comment,
                'vitCommentName' => $vitCommentName,
                'vitAvColor' => $vitAvColor,
                'vitLikedComments' => $vitLikedComments,
                'vitPalette' => $vitPalette,
            ])
        @empty
            <div class="nx-empty" style="padding:34px;flex-direction:column">
                <svg width="28" height="28"><use href="#i-chat"/></svg>
                <div class="nxb-empty-t">هنوز دیدگاهی ثبت نشده است.</div>
                <div class="nxb-empty-s">اولین نفر باشید؛ فرم بالا را پر کنید.</div>
            </div>
        @endforelse

        @include('front::partials.nexus-pagination', ['paginator' => $vitMainComments])
    </div>

    {{-- فرم پاسخ (AJAX) --}}
    <form id="reply-form" class="nxb-cm-form reply-form mt12" @submit.prevent="submitReply" hidden>
        @csrf
        <input type="hidden" name="comment_id" value="">
        <div style="font-size:13px;font-weight:900;color:var(--text)">پاسخ به: <span class="reply-user-name" style="color:var(--volt)"></span></div>
        <div class="nxb-frow mt16">
            <div class="nx-field">
                <label class="nx-label" for="replyName">نام شما <span style="color:var(--red,#ff4757)">*</span></label>
                {{-- فاز ۲۲ — همان فال‌بک فرم اصلی دیدگاه --}}
                <input class="nx-input" type="text" name="name" id="replyName"
                       value="{{ $vitAuthUser ? (trim((string) $vitAuthUser->fullname) ?: $vitAuthUser->username) : '' }}"
                       placeholder="مثلاً: علی رضایی" maxlength="60" required>
            </div>
            <div class="nx-field">
                <label class="nx-label" for="replyEmail">ایمیل</label>
                <input class="nx-input" type="email" name="email" id="replyEmail" dir="ltr"
                       value="{{ $vitAuthUser ? ($vitAuthUser->email ?? '') : '' }}"
                       placeholder="you@example.com" maxlength="120">
            </div>
        </div>
        <div class="nx-field mt16">
            <label class="nx-label" for="replyContent">پاسخ شما <span style="color:var(--red,#ff4757)">*</span></label>
            <textarea class="nx-input" name="content" id="replyContent" rows="3" placeholder="پاسختان را بنویسید ..." required></textarea>
        </div>
        <div class="nxb-cm-actions mt16">
            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-reply-cancel>لغو پاسخ</button>
            <button type="submit" class="nx-btn nx-btn--primary nx-btn--sm" :disabled="replying">
                <span x-show="!replying">ثبت پاسخ <svg width="14" height="14"><use href="#i-send"/></svg></span>
                <span x-show="replying" x-cloak>در حال ثبت...</span>
            </button>
        </div>
        <div x-show="replyMessage" x-cloak class="nxb-form-msg mt12"
             :style="replySuccess ? 'background:var(--green-soft,var(--volt-dim));color:var(--green,var(--volt))' : 'background:var(--red-soft,rgba(255,71,87,.12));color:var(--red,#ff4757)'"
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
                                    var repliesContainer = parentCm.querySelector('.nxb-cm-replies');
                                    if (!repliesContainer) {
                                        repliesContainer = document.createElement('div');
                                        repliesContainer.className = 'nxb-cm-replies';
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
                                var box = btn.closest('.nxb-cfoot');
                                if (!box) return;
                                box.querySelectorAll('.vit-cact[data-comment-id="' + btn.dataset.commentId + '"]').forEach(function (b) {
                                    b.classList.toggle('liked', !!(res.liked && res.type === b.dataset.type));
                                    var n = b.querySelector('span');
                                    if (b.dataset.type === 'like' && n) n.textContent = self.faNum(res.likes_count);
                                    if (b.dataset.type === 'dislike' && n) n.textContent = self.faNum(res.dislikes_count);
                                });
                                if (window.nxToast) {
                                    window.nxToast(res.liked ? 'رأی شما ثبت شد' : 'رأی قبلی شما حذف شد', null);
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
                            var host = btn.closest('.nxb-cm');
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
                        var box = btn.closest('.nxb-cfoot');
                        if (!box) return;
                        box.querySelectorAll('.vit-cact[data-comment-id="' + btn.dataset.commentId + '"]').forEach(function (b) {
                            b.classList.toggle('liked', !!(res.liked && res.type === b.dataset.type));
                            var n = b.querySelector('span');
                            if (b.dataset.type === 'like' && n) n.textContent = vitFaNum(res.likes_count);
                            if (b.dataset.type === 'dislike' && n) n.textContent = vitFaNum(res.dislikes_count);
                        });
                        if (window.nxToast) {
                            window.nxToast(res.liked ? 'رأی شما ثبت شد' : 'رأی قبلی شما حذف شد', null);
                        }
                    }).catch(function () {});
                });
            });

            var replyForm = document.getElementById('reply-form');
            document.querySelectorAll('.cm-reply-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!replyForm) return;
                    var host = btn.closest('.nxb-cm');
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
