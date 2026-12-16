{{-- ============================================================
    NexusTheme — W-47 شاخص قیمت امروز (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + پنل nx-card با ردیف‌های
              nx-wpidx (عنوان + قیمت فعلی با nx-num + تغییر
              nx-wchg up/down یا نشان nx-badge--line «ثابت»).
    گزینه‌ها: ۴ اسلات slotN_show/title/price/text — text معیار جهت تغییر است:
              «+» → chg up، «−/-» → chg down، خالی → نشان «ثابت».
              اسلات بدون عنوان/قیمت رندر نمی‌شود؛ بدون اسلات فعال، کل ویجت رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'شاخص قیمت امروز', 'به‌روزرسانی هر ساعت از سراسر بازار', 'trend');

    /* اسلات‌های فعال */
    $vitRows = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) nexus_slot($widget, $vitI, 'title', ''));
        $vitPrice = trim((string) nexus_slot($widget, $vitI, 'price', ''));
        if ($vitTitle === '' || $vitPrice === '') {
            continue;
        }
        $vitText = trim((string) nexus_slot($widget, $vitI, 'text', ''));
        $vitRows[] = [
            'title'    => $vitTitle,
            'price'    => $vitPrice,
            'text'     => $vitText,
            'dir'      => str_contains($vitText, '+') ? 'up' : (str_contains($vitText, '−') || str_contains($vitText, '-') ? 'down' : 'flat'),
        ];
    }
@endphp
@if(count($vitRows))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div style="max-width:760px">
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
              @if(trim((string) $head['link']) !== '')
                <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
              @endif
            </div>
          @endif
          <div class="nx-card nx-card-pad" style="padding-block:8px" data-reveal>
            @foreach($vitRows as $vitRow)
              <div class="nx-wpidx">
                <span style="font-size:12.5px;font-weight:700">{{ $vitRow['title'] }}</span>
                <div class="flex aic" style="gap:8px">
                  <span class="nx-num" style="font-size:14px;font-weight:700;color:var(--volt)">{{ nexus_fa_num($vitRow['price']) }} تومان</span>
                  @if($vitRow['dir'] === 'flat')
                    <span class="nx-badge nx-badge--line">ثابت</span>
                  @else
                    <span class="nx-wchg nx-wchg--{{ $vitRow['dir'] }}"><svg width="12" height="12"><use href="#i-arrowup"/></svg> {{ nexus_fa_num($vitRow['text']) }}</span>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
