{{-- ============================================================
    VITRIN Theme — W-48 نوار کدهای تخفیف
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-48) — grid gc2 با کارت‌های .coupon
              (آیکون + عنوان/کد + دکمهٔ کپی). مارک‌آپ قالب sec-head ندارد.
    گزینه‌ها: ۴ اسلات slotN_show/code/text/link — text عنوان کد تخفیف،
              code چیپ کد، link لینک عنوان. اسلات بدون code/text رندر نمی‌شود.
    دکمهٔ کپی: کپی واقعی کد با clipboard مرورگر (js-copy-code) — theme.js
              قرارداد آماده‌ای برای کپی ندارد؛ اسکریپت کوچک همین ویو.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* آیکون/رنگ‌های قالب W-48 به ترتیب */
    $vitIcons = [
        ['i-gift',  'soft-red'],
        ['i-truck', 'soft-orange'],
        ['i-tag',   'soft-teal'],
        ['i-crown', 'soft-violet'],
    ];

    /* اسلات‌های فعال */
    $vitCoupons = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitCode = trim((string) vitrin_slot($widget, $vitI, 'code', ''));
        $vitText = trim((string) vitrin_slot($widget, $vitI, 'text', ''));
        if ($vitCode === '' && $vitText === '') {
            continue;
        }
        $vitCoupons[] = [
            'code' => $vitCode,
            'text' => $vitText,
            'link' => trim((string) vitrin_slot($widget, $vitI, 'link', '')),
        ];
    }
@endphp
@if(count($vitCoupons))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="grid gc2">
          @foreach($vitCoupons as $vitIndex => $vitCoupon)
            @php $vitIco = $vitIcons[$vitIndex % count($vitIcons)]; @endphp
            <div class="coupon">
              <span class="ico {{ $vitIco[1] }}" style="width:42px;height:42px;border-radius:14px;display:grid;place-items:center;flex-shrink:0"><svg class="ic ic20"><use href="#{{ $vitIco[0] }}"/></svg></span>
              <div class="grow">
                @if($vitCoupon['text'] !== '')
                  @if($vitCoupon['link'] !== '')
                    <a class="fs13 fw9 ink" href="{{ $vitCoupon['link'] }}">{{ $vitCoupon['text'] }}</a>
                  @else
                    <div class="fs13 fw9 ink">{{ $vitCoupon['text'] }}</div>
                  @endif
                @endif
                @if($vitCoupon['code'] !== '')
                  <div class="row g8 mt8"><span class="ccode">{{ $vitCoupon['code'] }}</span></div>
                @endif
              </div>
              @if($vitCoupon['code'] !== '')
                <button type="button" class="btn {{ $vitIndex % 2 === 0 ? 'btn-red' : 'btn-ghost' }} btn-sm js-copy-code" data-code="{{ $vitCoupon['code'] }}">کپی</button>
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
