{{-- ============================================================
    VITRIN Theme — W-40 اپلیکیشن فروشگاه
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-40) — جعبهٔ CTA .bbox grad-dark با
              عنوان/متن + دکمه‌های دانلود + فلوتر آیکون/تصویر.
    گزینه‌ها: title/subtitle/text + لینک‌های direct_download/cafe_bazaar/
              myket/appstore + تصویر image. هر لینک → دکمهٔ قالب؛ تصویر →
              داخل .floaty به‌جای آیکون گوشی. اگر همهٔ گزینه‌ها خالی بود
              رندر نمی‌شود (جعبهٔ CTA صرفاً گزینه‌محور).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitSub   = trim((string) $widget->option('subtitle', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitImage = trim((string) $widget->option('image', ''));

    /* دکمه‌های دانلود — به ترتیب قالب */
    $vitButtons = [];
    foreach ([
        ['direct_download', 'btn btn-red btn-sm', 'i-download', 'دانلود مستقیم'],
        ['cafe_bazaar',     'btn btn-outline-white btn-sm', 'i-download', 'کافه بازار'],
        ['myket',           'btn btn-outline-white btn-sm', 'i-download', 'مایکت'],
        ['appstore',        'btn btn-outline-white btn-sm', 'i-download', 'اپ استور'],
    ] as $vitBtn) {
        $vitUrl = trim((string) $widget->option($vitBtn[0], ''));
        if ($vitUrl !== '') {
            $vitButtons[] = ['url' => $vitUrl, 'class' => $vitBtn[1], 'icon' => $vitBtn[2], 'label' => $vitBtn[3]];
        }
    }

    $vitHref = $vitButtons[0]['url'] ?? '#';

    /* گارد خالی — هیچ محتوایی از گزینه‌ها نیامده */
    $vitEmpty = $vitTitle === '' && $vitSub === '' && $vitText === '' && $vitImage === '' && count($vitButtons) === 0;
@endphp
@if(!$vitEmpty)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox grad-dark" href="{{ $vitHref }}" style="min-height:200px" aria-label="{{ $vitTitle ?: 'اپلیکیشن' }}">
          <div class="col g10" style="position:relative;z-index:2;max-width:560px">
            @if($vitTitle !== '')
              <div class="row g8">
                <svg class="ic ic24 gold"><use href="#i-smartphone"/></svg>
                <span class="btitle">{{ $vitTitle }}</span>
              </div>
            @endif
            @if($vitText !== '')
              <div class="bsub">{{ $vitText }}</div>
            @elseif($vitSub !== '')
              <div class="bsub">{{ $vitSub }}</div>
            @endif
            @if(count($vitButtons))
              <div class="row g8 mt8 wrap-f">
                @foreach($vitButtons as $vitBtn)
                  <span class="{{ $vitBtn['class'] }}"><svg class="ic ic14"><use href="#{{ $vitBtn['icon'] }}"/></svg> {{ $vitBtn['label'] }}</span>
                @endforeach
              </div>
            @endif
          </div>
          <span class="floaty" style="position:absolute;inset-inline-end:9%;top:calc(50% - 46px);width:92px;height:92px;border-radius:28px;background:rgba(255,255,255,.1);display:grid;place-items:center;overflow:hidden">
            @if($vitImage !== '')
              <img src="{{ vitrin_img($vitImage, 640, 640) }}" loading="lazy" decoding="async" alt="{{ $vitTitle ?: 'اپلیکیشن' }}"
                   style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            @else
              <svg class="ic ic40 white"><use href="#i-smartphone"/></svg>
            @endif
          </span>
        </a>
      </div>
    </section>
@endif
