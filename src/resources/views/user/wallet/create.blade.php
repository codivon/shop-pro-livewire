@extends('front::user.layouts.master')

@section('pf-title', 'افزایش موجودی کیف پول')

@section('panel')

    {{-- افزایش موجودی کیف پول — صفحهٔ مستقل با مارک‌آپ فرم قالب ویترین --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-plus"/></svg></span>
        <div>
            <h2>افزایش موجودی کیف پول</h2>
            <p>مبلغ موردنظر را وارد و درگاه پرداخت را انتخاب کنید</p>
        </div>
        <a href="{{ route('front.wallet.index') }}" class="btn btn-ghost btn-sm ms-auto"><svg class="ic ic14"><use href="#i-arrowr"/></svg> بازگشت</a>
    </div>

    @if ($errors->any())
        <div class="qa-box mb12" style="background:var(--red-soft);color:var(--red)">
            <svg class="ic"><use href="#i-x"/></svg>
            <span>@foreach ($errors->all() as $vitError)<b>{{ $vitError }}</b><br>@endforeach</span>
        </div>
    @endif

    <div class="card r18 p20">
        <form id="wallet-create-form" action="{{ route('front.wallet.store') }}" method="POST">
            @csrf
            <div class="pf-form">
                <div class="fcell">
                    <div class="flabel">مبلغ (تومان)<span class="req" style="color:var(--red)">*</span></div>
                    <input type="number" class="inp wfull amount-input" name="amount" id="amount" min="1000" max="500000000" placeholder="مثال: ۱۰۰۰۰۰">
                </div>
                <div class="fcell">
                    <div class="flabel">انتخاب درگاه پرداخت<span class="req" style="color:var(--red)">*</span></div>
                    <select class="inp wfull" name="gateway" id="gateway" required>
                        <option value="">انتخاب کنید</option>
                        @foreach ($gateways as $gateway)
                            <option value="{{ $gateway->key }}">{{ $gateway->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row g10 mt16">
                <button id="submit-btn" type="submit" class="btn btn-red"><svg class="ic ic16"><use href="#i-arrowl"/></svg> افزایش موجودی</button>
            </div>
        </form>
    </div>

@endsection
