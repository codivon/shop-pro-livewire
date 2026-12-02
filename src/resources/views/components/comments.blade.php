{{-- =====================================================================
    VITRIN Theme — بخش پرسش و پاسخ محصول (کامپوننت مشترک)
    ------------------------------------------------------------
    بازنویسی با مارک‌آپ قالب ویترین (sec-head + فرم cm-form + کارت‌های
    cm شکل). کلاس‌های متصل به JS (comments.js) عیناً حفظ شده‌اند:
    #comments-form / .comment-replay-to / input[name=comment_id] /
    textarea[name=body] / .comment-submit-btn
    روت و منطق قدیمی: action={{ $route_link }} + @csrf + حفاظت
    ربات‌گیر + کپچای اختیاری + گارد عضویت برای ثبت پرسش.
    در صفحهٔ محصول include می‌شود:
    @include('front::components.comments', ['model' => $product,
        'route_link' => route('front.product.comments', ...), 'message' => ...])
    ===================================================================== --}}
<div class="sec-head">
    <div class="row g10">
        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-help"/></svg></span>
        <div>
            <h2 class="sec-title">پرسش و پاسخ</h2>
            <div class="sec-sub">سوال خود را دربارهٔ «{{ $product->title }}» بپرسید</div>
        </div>
    </div>
</div>

@auth
    <form id="comments-form" class="cm-form" action="{{ $route_link }}" method="post">
        @csrf
        {{-- نوار «در حال پاسخ به» — توسط comments.js پر/نمایش می‌شود --}}
        <div class="comment-replay-to" style="display: none">
            <div class="row g8 fs12 fw7 mt12">
                <span>در حال پاسخ به: <b class="reply-user-name"></b></span>
                <a href="javasript:void(0)" class="red row g4"><svg class="ic ic12"><use href="#i-x"/></svg> لغو پاسخ</a>
            </div>
        </div>
        <input type="hidden" name="comment_id">
        {{-- حفاظت ربات‌گیر (تلهٔ زمان/هانی‌پات) + کپچای اختیاری — منطق قدیمی --}}
        {!! \App\Services\CommentProtection::hiddenFields() !!}
        @if(\App\Services\SecuritySettings::captchaEnabled('comments'))
            <div class="mt12">
                <x-captcha point="comments" />
            </div>
        @endif
        <div class="field mt12">
            <label>متن پرسش <span class="red">*</span></label>
            <textarea name="body" title="متن سوال"
                      placeholder="پرسش خود را به‌صورت واضح و کامل بنویسید…"
                      class="inp" required></textarea>
        </div>
        <div class="row between g8 wrap-f mt12">
            <span class="fs11 sub">پس از تایید مدیر، پرسش و پاسخ‌هایش در همین بخش نمایش داده می‌شود.</span>
            <button type="submit" class="btn btn-red comment-submit-btn"><svg class="ic ic16"><use href="#i-send"/></svg> ثبت پرسش</button>
        </div>
    </form>
@else
    <a href="{{ route('login') }}" class="btn btn-ghost btn-block mt12">
        <svg class="ic ic16"><use href="#i-info"/></svg>
        برای ثبت پرسش و پاسخ، باید وارد حساب کاربری شوید
    </a>
@endauth

@if(count($questions))
    <div class="mt20">
        {{-- مرتب‌سازی پرسش‌ها — قرارداد JS قدیمی (li[data-id] + a.nav-link) --}}
        <div class="sortbar">
            <span class="sl">مرتب‌سازی پرسش‌ها بر اساس:</span>
            <ul class="row g8" id="myTab" role="tablist" style="list-style:none;padding:0;margin:0">
                <li class="nav-item" data-id="new">
                    <a class="nav-link chip chip-sm on active" id="Newscomments-tab" data-toggle="tab"
                       role="tab" aria-controls="Newscomments" aria-selected="true">جدیدترین پرسش‌ها</a>
                </li>
                <li class="nav-item" data-id="moreLike">
                    <a class="nav-link chip chip-sm" id="Usefulcomments-tab" data-toggle="tab"
                       role="tab" aria-controls="Usefulcomments" aria-selected="false">مفیدترین پرسش‌ها</a>
                </li>
            </ul>
        </div>

        <div id="product-comment-list" class="vit-clamp vit-clamped">
            @include('front::components.question-answer-data')
        </div>
    </div>
@else
    <div class="card p24 tc mt20">
        <svg class="ic ic28 sub"><use href="#i-help"/></svg>
        <div class="fs13 fw8 mt8">{{ $message ?? 'هنوز پرسشی برای این محصول ثبت نشده است. اولین نفر باشید!' }}</div>
    </div>
@endif
