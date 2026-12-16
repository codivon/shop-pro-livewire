{{-- ============================================================
    NexusTheme — W-56 جستجوی صوتی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  جعبهٔ CTA nx-wcta nx-wcta--dark با آیکون‌باکس + عنوان/متن
              + تصویر جانبی nx-wcta-media + دکمهٔ «امتحان کن».
    گزینه‌ها: title/subtitle/text + image + title_link/title_link_text.
              جعبهٔ CTA صرفاً گزینه‌محور است؛ اگر همهٔ گزینه‌ها خالی بود
              رندر نمی‌شود. تصویر → رسان جانبی جعبه. دکمهٔ CTA فقط با
              title_link رندر می‌شود (فال‌بک لینک: جستجوی فروشگاه).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitSub   = trim((string) $widget->option('subtitle', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitImage = trim((string) $widget->option('image', ''));
    $vitLink  = trim((string) $widget->option('title_link', ''));

    /* گارد خالی — هیچ محتوایی از گزینه‌ها نیامده */
    $vitEmpty = $vitTitle === '' && $vitSub === '' && $vitText === '' && $vitImage === '';
@endphp
@if(!$vitEmpty)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wcta nx-wcta--dark" href="{{ $vitLink !== '' ? $vitLink : route('front.products.index') }}" aria-label="{{ $vitTitle ?: 'جستجوی صوتی' }}" data-reveal>
          <span class="nx-wcta-ico" style="background:var(--magenta-dim);color:var(--magenta)"><svg width="20" height="20"><use href="#i-chat"/></svg></span>
          <div class="nx-wcta-main">
            @if($vitTitle !== '')
              <span class="nx-wcta-title">{{ $vitTitle }}</span>
            @endif
            @if($vitText !== '')
              <span class="nx-wcta-sub">{{ $vitText }}</span>
            @elseif($vitSub !== '')
              <span class="nx-wcta-sub">{{ $vitSub }}</span>
            @endif
          </div>
          @if($vitImage !== '')
            <span class="nx-wcta-media"><img src="{{ asset($vitImage) }}" loading="lazy" decoding="async"
                 alt="{{ $vitTitle ?: 'جستجوی صوتی' }}"></span>
          @endif
          <span class="nx-btn nx-btn--paper nx-btn--sm" style="position:relative;z-index:2"><svg width="14" height="14"><use href="#i-chat"/></svg> {{ trim((string) $widget->option('title_link_text', '')) ?: 'امتحان کن' }}</span>
        </a>
      </div>
    </section>
@endif
