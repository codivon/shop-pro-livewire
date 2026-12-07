{{-- ============================================================
    VITRIN Theme — W-07 سه بنر
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-07) — .b3grid با جعبه‌های .bbox.
              در قالب جعبه‌ها متنی/گرادیانی‌اند؛ دادهٔ ابزارک بنر است
              (تصویر + لینک) پس هر بنر یک .bbox تصویری می‌گیرد.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab (داخل هلپر باکس)
    داده:     vitrin_widget_banners($widget) + vitrin_widget_banner_box($widget, $banner)
    فال‌بک:   گروه بنر خالی → سه جعبهٔ تصویری با fallback_image (الگوی w43)؛
              بدون ردیف گزینه، تصویر واقعی قالب به‌عنوان فال‌بک استفاده می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w43)؛
       بدون ردیف گزینه، تصویر قالب به‌عنوان پیش‌فرض استفاده می‌شود */
    /* فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شد؛ تصویر قالب جای «بنر اصلی»
       نمایش داده می‌شد و کاربر تصور می‌کرد بنرش کار نمی‌کند. الان فقط وقتی
       مدیر خودش «تصویر فال‌بک» را در تنظیمات ابزارک ست کرده باشد نمایش داده
       می‌شود وگرنه بخش بدون بنر رندر نمی‌شود. */
    $vitFallback = trim((string) (vitrin_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? asset($vitFallback) : null;
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="b3grid">
          @if(count($banners))
            @foreach($banners as $banner)
              {!! vitrin_widget_banner_box($widget, $banner, $loop->index + 1) !!}
            @endforeach
          @else
            @for($vitI = 0; $vitI < 3; $vitI++)
              <a class="bbox" href="#" aria-label="بنر">
                <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                     style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
              </a>
            @endfor
          @endif
        </div>
      </div>
    </section>
@endif
