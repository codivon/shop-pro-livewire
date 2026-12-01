{{-- ============================================================
    VITRIN Theme — W-20 بنر ویدیویی مجله
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-20) — یک .videocard تمام‌ردیف با
              نشان «ویدیو»، دکمهٔ play و عنوان .vt.
              (مدت ویدیو داده ندارد → .vdur حذف شد)
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab + fallback_image
    داده:     vitrin_widget_banners($widget) — image/link/title
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست */
    $vitFallback = $widget->options->where('key', 'fallback_image')->first()->value ?? '';
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback) ? asset($vitFallback) : null;

    $vitHeight = (int) $widget->option('banner_height', 0);
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @php $vitVideo = $banners->first(); @endphp
        <a class="videocard" href="{{ ($vitVideo->link ?? null) ?: $widget->option('fallback_link', '#') }}"{!! $vitTarget !!}
           style="aspect-ratio:auto;min-height:{{ $vitHeight > 0 ? $vitHeight : 260 }}px">
          <img src="{{ $vitVideo->image ?? $vitFallbackUrl }}" loading="lazy" decoding="async"
               alt="{{ $vitVideo->title ?? 'ویدیو مجله' }}">
          <span class="badge b-red" style="position:absolute;top:14px;inset-inline-end:14px"><svg class="ic ic12"><use href="#i-play"/></svg> ویدیو</span>
          <span class="play"><svg class="ic ic24"><use href="#i-play"/></svg></span>
          <span class="vt">{{ $vitVideo->title ?? 'ویدیو مجله' }}</span>
        </a>
      </div>
    </section>
@endif
