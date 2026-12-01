{{-- ============================================================
    VITRIN Theme — W-73 بنر تخفیف پلکانی
    ------------------------------------------------------------
    مارک‌آپ:  بنر تکی .bbox قالب — بنا بر پیکربندی ابزارک (گروه بنر +
              fallback_image) با الگوی w04-two-banners؛ مارک‌آپ متنی CTA قالب
              (bbox grad-orange) فیلد دادهٔ پنل ندارد و بنر تصویری جایگزین
              شده است.
    داده:     vitrin_widget_banners($widget) — گروه w73_staggered_discount_banner
              / تعداد / ترتیب / ارتفاع / گردی / fit / تب جدید. فال‌بک: اگر
              گروه خالی بود فایل fallback_image نشان داده می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget);

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w04) */
    $vitFallback = $widget->options->where('key', 'fallback_image')->first()->value ?? '';
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? asset($vitFallback) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
    $vitBoxStyle = 'border-radius:' . $vitRadius . 'px;' . ($vitHeight > 0 ? 'height:' . $vitHeight . 'px;' : '');
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @foreach($banners as $banner)
          <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
             style="{{ $vitBoxStyle }}"
             aria-label="{{ $banner->title ?: 'بنر تخفیف پلکانی' }}">
            <img src="{{ asset($banner->image) }}"
                 @if(!$loop->first) loading="lazy" @endif decoding="async"
                 alt="{{ $banner->image_alt ?: ($banner->title ?: 'بنر تخفیف پلکانی') }}"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        @endforeach
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="{{ $vitBoxStyle }}" aria-label="بنر تخفیف پلکانی">
          <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر تخفیف پلکانی"
               style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      </div>
    </section>
@endif
