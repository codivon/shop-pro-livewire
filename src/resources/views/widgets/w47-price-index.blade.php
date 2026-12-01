{{-- ============================================================
    VITRIN Theme — W-47 شاخص قیمت امروز
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-47) — sec-head داخل .wfull + ردیف‌های
              .priceidx (عنوان + قیمت فعلی + تغییر chg up/down یا نشان «ثابت»).
    گزینه‌ها: ۴ اسلات slotN_show/title/price/text — text معیار جهت تغییر است:
              «+» → chg up، «−/-» → chg down، خالی → نشان b-soft-ink «ثابت».
              اسلات بدون عنوان/قیمت رندر نمی‌شود؛ بدون اسلات فعال، کل ویجت رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'شاخص قیمت امروز', 'به‌روزرسانی هر ساعت از سراسر بازار', 'coins');

    /* اسلات‌های فعال */
    $vitRows = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) vitrin_slot($widget, $vitI, 'title', ''));
        $vitPrice = trim((string) vitrin_slot($widget, $vitI, 'price', ''));
        if ($vitTitle === '' || $vitPrice === '') {
            continue;
        }
        $vitText = trim((string) vitrin_slot($widget, $vitI, 'text', ''));
        $vitRows[] = [
            'title'    => $vitTitle,
            'price'    => $vitPrice,
            'text'     => $vitText,
            'dir'      => str_contains($vitText, '+') ? 'up' : (str_contains($vitText, '−') || str_contains($vitText, '-') ? 'down' : 'flat'),
        ];
    }
@endphp
@if(count($vitRows))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          @if($head)
          <div class="sec-head">
            <div class="row g10">
              <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                @endif
              </div>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="sec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
            @endif
          </div>
          @endif
          <div>
            @foreach($vitRows as $vitRow)
              <div class="priceidx">
                <span class="fs12 fw7 ink">{{ $vitRow['title'] }}</span>
                <div class="row g8">
                  <span class="p-cur">{{ vitrin_fa_num($vitRow['price']) }} تومان</span>
                  @if($vitRow['dir'] === 'flat')
                    <span class="badge b-soft-ink">ثابت</span>
                  @else
                    <span class="chg {{ $vitRow['dir'] }}">{{ vitrin_fa_num($vitRow['text']) }}</span>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
