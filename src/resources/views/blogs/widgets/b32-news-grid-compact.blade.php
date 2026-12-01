{{-- ============================================================
    VITRIN Theme — B-32 اخبار کوتاه (news grid compact)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-32) — sec-head + grid gc2 از
              .newscard (تصویر کوچک + عنوان clamp2 + زمان نسبی)
    گزینهٔ compact: چیدمان فشردهٔ قالب همان حالت پیش‌فرض است (CSS
              اختصاصی دیگری ندارد) — مقدار گزینه فقط شمارش را تعدیل
              نمی‌کند و نمایش یکسان می‌ماند.
    گزینه‌ها: source (فالبک latest)/post_type/count + sec-head
    داده:     vitrin_widget_posts($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitPosts = vitrin_widget_posts($widget);

    /* زمان نسبی فارسی — مطابق قالب (۲ ساعت پیش) */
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
@endphp
@if($vitPosts->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'اخبار کوتاه', 'تازه‌ترین خبرهای بازار تکنولوژی', 'news') !!}
      <div class="grid gc2">
        @foreach($vitPosts as $vitP)
          <a class="newscard" href="{{ vitrin_article_url($vitP) }}">
            <img src="{{ $vitP->image ? asset($vitP->image) : theme_asset('img/blog/news.jpg') }}"
                 alt="{{ $vitP->title }}" loading="lazy" decoding="async">
            <div><div class="nt clamp2">{{ $vitP->title }}</div><div class="nd"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ $vitAgo($vitP->created_at) }}</div></div>
          </a>
        @endforeach
      </div>
    </div>
@endif
