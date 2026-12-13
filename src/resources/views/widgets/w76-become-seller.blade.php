{{-- ============================================================
    VITRIN Theme — W-76 فروشنده شوید
    ------------------------------------------------------------
    حالت ۱ (اولویت): بنر تصویری — بنا بر پیکربندی ابزارک (گروه بنر +
              fallback_image) با الگوی w04-two-banners.
    حالت ۲ (فال‌بک همیشگی): مارک‌آپ متنی CTA خودِ قالب — bbox grad-deep
              با آیکون فروشگاه + عنوان/زیرعنوان/دکمه؛ تا ابزارک هرگز
              خالی نماند و مدیر بدون آپلود بنر هم بخش را ببیند
              (متن‌ها با گزینه‌های cta_* قابل شخصی‌سازی‌اند).
    داده:     vitrin_widget_banners($widget) — گروه w76_become_seller_banner /
              تعداد / ترتیب / ارتفاع / گردی / fit / تب جدید.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = vitrin_fallback_image($widget);
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? vitrin_img($vitFallback, 1280, 1280) : null;

    /* مارک‌آپ CTA خودِ قالب — آخرین فال‌بک (بدون هیچ داده‌ای هم رندر می‌شود) */
    $vitCtaTitle    = trim((string) $widget->option('cta_title', '')) ?: 'فروشنده شوید';
    $vitCtaSubtitle = trim((string) $widget->option('cta_subtitle', '')) ?: 'بدون هزینه راه‌اندازی، تسویه هفتگی و دسترسی به میلیون‌ها خریدار';
    $vitCtaBtn      = trim((string) $widget->option('cta_button_text', '')) ?: 'ثبت‌نام فروشنده';
    $vitCtaLink     = trim((string) $widget->option('cta_link', '')) ?: '/seller/registration';

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
    /* فاز ۲۲۸ اصلاحیه — بنر تصویری باید «عریض و کوتاه» بماند (عین قالب): وقتی ارتفاع
       تنظیم نشده، aspect-ratio پیش‌فرض 1140/220 + کف ۱۵۰px (موبایل) تا تصویرِ مربعی/
       پرترهٔ آپلودی، صفحه را به یک مربع غول‌پیکر تبدیل نکند؛ object-fit:cover برش می‌زند.
       padding هم صفر می‌شود تا تصویر کل کادرِ گرد را پر کند (padding مربوط به CTA متنی است). */
    $vitBoxStyle = 'border-radius:' . $vitRadius . 'px;padding:0;' . ($vitHeight > 0
        ? 'height:' . $vitHeight . 'px;'
        : 'aspect-ratio:1140/220;min-height:150px;');
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @foreach($banners as $banner)
          <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
             style="{{ $vitBoxStyle }}"
             aria-label="{{ $banner->title ?: 'فروشنده شوید' }}">
            <img src="{{ vitrin_img($banner->image, 1280, 1280) }}"
                 @if(!$loop->first) loading="lazy" @endif decoding="async"
                 alt="{{ $banner->image_alt ?: ($banner->title ?: 'فروشنده شوید') }}"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endforeach
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="{{ $vitBoxStyle }}" aria-label="فروشنده شوید">
          <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="فروشنده شوید"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@else
    {{-- ---------- فال‌بک CTA قالب (عیناً index.html قالب — W-76) ---------- --}}
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox grad-deep" href="{{ $vitCtaLink }}"{!! $vitTarget !!}
           style="{{ $vitHeight > 0 ? 'min-height:' . $vitHeight . 'px;' : '' }}" aria-label="{{ $vitCtaTitle }}">
          <div class="row g14" style="position:relative;z-index:2">
            <span class="sec-ico" style="background:rgba(255,255,255,.18);color:#fff"><svg class="ic ic20"><use href="#i-store"/></svg></span>
            <div>
              <div class="btitle">{{ $vitCtaTitle }}</div>
              <div class="bsub">{{ $vitCtaSubtitle }}</div>
            </div>
          </div>
          <span class="btn btn-white btn-sm ms-auto">{{ $vitCtaBtn }}</span>
        </a>
      </div>
    </section>
@endif
