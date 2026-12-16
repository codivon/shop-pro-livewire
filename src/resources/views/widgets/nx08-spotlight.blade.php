{{-- ============================================================
    NexusTheme — NX-08 اسپات‌لایت پرچمداران (دو کارت ویژه)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: دو nx-card با پس‌زمینهٔ radial-gradient
    رنگی، بج + متن فنی + تصویر پارالاکسی + عنوان/متن/قیمت/دکمه.
    فاز ۳ — هر کارت می‌تواند به یک کالای واقعی وصل شود (شناسهٔ کالا):
    تصویر/عنوان/قیمت/بج تخفیف/لینک از کالا؛ محتوای تحریریه‌ای فالبک.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    $nxCards = [];
    for ($nxI = 1; $nxI <= 2; $nxI++) {
        $nxProd = nexus_widget_product_by_id($widget, 'card' . $nxI . '_product_id', 'newest');
        $nxT = trim((string) nexus_copt($widget, 'card' . $nxI . '_title', ''));
        if (!$nxProd && $nxT === '') {
            continue;
        }
        $nxColor = (string) nexus_copt($widget, 'card' . $nxI . '_color', 'volt');
        $nxPrice = $nxProd ? $nxProd->getLowestPrice(true) : null;
        $nxOld = $nxProd ? $nxProd->getLowestDiscount(true) : null;
        $nxOff = $nxProd ? front_product_discount_percent($nxProd) : null;
        $nxCards[] = [
            'color' => $nxColor,
            'badge' => $nxProd
                ? (trim((string) nexus_copt($widget, 'card' . $nxI . '_badge', '')) !== '' ? trim((string) nexus_copt($widget, 'card' . $nxI . '_badge', '')) : (($nxOff && $nxOff > 0) ? 'تخفیف ' . nexus_fa_num($nxOff) . '٪' : 'پرچمدار فروشگاه'))
                : trim((string) nexus_copt($widget, 'card' . $nxI . '_badge', '')),
            'meta'  => $nxProd ? ($nxProd->category->title ?? '') : trim((string) nexus_copt($widget, 'card' . $nxI . '_meta', '')),
            'image' => $nxProd && $nxProd->image ? nexus_img($nxProd->image, 800, 500) : nexus_widget_file($widget, 'card' . $nxI . '_image', $nxI === 1 ? 'gpu2.jpg' : 'cpu.jpg'),
            'title' => $nxProd ? $nxProd->title : $nxT,
            'desc'  => trim((string) nexus_copt($widget, 'card' . $nxI . '_desc', '')),
            'price' => $nxProd && $nxPrice !== null ? nexus_fa_num(number_format($nxPrice)) . ' تومان' : trim((string) nexus_copt($widget, 'card' . $nxI . '_price', '')),
            'old'   => ($nxProd && $nxOld && $nxOld > $nxPrice) ? nexus_fa_num(number_format($nxOld)) : '',
            'btn'   => trim((string) nexus_copt($widget, 'card' . $nxI . '_btn', '')) !== '' ? trim((string) nexus_copt($widget, 'card' . $nxI . '_btn', '')) : ($nxProd ? 'مشاهده و خرید' : ''),
            'link'  => $nxProd ? route('front.products.show', ['product' => $nxProd]) : trim((string) nexus_copt($widget, 'card' . $nxI . '_link', '')),
        ];
    }
@endphp
@if(count($nxCards))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="معرفی کالاهای پرچمدار">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px">
                @foreach($nxCards as $nxCard)
                    <article class="nx-card nx-card-pad" data-reveal style="position:relative;overflow:hidden;background:radial-gradient(ellipse at 80% 20%,var(--{{ $nxCard['color'] }}-dim),transparent 60%),var(--surface)">
                        <div class="flex aic jbc">
                            @if($nxCard['badge'] !== '')<span class="nx-badge nx-badge--{{ $nxCard['color'] }}">{{ $nxCard['badge'] }}</span>@endif
                            @if($nxCard['meta'] !== '')<span class="nx-mono text-muted" style="font-size:11px">{{ $nxCard['meta'] }}</span>@endif
                        </div>
                        <img src="{{ $nxCard['image'] }}" alt="{{ $nxCard['title'] }}" style="border-radius:18px;margin-block:18px;width:100%;height:230px;object-fit:cover" data-parallax="8" loading="lazy">
                        <h3 style="font-size:19px;font-weight:900">{{ $nxCard['title'] }}</h3>
                        @if($nxCard['desc'] !== '')
                            <p class="text-2" style="font-size:13px;margin-top:8px">{{ $nxCard['desc'] }}</p>
                        @endif
                        <div class="flex aic jbc mt16">
                            <div class="nx-price">
                                @if($nxCard['old'] !== '')<del style="margin-inline-end:8px">{{ $nxCard['old'] }}</del>@endif
                                @if($nxCard['price'] !== '')<b>{{ $nxCard['price'] }}</b>@endif
                            </div>
                            @if($nxCard['btn'] !== '')<a href="{{ $nxCard['link'] ?: '/products' }}" class="nx-btn nx-btn--outline nx-btn--sm">{{ $nxCard['btn'] }}</a>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
