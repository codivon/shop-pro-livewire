@extends('front::user.layouts.master')

@section('pf-title', 'پیام‌ها و اطلاعیه‌ها')

@section('panel')

    {{-- پیام‌ها و اطلاعیه‌ها — مارک‌آپ pf-ticket/pf-notif قالب ویترین + دیتای واقعی + مودال جزئیات آجاکسی --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-bell"/></svg></span>
        <div>
            <h2>{{ trans('front::messages.profile.all-message') }}</h2>
            <p>مشاهده و مدیریت پیام‌های دریافتی شما</p>
        </div>
    </div>

    @php
        // Pre-compute statuses in one pass — همان منطق قدیمی
        $statuses = [];
        $unreadOnPage = 0;
        foreach ($messages as $m) {
            $it = $m->items()->first();
            $st = $it ? $it->status : 'unseen';
            $statuses[$m->id] = $st;
            if ($st !== 'seen') { $unreadOnPage++; }
        }
    @endphp

    <div class="row g10 mb12 wrap-f">
        <span class="chip"><b>{{ vitrin_fa_num($messages->total()) }}</b> پیام</span>
        @if($unreadOnPage > 0)
            <span class="chip" style="background:var(--red-soft);color:var(--red)"><b>{{ vitrin_fa_num($unreadOnPage) }}</b> خوانده‌نشده</span>
        @else
            <span class="chip" style="background:var(--green-soft);color:var(--green)">همه خوانده‌شده</span>
        @endif
    </div>

    @if($messages->count())
        @foreach ($messages as $message)
            @php
                $status = $statuses[$message->id] ?? 'unseen';
                $isUnread = $status !== 'seen';
            @endphp
            <a class="pf-ticket" href="#" data-message-detail="{{ route('front.messages.show', ['message' => $message]) }}" onclick="return false;">
                <span class="tico @if($isUnread) soft-red @else soft-green @endif">
                    <svg class="ic ic20"><use href="#i-{{ $isUnread ? 'mail' : 'checkc' }}"/></svg>
                </span>
                <div class="grow">
                    <b>{{ $message->title }}</b>
                    <div class="tmeta ltr">{{ vitrin_fa_num(jdate($message->created_at)) }}</div>
                </div>
                <span class="badge @if($isUnread) b-soft-red @else b-soft-green @endif">
                    <span class="dot" style="width:7px;height:7px;border-radius:50%;background:currentColor;display:inline-block"></span>
                    @if($isUnread) دیده‌نشده @else دیده‌شده @endif
                </span>
                <span class="fs11 fw8 sub row g4">{{ trans('front::messages.profile.show') }} <svg class="ic ic14"><use href="#i-chevl"/></svg></span>
            </a>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $messages])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-mail"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">{{ trans('front::messages.wallet.there-is-nothing-to-show') }}</h6>
            <p class="fs11 fw7" style="margin-top:6px">پیام جدیدی برای شما ثبت نشده است.</p>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* جزئیات پیام — همان endpoint قدیمی route('front.messages.show') که پارشال HTML برمی‌گرداند
               و آیتم را «دیده‌شده» می‌کند */
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-message-detail]');
                if (!btn) return;
                e.preventDefault();
                fetch(btn.getAttribute('data-message-detail'), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        var ov = document.createElement('div');
                        ov.className = 'rv-ov on';
                        ov.innerHTML = '<div class="rv-modal" style="width:min(560px,94vw)">' +
                            '<div class="rv-head"><b class="rv-title">{{ trans('front::messages.profile.message-details') }}</b>' +
                            '<button type="button" class="rv-x" data-x aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button></div>' +
                            '<div class="rv-body">' + html + '</div></div>';
                        document.body.appendChild(ov);
                        document.documentElement.style.overflow = 'hidden';
                        function close() { ov.remove(); document.documentElement.style.overflow = ''; }
                        ov.addEventListener('click', function (ev) { if (ev.target === ov) close(); });
                        ov.querySelector('[data-x]').addEventListener('click', close);
                        /* آیتم حالا دیده‌شده است — بج کارت را به‌روز کن */
                        var badge = btn.querySelector('.badge');
                        if (badge) {
                            badge.classList.remove('b-soft-red');
                            badge.classList.add('b-soft-green');
                            badge.innerHTML = '<span class="dot" style="width:7px;height:7px;border-radius:50%;background:currentColor;display:inline-block"></span> دیده‌شده';
                        }
                    });
            });
        })();
    </script>
@endpush
