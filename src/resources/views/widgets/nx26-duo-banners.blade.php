{{-- ============================================================
    NexusTheme — NX-26 دو بنر (کنار هم)
    فاز ۲۰ — دو تصویر بنر کنار هم از گروه «nx_banner_duo» پنل بنرها؛
    مارک‌آپ مشترک: widgets/partials/nx-banner-row.blade.php
============================================================ --}}
@include('front::widgets.partials.nx-banner-row', ['widget' => $widget, 'rowClass' => 'nx-wbanner-row--2', 'groupKey' => 'nx_banner_duo', 'rowCount' => 2, 'ariaLabel' => 'بنرهای دوتایی'])
