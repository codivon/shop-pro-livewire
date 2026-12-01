{{-- ============================================================
    VITRIN Theme — W-34 فروشندگان برتر
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-34) — sec-head + grid gc3 با کارت‌های
              card p16 col g10 (آواتار/نام/امتیاز/شمار کالا/دکمهٔ فروشگاه).
    داده:     vitrin_widget_sellers($widget) — seller_info->logo به‌جای آواتار
              حرفی؛ امتیاز از seller_info->satisfaction (۰..۱۰۰ → مقیاس ۵)؛
              «تسویه به‌موقع» در قالب دادهٔ واقعی نداشت و حذف شد.
    لینک:     front.showSellerStore برای دکمهٔ «مشاهده فروشگاه».
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $sellers = vitrin_widget_sellers($widget);

    $vitShowCount  = $widget->option('show_product_count', 'yes') === 'yes';
    $vitShowRating = $widget->option('show_rating', 'yes') === 'yes';
    $vitPalette    = ['var(--red)', 'var(--violet)', 'var(--green)', 'var(--orange)', 'var(--teal)'];
@endphp
@if(count($sellers))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'فروشندگان برتر اوپا', 'فروشگاه‌هایی که این ماه درخشیدند', 'store') !!}
        <div class="grid gc3">
          @foreach($sellers as $seller)
            @php
                $vitInfo   = $seller->seller_info;
                $vitName   = trim((string) $seller->business_name) ?: 'فروشنده اوپا';
                $vitLogo   = $vitInfo->logo ?? null;
                $vitSat    = (int) ($vitInfo->satisfaction ?? 0);
                $vitScore  = $vitSat > 0 ? round($vitSat / 20, 1) : null;
                $vitPerf   = $vitSat >= 90 ? 'عالی' : ($vitSat >= 75 ? 'خیلی خوب' : ($vitSat > 0 ? 'خوب' : ''));
                $vitColor  = $vitPalette[$loop->index % count($vitPalette)];
            @endphp
            <div class="card p16 col g10">
              <div class="row g10">
                <span class="avatar av-48" style="background:{{ $vitColor }}{{ $vitLogo ? ';overflow:hidden' : '' }}">
                  @if($vitLogo)
                    <img src="{{ asset($vitLogo) }}" loading="lazy" decoding="async" alt="{{ $vitName }}"
                         style="width:100%;height:100%;object-fit:cover">
                  @else
                    {{ mb_substr($vitName, 0, 1) }}
                  @endif
                </span>
                <div>
                  <div class="fs13 fw9">{{ $vitName }}</div>
                  @if($vitShowRating && $vitScore !== null)
                    <div class="row g4 mt4">
                      <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                      <span class="fs12 fw8 green">{{ vitrin_fa_num(str_replace('.', '٫', number_format($vitScore, 1))) }}</span>
                      @if($vitPerf !== '')
                        <span class="fs10 sub fw6">عملکرد: {{ $vitPerf }}</span>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
              @if($vitShowCount)
                <div class="row g12 fs11 sub fw6">
                  <span>{{ vitrin_fa_num(number_format($seller->products_count ?? 0)) }} کالا</span>
                </div>
              @endif
              <a class="btn btn-ghost btn-sm" href="{{ route('front.showSellerStore', ['seller' => $seller]) }}">مشاهده فروشگاه</a>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
