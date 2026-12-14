{{-- =====================================================================
    جزیرهٔ تنوع‌های تک‌محصول — VITRIN Theme (بازنویسی بر پایهٔ product-3.html)
    ---------------------------------------------------------------------------
    این فایل پاسخ AJAX تعویض تنوع است (ProductController@prices):
      compact($product, $selected_price, $attributeGroups, $get_stores, $include_quick_buy)
    قرارداد حیاتی با JS صفحهٔ show (تابع fetchPrices — پاسخ با DOMParser خوانده
    می‌شود و «در صفحه تزریق نمی‌شود»)؛ این سه selector نباید بشکنند:
      ۱) input.variant-selector  → هم‌گام‌سازی checked/disabled چیپ‌ها با
         تطبیق name="attributes_group[N][]" و value (عیناً مثل صفحهٔ show)
      ۲) #js-product-variants-data → جزیرهٔ JSON (vitrin_variants_payload)
      ۳) .js-mini-buy-box .qbm-value → نام فروشندهٔ تنوع جدید (اولین .qbm-value
         در سند = فروشنده) برای به‌روزرسانی .js-vit-seller صفحه
    منطق قدیمی ۱۰۰٪ حفظ شده (حلقهٔ گروه‌ها/گارد null/انتخاب پیش‌فرض/ثابت‌ها).
    ===================================================================== --}}
