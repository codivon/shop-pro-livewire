@props([
    'sellerName',
    'sellerUrl' => null,
    'rating' => null,
    'satisfaction' => null,
    'isSiteStore' => false,
    'price',
    'product',
    'guarantees' => [],
    'isNewSeller' => false
])

{{-- ============================================================
     ردیف فروشنده (۵ سلول td) — مارک‌آپ بر پایهٔ .seller-row قالب ویترین
     ---------------------------------------------------------------------------
     هوک‌های JS صفحهٔ تک‌محصول (renderStoresHtml در show.blade.php) عیناً حفظ شده:
       • td[0] شامل h6 > a (نام و لینک فروشنده؛ نبودِ href = فروشندهٔ سایت)
         و .text-success = فقط عدد رضایت (JS خودش «٪ رضایت» را اضافه می‌کند)
       • td[1] آمادهٔ ارسال | td[2] گارانتی | td[3] قیمت
         (del = فقط عددِ قیمت قبل از تخفیف، .fw-bold = فقط عددِ قیمت فروش —
          «تومان» باید بیرون از این دو المان بماند)
       • td[4] دکمهٔ .add-to-cart با data-price_id / data-action / data-product
     ترتیب و تعداد td ها بخشی از قرارداد است (tds[2] و tds[3] با اندیس خوانده می‌شوند).
     ============================================================ --}}

<td>
    <div class="s-id">
        <span class="avatar av-40">{{ mb_substr(trim($sellerName), 0, 1) }}</span>
        <div>
            <h6 class="s-name">
                @if($sellerUrl)
                    <a href="{{ $sellerUrl }}">{{ $sellerName }}</a>
                @else
                    <a>{{ $sellerName }}</a>
                @endif
            </h6>
            <div class="row g8 mt4">
                @if($isSiteStore)
                    <span class="badge b-soft-gold">فروشنده منتخب</span>
                @elseif($isNewSeller)
                    <span class="badge b-soft-orange">فروشنده جدید</span>
                @endif
                <span class="badge b-soft-green">کالای اصل</span>
                @if(!is_null($rating))
                    <span class="badge b-soft-green">عملکرد {{ vitrin_fa_num($rating) }}</span>
                @endif
                @if(!is_null($satisfaction))
                    <span class="badge b-soft-teal"><span class="text-success">{{ $satisfaction }}</span>٪ رضایت</span>
                @endif
            </div>
        </div>
    </div>
</td>

<td>
    <div class="s-info"><svg class="ic ic14 green"><use href="#i-checkc"/></svg> آماده ارسال</div>
</td>

<td>
    @if(count($guarantees))
        <div class="s-info"><svg class="ic ic14 green"><use href="#i-shield"/></svg> {{ implode('، ', $guarantees) }}</div>
    @else
        <span class="fs12 sub">—</span>
    @endif
</td>

<td>
    <div class="s-price">
        @if($price->hasDiscount())
            <del>{{ vitrin_fa_num(number_format($price->regularPrice())) }}</del>
        @endif
        <b class="new fw-bold">{{ vitrin_fa_num(number_format($price->salePrice())) }}</b>
        <small class="fs11 sub fw7">تومان</small>
    </div>
</td>

<td>
    <button type="button"
            class="btn btn-red btn-sm btn-add-to-cart js-btn-add-to-cart add-to-cart"
            data-price_id="{{ $price->id }}"
            data-action="{{ route('front.cart.store', ['product' => $product]) }}"
            data-product="{{ $product->slug }}">
        <svg class="ic ic16"><use href="#i-basket"/></svg> افزودن به سبد خرید
    </button>
</td>
