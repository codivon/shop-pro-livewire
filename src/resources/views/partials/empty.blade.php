{{-- حالت خالی — مطابق empty-cart.html قالب سانیار --}}
<div class="content-box shadow-box rounded-3 my-4">
    <div class="text-center p-4 p-lg-5">
        <img src="{{ theme_asset('images/empty-cart.svg') }}" alt="" class="mx-auto d-block img-fluid"
            style="max-width: 260px;" loading="lazy" decoding="async">
        <h6 class="font-18 mt-4 mb-2">{{ $message ?? 'چیزی برای نمایش وجود ندارد' }}</h6>
    </div>
</div>
