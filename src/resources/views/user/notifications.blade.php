@extends('front::user.layouts.master')

@section('pf-title', 'اطلاع‌رسانی‌ها')

@section('panel')

    {{-- اطلاع‌رسانی‌ها — زبان profile-notifications.html قالب NEXSU + دیتای واقعی + route('front.notifications.mark-as-read')
         هوک‌های اسکریپت عیناً: #vit-mark-all-read / .js-mark-read / data-notification / .vit-unread --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-bell"/></svg></span> {{ trans('front::messages.profile.all-notifications') }}</h1>
            <p class="nx-page-sub">آخرین خبرها و اعلان‌های فروشگاه را اینجا دنبال کنید</p>
        </div>
        @if($notifications->count())
            <button type="button" id="vit-mark-all-read" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-check"/></svg> همه خوانده شد</button>
        @endif
    </div>

    <div class="flex g8" style="flex-wrap:wrap;margin-bottom:12px">
        <span class="nx-chip">کل اعلان‌ها: <b>{{ nexus_fa_num($notifications->total() ?? $notifications->count()) }}</b></span>
        <span class="nx-chip">خوانده‌نشده: <b>{{ nexus_fa_num(auth('web')->user()->unreadNotifications()->count()) }}</b></span>
    </div>

    @if($notifications->count())
        <div class="nx-ntf-list">
        @foreach($notifications as $notification)
            @php
                $vitIsRead = ! is_null($notification->userRecipients()->first()->read_at);
            @endphp
            <article class="nx-card nx-ntf @if(!$vitIsRead) vit-unread @endif" data-notification="{{ $notification->id }}">
                <span class="nx-ntile @if(!$vitIsRead) nx-ntile--red @else nx-ntile--muted @endif">
                    <svg width="20" height="20"><use href="#i-{{ !$vitIsRead ? 'bell' : 'check' }}"/></svg>
                </span>
                <div class="nx-ntf-body">
                    <div class="nx-ntf-title">
                        <b>{{ $notification->title }}</b>
                        @if(! $vitIsRead)
                            <span class="nx-badge nx-badge--red"><span class="nx-unread"></span> جدید</span>
                        @endif
                    </div>
                    <p>{{ $notification->message }}</p>
                    <div class="nx-ntf-meta">
                        <span class="nx-ntf-time"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(jdate($notification->created_at)->ago()) }}</span>
                        @if(! $vitIsRead)
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm js-mark-read" data-notification="{{ $notification->id }}">علامت‌گذاری به‌عنوان خوانده‌شده</button>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $notifications])
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-bell"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">صندوق اعلان شما خالی است</h6>
            <p style="font-size:11.5px;margin-top:6px">وقتی اعلان جدیدی دریافت کنید، اینجا نمایش داده می‌شود</p>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* علامت‌گذاری خوانده‌شدن — همان route واقعی قدیمی front.notifications.mark-as-read */
            function markRead(id, btn) {
                var fd = new FormData();
                fd.append('notification_id', id);
                fd.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                fetch('{{ route('front.notifications.mark-as-read') }}', {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).then(function (r) { return r.json(); }).then(function (d) {
                    if (d && d.success) {
                        var row = document.querySelector('[data-notification="' + id + '"]');
                        if (row) {
                            row.classList.remove('vit-unread');
                            var b = row.querySelector('.js-mark-read');
                            if (b) b.remove();
                        }
                        if (window.nxToast && btn) { window.nxToast(d.message || 'اعلان خوانده شد'); }
                    }
                });
            }

            document.querySelectorAll('.js-mark-read').forEach(function (b) {
                b.addEventListener('click', function () { markRead(b.getAttribute('data-notification'), b); });
            });

            /* دکمهٔ «همه خوانده شد» — همهٔ آیتم‌های صفحه را با همان route واقعی می‌خواند */
            var allBtn = document.getElementById('vit-mark-all-read');
            if (allBtn) {
                allBtn.addEventListener('click', function () {
                    document.querySelectorAll('.js-mark-read').forEach(function (b) { markRead(b.getAttribute('data-notification'), null); });
                    allBtn.disabled = true;
                });
            }
        })();
    </script>
@endpush
