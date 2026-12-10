{{-- ============================================================
    VITRIN Theme — partials/seo-head
    ------------------------------------------------------------
    فاز ۲۶۵ — همهٔ کدهای سئو/آنالیتیکس مدیر در یک پارشیال:
    از تنظیمات کلی (admin/settings/information — تب «سئو و متا») خوانده
    می‌شود و در انتهای <head> رندر می‌شود:
      • info_header_codes  — کدهای دلخواه هدر (خام)
      • info_gsc_code      — کد تأیید Google Search Console
      • info_yandex_code   — کد تأیید Yandex Webmaster
      • info_bing_code     — کد تأیید Bing Webmaster
      • info_gtm_id        — Google Tag Manager (شناسه یا کل اسکریپت)
      • info_ga_id         — Google Analytics 4 (شناسه یا کل اسکریپت)
      • info_meta_pixel    — Meta/Facebook Pixel (شناسه یا کل اسکریپت)
      • info_schema_json   — اسکیمای سفارشی JSON-LD (خام)
    نکته: این پارشیال بعد از <style data-vitrin-appearance> و قبل از
    @stack('styles') include می‌شود تا CSS دلخواه مدیر آخرین حرف را بزند.
    ============================================================ --}}
@php
    $vitSeoGtm    = trim((string) option('info_gtm_id', ''));
    $vitSeoGa     = trim((string) option('info_ga_id', ''));
    $vitSeoPixel  = trim((string) option('info_meta_pixel', ''));
    $vitSeoGsc    = trim((string) option('info_gsc_code', ''));
    $vitSeoYandex = trim((string) option('info_yandex_code', ''));
    $vitSeoBing   = trim((string) option('info_bing_code', ''));
    $vitSeoSchema = trim((string) option('info_schema_json', ''));

    /* تشخیص شناسهٔ ساده از اسکریپت کامل — اگر مقدار شامل <script یا
       function یا gtag( یا gtm.js یا fbq( باشد، کل اسکریپت فرض می‌شود. */
    $vitIsSnippet = function ($v): bool {
        $v = trim((string) $v);
        if ($v === '') { return false; }
        return (bool) preg_match('/<(script|iframe|noscript)|function\s*\(|gtag\s*\(|gtm\.js|fbq\s*\(|dataLayer/i', $v);
    };
@endphp

{{-- کدهای دلخواه هدر --}}
{!! option('info_header_codes', '') !!}

{{-- کدهای تأیید مالکیت ابزارهای وب‌مستر --}}
@if($vitSeoGsc)
    <meta name="google-site-verification" content="{{ $vitSeoGsc }}">
@endif
@if($vitSeoYandex)
    <meta name="yandex-verification" content="{{ $vitSeoYandex }}">
@endif
@if($vitSeoBing)
    <meta name="msvalidate.01" content="{{ $vitSeoBing }}">
@endif

{{-- Google Tag Manager — شناسه یا کل اسکریپت --}}
@if($vitSeoGtm)
    @if($vitIsSnippet($vitSeoGtm))
        {!! $vitSeoGtm !!}
    @else
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ e($vitSeoGtm) }}');</script>
    @endif
@endif

{{-- Google Analytics 4 (gtag.js) — شناسه یا کل اسکریپت --}}
@if($vitSeoGa)
    @if($vitIsSnippet($vitSeoGa))
        {!! $vitSeoGa !!}
    @else
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ e($vitSeoGa) }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ e($vitSeoGa) }}');</script>
    @endif
@endif

{{-- Meta / Facebook Pixel — شناسه یا کل اسکریپت --}}
@if($vitSeoPixel)
    @if($vitIsSnippet($vitSeoPixel))
        {!! $vitSeoPixel !!}
    @else
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ e($vitSeoPixel) }}');fbq('track','PageView');</script>
    @endif
@endif

{{-- اسکیمای سفارشی JSON-LD --}}
@if($vitSeoSchema)
    <script type="application/ld+json">{!! $vitSeoSchema !!}</script>
@endif
