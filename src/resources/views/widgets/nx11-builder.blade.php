{{-- ============================================================
    NexusTheme — NX-11 سازندهٔ سیستم (مینی‌بیلدر تعاملی)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-builder با سربرگ مراحل + سه گروه
    گزینهٔ nx-b-opt (نام|توضیح|قیمت هر خط) + ستون خلاصهٔ nx-builder-sum
    با ردیف‌های data-bstep-val و جمع کل. انتخاب‌ها با nx-widgets.js
    زنده جمع می‌شود؛ دکمهٔ ثبت toast می‌دهد.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'سیستم تو را خودت بساز', 'RIG FORGE', 'سه قدم تا ریگ رؤیایی؛ بقیه‌اش با مونتاژ تخصصی ما', '/products', 'قطعات بیشتر');

    /* فاز ۳ — هر گروه می‌تواند از کالاهای واقعی یک دسته پر شود؛ فالبک: خطوط دستی */
    $nxGroups = [];
    for ($nxI = 1; $nxI <= 3; $nxI++) {
        $nxLabel = trim((string) nexus_copt($widget, 'group' . $nxI . '_title', ''));
        if ($nxLabel === '') {
            continue;
        }

        $nxItems = [];
        $nxCatIds = nexus_widget_category_ids($widget, 'group' . $nxI . '_cats');
        if (!empty($nxCatIds)) {
            $nxCatProducts = nexus_widget_products($widget, [
                'category_ids' => $nxCatIds,
                'count'        => 4,
                'only_available' => 'yes',
            ]);
            foreach ($nxCatProducts as $nxProd) {
                $nxPrice = $nxProd->getLowestPrice(true);
                $nxItems[] = [
                    'name'  => $nxProd->title,
                    'desc'  => $nxProd->category->title ?? 'قطعهٔ اصلی فروشگاه',
                    'price' => (int) ($nxPrice ?? 0),
                    'link'  => route('front.products.show', ['product' => $nxProd]),
                ];
            }
        }
        if (empty($nxItems)) {
            foreach (nexus_parse_lines(nexus_copt($widget, 'group' . $nxI . '_items', '')) as $nxLine) {
                if (empty($nxLine[0])) {
                    continue;
                }
                $nxItems[] = [
                    'name'  => $nxLine[0],
                    'desc'  => $nxLine[1] ?? '',
                    'price' => (int) preg_replace('/[^0-9]/', '', $nxLine[2] ?? '0'),
                ];
            }
        }
        if (!empty($nxItems)) {
            $nxGroups[] = ['title' => $nxLabel, 'key' => 'g' . $nxI, 'items' => $nxItems];
        }
    }

    $nxSteps = ['۱ پردازنده', '۲ کارت گرافیک', '۳ رم', '۴ مونتاژ + تست'];
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="ساخت سیستم">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        @if(count($nxGroups))
            <div class="nx-builder" data-reveal>
                <div class="nx-builder-head">
                    <div class="nx-builder-steps">
                        @foreach($nxSteps as $nxI => $nxStep)
                            <span class="nx-bstep{{ $nxI === 0 ? ' is-active' : '' }}"><i>{{ ['۱', '۲', '۳', '۴'][$nxI] }}</i> {{ preg_replace('/^[۱۲۳۴]\s*/u', '', $nxStep) }}</span>
                        @endforeach
                    </div>
                    @if(trim((string) nexus_copt($widget, 'badge_text', '')) !== '')
                        <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> {{ nexus_copt($widget, 'badge_text') }}</span>
                    @endif
                </div>
                <div class="nx-builder-body">
                    <div class="nx-builder-pick">
                        @foreach($nxGroups as $nxG)
                            <b style="display:block;margin-bottom:14px;font-size:14px">{{ $nxG['title'] }}</b>
                            <div data-bgroup="{{ $nxG['key'] }}">
                                @foreach($nxG['items'] as $nxOpt)
                                    <div class="nx-b-opt" data-name="{{ $nxOpt['name'] }}" data-price="{{ $nxOpt['price'] }}">
                                        <div><b>{{ $nxOpt['name'] }}</b><span>{{ $nxOpt['desc'] }}</span></div>
                                        <span class="nx-b-price">{{ nexus_fa_num(number_format($nxOpt['price'])) }}</span>
                                        @if(!empty($nxOpt['link']))<a href="{{ $nxOpt['link'] }}" class="nx-b-view" aria-label="مشاهدهٔ کالا" title="مشاهدهٔ کالا"><svg width="13" height="13"><use href="#i-chev-left"/></svg></a>@endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    <aside class="nx-builder-sum">
                        <b style="font-size:14px">{{ nexus_copt($widget, 'summary_title', 'خلاصه ریگ') }}</b>
                        @foreach($nxGroups as $nxG)
                            <div class="nx-b-row" data-bstep="{{ $nxG['key'] }}"><span>{{ preg_replace('/^[۱۲۳۴]\.\s*/u', '', $nxG['title']) }}</span><span data-bstep-val="{{ $nxG['key'] }}">—</span></div>
                        @endforeach
                        @if(trim((string) nexus_copt($widget, 'fixed1_label', '')) !== '')
                            <div class="nx-b-row"><span>{{ nexus_copt($widget, 'fixed1_label') }}</span><span style="color:var(--green)">{{ nexus_copt($widget, 'fixed1_value') }}</span></div>
                        @endif
                        @if(trim((string) nexus_copt($widget, 'fixed2_label', '')) !== '')
                            <div class="nx-b-row"><span>{{ nexus_copt($widget, 'fixed2_label') }}</span><span>{{ nexus_copt($widget, 'fixed2_value') }}</span></div>
                        @endif
                        <div class="nx-b-total"><span class="text-2">جمع کل</span><b data-builder-total>۰</b></div>
                        <button class="nx-btn nx-btn--primary nx-btn--block" data-add-cart data-title="{{ nexus_copt($widget, 'cta_text', 'سفارش ساخت') }}" data-price="0" data-toast="{{ nexus_copt($widget, 'cta_toast', 'سفارش شما ثبت شد') }}"><svg width="17" height="17"><use href="#i-wrench"/></svg> {{ nexus_copt($widget, 'cta_text', 'ثبت و مونتاژ') }}</button>
                        @if(trim((string) nexus_copt($widget, 'note', '')) !== '')
                            <p class="text-muted" style="font-size:11px;line-height:1.9">{{ nexus_copt($widget, 'note') }}</p>
                        @endif
                    </aside>
                </div>
            </div>
        @endif
        @if(trim((string) nexus_copt($widget, 'cmp_title', '')) !== '')
            <div class="nx-card nx-card-pad mt24 flex aic jbc" data-reveal style="flex-wrap:wrap;gap:16px">
                <div class="flex aic g12">
                    <span class="nx-f-ico" style="width:46px;height:46px;border-radius:14px;background:var(--magenta-dim);color:var(--magenta);display:grid;place-items:center"><svg width="21" height="21"><use href="#i-swords"/></svg></span>
                    <div><b style="font-size:14.5px">{{ nexus_copt($widget, 'cmp_title') }}</b><p class="text-muted" style="font-size:12px">{{ nexus_copt($widget, 'cmp_desc') }}</p></div>
                </div>
                <div class="flex g8">
                    <button class="nx-chip is-on">{{ nexus_copt($widget, 'cmp_chip1') }}</button>
                    <button class="nx-chip">{{ nexus_copt($widget, 'cmp_chip2') }}</button>
                </div>
            </div>
        @endif
    </div>
</section>
