{{-- ============================================================
    NexusTheme — W-48 نوار کدهای تخفیف (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید nx-wgrid-2 با کارت‌های nx-wcoupon (آیکون‌باکس
              nx-wico + عنوان/کد + دکمهٔ کپی nx-btn). مارک‌آپ قالب
              سربرگ ندارد.
    گزینه‌ها: ۴ اسلات slotN_show/code/text/link — text عنوان کد تخفیف،
              code چیپ کد، link لینک عنوان. اسلات بدون code/text رندر نمی‌شود.
    دکمهٔ کپی: کپی واقعی کد با clipboard مرورگر (js-copy-code) — قرارداد
              آماده‌ای برای کپی ندارد؛ اسکریپت کوچک همین ویو (عیناً حفظ شده).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* آیکون/رنگ هر کد به ترتیب (آیکون‌های اسپرایت نکسو) */
    $vitIcons = [
        ['i-gift',   'nx-wico--magenta'],
        ['i-truck',  'nx-wico--amber'],
        ['i-tag',    'nx-wico--cyan'],
        ['i-trophy', 'nx-wico--violet'],
    ];

    /* اسلات‌های فعال */
    $vitCoupons = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitCode = trim((string) nexus_slot($widget, $vitI, 'code', ''));
        $vitText = trim((string) nexus_slot($widget, $vitI, 'text', ''));
        if ($vitCode === '' && $vitText === '') {
            continue;
        }
        $vitCoupons[] = [
            'code' => $vitCode,
            'text' => $vitText,
            'link' => trim((string) nexus_slot($widget, $vitI, 'link', '')),
        ];
    }
@endphp
@if(count($vitCoupons))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wgrid nx-wgrid-2" data-reveal>
          @foreach($vitCoupons as $vitIndex => $vitCoupon)
            @php $vitIco = $vitIcons[$vitIndex % count($vitIcons)]; @endphp
            <div class="nx-wcoupon">
              <span class="nx-wico {{ $vitIco[1] }}"><svg width="20" height="20"><use href="#{{ $vitIco[0] }}"/></svg></span>
              <div style="flex:1;min-width:0">
                @if($vitCoupon['text'] !== '')
                  @if($vitCoupon['link'] !== '')
                    <a style="font-size:13px;font-weight:800;line-height:1.7" href="{{ $vitCoupon['link'] }}">{{ $vitCoupon['text'] }}</a>
                  @else
                    <div style="font-size:13px;font-weight:800;line-height:1.7">{{ $vitCoupon['text'] }}</div>
                  @endif
                @endif
                @if($vitCoupon['code'] !== '')
                  <div class="flex g8 mt8"><span class="nx-wcoupon-code">{{ $vitCoupon['code'] }}</span></div>
                @endif
              </div>
              @if($vitCoupon['code'] !== '')
                <button type="button" class="nx-btn {{ $vitIndex % 2 === 0 ? 'nx-btn--danger' : 'nx-btn--ghost' }} nx-btn--sm js-copy-code" data-code="{{ $vitCoupon['code'] }}">کپی</button>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
    <script>
      document.querySelectorAll('.js-copy-code').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var code = btn.getAttribute('data-code') || '';
          if (!navigator.clipboard || !navigator.clipboard.writeText) return;
          navigator.clipboard.writeText(code);
          var old = btn.textContent;
          btn.textContent = 'کپی شد';
          setTimeout(function () { btn.textContent = old; }, 1600);
        });
      });
    </script>
@endif
