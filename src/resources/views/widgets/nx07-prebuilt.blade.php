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
    /* فاز ۱۴ — تب‌ها فعال شدند: هر تب بر اساس تطابق متن با دسته/عنوان کالا،
       کارت‌های ریل را فیلتر می‌کند؛ تب اول پیش‌فرض انتخاب است؛ فیلتر سمت
       کلاینت با data-xtab روی کارت‌ها و اسکریپت انتهای ویو انجام می‌شود */
    $nxProducts = nexus_widget_products($widget, ['count' => max($nxCount, 24)]);
    $nxRailId = 'nxPre' . ($widget->id ?? uniqid());

    $nxTabs = [];
    if (nexus_copt($widget, 'show_tabs', 'yes') === 'yes') {
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'tabs_text', '')) as $nxI => $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine !== '') {
                $nxTabs[] = [
                    'text' => $nxLine,
                    'on' => $nxI === 0,
                    /* کلید تطبیق — نیم‌فاصله/فاصله حذف و lowercase برای تطابق نرم */
                    'key' => preg_replace('/[\s\x{200c}]+/u', '', mb_strtolower($nxLine)),
                ];
            }
        }
    }

    /* برچسب‌گذاری کالاها بر اساس تب — فالبک: تب اول (همیشه خالی نمی‌ماند) */
    $nxTagged = [];
    foreach ($nxProducts as $nxProduct) {
        $nxHay = preg_replace('/[\s\x{200c}]+/u', '', mb_strtolower(($nxProduct->category->title ?? '') . '|' . ($nxProduct->title ?? '')));
        $nxTabIdx = 0;
        foreach ($nxTabs as $nxI => $nxT) {
            if ($nxT['key'] !== '' && mb_strpos($nxHay, $nxT['key']) !== false) { $nxTabIdx = $nxI; break; }
        }
        $nxTagged[] = ['product' => $nxProduct, 'tab' => $nxTabIdx];
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سیستم‌های آماده">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
        @if(count($nxTabs))
            <div class="nx-tabs" data-tabs="nxPreTabs{{ $widget->id ?? '' }}" data-xfilter="{{ $nxRailId }}" style="margin-bottom:20px">
                @foreach($nxTabs as $nxI => $nxTab)
                    <button{{ $nxTab['on'] ? ' class="is-on"' : '' }} data-tab="{{ $nxI }}">{{ $nxTab['text'] }}</button>
                @endforeach
            </div>
        @endif
        @if(count($nxTagged))
            <div class="nx-rail nx-rail--wide" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxTagged as $nxRow)
                    @php
                        $nxProduct = $nxRow['product'];
                        $nxOff = front_product_discount_percent($nxProduct);
                        $nxPrice = $nxProduct->getLowestPrice(true);
                        $nxOld = $nxProduct->getLowestDiscount(true);
                        $nxImg = $nxProduct->image ? nexus_img($nxProduct->image, 320, 320) : asset('/no-image-product.svg');
                    @endphp
                    <article class="nx-pcard nx-rgb" data-xtab="{{ $nxRow['tab'] }}">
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
            @if(count($nxTabs))
                <div class="nx-empty" data-xempty hidden style="padding:26px">
                    <svg width="26" height="26"><use href="#i-box"/></svg>
                    <span>برای این تب کالایی نیست.</span>
                </div>
            @endif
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
        /* فاز ۱۴ — فیلتر ریل بر اساس تب (delegation سراسری، امن برای SPA) */
        (function () {
            if (window.__nxPreTabBound) return; window.__nxPreTabBound = true;
            document.addEventListener('click', function (e) {
                var btn = e.target.closest && e.target.closest('.nx-tabs[data-xfilter] button');
                if (!btn) return;
                var wrap = btn.closest('.nx-tabs[data-xfilter]');
                var rail = document.getElementById(wrap.getAttribute('data-xfilter'));
                if (!rail) return;
                var tab = btn.getAttribute('data-tab');
                var shown = 0;
                rail.querySelectorAll('[data-xtab]').forEach(function (card) {
                    var on = (card.getAttribute('data-xtab') === tab);
                    card.style.display = on ? '' : 'none';
                    if (on) shown++;
                });
                var empty = rail.parentElement.querySelector('[data-xempty]');
                if (empty) empty.hidden = shown > 0;
                rail.scrollTo({ left: 0, behavior: 'auto' });
            });
        })();
    </script>
@endif
