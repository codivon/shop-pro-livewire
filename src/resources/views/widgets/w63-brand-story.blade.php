{{-- ============================================================
    VITRIN Theme — W-63 داستان برند
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-63) — postrow قالب (pimg عکس ۳۲۰px +
              pbody با نشان، عنوان لینک‌دار، متن و دکمهٔ btn-ghost).
    گزینه‌ها:  title (عنوان داستان)، text (متن)، image (تصویر — فالبک تصویر
              قالب)، title_link/title_link_text (لینک عنوان و دکمهٔ «بیشتر
              بخوانید»). show_title/icon در قالب sec-head ندارد.
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'از یک غرفه تا ۵٬۰۰۰ کالا؛ داستان اوپاشاپ';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitImage    = trim((string) $widget->option('image', ''));
    $vitLink     = trim((string) $widget->option('title_link', ''));
    $vitLinkText = trim((string) $widget->option('title_link_text', '')) ?: 'بیشتر بخوانید';
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitImage !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="postrow">
          <a href="{{ $vitLink ?: '#' }}" class="pimg" style="width:320px;min-height:200px">
            <img src="{{ $vitImage !== '' ? vitrin_img($vitImage, 640, 640) : theme_asset('img/blog/home.jpg') }}" alt="{{ $vitTitle }}">
          </a>
          <div class="pbody">
            <span class="badge b-soft-ink" style="width:fit-content">پشت صحنه</span>
            <a href="{{ $vitLink ?: '#' }}" class="ptitle">{{ $vitTitle }}</a>
            @if($vitText !== '')
              <p class="fs12 sub fw6" style="line-height:2.2;max-width:560px">{{ $vitText }}</p>
            @endif
            <div class="row g8 mt8">
              <a class="btn btn-ghost btn-sm" href="{{ $vitLink ?: '#' }}">{{ $vitLinkText }}</a>
              <span class="fs11 sub fw6 row g4"><svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg> امتیاز کاربران: ۴٫۸ از ۵</span>
            </div>
          </div>
        </div>
      </div>
    </section>
@endif
