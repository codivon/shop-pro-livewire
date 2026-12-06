{{-- ============================================================
    VITRIN Theme — B-17 پربحث‌ترین‌ها (sidebar most commented)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-17) — .swidget + .trendrow
              (بدون شمارهٔ رتبه؛ متای .tm = تعداد نظر + زمان نسبی)
    گزینه‌ها: source (فالبک mostcommented)/post_type/count + show_views
    داده:     vitrin_widget_posts($widget) — با withCount نظرات تأییدشده
    زمان:     محاسبهٔ نسبی فارسی (لحظه‌ای پیش / ساعت پیش / دیروز / روز پیش)
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitPosts     = vitrin_widget_posts($widget);
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';

    /* زمان نسبی فارسی — مطابق قالب (دیروز / ۲ روز پیش / ...) */
    $vitAgo = function ($vitDt) {
        $vitMins = (int) abs(now()->diffInMinutes($vitDt));
        if ($vitMins < 60) {
            return $vitMins < 5 ? 'لحظه‌ای پیش' : vitrin_fa_num($vitMins) . ' دقیقه پیش';
        }
        $vitHours = (int) floor($vitMins / 60);
        if ($vitHours < 24) {
            return vitrin_fa_num($vitHours) . ' ساعت پیش';
        }
        $vitDays = (int) floor($vitHours / 24);
        if ($vitDays === 1) {
            return 'دیروز';
        }
        if ($vitDays < 30) {
            return vitrin_fa_num($vitDays) . ' روز پیش';
        }
        return jdate($vitDt)->format('d F Y');
    };
    /* فاز ۲۵۶ — فاصلهٔ اضافی بالا/پایین (px) روی عنصر بیرونی */
    $vitMt = (int) $widget->option('mt', 0);
    $vitMb = (int) $widget->option('mb', 0);
    $vitSpacing = ($vitMt > 0 || $vitMb > 0) ? 'margin-top:' . $vitMt . 'px;margin-bottom:' . $vitMb . 'px' : '';
@endphp
@if($vitPosts->count())
    <div class="swidget" @if($vitSpacing !== '') style="{{ $vitSpacing }}" @endif>
      <div class="stitle"><svg class="ic ic16 teal"><use href="#i-chat"/></svg> پربحث‌ترین‌ها</div>
      @foreach($vitPosts as $vitP)
        <a class="trendrow" href="{{ vitrin_article_url($vitP) }}">
          <span><span class="tt">{{ $vitP->title }}</span>
          <span class="tm">
            <span class="m"><svg class="ic ic12"><use href="#i-chat"/></svg> {{ vitrin_fa_num((int) ($vitP->accepted_comments_count ?? 0)) }} نظر</span>
            <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ $vitAgo($vitP->created_at) }}</span>
            @if($vitShowViews)<span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($vitP->view) }}</span> @endif
          </span></span>
        </a>
      @endforeach
    </div>
@endif
