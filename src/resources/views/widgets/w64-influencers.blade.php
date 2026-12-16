{{-- ============================================================
    NexusTheme — W-64 اینفلوئنسرها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + فلش‌های nx-rail-nav + ریل
              nx-rail با کارت‌های nx-card (آواتار nx-wav + نام +
              کد تخفیف + دکمهٔ دنبال‌کردن).
    گزینه‌ها:  ۶ اسلات (slotN_title نام، slotN_text کد تخفیف، slotN_link لینک
              صفحه، slotN_image تصویر آواتار) + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ آواتار بدون تصویر = حرف اول نام روی رنگ
              چرخشی nx-wav. کد تخفیف روی خط زیر نام می‌نشیند (پاراگراف
              توضیح قالب فیلد داده ندارد و حذف شده است). لینک‌دار → دکمهٔ
              «دنبال کن» به لینک صفحه تبدیل می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'اینفلوئنسرها', 'هم‌سفران ما در شبکه‌های اجتماعی', 'user');

    $vitSlots = [];
    for ($i = 1; $i <= 6; $i++) {
        if (nexus_slot_visible($widget, $i, ['title'])) {
            $vitSlots[] = [
                'title' => nexus_slot($widget, $i, 'title', ''),
                'text'  => nexus_slot($widget, $i, 'text', ''),
                'link'  => nexus_slot($widget, $i, 'link', ''),
                'image' => trim((string) $widget->option('slot' . $i . '_image', '')),
                'wave'  => 'nx-wav--' . (($i % 5) + 1),
            ];
        }
    }

    $nxRailId = 'nx-rail-w' . ($widget->id ?? uniqid('w'));
@endphp
@if(count($vitSlots))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head" data-reveal>
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                @endif
              </div>
            </div>
            <div class="nx-rail-nav">
              <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
              <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
            </div>
          </div>
        @endif
        <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
          @foreach($vitSlots as $slot)
            <div class="nx-card nx-card-pad nx-winf" style="display:flex;flex-direction:column;gap:10px">
              <div class="flex aic" style="gap:10px">
                @if($slot['image'] !== '')
                  <span class="nx-wav {{ $slot['wave'] }}">
                    <img src="{{ nexus_img($slot['image'], 320, 320) }}" alt="{{ $slot['title'] }}" loading="lazy" decoding="async">
                  </span>
                @else
                  <span class="nx-wav {{ $slot['wave'] }}">{{ mb_substr($slot['title'], 0, 1) }}</span>
                @endif
                <div style="min-width:0">
                  <div style="font-size:13px;font-weight:800;line-height:1.6">{{ $slot['title'] }}</div>
                  @if($slot['text'] !== '')
                    <div style="font-size:11px;color:var(--muted);font-weight:600;margin-top:4px">{{ $slot['text'] }}</div>
                  @endif
                </div>
              </div>
              @if($slot['link'] !== '')
                <a class="nx-btn nx-btn--danger nx-btn--sm" href="{{ $slot['link'] }}">دنبال کن</a>
              @else
                <button class="nx-btn nx-btn--danger nx-btn--sm" type="button" data-toggle>دنبال کن</button>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
