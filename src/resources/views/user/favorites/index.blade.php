@extends('front::user.layouts.master')

@section('pf-title', 'علاقه‌مندی‌های من')

@section('panel')

    {{-- لیست علاقه‌مندی‌ها — مارک‌آپ profile-favorites.html قالب ویترین (pcard) --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-heart"/></svg></span>
        <div>
            <h2>علاقه‌مندی‌های من</h2>
            <p>{{ vitrin_fa_num($favorites->total()) }} کالای نشان‌شده — قیمت‌ها به‌روزرسانی شده‌اند</p>
        </div>
    </div>

    @if($favorites->count())
        <div class="pf-fav-grid">
            @foreach ($favorites as $favorite)
                <div style="position:relative">
                    @include('front::partials.product-card', ['product' => $favorite->product])
                    {{-- حذف واقعی از علاقه‌مندی‌ها — همان route DELETE قدیمی --}}
                    <form action="{{ route('front.favorites.destroy', ['favorite' => $favorite]) }}" method="POST"
                          style="position:absolute;top:8px;inset-inline-end:8px;z-index:5"
                          onsubmit="return confirm('آیا تمایل به حذف این محصول از لیست علاقه‌مندی‌ها دارید؟')">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-ghost btn-sm" aria-label="حذف از علاقه‌مندی‌ها"
                                style="width:32px;height:32px;border-radius:50%;padding:0;background:var(--card);box-shadow:0 4px 12px rgba(23,20,28,0.12)">
                            <svg class="ic ic14" style="color:var(--red)"><use href="#i-trash"/></svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        @include('front::partials.vitrin-pagination', ['paginator' => $favorites])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-heart"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">لیست علاقه‌مندی خالی است</h6>
            <p class="fs11 fw7" style="margin-top:6px">با زدن آیکون قلب روی محصولات، آن‌ها را برای بررسی بعدی اینجا ذخیره کنید.</p>
            <a href="{{ route('front.products.index') }}" class="btn btn-red btn-sm mt10">مشاهده محصولات</a>
        </div>
    @endif

@endsection
