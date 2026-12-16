{{-- ============================================================
    NexusTheme — W-20 بنر ویدیویی مجله (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  یک nx-wvideo تمام‌ردیف قالب NEXSU با نشان «ویدیو»
              (nx-badge--red)، دکمهٔ play و عنوان.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_new_tab + fallback_image
    داده:     nexus_widget_banners($widget) — image/link/title
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست */
    $vitFallback = nexus_fallback_image($widget);
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? asset($vitFallback) : null;

    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitRadius = (int) $widget->option('banner_radius', 16);
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @php $vitVideo = $banners->first(); @endphp
        <a class="nx-wvideo" href="{{ ($vitVideo->link ?? null) ?: $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="min-height:{{ $vitHeight > 0 ? $vitHeight : 260 }}px;border-radius:{{ $vitRadius }}px">
          <img src="{{ $vitVideo->image ?? $vitFallbackUrl }}" loading="lazy" decoding="async"
               alt="{{ $vitVideo->title ?? 'ویدیو مجله' }}">
          <span class="nx-badge nx-badge--red" style="position:absolute;top:14px;inset-inline-end:14px;z-index:2"><svg width="12" height="12"><use href="#i-play"/></svg> ویدیو</span>
          <span class="nx-wv-play"><svg width="24" height="24"><use href="#i-play"/></svg></span>
          <span class="nx-wv-title">{{ $vitVideo->title ?? 'ویدیو مجله' }}</span>
        </a>
      </div>
    </section>
@endif
