{{-- ============================================================
    NexusTheme — W-84 مرکز خدمات (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید nx-wgrid nx-wgrid-3 از کارت‌های خدمت nx-serv-card
              قالب NEXSU (حباب آیکون رنگی v1..v4 + عنوان/متن + دکمهٔ
              nx-btn--ghost nx-btn--sm).
    گزینه‌ها:  ۴ اسلات خدمت (slotN_title/text/link/icon) — در مارک‌آپ قالب
              سربرگ ندارد و رندر نمی‌شود (عیناً حفظ شده).
    داده:     فقط اسلات‌های پُر؛ آیکون/متن دکمهٔ هر اسلات مطابق ترتیب قالب
              (تعمیر موبایل، گارانتی ال‌سی‌دی، تعویض باتری). slotN_link پر
              باشد دکمه به لینک تبدیل می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    /* آیکون/متن دکمهٔ هر اسلات — مطابق ترتیب مارک‌آپ قالب */
    $vitIcoIcons  = ['wrench', 'smartphone', 'zap', 'card'];
    $vitBtnTexts  = ['ثبت سفارش', 'جزئیات', 'رزرو نوبت', 'جزئیات'];

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => nexus_slot($widget, $i, 'title', ''),
                'text'  => nexus_slot($widget, $i, 'text', ''),
                'link'  => nexus_slot($widget, $i, 'link', ''),
                'icon'  => nexus_slot($widget, $i, 'icon', $vitIcoIcons[$i - 1]),
                'btn'   => $vitBtnTexts[$i - 1],
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wgrid nx-wgrid-3">
          @foreach($vitSlots as $slot)
            <div class="nx-serv-card">
              <i class="v{{ $loop->iteration }}"><svg width="22" height="22"><use href="#i-{{ $vitIco($slot['icon'], 'wrench') }}"/></svg></i>
              <b>{{ $slot['title'] }}</b>
              @if($slot['text'] !== '')
                <p>{{ $slot['text'] }}</p>
              @endif
              @if($slot['link'] !== '')
                <a class="nx-btn nx-btn--ghost nx-btn--sm mt8" href="{{ $slot['link'] }}">{{ $slot['btn'] }}</a>
              @else
                <button class="nx-btn nx-btn--ghost nx-btn--sm mt8" type="button">{{ $slot['btn'] }}</button>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
