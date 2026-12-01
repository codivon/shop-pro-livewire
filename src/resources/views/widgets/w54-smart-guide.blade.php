{{-- ============================================================
    VITRIN Theme — W-54 راهنمای انتخاب هوشمند
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-54) — sec-head داخل .wfull + grid gc2
              با گزینه‌های .quizopt + دکمهٔ CTA «پیدا کن».
    گزینه‌ها: text (توضیح زیر سربرگ) + link/link_text (CTA) + ۴ اسلات
              slotN_show/title/text/link/icon — برچسب چیپ = title یا text.
              چیپ دارای slotN_link → لینک؛ بدون لینک → دکمهٔ قالب.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'راهنمای انتخاب هوشمند', 'چهار گزینه انتخاب کن، اوپا بهترین گوشی را پیشنهاد می‌دهد', 'compass');

    $vitText     = trim((string) $widget->option('text', ''));
    $vitCtaLink  = trim((string) $widget->option('link', ''));

    /* اسلات‌های فعال */
    $vitSlots = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) vitrin_slot($widget, $vitI, 'title', ''));
        $vitTextI = trim((string) vitrin_slot($widget, $vitI, 'text', ''));
        if ($vitTitle === '' && $vitTextI === '') {
            continue;
        }
        $vitSlots[] = [
            'label' => $vitTitle !== '' ? $vitTitle : $vitTextI,
            'link'  => trim((string) vitrin_slot($widget, $vitI, 'link', '')),
            'icon'  => trim((string) vitrin_slot($widget, $vitI, 'icon', 'star')) ?: 'star',
        ];
    }

    /* اسکرول افقی چیپ‌ها وقتی برچسب‌ها بلندند — کلاس gc2 قالب ثابت است */
    $vitCtaHref = $vitCtaLink !== '' ? $vitCtaLink : route('front.products.index');
@endphp
@if(count($vitSlots) || $vitText !== '' || $vitCtaLink !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          @if($head)
          <div class="sec-head">
            <div class="row g10">
              <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                @endif
              </div>
            </div>
          </div>
          @endif
          @if($vitText !== '')
            <div class="fs12 sub fw6" style="line-height:2.2">{{ $vitText }}</div>
          @endif
          @if(count($vitSlots))
            <div class="grid gc2">
              @foreach($vitSlots as $vitSlot)
                @if($vitSlot['link'] !== '')
                  <a class="quizopt" href="{{ $vitSlot['link'] }}"><svg class="ic ic16"><use href="#i-{{ $vitSlot['icon'] }}"/></svg> {{ $vitSlot['label'] }}</a>
                @else
                  <button class="quizopt" type="button"><svg class="ic ic16"><use href="#i-{{ $vitSlot['icon'] }}"/></svg> {{ $vitSlot['label'] }}</button>
                @endif
              @endforeach
            </div>
          @endif
          <div class="row jc-center mt16">
            <a class="btn btn-red" href="{{ $vitCtaHref }}">
              <svg class="ic ic16"><use href="#i-search"/></svg>
              {{ trim((string) $widget->option('link_text', '')) ?: 'پیدا کن' }}
            </a>
          </div>
        </div>
      </div>
    </section>
@endif
