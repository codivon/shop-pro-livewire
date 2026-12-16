{{-- =====================================================================
    باکس فروشنده / عملکرد / شناسه / ارسال — زبان طراحی NEXSU
    موضع: داخل ستون خرید (پاسخ AJAX تعویض تنوع؛ از product-info include می‌شود)
    هوک‌های JS قدیمی: .sku-label (کپی شناسه) / #seller-count-row + .js-seller-count
    منطق قدیمی عیناً حفظ شده (محاسبهٔ فروشندگان یکتا از get_stores).
    ===================================================================== --}}
{{-- شرط فقط «قابل خرید بودن» است؛ امتیاز/شناسه حالا داخل همین باکس‌اند
     و باید در همهٔ فروشگاه‌ها (با یا بدون چندفروشندگی) نمایش داده شوند --}}
@if($product->addableToCart() && $selected_price)
    @php
        $stores_attribute_prices = [];
        if (is_array($get_stores) && !empty($get_stores['attribute_prices'])) {
            $stores_attribute_prices = $get_stores['attribute_prices'];
        }

        $uniqueSellers = [];
        foreach ($stores_attribute_prices as $attribute_prices) {
            $sellerKey = $attribute_prices->seller_id ?? 'site';
            $uniqueSellers[$sellerKey] = true;
        }
        $totalUniqueSellers = count($uniqueSellers);

        $currentSeller = $selected_price->seller_id ?? 'site';

        $otherSellersCount = 0;
        foreach ($uniqueSellers as $seller => $value) {
            if ($seller != $currentSeller) {
                $otherSellersCount++;
            }
        }
    @endphp

    <div class="nx-card nx-card-pad mt16">
        {{-- امتیاز/دیدگاه/پرسش‌ها: دو کارت آماری --}}
        @php
            $reviewsCount = (int) ($product->reviews_count ?? 0);
            $questionsCount = (int) $product->comments()->accepted()->count();
            $ratingValue = $product->rating ? ((float) $product->rating) : null;
        @endphp
        @if ($ratingValue || $questionsCount)
            <div class="flex g8" style="margin-bottom:14px">
                @if ($ratingValue)
                    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" style="flex:1" data-activate-tab="comments"
                            aria-label="مشاهده دیدگاه‌های محصول">
                        <span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ nexus_fa_num(number_format($ratingValue, 1)) }}</span>
                        <span class="nx-note">({{ nexus_fa_num($reviewsCount) }} دیدگاه)</span>
                    </button>
                @endif
                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm {{ $ratingValue ? '' : 'nx-btn--block' }}" style="{{ $ratingValue ? 'flex:1' : 'width:100%' }}" data-activate-tab="questions" aria-label="مشاهده پرسش و پاسخ‌های محصول">
                    <svg width="14" height="14"><use href="#i-help"/></svg>
                    {{ $questionsCount ? nexus_fa_num($questionsCount) . ' پرسش و پاسخ' : 'ثبت پرسش' }}
                </button>
            </div>
        @endif

        <ul class="nx-seller-aside-list" style="list-style:none;padding:0;margin:0;display:grid;gap:10px">
            {{-- فروشنده --}}
            <li class="flex aic jbc g8">
                <span class="nx-note"><svg width="14" height="14" style="vertical-align:-2px"><use href="#i-store"/></svg> فروشنده:</span>
                @if($selected_price->seller)
                    <a class="nx-seller-name" style="display:inline-flex;align-items:center;gap:5px"
                       href="{{ route('front.showSellerStore', $selected_price->seller) }}">
                        @if($selected_price->seller->seller_info->logo)
                            <img src="{{ nexus_img($selected_price->seller->seller_info->logo, 96, 96, true) }}"
                                 style="border-radius:99px;object-fit:cover" width="22" height="22" alt="seller" loading="lazy" decoding="async">
                        @else
                            <svg width="14" height="14" style="color:var(--green)"><use href="#i-shield"/></svg>
                        @endif
                        {{ $selected_price->seller->seller_info->business_name }}
                        <svg width="14" height="14" style="color:var(--green)"><use href="#i-shield"/></svg>
                    </a>
                @else
                    <a class="nx-seller-name" style="display:inline-flex;align-items:center;gap:5px"
                       href="{{ route('front.index') }}">
                        <svg width="14" height="14" style="color:var(--green)"><use href="#i-shield"/></svg>
                        {{ option('info_site_title', 'او پی شاپ') }}
                    </a>
                @endif
            </li>

            {{-- عملکرد فروشنده --}}
            <li class="flex aic jbc g8">
                <span class="nx-note"><svg width="14" height="14" style="vertical-align:-2px"><use href="#i-trend"/></svg> عملکرد:</span>
                <span class="nx-seller-name nx-t-green">عالی</span>
            </li>

            {{-- شناسه کالا (کلیک = کپی) --}}
            <li class="flex aic jbc g8">
                <span class="nx-note"><svg width="14" height="14" style="vertical-align:-2px"><use href="#i-tag"/></svg> شناسه:</span>
                <span class="nx-seller-name sku-label" title="کپی شناسه محصول" style="cursor:pointer">
                    <span dir="ltr">{{ $selected_price->product->product_id ?: $product->id }}</span>
                </span>
            </li>

            {{-- نحوه ارسال --}}
            <li class="flex aic jbc g8">
                <span class="nx-note"><svg width="14" height="14" style="vertical-align:-2px;color:var(--volt)"><use href="#i-truck"/></svg> ارسال:</span>
                <span class="nx-seller-name">{{ $selected_price->seller ? 'توسط فروشنده' : 'از انبار فروشگاه' }}</span>
            </li>

            {{-- سایر فروشندگان --}}
            @if ($totalUniqueSellers > 1)
                <li class="flex aic jbc g8">
                    <a href="#stores-tag" id="seller-count-row"
                       class="nx-others-link js-seller-count-row">
                        <span class="js-seller-count count_stores"></span>
                        {{ $otherSellersCount }} فروشنده دیگر
                    </a>
                </li>
            @endif
        </ul>

        @if ($product->labels->count())
            <div class="flex g8 wrap-f mt12">
                @foreach ($product->labels as $label)
                    <span class="nx-badge nx-badge--volt">{{ $label->title }}</span>
                @endforeach
            </div>
        @endif
    </div>
@endif
