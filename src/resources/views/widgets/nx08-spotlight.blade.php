{{-- ============================================================
    NexusTheme — NX-08 اسپات‌لایت پرچمداران (اسلایدر محصولی)
    ------------------------------------------------------------
    فاز ۶ — به اسلایدر محصولی تبدیل شد (کارت‌های دستی ۱ و ۲ حذف شدند):
    ریل nx-rail با فلش‌های ناوبری و کارت‌های اسپات‌لایت با پس‌زمینهٔ
    radial-gradient رنگی (چرخشی ولت/فیروزه‌ای/مجنتا/کهربایی).
    منبع محصولات (به انتخاب ادمین):
      • تیک شگفت‌انگیزها + مرتب‌سازی + تعداد + انتخاب دسته‌ها
      • یا شناسهٔ مشخص محصولات با کاما (اولویت با شناسه‌هاست)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxRailId = 'nxSpot' . ($widget->id ?? uniqid());

    /* فاز ۲۰ — تعداد نمایش دسکتاپ/موبایل ریل (پیش‌فرض ۶/۲) */
    $nxPerD = max(2, min(10, (int) nexus_copt($widget, 'per_desktop', 6) ?: 6));
    $nxPerM = max(1, min(6, (int) nexus_copt($widget, 'per_mobile', 2) ?: 2));

    /* منبع محصولات — شناسه‌های مشخص در اولویت */
    $nxIdsRaw = trim((string) nexus_copt($widget, 'product_ids', ''));
    $nxIds = array_values(array_filter(array_map('intval', preg_split('/[\s,،]+/u', $nxIdsRaw)), fn ($v) => $v > 0));
    if (count($nxIds)) {
        $nxProducts = \App\Models\Product::query()
            ->with(['lowestPrice', 'category:id,title,slug', 'labels:id,title'])
            ->select('id', 'title', 'type', 'category_id', 'brand_id', 'slug', 'image', 'image_alt', 'special', 'special_end_date', 'pre_order', 'view', 'sell', 'publish_date', 'created_at')
            ->published()
            ->whereIn('id', $nxIds)
            ->get()
            ->sortBy(fn ($p) => array_search($p->id, $nxIds))
            ->take($nxCount)
            ->values();
    } else {
        $nxProducts = nexus_widget_products($widget, [
            'source'       => (string) nexus_copt($widget, 'sort', 'mostsale'),
            'only_special' => nexus_copt($widget, 'special_only', 'yes') === 'yes' ? 'yes' : 'no',
            'count'        => $nxCount,
        ]);
    }

    /* رنگ چرخشی کارت‌ها + سربرگ */
    $nxColors = ['volt', 'cyan', 'magenta', 'amber'];
    $nxTag = trim((string) nexus_copt($widget, 'head_tag', 'SPOTLIGHT'));
    $nxTitle = trim((string) nexus_copt($widget, 'title', 'پرچمداران فروشگاه'));
@endphp
@if(count($nxProducts))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="اسپات‌لایت پرچمداران">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @if($nxTitle !== '' || $nxTag !== '')
                <div class="nx-sec-head" data-reveal>
                    <div>
                        @if($nxTag !== '')<span class="nx-sec-tag">{{ $nxTag }}</span>@endif
                        @if($nxTitle !== '')<h3 class="nx-sec-title" style="font-size:20px">{{ $nxTitle }}</h3>@endif
                    </div>
                    <div class="nx-rail-nav">
                        <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                        <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                    </div>
                </div>
            @endif
            <div class="nx-rail nx-rail--wide nx-per-set" id="{{ $nxRailId }}" data-reveal style="--nx-perd:{{ $nxPerD }};--nx-perm:{{ $nxPerM }}">
                @foreach($nxProducts as $nxProduct)
                    @php
                        $nxColor = $nxColors[$loop->index % count($nxColors)];
                        $nxPrice = $nxProduct->getLowestPrice(true);
                        $nxOld = $nxProduct->getLowestDiscount(true);
                        $nxOff = front_product_discount_percent($nxProduct);
                        $nxImg = $nxProduct->image ? nexus_img($nxProduct->image, 800, 500) : asset('/no-image-product.svg');
                    @endphp
                    <article class="nx-card nx-card-pad nx-spot-card" style="position:relative;overflow:hidden;background:radial-gradient(ellipse at 80% 20%,var(--{{ $nxColor }}-dim),transparent 60%),var(--surface)">
                        <div class="flex aic jbc">
                            @if($nxOff && $nxOff > 0)
                                <span class="nx-badge nx-badge--{{ $nxColor }}">تخفیف {{ nexus_fa_num($nxOff) }}٪</span>
                            @else
                                <span class="nx-badge nx-badge--{{ $nxColor }}">{{ $nxProduct->special ? 'شگفت‌انگیز' : 'پرچمدار فروشگاه' }}</span>
                            @endif
                            @if($nxProduct->category)
                                <span class="nx-mono text-muted" style="font-size:11px">{{ $nxProduct->category->title }}</span>
                            @endif
                        </div>
                        <a href="{{ route('front.products.show', ['product' => $nxProduct]) }}" aria-label="{{ $nxProduct->title }}">
                            <img src="{{ $nxImg }}" alt="{{ $nxProduct->image_alt ?: $nxProduct->title }}" style="border-radius:18px;margin-block:18px;width:100%;height:210px;object-fit:cover" loading="lazy">
                        </a>
                        <h3 style="font-size:17px;font-weight:900"><a href="{{ route('front.products.show', ['product' => $nxProduct]) }}">{{ $nxProduct->title }}</a></h3>
                        <div class="flex aic jbc mt16">
                            <div class="nx-price">
                                @if($nxOld && $nxOld > $nxPrice)<del style="margin-inline-end:8px">{{ nexus_fa_num(number_format($nxOld)) }}</del>@endif
                                @if($nxPrice !== null)<b>{{ nexus_fa_num(number_format($nxPrice)) }}<small>تومان</small></b>@endif
                            </div>
                            <a href="{{ route('front.products.show', ['product' => $nxProduct]) }}" class="nx-btn nx-btn--outline nx-btn--sm">مشاهده و خرید</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
