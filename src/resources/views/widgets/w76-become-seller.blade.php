{{-- ============================================================
    NexusTheme — W-76 فروشنده شوید (زبان طراحی NEXSU)
    ------------------------------------------------------------
    حالت ۱ (اولویت): بنر تصویری a.nx-wbanner — بنا بر پیکربندی ابزارک
              (گروه بنر + fallback_image) با الگوی w04-two-banners.
    حالت ۲ (فال‌بک فایل): a.nx-wbanner با fallback_image.
    حالت ۳ (فال‌بک همیشگی): جعبهٔ CTA گرادیانی nx-wcta nx-wcta--deep
              با آیکون فروشگاه + عنوان/زیرعنوان + دکمهٔ سفید؛ تا ابزارک
              هرگز خالی نماند و مدیر بدون آپلود بنر هم بخش را ببیند
              (متن‌ها با گزینه‌های cta_* قابل شخصی‌سازی‌اند).
    داده:     nexus_widget_banners($widget) — گروه w76_become_seller_banner /
              تعداد / ترتیب / ارتفاع / گردی / fit / تب جدید.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? nexus_img($vitFallback, 1280, 1280) : null;

    /* جعبهٔ CTA — آخرین فال‌بک (بدون هیچ داده‌ای هم رندر می‌شود) */
    $vitCtaTitle    = trim((string) $widget->option('cta_title', '')) ?: 'فروشنده شوید';
    $vitCtaSubtitle = trim((string) $widget->option('cta_subtitle', '')) ?: 'بدون هزینه راه‌اندازی، تسویه هفتگی و دسترسی به میلیون‌ها خریدار';
    $vitCtaBtn      = trim((string) $widget->option('cta_button_text', '')) ?: 'ثبت‌نام فروشنده';
    $vitCtaLink     = trim((string) $widget->option('cta_link', '')) ?: '/seller/registration';

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
    /* فاز ۲۲۸ اصلاحیه — بنر تصویری باید «عریض و کوتاه» بماند: وقتی ارتفاع
       تنظیم نشده، aspect-ratio پیش‌فرض 1140/220 + کف ۱۵۰px (موبایل) تا تصویرِ مربعی/
       پرترهٔ آپلودی، صفحه را به یک مربع غول‌پیکر تبدیل نکند؛ object-fit:cover برش می‌زند. */
    $vitBoxStyle = 'border-radius:' . $vitRadius . 'px;' . ($vitHeight > 0
        ? 'height:' . $vitHeight . 'px;'
        : 'aspect-ratio:1140/220;min-height:150px;');
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @foreach($banners as $banner)
          <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
             style="{{ $vitBoxStyle }}"
             aria-label="{{ $banner->title ?: 'فروشنده شوید' }}">
            <img src="{{ nexus_img($banner->image, 1280, 1280) }}"
                 @if(!$loop->first) loading="lazy" @endif decoding="async"
                 alt="{{ $banner->image_alt ?: ($banner->title ?: 'فروشنده شوید') }}"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endforeach
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wbanner" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="{{ $vitBoxStyle }}" aria-label="فروشنده شوید">
          <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="فروشنده شوید"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@else
    {{-- ---------- فال‌بک CTA (زبان NEXSU) ---------- --}}
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wcta nx-wcta--grad nx-wcta--deep" href="{{ $vitCtaLink }}"{!! $vitTarget !!}
           @if($vitHeight > 0) style="min-height:{{ $vitHeight }}px" @endif aria-label="{{ $vitCtaTitle }}">
          <div class="nx-wcta-body">
            <span class="nx-wcta-ico"><svg width="21" height="21"><use href="#i-store"/></svg></span>
            <div>
              <div class="nx-wcta-title">{{ $vitCtaTitle }}</div>
              <div class="nx-wcta-sub">{{ $vitCtaSubtitle }}</div>
            </div>
          </div>
          <span class="nx-btn nx-btn--sm nx-wcta-btn">{{ $vitCtaBtn }}</span>
        </a>
      </div>
    </section>
@endif
