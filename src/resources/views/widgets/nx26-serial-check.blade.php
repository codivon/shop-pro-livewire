{{-- ============================================================
    NexusTheme — NX-26 استعلام فوری گارانتی (سریال)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-serial با فیلد سریال + دکمهٔ
    استعلام + نوار اسکن + جعبهٔ نتیجه. متن‌ها JSON (data-nx-serial).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxSerialJson = json_encode([
        'successTitle' => trim((string) nexus_copt($widget, 'success_title', 'اصالت کد تأیید شد')),
        'successText'  => trim((string) nexus_copt($widget, 'success_text', '')),
        'errorTitle'   => trim((string) nexus_copt($widget, 'error_title', 'کد کامل نیست')),
        'errorText'    => trim((string) nexus_copt($widget, 'error_text', '')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="استعلام گارانتی">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-serial" data-serial data-nx-serial="{{ $nxSerialJson }}" data-reveal>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
                <div>
                    @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                        <span class="nx-sec-tag">{{ nexus_copt($widget, 'head_tag') }}</span>
                    @endif
                    <h2 class="nx-sec-title" style="font-size:19px">{{ nexus_copt($widget, 'title') }}</h2>
                    @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                        <p class="nx-sec-sub">{{ nexus_copt($widget, 'subtitle') }}</p>
                    @endif
                </div>
                <svg width="46" height="46" style="color:var(--volt);opacity:.8"><use href="#i-shield"/></svg>
            </div>
            <div class="nx-serial-input">
                <input type="text" placeholder="{{ nexus_copt($widget, 'placeholder', 'مثلاً: NSU-X16-8F2K4') }}" dir="ltr" aria-label="سریال گارانتی">
                <button class="nx-btn nx-btn--primary" data-serial-btn><svg width="15" height="15"><use href="#i-search"/></svg> {{ nexus_copt($widget, 'btn_text', 'استعلام') }}</button>
            </div>
            <div class="nx-serial-scan"><i></i></div>
            <div class="nx-serial-result"></div>
            @php
                /* فاز ۳ — کالای پیشنهادی زیر فرم استعلام (کالای واقعی فروشگاه) */
                $nxSerialProd = nexus_widget_product_by_id($widget, 'product_id', 'mostviewed');
            @endphp
            @if($nxSerialProd)
                @php
                    $nxSerialPrice = $nxSerialProd->getLowestPrice(true);
                @endphp
                <a class="nx-prod-chip" href="{{ route('front.products.show', ['product' => $nxSerialProd]) }}">
                    <img src="{{ $nxSerialProd->image ? nexus_img($nxSerialProd->image, 120, 120) : asset('/no-image-product.svg') }}" alt="{{ $nxSerialProd->image_alt ?: $nxSerialProd->title }}" loading="lazy">
                    <div>
                        <b>{{ $nxSerialProd->title }}</b>
                        <span>کالای مرتبط با استعلام گارانتی</span>
                    </div>
                    @if($nxSerialPrice !== null)<span class="nx-price">{{ nexus_fa_num(number_format($nxSerialPrice)) }}<small>تومان</small></span>@endif
                </a>
            @endif
        </div>
    </div>
</section>
