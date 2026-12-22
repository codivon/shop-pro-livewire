{{-- ============================================================
    NexusTheme — NX-07 سیستم‌های آماده (سکشن «سیستم‌های آماده»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ + تب‌های nx-tabs + ریل کارت‌های
    nx-pcard با حاشیهٔ RGB متحرک هنگام هاور (nx-rgb قالب خام — فاز ۶)
    و نشان درصد تخفیف روی رسانه. محصولات فروشگاه.
    فاز ۱۵ — تب‌ها ثابت شدند به درخواست کاربر:
      همه، جدیدترین، پربازدیدترین، پرفروش‌ترین، ارزان‌ترین، گران‌ترین
    • تب «همه» پیش‌فرض انتخاب است (کلاس is-on سمت سرور)
    • با انتخاب هر تب، ریلِ محصولات بر اساس همان معیار مرتب‌سازی می‌شود
      (جدیدترین = created_at، پربازدیدترین = view، پرفروش‌ترین = sell،
      ارزان/گران‌ترین = قیمت واقعی) — داده‌های مرتب‌سازی سمت سرور داخل
      data-* هر کارت قرار می‌گیرد و مرتب‌سازی سمت کلاینت بدون درخواست جدید.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'سیستم‌های آماده', 'PREBUILT ARSENAL', 'تست‌شده، مونتاژشده، آماده‌ی جنگ', '', '', true);
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 8) ?: 8);
    /* فاز ۲۵ — فیلترهای استاندارد محصولات: مرتب‌سازی بر اساس + ویژه/تخفیف/موجود */
    $nxProducts = nexus_widget_products($widget, nexus_widget_product_filters($widget, ['count' => max($nxCount, 24)], 'newest'));
    $nxRailId = 'nxPre' . ($widget->id ?? uniqid());

    /* فاز ۲۰ — تعداد نمایش دسکتاپ/موبایل ریل (پیش‌فرض ۶/۲) */
    $nxPerD = max(2, min(10, (int) nexus_copt($widget, 'per_desktop', 6) ?: 6));
    $nxPerM = max(1, min(6, (int) nexus_copt($widget, 'per_mobile', 2) ?: 2));

    /* تب‌های ثابت مرتب‌سازی — فاز ۱۵ (تک‌ذخیره‌سازی؛ عین درخواست کاربر) */
    $nxTabs = [];
    if (nexus_copt($widget, 'show_tabs', 'yes') === 'yes') {
        $nxTabs = [
            ['text' => 'همه',            'sort' => 'all'],
            ['text' => 'جدیدترین',       'sort' => 'newest'],
            ['text' => 'پربازدیدترین',   'sort' => 'mostviewed'],
            ['text' => 'پرفروش‌ترین',    'sort' => 'mostsale'],
            ['text' => 'ارزان‌ترین',     'sort' => 'cheapest'],
            ['text' => 'گران‌ترین',      'sort' => 'expensive'],
        ];
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سیستم‌های آماده">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
        @if(count($nxTabs))
            <div class="nx-tabs" data-tabs="nxPreTabs{{ $widget->id ?? '' }}" data-xsort="{{ $nxRailId }}" style="margin-bottom:20px">
                @foreach($nxTabs as $nxI => $nxTab)
                    <button @if($nxI === 0) class="is-on" @endif data-tab="{{ $nxTab['sort'] }}">{{ $nxTab['text'] }}</button>
                @endforeach
            </div>
        @endif
        @if(count($nxProducts))
            <div class="nx-rail nx-rail--wide nx-per-set" id="{{ $nxRailId }}" data-reveal style="--nx-perd:{{ $nxPerD }};--nx-perm:{{ $nxPerM }}">
                @foreach($nxProducts as $nxI => $nxProduct)
                    @php
                        $nxOff = front_product_discount_percent($nxProduct);
                        $nxPrice = $nxProduct->getLowestPrice(true);
                        $nxOld = $nxProduct->getLowestDiscount(true);
                        $nxImg = $nxProduct->image ? nexus_img($nxProduct->image, 320, 320) : asset('/no-image-product.svg');
                        /* داده‌های مرتب‌سازی برای اسکریپت تب‌ها */
                        $nxTs = optional($nxProduct->created_at)->timestamp ?: 0;
                        $nxView = (int) ($nxProduct->view ?? 0);
                        $nxSell = (int) ($nxProduct->sell ?? 0);
                        $nxPriceRaw = ($nxPrice !== null && $nxPrice !== '') ? (int) $nxPrice : null;
                    @endphp
                    <article class="nx-pcard nx-rgb"
                        data-idx="{{ $nxI }}"
                        data-ts="{{ $nxTs }}"
                        data-view="{{ $nxView }}"
                        data-sell="{{ $nxSell }}"
                        data-price="{{ $nxPriceRaw ?? '' }}">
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

@if(count($nxTabs))
    <script>
        /* فاز ۱۵ — مرتب‌سازی ریل بر اساس تب انتخابی (delegation سراسری، امن برای SPA):
           همه = ترتیب اصلی، جدیدترین = ts، پربازدیدترین = view،
           پرفروش‌ترین = sell، ارزان‌ترین/گران‌ترین = price */
        (function () {
            if (window.__nxPreTabBound) return; window.__nxPreTabBound = true;
            document.addEventListener('click', function (e) {
                var btn = e.target.closest && e.target.closest('.nx-tabs[data-xsort] button');
                if (!btn) return;
                var wrap = btn.closest('.nx-tabs[data-xsort]');
                var rail = document.getElementById(wrap.getAttribute('data-xsort'));
                if (!rail) return;
                var sort = btn.getAttribute('data-tab') || 'all';
                var cards = Array.prototype.slice.call(rail.querySelectorAll('.nx-pcard[data-idx]'));
                if (!cards.length) return;
                var num = function (el, attr, fallback) {
                    var v = parseFloat(el.getAttribute(attr));
                    return isNaN(v) ? fallback : v;
                };
                cards.sort(function (a, b) {
                    switch (sort) {
                        case 'newest':      return num(b, 'data-ts', 0) - num(a, 'data-ts', 0);
                        case 'mostviewed':  return num(b, 'data-view', 0) - num(a, 'data-view', 0);
                        case 'mostsale':    return num(b, 'data-sell', 0) - num(a, 'data-sell', 0);
                        case 'cheapest':    return num(a, 'data-price', 9e15) - num(b, 'data-price', 9e15);
                        case 'expensive':   return num(b, 'data-price', -1) - num(a, 'data-price', -1);
                        default:            return num(a, 'data-idx', 0) - num(b, 'data-idx', 0);
                    }
                });
                cards.forEach(function (card) { rail.appendChild(card); });
                rail.scrollTo({ left: 0, behavior: 'auto' });
            });
        })();
    </script>
@endif
