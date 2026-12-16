{{-- =====================================================================
    جزیرهٔ تنوع‌های تک‌محصول — NexusTheme (زبان طراحی NEXSU)
    ---------------------------------------------------------------------------
    این فایل پاسخ AJAX تعویض تنوع است (ProductController@prices):
      compact($product, $selected_price, $attributeGroups, $get_stores, $include_quick_buy)
    قرارداد حیاتی با JS صفحهٔ show (تابع fetchPrices — پاسخ با DOMParser خوانده
    می‌شود و «در صفحه تزریق نمی‌شود»)؛ این selectorها نباید بشکنند:
      ۱) input.variant-selector  → هم‌گام‌سازی checked/disabled چیپ‌ها با
         تطبیق name="attributes_group[N][]" و value (عیناً مثل صفحهٔ show)
         + کلاس is-on روی label انتخاب‌شده
      ۲) #js-product-variants-data → جزیرهٔ JSON (nexus_variants_payload)
      ۳) .js-mini-buy-box .qbm-value → نام فروشندهٔ تنوع جدید (اولین .qbm-value
         در سند = فروشنده) برای به‌روزرسانی .js-vit-seller صفحهٔ show
    منطق قدیمی ۱۰۰٪ حفظ شده (حلقهٔ گروه‌ها/گارد null/انتخاب پیش‌فرض/ثابت‌ها).
    ===================================================================== --}}
