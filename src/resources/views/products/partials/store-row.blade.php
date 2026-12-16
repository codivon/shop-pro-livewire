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
     ردیف فروشنده (۵ سلول td) — زبان طراحی NEXSU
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
    <div class="nx-store-id">
        <span class="nx-avatar" style="background:var(--volt-dim);color:var(--volt)">{{ mb_substr(trim($sellerName), 0, 1) }}</span>
        <div>
            <h6 class="nx-store-name">
                @if($sellerUrl)
                    <a href="{{ $sellerUrl }}">{{ $sellerName }}</a>
                @else
                    <a>{{ $sellerName }}</a>
                @endif
            </h6>
            <div class="nx-store-chips">
                @if($isSiteStore)
                    <span class="nx-badge nx-badge--amber">فروشنده منتخب</span>
                @elseif($isNewSeller)
                    <span class="nx-badge nx-badge--cyan">فروشنده جدید</span>
                @endif
                <span class="nx-badge nx-badge--green">کالای اصل</span>
                @if(!is_null($rating))
                    <span class="nx-badge nx-badge--green">عملکرد {{ nexus_fa_num($rating) }}</span>
                @endif
                @if(!is_null($satisfaction))
                    <span class="nx-badge nx-badge--cyan"><span class="text-success">{{ $satisfaction }}</span>٪ رضایت</span>
                @endif
            </div>
        </div>
    </div>
</td>

<td>
    <div class="nx-store-guarantee"><svg><use href="#i-check"/></svg> آماده ارسال</div>
</td>

<td>
    @if(count($guarantees))
        <div class="nx-store-guarantee"><svg><use href="#i-shield"/></svg> {{ implode('، ', $guarantees) }}</div>
    @else
        <span class="nx-note">—</span>
    @endif
</td>

<td>
    <div class="nx-store-price">
        @if($price->hasDiscount())
            <del>{{ nexus_fa_num(number_format($price->regularPrice())) }}</del>
        @endif
        <b class="new fw-bold">{{ nexus_fa_num(number_format($price->salePrice())) }}</b>
        <small>تومان</small>
    </div>
</td>

<td>
    <button type="button"
            class="nx-btn nx-btn--primary nx-btn--sm add-to-cart js-btn-add-to-cart"
            data-price_id="{{ $price->id }}"
            data-action="{{ route('front.cart.store', ['product' => $product]) }}"
            data-product="{{ $product->slug }}">
        <svg width="14" height="14"><use href="#i-basket"/></svg> افزودن به سبد خرید
    </button>
</td>