<div class="product-info-block">

    @if ($product->category)
        {{-- مسیر دسته‌بندی — ساختار breadcrumb قالب ویترین (هم‌شکل vitrin-breadcrumbs) --}}
        <div class="row g8 fs12 sub wrap-f" aria-label="مسیر دسته‌بندی">
            @foreach ($product->category->parents() as $parent)
                <a href="{{ route('front.products.category', ['category' => $parent]) }}">{{ $parent->title }}</a>
                <svg class="ic ic12" style="opacity:.5"><use href="#i-chevl"/></svg>
            @endforeach
            <span class="fw7" style="color:var(--ink)">{{ $product->category->title }}</span>
        </div>
    @endif

    {{-- عنوان + نام لاتین — ptitle/pen قالب ویترین --}}
    <div class="ptitle mt14">
        <h1>{{ $product->title }}</h1>
        @if ($product->title_en)
            {{-- dir=ltr فقط برای رندر صحیح حروف لاتین می‌ماند --}}
            <div class="pen" dir="ltr">{{ $product->title_en }}</div>
        @endif
    </div>

    {{-- برند — ردیف متا قالب ویترین؛ لینک و تصویر برند از منطق قدیمی --}}
    @if ($product->brand)
        <div class="pmeta-row mt14">
            <a href="{{ route('front.brands.show', ['brand' => $product->brand]) }}" class="m">
                @if ($product->brand->image)
                    <img src="{{ vitrin_img($product->brand->image, 120, 120) }}" alt="{{ $product->brand->name }}"
                         width="20" height="20" style="border-radius:6px;object-fit:cover"
                         loading="lazy" decoding="async">
                @else
                    <svg class="ic ic14"><use href="#i-tag"/></svg>
                @endif
                {{ $product->brand->name }}
            </a>
        </div>
    @endif

    <div class="product-meta-feature mt14">
        @if ($product->specialSpecifications()->count())
            {{-- ویژگی‌های شاخص — spec-chip قالب ویترین؛ ۵ ردیف اول نمایان،
                 بقیه با کلاس قدیمی product-params-more (توگل قدیمی حفظ شده) --}}
            <div class="wfull p12 product-meta-feature-items">
                <div class="grid gc2">
                    @foreach ($product->specialSpecifications() as $specification)
                        <div class="spec-chip {{ $loop->index >= 5 ? 'product-params-more' : '' }}">
                            <span class="k">{{ $specification->name }}:</span>
                            <span class="v">{{ $specification->pivot->value }}</span>
                        </div>
                    @endforeach
                </div>
                @if ($product->specialSpecifications()->count() > 5)
                    {{-- توگل «موارد بیشتر» — هوک‌های قدیمی product-params-more-handler /
                         show-more / show-less / snr-toggle-icon حفظ شده --}}
                    <button type="button" class="btn btn-ghost btn-sm mt12 snr-more-toggle product-params-more-handler"
                            role="button" tabindex="0">
                        <span class="show-more">موارد بیشتر… <svg class="ic ic14 snr-toggle-icon"><use href="#i-chevd"/></svg></span>
                        <span class="show-less" hidden>موارد کمتر <svg class="ic ic14 snr-toggle-icon"><use href="#i-arrowup"/></svg></span>
                    </button>
                @endif
            </div>
        @endif

        @if ($product->short_description)
            {{-- معرفی کوتاه — a-body قالب ویترین؛ هوک‌های قدیمی mask-handler /
                 is-masked / show-more / show-less حفظ شده --}}
            <div class="mt16 product-additional-info">
                <div class="a-body product-additional-item is-masked">
                    {!! nl2br($product->short_description) !!}
                </div>
                <button type="button" class="btn btn-ghost btn-sm mt12 mask-handler snr-more-toggle"
                        role="button" tabindex="0">
                    <span class="show-more">مشاهده بیشتر <svg class="ic ic14 snr-toggle-icon"><use href="#i-chevd"/></svg></span>
                    <span class="show-less" hidden>مشاهده کمتر <svg class="ic ic14 snr-toggle-icon"><use href="#i-arrowup"/></svg></span>
                </button>
            </div>
        @endif
    </div>

    @if ($product->suggestionCount())
        {{-- رضایت خریداران — ردیف متا قالب ویترین (همان داده‌های قدیمی) --}}
        <div class="pmeta-row mt14">
            <span class="m" title="{{ $product->suggestionCount() }} نفر از خریداران این کالا را پیشنهاد کرده‌اند">
                <svg class="ic ic14 green"><use href="#i-thumbup"/></svg>
                {{ vitrin_fa_num($product->suggestionPercent()) }}٪ رضایت خریداران
                ({{ vitrin_fa_num($product->suggestionCount()) }} نفر)
            </span>
        </div>
    @endif

    {{-- فروشنده/عملکرد/شناسه/ارسال — پارشال قدیمی؛ متغیر get_stores داخل آن
         مصرف می‌شود و پاسخ AJAX آن را دریافت می‌کند (دست‌نخورده) --}}
    @include('front::products.partials.product-seller-aside')

    @php
        $prevAttribute = null;
        $groups = [];
        $selectedAttributesIds = [];
        $groupIndex = 0;
        /* گروه‌های تک‌گزینه‌ای (ثابت: اندازه/وضعیت کالا/اصالت کالا …)
           ردیف انتخابگر نمی‌گیرند؛ اینپوت مخفی‌شان رندر می‌شود تا
           موتور قیمت (AJAX prices) همچنان مجموعهٔ کامل ویژگی‌ها را بگیرد. */
        $constantVariants = [];
    @endphp

    @foreach ($attributeGroups as $attributeGroup)
        @php
            $attributes = $product->get_attributes($attributeGroup, $prevAttribute, $groups, $selectedAttributesIds);

            // اگر گروه ویژگی قابل نمایش نباشد، رد شو
            if (!$attributes) continue;

            $groupAttributes = collect($attributes)->values();

            if ($groupAttributes->count() <= 1) {
                $single = $groupAttributes->first();
                if ($single) {
                    $selectedAttributesIds[] = $single->id;
                    $prevAttribute = $single;
                    $constantVariants[] = ['group' => $attributeGroup, 'attribute' => $single];
                }
                $groups[] = $attributeGroup;
                $groupIndex++;
                continue;
            }

            $isFirstGroup = ($groupIndex == 0);
            $hasSelectedInGroup = false;
            $currentSelectedAttrIds = $selectedAttributesIds;

            /* فاز ۲۹۲ — تنوع‌های ناموجود نمایش داده نمی‌شوند (هم‌قرارداد صفحهٔ show):
               نقشهٔ موجودی گروه یک‌بار محاسبه می‌شود؛ گروهِ بی‌موجودی کلاً حذف و
               انتخاب پیش‌فرض روی «آخرین ویژگیِ موجود» می‌افتد. */
            $vitStockedMap = [];
            foreach (collect($attributes) as $vitAttr) {
                $vitStockedMap[$vitAttr->id] = $isFirstGroup
                    ? $product->hasAttributeStock($vitAttr)
                    : $product->hasAttributeStock($vitAttr, $currentSelectedAttrIds);
            }
            $vitStockedAttrs = collect($attributes)->filter(fn ($a) => $vitStockedMap[$a->id] ?? false);
            $vitDefaultAttrId = $vitStockedAttrs->isNotEmpty() ? $vitStockedAttrs->last()->id : null;
        @endphp

        @if ($attributeGroup->type == 'color' && $vitStockedAttrs->isNotEmpty())
            {{-- انتخاب رنگ — vchip رنگی قالب ویترین (sw + ساختار JS حفظ شده:
                 js-c-ui-variant / product-attribute / ui-variant-color / unavailable / on+selected) --}}
            <div class="mt16 product-variants vit-vg vit-vg-color">
                <div class="variant-label">
                    {{ $attributeGroup->name }}:
                    @php
                        /* گارد null: اگر ترکیب تنوع هیچ قیمت فروش‌پذیری نداشت
                           (مسیر AJAX prices با ویژگیِ فقط-ناموجود)، $selected_price می‌شود
                           null و این خط فاج می‌داد — گارد قدیمی حفظ شده است. */
                        $selectedColor = $selected_price
                            ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                            : null;
                    @endphp
                    <b>{{ $selectedColor ? $selectedColor->name : '' }}</b>
                </div>
                <div class="variant-row">
                    @foreach ($attributes as $attribute)
                        @php
                            // بررسی موجودی — نقشهٔ از پیش محاسبه‌شدهٔ گروه (فاز ۲۹۲)
                            $hasStock = $vitStockedMap[$attribute->id] ?? false;

                            // بررسی انتخاب شده بودن
                            $isSelected = $selected_price
                                ? (bool) $selected_price->get_attributes()->find($attribute->id)
                                : false;

                            if ($isSelected) {
                                $hasSelectedInGroup = true;
                                $prevAttribute = $attribute;
                                $selectedAttributesIds[] = $attribute->id;
                            }
                        @endphp

                        {{-- فاز ۲۹۲ — تنوع ناموجود اصلاً رندر نمی‌شود --}}
                        @continue(! $hasStock)

                        <label class="vchip js-c-ui-variant product-attribute ui-variant-color {{ $isSelected ? 'on selected' : '' }}"
                               for="variant-color-{{ $attribute->id }}"
                               title="{{ $attribute->name }}">
                            <input type="radio"
                                   title="{{ $attribute->name }}"
                                   data-product="{{ $product->slug }}"
                                   value="{{ $attribute->id }}"
                                   name="attributes_group[{{ $loop->parent->iteration }}][]"
                                   id="variant-color-{{ $attribute->id }}"
                                   class="js-variant-selector variant-selector"
                                {{ $isSelected ? 'checked' : '' }}>
                            <span class="sw ui-variant-shape"
                                  data-colorname="{{ $attribute->name }}"
                                  style="background-color: {{ $attribute->value }}"></span>
                            {{ $attribute->name }}
                        </label>
                    @endforeach
                </div>
            </div>

        @elseif ($attributeGroup->type != 'color' && $vitStockedAttrs->isNotEmpty())
            {{-- سایر ویژگی‌ها (سایز/انتخابی/گارانتی) — vchip متنی قالب ویترین --}}
            <div class="mt16 product-variant product-variants vit-vg">
                <div class="variant-label">
                    {{ $attributeGroup->name }}:
                    @php
                        /* نام تنوع انتخاب‌شده جلوی عنوان گروه؛ اگر نام ویژگی با نام
                           گروه شروع شود (مثل «گارانتی» و «گارانتی ۱۸ ماهه …»)، آن
                           پیشوند از سربرگ بریده می‌شود — منطق قدیمی حفظ شده است. */
                        $selectedGroupAttr = $selected_price
                            ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                            : null;
                        if (!$selectedGroupAttr) {
                            /* فاز ۲۹۲ — فالبک سربرگ به «آخرین ویژگیِ موجود» */
                            $selectedGroupAttr = $vitStockedAttrs->isNotEmpty() ? $vitStockedAttrs->last() : null;
                        }

                        $headingAttrName = $selectedGroupAttr ? $selectedGroupAttr->name : '';
                        if ($headingAttrName && mb_strpos($headingAttrName, $attributeGroup->name . ' ') === 0) {
                            $headingAttrName = trim(mb_substr($headingAttrName, mb_strlen($attributeGroup->name . ' ')));
                        }
                    @endphp
                    <b id="attributeGroup-{{ $attributeGroup->id }}">{{ $headingAttrName }}</b>
                </div>
                <div class="variant-row type-list">
                    @foreach ($attributes as $attribute)
                        @php
                            // بررسی موجودی — نقشهٔ از پیش محاسبه‌شدهٔ گروه (فاز ۲۹۲)
                            $hasStock = $vitStockedMap[$attribute->id] ?? false;

                            // بررسی انتخاب شده بودن
                            $isSelected = $selected_price
                                ? (bool) $selected_price->get_attributes()->find($attribute->id)
                                : false;

                            if ($isSelected) {
                                $hasSelectedInGroup = true;
                                $prevAttribute = $attribute;
                                $selectedAttributesIds[] = $attribute->id;
                            }

                            // انتخاب پیش‌فرض — فاز ۲۹۲: آخرین ویژگیِ موجود
                            if ($loop->last && !$isSelected && !$hasSelectedInGroup && $vitDefaultAttrId === $attribute->id) {
                                $isSelected = true;
                                $hasSelectedInGroup = true;
                                $prevAttribute = $attribute;
                                $selectedAttributesIds[] = $attribute->id;
                            }
                        @endphp

                        {{-- فاز ۲۹۲ — تنوع ناموجود اصلاً رندر نمی‌شود --}}
                        @continue(! $hasStock)

                        <label class="vchip js-c-ui-variant product-attribute ui-variant {{ $isSelected ? 'on selected' : '' }}"
                               for="attribute-{{ $loop->parent->iteration }}-{{ $attribute->id }}"
                               title="">
                            <input data-product="{{ $product->slug }}"
                                   type="radio"
                                   value="{{ $attribute->id }}"
                                   name="attributes_group[{{ $loop->parent->iteration }}][]"
                                   class="variant-selector"
                                   id="attribute-{{ $loop->parent->iteration }}-{{ $attribute->id }}"
                                {{ $isSelected ? 'checked' : '' }}>
                            <span class="ui-variant--check {{ $attributeGroup->type == 'select' ? 'select' : '' }}">{{ $attribute->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        @php
            $groups[] = $attributeGroup;
            $groupIndex++;
        @endphp
    @endforeach

    @php
        $prevAttribute = null;
        $groups = null;
        $selectedAttributesIds = [];
        $groupIndex = 0;
    @endphp

    {{-- اینپوت‌های مخفی گروه‌های تک‌گزینه‌ای: بدون ردیف انتخابگر،
         اما در مجموعهٔ انتخاب‌های موتور قیمت حساب می‌شوند (عیناً مثل قدیمی) --}}
    @if (count($constantVariants))
        <div class="product-variants-constant js-product-variants-constant" aria-hidden="true">
            @foreach ($constantVariants as $constantVariant)
                <input type="radio" value="{{ $constantVariant['attribute']->id }}"
                       name="attributes_group[{{ $constantVariant['group']->id }}][]"
                       data-product="{{ $product->slug }}"
                       id="attribute-constant-{{ $constantVariant['attribute']->id }}" checked>
            @endforeach
        </div>
    @endif

    @if ($product->sizeType)
        {{-- راهنمای سایزبندی — دکمهٔ ثانویهٔ قالب ویترین؛ هم هوک قدیمی
             (data-bs-toggle → #size-modal) و هم هوک جدید تم (data-vit-size-modal) --}}
        <div class="mt14">
            <button type="button" class="sec-more" data-bs-toggle="modal" data-bs-target="#size-modal"
                    data-vit-size-modal>
                <svg class="ic ic14"><use href="#i-list"/></svg> راهنمای سایزبندی
            </button>
        </div>
    @endif

    {{-- باکس اقدام: قیمت/موجودی + افزودن به سبد — ستون خرید product-3.html قالب --}}
    @include('front::products.partials.product-info-sidebar')

    {{-- جزیرهٔ دادهٔ تنوع‌ها برای به‌روزرسانی لحظه‌ای قیمت سمت کلاینت — عیناً
         قرارداد قدیمی: vitrin_variants_payload + id=js-product-variants-data.
         چون همین پارشال پس از هر تغییر تنوع به JS برمی‌گردد، جزیره همیشه تازه است. --}}
    <script type="application/json" id="js-product-variants-data" aria-hidden="true">{!! json_encode(vitrin_variants_payload($product), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    {{-- رندر سرورِ کارت خرید سریع هنگام AJAX تعویض تنوع (فقط از
         مسیر ProductController@prices با include_quick_buy=true). هوک قدیمی
         js-quick-buy-replacement حفظ شده؛ d-none بوت‌استرپ به hidden تبدیل شد.
         JS صفحهٔ show از داخل همین باکس، .qbm-value (نام فروشندهٔ تنوع جدید)
         را می‌خواند. --}}
    @if (!empty($include_quick_buy))
        <div class="js-quick-buy-replacement" hidden aria-hidden="true">
            @include('front::products.partials.quick-buy-box')
        </div>
    @endif

</div>
