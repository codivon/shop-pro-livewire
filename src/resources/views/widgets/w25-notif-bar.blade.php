{{-- ============================================================
    VITRIN Theme — W-25 نوار اطلاعیه
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-25) — کارت .card.r14.p10 با آیکن bell
              و متن + badge «جدید» + لینک/دکمهٔ سمت چپ.
              سربرگ ندارد؛ marquee با کلاس‌های ticker قالب
              (.marquee-wrap/.marquee-track) اجرا می‌شود.
    گزینه‌ها:  text/link/link_text/show_close/marquee — بدون وابستگی داده؛
              اگر text خالی باشد چیزی رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'مشاهده جشنواره';
    $vitClose    = $widget->option('show_close', 'yes') === 'yes';
    $vitMarquee  = $widget->option('marquee', 'no') === 'yes';
@endphp
@if($vitText !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="card r14 p10 row between g10 wrap-f">
          <div class="row g8{{ $vitMarquee ? ' grow' : '' }}">
            <svg class="ic ic20 orange"><use href="#i-bell"/></svg>
            @if($vitMarquee)
              <span class="marquee-wrap grow"><span class="marquee-track"><span class="fs12 fw7 ink">{{ $vitText }}</span><span class="fs12 fw7 ink" aria-hidden="true">{{ $vitText }}</span></span></span>
            @else
              <span class="fs12 fw7 ink">{{ $vitText }}</span>
            @endif
            <span class="badge b-red">جدید</span>
          </div>
          @if($vitLink !== '' || $vitClose)
            <div class="row g8">
              @if($vitLink !== '')
                <a class="btn btn-soft-red btn-sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
              @endif
              @if($vitClose)
                <button type="button" class="btn btn-soft-red btn-sm" aria-label="بستن اطلاعیه"
                        onclick="var s=this.closest('.sec'); if (s) s.style.display='none'"><svg class="ic ic14"><use href="#i-x"/></svg></button>
              @endif
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
