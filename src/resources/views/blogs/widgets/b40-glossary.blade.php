{{-- ============================================================
    VITRIN Theme — B-40 واژه‌نامه (sidebar glossary)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-40) — .swidget + ردیف‌های واژه
              (mb10 روی همهٔ ردیف‌ها به‌جز آخرین — مطابق قالب)
    گزینه‌ها: slot1..6_show/title/text — فقط اسلات‌های پرُر رندر می‌شوند.
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitTerms = [];
    for ($vitI = 1; $vitI <= 6; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        $vitX = trim((string) $widget->option('slot' . $vitI . '_text', ''));
        if ($vitT === '' && $vitX === '') {
            continue;
        }
        $vitTerms[] = ['title' => $vitT, 'text' => $vitX];
    }
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitTerms)
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 red"><use href="#i-book"/></svg> واژه‌نامه</div>
      @foreach($vitTerms as $vitTerm)
        <div @if(! $loop->last) class="mb10" @endif>
          @if($vitTerm['title'] !== '')<div class="fs12 fw8 red">{{ $vitTerm['title'] }}</div>@endif
          @if($vitTerm['text'] !== '')<div class="fs11 sub">{{ $vitTerm['text'] }}</div>@endif
        </div>
      @endforeach
    </div>
@endif
