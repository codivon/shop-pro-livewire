{{-- ============================================================
    NexusTheme — NX-09 مقایسهٔ کشیدنی تمام‌عرض (RT ON/OFF)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-rt-compare با دو تصویر (لایهٔ دوم
    با nx-rt-after و متغیر --rt) + دستگیرهٔ nx-rt-handle + برچسب‌ها.
    فاز ۶ — سکشن همیشه تمام‌عرض (بدون کانتینر) رندر می‌شود؛ تصاویر
    draggable=false تا درگ بومی مرورگر (ریشهٔ «تصویر بلند می‌شود»)
    فعال نشود؛ منبع هر تصویر با اولویت: آدرس URL > فایل آپلودی > تصویر کالا
    (انتخابی یا پیش‌فرض جدیدترین/پربازدید) > تصویر پیش‌فرض قالب.
    درگ توسط nx-widgets.js (RTL-aware).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'قبل و بعد را ببین', 'BEFORE / AFTER', 'دستگیره را بکش و تفاوت واقعی را حس کن', '', '', false);

    /* فاز ۲۱ — ریشهٔ «تصویر آپلودی نمایش داده نمی‌شود»: کالای پیش‌فرض
       (nexus_widget_product_by_id با فالبک newest/mostviewed همیشه یک کالا
       برمی‌گرداند) روی فایل آپلودی اولویت داشت و فایل هرگز رندر نمی‌شد.
       اولویت درست طبق کامنت و لیبل فیلدها: URL > فایل آپلودی > تصویر کالا >
       تصویر پیش‌فرض قالب — کالا فقط وقتی URL و فایل خالی‌اند خوانده می‌شود. */
    $nxSrcA = nexus_widget_image_source($widget, [
        'url'     => 'image_a_url',
        'file'    => 'image_a',
        'product' => 'product_a_id',
        'product_fallback' => 'newest',
        'theme'   => 'blog-1.jpg',
        'w' => 1000, 'h' => 640,
    ]);

    /* منبع تصویر «بعد» — همان اولویت */
    $nxSrcB = nexus_widget_image_source($widget, [
        'url'     => 'image_b_url',
        'file'    => 'image_b',
        'product' => 'product_b_id',
        'product_fallback' => 'mostviewed',
        'theme'   => 'esports.jpg',
        'w' => 1000, 'h' => 640,
    ]);

    $nxImgA = $nxSrcA['url'];
    $nxImgB = $nxSrcB['url'];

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
