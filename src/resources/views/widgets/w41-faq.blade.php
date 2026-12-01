{{-- ============================================================
    VITRIN Theme — W-41 سوالات متداول
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-41) — sec-head داخل .wfull + آکاردئون
              [data-acc] با آیتم‌های .acc (acc-head + acc-body > inner).
    موتور:    theme.js → initAcc روی .acc-head (کلیک = toggle کلاس open).
    داده:     vitrin_widget_faqs($widget) — question / answer.
              گزینهٔ accordion=no → همهٔ آیتم‌ها باز رندر می‌شوند.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $faqs = vitrin_widget_faqs($widget);

    $vitAccordion = $widget->option('accordion', 'yes') === 'yes';
@endphp
@if(count($faqs))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          {!! vitrin_section_head($widget, 'سوالات متداول اوپاشاپ', 'پاسخ سریع‌تر از تماس تلفنی', 'help') !!}
          <div data-acc>
            @foreach($faqs as $faq)
              <div class="acc {{ $vitAccordion ? ($loop->first ? 'open' : '') : 'open' }}">
                <button class="acc-head" type="button">{{ $faq->question }} <svg class="ic ic16"><use href="#i-chevd"/></svg></button>
                <div class="acc-body">
                  <div class="inner">{!! nl2br(e($faq->answer)) !!}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
