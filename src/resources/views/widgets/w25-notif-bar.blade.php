{{-- ============================================================
    NexusTheme — W-25 نوار اطلاعیه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  نوار nx-notifbar قالب NEXSU — آیکون bell، متن (یا
              مارکی nx-marquee-track)، بج «جدید» (nx-badge--red)،
              لینک/دکمهٔ nx-btn--danger و دکمهٔ بستن.
              سربرگ ندارد.
    گزینه‌ها:  text/link/link_text/show_close/marquee — بدون وابستگی داده؛
              اگر text خالی باشد چیزی رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'مشاهده جشنواره';
    $vitClose    = $widget->option('show_close', 'yes') === 'yes';
    $vitMarquee  = $widget->option('marquee', 'no') === 'yes';
@endphp
@if($vitText !== '')
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-notifbar">
          <svg width="18" height="18" aria-hidden="true"><use href="#i-bell"/></svg>
          @if($vitMarquee)
            <div class="nx-notifbar-marquee" aria-label="{{ $vitText }}">
              <div class="nx-marquee-track">
                <span>{{ $vitText }}</span>
                <span aria-hidden="true">{{ $vitText }}</span>
              </div>
            </div>
          @else
            <span class="nx-notifbar-text">{{ $vitText }}</span>
          @endif
          <span class="nx-badge nx-badge--red">جدید</span>
          @if($vitLink !== '' || $vitClose)
            <div class="nx-notifbar-side">
              @if($vitLink !== '')
                <a class="nx-btn nx-btn--danger nx-btn--sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
              @endif
              @if($vitClose)
                <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" aria-label="بستن اطلاعیه"
                        onclick="var s=this.closest('.nx-wsec'); if (s) s.style.display='none'"><svg width="14" height="14"><use href="#i-x"/></svg></button>
              @endif
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
