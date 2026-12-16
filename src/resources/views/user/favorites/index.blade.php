@extends('front::user.layouts.master')

@section('pf-title', 'علاقه‌مندی‌های من')

@section('panel')

    {{-- لیست علاقه‌مندی‌ها — گرید کارت محصول زبان قالب NEXSU
         + منطق قدیمی: دکمهٔ حذف .favorite-remove-btn با data-action (route DELETE
         قدیمی) → مودال favorite-delete-modal (همان هوک favorites/index.js قدیمی) --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-heart"/></svg></span> علاقه‌مندی‌های من</h1>
            <p class="nx-page-sub">{{ nexus_fa_num($favorites->total()) }} کالای نشان‌شده — قیمت‌ها به‌روزرسانی شده‌اند</p>
        </div>
    </div>

    @if($favorites->count())
        <div class="nx-fav-grid">
            @foreach ($favorites as $favorite)
                <div style="position:relative">
                    @include('front::partials.product-card', ['product' => $favorite->product])
                    {{-- حذف واقعی از علاقه‌مندی‌ها — همان data-action قدیمی (مودال پایین صفحه) --}}
                    <button type="button" class="favorite-remove-btn nxu-fav-del"
                            data-action="{{ route('front.favorites.destroy', ['favorite' => $favorite]) }}"
                            aria-label="حذف از علاقه‌مندی‌ها" title="حذف از علاقه‌مندی‌ها">
                        <svg width="14" height="14"><use href="#i-trash"/></svg>
                    </button>
                </div>
            @endforeach
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $favorites])

        {{-- مودال تأیید حذف — همان پارشال قدیمی با idهای قدیمی (#favorite-remove-form) --}}
        @include('front::user.partials.favorite-delete-modal')
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-heart"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">لیست علاقه‌مندی خالی است</h6>
            <p style="font-size:11.5px;margin-top:6px">با زدن آیکون قلب روی محصولات، آن‌ها را برای بررسی بعدی اینجا ذخیره کنید.</p>
            <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">مشاهده محصولات</a>
        </div>
    @endif

@endsection
