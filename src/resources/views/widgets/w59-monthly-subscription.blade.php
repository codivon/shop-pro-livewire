{{-- ============================================================
    VITRIN Theme — W-59 اشتراک ماهانه مصرفی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-59) — جعبهٔ CTA .bbox grad-green با
              آیکون refresh + btitle/bsub + دکمهٔ «شروع اشتراک».
    گزینه‌ها: ۳ اسلات slotN_show/title/price/text/link — هر اسلات یک طرح
              اشتراک (عنوان/قیمت/توضیح/لینک). یک اسلات → جعبهٔ عریض قالب؛
              دو اسلات → b2grid؛ سه اسلات → grid gc3. اسلات بدون محتوا رندر
              نمی‌شود؛ بدون هیچ اسلات فعال، کل ویجت رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* اسلات‌های فعال */
    $vitPlans = [];
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) vitrin_slot($widget, $vitI, 'title', ''));
        $vitPrice = trim((string) vitrin_slot($widget, $vitI, 'price', ''));
        $vitText  = trim((string) vitrin_slot($widget, $vitI, 'text', ''));
        $vitLink  = trim((string) vitrin_slot($widget, $vitI, 'link', ''));
        if ($vitTitle === '' && $vitPrice === '' && $vitText === '') {
            continue;
        }
        $vitPlans[] = ['title' => $vitTitle, 'price' => $vitPrice, 'text' => $vitText, 'link' => $vitLink];
    }

    /* چیدمان بر اساس تعداد طرح */
    $vitGridClass = count($vitPlans) === 2 ? 'b2grid' : (count($vitPlans) >= 3 ? 'grid gc3' : '');
@endphp
@if(count($vitPlans))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div {!! $vitGridClass !== '' ? 'class="' . $vitGridClass . '"' : '' !!}>
          @foreach($vitPlans as $vitPlan)
            <a class="bbox grad-green" href="{{ $vitPlan['link'] !== '' ? $vitPlan['link'] : '#' }}" aria-label="{{ $vitPlan['title'] ?: 'اشتراک ماهانه' }}">
              <div class="row g14" style="position:relative;z-index:2">
                <span class="sec-ico" style="background:rgba(255,255,255,.2);color:#fff"><svg class="ic ic20"><use href="#i-refresh"/></svg></span>
                <div>
                  @if($vitPlan['title'] !== '')
                    <div class="btitle">{{ $vitPlan['title'] }}</div>
                  @endif
                  @if($vitPlan['text'] !== '')
                    <div class="bsub">{{ $vitPlan['text'] }}</div>
                  @endif
                  @if($vitPlan['price'] !== '')
                    <div class="fs13 fw9 mt4">{{ vitrin_fa_num($vitPlan['price']) }} <small style="font-weight:600">تومان / ماه</small></div>
                  @endif
                </div>
              </div>
              <span class="btn btn-white btn-sm ms-auto">شروع اشتراک</span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
