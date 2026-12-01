{{-- ============================================================
    VITRIN Theme — B-39 دورهٔ آموزشی (course CTA — iconline)
    ------------------------------------------------------------
    مارک‌آپ:  blog.html قالب (B-39/B-30 یک section مشترک با grid gc2 از
              دو .iconline دارند) — چون این دو ابزارک جدا هستند، هر ابزارک
              «منطقاً» آیکون‌لاین خودش را رندر می‌کند: این ویو آیکون‌لاین
              دوره (آیکون video، .ico soft-violet + دکمهٔ مشاهده دوره) است.
    ساختار:   section > wrap > iconline — دو ابزارک پشت هم دو نوار
              تمام‌عرض می‌سازند (جای grid gc2 مشترک، چون هر ابزارک wrapper
              مستقل خودش را دارد).
    گزینه‌ها: title/subtitle/link/link_text
    ناحیه:    bottom — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', ''));
    $vitSubtitle = trim((string) $widget->option('subtitle', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'مشاهده دوره';
@endphp
@if($vitTitle !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-violet"><svg class="ic ic20"><use href="#i-video"/></svg></span>
          <div>
            <div class="t1">{{ $vitTitle }}</div>
            @if($vitSubtitle !== '')
              <div class="t2">{{ $vitSubtitle }}</div>
            @endif
          </div>
          <a class="btn btn-soft-red btn-sm ms-auto" href="{{ $vitLink ?: '#' }}">{{ $vitLinkText }}</a>
        </div>
      </div>
    </section>
@endif
