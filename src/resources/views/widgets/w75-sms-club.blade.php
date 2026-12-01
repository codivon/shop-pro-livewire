{{-- ============================================================
    VITRIN Theme — W-75 باشگاه پیامکی تخفیف‌ها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-75) — bbox grad-violet با sec-ico سفید
              + btitle/bsub + فرم عضویت پیامکی (fakeform قالب: input tel +
              دکمهٔ btn-white).
    گزینه‌ها:  title/subtitle/icon/text — متن توضیح روی bsub می‌نشیند
              (فالبک: subtitle، بعد متن قالب). پس‌زمینهٔ بخش از bg_style.
    داده:     option-driven؛ فرم فقط نمایشی است (data-fakeform قالب).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', '')) ?: 'باشگاه پیامکی تخفیف‌ها';
    $vitIcon  = trim((string) $widget->option('icon', '')) ?: 'bell';
    $vitText  = trim((string) $widget->option('text', ''));
    $vitSub   = $vitText !== ''
        ? $vitText
        : (trim((string) $widget->option('subtitle', '')) ?: 'اول از همه باخبر شو؛ حداکثر دو پیامک در ماه');
@endphp
@if($vitTitle !== '' || $vitText !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="bbox grad-violet">
          <div class="row g14 wrap-f" style="position:relative;z-index:2">
            <span class="sec-ico" style="background:rgba(255,255,255,.2);color:#fff"><svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg></span>
            <div class="grow" style="min-width:220px">
              <div class="btitle">{{ $vitTitle }}</div>
              <div class="bsub">{{ $vitSub }}</div>
            </div>
            <form class="row g8" data-fakeform onsubmit="return false;">
              <input class="inp" type="tel" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" aria-label="شماره موبایل"
                     style="width:220px;background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.25);color:#fff">
              <button class="btn btn-white btn-sm" type="submit">عضویت</button>
            </form>
          </div>
        </div>
      </div>
    </section>
@endif
