{{-- ============================================================
    SANIAR Theme — partials/seo-head
    ------------------------------------------------------------
    فاز ۲۶۵ + اصلاحهٔ ۱ — کدهای سئوی تازهٔ تنظیمات کلی (admin/settings/information
    — تب «سئو و متا»): شناسهٔ Google Analytics 4، Google Tag Manager،
    Meta Pixel، کدهای تأیید مالکیت وب‌مسترها و اسکیمای سفارشی JSON-LD.
    هر فیلد پذیرندهٔ شناسهٔ ساده (مثل G-XXXXXXXXXX) یا کل اسکریپت است؛
    در صورت ورود کل اسکریپت، دست‌نخورده در head رندر می‌شود.
    ============================================================ --}}
@php
    $snrSeoGtm    = trim((string) option('info_gtm_id', ''));
    $snrSeoGa     = trim((string) option('info_ga_id', ''));
    $snrSeoPixel  = trim((string) option('info_meta_pixel', ''));
    $snrSeoGsc    = trim((string) option('info_gsc_code', ''));
    $snrSeoYandex = trim((string) option('info_yandex_code', ''));
    $snrSeoBing   = trim((string) option('info_bing_code', ''));
    $snrSeoSchema = trim((string) option('info_schema_json', ''));

    /* تشخیص شناسهٔ ساده از اسکریپت کامل */
    $snrIsSnippet = function ($v): bool {
        $v = trim((string) $v);
        if ($v === '') { return false; }
        return (bool) preg_match('/<(script|iframe|noscript)|function\s*\(|gtag\s*\(|gtm\.js|fbq\s*\(|dataLayer/i', $v);
    };
@endphp

{{-- کدهای دلخواه هدر --}}
{!! option('info_header_codes', '') !!}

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

{{-- Google Tag Manager — شناسه یا کل اسکریپت --}}
@if($snrSeoGtm)
    @if($snrIsSnippet($snrSeoGtm))
        {!! $snrSeoGtm !!}
    @else
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ e($snrSeoGtm) }}');</script>
    @endif
@endif

{{-- Google Analytics 4 (gtag.js) — شناسه یا کل اسکریپت --}}
@if($snrSeoGa)
    @if($snrIsSnippet($snrSeoGa))
        {!! $snrSeoGa !!}
    @else
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ e($snrSeoGa) }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ e($snrSeoGa) }}');</script>
    @endif
@endif

{{-- Meta / Facebook Pixel — شناسه یا کل اسکریپت --}}
@if($snrSeoPixel)
    @if($snrIsSnippet($snrSeoPixel))
        {!! $snrSeoPixel !!}
    @else
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ e($snrSeoPixel) }}');fbq('track','PageView');</script>
    @endif
@endif

{{-- اسکیمای سفارشی JSON-LD --}}
@if($snrSeoSchema)
    <script type="application/ld+json">{!! $snrSeoSchema !!}</script>
@endif
