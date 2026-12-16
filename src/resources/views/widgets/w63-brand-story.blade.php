{{-- ============================================================
    NexusTheme — W-63 داستان برند (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  چیدمان دونیمهٔ nx-wstory (رسان + بدنه) — الهام‌گرفته از
              nx-story-grid/nx-mission-card صفحهٔ about قالب:
              نشان، عنوان لینک‌دار، متن و دکمهٔ nx-btn--ghost.
    گزینه‌ها:  title (عنوان داستان)، text (متن)، image (تصویر — فالبک تصویر
              قالب)، title_link/title_link_text (لینک عنوان و دکمهٔ «بیشتر
              بخوانید»). show_title/icon در قالب سربرگ ندارد.
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'از یک غرفه تا ۵٬۰۰۰ کالا؛ داستان فروشگاه';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitImage    = trim((string) $widget->option('image', ''));
    $vitLink     = trim((string) $widget->option('title_link', ''));
    $vitLinkText = trim((string) $widget->option('title_link_text', '')) ?: 'بیشتر بخوانید';
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitImage !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wstory" data-reveal>
          <a class="nx-wstory-media" href="{{ $vitLink ?: '#' }}" aria-label="{{ $vitTitle }}">
            <img src="{{ $vitImage !== '' ? nexus_img($vitImage, 640, 640) : theme_asset('img/screen.jpg') }}" alt="{{ $vitTitle }}" loading="lazy" decoding="async">
          </a>
          <div style="display:flex;flex-direction:column;gap:12px;justify-content:center;min-width:0">
            <span class="nx-badge nx-badge--line" style="width:max-content">پشت صحنه</span>
            <h2 style="font-size:clamp(18px,2.4vw,26px);font-weight:900;line-height:1.5;margin:0"><a href="{{ $vitLink ?: '#' }}" style="color:inherit;text-decoration:none">{{ $vitTitle }}</a></h2>
            @if($vitText !== '')
              <p class="text-2" style="font-size:12.5px;line-height:2.2;max-width:560px;margin:0">{{ $vitText }}</p>
            @endif
            <div class="flex aic g8 mt8">
              <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ $vitLink ?: '#' }}">{{ $vitLinkText }}</a>
              <span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg> امتیاز کاربران: ۴٫۸ از ۵</span>
            </div>
          </div>
        </div>
      </div>
    </section>
@endif
