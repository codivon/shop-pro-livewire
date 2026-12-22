{{-- ============================================================
    NexusTheme — NX-05 ریل تخفیف‌ها (DEALS FEED)
    ------------------------------------------------------------
    فاز ۲۰ — جداسازی: بنر «پیشنهاد شگفت‌انگیز» به ویجت مستقل
    «nx23-deal-banner» منتقل شد و این ویجت فقط سربرگ + ریل کارت‌های
    nx-pcard--tilt با نوار موجودی است.
    تعداد نمایش دسکتاپ/موبایل با nx-per-set + متغیرهای --nx-perd/--nx-perm
    (پیش‌فرض ۶ دسکتاپ / ۲ موبایل) به CSS سپرده می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* فاز ۲۵ — فیلترهای استاندارد محصولات: مرتب‌سازی بر اساس + ویژه/تخفیف/موجود
       (پیش‌فرض همین ویجت = شگفت‌انگیزها؛ اگر کم بود به تازه‌ترین‌ها فالبک می‌شود) */
    $nxFdealsFilters = nexus_widget_product_filters($widget, ['count' => max(1, (int) nexus_copt($widget, 'count', 8))], 'special');
    $nxProducts = nexus_widget_products($widget, $nxFdealsFilters);
    if (count($nxProducts) < 2) {
        $nxProducts = nexus_widget_products($widget, array_merge($nxFdealsFilters, ['source' => 'newest', 'only_special' => 'no', 'only_discount' => 'no']));
    }

    /* فاز ۲۰ — تعداد نمایش دسکتاپ/موبایل ریل (پیش‌فرض ۶/۲) */
    $nxPerD = max(2, min(10, (int) nexus_copt($widget, 'per_desktop', 6) ?: 6));
    $nxPerM = max(1, min(6, (int) nexus_copt($widget, 'per_mobile', 2) ?: 2));

    $nxShowStock = nexus_copt($widget, 'show_stock', 'yes') === 'yes';
    $nxShowTilt = nexus_copt($widget, 'show_tilt', 'yes') === 'yes';
    $nxRailId = 'nxFdeals' . ($widget->id ?? uniqid());

    $nxTag = trim((string) nexus_copt($widget, 'head_tag', 'DEALS FEED'));
    $nxTitle = trim((string) nexus_copt($widget, 'title', 'سوخت‌رسان تخفیف‌ها'));
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="ریل تخفیف‌ها">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($nxTitle !== '' && count($nxProducts))
            <div class="nx-sec-head mt32" data-reveal>
                <div>
                    @if($nxTag !== '')<span class="nx-sec-tag">{{ $nxTag }}</span>@endif
                    <h3 style="font-size:20px;font-weight:800">{{ $nxTitle }}</h3>
                </div>
                <div class="nx-rail-nav">
                    <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                    <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                </div>
            </div>
            <div class="nx-rail nx-rail--wide nx-per-set" id="{{ $nxRailId }}" data-reveal style="--nx-perd:{{ $nxPerD }};--nx-perm:{{ $nxPerM }}">
                @foreach($nxProducts as $nxProduct)
                    @php
                        $nxOff = front_product_discount_percent($nxProduct);
                        $nxPrice = $nxProduct->getLowestPrice(true);
                        $nxOld = $nxProduct->getLowestDiscount(true);
                        $nxImg = $nxProduct->image ? nexus_img($nxProduct->image, 320, 320) : asset('/no-image-product.svg');
                        /* نوار موجودی — بر پایهٔ stock تنوع ارزان‌ترین قیمت */
                        $nxStock = (int) ($nxProduct->lowestPrice->stock ?? 0);
                        $nxStockPct = min(92, max(10, $nxStock >= 10 ? 88 : $nxStock * 9));
                        $nxStockLbl = $nxStock > 0 ? 'فقط ' . nexus_fa_num($nxStock) . ' عدد باقی مانده' : 'ناموجود';
                    @endphp
                    <article class="nx-pcard{{ $nxShowTilt ? ' nx-pcard--tilt' : '' }}"@if($nxShowTilt) data-tilt="7"@endif>
                        <div class="nx-pcard-media">
                            @if($nxOff && $nxOff > 0)<span class="nx-discount">−{{ nexus_fa_num($nxOff) }}٪</span>@endif
                            <a href="{{ route('front.products.show', ['product' => $nxProduct]) }}"><img src="{{ $nxImg }}" alt="{{ $nxProduct->image_alt ?: $nxProduct->title }}" loading="lazy"></a>
                            <div class="nx-pcard-actions">
                                @if (class_exists(\Livewire\Livewire::class))
                                    <livewire:nexus-favorites-button :product="$nxProduct" :key="'nexus-favorites-fdeal-'.$nxProduct->id" />
                                @else
                                    <button type="button" class="nx-fav js-card-favorites" data-product="{{ $nxProduct->id }}" data-action="{{ route('front.favorites.store') }}" aria-label="علاقه‌مندی"><svg width="16" height="16"><use href="#i-heart"/></svg></button>
                                @endif
                            </div>
                        </div>
                        <div class="nx-pcard-body">
                            <div class="nx-pcard-title"><a href="{{ route('front.products.show', ['product' => $nxProduct]) }}">{{ $nxProduct->title }}</a></div>
                            <div class="nx-pcard-meta">
                                @if((float) ($nxProduct->rating ?? 0) > 0)
                                    <span class="nx-rating"><svg><use href="#i-star"/></svg>{{ nexus_fa_num(str_replace('.', '٫', number_format($nxProduct->rating, 1))) }}</span>
                                @endif
                                @if($nxProduct->category)
                                    <span>{{ $nxProduct->category->title }}</span>
                                @endif
                            </div>
                            <div class="nx-pcard-foot">
                                <div class="nx-price nx-price--special">
                                    @if($nxOld && $nxOld > $nxPrice)<del>{{ nexus_fa_num(number_format($nxOld)) }}</del>@endif
                                    @if($nxPrice !== null)<b>{{ nexus_fa_num(number_format($nxPrice)) }}<small>تومان</small></b>@else<b style="font-size:13px">{{ nexus_fa_num($nxProduct->getLowestPrice()) }}</b>@endif
                                </div>
                                <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.products.show', ['product' => $nxProduct]) }}" aria-label="مشاهده و خرید"><svg width="15" height="15"><use href="#i-cart"/></svg></a>
                            </div>
                            @if($nxShowStock)
                                <div class="nx-stock-bar"><i style="width:{{ $nxStockPct }}%"></i></div>
                                <span style="font-size:10px;color:var(--muted)">{{ $nxStockLbl }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
