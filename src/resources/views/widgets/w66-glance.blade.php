{{-- ============================================================
    NexusTheme — W-66 فروشگاه در یک نگاه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید nx-wgrid-4 از کارت‌های .nx-stat قالب (عدد با
              nx-num/data-count + ردیف ستاره‌ها/آیکون + برچسب).
              بدون سربرگ در قالب.
    گزینه‌ها:  ۴ اسلات شاخص (slotN_title عدد، slotN_text برچسب، slotN_link،
              slotN_icon آیکون) + head (در قالب سربرگ ندارد؛ نمایش داده نمی‌شود).
    داده:     فقط اسلات‌های پُر (nexus_slot_visible)؛ اگر آیکون اسلات «star»
              باشد ردیف ۵ ستارهٔ قالب رندر می‌شود، وگرنه همان آیکون. لینک‌دار →
              کل کارت .nx-stat لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitSlots = [];
    for ($i = 1; $i <= 4; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'num'  => nexus_slot($widget, $i, 'title', ''),
                'lbl'  => nexus_slot($widget, $i, 'text', ''),
                'link' => nexus_slot($widget, $i, 'link', ''),
                'icon' => nexus_slot($widget, $i, 'icon', 'star'),
            ];
        }
    }
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wgrid nx-wgrid-4" data-reveal>
          @foreach($vitSlots as $slot)
            @php $vitNum = trim((string) $slot['num']); @endphp
            @if($slot['link'] !== '')
              <a class="nx-stat" href="{{ $slot['link'] }}" style="display:block">
            @else
              <div class="nx-stat">
            @endif
                @if(preg_match('/^\d+$/', $vitNum))
                  {{-- قرارداد main.js → انیمیشن شمارش روی [data-count] --}}
                  <b><span data-count="{{ $vitNum }}">۰</span></b>
                @else
                  <b>{{ nexus_fa_num($vitNum) }}</b>
                @endif
                <div style="display:flex;align-items:center;justify-content:center;gap:2px;margin-top:6px">
                  @if($slot['icon'] === 'star')
                    @for($s = 0; $s < 5; $s++)
                      <svg width="14" height="14" style="fill:var(--amber);color:var(--amber)"><use href="#i-star"/></svg>
                    @endfor
                  @else
                    <svg width="14" height="14" style="fill:var(--amber);color:var(--amber)"><use href="#i-{{ $slot['icon'] }}"/></svg>
                  @endif
                </div>
                @if($slot['lbl'] !== '')
                  <span>{{ $slot['lbl'] }}</span>
                @endif
            @if($slot['link'] !== '')
              </a>
            @else
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </section>
@endif
