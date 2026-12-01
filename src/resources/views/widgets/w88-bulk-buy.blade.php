{{-- ============================================================
    VITRIN Theme — W-88 خرید عمده
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-88) — b2grid دو ستونه از بنرهای .bbox
              (الگوی بنری w04 برای پر کردن ستون‌ها).
    داده:     vitrin_widget_banners($widget) — گروه w88_bulk_buy_banner /
              تعداد (پیش‌فرض ۱؛ برای چیدمان دو ستونی ۲ بنر تنظیم کنید) /
              ترتیب / ارتفاع / گردی / fit / تب جدید. فال‌بک: اگر گروه خالی
              بود فایل fallback_image نشان داده می‌شود.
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
        <div class="b2grid">
          @foreach($banners as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
               style="{{ $vitBoxStyle }}"
               aria-label="{{ $banner->title ?: 'خرید عمده' }}">
              <img src="{{ asset($banner->image) }}"
                   @if(!$loop->first) loading="lazy" @endif decoding="async"
                   alt="{{ $banner->image_alt ?: ($banner->title ?: 'خرید عمده') }}"
                   style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@elseif($vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="b2grid">
          <a class="bbox" href="{{ $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
             style="{{ $vitBoxStyle }}" aria-label="خرید عمده">
            <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="خرید عمده"
                 style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
          </a>
        </div>
      </div>
    </section>
@endif
