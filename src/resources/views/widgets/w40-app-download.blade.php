{{-- ============================================================
    NexusTheme — W-40 اپلیکیشن فروشگاه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  جعبهٔ CTA تمام‌عرض nx-wcta nx-wcta--dark با
              عنوان/متن + دکمه‌های دانلود (span nx-btn) + فلوتر
              nx-wcta-float (آیکون/تصویر).
    گزینه‌ها: title/subtitle/text + لینک‌های direct_download/cafe_bazaar/
              myket/appstore + تصویر image. هر لینک → دکمهٔ قالب؛ تصویر →
              داخل فلوتر به‌جای آیکون. اگر همهٔ گزینه‌ها خالی بود
              رندر نمی‌شود (جعبهٔ CTA صرفاً گزینه‌محور).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitSub   = trim((string) $widget->option('subtitle', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitImage = trim((string) $widget->option('image', ''));

    /* دکمه‌های دانلود — به ترتیب قالب */
    $vitButtons = [];
    foreach ([
        ['direct_download', 'nx-btn--primary', 'دانلود مستقیم'],
        ['cafe_bazaar',     'nx-btn--outline', 'کافه بازار'],
        ['myket',           'nx-btn--outline', 'مایکت'],
        ['appstore',        'nx-btn--outline', 'اپ استور'],
    ] as $vitBtn) {
        $vitUrl = trim((string) $widget->option($vitBtn[0], ''));
        if ($vitUrl !== '') {
            $vitButtons[] = ['url' => $vitUrl, 'class' => $vitBtn[1], 'label' => $vitBtn[2]];
        }
    }

    $vitHref = $vitButtons[0]['url'] ?? '#';

    /* گارد خالی — هیچ محتوایی از گزینه‌ها نیامده */
    $vitEmpty = $vitTitle === '' && $vitSub === '' && $vitText === '' && $vitImage === '' && count($vitButtons) === 0;
@endphp
@if(!$vitEmpty)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wcta nx-wcta--dark" href="{{ $vitHref }}" style="min-height:200px" aria-label="{{ $vitTitle ?: 'اپلیکیشن' }}" data-reveal>
          <div class="nx-wcta-main" style="max-width:560px">
            @if($vitTitle !== '')
              <div class="flex aic" style="gap:8px">
                <span class="nx-wcta-ico"><svg width="22" height="22"><use href="#i-download"/></svg></span>
                <span class="nx-wcta-title">{{ $vitTitle }}</span>
              </div>
            @endif
            @if($vitText !== '')
              <span class="nx-wcta-sub">{{ $vitText }}</span>
            @elseif($vitSub !== '')
              <span class="nx-wcta-sub">{{ $vitSub }}</span>
            @endif
            @if(count($vitButtons))
              <div class="flex g8 mt8" style="flex-wrap:wrap">
                @foreach($vitButtons as $vitBtn)
                  <span class="nx-btn {{ $vitBtn['class'] }} nx-btn--sm"><svg width="14" height="14"><use href="#i-download"/></svg> {{ $vitBtn['label'] }}</span>
                @endforeach
              </div>
            @endif
          </div>
          <span class="nx-wcta-float">
            @if($vitImage !== '')
              <img src="{{ nexus_img($vitImage, 640, 640) }}" loading="lazy" decoding="async" alt="{{ $vitTitle ?: 'اپلیکیشن' }}">
            @else
              <svg width="40" height="40"><use href="#i-download"/></svg>
            @endif
          </span>
        </a>
      </div>
    </section>
@endif
