{{-- ============================================================
    NexusTheme — W-34 فروشندگان برتر (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سکشن nx-wsec + سربرگ nx-wsec-head (helper nexus_head_data)
              + گرید nx-wgrid-4 با کارت‌های nx-card (آواتار nx-wav /
              نام / امتیاز nx-rating / شمار کالا / دکمهٔ nx-btn).
    داده:     nexus_widget_sellers($widget) — seller_info->logo به‌جای آواتار
              حرفی؛ امتیاز از seller_info->satisfaction (۰..۱۰۰ → مقیاس ۵)؛
              «تسویه به‌موقع» در قالب دادهٔ واقعی نداشت و حذف شد.
    لینک:     front.showSellerStore برای دکمهٔ «مشاهده فروشگاه».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $sellers = nexus_widget_sellers($widget);
    $head = nexus_head_data($widget, 'فروشندگان برتر', 'فروشگاه‌هایی که این ماه درخشیدند', 'store');

    $vitShowCount  = $widget->option('show_product_count', 'yes') === 'yes';
    $vitShowRating = $widget->option('show_rating', 'yes') === 'yes';
@endphp
@if(count($sellers))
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
          @foreach($sellers as $seller)
            @php
                $vitInfo   = $seller->seller_info;
                $vitName   = trim((string) $seller->business_name) ?: 'فروشنده';
                $vitLogo   = $vitInfo->logo ?? null;
                $vitSat    = (int) ($vitInfo->satisfaction ?? 0);
                $vitScore  = $vitSat > 0 ? round($vitSat / 20, 1) : null;
                $vitPerf   = $vitSat >= 90 ? 'عالی' : ($vitSat >= 75 ? 'خیلی خوب' : ($vitSat > 0 ? 'خوب' : ''));
                $vitWave   = 'nx-wav--' . (($loop->index % 5) + 1);
            @endphp
            <div class="nx-card nx-card-pad" style="display:flex;flex-direction:column;gap:10px">
              <div class="flex aic" style="gap:10px">
                <span class="nx-wav {{ $vitWave }}">
                  @if($vitLogo)
                    <img src="{{ asset($vitLogo) }}" loading="lazy" decoding="async" alt="{{ $vitName }}">
                  @else
                    {{ mb_substr($vitName, 0, 1) }}
                  @endif
                </span>
                <div style="min-width:0">
                  <div style="font-size:13px;font-weight:800;line-height:1.6">{{ $vitName }}</div>
                  @if($vitShowRating && $vitScore !== null)
                    <div class="flex aic" style="gap:6px;margin-top:4px">
                      <span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ nexus_fa_num(str_replace('.', '٫', number_format($vitScore, 1))) }}</span>
                      @if($vitPerf !== '')
                        <span style="font-size:10px;color:var(--muted);font-weight:600">عملکرد: {{ $vitPerf }}</span>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
              @if($vitShowCount)
                <div style="font-size:11px;color:var(--muted);font-weight:600">{{ nexus_fa_num(number_format($seller->products_count ?? 0)) }} کالا</div>
              @endif
              <a class="nx-btn nx-btn--ghost nx-btn--sm" style="margin-top:auto" href="{{ route('front.showSellerStore', ['seller' => $seller]) }}">مشاهده فروشگاه</a>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
