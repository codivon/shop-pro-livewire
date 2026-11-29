{{-- فیلترهای دسته‌بندی — سایدبار دسکتاپ (قالب سانیار) + آفسکانس موبایل --}}
@php
    $agent = new \Jenssegers\Agent\Agent();
@endphp

@if($agent->isMobile())

    {{-- start filter in mobile --}}
    <div class="col-12 custom-filter d-lg-none d-block">
        {{-- فاز ۲۲۳ — دکمهٔ فیلتر شناور جدید: فقط آیکون مدرن (اسلایدرهای افقی)،
             سمت راستِ صفحه (سبک اپ‌های مدرن فروشگاهی)؛ ظاهر با کلاس snr-filter-fab
             در theme-header.css مدیریت می‌شود تا دکمهٔ «منو» پنل کاربر که از همان
             کلاس btn-filter-float استفاده می‌کند دست‌نخورده بماند --}}
        <button class="btn btn-filter-float snr-filter-fab border-0 shadow-box rounded-3 position-fixed"
                style="z-index: 999;" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"
                aria-label="فیلتر محصولات">
            <svg class="snr-fab-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <line x1="21" y1="4" x2="14" y2="4"></line>
                <line x1="10" y1="4" x2="3" y2="4"></line>
                <line x1="21" y1="12" x2="12" y2="12"></line>
                <line x1="8" y1="12" x2="3" y2="12"></line>
                <line x1="21" y1="20" x2="16" y2="20"></line>
                <line x1="12" y1="20" x2="3" y2="20"></line>
                <line x1="14" y1="2" x2="14" y2="6"></line>
                <line x1="8" y1="10" x2="8" y2="14"></line>
                <line x1="16" y1="18" x2="16" y2="22"></line>
            </svg>
        </button>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasRight"
             aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasRightLabel">فیلتر ها</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="بستن"></button>
            </div>
            <div class="offcanvas-body">
                <div class="filter-items position-sticky top-0">
                    <div class="container-fluid">
                        @include('front::products.partials.category-filters-body', ['scope' => 'm-'])
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- end filter in mobile --}}

@else

    {{-- start filter in desktop --}}
    {{-- فاز ۲۲۱ — snr-filters-scroll: سایدبار هم‌قد viewport می‌شود و اسکرول داخلی دارد
         (قبلاً با فیلترهای بلند، ارتفاع کل صفحه کش می‌آمد و «اسکرول عمودی اضافه
         زیر محتوا» ساخته می‌شد + انتهای فیلترها قابل‌دسترس نبود)
         فاز ۲۲۲ — top-0 حذف شد؛ جایگیری چسبان با top:120px (زیر هدر چسبان)
         در CSS کلاس snr-filters-scroll مدیریت می‌شود --}}
    <div class="col-lg-3 d-lg-block d-none">
        <div class="filter-items position-sticky snr-filters-scroll">
            <div class="container-fluid">
                @include('front::products.partials.category-filters-body', ['scope' => 'd-'])
            </div>
        </div>
    </div>
    {{-- end filter in desktop --}}

@endif
