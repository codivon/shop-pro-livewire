{{-- ============================================================
    VITRIN Theme — W-68 جدول قیمت بازار
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-68) — wfull با sec-head (coins) + grid
              gc2 دو ستونه از ردیف‌های .priceidx (p-cur + chg up/down یا
              badge «ثابت»).
    گزینه‌ها:  ۶ اسلات ردیف (slotN_title کالا، slotN_price قیمت از،
              slotN_change تغییر ٪، slotN_link) + show_change + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ change عددی: مثبت = chg up، منفی = chg down،
              صفر/خالی = نشان «ثابت». slotN_link پر باشد کل ردیف لینک می‌شود.
              تقسیم دو ستون مطابق قالب (نیمهٔ اول / نیمهٔ دوم).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitShowChange = $widget->option('show_change', 'yes') === 'yes';

    $vitRows = [];
    for ($i = 1; $i <= 6; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title', 'price'])) {
            $vitChange = (string) vitrin_slot($widget, $i, 'change', '');
            $vitRows[] = [
                'title'  => vitrin_slot($widget, $i, 'title', ''),
                'price'  => vitrin_slot($widget, $i, 'price', ''),
                'change' => $vitChange,
                'num'    => is_numeric($vitChange) ? (float) $vitChange : null,
                'link'   => vitrin_slot($widget, $i, 'link', ''),
            ];
        }
    }

    /* تقسیم دو ستونه مطابق قالب: نیمهٔ اول ستون راست، نیمهٔ دوم ستون چپ */
    $vitCols = array_chunk($vitRows, (int) max(1, ceil(count($vitRows) / 2)));
@endphp
@if(count($vitRows))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          {!! vitrin_section_head($widget, 'جدول قیمت بازار اوپا', 'قیمت لحظه‌ای بازار موبایل', 'coins') !!}
          <div class="grid gc2">
            @foreach($vitCols as $vitCol)
              <div>
                @foreach($vitCol as $row)
                  @if($row['link'] !== '')
                    <a class="priceidx" href="{{ $row['link'] }}">
                  @else
                    <div class="priceidx">
                  @endif
                    <span class="fs12 fw7 ink">{{ $row['title'] }}</span>
                    <div class="row g8">
                      @if($row['price'] !== '')
                        <span class="p-cur">{{ is_numeric($row['price']) ? vitrin_fa_num(number_format((float) $row['price'])) : $row['price'] }}</span>
                      @endif
                      @if($vitShowChange)
                        @if($row['num'] !== null && $row['num'] != 0)
                          <span class="chg {{ $row['num'] > 0 ? 'up' : 'down' }}">{{ vitrin_fa_num(str_replace('.', '٫', rtrim(rtrim(number_format(abs($row['num']), 1, '.', ''), '0'), '.'))) }}٪{{ $row['num'] > 0 ? '+' : '−' }}</span>
                        @elseif($row['num'] !== null || $row['change'] === '')
                          <span class="badge b-soft-ink">ثابت</span>
                        @else
                          <span class="badge b-soft-ink">{{ $row['change'] }}</span>
                        @endif
                      @endif
                    </div>
                  @if($row['link'] !== '')
                    </a>
                  @else
                    </div>
                  @endif
                @endforeach
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
