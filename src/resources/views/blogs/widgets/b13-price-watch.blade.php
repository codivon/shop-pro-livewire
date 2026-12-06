{{-- ============================================================
    VITRIN Theme — B-13 شاخص قیمت بازار (sidebar price watch)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-13) — .swidget + .priceidx
              (عنوان + قیمت .p-cur + تغییر .chg up/down)
    جهت تغییر: اگر متن تغییر «+» داشته باشد up، «−/-» داشته باشد down،
              در غیر این صورت خنثی (همان استایل ثابتِ قالب).
    گزینه‌ها: slot1..4_show/title/price/change — فقط اسلات‌های پرُر رندر می‌شوند.
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitSlots = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        $vitP = trim((string) $widget->option('slot' . $vitI . '_price', ''));
        if ($vitT === '' && $vitP === '') {
            continue;
        }
        $vitC  = trim((string) $widget->option('slot' . $vitI . '_change', ''));
        $vitD  = 'flat';
        if ($vitC !== '') {
            if (str_contains($vitC, '+')) {
                $vitD = 'up';
            } elseif (str_contains($vitC, '−') || str_contains($vitC, '-')) {
                $vitD = 'down';
            }
        }
        $vitSlots[] = ['title' => $vitT, 'price' => $vitP, 'change' => $vitC, 'dir' => $vitD];
    }
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitSlots)
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 gold"><use href="#i-coins"/></svg> شاخص قیمت بازار</div>
      @foreach($vitSlots as $vitS)
        <div class="priceidx">
          <span class="fs12 fw7">{{ $vitS['title'] }}</span>
          <span class="p-cur">{{ vitrin_fa_num($vitS['price']) }}</span>
          @if($vitS['change'] !== '')
            @if($vitS['dir'] === 'flat')
              <span class="chg" style="background:var(--soft);color:var(--sub)">{{ $vitS['change'] }}</span>
            @else
              <span class="chg {{ $vitS['dir'] }}">{{ vitrin_fa_num($vitS['change']) }}</span>
            @endif
          @endif
        </div>
      @endforeach
    </div>
@endif
