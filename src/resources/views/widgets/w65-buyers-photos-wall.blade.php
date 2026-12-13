{{-- ============================================================
    VITRIN Theme — W-65 دیوار عکس خریداران
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-65) — sec-head (camera) + grid gc6 از
              کاشی‌های .ugc قالب با نشان .ulike.
    داده:     vitrin_widget_banners($widget) — گروه w65_buyers_photos /
              تعداد / ترتیب / ارتفاع / گردی / fit از گزینه‌ها. نشان ulike در
              قالب شمارش لایک دارد که فیلد داده ندارد — عنوان بنر نشان داده
              می‌شود (خالی = بدون نشان).
    فال‌بک:   گروه بنر خالی → یک جعبهٔ تصویری تمام‌عرض با fallback_image
              (الگوی w43)؛ بدون ردیف گزینه، تصویر واقعی قالب استفاده می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget);

    $vitHeight = (int) $widget->option('banner_height', 180);
    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w43)؛
       بدون ردیف گزینه، تصویر قالب به‌عنوان پیش‌فرض استفاده می‌شود */
    /* فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شد؛ فقط «تصویر فال‌بک» ست‌شدهٔ مدیر */
    $vitFallback = trim((string) (vitrin_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? vitrin_img($vitFallback, 640, 640) : null;
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'عکس واقعی خریداران', 'گوشی‌ها را در دست خریداران واقعی ببین، نه فقط در استودیو', 'camera') !!}
        <div class="grid gc6">
          @if(count($banners))
            @foreach($banners as $banner)
              <a class="ugc" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px;@if($vitHeight > 0) height:{{ $vitHeight }}px;@endif"
                 aria-label="{{ $banner->title ?: 'عکس خریدار' }}">
                <img src="{{ vitrin_img($banner->image, 640, 640) }}"
                     @if(!$loop->first) loading="lazy" @endif decoding="async"
                     alt="{{ $banner->image_alt ?: ($banner->title ?: 'عکس خریدار') }}"
                     style="object-fit:{{ $vitFit }}">
                @if($banner->title)
                  <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg> {{ $banner->title }}</span>
                @endif
              </a>
            @endforeach
          @else
            <a class="bbox" href="#"{!! $vitTarget !!}
               style="grid-column:1/-1;border-radius:{{ $vitRadius }}px;@if($vitHeight > 0) height:{{ $vitHeight }}px;@endif"
               aria-label="عکس خریدار">
              <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="عکس خریدار"
                   style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
            </a>
          @endif
        </div>
      </div>
    </section>
@endif
