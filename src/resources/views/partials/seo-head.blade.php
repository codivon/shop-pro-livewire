{{-- ============================================================
    SANIAR Theme — partials/seo-head
    ------------------------------------------------------------
    فاز ۲۶۵ — کدهای سئوی تازهٔ تنظیمات کلی (admin/settings/information
    — تب «سئو و متا»): شناسهٔ Google Analytics 4، کدهای تأیید مالکیت
    وب‌مسترها و اسکیمای سفارشی JSON-LD.
    نکته: GTM و Meta Pixel و کدهای هدر در master.blade.php همین تم از
    قبل قرار دارند؛ این پارشیال فقط فیلدهای جدید را رندر می‌کند تا
    هیچ اسکریپتی دوبار لود نشود.
    ============================================================ --}}
@php
    $snrSeoGa     = trim((string) option('info_ga_id', ''));
    $snrSeoGsc    = trim((string) option('info_gsc_code', ''));
    $snrSeoYandex = trim((string) option('info_yandex_code', ''));
    $snrSeoBing   = trim((string) option('info_bing_code', ''));
    $snrSeoSchema = trim((string) option('info_schema_json', ''));
@endphp

{{-- کدهای تأیید مالکیت ابزارهای وب‌مستر --}}
@if($snrSeoGsc)
    <meta name="google-site-verification" content="{{ $snrSeoGsc }}">
@endif
@if($snrSeoYandex)
    <meta name="yandex-verification" content="{{ $snrSeoYandex }}">
@endif
@if($snrSeoBing)
    <meta name="msvalidate.01" content="{{ $snrSeoBing }}">
@endif

{{-- Google Analytics 4 (gtag.js) --}}
@if($snrSeoGa)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $snrSeoGa }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $snrSeoGa }}');</script>
@endif

{{-- اسکیمای سفارشی JSON-LD --}}
@if($snrSeoSchema)
    <script type="application/ld+json">{!! $snrSeoSchema !!}</script>
@endif
