{{-- ============================================================
    VITRIN Theme — W-50 فروشگاه‌های حضوری
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-50) — .wfull با ردیف row-s g24:
              ستون راست (سربرگ داخلی + فهرست شعبه‌ها با آیکون پین) و
              کارت رزرو 320x200 با لایهٔ stripes + نشان شهر.
    گزینه‌ها: ۳ اسلات slotN_show/title/text/link + slotN_image — هر اسلات
              یک شعبه (عنوان/آدرس/لینک). کارت سمت چپ از نخستین تصویرِ
              اسلات‌ها پر می‌شود (نشان = عنوان همان اسلات)؛ بدون تصویر حذف
              می‌شود. ویجت بدون هیچ اسلات فعال رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'فروشگاه‌های حضوری اوپا', 'دوست داری کالا را حضوری ببینی و ببری؟', 'pin');

    /* اسلات‌های فعال */
    $vitStores = [];
    $vitCardImage = null;
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) vitrin_slot($widget, $vitI, 'title', ''));
        $vitText  = trim((string) vitrin_slot($widget, $vitI, 'text', ''));
        $vitImage = trim((string) vitrin_slot($widget, $vitI, 'image', ''));
        if ($vitTitle === '' && $vitText === '' && $vitImage === '') {
            continue;
        }
        if ($vitCardImage === null && $vitImage !== '') {
            $vitCardImage = ['image' => $vitImage, 'title' => $vitTitle];
        }
        $vitStores[] = [
            'title' => $vitTitle,
            'text'  => $vitText,
            'link'  => trim((string) vitrin_slot($widget, $vitI, 'link', '')),
        ];
    }
@endphp
@if(count($vitStores))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          <div class="row-s g24 wrap-f">
            <div class="grow" style="min-width:300px">
              @if($head)
                <div class="row g10 mb16">
                  <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
                  <div>
                    <h2 class="sec-title">{{ $head['title'] }}</h2>
                    @if(trim((string) $head['subtitle']) !== '')
                      <div class="sec-sub">{{ $head['subtitle'] }}</div>
                    @endif
                  </div>
                </div>
              @endif
              <div class="col g10">
                @foreach($vitStores as $vitStore)
                  <div class="row-s g8">
                    <svg class="ic ic16 red shrink0 mt4"><use href="#i-pin"/></svg>
                    <div>
                      @if($vitStore['title'] !== '')
                        @if($vitStore['link'] !== '')
                          <a class="fs12 fw8 ink" href="{{ $vitStore['link'] }}">{{ $vitStore['title'] }}</a>
                        @else
                          <div class="fs12 fw8 ink">{{ $vitStore['title'] }}</div>
                        @endif
                      @endif
                      @if($vitStore['text'] !== '')
                        <div class="fs11 sub fw6 mt4">{{ $vitStore['text'] }}</div>
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
            @if($vitCardImage)
              <div class="card r16 pos-rel ov-h shrink0" style="width:320px;height:200px">
                <img src="{{ vitrin_img($vitCardImage['image'], 640, 640) }}" loading="lazy" decoding="async"
                     alt="{{ $vitCardImage['title'] ?: 'نقطهٔ تحویل حضوری' }}"
                     style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
                <div class="stripes" style="position:absolute;inset:0"></div>
                <div style="position:absolute;inset:0;display:grid;place-items:center">
                  <span class="col g6" style="align-items:center">
                    <svg class="ic ic32 red"><use href="#i-pin"/></svg>
                    <span class="fs11 sub fw7">کالای سبد تو را از اینجا تحویل بگیر</span>
                  </span>
                </div>
                @if($vitCardImage['title'] !== '')
                  <span class="badge b-red" style="position:absolute;top:12px;inset-inline-end:12px">{{ $vitCardImage['title'] }}</span>
                @endif
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
@endif
