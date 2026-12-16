{{-- ============================================================
    NexusTheme — W-61 لیست‌های کادویی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید nx-wgrid-2 با کارت‌های خطی nx-wline (آیکون‌باکس
              nx-wico + عنوان/توضیح + دکمهٔ nx-btn--ghost).
    گزینه‌ها:  اسلات ۱ تا ۳ (slotN_title/text/link)؛ رنگ و آیکون هر اسلات
              به ترتیب ثابت است (gift/مگنتا، user/فیروزه‌ای).
    داده:     فقط اسلات‌های پُر رندر می‌شوند (nexus_slot_visible)؛ اگر
              slotN_link پر باشد دکمه به لینک «ساخت لیست» تبدیل می‌شود.
    فال‌بک:   بدون اسلات پُر → ۲ آیتم نمونهٔ قالب با همان مارک‌آپ.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* رنگ/آیکون هر اسلات — به ترتیب (آیکون‌های اسپرایت نکسو) */
    $vitIcoColors = ['nx-wico--magenta', 'nx-wico--cyan', 'nx-wico--magenta'];
    $vitIcoIcons  = ['gift', 'user', 'gift'];

    $vitSlots = [];
    for ($i = 1; $i <= 3; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => nexus_slot($widget, $i, 'title', ''),
                'text'  => nexus_slot($widget, $i, 'text', ''),
                'link'  => nexus_slot($widget, $i, 'link', ''),
                'color' => $vitIcoColors[$i - 1],
                'icon'  => $vitIcoIcons[$i - 1],
            ];
        }
    }

    /* فال‌بک محتوایی — بدون اسلات پُر، ۲ آیتم نمونهٔ قالب */
    if (count($vitSlots) === 0) {
        $vitSlots = [
            ['title' => 'لیست کادوی عروسی', 'text' => 'مهمان‌ها از لیست شما هدیه بخرند؛ بدون تکرار و بدون معطل شدن', 'link' => '', 'color' => $vitIcoColors[0], 'icon' => $vitIcoIcons[0]],
            ['title' => 'لیست کادوی تولد', 'text' => 'برای دوستان و اعضای خانواده، با بودجه دلخواه شما', 'link' => '', 'color' => $vitIcoColors[1], 'icon' => $vitIcoIcons[1]],
        ];
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wgrid nx-wgrid-2" data-reveal>
          @foreach($vitSlots as $slot)
            <div class="nx-wline">
              <span class="nx-wico {{ $slot['color'] }}"><svg width="20" height="20"><use href="#i-{{ $slot['icon'] }}"/></svg></span>
              <div style="flex:1;min-width:0">
                <div style="font-size:13.5px;font-weight:800;line-height:1.7">{{ $slot['title'] }}</div>
                @if($slot['text'] !== '')
                  <div style="font-size:11.5px;color:var(--text-2);line-height:1.9;margin-top:4px">{{ $slot['text'] }}</div>
                @endif
              </div>
              @if($slot['link'] !== '')
                <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ $slot['link'] }}">ساخت لیست</a>
              @else
                <button class="nx-btn nx-btn--ghost nx-btn--sm" type="button">ساخت لیست</button>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
