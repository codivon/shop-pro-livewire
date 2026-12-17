{{-- ============================================================
    NexusTheme — NX-16 نظرات مشتریان + نوار آمار
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: گرید nx-review-card (آواتار/نام/خریدار/
    امتیاز/متن/رای مفید) + نوار nx-stats-strip با شمارش‌های data-count.
    فاز ۷ — منبع «صفحهٔ امکانات قالب» (آیتم‌های نامحدود نظرات NX-16)
    به نقدهای فروشگاه و فهرست دستی اضافه شد؛ چیدمان: زیر هم یا اسلایدر.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'صدای مشتری‌ها', 'COMMUNITY SIGNAL', '', '', '', false);
    $nxSource = (string) nexus_copt($widget, 'source', 'page');
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 3) ?: 3);
    $nxLayout = (string) nexus_copt($widget, 'layout', 'stack');
    $nxRailId = 'nxRev' . ($widget->id ?? uniqid());

    $nxReviews = [];
    /* فاز ۷ — منبع صفحهٔ امکانات قالب (پیش‌فرض): نظرات نامحدود پنل */
    if ($nxSource === 'page') {
        $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx16-reviews') : null;
        if ($nxPageDef !== null) {
            foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
                if (trim((string) ($nxEntry['name'] ?? '')) === '' || trim((string) ($nxEntry['text'] ?? '')) === '') {
                    continue;
                }
                $nxReviews[] = [
                    'name'    => trim((string) $nxEntry['name']),
                    'sub'     => trim((string) ($nxEntry['sub'] ?? '')) ?: 'خریدار',
                    'rating'  => nexus_fa_num(str_replace('.', '٫', (string) ($nxEntry['rating'] ?? '5'))),
                    'meta'    => '',
                    'text'    => (string) $nxEntry['text'],
                    'date'    => trim((string) ($nxEntry['date'] ?? '')),
                    'votes'   => nexus_fa_num(max(0, (int) ($nxEntry['votes'] ?? 0))),
                ];
            }
        }
    }
    if ($nxSource === 'db') {
        foreach (nexus_widget_comments($widget, $nxCount) as $nxReview) {
            $nxUser = $nxReview->user;
            $nxReviews[] = [
                'name'    => trim(($nxUser->first_name ?? '') . ' ' . ($nxUser->last_name ?? '')) ?: 'کاربر فروشگاه',
                'sub'     => 'خریدار ' . ($nxReview->product->title ?? 'فروشگاه'),
                'rating'  => nexus_fa_num(str_replace('.', '٫', number_format((float) ($nxReview->rating ?? 5), 1))),
                'meta'    => 'دربارهٔ ' . ($nxReview->product->title ?? 'کالا'),
                'text'    => nexus_text_limit(strip_tags((string) $nxReview->comment ?? ''), 160) ?: 'تجربهٔ خوبی بود.',
                'date'    => nexus_fa_num(jdate($nxReview->created_at)->format('d F Y')),
                'votes'   => nexus_fa_num((int) ($nxReview->positive_feedback ?? 0)),
            ];
        }

        /* اگر دیدگاهی نبود، نظرات تأییدشدهٔ کالاها (Review) */
        if (empty($nxReviews)) {
            foreach (nexus_widget_reviews($widget, $nxCount) as $nxReviewRow) {
                $nxRUser = $nxReviewRow->user;
                $nxReviews[] = [
                    'name'    => trim(($nxRUser->first_name ?? '') . ' ' . ($nxRUser->last_name ?? '')) ?: 'خریدار کالا',
                    'sub'     => 'خریدار ' . ($nxReviewRow->product->title ?? 'فروشگاه'),
                    'rating'  => nexus_fa_num(str_replace('.', '٫', number_format((float) ($nxReviewRow->rating ?? 5), 1))),
                    'meta'    => 'دربارهٔ ' . ($nxReviewRow->product->title ?? 'کالا'),
                    'text'    => nexus_text_limit(strip_tags((string) (($nxReviewRow->body ?: $nxReviewRow->title) ?? '')), 160) ?: 'تجربهٔ خوبی بود.',
                    'date'    => nexus_fa_num(jdate($nxReviewRow->created_at)->format('d F Y')),
                    'votes'   => nexus_fa_num((int) ($nxReviewRow->likes_count ?? 0)),
                ];
            }
        }
    }
    if (empty($nxReviews)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'reviews_text', '')) as $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxReviews[] = [
                'name'   => $nxLine[0],
                'sub'    => $nxLine[1] ?? 'خریدار',
                'rating' => $nxLine[2] ?? '۵',
                'meta'   => '',
                'text'   => $nxLine[3] ?? '',
                'date'   => '',
                'votes'  => '۰',
            ];
        }
    }

    $nxStats = [];
    if (nexus_copt($widget, 'show_stats', 'yes') === 'yes') {
        /* آمار واقعی: تعداد دیدگاه/نظر تأییدشده فروشگاه */
        $nxShopCounts = nexus_shop_counts($widget);
        for ($nxI = 1; $nxI <= 4; $nxI++) {
            $nxVal = trim((string) nexus_copt($widget, 'stat' . $nxI . '_value', ''));
            $nxLbl = trim((string) nexus_copt($widget, 'stat' . $nxI . '_label', ''));
            if ($nxVal === '' || $nxLbl === '') {
                continue;
            }
            if ($nxVal === '@comments') {
                $nxVal = (string) ($nxShopCounts['reviews'] ?? 0);
            }
            $nxStats[] = ['value' => $nxVal, 'suffix' => trim((string) nexus_copt($widget, 'stat' . $nxI . '_suffix', '')), 'label' => $nxLbl];
        }
    }
