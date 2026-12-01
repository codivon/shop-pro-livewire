{{-- ============================================================
    VITRIN Theme — W-56 جستجوی صوتی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-56) — جعبهٔ CTA .bbox grad-dark با
              آیکون میکروفون + btitle/bsub + دکمهٔ «امتحان کن».
    گزینه‌ها: title/subtitle/text + image + title_link/title_link_text.
              جعبهٔ CTA صرفاً گزینه‌محور است؛ اگر همهٔ گزینه‌ها خالی بود
              رندر نمی‌شود. تصویر → .bimg کنار متن. دکمهٔ CTA فقط با
              title_link رندر می‌شود (فال‌بک لینک: جستجوی فروشگاه).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitSub   = trim((string) $widget->option('subtitle', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitImage = trim((string) $widget->option('image', ''));
    $vitLink  = trim((string) $widget->option('title_link', ''));

    /* گارد خالی — هیچ محتوایی از گزینه‌ها نیامده */
    $vitEmpty = $vitTitle === '' && $vitSub === '' && $vitText === '' && $vitImage === '';
@endphp
@if(!$vitEmpty)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox grad-dark" href="{{ $vitLink !== '' ? $vitLink : route('front.products.index') }}" aria-label="{{ $vitTitle ?: 'جستجوی صوتی' }}">
          <div class="row g14" style="position:relative;z-index:2">
            <span class="sec-ico grad-red white"><svg class="ic ic20"><use href="#i-mic"/></svg></span>
            <div>
              @if($vitTitle !== '')
                <div class="btitle">{{ $vitTitle }}</div>
              @endif
              @if($vitText !== '')
                <div class="bsub">{{ $vitText }}</div>
              @elseif($vitSub !== '')
                <div class="bsub">{{ $vitSub }}</div>
              @endif
            </div>
          </div>
          @if($vitImage !== '')
            <img class="bimg" src="{{ asset($vitImage) }}" loading="lazy" decoding="async"
                 alt="{{ $vitTitle ?: 'جستجوی صوتی' }}">
          @endif
          <span class="btn btn-red btn-sm ms-auto"><svg class="ic ic14"><use href="#i-mic"/></svg> {{ trim((string) $widget->option('title_link_text', '')) ?: 'امتحان کن' }}</span>
        </a>
      </div>
    </section>
@endif
