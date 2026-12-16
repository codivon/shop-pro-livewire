{{-- ============================================================
    NexusTheme — W-16 فروشگاه در اینستاگرام (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head (با nx-wsec-more به مقصد اینستاگرام)
              + گرید nx-ugcgrid از تایل‌های nx-ugc (تصویر + قلب nx-ulike).
    گزینه‌ها:  head + instagram_url (مقصد nx-wsec-more و فال‌بک لینک تایل‌ها) +
              banner_group/banner_count/banner_height/banner_radius/banner_fit
    داده:     nexus_widget_banners($widget) — image/link/title
    فال‌بک:   گروه بنر خالی → ۶ تایل با fallback_image (فقط وقتی مدیر
              تصویر فال‌بک ست کرده باشد).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    $head = nexus_head_data($widget, 'فروشگاه در اینستاگرام', 'همراه ما در شبکه‌های اجتماعی', 'instagram');
    $vitMoreLink = trim((string) $widget->option('instagram_url', ''))
        ?: trim((string) $widget->option('title_link', ''));
    $vitMoreText = trim((string) $widget->option('title_link_text', '')) ?: 'دنبال کنید';

    $vitHeight = (int) $widget->option('banner_height', 170);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* فال‌بک فایل — فقط تصویر فال‌بک ست‌شدهٔ مدیر */
    $vitFallback = trim((string) (nexus_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? nexus_img($vitFallback, 640, 640) : null;
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head || $vitMoreLink !== '')
          <div class="nx-wsec-head">
            @if($head)
              <div class="nx-wsec-head-title"@if($head['color'] !== '') data-hue="{{ $head['color'] }}"@endif>
                <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $head['icon'] }}"></use></svg>
                <div>
                  <h2>{{ $head['title'] }}</h2>
                  @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
                </div>
              </div>
            @else
              <div></div>
            @endif
            @if($vitMoreLink !== '')
              <a class="nx-wsec-more" href="{{ $vitMoreLink }}"{!! $vitTarget !!}>{{ $vitMoreText }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-ugcgrid">
          @if(count($banners))
            @foreach($banners as $banner)
              <a class="nx-ugc" href="{{ $banner->link ?: ($vitMoreLink ?: '#') }}"{!! $vitTarget !!}
                 @if($vitHeight > 0) style="height:{{ $vitHeight }}px;aspect-ratio:auto" @endif
                 aria-label="{{ $banner->title ?: 'پست اینستاگرام' }}">
                <img src="{{ nexus_img($banner->image, 640, 640) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->image_alt ?: ($banner->title ?: 'پست اینستاگرام') }}"
                     style="object-fit:{{ $vitFit }}">
                <span class="nx-ulike"><svg width="14" height="14"><use href="#i-heart"/></svg></span>
              </a>
            @endforeach
          @else
            @for($vitI = 0; $vitI < 6; $vitI++)
              <a class="nx-ugc" href="{{ $vitMoreLink ?: '#' }}"{!! $vitTarget !!}
                 @if($vitHeight > 0) style="height:{{ $vitHeight }}px;aspect-ratio:auto" @endif
                 aria-label="پست اینستاگرام">
                <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async"
                     alt="پست اینستاگرام"
                     style="object-fit:{{ $vitFit }}">
                <span class="nx-ulike"><svg width="14" height="14"><use href="#i-heart"/></svg></span>
              </a>
            @endfor
          @endif
        </div>
      </div>
    </section>
@endif
