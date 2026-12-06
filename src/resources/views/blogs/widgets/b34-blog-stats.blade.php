{{-- ============================================================
    VITRIN Theme — B-34 آمار مجله (blog stats)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-34) — grid gc4 از .stat
              (عدد .num با رنگ‌های red/violet/green/orange + برچسب .lbl)
    شمارنده:  data-count برای انیمیشن شمارش theme.js (initCounters) +
              ارقام فارسی در متن
    گزینه‌ها: stat_posts/stat_authors/stat_views/stat_comments — فقط
              شمارنده‌های روشن رندر می‌شوند.
    داده:     vitrin_widget_blog_stats($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $vitStats = vitrin_widget_blog_stats($widget);

    /* نگاشت آمار → برچسب فارسی + رنگ قالب */
    $vitMap = [
        'posts'    => ['label' => 'مقاله',   'cls' => 'red'],
        'authors'  => ['label' => 'نویسنده', 'cls' => 'violet'],
        'views'    => ['label' => 'بازدید',   'cls' => 'green'],
        'comments' => ['label' => 'دیدگاه',  'cls' => 'orange'],
    ];
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitStats && array_filter($vitStats, fn ($vitV) => $vitV !== null))
    <div class="grid gc4" style="{{ $vitAttrs['style'] }}">
      @foreach($vitMap as $vitKey => $vitItem)
        @if(($vitStats[$vitKey] ?? null) !== null)
          <div class="stat">
            {{-- بازدید فشرده نمایش داده می‌شود (۲٫۴M) و data-count ندارد
                 تا شمارندهٔ theme.js آن را با عدد کامل بازنویسی نکند --}}
            @if($vitKey === 'views')
              <div class="num {{ $vitItem['cls'] }}">{{ vitrin_views_fmt($vitStats[$vitKey]) }}</div>
            @else
              <div class="num {{ $vitItem['cls'] }}" data-count="{{ (int) $vitStats[$vitKey] }}">{{ vitrin_fa_num(number_format((int) $vitStats[$vitKey])) }}</div>
            @endif
            <div class="lbl">{{ $vitItem['label'] }}</div>
          </div>
        @endif
      @endforeach
    </div>
@endif
