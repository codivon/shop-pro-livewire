{{-- ============================================================
    NexusTheme — W-75 باشگاه پیامکی تخفیف‌ها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  جعبهٔ CTA گرادیانی nx-wcta nx-wcta--violet با حباب آیکون
              nx-wcta-ico + عنوان/زیرعنوان + فرم عضویت پیامکی
              (nx-input + دکمهٔ سفید nx-wcta-btn).
    گزینه‌ها:  title/subtitle/icon/text — متن توضیح روی زیرعنوان می‌نشیند
              (فالبک: subtitle، بعد متن پیش‌فرض). پس‌زمینهٔ بخش از bg_style.
    داده:     option-driven؛ فرم فقط نمایشی است (data-fakeform عیناً حفظ).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitTitle = trim((string) $widget->option('title', '')) ?: 'باشگاه پیامکی تخفیف‌ها';
    $vitIcon  = trim((string) $widget->option('icon', '')) ?: 'bell';
    $vitText  = trim((string) $widget->option('text', ''));
    $vitSub   = $vitText !== ''
        ? $vitText
        : (trim((string) $widget->option('subtitle', '')) ?: 'اول از همه باخبر شو؛ حداکثر دو پیامک در ماه');
@endphp
@if($vitTitle !== '' || $vitText !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wcta nx-wcta--grad nx-wcta--violet">
          <div class="nx-wcta-body">
            <span class="nx-wcta-ico"><svg width="21" height="21"><use href="#i-{{ $vitIco($vitIcon, 'bell') }}"/></svg></span>
            <div>
              <div class="nx-wcta-title">{{ $vitTitle }}</div>
              <div class="nx-wcta-sub">{{ $vitSub }}</div>
            </div>
          </div>
          <form class="nx-wcta-form" data-fakeform onsubmit="return false;">
            <input class="nx-input nx-wcta-input" type="tel" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" aria-label="شماره موبایل">
            <button class="nx-btn nx-btn--sm nx-wcta-btn" type="submit">عضویت</button>
          </form>
        </div>
      </div>
    </section>
@endif
