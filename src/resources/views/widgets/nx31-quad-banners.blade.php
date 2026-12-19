{{-- ============================================================
    NexusTheme — NX-31 چهار بنر (کنار هم)
    فاز ۲۰ — چهار تصویر بنر کنار هم از گروه «nx_banner_quad» پنل بنرها؛
    مارک‌آپ مشترک: widgets/partials/nx-banner-row.blade.php
============================================================ --}}
@include('front::widgets.partials.nx-banner-row', ['widget' => $widget, 'rowClass' => 'nx-wbanner-row--4', 'groupKey' => 'nx_banner_quad', 'rowCount' => 4, 'ariaLabel' => 'بنرهای چهارتایی'])