<div class="product-info-block">

    @if ($product->category)
        {{-- مسیر دسته‌بندی --}}
        <div class="flex g8 nx-note wrap-f" aria-label="مسیر دسته‌بندی">
            @foreach ($product->category->parents() as $parent)
                <a href="{{ route('front.products.category', ['category' => $parent]) }}">{{ $parent->title }}</a>
                <svg width="12" height="12" style="opacity:.5"><use href="#i-chevl"/></svg>
            @endforeach
            <b style="color:var(--text)">{{ $product->category->title }}</b>
        </div>
    @endif

    {{-- عنوان + نام لاتین --}}
    <div style="margin-top:14px">
        <h1 style="font-size:clamp(18px,2vw,23px);font-weight:900;line-height:1.7;margin:0">{{ $product->title }}</h1>
        @if ($product->title_en)
            {{-- dir=ltr فقط برای رندر صحیح حروف لاتین می‌ماند --}}
            <div class="nx-note" dir="ltr">{{ $product->title_en }}</div>
        @endif
    </div>

    {{-- برند --}}
    @if ($product->brand)
        <div class="mt16">
            <a href="{{ route('front.brands.show', ['brand' => $product->brand]) }}" class="nx-note">
                @if ($product->brand->image)
                    <img src="{{ nexus_img($product->brand->image, 120, 120) }}" alt="{{ $product->brand->name }}"
                         width="20" height="20" style="border-radius:6px;object-fit:cover"
                         loading="lazy" decoding="async">
                @else
                    <svg width="14" height="14" style="vertical-align:-2px"><use href="#i-tag"/></svg>
                @endif
                {{ $product->brand->name }}
            </a>
        </div>
    @endif

    @if ($product->specialSpecifications()->count())
        {{-- ویژگی‌های شاخص --}}
        <div class="nx-pdp-specs mt16">
            @foreach ($product->specialSpecifications()->take(5) as $specification)
                <div class="nx-spec-chip">
                    <span class="k">{{ $specification->name }}:</span>
                    <span class="v">{{ $specification->pivot->value }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @if ($product->short_description)
        {{-- معرفی کوتاه --}}
        <div class="mt16">
            <div class="nx-note" style="font-size:12.5px;line-height:2.1;color:var(--text-2)">
                {!! nl2br($product->short_description) !!}
            </div>
        </div>
    @endif

    @if ($product->suggestionCount())
        {{-- رضایت خریداران --}}
        <div class="mt16">
            <span class="nx-note" title="{{ $product->suggestionCount() }} نفر از خریداران این کالا را پیشنهاد کرده‌اند">
                <svg width="14" height="14" style="vertical-align:-2px;color:var(--green)"><use href="#i-check"/></svg>
                {{ nexus_fa_num($product->suggestionPercent()) }}٪ رضایت خریداران
                ({{ nexus_fa_num($product->suggestionCount()) }} نفر)
            </span>
        </div>
    @endif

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

            /* تنوع‌های ناموجود نمایش داده نمی‌شوند (هم‌قرارداد صفحهٔ show):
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
            {{-- انتخاب رنگ — چیپ رنگی nx با دات .nx-cdot (ساختار JS حفظ شده:
                 js-c-ui-variant / product-attribute / ui-variant-color / is-on) --}}
            <div class="nx-vg nx-vg-color">
                <div class="nx-vg-label">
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
                <div class="nx-vg-row">
                    @foreach ($attributes as $attribute)
                        @php
                            // بررسی موجودی — نقشهٔ از پیش محاسبه‌شدهٔ گروه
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

                        {{-- تنوع ناموجود اصلاً رندر نمی‌شود --}}
                        @continue(! $hasStock)

                        <label class="nx-chip js-c-ui-variant product-attribute ui-variant-color {{ $isSelected ? 'is-on' : '' }}"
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
                            <span class="nx-cdot ui-variant-shape"
                                  data-colorname="{{ $attribute->name }}"
                                  style="background-color: {{ $attribute->value }}"></span>
                            {{ $attribute->name }}
                        </label>
                    @endforeach
                </div>
            </div>

        @elseif ($attributeGroup->type != 'color' && $vitStockedAttrs->isNotEmpty())
            {{-- سایر ویژگی‌ها (سایز/انتخابی/گارانتی) — چیپ متنی nx --}}
            <div class="nx-vg">
                <div class="nx-vg-label">
                    {{ $attributeGroup->name }}:
                    @php
                        /* نام تنوع انتخاب‌شده جلوی عنوان گروه؛ اگر نام ویژگی با نام
                           گروه شروع شود (مثل «گارانتی» و «گارانتی ۱۸ ماهه …»)، آن
                           پیشوند از سربرگ بریده می‌شود — منطق قدیمی حفظ شده است. */
                        $selectedGroupAttr = $selected_price
                            ? $selected_price->get_attributes()->where('attribute_group_id', $attributeGroup->id)->first()
                            : null;
                        if (!$selectedGroupAttr) {
                            /* فالبک سربرگ به «آخرین ویژگیِ موجود» */
                            $selectedGroupAttr = $vitStockedAttrs->isNotEmpty() ? $vitStockedAttrs->last() : null;
                        }

                        $headingAttrName = $selectedGroupAttr ? $selectedGroupAttr->name : '';
                        if ($headingAttrName && mb_strpos($headingAttrName, $attributeGroup->name . ' ') === 0) {
                            $headingAttrName = trim(mb_substr($headingAttrName, mb_strlen($attributeGroup->name . ' ')));
                        }
                    @endphp
                    <b id="attributeGroup-{{ $attributeGroup->id }}">{{ $headingAttrName }}</b>
                </div>
                <div class="nx-vg-row">
                    @foreach ($attributes as $attribute)
                        @php
                            // بررسی موجودی — نقشهٔ از پیش محاسبه‌شدهٔ گروه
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

                            // انتخاب پیش‌فرض — آخرین ویژگیِ موجود
                            if ($loop->last && !$isSelected && !$hasSelectedInGroup && $vitDefaultAttrId === $attribute->id) {
                                $isSelected = true;
                                $hasSelectedInGroup = true;
                                $prevAttribute = $attribute;
                                $selectedAttributesIds[] = $attribute->id;
                            }
                        @endphp

                        {{-- تنوع ناموجود اصلاً رندر نمی‌شود --}}
                        @continue(! $hasStock)

                        <label class="nx-chip js-c-ui-variant product-attribute ui-variant {{ $isSelected ? 'is-on' : '' }}"
                               for="attribute-{{ $loop->parent->iteration }}-{{ $attribute->id }}"
                               title="">
                            <input data-product="{{ $product->slug }}"
                                   type="radio"
                                   value="{{ $attribute->id }}"
                                   name="attributes_group[{{ $loop->parent->iteration }}][]"
                                   class="variant-selector"
                                   id="attribute-{{ $loop->parent->iteration }}-{{ $attribute->id }}"
                                {{ $isSelected ? 'checked' : '' }}>
                            {{ $attribute->name }}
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

@php /* {{-- اینپوت‌های مخفی گروه‌های تک‌گزینه‌ای: بدون ردیف انتخابگر، اما در مجموعهٔ انتخاب‌های موتور قیمت حساب می‌شوند (عیناً مثل قدیمی) */ @endphp
    @if (count($constantVariants))
        <div class="nx-variants-constant js-product-variants-constant" aria-hidden="true">
            @foreach ($constantVariants as $constantVariant)
                <input type="radio" value="{{ $constantVariant['attribute']->id }}"
                       name="attributes_group[{{ $constantVariant['group']->id }}][]"
                       data-product="{{ $product->slug }}"
                       id="attribute-constant-{{ $constantVariant['attribute']->id }}" checked>
            @endforeach
        </div>
    @endif

    @if ($product->sizeType)
        {{-- راهنمای سایزبندی — هوک قدیمی data-vit-size-modal حفظ شده --}}
        <div class="mt16">
            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-vit-size-modal>
                <svg width="14" height="14"><use href="#i-grid"/></svg> راهنمای سایزبندی
            </button>
        </div>
    @endif

    {{-- باکس اقدام: قیمت/موجودی + افزودن به سبد --}}
    @include('front::products.partials.product-info-sidebar')

    {{-- جزیرهٔ دادهٔ تنوع‌ها برای به‌روزرسانی لحظه‌ای قیمت سمت کلاینت — عیناً
         قرارداد قدیمی: nexus_variants_payload + id=js-product-variants-data.
         چون همین پارشال پس از هر تغییر تنوع به JS برمی‌گردد، جزیره همیشه تازه است. --}}
    <script type="application/json" id="js-product-variants-data" aria-hidden="true">{!! json_encode(nexus_variants_payload($product), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    {{-- رندر سرورِ کارت خرید سریع هنگام AJAX تعویض تنوع (فقط از
         مسیر ProductController@prices با include_quick_buy=true). هوک قدیمی
         js-quick-buy-replacement حفظ شده؛ JS صفحهٔ show از داخل همین باکس،
         .qbm-value (نام فروشندهٔ تنوع جدید) را می‌خواند. --}}
    @if (!empty($include_quick_buy))
        <div class="js-quick-buy-replacement" hidden aria-hidden="true">
            @include('front::products.partials.quick-buy-box')
        </div>
    @endif

</div>
