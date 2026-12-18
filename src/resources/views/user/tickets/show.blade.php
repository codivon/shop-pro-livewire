@extends('front::user.layouts.master')

@section('pf-title', 'تیکت پشتیبانی')

@section('panel')

    {{-- مشاهده تیکت — زبان profile-ticket-detail.html قالب NEXSU (قلاب tk-* عیناً حفظ؛ گفت‌وگوی واقعی + فرم پاسخ) --}}
    <div class="tk-hero">
        <div class="tk-hero-top">
            <span class="tk-hero-ic"><svg class="ic"><use href="#i-headset"/></svg></span>
            <div class="tk-hero-t">
                <h2>{{ $ticket->subject }}</h2>
                <div class="tkmeta">
                    <span><svg class="ic ic12" style="width:12px;height:12px"><use href="#i-file"/></svg> کد تیکت: <b>{{ nexus_fa_num($ticket->id) }}</b></span>
                    <span>ثبت: {{ nexus_fa_num(jdate($ticket->created_at)->format('%d %B %Y')) }}</span>
                </div>
            </div>
            <div class="tk-hero-chips">
                @switch($ticket->status)
                    @case('pending')
                        <span class="tk-chip"><svg class="ic"><use href="#i-clock"/></svg> در انتظار پاسخ</span>
                        @break
                    @case('answered')
                        <span class="tk-chip"><svg class="ic"><use href="#i-check"/></svg> پاسخ داده شده</span>
                        @break
                    @case('open')
                        <span class="tk-chip"><svg class="ic"><use href="#i-chat"/></svg> باز</span>
                        @break
                    @default
                        <span class="tk-chip"><svg class="ic"><use href="#i-check"/></svg> بسته</span>
                @endswitch
                <span class="tk-chip">{{ $ticket->priorityText() }}</span>
            </div>
        </div>
    </div>

    <div class="tk-grid">
        {{-- ستون گفت‌وگو --}}
        <div class="tk-main">
            <div class="tk-chat">
                <div class="tk-chat-head">
                    <span class="tk-agent"><svg class="ic"><use href="#i-headset"/></svg></span>
                    <div>
                        <b>گفت‌وگوی تیکت {{ nexus_fa_num($ticket->id) }}</b>
                        <small><svg class="ic"><use href="#i-help"/></svg> پاسخ پشتیبانی در همین گفت‌وگو ثبت می‌شود</small>
                    </div>
                </div>

                <div class="tk-msgs">
                    {{-- Messages — همان حلقهٔ قدیمی با پارشال message.blade.php --}}
                    @foreach ($ticket->messages()->oldest()->get() as $message)
                        @if ($loop->first)
                            <span class="tk-day">{{ nexus_fa_num(jdate($message->created_at)->format('%d %B %Y')) }}</span>
                        @endif

                        @if ($message->admin_id)
                            @include('front::user.tickets.partials.message', ['own' => false])
                        @else
                            @include('front::user.tickets.partials.message', ['own' => true])
                        @endif
                    @endforeach
                </div>

                {{-- فرم پاسخ واقعی — route('front.tickets.update') PUT --}}
                <form id="ticket-update-form" data-redirect="{{ route('front.tickets.show', ['ticket' => $ticket]) }}"
                      action="{{ route('front.tickets.update', ['ticket' => $ticket]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    {{-- فاز ۱۴ — پیش‌نمایش فایل/تصویر انتخاب‌شده قبل از ارسال --}}
                    <div class="nx-file-preview" id="tk-files-preview" hidden></div>
                    <div class="tk-compose">
                        <label class="tk-at" for="tk-files" aria-label="پیوست فایل" style="cursor:pointer">
                            <svg class="ic"><use href="#i-download"/></svg>
                        </label>
                        <input type="file" id="tk-files" name="upload_files[]" multiple accept="image/png,image/jpeg,.zip" style="display:none"
                               data-nx-file-preview="tk-files-preview">
                        <textarea rows="1" name="message" placeholder="پیام خود را بنویسید..." aria-label="متن پیام"></textarea>
                        <button type="submit" class="tk-send" aria-label="ارسال پیام"><svg class="ic"><use href="#i-send"/></svg></button>
                    </div>
                    <div class="tk-hint"><svg class="ic ic12"><use href="#i-help"/></svg> پاسخ شما در همین گفت‌وگو ثبت می‌شود؛ برای پیوست فایل از دکمه گیره استفاده کنید (حداکثر ۵ مگابایت).</div>
                </form>
            </div>
        </div>

        {{-- ستون کناری --}}
        <aside class="tk-aside">
            <div class="tk-acard">
                <h3><svg class="ic"><use href="#i-help"/></svg> اطلاعات تیکت</h3>
                <div class="tk-rows">
                    <div class="tk-row"><span>کد تیکت</span><b>{{ nexus_fa_num($ticket->id) }}</b></div>
                    <div class="tk-row"><span>موضوع</span><b>{{ $ticket->subject }}</b></div>
                    <div class="tk-row"><span>اولویت</span><b>{{ $ticket->priorityText() }}</b></div>
                    <div class="tk-row">
                        <span>وضعیت</span>
                        <b>
                            @switch($ticket->status)
                                @case('pending') در انتظار پاسخ @break
                                @case('answered') پاسخ داده شده @break
                                @case('open') باز @break
                                @default بسته
                            @endswitch
                        </b>
                    </div>
                    <div class="tk-row"><span>تاریخ ثبت</span><b>{{ nexus_fa_num(jdate($ticket->created_at)->format('%d %B %Y')) }}</b></div>
                </div>
            </div>
            <div class="tk-acard">
                <h3><svg class="ic"><use href="#i-headset"/></svg> راه‌های دیگر</h3>
                <div class="tk-rows">
                    <div class="tk-row"><span>گفت‌وگوی آنلاین</span><b class="green">۲۴ ساعته</b></div>
                </div>
                <a class="nx-btn nx-btn--ghost nx-btn--block mt10" href="{{ route('front.tickets.index') }}"><svg width="16" height="16"><use href="#i-chevr"/></svg> بازگشت به لیست تیکت‌ها</a>
            </div>
        </aside>
    </div>

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* ارسال آجاکسی پاسخ — همان رفتار قدیمی (پاسخ success سپس ریدایرکت data-redirect) */
            var form = document.getElementById('ticket-update-form');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!form.querySelector('textarea[name="message"]').value.trim()) { return; }
                var btn = form.querySelector('.tk-send');
                if (btn) btn.disabled = true;
                fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) {
                        if (r.ok) { /* فاز ۵ — بدون رفرش: ناوبری نرم پنل */ if (window.nexusPanelNavigate) { window.nexusPanelNavigate(form.getAttribute('data-redirect')); } else { window.location.href = form.getAttribute('data-redirect'); } return null; }
                        return r.json().catch(function () { return null; }).then(function (d) {
                            var msg = (d && d.message) ? d.message : 'ثبت پیام ناموفق بود.';
                            if (d && d.errors) { var first = Object.values(d.errors)[0]; if (first && first[0]) msg = first[0]; }
                            if (window.nxToast) { window.nxToast(msg); } else { alert(msg); }
                            if (btn) btn.disabled = false;
                        });
                    })
                    .catch(function () { if (btn) btn.disabled = false; });
            });

            /* اسکرول به آخرین پیام */
            var box = document.querySelector('.tk-msgs');
            if (box) { box.scrollTop = box.scrollHeight; }
        })();
    </script>
@endpush