@endphp
@if(count($nxReviews))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="نظرات مشتریان">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            @if($nxLayout === 'slider')
                {{-- اسلایدر ریل افقی — مناسب نظرات زیاد --}}
                <div class="nx-sec-head" data-reveal>
                    <div></div>
                    <div class="nx-rail-nav">
                        <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                        <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                    </div>
                </div>
                <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                    @foreach($nxReviews as $nxReview)
                        <div class="nx-review-card" style="width:min(340px,86vw);flex-shrink:0">
                            <div class="nx-review-head">
                                <span class="nx-avatar-fallback" style="width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:var(--volt-dim);color:var(--volt);font-weight:800">{{ mb_substr($nxReview['name'], 0, 1) }}</span>
                                <div><b>{{ $nxReview['name'] }}</b><span>{{ $nxReview['sub'] }}</span></div>
                                <span class="nx-rating" style="margin-inline-start:auto"><svg><use href="#i-star"/></svg>{{ $nxReview['rating'] }}</span>
                            </div>
                            @if($nxReview['meta'] !== '')
                                <div class="nx-review-meta"><span>{{ $nxReview['meta'] }}</span></div>
                            @endif
                            <p class="text-2" style="font-size:12.5px;line-height:2">{{ $nxReview['text'] }}</p>
                            <div class="nx-review-foot">
                                @if($nxReview['date'] !== '')<span class="text-muted" style="font-size:11px">{{ $nxReview['date'] }}</span>@endif
                                <button class="nx-vote"><svg width="13" height="13"><use href="#i-check"/></svg> مفید بود <span>{{ $nxReview['votes'] }}</span></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- زیر هم — گرید ردیفی (رفتار همیشگی قالب) --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px" data-reveal>
                    @foreach($nxReviews as $nxReview)
                        <div class="nx-review-card">
                            <div class="nx-review-head">
                                <span class="nx-avatar-fallback" style="width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:var(--volt-dim);color:var(--volt);font-weight:800">{{ mb_substr($nxReview['name'], 0, 1) }}</span>
                                <div><b>{{ $nxReview['name'] }}</b><span>{{ $nxReview['sub'] }}</span></div>
                                <span class="nx-rating" style="margin-inline-start:auto"><svg><use href="#i-star"/></svg>{{ $nxReview['rating'] }}</span>
                            </div>
                            @if($nxReview['meta'] !== '')
                                <div class="nx-review-meta"><span>{{ $nxReview['meta'] }}</span></div>
                            @endif
                            <p class="text-2" style="font-size:12.5px;line-height:2">{{ $nxReview['text'] }}</p>
                            <div class="nx-review-foot">
                                @if($nxReview['date'] !== '')<span class="text-muted" style="font-size:11px">{{ $nxReview['date'] }}</span>@endif
                                <button class="nx-vote"><svg width="13" height="13"><use href="#i-check"/></svg> مفید بود <span>{{ $nxReview['votes'] }}</span></button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            @if(count($nxStats))
                <div class="nx-stats-strip mt24" data-reveal>
                    @foreach($nxStats as $nxStat)
                        <div class="nx-stat"><b><span data-count="{{ $nxStat['value'] }}">۰</span>{{ $nxStat['suffix'] }}</b><span>{{ $nxStat['label'] }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
