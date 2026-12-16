{{-- ============================================================
    NexusTheme — W-07 سه بنر (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-wbanner-row--3 با جعبه‌های nx-wbanner قالب NEXSU.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab
    داده:     nexus_widget_banners($widget)
    فال‌بک:   گروه بنر خالی → سه جعبهٔ تصویری با fallback_image
              (فقط وقتی مدیر «تصویر فال‌بک» ست کرده باشد؛ وگرنه
              بخش رندر نمی‌شود).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    /* فال‌بک فایل — فقط تصویر فال‌بک ست‌شدهٔ مدیر */
    $vitFallback = trim((string) (nexus_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? asset($vitFallback) : null;

    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wbanner-row nx-wbanner-row--3">
          @if(count($banners))
            @foreach($banners as $banner)
              @php
                  /* همان منطق nexus_widget_banner_box: ارتفاع/گردی/fit/تَبِ جدید */
                  $vitStyle = 'border-radius:' . $vitRadius . 'px;';
                  if ((int) $widget->option('banner_height', 0) > 0) {
                      $vitStyle .= 'height:' . (int) $widget->option('banner_height', 0) . 'px;';
                  }
              @endphp
              <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="{{ $vitStyle }}"
                 aria-label="{{ $banner->title ?: 'بنر' }}">
                <img src="{{ nexus_img($banner->image, 1280, 1280) }}"
                     @if(!$loop->first) loading="lazy" @endif decoding="async"
                     alt="{{ $banner->image_alt ?: ($banner->title ?: 'بنر') }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @endforeach
          @else
            @for($vitI = 0; $vitI < 3; $vitI++)
              <a class="nx-wbanner" href="#" aria-label="بنر">
                <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                     style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
              </a>
            @endfor
          @endif
        </div>
      </div>
    </section>
@endif
