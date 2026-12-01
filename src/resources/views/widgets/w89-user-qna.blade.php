{{-- ============================================================
    VITRIN Theme — W-89 پرسش و پاسخ کاربران
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-89) — wfull حاوی sec-head + col g10 از
              qa-item (q با آیکون help قرمز + a پاسخ) + فرم پرسش fakeform.
    گزینه‌ها:  ۴ اسلات پرسش (slotN_question/slotN_answer) + head استاندارد.
    داده:     فقط اسلات‌های پُر (پرسش معیار نمایش است؛ پاسخ خالی رندر نمی‌شود).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (vitrin_slot_visible($widget, $i, ['question'])) {
            $vitSlots[] = [
                'q' => vitrin_slot($widget, $i, 'question', ''),
                'a' => vitrin_slot($widget, $i, 'answer', ''),
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          {!! vitrin_section_head($widget, 'پرسش و پاسخ کاربران', 'از بقیه خریداران بپرس، تجربه‌محور جواب بگیر', 'chat') !!}
          <div class="col g10">
            @foreach($vitSlots as $slot)
              <div class="qa-item">
                <div class="q"><svg class="ic ic16 red mt4"><use href="#i-help"/></svg> {{ $slot['q'] }}</div>
                @if($slot['a'] !== '')
                  <div class="a">{{ $slot['a'] }}</div>
                @endif
              </div>
            @endforeach
          </div>
          <form class="row g8 mt16" data-fakeform onsubmit="return false;">
            <input class="inp grow" type="text" placeholder="سوال خود را از کاربران اوپا بپرس..." aria-label="پرسش شما">
            <button class="btn btn-red btn-sm shrink0" type="submit">بپرس</button>
          </form>
        </div>
      </div>
    </section>
@endif
