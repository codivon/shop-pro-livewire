{{-- ============================================================
    VITRIN Theme — B-38 کتاب رایگان (ebook CTA)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-38) — بخش تمام‌عرض > .wrap >
              a.bbox.grad-gold.row.between (زمینهٔ طلایی با متن ink؛
              آیکون کتاب + عنوان/زیرعنوان + دکمهٔ btn-ink)
    گزینه‌ها: title/subtitle/link/link_text — کل جعبه لینک است.
    ناحیه:    bottom — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', ''));
    $vitSubtitle = trim((string) $widget->option('subtitle', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'دانلود رایگان';
@endphp
@if($vitTitle !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox grad-gold row between wrap-f g14" href="{{ $vitLink ?: '#' }}" style="color:var(--ink)">
          <div class="row g14">
            <span class="sec-ico" style="background:rgba(23,20,28,.1)"><svg class="ic ic20"><use href="#i-book"/></svg></span>
            <div>
              <div class="btitle">{{ $vitTitle }}</div>
              @if($vitSubtitle !== '')
                <div class="bsub" style="color:var(--sub)">{{ $vitSubtitle }}</div>
              @endif
            </div>
          </div>
          <span class="btn btn-ink">{{ $vitLinkText }}</span>
        </a>
      </div>
    </section>
@endif
