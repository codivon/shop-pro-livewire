{{-- ============================================================
    NexusTheme — W-71 راهنمای سایز پوشاک (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + ردیف معرفی nx-wsize-head
              (حباب آیکون nx-wico + عنوان/زیرعنوان + چیپ‌های سایز
              nx-chip با حالت is-on برای M + دکمهٔ nx-btn--ghost) +
              جدول سایز اسلات‌محور table.nx-table.
    گزینه‌ها:  head استاندارد (title/subtitle/icon) + title_link (لینک دکمهٔ
              جدول) + ۶ اسلات ردیف جدول (slotN_size/chest/waist/height).
    داده:     فقط اسلات‌های پُر؛ ارقام اندازه‌ها فارسی می‌شوند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'راهنمای سایز پوشاک', 'سایز معمول می‌پوشی را انتخاب کن تا مدل‌های مناسب‌ت را نشان بدهیم', 'tag');

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitLink     = trim((string) $widget->option('title_link', ''));
    $vitLinkText = trim((string) $widget->option('title_link_text', '')) ?: 'جدول سایز کامل';

    $vitRows = [];
    for ($i = 1; $i <= 6; $i++) {
        if (nexus_slot_visible($widget, $i, ['size', 'chest', 'waist', 'height'])) {
            $vitRows[] = [
                'size'   => nexus_slot($widget, $i, 'size', ''),
                'chest'  => nexus_slot($widget, $i, 'chest', ''),
                'waist'  => nexus_slot($widget, $i, 'waist', ''),
                'height' => nexus_slot($widget, $i, 'height', ''),
            ];
        }
    }
@endphp
@if($head !== false || count($vitRows))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsize-head">
            <span class="nx-wico nx-wico--amber"><svg width="20" height="20"><use href="#i-{{ $vitIco($head['icon'], 'tag') }}"/></svg></span>
            <div class="nx-wsize-intro">
              <b>{{ $head['title'] }}</b>
              @if(trim((string) $head['subtitle']) !== '')
                <span class="nx-wsize-sub">{{ $head['subtitle'] }}</span>
              @endif
              <div class="nx-wsize-chips">
                <span class="nx-chip">XS</span>
                <span class="nx-chip">S</span>
                <span class="nx-chip is-on">M</span>
                <span class="nx-chip">L</span>
                <span class="nx-chip">XL</span>
                <span class="nx-chip">XXL</span>
              </div>
            </div>
            @if($vitLink !== '')
              <a class="nx-btn nx-btn--ghost" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
            @else
              <button class="nx-btn nx-btn--ghost" type="button">{{ $vitLinkText }}</button>
            @endif
          </div>
        @endif
        @if(count($vitRows))
          <table class="nx-table nx-wsize-table">
            <thead>
              <tr>
                <th scope="col">سایز</th>
                <th scope="col">دور سینه (cm)</th>
                <th scope="col">دور کمر (cm)</th>
                <th scope="col">قد (cm)</th>
              </tr>
            </thead>
            <tbody>
              @foreach($vitRows as $row)
                <tr>
                  <th scope="row">{{ $row['size'] !== '' ? $row['size'] : '—' }}</th>
                  <td class="nx-num">{{ $row['chest'] !== '' ? nexus_fa_num($row['chest']) : '—' }}</td>
                  <td class="nx-num">{{ $row['waist'] !== '' ? nexus_fa_num($row['waist']) : '—' }}</td>
                  <td class="nx-num">{{ $row['height'] !== '' ? nexus_fa_num($row['height']) : '—' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </section>
@endif
