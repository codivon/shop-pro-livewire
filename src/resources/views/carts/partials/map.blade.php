{{-- ============================================================
     نقشهٔ انتخاب موقعیت آدرس — بازنویسی با کلاس‌های زیرساخت تم (aw-* در nx-profile.css)
     شناسه‌های قدیمی حفظ شده: #search / .search-results / #map-element /
     #center-marker و input map_api — تا اسکریپت نقشه در صورت بازگشت،
     بدون تغییر با همین مارک‌آپ کار کند.
     تا زمان بازگشت اسکریپت نقشه، پین ثابت و راهنمای انتخاب موقعیت نمایش داده می‌شود.
============================================================ --}}
<div class="aw-map" id="show-map-box">
    {{-- کانتینر نقشه (SDK نقشه در صورت فعال بودن داخل آن رندر می‌شود) --}}
    <div id="map-element"></div>

    {{-- پین مرکزی قالب --}}
    <div class="aw-pin" id="center-marker">
        <span class="mark"><svg><use href="#i-pin"/></svg></span>
        <span class="pulse"></span>
    </div>

    {{-- راهنمای موقعیت تا فعال‌شدن SDK نقشه --}}
    <div class="nmap-hint">
        <svg class="ic"><use href="#i-help"/></svg>
        <span>موقعیت مکانی آدرس را روی نقشه مشخص کنید</span>
    </div>
    <div class="nmap-brand"><i></i> نقشه</div>
</div>

{{-- جستجوی آدرس روی نقشه --}}
<div class="flex g8" style="margin-top:12px">
    <div style="flex:1;position:relative">
        <input autocomplete="off" type="text" id="search" class="nx-input"
            placeholder="جستجوی آدرس" aria-label="جستجوی آدرس">
    </div>
    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" id="search-clear" aria-label="پاک کردن جستجو">
        <svg width="14" height="14"><use href="#i-x"/></svg>
    </button>
</div>
<div class="search-results" hidden
    style="margin-top:8px;border:1px solid var(--line);border-radius:12px;background:var(--surface);overflow:hidden">
    <div class="search-result-item"></div>
</div>

{{-- نمایش مختصات انتخابی --}}
<div class="aw-coords">
    <svg class="ic"><use href="#i-pin"/></svg>
    <span>مختصات انتخابی:</span>
    <b id="map-coords-lat">—</b>
    <b id="map-coords-lng">—</b>
</div>
