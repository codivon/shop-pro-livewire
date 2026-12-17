{{-- ============================================================
    NexusTheme — NX-07 سیستم‌های آماده (سکشن «سیستم‌های آماده»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ + تب‌های nx-tabs + ریل کارت‌های
    nx-pcard با حاشیهٔ RGB متحرک هنگام هاور (nx-rgb قالب خام — فاز ۶)
    و نشان درصد تخفیف روی رسانه. محصولات فروشگاه.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'سیستم‌های آماده', 'PREBUILT ARSENAL', 'تست‌شده، مونتاژشده، آماده‌ی جنگ', '', '', true);
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 8) ?: 8);
    $nxProducts = nexus_widget_products($widget, ['count' => $nxCount]);
    $nxRailId = 'nxPre' . ($widget->id ?? uniqid());

    $nxTabs = [];
    if (nexus_copt($widget, 'show_tabs', 'yes') === 'yes') {
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'tabs_text', '')) as $nxI => $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine !== '') {
                $nxTabs[] = ['text' => $nxLine, 'on' => $nxI === 0];
            }
        }
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سیستم‌های آماده">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
        @if(count($nxTabs))
            <div class="nx-tabs" data-tabs="nxPreTabs{{ $widget->id ?? '' }}" style="margin-bottom:20px">
                @foreach($nxTabs as $nxTab)
                    <button{{ $nxTab['on'] ? ' class="is-on"' : '' }} data-tab="">{{ $nxTab['text'] }}</button>
                @endforeach
            </div>
        @endif
        @if(count($nxProducts))
            <div class="nx-rail nx-rail--wide" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxProducts as $nxProduct)
                    @php
                        $nxOff = front_product_discount_percent($nxProduct);
                        $nxPrice = $nxProduct->getLowestPrice(true);
                        $nxOld = $nxProduct->getLowestDiscount(true);
                        $nxImg = $nxProduct->image ? nexus_img($nxProduct->image, 320, 320) : asset('/no-image-product.svg');
                    @endphp
                    <article class="nx-pcard nx-rgb">
                        <div class="nx-pcard-media">
                            @if($nxOff && $nxOff > 0)
                                <span class="nx-badge nx-badge--magenta" style="position:absolute;top:12px;inset-inline-start:12px;z-index:2">{{ nexus_fa_num($nxOff) }}٪ تخفیف</span>
                            @endif
                            <a href="{{ route('front.products.show', ['product' => $nxProduct]) }}"><img src="{{ $nxImg }}" alt="{{ $nxProduct->image_alt ?: $nxProduct->title }}" loading="lazy"></a>
                            @if (class_exists(\Livewire\Livewire::class))
                                <livewire:nexus-favorites-button :product="$nxProduct" :key="'nexus-favorites-pre-'.$nxProduct->id" />
                            @else
                                <button type="button" class="nx-fav js-card-favorites" data-product="{{ $nxProduct->id }}" data-action="{{ route('front.favorites.store') }}" aria-label="علاقه‌مندی"><svg width="16" height="16"><use href="#i-heart"/></svg></button>
                            @endif
                        </div>
                        <div class="nx-pcard-body">
                            <div class="nx-pcard-title"><a href="{{ route('front.products.show', ['product' => $nxProduct]) }}">{{ $nxProduct->title }}</a></div>
                            @if($nxProduct->category)
                                <div class="nx-pcard-specs"><span>{{ $nxProduct->category->title }}</span></div>
                            @endif
                            <div class="nx-pcard-foot">
                                <div class="nx-price{{ ($nxOld && $nxOld > $nxPrice) ? ' nx-price--special' : '' }}">
                                    @if($nxOld && $nxOld > $nxPrice)<del>{{ nexus_fa_num(number_format($nxOld)) }}</del>@endif
                                    @if($nxPrice !== null)<b>{{ nexus_fa_num(number_format($nxPrice)) }}<small>تومان</small></b>@else<b style="font-size:13px">{{ nexus_fa_num($nxProduct->getLowestPrice()) }}</b>@endif
                                </div>
                                <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.products.show', ['product' => $nxProduct]) }}" aria-label="مشاهده و خرید"><svg width="15" height="15"><use href="#i-cart"/></svg></a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="nx-empty" style="padding:26px">
                <svg width="26" height="26"><use href="#i-box"/></svg>
                <span>کالایی برای نمایش نیست.</span>
            </div>
        @endif
    </div>
</section>
