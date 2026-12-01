@extends('front::user.layouts.master')

@section('pf-title', 'تیکت‌های پشتیبانی')

@section('panel')

    {{-- لیست تیکت‌ها — مارک‌آپ profile-tickets.html قالب ویترین + دیتای واقعی --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-headset"/></svg></span>
        <div>
            <h2>تیکت‌های پشتیبانی</h2>
            <p>پیگیری درخواست‌ها و گفت‌وگو با تیم پشتیبانی</p>
        </div>
        <a href="{{ route('front.tickets.create') }}" class="btn btn-red btn-sm ms-auto"><svg class="ic ic14"><use href="#i-plus"/></svg> تیکت جدید</a>
    </div>

    @if($tickets->count())
        @foreach ($tickets as $ticket)
            <a class="pf-ticket" href="{{ route('front.tickets.show', ['ticket' => $ticket]) }}">
                <span class="tico @if($ticket->status == 'answered') soft-green @elseif($ticket->status == 'pending') soft-orange @elseif($ticket->status == 'open') soft-violet @else soft-ink @endif">
                    @if($ticket->status == 'answered')<svg class="ic ic20"><use href="#i-checkc"/></svg>
                    @elseif($ticket->status == 'pending')<svg class="ic ic20"><use href="#i-clock"/></svg>
                    @elseif($ticket->status == 'open')<svg class="ic ic20"><use href="#i-chat"/></svg>
                    @else<svg class="ic ic20"><use href="#i-checkc"/></svg>@endif
                </span>
                <div class="grow">
                    <b>{{ $ticket->subject }}</b>
                    <div class="tmeta">کد: {{ vitrin_fa_num($ticket->id) }} • تاریخ ثبت: {{ vitrin_fa_num(jdate($ticket->created_at)->format('%d %B %Y')) }} • اولویت: {{ $ticket->priorityText() }}</div>
                </div>
                <span class="badge @if($ticket->status == 'answered') b-soft-green @elseif($ticket->status == 'pending') b-soft-orange @elseif($ticket->status == 'open') b-soft-violet @else b-soft-ink @endif">
                    @switch($ticket->status)
                        @case('pending') در انتظار پاسخ @break
                        @case('answered') پاسخ داده شده @break
                        @case('open') باز @break
                        @default بسته
                    @endswitch
                </span>
                <svg class="ic ic16 sub"><use href="#i-chevl"/></svg>
            </a>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $tickets])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-headset"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">هیچ تیکتی ثبت نشده است</h6>
            <p class="fs11 fw7" style="margin-top:6px">برای ارتباط با تیم پشتیبانی، نخستین تیکت خود را ثبت کنید.</p>
            <a href="{{ route('front.tickets.create') }}" class="btn btn-red btn-sm mt10">ثبت تیکت جدید</a>
        </div>
    @endif

@endsection
