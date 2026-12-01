{{-- ============================================================
    VITRIN Theme — W-39 آمار به روایت عدد
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-39) — sec-head + grid gc4 با کارت‌های
              .stat (عدد data-count + برچسب).
    داده:     vitrin_widget_stats($widget) — فقط مقادیر غیر null رندر می‌شوند
              با برچسب فارسی: کالا/مقاله/کاربر/فروشنده/برند + اسلات‌های
              custom1/custom2 (مقدار عددی → شمارندهٔ data-count، غیرعددی → متن).
    رنگ‌ها:   چرخهٔ red/green/orange/violet طبق قالب.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitStats = vitrin_widget_stats($widget);

    $vitLabels = [
        'products' => 'کالا',
        'posts'    => 'مقاله',
        'users'    => 'کاربر',
        'sellers'  => 'فروشنده',
        'brands'   => 'برند',
    ];

    /* آیتم‌های فعال به ترتیب + اسلات‌های دلخواه */
    $vitItems = [];
    foreach ($vitLabels as $vitKey => $vitLbl) {
        if (!is_null($vitStats[$vitKey] ?? null)) {
            $vitItems[] = ['value' => (int) $vitStats[$vitKey], 'label' => $vitLbl];
        }
    }
    foreach ([1, 2] as $vitI) {
        if (isset($vitStats['custom' . $vitI])) {
            $vitItems[] = ['value' => $vitStats['custom' . $vitI]['value'], 'label' => $vitStats['custom' . $vitI]['title']];
        }
    }

    $vitColors = ['red', 'green', 'orange', 'violet'];
@endphp
@if(count($vitItems))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'اوپاشاپ به روایت عدد', 'چهار سال تلاش برای یک خرید بهتر', 'trend') !!}
        <div class="grid gc4">
          @foreach($vitItems as $vitItem)
            @php $vitNum = (string) $vitItem['value']; @endphp
            <div class="stat">
              @if(ctype_digit($vitNum))
                {{-- قرارداد theme.js → initCounters روی [data-count] --}}
                <div class="num {{ $vitColors[$loop->index % count($vitColors)] }}" data-count="{{ $vitNum }}">۰</div>
              @else
                <div class="num {{ $vitColors[$loop->index % count($vitColors)] }}">{{ vitrin_fa_num($vitNum) }}</div>
              @endif
              <div class="lbl">{{ $vitItem['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
