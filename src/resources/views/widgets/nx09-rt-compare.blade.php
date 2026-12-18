{{-- ============================================================
    NexusTheme — NX-09 مقایسهٔ کشیدنی تمام‌عرض (RT ON/OFF)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-rt-compare با دو تصویر (لایهٔ دوم
    با nx-rt-after و متغیر --rt) + دستگیرهٔ nx-rt-handle + برچسب‌ها.
    فاز ۶ — سکشن همیشه تمام‌عرض (بدون کانتینر) رندر می‌شود؛ تصاویر
    draggable=false تا درگ بومی مرورگر (ریشهٔ «تصویر بلند می‌شود»)
    فعال نشود؛ منبع هر تصویر با اولویت: آدرس URL > فایل > تصویر کالا
    > تصویر پیش‌فرض قالب. درگ توسط nx-widgets.js (RTL-aware).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'قبل و بعد را ببین', 'BEFORE / AFTER', 'دستگیره را بکش و تفاوت واقعی را حس کن', '', '', false);

    /* منبع تصویر «قبل» — آدرس URL در اولویت، سپس فایل، سپس کالا */
    $nxUrlA = trim((string) nexus_copt($widget, 'image_a_url', ''));
    $nxProdA = $nxUrlA === '' ? nexus_widget_product_by_id($widget, 'product_a_id', 'newest') : null;
    $nxImgA = $nxUrlA !== ''
        ? $nxUrlA
        : (($nxProdA && $nxProdA->image) ? nexus_img($nxProdA->image, 1000, 640) : nexus_widget_file($widget, 'image_a', 'blog-1.jpg'));

    /* منبع تصویر «بعد» — همان اولویت */
    $nxUrlB = trim((string) nexus_copt($widget, 'image_b_url', ''));
    $nxProdB = $nxUrlB === '' ? nexus_widget_product_by_id($widget, 'product_b_id', 'mostviewed') : null;
    $nxImgB = $nxUrlB !== ''
        ? $nxUrlB
        : (($nxProdB && $nxProdB->image) ? nexus_img($nxProdB->image, 1000, 640) : nexus_widget_file($widget, 'image_b', 'esports.jpg'));

    $nxHeight = max(200, (int) nexus_copt($widget, 'height', 560) ?: 560);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مقایسهٔ قبل و بعد">
    {{-- فاز ۶ — تمام‌عرض: همیشه بدون کانتینر تا صحنه از لبه تا لبه صفحه برود --}}
    {{-- فاز ۱۱ — سرصفحه در کانتینر پدینگ‌دار و صحنهٔ مقایسه در کانتینر flush —
         یعنی خود صحنه ۱۰۰٪ عرض صفحه (لبه تا لبه بدون پدینگ) است --}}
    <div class="nx-container nx-container--full">
        @include('front::partials.nx-widget-head', ['head' => $head])
    </div>
    <div class="nx-container nx-container--full nx-container--flush">
        <div class="nx-rt-compare" style="height:{{ $nxHeight }}px;border-radius:0;border-inline:none" data-reveal="zoom">
            <img src="{{ $nxImgA }}" alt="{{ nexus_copt($widget, 'label_a', 'قبل') }}" loading="lazy" draggable="false" style="pointer-events:none">
            <img src="{{ $nxImgB }}" class="nx-rt-after" alt="{{ nexus_copt($widget, 'label_b', 'بعد') }}" loading="lazy" draggable="false" style="pointer-events:none">
            <div class="nx-rt-handle"><i><svg width="18" height="18"><use href="#i-chev-left"/></svg><svg width="18" height="18" style="margin-inline-start:-6px"><use href="#i-chev-right"/></svg></i></div>
            <span class="nx-rt-label nx-rt-label--a">{{ nexus_copt($widget, 'label_a', 'قبل') }}</span>
            <span class="nx-rt-label nx-rt-label--b">{{ nexus_copt($widget, 'label_b', 'بعد') }}</span>
        </div>
    </div>
</section>
