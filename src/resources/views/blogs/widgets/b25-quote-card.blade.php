{{-- ============================================================
    VITRIN Theme — B-25 کارت نقل‌قول (sidebar quote card)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-25) — .swidget (پدینگ کم) >
              .quotecard (qmark + qtxt + qwho/avatar/qn)
    گزینه‌ها: quote/author — بدون دادهٔ متن نمایش داده نمی‌شود.
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitQuote  = trim((string) $widget->option('quote', ''));
    $vitAuthor = trim((string) $widget->option('author', ''));
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitQuote !== '')
    <div class="swidget" style="{{ $vitAttrs['style'] }};padding:10px">
      <div class="quotecard">
        <svg class="ic ic28 qmark gold"><use href="#i-quote"/></svg>
        <div class="qtxt">{{ $vitQuote }}</div>
        @if($vitAuthor !== '')
          <div class="qwho">
            <span class="avatar av-32" style="background:{{ vitrin_avatar_color((object) ['id' => $widget->id]) }}">{{ mb_substr($vitAuthor, 0, 1) }}</span>
            <div><div class="qn">{{ $vitAuthor }}</div></div>
          </div>
        @endif
      </div>
    </div>
@endif
