{{-- ============================================================
    VITRIN Theme — B-30 خبرنامهٔ روزانه (daily digest — iconline)
    ------------------------------------------------------------
    مارک‌آپ:  blog.html قالب (B-39/B-30 یک section مشترک با grid gc2 از
              دو .iconline دارند) — چون این دو ابزارک جدا هستند، هر ابزارک
              «منطقاً» آیکون‌لاین خودش را رندر می‌کند: این ویو آیکون‌لاین
              دوم (آیکون mail، .ico soft-red + دکمهٔ عضویت data-fakeform)
              است؛ دکمهٔ عضویت نمایشی است (initForms قالب «ثبت شد» می‌کند).
    گزینه‌ها: title/subtitle/link_text
    ناحیه:    bottom — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', ''));
    $vitSubtitle = trim((string) $widget->option('subtitle', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'عضویت';
@endphp
@if($vitTitle !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-red"><svg class="ic ic20"><use href="#i-mail"/></svg></span>
          <div>
            <div class="t1">{{ $vitTitle }}</div>
            @if($vitSubtitle !== '')
              <div class="t2">{{ $vitSubtitle }}</div>
            @endif
          </div>
          <button type="button" class="btn btn-soft-red btn-sm ms-auto" data-fakeform>{{ $vitLinkText }}</button>
        </div>
      </div>
    </section>
@endif
