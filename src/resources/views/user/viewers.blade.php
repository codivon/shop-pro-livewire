@extends('front::user.layouts.master')

@section('pf-title', 'بازدیدهای اخیر')

@section('panel')

    {{-- بازدیدهای اخیر — گرید کارت محصول زبان قالب NEXSU + حذف واقعی قدیمی --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-history"/></svg></span> بازدیدهای اخیر</h1>
            <p class="nx-page-sub">محصولاتی که به‌تازگی مشاهده کرده‌اید</p>
        </div>
    </div>

    @if(count($products))
        <div class="nx-fav-grid">
            @foreach($products as $product)
                <div style="position:relative">
                    @include('front::partials.product-card', ['product' => $product])
                    {{-- حذف از بازدیدها — همان route DELETE قدیمی front.user.user-history.delete --}}
                    <form action="{{ route('front.user.user-history.delete', ['slug' => $product->slug]) }}" method="POST"
                          style="position:absolute;top:8px;inset-inline-end:8px;z-index:5"
                          onsubmit="return confirm('آیا از حذف این محصول از بازدیدهای اخیر اطمینان دارید؟')">
                        @csrf
                        @method('delete')
                        <button type="submit" class="nxu-fav-del" aria-label="حذف از بازدیدها">
                            <svg width="14" height="14"><use href="#i-trash"/></svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $products])
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-history"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">چیزی برای نمایش وجود ندارد!</h6>
            <p style="font-size:11.5px;margin-top:6px">محصولاتی که مشاهده می‌کنید به‌تدریج در این صفحه نمایش داده می‌شوند.</p>
            <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">شروع خرید</a>
        </div>
    @endif

@endsection
