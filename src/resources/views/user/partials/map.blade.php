{{-- ============================================================
     نقشهٔ آدرس پنل کاربری — زبان پنل قالب NEXSU
     (قلاب .aw-map / .aw-pin / .aw-coords از nx-profile.css — الگوی carts/partials/map)
     ------------------------------------------------------------
     منطق و شناسه‌های قدیمی ۱۰۰٪ حفظ شده:
       • #search — جستجوی آدرس + دکمهٔ پاک‌کردن (#search-clear)
       • #map-element — کانتینر رندر SDK نقشه
       • #center-marker — پین مرکزی (تصویر pin-location.svg قدیمی → پین پنل NEXSU)
       • input[name=map_api] — کلید API نقشه (اسکریپت‌های قدیمی map.ir از آن می‌خواندند)
       • .search-results — محل نتایج جستجو
     SDK نقشه (js/plugins/map.ir/mapp.*) و map-selected-styles.css در دارایی‌های
     تم منتشر نشده‌اند؛ تا بازگشت آن‌ها، پین ثابت + راهنمای انتخاب موقعیت
     نمایش داده می‌شود (همان رویکرد carts/partials/map).
============================================================ --}}
<input name="map_api" type="hidden" value="{{ option('map_api') }}">

<div class="aw-map" id="show-map-box">
    {{-- کانتینر نقشه (SDK نقشه در صورت فعال بودن داخل آن رندر می‌شود) --}}
    <div id="map-element"></div>

    {{-- پین مرکزی — همان id قدیمی #center-marker --}}
    <div class="aw-pin" id="center-marker">
        <span class="mark"><svg class="ic"><use href="#i-pin"/></svg></span>
        <span class="pulse"></span>
    </div>

    {{-- راهنمای موقعیت تا فعال‌شدن SDK نقشه --}}
    <div class="nmap-hint">
        <svg width="16" height="16"><use href="#i-help"/></svg>
        <span>موقعیت مکانی آدرس را روی نقشه مشخص کنید</span>
    </div>
    <div class="nmap-brand"><i></i> نقشه</div>
</div>

{{-- جستجوی آدرس — همان #search قدیمی --}}
<div class="flex g8 mt12">
    <div class="grow">
        <input autocomplete="off" type="text" id="search" class="nx-input" style="width:100%"
            placeholder="جستجوی آدرس" aria-label="جستجوی آدرس">
    </div>
    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" id="search-clear" aria-label="پاک کردن جستجو">
        <svg width="14" height="14"><use href="#i-x"/></svg>
    </button>
</div>
<div class="search-results mt8" hidden
    style="border:1px solid var(--line);border-radius:12px;background:var(--surface);overflow:hidden">
    <div class="search-result-item"></div>
</div>

{{-- نمایش مختصات انتخابی --}}
<div class="aw-coords mt10">
    <svg width="16" height="16"><use href="#i-pin"/></svg>
    <span>مختصات انتخابی:</span>
    <b id="map-coords-lat">—</b>
    <b id="map-coords-lng">—</b>
</div>
