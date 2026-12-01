{{-- ============================================================
    VITRIN Theme — W-65 دیوار عکس خریداران
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-65) — sec-head (camera) + grid gc6 از
              کاشی‌های .ugc قالب با نشان .ulike.
    داده:     vitrin_widget_banners($widget) — گروه w65_buyers_photos /
              تعداد / ترتیب / ارتفاع / گردی / fit از گزینه‌ها. نشان ulike در
              قالب شمارش لایک دارد که فیلد داده ندارد — عنوان بنر نشان داده
              می‌شود (خالی = بدون نشان).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget);

    $vitHeight = (int) $widget->option('banner_height', 180);
    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'عکس واقعی خریداران', 'گوشی‌ها را در دست خریداران واقعی ببین، نه فقط در استودیو', 'camera') !!}
        <div class="grid gc6">
          @foreach($banners as $banner)
            <a class="ugc" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
               style="border-radius:{{ $vitRadius }}px;@if($vitHeight > 0) height:{{ $vitHeight }}px;@endif"
               aria-label="{{ $banner->title ?: 'عکس خریدار' }}">
              <img src="{{ asset($banner->image) }}"
                   @if(!$loop->first) loading="lazy" @endif decoding="async"
                   alt="{{ $banner->image_alt ?: ($banner->title ?: 'عکس خریدار') }}"
                   style="object-fit:{{ $vitFit }}">
              @if($banner->title)
                <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg> {{ $banner->title }}</span>
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
