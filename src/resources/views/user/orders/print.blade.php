@extends('back.layouts.printable')

@section('title', 'فاکتور سفارش ' . $order->id)

@push('styles')
    {{-- فاکتور چاپی — زبان invoice.html قالب NEXSU + توکن‌های نسخهٔ چاپی روشن (در extra-user.css) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/fonts.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/nx-extra.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-user.css') }}?v={{ config('front.version') }}">
    <style>
        body { background: #fff; }
        .nxu-inv-wrap { max-width: 960px; margin-inline: auto; padding: 18px 12px 40px; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
@endpush

@section('content')
    <div class="nxu-print-light" dir="rtl">
        <div class="nxu-inv-wrap">

            {{-- نوار ابزار فاکتور (در چاپ دیده نمی‌شود) — دکمه چاپ همان window.print() قدیمی --}}
            <div class="no-print nx-inv-toolbar" style="margin:6px 0 14px">
                <div>
                    <h2 style="font-size:20px;font-weight:800">فاکتور سفارش</h2>
                    <div class="text-muted" style="font-size:12px;margin-top:4px">سفارش {{ nexus_fa_num($order->id) }} — {{ nexus_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</div>
                </div>
                <div class="flex g8" style="flex-wrap:wrap">
                    <button type="button" class="nx-btn nx-btn--primary" onclick="window.print()"><svg width="16" height="16"><use href="#i-print"/></svg> چاپ فاکتور</button>
                    <a class="nx-btn nx-btn--ghost" href="{{ route('front.orders.show', ['order' => $order]) }}"><svg width="16" height="16"><use href="#i-chevr"/></svg> بازگشت به جزئیات سفارش</a>
                </div>
            </div>

            @include('front::user.orders.partials.print')
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        setTimeout(function () { window.print(); }, 500);
    </script>
@endpush
