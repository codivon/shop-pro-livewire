{{-- =====================================================================
    NexusTheme — کارت‌های پرسش و پاسخ محصول (کامپوننت مشترک) — زبان طراحی NEXSU
    ------------------------------------------------------------
    بازنویسی با مارک‌آپ NEXSU (کارت nx-qa-card + nx-qa-question +
    nx-qa-answer + nx-like). این فایل هم داخل front::components.comments
    رندر می‌شود و هم به‌تنهایی پاسخ AJAX (ProductController::getQuestionAjax
    با متغیر $questions) است؛ پس باید کامل و مستقل باشد.

    منطق قدیمی ۱۰۰٪ حفظ شده:
      • $questions (paginate 20) + پاسخ‌ها با
        $comment->comments()->where('status','accepted')->get()
      • نام کاربر/مهمان و نام پاسخ‌دهنده (کاربر سایت / ادمین) عیناً
      • jdate(%d %B %Y) و nl2br(htmlentities(body))
      • روت‌های لایک/دیسلایک front.comments.like|dislike + data-counter
      • دکمهٔ پاسخ با js-add-answer-btn / data-name / data-id
        (باید فرزند مستقیم کارت پرسش بماند — قرارداد اسکریپت میزبان)

    قراردادهای JS صفحهٔ میزبان (بازسازی DOM بعد از مرتب‌سازی ایجکسی —
    show.blade.php و download-product.blade.php → fetch
    front.products.getQuestions) عیناً پاس می‌شود:
      • .qa-article          → هر کارت پرسش
      • .question-body       → متن پرسش
      • .qa-question-meta    → خط متادیتا (کاربر + تاریخ)
      • .answer → p و .question-answer-name → متن و نام پاسخ‌دهنده
      • .btn-like.likes-count / .dislikes-count (data-action/data-counter
        + span شمارنده برای بروزرسانی زندهٔ عدد)
      • .paginationPager     → صفحه‌بندی (کامپوننت front::components.paginate)
      • .qa-list             → ظرف لیست (اسکریپت دانلودی آن را می‌خواند)
    ===================================================================== --}}
@php
    $vitQaPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
<ul class="nx-qa-list qa-list">
    @foreach($questions as $comment)
        <li>
            <div class="nx-card nx-card-pad nx-qa-card qa-article">
                <div class="nx-qa-question">
                    <svg><use href="#i-help"/></svg>
                    <div class="question-body">{!! nl2br(htmlentities($comment->body)) !!}</div>
                </div>
                {{-- قرارداد JS صفحهٔ میزبان: .qa-question-meta — کاربر + تاریخ (منطق قدیمی نام‌ها) --}}
                <span class="nx-qa-meta qa-question-meta">
                    <span class="nx-avatar nx-avatar--sm" style="background:{{ $vitQaPalette[($comment->id ?? 0) % count($vitQaPalette)] }}">؟</span>
                    <span>{{ @$comment->user->fullname ? 'کاربر '. option('info_site_title', 'او پی شاپ') : 'کاربر مهمان' }}</span>
                    <span>{{ jdate($comment->created_at)->format('%d %B %Y') }}</span>
                </span>

                {{-- پاسخ‌های تاییدشده — همان رابطهٔ قدیمی --}}
                @php
                    $child_comments = $comment->comments()->where('status', 'accepted')->get();
                @endphp
                @foreach($child_comments as $child_comment)
                    <div class="nx-qa-answer answer">
                        {{-- قرارداد JS صفحهٔ میزبان: .question-answer-name — نام پاسخ‌دهنده (منطق قدیمی) --}}
                        <div class="question-answer-name">
                            <span class="nx-badge nx-badge--volt">{{ @$child_comment->user->fullname ?  'کاربر '. option('info_site_title', 'او پی شاپ') : @$child_comment->admin->fullname }}</span>
                        </div>
                        <p>{!! nl2br(htmlentities($child_comment->body)) !!}</p>
                        {{-- لایک/دیسلایک پاسخ — روت‌ها و data-counter قدیمی + span شمارنده برای بروزرسانی زندهٔ JS --}}
                        <div class="nx-comments-likes nx-qa-vote-row">
                            <span class="nx-note">آیا این پاسخ مفید بود؟</span>
                            <button type="button" class="nx-like btn-like likes-count"
                                    data-action="{{ route('front.comments.like', ['comment' => $child_comment]) }}"
                                    data-counter="{{ $child_comment->likes_count }}">
                                <svg width="12" height="12"><use href="#i-check"/></svg> بله
                                <span>{{ nexus_fa_num($child_comment->likes_count) }}</span>
                            </button>
                            <button type="button" class="nx-like btn-like dislikes-count"
                                    data-action="{{ route('front.comments.dislike', ['comment' => $child_comment]) }}"
                                    data-counter="{{ $child_comment->dislikes_count }}">
                                <svg width="12" height="12"><use href="#i-x"/></svg> خیر
                                <span>{{ nexus_fa_num($child_comment->dislikes_count) }}</span>
                            </button>
                        </div>
                    </div>
                @endforeach

                {{-- دکمهٔ پاسخ — باید فرزند مستقیم کارت پرسش بماند (قرارداد اسکریپت میزبان) --}}
                @auth
                    <a class="nx-qa-reply js-add-answer-btn" role="button" tabindex="0"
                       data-name="{{ $comment->user->fullname }}" data-id="{{ $comment->id }}"><svg><use href="#i-chat"/></svg> به این پرسش پاسخ دهید</a>
                @else
                    <a class="nx-qa-reply js-add-answer-btn" role="button" tabindex="0"><svg><use href="#i-chat"/></svg> به این پرسش پاسخ دهید</a>
                @endauth

            </div>
        </li>
    @endforeach
</ul>
{{-- قرارداد JS صفحهٔ میزبان: بازسازی صفحه‌بندی از .paginationPager
     (لینک‌های page=N + فلش‌های rel=prev/next) — با کامپوننت nx --}}
<div class="paginationPager mt12">
    {{ $questions->links('front::components.paginate') }}
</div>
