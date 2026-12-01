{{-- ============================================================
    VITRIN Theme — W-67 پوشش ارسال
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-67) — grid gc2 کشیده (align-items:stretch)
              با دو ستون: چپ wfull حاوی sec-head + فهرست شهرها (row between +
              badge سبز + divider) و راست CTA بنر bbox grad-green.
    گزینه‌ها:  head استاندارد + text (توضیح زیر فهرست) + ۴ اسلات آمار ارسال
              (slotN_title عنوان، slotN_text متن نشان، slotN_icon آیکون —
              بدون گزینهٔ لینک در پنل).
    داده:     فقط اسلات‌های پُر؛ آیکون خالی = pin قالب. لینک بنر CTA از
              title_link می‌آید (خالی = #).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitText = trim((string) $widget->option('text', ''));
    $vitLink = trim((string) $widget->option('title_link', ''));

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => vitrin_slot($widget, $i, 'title', ''),
                'text'  => vitrin_slot($widget, $i, 'text', ''),
                'icon'  => vitrin_slot($widget, $i, 'icon', 'pin'),
            ];
        }
    }
@endphp
@if(count($vitSlots) || $vitText !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="grid gc2" style="align-items:stretch">
          <div class="wfull">
            {!! vitrin_section_head($widget, 'پوشش ارسال اوپا', 'سرعت تحویل در شهرهای بزرگ ایران', 'pin') !!}
            <div class="col g10">
              @foreach($vitSlots as $slot)
                <div class="row between">
                  <span class="fs13 fw8 ink row g6"><svg class="ic ic16 sub"><use href="#i-{{ $slot['icon'] }}"/></svg> {{ $slot['title'] }}</span>
                  @if($slot['text'] !== '')
                    <span class="badge b-soft-green">{{ $slot['text'] }}</span>
                  @endif
                </div>
                @if(!$loop->last)
                  <div class="divider"></div>
                @endif
              @endforeach
            </div>
            @if($vitText !== '')
              <p class="fs11 sub fw6 mt10" style="line-height:2">{{ $vitText }}</p>
            @endif
          </div>
          <a class="bbox grad-green" href="{{ $vitLink ?: '#' }}" style="min-height:200px">
            <div>
              <div class="row g8"><svg class="ic ic28 white"><use href="#i-truck"/></svg><div class="btitle">سفارش تا ساعت ۱۲، امروز در خانه</div></div>
              <div class="bsub">در ۹ شهر بزرگ ایران؛ بدون هزینه اضافه</div>
              <span class="btn btn-white btn-sm mt12">شرایط ارسال</span>
            </div>
          </a>
        </div>
      </div>
    </section>
@endif
