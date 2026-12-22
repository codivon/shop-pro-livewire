{{-- ============================================================
    NexusTheme — NX-23 بنر شگفت‌انگیز (FLASH SALE)
    ------------------------------------------------------------
    فاز ۲۰ — سکشن بنرِ «پیشنهاد شگفت‌انگیز» عیناً index.html (NX-008):
    بج FLASH SALE + عنوان گرادیان آتشین + شمارش معکوس nx-countdown--volt
    + تصویر + دکمهٔ CTA. این ویجت مستقل از ریل تخفیف‌ها (NX-05) است.
    اولویت تصویر: آدرس URL > فایل آپلودی > بنر گروه بنرها > تصویر پیش‌فرض.
    شمارش معکوس: تاریخ شمسی + ساعت جدا (فاز ۱۵)؛ خالی = پایان ویژهٔ
    اولین محصول یا ۲۶ ساعت بعد.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* محصولات برای فالبکِ زمان پایان (ویژهٔ اولین محصول) */
    /* فاز ۲۵ — فیلترهای استاندارد محصولات: مرتب‌سازی + دسته‌بندی + ویژه/تخفیف/موجود */
    $nxDealFilters = nexus_widget_product_filters($widget, ['count' => 1], 'special', 'yes');
    $nxProducts = nexus_widget_products($widget, $nxDealFilters);
    if (count($nxProducts) < 1) {
        $nxProducts = nexus_widget_products($widget, array_merge($nxDealFilters, ['source' => 'newest', 'only_special' => 'no']));
    }

    /* شمارش معکوس بنر — تاریخ شمسی + ساعت جدا؛ تبدیل با Morilog CalendarUtils */
    $nxTarget = '';
    $nxJDate = trim((string) nexus_copt($widget, 'countdown_date', ''));
    $nxJTime = trim((string) nexus_copt($widget, 'countdown_time', ''));
    if ($nxJDate === '') {
        /* سازگاری با مقدار قدیمی میلادی (countdown_target) اگر مانده باشد */
        $nxTarget = trim((string) nexus_copt($widget, 'countdown_target', ''));
    }
    if ($nxJDate !== '') {
        try {
            /* ارقام فارسی/عربی → لاتین؛ جداکنندهٔ / یا - یا . */
            $nxNorm = str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','٠','١','٢','٣','٤','٥','٦','٧','٨','٩'], ['0','1','2','3','4','5','6','7','8','9','0','1','2','3','4','5','6','7','8','9'], $nxJDate);
            $nxParts = preg_split('/[\/\-.\s]+/u', $nxNorm, -1, PREG_SPLIT_NO_EMPTY);
            if (count($nxParts) === 3) {
                [$nxJy, $nxJm, $nxJd] = array_map('intval', $nxParts);
                $nxG = \Morilog\Jalali\CalendarUtils::toGregorian($nxJy, $nxJm, $nxJd);
                $nxH = 23; $nxI = 59;
                if ($nxJTime !== '') {
                    $nxTParts = preg_split('/[:\s]+/', $nxJTime, -1, PREG_SPLIT_NO_EMPTY);
                    if (isset($nxTParts[0])) $nxH = max(0, min(23, (int) $nxTParts[0]));
                    if (isset($nxTParts[1])) $nxI = max(0, min(59, (int) $nxTParts[1]));
                }
                $nxTarget = sprintf('%04d-%02d-%02dT%02d:%02d:00', $nxG[0], $nxG[1], $nxG[2], $nxH, $nxI);
            }
        } catch (\Throwable $e) {
            $nxTarget = '';
        }
    }
    if ($nxTarget === '') {
        $nxFirst = $nxProducts->first();
        $nxTarget = ($nxFirst && $nxFirst->isSpecial() && $nxFirst->special_end_date && now()->lt($nxFirst->special_end_date))
            ? $nxFirst->special_end_date->format('Y-m-d\TH:i:s')
            : now()->addHours(26)->format('Y-m-d\TH:i:s');
    }

    /* فاز ۲۰ — اولویت تصویر: URL > فایل آپلودی > بنر گروه > پیش‌فرض قالب */
    $nxBannerImgUrl = trim((string) nexus_copt($widget, 'banner_image_url', ''));
    $nxBannerImg = nexus_widget_file($widget, 'banner_image', 'gpu.jpg');
    $nxBannerGroup = trim((string) nexus_copt($widget, 'banner_group', ''));
    $nxBannerMedia = null;
    if ($nxBannerImgUrl === '' && $nxBannerGroup !== '') {
        $nxBannerMedia = nexus_widget_banners($widget, $nxBannerGroup, 1)->first();
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="پیشنهاد شگفت‌انگیز">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-deal-banner" data-reveal>
            <div class="nx-deal-banner-body">
                <span class="nx-badge nx-badge--magenta" style="width:max-content"><svg width="12" height="12"><use href="#i-flame"/></svg> {{ nexus_copt($widget, 'badge_text', 'FLASH SALE') }}</span>
                <h2 style="font-size:clamp(21px,2.6vw,32px);font-weight:900">
                    {{ nexus_copt($widget, 'banner_title_1', '') }}<br>
                    <span style="background:var(--grad-fire);-webkit-background-clip:text;background-clip:text;color:transparent">{{ nexus_copt($widget, 'banner_title_2', '') }}</span>
                </h2>
                <div class="nx-countdown nx-countdown--volt" data-countdown="{{ $nxTarget }}" aria-label="زمان باقیمانده">
                    <div class="nx-cd-cell"><b data-cd-d>۰۰</b><span>DAYS</span></div>
                    <div class="nx-cd-cell"><b data-cd-h>۰۰</b><span>HRS</span></div>
                    <div class="nx-cd-cell"><b data-cd-m>۰۰</b><span>MIN</span></div>
                    <div class="nx-cd-cell"><b data-cd-s>۰۰</b><span>SEC</span></div>
                </div>
                @if(trim((string) nexus_copt($widget, 'cta_text', '')) !== '')
                    <div><a href="{{ nexus_copt($widget, 'cta_link', '/product/specials') }}" class="nx-btn nx-btn--grad">{{ nexus_copt($widget, 'cta_text') }} <svg width="15" height="15"><use href="#i-percent"/></svg></a></div>
                @endif
            </div>
            <div class="nx-deal-banner-media">
                @if($nxBannerImgUrl !== '')
                    <img src="{{ $nxBannerImgUrl }}" alt="{{ nexus_copt($widget, 'banner_title_1', 'پیشنهاد ویژه') }}" loading="lazy">
                @elseif($nxBannerMedia)
                    <a href="{{ $nxBannerMedia->link ?: '#' }}" aria-label="{{ $nxBannerMedia->title ?: 'بنر' }}"><img src="{{ nexus_img($nxBannerMedia->image, 800, 900) }}" alt="{{ $nxBannerMedia->image_alt ?: ($nxBannerMedia->title ?: 'پیشنهاد ویژه') }}" loading="lazy"></a>
                @else
                    <img src="{{ $nxBannerImg }}" alt="{{ nexus_copt($widget, 'banner_title_1', 'پیشنهاد ویژه') }}" loading="lazy">
                @endif
            </div>
        </div>
    </div>
</section>
