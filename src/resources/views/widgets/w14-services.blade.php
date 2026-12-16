{{-- ============================================================
    NexusTheme — W-14 خدمات فروشگاه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  دو حالت طبق گزینهٔ slot_style:
              card → گرید از nx-serv-card قالب NEXSU (آیکون v1..v4)
              row  → گرید از nx-inline-service (آیکون + عنوان/توضیح)
    گزینه‌ها:  slot_style + slot1..4 (show/title/text/link/icon) — فقط
              اسلات‌های پرشده (nexus_slot_visible روی title) رندر می‌شوند.
    داده:     nexus_slot / nexus_slot_visible ($widget)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitRowStyle = $widget->option('slot_style', 'row') === 'row';

    $vitSlots = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        if (!nexus_slot_visible($widget, $vitI, ['title'])) {
            continue;
        }
        $vitSlots[] = [
            'title' => (string) nexus_slot($widget, $vitI, 'title', ''),
            'text'  => (string) nexus_slot($widget, $vitI, 'text', ''),
            'link'  => (string) nexus_slot($widget, $vitI, 'link', ''),
            'icon'  => (string) nexus_slot($widget, $vitI, 'icon', 'star'),
        ];
    }

    /* چرخهٔ رنگ آیکون‌ها (نگاشت پالت قدیمی به توکن‌های NEXSU) */
    $vitIconClasses = ['v1', 'v2', 'v3', 'v4']; /* برای nx-serv-card */
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($vitRowStyle)
          <div class="nx-servgrid">
            @foreach($vitSlots as $vitSlot)
              @if($vitSlot['link'] !== '')<a class="nx-inline-service" href="{{ $vitSlot['link'] }}">@else<div class="nx-inline-service">@endif
                <span class="nx-sico" data-hue="{{ ($loop->index % 5) }}"><svg width="20" height="20"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></span>
                <div>
                  <b>{{ $vitSlot['title'] }}</b>
                  @if($vitSlot['text'] !== '')
                    <span class="nx-sdesc">{{ $vitSlot['text'] }}</span>
                  @endif
                </div>
              @if($vitSlot['link'] !== '')</a>@else</div>@endif
            @endforeach
          </div>
        @else
          <div class="nx-servgrid">
            @foreach($vitSlots as $vitSlot)
              @if($vitSlot['link'] !== '')<a class="nx-serv-card" href="{{ $vitSlot['link'] }}">@else<div class="nx-serv-card">@endif
                <i class="{{ $vitIconClasses[$loop->index % count($vitIconClasses)] }}"><svg width="24" height="24"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></i>
                <b>{{ $vitSlot['title'] }}</b>
                @if($vitSlot['text'] !== '')
                  <p>{{ $vitSlot['text'] }}</p>
                @endif
              @if($vitSlot['link'] !== '')</a>@else</div>@endif
            @endforeach
          </div>
        @endif
      </div>
    </section>
@endif
