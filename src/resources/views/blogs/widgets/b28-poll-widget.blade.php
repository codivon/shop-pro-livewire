{{-- ============================================================
    VITRIN Theme — B-28 نظرسنجی (sidebar poll widget)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-28) — .swidget[data-poll] + .pollrow
              (fill با data-w + متن گزینه + درصد .pct)
    رفتار:    نمایشی (decorative) — بدون بک‌اند رأی‌گیری؛ theme.js (initPolls)
              با اولین کلیک، fill همهٔ گزینه‌ها را تا data-w پر می‌کند.
              چون گزینه‌ها فقط «عنوان» دارند، درصدها به‌طور مساوی تقسیم می‌شوند.
    گزینه‌ها: question + slot1..4_show/title — فقط اسلات‌های پرُر رندر می‌شوند.
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitQuestion = trim((string) $widget->option('question', ''));
    $vitChoices  = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        if ($vitT === '') {
            continue;
        }
        $vitChoices[] = $vitT;
    }

    /* تقسیم مساوی درصد بین گزینه‌ها (نظرسنجی نمایشی است) */
    $vitW = $vitChoices ? max(5, (int) round(100 / count($vitChoices))) : 0;
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitChoices)
    <div class="swidget" data-poll style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 orange"><use href="#i-target"/></svg> نظرسنجی</div>
      @if($vitQuestion !== '')
        <div class="fs13 fw8 mb10">{{ $vitQuestion }}</div>
      @endif
      @foreach($vitChoices as $vitC)
        <button type="button" class="pollrow @if(! $loop->last) mb8 @endif">
            <span class="fill" data-w="{{ $vitW }}"></span><span>{{ $vitC }}</span><span class="pct">{{ vitrin_fa_num($vitW) }}٪</span>
        </button>
      @endforeach
    </div>
@endif
