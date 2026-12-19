{{-- ============================================================
    NexusTheme — NX-29 سه بنر (کنار هم)
    فاز ۲۰ — سه تصویر بنر کنار هم از گروه «nx_banner_trio» پنل بنرها؛
    مارک‌آپ مشترک: widgets/partials/nx-banner-row.blade.php
============================================================ --}}
@include('front::widgets.partials.nx-banner-row', ['widget' => $widget, 'rowClass' => 'nx-wbanner-row--3', 'groupKey' => 'nx_banner_trio', 'rowCount' => 3, 'ariaLabel' => 'بنرهای سه‌تایی'])
