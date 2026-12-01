{{-- ============================================================
    VITRIN Theme — پارشیال مشترک لوگوی برند (ویجت برندها + هرجای فرانت)
    ------------------------------------------------------------
    رفتار:
      • برند بدون تصویر → نام برند در .bname قالب ویترین (کارت متنی
        brandcard — عیناً مثل کارت‌های متنی W-06 قالب) — بدون آیکون شکسته
      • تصویر موجود ولی ۴۰۴ → همین فالبک متنی (.bname) — مشابه نسخهٔ قبل
      • اگر فایل روی دیسک سرور موجود نباشد (مثل رکوردهای قدیمی‌ای که
        فایلشان حذف شده)، اصلاً <img> رندر نمی‌شود ⇒ درخواست ۴۰۴ هم در
        کنسول نمی‌آید و از همان اول فالبک متنی نمایش داده می‌شود (فاز ۱۹۴)
    استفاده: @include('front::widgets.partials.brand-logo', ['brand' => $brand])
    ============================================================ --}}
@php
    $brandLogoName = $brand->name_fa ?? $brand->name;

    /* فاز ۱۹۴ — بررسی وجود واقعی فایل روی دیسک (یک‌بار برای هر مسیر در هر ریکوئست) */
    $brandLogoExists = false;
    if (!empty($brand->image)) {
        static $brandLogoFileCache = [];
        $relative = ltrim((string) $brand->image, '/');
        if (!array_key_exists($relative, $brandLogoFileCache)) {
            $brandLogoFileCache[$relative] = @is_file(public_path($relative));
        }
        $brandLogoExists = $brandLogoFileCache[$relative];
    }
@endphp
@if ($brand->image && $brandLogoExists)
    <img src="{{ asset($brand->image) }}" alt="{{ $brandLogoName }}"
         loading="lazy" draggable="false" decoding="async">
    <span class="bname">{{ $brandLogoName }}</span>
@else
    <span class="bname">{{ $brandLogoName }}</span>
@endif
