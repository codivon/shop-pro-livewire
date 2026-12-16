@extends('front::user.layouts.master')

@section('pf-title', 'پیام‌ها و اطلاعیه‌ها')

@section('panel')

    {{-- پیام‌های مدیریت — زبان profile-notifications.html قالب NEXSU + دیتای واقعی
         + مودال جزئیات آجاکسی (rv-ov قلاب پنل) با همان endpoint قدیمی route('front.messages.show')
         هوک‌های عیناً: data-message-detail / data-msg-badge / data-msg-title-badge --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-bell"/></svg></span> {{ trans('front::messages.profile.all-message') }}</h1>
            <p class="nx-page-sub">مشاهده و مدیریت پیام‌های دریافتی شما</p>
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

    <div class="flex g8 mb16" style="flex-wrap:wrap">
        <span class="nx-chip"><b>{{ nexus_fa_num($messages->total()) }}</b> پیام</span>
        @if($unreadOnPage > 0)
            <span class="nx-chip" style="background:rgba(255,71,87,.14);border-color:transparent;color:var(--red)"><b>{{ nexus_fa_num($unreadOnPage) }}</b> خوانده‌نشده</span>
        @else
            <span class="nx-chip" style="background:rgba(46,240,142,.13);border-color:transparent;color:var(--green)">همه خوانده‌شده</span>
        @endif
    </div>

    @if($messages->count())
        <div class="nx-ntf-list">
        @foreach ($messages as $message)
            @php
                $status = $statuses[$message->id] ?? 'unseen';
                $isUnread = $status !== 'seen';
            @endphp
            <article class="nx-card nx-ntf" role="button" tabindex="0" data-message-detail="{{ route('front.messages.show', ['message' => $message]) }}" style="cursor:pointer">
                <span class="nx-ntile @if($isUnread) nx-ntile--red @else nx-ntile--green @endif">
                    <svg width="20" height="20"><use href="#i-{{ $isUnread ? 'message' : 'check' }}"/></svg>
                </span>
                <div class="nx-ntf-body">
                    <div class="nx-ntf-title">
                        <b>{{ $message->title }}</b>
                        @if($isUnread)
                            <span class="nx-badge nx-badge--red" data-msg-title-badge><span class="nx-unread"></span> جدید</span>
                        @endif
                    </div>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($message->description), 90) }} — {{ trans('front::messages.profile.show') }}</p>
                    <div class="nx-ntf-meta">
                        <span class="nx-ntf-time"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(jdate($message->created_at)->ago()) }}</span>
                        <span class="nx-badge @if($isUnread) nx-badge--red @else nx-badge--green @endif" data-msg-badge>
                            <span class="nx-unread"></span>
                            @if($isUnread) دیده‌نشده @else دیده‌شده @endif
                        </span>
                    </div>
                </div>
            </article>
        @endforeach
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $messages])
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-message"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">{{ trans('front::messages.wallet.there-is-nothing-to-show') }}</h6>
            <p style="font-size:11.5px;margin-top:6px">پیام جدیدی برای شما ثبت نشده است.</p>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* جزئیات پیام — همان endpoint قدیمی route('front.messages.show') که پارشال HTML برمی‌گرداند
               و آیتم را «دیده‌شده» می‌کند */
            /* دسترس‌پذیری: باز شدن با Enter/Space روی آیتم‌های role=button */
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                var item = e.target.closest('[data-message-detail]');
                if (!item) return;
                e.preventDefault();
                item.click();
            });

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
                            '<button type="button" class="rv-x" data-x aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button></div>' +
                            '<div class="rv-body">' + html + '</div></div>';
                        document.body.appendChild(ov);
                        document.documentElement.style.overflow = 'hidden';
                        function close() { ov.remove(); document.documentElement.style.overflow = ''; }
                        ov.addEventListener('click', function (ev) { if (ev.target === ov) close(); });
                        ov.querySelector('[data-x]').addEventListener('click', close);
                        /* آیتم حالا دیده‌شده است — بج‌های کارت را به‌روز کن (سلکتورها هماهنگ با مارک‌آپ nx) */
                        btn.querySelectorAll('[data-msg-badge]').forEach(function (badge) {
                            badge.classList.remove('nx-badge--red');
                            badge.classList.add('nx-badge--green');
                            badge.innerHTML = '<span class="nx-unread"></span> دیده‌شده';
                        });
                        var ico = btn.querySelector('.nx-ntile');
                        if (ico) { ico.classList.remove('nx-ntile--red'); ico.classList.add('nx-ntile--green'); }
                        var icUse = ico && ico.querySelector('use');
                        if (icUse) icUse.setAttribute('href', '#i-check');
                        /* بج «جدید» کنار تیتر حذف می‌شود */
                        btn.querySelectorAll('[data-msg-title-badge]').forEach(function (b2) { b2.remove(); });
                    });
            });
        })();
    </script>
@endpush
