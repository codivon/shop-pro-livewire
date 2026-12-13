@php
    $displayedStores = [];
    $siteStoreCount = 0;
@endphp

{{-- ============================================================
     فروشندگان کالا — پاسخ AJAX «front.products.get_stores» (JSON: {html, has_stores})
     ---------------------------------------------------------------------------
     قرارداد حیاتی با JS صفحهٔ تک‌محصول (renderStoresHtml در show.blade.php):
       • به‌ازای هر فروشنده یک <tr class="table-suppliers-row"> رندر می‌شود؛
         پوستهٔ <table>/<tbody> الزامی است چون DOMParser تگ‌های tr/td بیرون از
         جدول را حذف می‌کند و پاسخ AJAX هیچ‌وقت مستقیم نمایش داده نمی‌شود —
         JS آن را می‌خواند و به کارت‌های .seller-row قالب ویترین بازسازی می‌کند.
       • h6 > a → نام و لینک فروشنده (نبودِ href یعنی فروشندهٔ خودِ سایت)
       • td سوم → گارانتی | td چهارم → قیمت (del = قیمت قبل از تخفیف، .fw-bold = قیمت فروش)
       • .text-success → عدد رضایت (JS خودش «٪ رضایت» را می‌سازد)
       • .add-to-cart با data-price_id / data-action / data-product → افزودن به سبد فروشنده‌محور
       • input[name="count_stores"] → تعداد فروشندگان (بدون فروشندهٔ سایت)
     متغیرهای ورودی از کنترلر (get_stores): $attribute_prices, $attribute_prices_site,
     $products, $sellers, $prices, $attributes — عیناً حفظ شده.
     مارک‌آپ بر پایهٔ بخش «فروشندگان این کالا» در product-3.html قالب ویترین.
     ============================================================ --}}
<table class="vit-stores-table">
    <tbody>
@foreach($attribute_prices as $attribute_price)
    @php
        $price = $prices[$attribute_price->price_id] ?? null;

        /* فاز ۲۸۵ — product_id ردیف pivot می‌تواند خالی باشد؛ محصول از فالبک
           قیمت/نقشهٔ محصولات گرفته می‌شود (هلپر همیشه خودِ محصول را در نقشه می‌گذارد) */
        $product = $price
            ? ($products[$attribute_price->product_id]
                ?? ($products[$price->product_id ?? null] ?? (collect($products)->first() ?: null)))
            : null;

        if (!$price || $price->stock <= 0) continue;

        /* فاز ۲۸۴ — هویت فروشندهٔ ردیف با فالبک pivot ?: prices.seller_id.
           ردیف‌های قدیمی که attribute_price.seller_id شان خالی مانده بود
           به‌اشتباه «فروشگاه اصلی» نام‌گذاری می‌شدند در حالی که قیمتشان
           متعلق به فروشنده بود (هم‌قرارداد با get_stores_helper و show). */
        $vitrRowSellerId = filled($attribute_price->seller_id ?? null)
            ? (int) $attribute_price->seller_id
            : (filled($price->seller_id ?? null) ? (int) $price->seller_id : null);
        $variant = $vitrRowSellerId ? ($sellers[$vitrRowSellerId] ?? null) : null;

        // Get attributes for this price/product combination — فاز ۲۸۵: فقط با price_id
        // (فیلتر product_id روی ردیف‌های قدیمیِ بدون product_id، گارانتی‌ها را خالی می‌کرد)
        $priceAttributes = \Illuminate\Support\Facades\DB::table('attribute_price')
            ->where('price_id', $attribute_price->price_id)
            ->get();

        $guarantees = [];
        foreach ($priceAttributes as $attr) {
            $attribute = $attributes[$attr->attribute_id] ?? null;
            if ($attribute) {
                $guarantees[] = $attribute->name;
            }
        }

        $isSiteStore = !$variant;
        if ($isSiteStore) $siteStoreCount++;
    @endphp

    @if($isSiteStore)
        <tr class="table-suppliers-row table-suppliers-row-active">
            @include('front::products.partials.store-row', [
                'sellerName' => option('info_site_title', 'او پی شاپ'),
                'rating' => 5,
                'satisfaction' => 100,
                'isSiteStore' => true,
                'price' => $price,
                'product' => $product,
                'guarantees' => $guarantees,
                'isNewSeller' => false
            ])
        </tr>
    @else
        @php $displayedStores[] = $attribute_price->id; @endphp
        <tr class="table-suppliers-row {{ $loop->first ? 'table-suppliers-row-active' : '' }} {{ $loop->index > 2 ? 'in-filter in-list' : '' }}">
            @include('front::products.partials.store-row', [
                'sellerName' => $variant->business_name,
                'sellerUrl' => route('front.showSellerStore', ['seller' => $variant->seller]),
                'rating' => $variant->operation ?? null,
                'satisfaction' => $variant->satisfaction ?? null,
                'isSiteStore' => false,
                'price' => $price,
                'product' => $product,
                'guarantees' => $guarantees,
                'isNewSeller' => empty($variant->operation)
            ])
        </tr>
    @endif
@endforeach
    </tbody>
</table>

<input name="count_stores" type="hidden" value="{{ count($displayedStores) }}">
<input name="count_stores_zero" type="hidden" value="فروشنده {{ option('info_site_title', 'او پی شاپ') }}">
