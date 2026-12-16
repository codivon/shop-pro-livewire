@extends('front::user.layouts.master')

@section('pf-title', 'تیکت‌های پشتیبانی')

@section('panel')

    {{-- لیست تیکت‌ها — زبان profile-tickets.html قالب NEXSU + دیتای واقعی --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-headset"/></svg></span> تیکت‌های پشتیبانی</h1>
            <p class="nx-page-sub">پیگیری درخواست‌ها و گفت‌وگو با تیم پشتیبانی</p>
        </div>
        <a href="{{ route('front.tickets.create') }}" class="nx-btn nx-btn--primary nx-btn--sm"><svg width="14" height="14"><use href="#i-plus"/></svg> تیکت جدید</a>
    </div>

    @if($tickets->count())
        @foreach ($tickets as $ticket)
            <a class="pf-ticket" href="{{ route('front.tickets.show', ['ticket' => $ticket]) }}">
                <span class="tico @if($ticket->status == 'answered') soft-green @elseif($ticket->status == 'pending') soft-orange @elseif($ticket->status == 'open') soft-violet @else soft-ink @endif">
                    @if($ticket->status == 'answered')<svg class="ic ic20"><use href="#i-check"/></svg>
                    @elseif($ticket->status == 'pending')<svg class="ic ic20"><use href="#i-clock"/></svg>
                    @elseif($ticket->status == 'open')<svg class="ic ic20"><use href="#i-chat"/></svg>
                    @else<svg class="ic ic20"><use href="#i-check"/></svg>@endif
                </span>
                <div class="grow">
                    <b>{{ $ticket->subject }}</b>
                    <div class="tmeta">کد: {{ nexus_fa_num($ticket->id) }} • تاریخ ثبت: {{ nexus_fa_num(jdate($ticket->created_at)->format('%d %B %Y')) }} • اولویت: {{ $ticket->priorityText() }}</div>
                </div>
                <span class="nx-badge @if($ticket->status == 'answered') nx-badge--green @elseif($ticket->status == 'pending') nx-badge--amber @elseif($ticket->status == 'open') nx-badge--cyan @else nx-badge--line @endif">
                    @switch($ticket->status)
                        @case('pending') در انتظار پاسخ @break
                        @case('answered') پاسخ داده شده @break
                        @case('open') باز @break
                        @default بسته
                    @endswitch
                </span>
                <svg class="ic ic16 sub" style="color:var(--muted)"><use href="#i-chevl"/></svg>
            </a>
        @endforeach

        @include('front::partials.nexus-pagination', ['paginator' => $tickets])
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-headset"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">هیچ تیکتی ثبت نشده است</h6>
            <p style="font-size:11.5px;margin-top:6px">برای ارتباط با تیم پشتیبانی، نخستین تیکت خود را ثبت کنید.</p>
            <a href="{{ route('front.tickets.create') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">ثبت تیکت جدید</a>
        </div>
    @endif

@endsection
