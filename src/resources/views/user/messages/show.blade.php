{{-- جزئیات پیام — بارگذاری آجاکسی در مودال (rv-body قلاب پنل) — زبان قالب NEXSU
    Old view: front::user.messages.show (fragment بدون لایوت) --}}
@php
    $item = $message->items()->first();
    $status = $item ? $item->status : 'unseen';
    $isSeen = $status === 'seen';
@endphp

<div class="nx-card nx-card-pad" style="border:0">
    <div class="flex aic jbc g8" style="flex-wrap:wrap">
        <div>
            <span class="text-muted" style="font-size:10.5px;font-weight:800">{{ trans('front::messages.profile.message-details') }}</span>
            <h3 style="font-size:14px;font-weight:800;margin:6px 0 0">{{ $message->title }}</h3>
        </div>
        @if($isSeen)
            <span class="nx-badge nx-badge--green"><span class="nx-unread"></span> دیده‌شده</span>
        @else
            <span class="nx-badge nx-badge--red"><span class="nx-unread"></span> دیده‌نشده</span>
        @endif
    </div>

    <p style="font-size:12.5px;color:var(--text-2);line-height:2.1;margin-top:12px">{{ $message->description }}</p>

    <div class="nxu-sumrow"><span>{{ trans('front::messages.wallet.id') }}</span><b>{{ nexus_fa_num($message->id) }}</b></div>
    <div class="nxu-sumrow"><span>{{ trans('front::messages.wallet.history') }}</span><b>{{ nexus_fa_num(jdate($message->created_at)) }}</b></div>
    <div class="nxu-sumrow"><span>{{ trans('front::messages.wallet.state') }}</span><b>@if($isSeen) دیده‌شده @else دیده‌نشده @endif</b></div>
</div>
