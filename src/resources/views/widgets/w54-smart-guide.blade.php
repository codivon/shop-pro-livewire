{{-- ============================================================
    NexusTheme — W-54 راهنمای انتخاب هوشمند (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + پنل nx-card با گزینه‌های
              .nx-quiz-opt قالب (NX-021 کوییز) + دکمهٔ CTA
              nx-btn--danger «پیدا کن».
    گزینه‌ها: text (توضیح زیر سربرگ) + link/link_text (CTA) + ۴ اسلات
              slotN_show/title/text/link/icon — برچسب گزینه = title یا text.
              گزینهٔ دارای slotN_link → لینک؛ بدون لینک → دکمهٔ قالب.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'راهنمای انتخاب هوشمند', 'چهار گزینه انتخاب کن، بهترین پیشنهاد را بگیر', 'sparkles');

    $vitText     = trim((string) $widget->option('text', ''));
    $vitCtaLink  = trim((string) $widget->option('link', ''));

    /* اسلات‌های فعال */
    $vitSlots = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) nexus_slot($widget, $vitI, 'title', ''));
        $vitTextI = trim((string) nexus_slot($widget, $vitI, 'text', ''));
        if ($vitTitle === '' && $vitTextI === '') {
            continue;
        }
        $vitSlots[] = [
            'label' => $vitTitle !== '' ? $vitTitle : $vitTextI,
            'link'  => trim((string) nexus_slot($widget, $vitI, 'link', '')),
            'icon'  => trim((string) nexus_slot($widget, $vitI, 'icon', 'star')) ?: 'star',
        ];
    }

    $vitCtaHref = $vitCtaLink !== '' ? $vitCtaLink : route('front.products.index');
@endphp
@if(count($vitSlots) || $vitText !== '' || $vitCtaLink !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div style="max-width:840px">
          @if($head)
            <div class="nx-wsec-head" data-reveal>
              <div class="nx-wsec-head-title">
                <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
                <div>
                  <h2>{{ $head['title'] }}</h2>
                  @if(trim((string) $head['subtitle']) !== '')
                    <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                  @endif
                </div>
              </div>
              @if(trim((string) $head['link']) !== '')
                <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
              @endif
            </div>
          @endif
          @if($vitText !== '')
            <p class="text-2" style="font-size:12.5px;line-height:2.2;margin:0 0 14px">{{ $vitText }}</p>
          @endif
          @if(count($vitSlots))
            <div class="nx-card nx-card-pad" data-reveal>
              <div class="nx-wgrid nx-wgrid-2">
                @foreach($vitSlots as $vitSlot)
                  @if($vitSlot['link'] !== '')
                    <a class="nx-quiz-opt" href="{{ $vitSlot['link'] }}"><i><svg width="14" height="14"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></i> {{ $vitSlot['label'] }}</a>
                  @else
                    <button class="nx-quiz-opt" type="button"><i><svg width="14" height="14"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></i> {{ $vitSlot['label'] }}</button>
                  @endif
                @endforeach
              </div>
            </div>
          @endif
          <div class="flex" style="justify-content:center;margin-top:16px">
            <a class="nx-btn nx-btn--danger" href="{{ $vitCtaHref }}">
              <svg width="16" height="16"><use href="#i-search"/></svg>
              {{ trim((string) $widget->option('link_text', '')) ?: 'پیدا کن' }}
            </a>
          </div>
        </div>
      </div>
    </section>
@endif
