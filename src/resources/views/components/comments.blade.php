{{-- =====================================================================
    NexusTheme — بخش پرسش و پاسخ محصول (کامپوننت مشترک) — زبان طراحی قالب NEXSU
    ------------------------------------------------------------
    بازنویسی با مارک‌آپ NEXSU (nx-qa-head + فرم nx-textarea/nx-btn +
    نوار مرتب‌سازی nx-qa-sort + کارت‌های nx-qa-card). کلاس‌های متصل به JS
    (قرارداد اسکریپت درون‌خطی صفحهٔ میزبان: show و download-product) عیناً
    حفظ شده‌اند:
    #comments-form / .comment-replay-to / .reply-user-name / لینک لغو پاسخ /
    input[name=comment_id] / textarea[name=body] / .comment-submit-btn /
    ul#myTab > li.nav-item[data-id] > a.nav-link (با کلاس وضعیت is-on|active) /
    #product-comment-list
    روت و منطق قدیمی: action={{ $route_link }} + @csrf + حفاظت
    ربات‌گیر + کپچای اختیاری + گارد عضویت برای ثبت پرسش.
    در صفحهٔ محصول include می‌شود:
    @include('front::components.comments', ['model' => $product,
        'route_link' => route('front.product.comments', ...), 'message' => ...])
    ===================================================================== --}}
<div class="nx-qa-head">
    <span style="width:38px;height:38px;border-radius:12px;background:var(--cyan-dim);color:var(--cyan);display:grid;place-items:center;flex-shrink:0"><svg width="17" height="17"><use href="#i-help"/></svg></span>
    <div>
        <h2 style="font-size:14px;font-weight:900;margin:0">پرسش و پاسخ</h2>
        <div class="nx-note">سوال خود را دربارهٔ «{{ $product->title }}» بپرسید</div>
    </div>
</div>

@auth
    <form id="comments-form" class="mt12" action="{{ $route_link }}" method="post">
        @csrf
        {{-- نوار «در حال پاسخ به» — توسط اسکریپت میزبان پر/نمایش می‌شود
             (استایل: nx-comment-replay؛ نمایش/پنهان با همان inline style قدیمی) --}}
        <div class="comment-replay-to nx-comment-replay" style="display: none">
            <div class="flex aic g8" style="font-size:11.5px;font-weight:800">
                <span>در حال پاسخ به: <b class="reply-user-name"></b></span>
                <a href="javasript:void(0)" style="color:var(--red);cursor:pointer"><svg width="12" height="12" style="vertical-align:-2px"><use href="#i-x"/></svg> لغو پاسخ</a>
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
        <div class="nx-field mt12">
            <label class="nx-label" for="comment-body-input">متن پرسش <b style="color:var(--red)">*</b></label>
            <textarea name="body" id="comment-body-input" title="متن سوال"
                      placeholder="پرسش خود را به‌صورت واضح و کامل بنویسید…"
                      class="nx-textarea" rows="4" required></textarea>
        </div>
        <div class="flex aic jbc g8 wrap-f mt12">
            <span class="nx-note">پس از تایید مدیر، پرسش و پاسخ‌هایش در همین بخش نمایش داده می‌شود.</span>
            <button type="submit" class="nx-btn nx-btn--primary nx-btn--sm comment-submit-btn"><svg width="14" height="14"><use href="#i-send"/></svg> ثبت پرسش</button>
        </div>
    </form>
@else
    <a href="{{ route('login') }}" class="nx-btn nx-btn--ghost nx-btn--block mt12">
        <svg width="15" height="15"><use href="#i-user"/></svg>
        برای ثبت پرسش و پاسخ، باید وارد حساب کاربری شوید
    </a>
@endauth

@if(count($questions))
    <div class="mt16">
        {{-- مرتب‌سازی پرسش‌ها — قرارداد JS قدیمی (li.nav-item[data-id] + a.nav-link) --}}
        <div class="nx-qa-sort">
            <span class="sl">مرتب‌سازی پرسش‌ها بر اساس:</span>
            <ul class="flex g8" id="myTab" role="tablist" style="list-style:none;padding:0;margin:0;flex-wrap:wrap">
                <li class="nav-item" data-id="new">
                    <a class="nav-link nx-chip is-on active" id="Newscomments-tab"
                       role="tab" aria-controls="Newscomments" aria-selected="true">جدیدترین پرسش‌ها</a>
                </li>
                <li class="nav-item" data-id="moreLike">
                    <a class="nav-link nx-chip" id="Usefulcomments-tab"
                       role="tab" aria-controls="Usefulcomments" aria-selected="false">مفیدترین پرسش‌ها</a>
                </li>
            </ul>
        </div>

        <div id="product-comment-list" class="nx-clamp mt12">
            @include('front::components.question-answer-data')
        </div>
    </div>
@else
    <div class="nx-empty mt16" style="padding:26px 20px">
        <svg><use href="#i-help"/></svg>
        <b>{{ $message ?? 'هنوز پرسشی برای این محصول ثبت نشده است. اولین نفر باشید!' }}</b>
    </div>
@endif
