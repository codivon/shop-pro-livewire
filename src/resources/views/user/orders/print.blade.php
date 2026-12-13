@extends('back.layouts.printable')

@section('title', 'فاکتور سفارش ' . $order->id)

@push('styles')
    {{-- استایل فاکتور قالب ویترین (invoice.html: inv-sheet) — نسخهٔ چاپی بدون هدر سایت --}}
    <link rel="stylesheet" href="{{ theme_asset('css/base.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/pages.min.css') }}">
    <style>
        body { background: #fff; }
        .inv-wrap { max-width: 960px; margin-inline: auto; padding: 18px 12px 40px; }
        @media print {
            .no-print { display: none !important; }
            @page { size: A4; margin: 12mm; }
            .inv-sheet { box-shadow: none !important; }
        }
    </style>
@endpush

@section('content')
    <div class="inv-wrap" dir="rtl">

        {{-- نوار ابزار فاکتور (در چاپ دیده نمی‌شود) — دکمه چاپ همان window.print() قدیمی --}}
        <div class="no-print row between wrap-f" style="margin:6px 0 14px; gap:12px">
            <div>
                <h2 style="font-size:20px; font-weight:900">فاکتور سفارش</h2>
                <div class="fs12 sub" style="margin-top:4px">سفارش {{ vitrin_fa_num($order->id) }} — {{ vitrin_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</div>
            </div>
            <div class="row g8 wrap-f">
                <button type="button" class="btn btn-red" onclick="window.print()"><svg class="ic ic16"><use href="#i-printer"/></svg> چاپ فاکتور</button>
                <a class="btn btn-ghost" href="{{ route('front.orders.show', ['order' => $order]) }}"><svg class="ic ic16"><use href="#i-arrowr"/></svg> بازگشت به جزئیات سفارش</a>
            </div>
        </div>

        @include('front::user.orders.partials.print')
    </div>
@endsection

@push('scripts')
    <script>
        setTimeout(function () { window.print(); }, 500);
    </script>
@endpush
