@php
    $displayedStores = [];
    $siteStoreCount = 0;
@endphp

{{-- جدول فروشندگان — مارکاپ سانیار multi-seller --}}
<table class="table main-table rounded-0 mb-0 align-middle">
    <tbody class="text-center">
@foreach($attribute_prices as $attribute_price)
    @php
        $price = $prices[$attribute_price->price_id] ?? null;

        /* فاز ۲۸۵ — product_id ردیف pivot می‌تواند خالی باشد؛ محصول از فالبک قیمت/نقشهٔ محصولات */
        $product = $price
            ? ($products[$attribute_price->product_id]
                ?? ($products[$price->product_id ?? null] ?? (collect($products)->first() ?: null)))
            : null;
        $variant = $sellers[$attribute_price->seller_id] ?? null;

        if (!$price || $price->stock <= 0) continue;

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
