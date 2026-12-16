{{-- ============================================================
    NexusTheme — W-65 دیوار عکس خریداران (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-wgrid-6 از کاشی‌های
              nx-wugc با نشان nx-wugc-tag.
    داده:     nexus_widget_banners($widget) — گروه عکس‌ها / تعداد /
              ترتیب / ارتفاع / گردی / fit از گزینه‌ها. نشان کاشی در قالب
              شمارش لایک دارد که فیلد داده ندارد — عنوان بنر نشان داده
              می‌شود (خالی = بدون نشان).
    فال‌بک:   گروه بنر خالی → یک جعبهٔ تصویری تمام‌عرض با fallback_image
              (الگوی w43)؛ فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شده است.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget);
    $head = nexus_head_data($widget, 'عکس واقعی خریداران', 'گوشی‌ها را در دست خریداران واقعی ببین، نه فقط در استودیو', 'cam');

    $vitHeight = (int) $widget->option('banner_height', 180);
    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w43) */
    $vitFallback = trim((string) (nexus_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? nexus_img($vitFallback, 640, 640) : null;
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head" data-reveal>
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                @endif
              </div>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-6" data-reveal>
          @if(count($banners))
            @foreach($banners as $banner)
              <a class="nx-wugc" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="border-radius:{{ $vitRadius }}px;@if($vitHeight > 0) height:{{ $vitHeight }}px;@endif"
                 aria-label="{{ $banner->title ?: 'عکس خریدار' }}">
                <img src="{{ nexus_img($banner->image, 640, 640) }}"
                     @if(!$loop->first) loading="lazy" @endif decoding="async"
                     alt="{{ $banner->image_alt ?: ($banner->title ?: 'عکس خریدار') }}"
                     style="object-fit:{{ $vitFit }}">
                @if($banner->title)
                  <span class="nx-wugc-tag"><svg width="12" height="12"><use href="#i-heart"/></svg> {{ $banner->title }}</span>
                @endif
              </a>
            @endforeach
          @else
            <a class="nx-wbanner" href="#"{!! $vitTarget !!}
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
