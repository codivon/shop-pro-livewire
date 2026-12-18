@extends('front::user.layouts.master')

@section('pf-title', 'تیکت‌های پشتیبانی')

@section('panel')

    {{-- لیست تیکت‌ها — فاز ۱۴ بازطراحی مدرن مطابق تصویر مرجع کاربر:
         کارت‌های یکنواخت با نوار رنگی وضعیت + چیپ اولویت + کد/تاریخ منظم --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-headset"/></svg></span> تیکت‌های پشتیبانی</h1>
            <p class="nx-page-sub">پیگیری درخواست‌ها و گفت‌وگو با تیم پشتیبانی</p>
        </div>
        <a href="{{ route('front.tickets.create') }}" class="nx-btn nx-btn--primary nx-btn--sm"><svg width="14" height="14"><use href="#i-plus"/></svg> تیکت جدید</a>
    </div>

    @php
        $vitTkStatus = [
            'pending'  => ['label' => 'در انتظار پاسخ', 'chip' => 'nx-badge--amber', 'rail' => 'amber', 'icon' => 'i-clock'],
            'answered' => ['label' => 'پاسخ داده شده', 'chip' => 'nx-badge--green', 'rail' => 'green', 'icon' => 'i-check'],
            'open'     => ['label' => 'باز', 'chip' => 'nx-badge--cyan', 'rail' => 'cyan', 'icon' => 'i-chat'],
            'closed'   => ['label' => 'بسته', 'chip' => 'nx-badge--line', 'rail' => 'ink', 'icon' => 'i-check'],
        ];
        $vitTkPrio = ['low' => 'کم', 'medium' => 'متوسط', 'hight' => 'زیاد', 'high' => 'زیاد'];
    @endphp

    @if($tickets->count())
        <div class="pf-tickets">
            @foreach ($tickets as $ticket)
                @php $vitTkSt = $vitTkStatus[$ticket->status] ?? $vitTkStatus['closed']; @endphp
                <a class="pf-ticket" href="{{ route('front.tickets.show', ['ticket' => $ticket]) }}" data-rail="{{ $vitTkSt['rail'] }}">
                    <span class="tico"><svg class="ic ic20"><use href="#{{ $vitTkSt['icon'] }}"/></svg></span>
                    <div class="grow">
                        <b class="t-subject">{{ $ticket->subject }}</b>
                        <div class="tmeta">
                            <span><svg class="ic ic12"><use href="#i-file"/></svg> کد: {{ nexus_fa_num($ticket->id) }}</span>
                            <span><svg class="ic ic12"><use href="#i-clock"/></svg> {{ nexus_fa_num(jdate($ticket->created_at)->format('%d %B %Y')) }}</span>
                            <span class="t-prio"><svg class="ic ic12"><use href="#i-zap"/></svg> اولویت {{ $vitTkPrio[$ticket->priority] ?? $ticket->priorityText() }}</span>
                        </div>
                    </div>
                    <span class="nx-badge {{ $vitTkSt['chip'] }} pf-ticket-state">{{ $vitTkSt['label'] }}</span>
                    <svg class="ic ic16 sub" style="color:var(--muted)"><use href="#i-chevl"/></svg>
                </a>
            @endforeach
        </div>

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
