{{-- ============================================================
    VITRIN Theme — W-64 اینفلوئنسرها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-64) — sec-head با data-rail-scope و
              فلش‌ها/دات‌ها + rail pw-4 با کارت‌های card p14 col g10.
    گزینه‌ها:  ۶ اسلات (slotN_title نام، slotN_text کد تخفیف، slotN_link لینک
              صفحه، slotN_image تصویر آواتار) + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ آواتار بدون تصویر = حرف اول نام روی رنگ پالت
              قالب. کد تخفیف روی خط زیر نام می‌نشیند (پاراگراف توضیح قالب
              فیلد داده ندارد و حذف شده است). لینک‌دار → دکمهٔ «دنبال کن»
              به لینک صفحه تبدیل می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'اینفلوئنسرهای اوپا', 'هم‌سفران ما در شبکه‌های اجتماعی', 'users');

    /* پالت رنگ آواتار قالب (مطابق کارت‌های نمونهٔ index.html) */
    $vitPalette = ['#ec4899', '#ff7a1a', '#14b8a6', '#8b5cf6', '#e62e4d', '#0e9f6e'];

    $vitSlots = [];
    for ($i = 1; $i <= 6; $i++) {
        if (vitrin_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => vitrin_slot($widget, $i, 'title', ''),
                'text'  => vitrin_slot($widget, $i, 'text', ''),
                'link'  => vitrin_slot($widget, $i, 'link', ''),
                'image' => trim((string) $widget->option('slot' . $i . '_image', '')),
                'color' => $vitPalette[$i - 1],
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($head)
          <div class="sec-head" data-rail-scope>
            <div class="row g10">
              <span class="sec-ico soft-pink"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                <div class="sec-sub">{{ $head['subtitle'] }}</div>
              </div>
            </div>
            <div class="row g8">
              <div class="dots" data-dots></div>
              <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
              <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
            </div>
          </div>
        @endif
        <div class="rail pw-4" data-rail>
          <div class="rail-track">
            @foreach($vitSlots as $slot)
              <div class="card p14 col g10">
                <div class="row g10">
                  @if($slot['image'] !== '')
                    <span class="avatar av-48" style="overflow:hidden">
                      <img src="{{ vitrin_img($slot['image'], 320, 320) }}" alt="{{ $slot['title'] }}" loading="lazy" decoding="async"
                           style="width:100%;height:100%;object-fit:cover">
                    </span>
                  @else
                    <span class="avatar av-48" style="background:{{ $slot['color'] }}">{{ mb_substr($slot['title'], 0, 1) }}</span>
                  @endif
                  <div>
                    <div class="fs13 fw9">{{ $slot['title'] }}</div>
                    @if($slot['text'] !== '')
                      <div class="fs11 sub fw6 mt4">{{ $slot['text'] }}</div>
                    @endif
                  </div>
                </div>
                @if($slot['link'] !== '')
                  <a class="btn btn-soft-red btn-sm" href="{{ $slot['link'] }}">دنبال کن</a>
                @else
                  <button class="btn btn-soft-red btn-sm" type="button" data-toggle>دنبال کن</button>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
