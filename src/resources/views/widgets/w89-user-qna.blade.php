{{-- ============================================================
    NexusTheme — W-89 پرسش و پاسخ کاربران (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + سربرگ nx-wsec-head + فهرست
              nx-wqa-list از کارت‌های پرسش/پاسخ nx-wqa (پرسش با آیکون
              help + پاسخ با خط جداکنندهٔ نقطه‌چین).
    گزینه‌ها:  ۴ اسلات پرسش (slotN_question/slotN_answer) + head استاندارد.
    داده:     فقط اسلات‌های پُر (پرسش معیار نمایش است؛ پاسخ خالی رندر نمی‌شود).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (nexus_slot_visible($widget, $i, ['question'])) {
            $vitSlots[] = [
                'q' => nexus_slot($widget, $i, 'question', ''),
                'a' => nexus_slot($widget, $i, 'answer', ''),
            ];
        }
    }

    $head = nexus_head_data($widget, 'پرسش و پاسخ کاربران', 'از بقیه خریداران بپرس، تجربه‌محور جواب بگیر', 'chat');
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'chat') }}"/></svg>
              <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wqa-list">
          @foreach($vitSlots as $slot)
            <div class="nx-wqa">
              <div class="nx-wqa-q"><svg width="16" height="16"><use href="#i-help"/></svg><span>{{ $slot['q'] }}</span></div>
              @if($slot['a'] !== '')
                <div class="nx-wqa-a">{{ $slot['a'] }}</div>
              @endif
            </div>
          @endforeach
        </div>
        {{-- فاز ۲۹۲ — فرم «سوال خود را بپرسید» حذف شد (خواستهٔ کاربر):
             ویجت فقط نمایش‌دهندهٔ پرسش و پاسخ‌های تنظیم‌شده از پنل است و
             ورودی فیک بدون اتصال به بک‌اند فقط تجربهٔ کاربری شکسته می‌ساخت. --}}
      </div>
    </section>
@endif
