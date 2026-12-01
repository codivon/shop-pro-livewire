{{-- ============================================================
    VITRIN Theme — W-07 سه بنر
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-07) — .b3grid با جعبه‌های .bbox.
              در قالب جعبه‌ها متنی/گرادیانی‌اند؛ دادهٔ ابزارک بنر است
              (تصویر + لینک) پس هر بنر یک .bbox تصویری می‌گیرد.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab (داخل هلپر باکس)
    داده:     vitrin_widget_banners($widget) + vitrin_widget_banner_box($widget, $banner)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="b3grid">
          @foreach($banners as $banner)
            {!! vitrin_widget_banner_box($widget, $banner, $loop->index + 1) !!}
          @endforeach
        </div>
      </div>
    </section>
@endif
