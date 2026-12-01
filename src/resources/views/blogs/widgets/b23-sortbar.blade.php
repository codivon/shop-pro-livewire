{{-- ============================================================
    VITRIN Theme — B-23 نوار مرتب‌سازی (sortbar)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-23) — .sortbar (برچسب مرتب‌سازی +
              دکمه‌های .sopt + .viewtoggle نمایشی + شمارش کل)
    لینک‌ها:  همان URL فعلی با ?sort=... (حفظ ?cat) — مقادیر هم‌سو با
              vitrin_widget_posts_paginated: latest/most_viewed/most_popular/
              most_commented/editor_pick. با تغییر sort صفحه (page) ریست می‌شود.
    فعال:     request('sort') — پیش‌فرض latest.
    شمارش:    کل مقالات منتشرشده با احترام به فیلتر ?cat فعلی.
    گزینه‌ها: total_label/show_viewtoggle (+ bg_style/container/mt روی ریشه)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTotalLabel = trim((string) ($widget->option('total_label', 'مقاله') ?: 'مقاله'));
    $vitViewToggle = $widget->option('show_viewtoggle', 'yes') === 'yes';

    /* گزینه‌های مرتب‌سازی — برچسب فارسی + مقدار ?sort */
    $vitSorts = [
        'latest'         => 'جدیدترین',
        'most_viewed'    => 'پربازدید',
        'most_popular'   => 'محبوب‌ترین',
        'most_commented' => 'پرنظرترین',
        'editor_pick'    => 'انتخاب سردبیر',
    ];

    $vitActiveSort = (string) (request('sort', 'latest') ?: 'latest');

    /* ساخت URL با حفظ ?cat و ریست صفحه */
    $vitBase = route('front.blog.index');
    $vitSortUrl = function ($vitS) use ($vitBase) {
        $vitQ = [];
        if (request()->filled('cat')) {
            $vitQ['cat'] = (string) request('cat');
        }
        if ($vitS !== '' && $vitS !== 'latest') {
            $vitQ['sort'] = $vitS;
        }
        return $vitBase . ($vitQ ? '?' . http_build_query($vitQ) : '');
    };

    /* شمارش کل با احترام به فیلتر دستهٔ فعلی */
    $vitCountQ = \App\Models\Post::query()->published();
    if (request()->filled('cat')) {
        $vitCat = \App\Models\Category::where('slug', request('cat'))->first();
        if ($vitCat) {
            $vitCountQ->whereHas('categories', fn ($vitQ2) => $vitQ2->where('categories.id', $vitCat->id));
        }
    }
    $vitTotal = $vitCountQ->count();
@endphp
@php
    /* کلاس/استایل پس‌زمینه روی ریشهٔ .sortbar (بدون کلاس‌های sec) */
    $vitCls = trim(str_replace(['sec', 'reveal'], '', $attrs['class']));
@endphp
<div class="sortbar @if($vitCls !== ''){{ $vitCls }}@endif" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
  <span class="sl">مرتب‌سازی:</span>
  @foreach($vitSorts as $vitKey => $vitLabel)
    {{-- دکمه‌های قالب button هستند (استایل .sortbar button.sopt) —
         ناوبری با onclick تا هم استایل قالب حفظ شود هم لینک کار کند --}}
    <button type="button" class="sopt @if($vitActiveSort === $vitKey) on @endif"
            onclick="window.location.href={{ json_encode($vitSortUrl($vitKey)) }}">{{ $vitLabel }}</button>
  @endforeach
  @if($vitViewToggle)
    <div class="viewtoggle ms-auto">
      <button type="button" class="on" aria-label="نمایش شبکه‌ای"><svg class="ic ic16"><use href="#i-grid"/></svg></button>
      <button type="button" aria-label="نمایش لیستی"><svg class="ic ic16"><use href="#i-list"/></svg></button>
    </div>
  @endif
  <span class="fs11 sub fw7">{{ vitrin_fa_num($vitTotal) }} {{ $vitTotalLabel }}</span>
</div>
