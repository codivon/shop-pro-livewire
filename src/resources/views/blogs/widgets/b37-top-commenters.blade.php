{{-- ============================================================
    VITRIN Theme — B-37 برترین مفسران (sidebar top commenters)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-37) — .swidget + .authorrow
              (avatar + .an نام + .ar تعداد نظر + دکمهٔ .afollow)
    گزینه‌ها: count + bg_style/container/mt (بی‌اثر در سایدبار؛ فقط شمارش)
    داده:     vitrin_widget_top_commenters($widget) — کاربران با comments_count
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitUsers = vitrin_widget_top_commenters($widget);
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitUsers->count())
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 green"><use href="#i-users"/></svg> برترین مفسران</div>
      @foreach($vitUsers as $vitU)
        @php $vitName = trim(($vitU->first_name ?? '') . ' ' . ($vitU->last_name ?? '')); @endphp
        <div class="authorrow">
          <span class="avatar av-32" style="background:{{ vitrin_avatar_color($vitU) }}">{{ mb_substr($vitName, 0, 1) }}</span>
          <div><div class="an">{{ $vitName !== '' ? $vitName : 'کاربر اوپا' }}</div><div class="ar">{{ vitrin_fa_num($vitU->comments_count) }} نظر ثبت‌شده</div></div>
          <button type="button" class="afollow" data-toggle>دنبال</button>
        </div>
      @endforeach
    </div>
@endif
