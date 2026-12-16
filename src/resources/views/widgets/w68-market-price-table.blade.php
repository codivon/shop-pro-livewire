{{-- ============================================================
    NexusTheme — W-68 جدول قیمت بازار (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + سربرگ nx-wsec-head + جدول
              table.nx-table (قرارداد گروه) با ستون‌های کالا/قیمت از/تغییر.
              چیدمان دو ستونهٔ قدیمی (grid gc2 از ردیف‌های priceidx) به یک
              جدول کامل تبدیل شده است — ترتیب ردیف‌ها عیناً حفظ شده.
    گزینه‌ها:  ۶ اسلات ردیف (slotN_title کالا، slotN_price قیمت از،
              slotN_change تغییر ٪، slotN_link) + show_change + head استاندارد.
    داده:     فقط اسلات‌های پُر؛ change عددی: مثبت = نشان سبز، منفی = نشان قرمز،
              صفر/خالی = نشان «ثابت». slotN_link پر باشد عنوان ردیف لینک می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitShowChange = $widget->option('show_change', 'yes') === 'yes';

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitRows = [];
    for ($i = 1; $i <= 6; $i++) {
        if (nexus_slot_visible($widget, $i, ['title', 'price'])) {
            $vitChange = (string) nexus_slot($widget, $i, 'change', '');
            $vitRows[] = [
                'title'  => nexus_slot($widget, $i, 'title', ''),
                'price'  => nexus_slot($widget, $i, 'price', ''),
                'change' => $vitChange,
                'num'    => is_numeric($vitChange) ? (float) $vitChange : null,
                'link'   => nexus_slot($widget, $i, 'link', ''),
            ];
        }
    }

    $head = nexus_head_data($widget, 'جدول قیمت بازار اوپا', 'قیمت لحظه‌ای بازار موبایل', 'wallet');
@endphp
@if(count($vitRows))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'wallet') }}"/></svg>
              <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
            @endif
          </div>
        @endif
        <table class="nx-table nx-wptable">
          <thead>
            <tr>
              <th scope="col">کالا</th>
              <th scope="col">قیمت از (تومان)</th>
              @if($vitShowChange)
                <th scope="col">تغییر</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @foreach($vitRows as $row)
              <tr>
                <th scope="row">
                  @if($row['link'] !== '')
                    <a href="{{ $row['link'] }}">{{ $row['title'] }}</a>
                  @else
                    {{ $row['title'] }}
                  @endif
                </th>
                <td class="nx-num">
                  @if($row['price'] !== '')
                    {{ is_numeric($row['price']) ? nexus_fa_num(number_format((float) $row['price'])) : $row['price'] }}
                  @else
                    —
                  @endif
                </td>
                @if($vitShowChange)
                  <td>
                    @if($row['num'] !== null && $row['num'] != 0)
                      <span class="nx-badge {{ $row['num'] > 0 ? 'nx-badge--green' : 'nx-badge--red' }}">{{ nexus_fa_num(str_replace('.', '٫', rtrim(rtrim(number_format(abs($row['num']), 1, '.', ''), '0'), '.'))) }}٪{{ $row['num'] > 0 ? '+' : '−' }}</span>
                    @elseif($row['num'] !== null || $row['change'] === '')
                      <span class="nx-badge nx-badge--line">ثابت</span>
                    @else
                      <span class="nx-badge nx-badge--line">{{ $row['change'] }}</span>
                    @endif
                  </td>
                @endif
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
@endif
