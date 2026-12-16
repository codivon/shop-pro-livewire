{{-- ============================================================
    NexusTheme — NX-16 نظرات مشتریان + نوار آمار
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: گرید nx-review-card (آواتار/نام/خریدار/
    امتیاز/متن/رای مفید) + نوار nx-stats-strip با شمارش‌های data-count.
    منبع: نقدهای تأییدشدهٔ فروشگاه یا فهرست دستی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'صدای مشتری‌ها', 'COMMUNITY SIGNAL', '', '', '', false);
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 3) ?: 3);

    $nxReviews = [];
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

        /* فاز ۳ — اگر دیدگاهی نبود، نظرات تأییدشدهٔ کالاها (Review) */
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
        /* فاز ۳ — آمار واقعی: تعداد دیدگاه/نظر تأییدشده فروشگاه */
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
