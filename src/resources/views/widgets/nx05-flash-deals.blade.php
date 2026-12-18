{{-- ============================================================
    NexusTheme — NX-05 پیشنهاد شگفت‌انگیز (سکشن «پیشنهاد شگفت‌انگیز»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: بنر nx-deal-banner (بج FLASH SALE +
    عنوان گرادیان آتشین + شمارش معکوس nx-countdown--volt + تصویر)
    و زیرش سربرگ + ریل کارت‌های nx-pcard--tilt با نوار موجودی.
    محصولات ویژهٔ فروشگاه؛ اگر ویژه نبود، جدیدترین‌ها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxProducts = nexus_widget_products($widget, ['source' => 'special', 'count' => max(1, (int) nexus_copt($widget, 'count', 8))]);
    if (count($nxProducts) < 2) {
        $nxProducts = nexus_widget_products($widget, ['count' => max(1, (int) nexus_copt($widget, 'count', 8))]);
    }

    /* شمارش معکوس بنر — فاز ۱۵: تاریخ شمسی + ساعت جدا؛ خالی = پایان ویژهٔ
       اولین محصول یا ۲۶ ساعت بعد. تبدیل شمسی → میلادی با Morilog CalendarUtils */
    $nxTarget = '';
    $nxJDate = trim((string) nexus_copt($widget, 'countdown_date', ''));
    $nxJTime = trim((string) nexus_copt($widget, 'countdown_time', ''));
    if ($nxJDate === '') {
        /* سازگاری با مقدار قدیمی میلادی (countdown_target) اگر مانده باشد */
        $nxTarget = trim((string) nexus_copt($widget, 'countdown_target', ''));
    }
    if ($nxJDate !== '') {
        try {
            /* ارقام فارسی/عربی → لاتین؛ جداکنندهٔ / یا - یا . */
            $nxNorm = str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','٠','١','٢','٣','٤','٥','٦','٧','٨','٩'], ['0','1','2','3','4','5','6','7','8','9','0','1','2','3','4','5','6','7','8','9'], $nxJDate);
            $nxParts = preg_split('/[\/\-.\s]+/u', $nxNorm, -1, PREG_SPLIT_NO_EMPTY);
            if (count($nxParts) === 3) {
                [$nxJy, $nxJm, $nxJd] = array_map('intval', $nxParts);
                $nxG = \Morilog\Jalali\CalendarUtils::toGregorian($nxJy, $nxJm, $nxJd);
                $nxH = 23; $nxI = 59;
                if ($nxJTime !== '') {
                    $nxTParts = preg_split('/[:\s]+/', $nxJTime, -1, PREG_SPLIT_NO_EMPTY);
                    if (isset($nxTParts[0])) $nxH = max(0, min(23, (int) $nxTParts[0]));
                    if (isset($nxTParts[1])) $nxI = max(0, min(59, (int) $nxTParts[1]));
                }
                $nxTarget = sprintf('%04d-%02d-%02dT%02d:%02d:00', $nxG[0], $nxG[1], $nxG[2], $nxH, $nxI);
            }
        } catch (\Throwable $e) {
            $nxTarget = '';
        }
    }
    if ($nxTarget === '') {
        $nxFirst = $nxProducts->first();
        $nxTarget = ($nxFirst && $nxFirst->isSpecial() && $nxFirst->special_end_date && now()->lt($nxFirst->special_end_date))
            ? $nxFirst->special_end_date->format('Y-m-d\TH:i:s')
            : now()->addHours(26)->format('Y-m-d\TH:i:s');
    }

    $nxShowStock = nexus_copt($widget, 'show_stock', 'yes') === 'yes';
    $nxShowTilt = nexus_copt($widget, 'show_tilt', 'yes') === 'yes';
    $nxRailId = 'nxFdeals' . ($widget->id ?? uniqid());
    $nxBannerImg = nexus_widget_file($widget, 'banner_image', 'gpu.jpg');

    /* فاز ۳ — رسانهٔ بنر شگفت‌انگیز از گروه بنرهای فروشگاه (اولویت با بنر واقعی) */
    $nxBannerGroup = trim((string) nexus_copt($widget, 'banner_group', ''));
    $nxBannerMedia = null;
    if ($nxBannerGroup !== '') {
        $nxBannerMedia = nexus_widget_banners($widget, $nxBannerGroup, 1)->first();
    }

    $nxTag = trim((string) nexus_copt($widget, 'head_tag', 'DEALS FEED'));
    $nxTitle = trim((string) nexus_copt($widget, 'title', 'سوخت‌رسان تخفیف‌ها'));
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="پیشنهاد شگفت‌انگیز">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-deal-banner" data-reveal>
            <div class="nx-deal-banner-body">
                <span class="nx-badge nx-badge--magenta" style="width:max-content"><svg width="12" height="12"><use href="#i-flame"/></svg> {{ nexus_copt($widget, 'badge_text', 'FLASH SALE') }}</span>
                <h2 style="font-size:clamp(21px,2.6vw,32px);font-weight:900">
                    {{ nexus_copt($widget, 'banner_title_1', '') }}<br>
                    <span style="background:var(--grad-fire);-webkit-background-clip:text;background-clip:text;color:transparent">{{ nexus_copt($widget, 'banner_title_2', '') }}</span>
                </h2>
                <div class="nx-countdown nx-countdown--volt" data-countdown="{{ $nxTarget }}" aria-label="زمان باقیمانده">
                    <div class="nx-cd-cell"><b data-cd-d>۰۰</b><span>DAYS</span></div>
                    <div class="nx-cd-cell"><b data-cd-h>۰۰</b><span>HRS</span></div>
                    <div class="nx-cd-cell"><b data-cd-m>۰۰</b><span>MIN</span></div>
                    <div class="nx-cd-cell"><b data-cd-s>۰۰</b><span>SEC</span></div>
                </div>
                @if(trim((string) nexus_copt($widget, 'cta_text', '')) !== '')
                    <div><a href="{{ nexus_copt($widget, 'cta_link', '/product/specials') }}" class="nx-btn nx-btn--grad">{{ nexus_copt($widget, 'cta_text') }} <svg width="15" height="15"><use href="#i-percent"/></svg></a></div>
                @endif
            </div>
            <div class="nx-deal-banner-media">
                @if($nxBannerMedia)
                    <a href="{{ $nxBannerMedia->link ?: '#' }}" aria-label="{{ $nxBannerMedia->title ?: 'بنر' }}"><img src="{{ nexus_img($nxBannerMedia->image, 800, 900) }}" alt="{{ $nxBannerMedia->image_alt ?: ($nxBannerMedia->title ?: 'پیشنهاد ویژه') }}" loading="lazy"></a>
                @else
                    <img src="{{ $nxBannerImg }}" alt="{{ nexus_copt($widget, 'banner_title_1', 'پیشنهاد ویژه') }}" loading="lazy">
                @endif
            </div>
        </div>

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
            <div class="nx-rail nx-rail--wide" id="{{ $nxRailId }}" data-reveal>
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
