{{-- ============================================================
    NexusTheme — W-85 خدمات اپراتوری (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + سربرگ nx-wsec-head + گرید
              nx-wgrid nx-wgrid-4 از کارت‌های خدمت nx-serv-card
              (حباب آیکون v1..v4 + عنوان/متن + چیپ اقدام nx-chip).
    گزینه‌ها:  ۴ اسلات اپراتور (slotN_title نام، slotN_text خدمات، slotN_link،
              slotN_image لوگو) + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ آیکون/متن chip هر اسلات مطابق ترتیب قالب
              (سیمکارت، اینترنت، شارژ، قبض). تصویر اسلات جای آیکون در حباب
              می‌نشیند؛ slotN_link پر باشد chip لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    /* آیکون/متن chip هر اسلات — مطابق ترتیب مارک‌آپ قالب */
    $vitIcoIcons  = ['smartphone', 'globe', 'phone', 'card'];
    $vitChipTexts = ['خرید', 'خرید', 'خرید', 'پرداخت'];

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => nexus_slot($widget, $i, 'title', ''),
                'text'  => nexus_slot($widget, $i, 'text', ''),
                'link'  => nexus_slot($widget, $i, 'link', ''),
                'image' => trim((string) $widget->option('slot' . $i . '_image', '')),
                'icon'  => $vitIcoIcons[$i - 1],
                'chip'  => $vitChipTexts[$i - 1],
            ];
        }
    }

    $head = nexus_head_data($widget, 'خدمات اپراتوری اوپا', 'سیمکارت، اینترنت و شارژ؛ همه از یک جا', 'phone');
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'phone') }}"/></svg>
              <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-4">
          @foreach($vitSlots as $slot)
            <div class="nx-serv-card">
              @if($slot['image'] !== '')
                <i class="v{{ $loop->iteration }}" style="overflow:hidden">
                  <img src="{{ nexus_img($slot['image'], 320, 320) }}" alt="{{ $slot['title'] }}" loading="lazy" decoding="async"
                       style="width:26px;height:26px;object-fit:contain">
                </i>
              @else
                <i class="v{{ $loop->iteration }}"><svg width="22" height="22"><use href="#i-{{ $vitIco($slot['icon'], 'phone') }}"/></svg></i>
              @endif
              <b>{{ $slot['title'] }}</b>
              @if($slot['text'] !== '')
                <p>{{ $slot['text'] }}</p>
              @endif
              @if($slot['link'] !== '')
                <a class="nx-chip mt8" href="{{ $slot['link'] }}">{{ $slot['chip'] }}</a>
              @else
                <span class="nx-chip mt8">{{ $slot['chip'] }}</span>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
