{{-- ============================================================
    VITRIN Theme — B-42 پیش‌نمایش دیدگاه‌ها (sidebar comments preview)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-42) — .swidget + ردیف‌های row-s g8
              (avatar + نام + زمان نسبی + متن دو خطی clamp2)
    منبع:     گزینهٔ source:
                articles (پیش‌فرض) → دیدگاه‌های تأییدشدهٔ مقالات (commentable_type
                = App\Models\Post، بدون پاسخ‌ها) با کش ۵ دقیقه‌ای؛
                products → vitrin_widget_comments($widget) (دیدگاه‌های کالا).
    فیلدها:   Comment: body/name (مهمان) + رابطهٔ user (first_name/last_name)
    گزینه‌ها: count/source
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitCount  = max(1, (int) $widget->option('count', 3) ?: 3);
    $vitSource = (string) $widget->option('source', 'articles');

    if ($vitSource === 'products') {
        $vitComments = vitrin_widget_comments($widget);
    } else {
        /* دیدگاه‌های مقالات — پرس‌وجوی سبک با کش ابزارک */
        $vitComments = vitrin_widget_remember($widget, 'postcomments.' . $vitCount, function () use ($vitCount) {
            return \App\Models\Comment::query()
                ->with(['user:id,first_name,last_name', 'commentable:id,title,slug'])
                ->accepted()
                ->where('comment_id', null)
                ->where('commentable_type', \App\Models\Post::class)
                ->latest()
                ->take($vitCount)
                ->get();
        });
    }

    /* زمان نسبی فارسی — مطابق قالب (۲ ساعت پیش / دیروز) */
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
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitComments->count())
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 green"><use href="#i-chat"/></svg> آخرین نظرات</div>
      @foreach($vitComments as $vitC)
        @php
            $vitU   = $vitC->user;
            $vitName = $vitU ? trim(($vitU->first_name ?? '') . ' ' . ($vitU->last_name ?? '')) : trim((string) $vitC->name);
            if ($vitName === '') { $vitName = 'کاربر مهمان'; }
        @endphp
        <div class="row-s g8 @if(! $loop->first) mt10 @endif">
          <span class="avatar av-32 shrink0" style="background:{{ vitrin_avatar_color($vitC) }}">{{ mb_substr($vitName, 0, 1) }}</span>
          <div>
            <div class="fs12 fw8">{{ $vitName }} <span class="fs10 sub fw6">· {{ $vitAgo($vitC->created_at) }}</span></div>
            <div class="fs11 sub clamp2 fw5 mt4">{{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $vitC->body)), 140) }}</div>
          </div>
        </div>
      @endforeach
    </div>
@endif
