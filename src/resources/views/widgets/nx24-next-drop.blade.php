{{-- ============================================================
    NexusTheme — NX-24 دراپ بعدی (شمارش معکوس فلپی)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-drop با چیپ ظرفیت، خانه‌های
    nx-flip (روز/ساعت/دقیقه/ثانیه) و دو دکمه. هدف شمارش از گزینهٔ
    countdown_target (یا ۹ روز بعد) — nx-widgets.js.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxTarget = trim((string) nexus_copt($widget, 'countdown_target', ''));
    if ($nxTarget === '') {
        $nxTarget = now()->addDays(9)->addHours(14)->format('Y-m-d\TH:i:s');
    }

    /* فاز ۳ — کالاهای دراپ: پیش‌فروش‌های واقعی فروشگاه (با فیلتر دسته) */
    $nxDropProducts = collect();
    if ((string) nexus_copt($widget, 'source', 'preorder') === 'preorder') {
        $nxDropProducts = nexus_widget_products($widget, [
            'source' => 'preorder',
            'count'  => max(1, (int) nexus_copt($widget, 'count', 4) ?: 4),
        ]);
        /* هدف شمارش معکوس: پایان ویژهٔ اولین کالای پیش‌فروش (اگر گزینه دستی خالی باشد) */
        if (trim((string) nexus_copt($widget, 'countdown_target', '')) === '') {
            $nxDropFirst = $nxDropProducts->first();
            if ($nxDropFirst && $nxDropFirst->isSpecial() && $nxDropFirst->special_end_date && now()->lt($nxDropFirst->special_end_date)) {
                $nxTarget = $nxDropFirst->special_end_date->format('Y-m-d\TH:i:s');
            }
        }
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="دراپ بعدی">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-drop" data-drop data-drop-target="{{ $nxTarget }}" data-reveal>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap">
                <div>
                    @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                        <span class="nx-sec-tag" style="color:var(--magenta)">{{ nexus_copt($widget, 'head_tag') }}</span>
                    @endif
                    <h2 class="nx-sec-title" style="font-size:20px">{{ nexus_copt($widget, 'title') }}</h2>
                    @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                        <p class="nx-sec-sub">{{ nexus_copt($widget, 'subtitle') }}</p>
                    @endif
                </div>
                @if(trim((string) nexus_copt($widget, 'capacity_text', '')) !== '')
                    <span class="nx-chip is-on" style="pointer-events:none">{{ nexus_copt($widget, 'capacity_text') }}</span>
                @endif
            </div>
            <div class="nx-drop-flips">
                <div class="nx-flip" data-flip="d"><b>۰۰</b><span>روز</span></div>
                <div class="nx-flip" data-flip="h"><b>۰۰</b><span>ساعت</span></div>
                <div class="nx-flip" data-flip="m"><b>۰۰</b><span>دقیقه</span></div>
                <div class="nx-flip" data-flip="s"><b>۰۰</b><span>ثانیه</span></div>
            </div>
            <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap">
                @if(trim((string) nexus_copt($widget, 'btn1_text', '')) !== '')
                    <a href="{{ nexus_copt($widget, 'btn1_link', '/products') }}" class="nx-btn nx-btn--primary nx-btn--sm"><svg width="15" height="15"><use href="#i-rocket"/></svg> {{ nexus_copt($widget, 'btn1_text') }}</a>
                @endif
                @if(trim((string) nexus_copt($widget, 'btn2_text', '')) !== '')
                    <a href="{{ nexus_copt($widget, 'btn2_link', '/blog') }}" class="nx-btn nx-btn--ghost nx-btn--sm">{{ nexus_copt($widget, 'btn2_text') }}</a>
                @endif
            </div>
            @if($nxDropProducts->isNotEmpty())
                <div class="nx-drop-prods" data-reveal>
                    @foreach($nxDropProducts as $nxDropProd)
                        @php
                            $nxDropPrice = $nxDropProd->getLowestPrice(true);
                            $nxDropOff = front_product_discount_percent($nxDropProd);
                        @endphp
                        <article class="nx-pcard">
                            <div class="nx-pcard-media">
                                @if($nxDropOff && $nxDropOff > 0)<span class="nx-discount">−{{ nexus_fa_num($nxDropOff) }}٪</span>@endif
                                <a href="{{ route('front.products.show', ['product' => $nxDropProd]) }}"><img src="{{ $nxDropProd->image ? nexus_img($nxDropProd->image, 480, 300) : asset('/no-image-product.svg') }}" alt="{{ $nxDropProd->image_alt ?: $nxDropProd->title }}" loading="lazy"></a>
                            </div>
                            <div class="nx-pcard-body">
                                <div class="nx-pcard-title"><a href="{{ route('front.products.show', ['product' => $nxDropProd]) }}">{{ $nxDropProd->title }}</a></div>
                                <div class="nx-pcard-foot">
                                    <span class="nx-mono" style="font-size:10.5px;color:var(--magenta)">PRE-ORDER</span>
                                    @if($nxDropPrice !== null)<span class="nx-price">{{ nexus_fa_num(number_format($nxDropPrice)) }}<small>تومان</small></span>@endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
