{{-- ============================================================
    NexusTheme — W-39 آمار به روایت عدد (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-wgrid-4 با کارت‌های
              nx-hstat (قرارداد قالب: عدد با data-count برای
              انیمیشن شمارش + برچسب).
    داده:     nexus_widget_stats($widget) — فقط مقادیر غیر null رندر می‌شوند
              با برچسب فارسی: کالا/مقاله/کاربر/فروشنده/برند + اسلات‌های
              custom1/custom2 (مقدار عددی → شمارندهٔ data-count، غیرعددی → متن).
    رنگ‌ها:   چرخهٔ ولت/سبز/کهربایی/فیروزه‌ای روی توکن‌های نکسو.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitStats = nexus_widget_stats($widget);
    $head = nexus_head_data($widget, 'فروشگاه به روایت عدد', 'چهار سال تلاش برای یک خرید بهتر', 'trend');

    $vitLabels = [
        'products' => 'کالا',
        'posts'    => 'مقاله',
        'users'    => 'کاربر',
        'sellers'  => 'فروشنده',
        'brands'   => 'برند',
    ];

    /* آیتم‌های فعال به ترتیب + اسلات‌های دلخواه */
    $vitItems = [];
    foreach ($vitLabels as $vitKey => $vitLbl) {
        if (!is_null($vitStats[$vitKey] ?? null)) {
            $vitItems[] = ['value' => (int) $vitStats[$vitKey], 'label' => $vitLbl];
        }
    }
    foreach ([1, 2] as $vitI) {
        if (isset($vitStats['custom' . $vitI])) {
            $vitItems[] = ['value' => $vitStats['custom' . $vitI]['value'], 'label' => $vitStats['custom' . $vitI]['title']];
        }
    }

    $vitColors = ['nx-wstat--volt', 'nx-wstat--green', 'nx-wstat--amber', 'nx-wstat--cyan'];
@endphp
@if(count($vitItems))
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
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-4" data-reveal>
          @foreach($vitItems as $vitItem)
            @php $vitNum = (string) $vitItem['value']; @endphp
            <div class="nx-hstat nx-wstat {{ $vitColors[$loop->index % count($vitColors)] }}">
              @if(preg_match('/^\d+$/', $vitNum))
                {{-- قرارداد main.js → انیمیشن شمارش روی [data-count] --}}
                <b class="nx-num" data-count="{{ $vitNum }}">۰</b>
              @else
                <b class="nx-num">{{ nexus_fa_num($vitNum) }}</b>
              @endif
              <span>{{ $vitItem['label'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
