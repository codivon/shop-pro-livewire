{{-- =====================================================================
    VITRIN Theme — کارت‌های پرسش و پاسخ محصول (کامپوننت مشترک)
    ------------------------------------------------------------
    بازنویسی با مارک‌آپ ویترین (کارت .article + آواتار + پاسخ‌ها با
    .cm-replies/.cm + لایک/دیسلایک .comments-likes).
    این فایل هم داخل front::components.comments رندر می‌شود و هم
    به‌تنهایی پاسخ AJAX (ProductController::getQuestionAjax با
    متغیر $questions) است؛ پس باید کامل و مستقل باشد.

    منطق قدیمی ۱۰۰٪ حفظ شده:
      • $questions (paginate 20) + پاسخ‌ها با
        $comment->comments()->where('status','accepted')->get()
      • نام کاربر/مهمان و نام پاسخ‌دهنده (کاربر سایت / ادمین) عیناً
      • jdate(%d %B %Y) و nl2br(htmlentities(body))
      • روت‌های لایک/دیسلایک front.comments.like|dislike + data-counter
      • دکمهٔ پاسخ با js-add-answer-btn / data-name / data-id
        (باید فرزند مستقیم .article بماند — قرارداد comments.js)

    قراردادهای JS صفحهٔ show (بازسازی DOM بعد از مرتب‌سازی ایجکسی —
    show.blade.php → fetch front.products.getQuestions) عیناً پاس می‌شود:
      • .article.qa-article   → هر پرسش
      • .question-body        → متن پرسش
      • .qa-question-meta     → خط متادیتا (کاربر + تاریخ)
      • .answer → p و .question-answer-name → متن و نام پاسخ‌دهنده
      • .btn-like.likes-count / .dislikes-count (data-action/data-counter
        + span شمارنده برای بروزرسانی زندهٔ عدد)
      • .paginationPager      → صفحه‌بندی (کامپوننت front::components.paginate)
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
                                {{-- قرارداد JS صفحهٔ show: .qa-question-meta — کاربر + تاریخ (منطق قدیمی نام‌ها) --}}
                                <span class="qa-question-meta"
                                      style="display:inline-flex;align-items:center;gap:12px;flex-wrap:wrap;font-size:11px;color:var(--sub);font-weight:700">
                                    <span>{{ @$comment->user->fullname ? 'کاربر '. option('info_site_title', 'او پی شاپ') : 'کاربر مهمان' }}</span>
                                    <span>{{ jdate($comment->created_at)->format('%d %B %Y') }}</span>
                                </span>
                            </div>
                            <div class="question-body ctext" style="font-size:12.5px;font-weight:800;color:var(--ink);line-height:2;margin-top:6px">
                                {!! nl2br(htmlentities($comment->body)) !!}
                            </div>
                        </div>
                    </div>

                    {{-- پاسخ‌های تاییدشده — همان رابطهٔ قدیمی --}}
                    @php
                        $child_comments = $comment->comments()->where('status', 'accepted')->get();
                    @endphp
                    @foreach($child_comments as $child_comment)
                        <div class="cm-replies answer qa-answer mt12"
                             style="background:var(--soft);border-radius:14px;padding:12px 14px">
                            <div class="cm">
                                <span class="avatar av-32 shrink0" style="background:var(--grad-red)">پ</span>
                                <div class="grow">
                                    {{-- قرارداد JS صفحهٔ show: .question-answer-name — نام پاسخ‌دهنده (منطق قدیمی) --}}
                                    <div class="question-answer-name" style="font-size:11px;font-weight:800">
                                        <span class="badge b-soft-gold">{{ @$child_comment->user->fullname ?  'کاربر '. option('info_site_title', 'او پی شاپ') : @$child_comment->admin->fullname }}</span>
                                    </div>
                                    <p class="ctext" style="margin-top:6px;font-size:12px;line-height:2;color:var(--ink)">
                                        {!! nl2br(htmlentities($child_comment->body)) !!}
                                    </p>
                                    {{-- لایک/دیسلایک پاسخ — روت‌ها و data-counter قدیمی + span شمارنده برای بروزرسانی زندهٔ JS --}}
                                    <div class="cfoot comments-likes" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:8px">
                                        <span class="fs11 sub">آیا این پاسخ مفید بود؟</span>
                                        <button type="button" class="btn-like likes-count cact"
                                                data-action="{{ route('front.comments.like', ['comment' => $child_comment]) }}"
                                                data-counter="{{ $child_comment->likes_count }}"
                                                style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:800;color:var(--green);cursor:pointer">
                                            <svg class="ic ic14"><use href="#i-thumbup"/></svg> بله
                                            <span>{{ vitrin_fa_num($child_comment->likes_count) }}</span>
                                        </button>
                                        <button type="button" class="btn-like dislikes-count cact"
                                                data-action="{{ route('front.comments.dislike', ['comment' => $child_comment]) }}"
                                                data-counter="{{ $child_comment->dislikes_count }}"
                                                style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:800;color:var(--red);cursor:pointer">
                                            <svg class="ic ic14"><use href="#i-thumbdown"/></svg> خیر
                                            <span>{{ vitrin_fa_num($child_comment->dislikes_count) }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- دکمهٔ پاسخ — باید فرزند مستقیم .article بماند (قرارداد comments.js صفحهٔ show) --}}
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
{{-- قرارداد JS صفحهٔ show: بازسازی صفحه‌بندی از .paginationPager
     (لینک‌های page=N + فلش‌های rel=prev/next) — با کامپوننت .pagination قالب --}}
<div class="paginationPager mt20">
    {{ $questions->links('front::components.paginate') }}
</div>
