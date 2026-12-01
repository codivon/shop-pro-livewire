{{-- ============================================================
    VITRIN Theme — W-71 راهنمای سایز پوشاک
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-71) — wfull با ردیف معرفی (shirt
              soft-orange + توضیح + chips سایز + دکمهٔ btn-ghost «جدول سایز
              کامل») + جدول سایز اسلات‌محور با کلاس spec-table قالب
              (product.html) — چون اسلات‌های پنل (سایز/سینه/کمر/قد) جدول
              کامل‌تری از چیپ‌های قالب می‌سازند.
    گزینه‌ها:  head استاندارد (title/subtitle/icon) + title_link (لینک دکمهٔ
              جدول) + ۶ اسلات ردیف جدول (slotN_size/chest/waist/height).
    داده:     فقط اسلات‌های پُر؛ ارقام اندازه‌ها فارسی می‌شوند.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'راهنمای سایز پوشاک', 'سایز معمول می‌پوشی را انتخاب کن تا مدل‌های مناسب‌ت را نشان بدهیم', 'shirt');

    $vitLink     = trim((string) $widget->option('title_link', ''));
    $vitLinkText = trim((string) $widget->option('title_link_text', '')) ?: 'جدول سایز کامل';

    $vitRows = [];
    for ($i = 1; $i <= 6; $i++) {
        if (vitrin_slot_visible($widget, $i, ['size', 'chest', 'waist', 'height'])) {
            $vitRows[] = [
                'size'   => vitrin_slot($widget, $i, 'size', ''),
                'chest'  => vitrin_slot($widget, $i, 'chest', ''),
                'waist'  => vitrin_slot($widget, $i, 'waist', ''),
                'height' => vitrin_slot($widget, $i, 'height', ''),
            ];
        }
    }
@endphp
@if($head !== false || count($vitRows))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          @if($head)
            <div class="row g16 wrap-f">
              <span class="sec-ico soft-orange shrink0"><svg class="ic ic20"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div class="grow" style="min-width:220px">
                <div class="fs14 fw9 ink">{{ $head['title'] }}</div>
                <div class="fs11 sub fw6 mt4">{{ $head['subtitle'] }}</div>
                <div class="row g8 mt10 wrap-f">
                  <span class="chip chip-sm">XS</span>
                  <span class="chip chip-sm">S</span>
                  <span class="chip chip-sm on">M</span>
                  <span class="chip chip-sm">L</span>
                  <span class="chip chip-sm">XL</span>
                  <span class="chip chip-sm">XXL</span>
                </div>
              </div>
              @if($vitLink !== '')
                <a class="btn btn-ghost shrink0" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
              @else
                <button class="btn btn-ghost shrink0" type="button">{{ $vitLinkText }}</button>
              @endif
            </div>
          @endif
          @if(count($vitRows))
            <table class="spec-table mt16">
              <thead>
                <tr>
                  <th>سایز</th>
                  <th>دور سینه (cm)</th>
                  <th>دور کمر (cm)</th>
                  <th>قد (cm)</th>
                </tr>
              </thead>
              <tbody>
                @foreach($vitRows as $row)
                  <tr>
                    <th>{{ $row['size'] !== '' ? $row['size'] : '—' }}</th>
                    <td>{{ $row['chest'] !== '' ? vitrin_fa_num($row['chest']) : '—' }}</td>
                    <td>{{ $row['waist'] !== '' ? vitrin_fa_num($row['waist']) : '—' }}</td>
                    <td>{{ $row['height'] !== '' ? vitrin_fa_num($row['height']) : '—' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @endif
        </div>
      </div>
    </section>
@endif
