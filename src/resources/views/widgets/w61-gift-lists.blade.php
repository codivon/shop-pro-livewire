{{-- ============================================================
    VITRIN Theme — W-61 لیست‌های کادویی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-61) — grid gc2 از .iconline قالب
              (ico رنگی + t1/t2 + دکمهٔ btn-ghost).
    گزینه‌ها:  اسلات ۱ تا ۳ (slotN_title/text/link)؛ رنگ و آیکون هر اسلات
              مطابق ترتیب قالب (gift صورتی، users سبزآبی) ثابت است.
    داده:     فقط اسلات‌های پُر رندر می‌شوند (vitrin_slot_visible)؛ اگر
              slotN_link پر باشد دکمه به لینک «ساخت لیست» تبدیل می‌شود.
    فال‌بک:   بدون اسلات پُر → ۲ آیتم نمونهٔ قالب (W-61) با همان مارک‌آپ.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* رنگ/آیکون هر اسلات — مطابق ترتیب مارک‌آپ قالب */
    $vitIcoColors = ['soft-pink', 'soft-teal', 'soft-pink'];
    $vitIcoIcons  = ['gift', 'users', 'gift'];

    $vitSlots = [];
    for ($i = 1; $i <= 3; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => vitrin_slot($widget, $i, 'title', ''),
                'text'  => vitrin_slot($widget, $i, 'text', ''),
                'link'  => vitrin_slot($widget, $i, 'link', ''),
                'color' => $vitIcoColors[$i - 1],
                'icon'  => $vitIcoIcons[$i - 1],
            ];
        }
    }

    /* فال‌بک محتوایی — بدون اسلات پُر، ۲ آیتم نمونهٔ قالب (W-61) */
    if (count($vitSlots) === 0) {
        $vitSlots = [
            ['title' => 'لیست کادوی عروسی', 'text' => 'مهمان‌ها از لیست شما هدیه بخرند؛ بدون تکرار و بدون معطل شدن', 'link' => '', 'color' => $vitIcoColors[0], 'icon' => $vitIcoIcons[0]],
            ['title' => 'لیست کادوی تولد', 'text' => 'برای دوستان و اعضای خانواده، با بودجه دلخواه شما', 'link' => '', 'color' => $vitIcoColors[1], 'icon' => $vitIcoIcons[1]],
        ];
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="grid gc2">
          @foreach($vitSlots as $slot)
            <div class="iconline">
              <span class="ico {{ $slot['color'] }}"><svg class="ic ic20"><use href="#i-{{ $slot['icon'] }}"/></svg></span>
              <div class="grow">
                <div class="t1">{{ $slot['title'] }}</div>
                @if($slot['text'] !== '')
                  <div class="t2">{{ $slot['text'] }}</div>
                @endif
              </div>
              @if($slot['link'] !== '')
                <a class="btn btn-ghost btn-sm" href="{{ $slot['link'] }}">ساخت لیست</a>
              @else
                <button class="btn btn-ghost btn-sm" type="button">ساخت لیست</button>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
