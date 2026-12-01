@extends('front::user.layouts.master')

@section('pf-title', 'بازدیدهای اخیر')

@section('panel')

    {{-- بازدیدهای اخیر — مارک‌آپ پنل قالب ویترین (pf-fav-grid) + حذف واقعی قدیمی --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-history"/></svg></span>
        <div>
            <h2>بازدیدهای اخیر</h2>
            <p>محصولاتی که به‌تازگی مشاهده کرده‌اید</p>
        </div>
    </div>

    @if(count($products))
        <div class="pf-fav-grid">
            @foreach($products as $product)
                <div style="position:relative">
                    @include('front::partials.product-card', ['product' => $product])
                    {{-- حذف از بازدیدها — همان route DELETE قدیمی front.user.user-history.delete --}}
                    <form action="{{ route('front.user.user-history.delete', ['slug' => $product->slug]) }}" method="POST"
                          style="position:absolute;top:8px;inset-inline-end:8px;z-index:5"
                          onsubmit="return confirm('آیا از حذف این محصول از بازدیدهای اخیر اطمینان دارید؟')">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-ghost btn-sm" aria-label="حذف از بازدیدها"
                                style="width:32px;height:32px;border-radius:50%;padding:0;background:var(--card);box-shadow:0 4px 12px rgba(23,20,28,0.12)">
                            <svg class="ic ic14" style="color:var(--red)"><use href="#i-trash"/></svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        @include('front::partials.vitrin-pagination', ['paginator' => $products])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-history"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">چیزی برای نمایش وجود ندارد!</h6>
            <p class="fs11 fw7" style="margin-top:6px">محصولاتی که مشاهده می‌کنید به‌تدریج در این صفحه نمایش داده می‌شوند.</p>
            <a href="{{ route('front.products.index') }}" class="btn btn-red btn-sm mt10">شروع خرید</a>
        </div>
    @endif

@endsection
