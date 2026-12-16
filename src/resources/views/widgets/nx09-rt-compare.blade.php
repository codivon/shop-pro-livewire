{{-- ============================================================
    NexusTheme — NX-09 مقایسهٔ کشیدنی (RT ON/OFF)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-rt-compare با دو تصویر (لایهٔ دوم
    با nx-rt-after و متغیر --rt) + دستگیرهٔ nx-rt-handle + برچسب‌ها.
    درگ توسط nx-widgets.js (RTL-aware).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'قبل و بعد را ببین', 'BEFORE / AFTER', 'دستگیره را بکش و تفاوت واقعی را حس کن', '', '', false);
    /* فاز ۳ — تصاویر قبل/بعد می‌توانند از دو کالای واقعی بیایند (شناسهٔ کالا) */
    $nxProdA = nexus_widget_product_by_id($widget, 'product_a_id', 'newest');
    $nxProdB = nexus_widget_product_by_id($widget, 'product_b_id', 'mostviewed');
    $nxImgA = ($nxProdA && $nxProdA->image) ? nexus_img($nxProdA->image, 1000, 640) : nexus_widget_file($widget, 'image_a', 'blog-1.jpg');
    $nxImgB = ($nxProdB && $nxProdB->image) ? nexus_img($nxProdB->image, 1000, 640) : nexus_widget_file($widget, 'image_b', 'esports.jpg');
    $nxHeight = max(200, (int) nexus_copt($widget, 'height', 430) ?: 430);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مقایسهٔ قبل و بعد">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        <div class="nx-rt-compare" style="height:{{ $nxHeight }}px" data-reveal="zoom">
            <img src="{{ $nxImgA }}" alt="{{ nexus_copt($widget, 'label_a', 'قبل') }}" loading="lazy">
            <img src="{{ $nxImgB }}" class="nx-rt-after" alt="{{ nexus_copt($widget, 'label_b', 'بعد') }}" loading="lazy">
            <div class="nx-rt-handle"><i><svg width="18" height="18"><use href="#i-chev-left"/></svg><svg width="18" height="18" style="margin-inline-start:-6px"><use href="#i-chev-right"/></svg></i></div>
            <span class="nx-rt-label nx-rt-label--a">{{ nexus_copt($widget, 'label_a', 'قبل') }}</span>
            <span class="nx-rt-label nx-rt-label--b">{{ nexus_copt($widget, 'label_b', 'بعد') }}</span>
        </div>
    </div>
</section>
