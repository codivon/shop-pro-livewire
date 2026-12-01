{{-- جزئیات پیام — بارگذاری آجاکسی در مودال (rv-body) — مارک‌آپ قالب ویترین
    Old view: front::user.messages.show (fragment بدون لایوت) --}}
@php
    $item = $message->items()->first();
    $status = $item ? $item->status : 'unseen';
    $isSeen = $status === 'seen';
@endphp

<div class="od-acard" style="border:0">
    <div class="row between g10 wrap-f">
        <div>
            <span class="fs10 fw9 sub">{{ trans('front::messages.profile.message-details') }}</span>
            <h3 class="fs14 fw9 mt4" style="margin:6px 0 0">{{ $message->title }}</h3>
        </div>
        @if($isSeen)
            <span class="badge b-soft-green"><span class="dot" style="width:7px;height:7px;border-radius:50%;background:currentColor;display:inline-block"></span> دیده‌شده</span>
        @else
            <span class="badge b-soft-red"><span class="dot" style="width:7px;height:7px;border-radius:50%;background:currentColor;display:inline-block"></span> دیده‌نشده</span>
        @endif
    </div>

    <p class="cbody mt10">{{ $message->description }}</p>

    <div class="od-sumrow"><span>{{ trans('front::messages.wallet.id') }}</span><b>{{ vitrin_fa_num($message->id) }}</b></div>
    <div class="od-sumrow"><span>{{ trans('front::messages.wallet.history') }}</span><b>{{ vitrin_fa_num(jdate($message->created_at)) }}</b></div>
    <div class="od-sumrow"><span>{{ trans('front::messages.wallet.state') }}</span><b>@if($isSeen) دیده‌شده @else دیده‌نشده @endif</b></div>
</div>
