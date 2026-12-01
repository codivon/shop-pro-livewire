@extends('front::user.layouts.master')

@section('pf-title', 'اطلاع‌رسانی‌ها')

@section('panel')

    {{-- اطلاع‌رسانی‌ها — مارک‌آپ pf-notif قالب ویترین + دیتای واقعی + route('front.notifications.mark-as-read') --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-bell"/></svg></span>
        <div>
            <h2>{{ trans('front::messages.profile.all-notifications') }}</h2>
            <p>آخرین خبرها و اعلان‌های فروشگاه را اینجا دنبال کنید</p>
        </div>
        @if($notifications->count())
            <button type="button" id="vit-mark-all-read" class="btn btn-ghost btn-sm ms-auto"><svg class="ic ic14"><use href="#i-checkc"/></svg> همه خوانده شد</button>
        @endif
    </div>

    <div class="row g10 mb12 wrap-f">
        <span class="chip">کل اعلان‌ها: <b>{{ vitrin_fa_num($notifications->total() ?? $notifications->count()) }}</b></span>
        <span class="chip">خوانده‌نشده: <b>{{ vitrin_fa_num(auth('web')->user()->unreadNotifications()->count()) }}</b></span>
    </div>

    @if($notifications->count())
        @foreach($notifications as $notification)
            @php
                $vitIsRead = ! is_null($notification->userRecipients()->first()->read_at);
            @endphp
            <div class="pf-notif @if(!$vitIsRead) vit-unread @endif" data-notification="{{ $notification->id }}">
                <span class="nico @if(!$vitIsRead) soft-red @else soft-ink @endif">
                    <svg class="ic ic20"><use href="#i-{{ !$vitIsRead ? 'bell' : 'checkc' }}"/></svg>
                </span>
                <div>
                    <b>
                        {{ $notification->title }}
                        @if(! $vitIsRead)
                            <span class="badge b-soft-red"><span class="dot" style="width:7px;height:7px;border-radius:50%;background:var(--red);display:inline-block"></span> جدید</span>
                        @endif
                    </b>
                    <p>{{ $notification->message }}</p>
                </div>
                <div style="margin-inline-start:auto;display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                    <span class="fs10 fw7 sub" style="display:inline-flex;align-items:center;gap:4px"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(jdate($notification->created_at)->ago()) }}</span>
                    @if(! $vitIsRead)
                        <button type="button" class="btn btn-ghost btn-sm js-mark-read" data-notification="{{ $notification->id }}">علامت‌گذاری به‌عنوان خوانده‌شده</button>
                    @endif
                </div>
            </div>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $notifications])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-bell"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">صندوق اعلان شما خالی است</h6>
            <p class="fs11 fw7" style="margin-top:6px">وقتی اعلان جدیدی دریافت کنید، اینجا نمایش داده می‌شود</p>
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
                        if (window.vitrinToast && btn) { window.vitrinToast(d.message || 'اعلان خوانده شد'); }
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
