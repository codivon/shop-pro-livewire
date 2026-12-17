{{-- ============================================================
    NexusTheme — NX-34 دروپ‌های زنده (شمارش معکوس + استوک) — فاز ۹
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: کارت‌های دروپ با نشان LIVE پالس‌دار
    (ar-live)، تصویر و عنوان و قیمت از خود کالا، شمارش معکوس پایان
    (data-countdown)، نوار استوک رزرو و دکمهٔ رزرو (لینک به کالا).
    دروپ‌ها نامحدود از «امکانات قالب ← دروپ‌های زنده» (شناسهٔ کالا
    اجباری — بدون کالا معتبر، ویجت رندر نمی‌شود).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'دروپ‌های زنده', 'LIVE DROPS', 'موجودیت محدود با شمارش معکوس و استوک واقعی؛ رزرو فقط برای اعضای آرنا', '', '');

    /* فاز ۹ — دروپ‌ها فقط از صفحهٔ امکانات قالب؛ کالای واقعی اجباری */
    $nxDrops = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx34-live-drops') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            $nxProd = nexus_product_by_id_strict($nxEntry['product_id'] ?? '');
            if (!$nxProd) {
                continue;
            }
            $nxReserved = max(0, (int) preg_replace('/[^0-9]/', '', (string) ($nxEntry['reserved'] ?? '0')));
            $nxTotal = max(0, (int) preg_replace('/[^0-9]/', '', (string) ($nxEntry['total'] ?? '0')));
            $nxDrops[] = [
                'title'   => trim((string) ($nxEntry['title_display'] ?? '')) !== '' ? trim((string) $nxEntry['title_display']) : $nxProd->title,
                'prod'    => $nxProd,
                'ends'    => trim((string) ($nxEntry['ends_at'] ?? '')),
                'badge'   => trim((string) ($nxEntry['badge'] ?? '')),
                'reserved'=> $nxReserved,
                'total'   => max($nxTotal, $nxReserved),
            ];
        }
    }
    $nxCount = (int) nexus_copt($widget, 'count', 0);
    if ($nxCount > 0) {
        $nxDrops = array_slice($nxDrops, 0, $nxCount);
    }
@endphp
@if(count($nxDrops))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}" style="background:linear-gradient(180deg,var(--bg-2),var(--bg));border-block:1px solid var(--line)@if($attrs['style']);{{ $attrs['style'] }}@endif" aria-label="دروپ‌های زنده">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px">
                @foreach($nxDrops as $nxDrop)
                    @php
                        $nxPrice = $nxDrop['prod']->getLowestPrice(true);
                        $nxOld = $nxDrop['prod']->getLowestDiscount(true);
                        $nxStockPct = $nxDrop['total'] > 0 ? min(100, (int) round($nxDrop['reserved'] / $nxDrop['total'] * 100)) : 0;
                    @endphp
                    <article class="nx-card nx-card-pad" data-reveal style="display:flex;flex-direction:column;gap:12px">
                        <div class="flex aic jbc">
                            <span class="ar-live"><i></i> دروپ زنده</span>
                            @if($nxDrop['badge'] !== '')
                                <span class="nx-badge nx-badge--red">{{ $nxDrop['badge'] }}</span>
                            @endif
                        </div>
                        <div class="nx-pcard-media" style="border-radius:14px">
                            <a href="{{ route('front.products.show', ['product' => $nxDrop['prod']]) }}" aria-label="{{ $nxDrop['title'] }}">
                                <img src="{{ $nxDrop['prod']->image ? nexus_img($nxDrop['prod']->image, 640, 400) : asset('/no-image-product.svg') }}" alt="{{ $nxDrop['title'] }}" loading="lazy">
                            </a>
                        </div>
                        <div class="nx-pcard-title"><a href="{{ route('front.products.show', ['product' => $nxDrop['prod']]) }}">{{ $nxDrop['title'] }}</a></div>
                        @if($nxDrop['ends'] !== '')
                            <div class="nx-countdown nx-countdown--volt" data-countdown="{{ $nxDrop['ends'] }}" aria-label="پایان دروپ {{ $nxDrop['title'] }}">
                                <div class="nx-cd-cell"><b data-cd-d>۰۰</b><span>DAYS</span></div>
                                <div class="nx-cd-cell"><b data-cd-h>۰۰</b><span>HRS</span></div>
                                <div class="nx-cd-cell"><b data-cd-m>۰۰</b><span>MIN</span></div>
                                <div class="nx-cd-cell"><b data-cd-s>۰۰</b><span>SEC</span></div>
                            </div>
                        @endif
                        @if($nxPrice !== null)
                            <div class="nx-price{{ $nxOld && $nxOld > $nxPrice ? ' nx-price--special' : '' }}">
                                @if($nxOld && $nxOld > $nxPrice)<del>{{ nexus_fa_num(number_format($nxOld)) }}</del>@endif
                                <b>{{ nexus_fa_num(number_format($nxPrice)) }}<small>تومان</small></b>
                            </div>
                        @endif
                        @if($nxDrop['total'] > 0)
                            <div class="nx-stock-bar"><i style="width:{{ $nxStockPct }}%"></i></div>
                            <span style="font-size:10px;color:var(--muted)">{{ nexus_fa_num($nxDrop['reserved']) }} از {{ nexus_fa_num($nxDrop['total']) }} عدد رزرو شده</span>
                        @endif
                        <a class="nx-btn nx-btn--primary nx-btn--block" href="{{ route('front.products.show', ['product' => $nxDrop['prod']]) }}" aria-label="رزرو {{ $nxDrop['title'] }}"><svg width="16" height="16"><use href="#i-cart"/></svg> {{ nexus_copt($widget, 'reserve_text', 'رزرو دروپ') }}</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
