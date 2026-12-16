@extends('front::user.layouts.master')

@section('pf-title', 'افزایش موجودی کیف پول')

@section('panel')

    {{-- افزایش موجودی کیف پول — صفحهٔ مستقل با فرم واقعی قدیمی (زبان فرم قالب NEXSU) --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-plus"/></svg></span> افزایش موجودی کیف پول</h1>
            <p class="nx-page-sub">مبلغ موردنظر را وارد و درگاه پرداخت را انتخاب کنید</p>
        </div>
        <a href="{{ route('front.wallet.index') }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-chevr"/></svg> بازگشت</a>
    </div>

    @if ($errors->any())
        <div class="qa-box mb16" style="background:var(--red-soft);color:var(--red)">
            <svg class="ic"><use href="#i-x"/></svg>
            <span>@foreach ($errors->all() as $vitError)<b>{{ $vitError }}</b><br>@endforeach</span>
        </div>
    @endif

    <div class="nx-card nx-card-pad">
        <form id="wallet-create-form" action="{{ route('front.wallet.store') }}" method="POST">
            @csrf
            <div class="nxu-form-grid">
                <div class="nxu-field">
                    <label for="amount">مبلغ (تومان)<span class="req">*</span></label>
                    <input type="number" class="nx-input" name="amount" id="amount" min="1000" max="500000000" placeholder="مثال: ۱۰۰۰۰۰">
                </div>
                <div class="nxu-field">
                    <label for="gateway">انتخاب درگاه پرداخت<span class="req">*</span></label>
                    <select class="nx-input" name="gateway" id="gateway" required>
                        <option value="">انتخاب کنید</option>
                        @foreach ($gateways as $gateway)
                            <option value="{{ $gateway->key }}">{{ $gateway->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex g8 mt16">
                <button id="submit-btn" type="submit" class="nx-btn nx-btn--primary"><svg width="16" height="16"><use href="#i-arrowl"/></svg> افزایش موجودی</button>
            </div>
        </form>
    </div>

@endsection
