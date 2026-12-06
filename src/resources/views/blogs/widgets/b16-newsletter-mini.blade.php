{{-- ============================================================
    VITRIN Theme — B-16 خبرنامهٔ مجله (sidebar newsletter mini)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-16) — .swidget + فرم data-fakeform
              (ورودی ایمیل + دکمهٔ عضویت) — فرم نمایشی است؛ theme.js
              (initForms) با ثبت، دکمه را به «ثبت شد» تغییر می‌دهد.
    گزینه‌ها: text (متن توضیح)
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitText = trim((string) $widget->option('text', ''));
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
<div class="swidget" style="{{ $vitAttrs['style'] }}">
  <div class="stitle"><svg class="ic ic16 red"><use href="#i-mail"/></svg> خبرنامه مجله</div>
  @if($vitText !== '')
    <div class="fs11 sub mb10">{{ $vitText }}</div>
  @endif
  <form data-fakeform onsubmit="return false;" class="col g8">
    <input class="inp" placeholder="ایمیل شما...">
    <button type="submit" class="btn btn-red btn-sm btn-block">عضویت</button>
  </form>
</div>
