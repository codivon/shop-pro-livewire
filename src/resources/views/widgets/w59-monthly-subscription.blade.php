{{-- ============================================================
    NexusTheme — W-59 اشتراک ماهانه مصرفی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  هر طرح → جعبهٔ CTA nx-wcta nx-wcta--green (آیکون + عنوان +
              توضیح + قیمت با nx-num + دکمهٔ کاغذی nx-btn--paper).
              یک طرح → جعبهٔ عریض تمام‌عرض؛ دو طرح → گرید دونیمهٔ nx-wb2؛
              سه طرح → گرید nx-wgrid-3.
    گزینه‌ها: ۳ اسلات slotN_show/title/price/text/link — هر اسلات یک طرح
              اشتراک (عنوان/قیمت/توضیح/لینک). اسلات بدون محتوا رندر
              نمی‌شود؛ بدون هیچ اسلات فعال، کل ویجت رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* اسلات‌های فعال */
    $vitPlans = [];
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) nexus_slot($widget, $vitI, 'title', ''));
        $vitPrice = trim((string) nexus_slot($widget, $vitI, 'price', ''));
        $vitText  = trim((string) nexus_slot($widget, $vitI, 'text', ''));
        $vitLink  = trim((string) nexus_slot($widget, $vitI, 'link', ''));
        if ($vitTitle === '' && $vitPrice === '' && $vitText === '') {
            continue;
        }
        $vitPlans[] = ['title' => $vitTitle, 'price' => $vitPrice, 'text' => $vitText, 'link' => $vitLink];
    }

    /* چیدمان بر اساس تعداد طرح */
    $vitGridClass = count($vitPlans) === 2 ? 'nx-wb2' : (count($vitPlans) >= 3 ? 'nx-wgrid nx-wgrid-3' : '');
@endphp
@if(count($vitPlans))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div {!! $vitGridClass !== '' ? 'class="' . $vitGridClass . '"' : '' !!} data-reveal>
          @foreach($vitPlans as $vitPlan)
            <a class="nx-wcta nx-wcta--green" href="{{ $vitPlan['link'] !== '' ? $vitPlan['link'] : '#' }}" aria-label="{{ $vitPlan['title'] ?: 'اشتراک ماهانه' }}">
              <span class="nx-wcta-ico"><svg width="20" height="20"><use href="#i-refresh"/></svg></span>
              <div class="nx-wcta-main">
                @if($vitPlan['title'] !== '')
                  <span class="nx-wcta-title">{{ $vitPlan['title'] }}</span>
                @endif
                @if($vitPlan['text'] !== '')
                  <span class="nx-wcta-sub">{{ $vitPlan['text'] }}</span>
                @endif
                @if($vitPlan['price'] !== '')
                  <div class="nx-num" style="font-size:14px;font-weight:800;margin-top:4px">{{ nexus_fa_num($vitPlan['price']) }} <small style="font-weight:600;font-size:11px">تومان / ماه</small></div>
                @endif
              </div>
              <span class="nx-btn nx-btn--paper nx-btn--sm" style="position:relative;z-index:2">شروع اشتراک</span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
