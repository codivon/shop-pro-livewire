{{-- ============================================================
    VITRIN Theme — B-12 تیزر مقایسه (comparison teaser)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-12) — .postrow با نشان مقایسه روی
              تصویر (violet) + عنوان/خلاصه/نویسنده و متا
    اسلات‌ها: slot1..2 (title/text/link/image) — هر اسلات پرُر یک ردیف
              مقایسه رندر می‌کند؛ بدون تصویر، جعبهٔ تیره با حرف اول عنوان.
    پس‌زمینه: bg_style ملایم/پنل روی ریشهٔ ردیف اعمال می‌شود.
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* کلاس پس‌زمینهٔ ملایم/پنل — روی ریشهٔ postrow */
    $vitBgCls = '';
    if (str_contains($attrs['class'], 'vit-bg-soft')) {
        $vitBgCls = 'vit-bg-soft';
    } elseif (str_contains($attrs['class'], 'vit-bg-panel')) {
        $vitBgCls = 'vit-bg-panel';
    }

    $vitRows = [];
    for ($vitI = 1; $vitI <= 2; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        if ($vitT === '') {
            continue;
        }
        $vitRows[] = [
            'title' => $vitT,
            'text'  => trim((string) $widget->option('slot' . $vitI . '_text', '')),
            'link'  => trim((string) $widget->option('slot' . $vitI . '_link', '')),
            'image' => trim((string) $widget->option('slot' . $vitI . '_image', '')),
        ];
    }
@endphp
@if($vitRows)
    @foreach($vitRows as $vitRow)
      <article class="postrow @if($vitBgCls !== ''){{ $vitBgCls }}@endif" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
        @if($vitRow['image'] !== '')
          <a href="{{ $vitRow['link'] ?: '#' }}" class="pimg">
            <img src="{{ asset($vitRow['image']) }}" alt="{{ $vitRow['title'] }}" loading="lazy" decoding="async">
            <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--violet)">مقایسه</span>
          </a>
        @else
          <div class="pimg grad-dark" style="display:grid;place-items:center">
            <span class="avatar av-64" style="background:rgba(255,255,255,.14)">{{ mb_substr($vitRow['title'], 0, 1) }}</span>
          </div>
        @endif
        <div class="pbody">
          <a href="{{ $vitRow['link'] ?: '#' }}" class="ptitle">{{ $vitRow['title'] }}</a>
          @if($vitRow['text'] !== '')
            <p class="fs11 sub clamp2 fw5">{{ $vitRow['text'] }}</p>
          @endif
        </div>
      </article>
    @endforeach
@endif
