{{-- ============================================================
    NexusTheme — W-67 پوشش ارسال (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + گرید دو ستونهٔ nx-wcov-grid؛
              ستون متن: سربرگ nx-wsec-head + فهرست پوشش nx-wcov-row
              (آیکون اسپرایت + نشان nx-badge--green) با جداکنندهٔ خطی؛
              ستون CTA: جعبهٔ گرادیانی nx-wcta nx-wcta--green با
              دکمهٔ سفید nx-wcta-btn.
    گزینه‌ها:  head استاندارد + text (توضیح زیر فهرست) + ۴ اسلات آمار ارسال
              (slotN_title عنوان، slotN_text متن نشان، slotN_icon آیکون —
              بدون گزینهٔ لینک در پنل).
    داده:     فقط اسلات‌های پُر؛ آیکون خالی = pin. لینک بنر CTA از
              title_link می‌آید (خالی = # — رفتار قدیمی عیناً).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitText = trim((string) $widget->option('text', ''));
    $vitLink = trim((string) $widget->option('title_link', ''));

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx (helper در helpers.php تغییر نمی‌کند) */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => nexus_slot($widget, $i, 'title', ''),
                'text'  => nexus_slot($widget, $i, 'text', ''),
                'icon'  => nexus_slot($widget, $i, 'icon', 'pin'),
            ];
        }
    }

    $head = nexus_head_data($widget, 'پوشش ارسال اوپا', 'سرعت تحویل در شهرهای بزرگ ایران', 'pin');
@endphp
@if(count($vitSlots) || $vitText !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wcov-grid">
          <div class="nx-wcov-main">
            @if($head)
              <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                  <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'pin') }}"/></svg>
                  <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                  <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
              </div>
            @endif
            @if(count($vitSlots))
              <div class="nx-wcov-list">
                @foreach($vitSlots as $slot)
                  <div class="nx-wcov-row">
                    <span class="nx-wcov-row-t"><svg width="16" height="16"><use href="#i-{{ $vitIco($slot['icon'], 'pin') }}"/></svg> {{ $slot['title'] }}</span>
                    @if($slot['text'] !== '')
                      <span class="nx-badge nx-badge--green">{{ $slot['text'] }}</span>
                    @endif
                  </div>
                @endforeach
              </div>
            @endif
            @if($vitText !== '')
              <p class="nx-wcov-note">{{ $vitText }}</p>
            @endif
          </div>
          <a class="nx-wcta nx-wcta--grad nx-wcta--green" href="{{ $vitLink ?: '#' }}">
            <div class="nx-wcta-body">
              <span class="nx-wcta-ico"><svg width="22" height="22"><use href="#i-truck"/></svg></span>
              <div>
                <div class="nx-wcta-title">سفارش تا ساعت ۱۲، امروز در خانه</div>
                <div class="nx-wcta-sub">در ۹ شهر بزرگ ایران؛ بدون هزینه اضافه</div>
              </div>
            </div>
            <span class="nx-btn nx-btn--sm nx-wcta-btn">شرایط ارسال</span>
          </a>
        </div>
      </div>
    </section>
@endif
