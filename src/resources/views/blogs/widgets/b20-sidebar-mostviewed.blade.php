{{-- ============================================================
    NexusTheme — b20-sidebar-mostviewed — پربازدیدترین مقالات (رتبه‌دار)
    فاز ۲۳ — ابزارک ناحیهٔ sidebar مجله.
    مارک‌آپ: nx-side-card + ردیف‌های رتبه‌دار nxb-mv (شمارهٔ بزرگ + عنوان
    + بازدید/تاریخ) مثل پربازدیدترین‌های قالب مرجع blog.html؛ با لینک
    پایین کارت به «همهٔ پرخواننده‌ها».
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitTitle  = trim((string) nexus_copt($widget, 'title', 'پربازدیدترین‌های این ماه'));
    $vitIcon   = trim((string) nexus_copt($widget, 'icon', 'flame'));
    $vitRange  = (string) nexus_copt($widget, 'range', 'month');
    $vitCount  = max(3, (int) nexus_copt($widget, 'count', 5) ?: 5);
    $vitShowViews = nexus_copt($widget, 'show_views', 'yes') === 'yes';
    $vitShowDate  = nexus_copt($widget, 'show_date', 'yes') === 'yes';
    $vitMoreLink  = trim((string) nexus_copt($widget, 'more_link', ''));
    $vitMoreText  = trim((string) nexus_copt($widget, 'more_text', ''));

    /* پرس‌وجوی پربازدیدها — با فالبک به همهٔ زمان‌ها وقتی بازه خالی می‌ماند */
    $vitMostViewed = \App\Models\Post::query()
        ->published()
        ->when($vitRange === 'month', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)))
        ->when($vitRange === 'quarter', fn ($q) => $q->where('created_at', '>=', now()->subDays(90)))
        ->orderByDesc('view')
        ->limit($vitCount)
        ->get();

    if ($vitMostViewed->isEmpty() && $vitRange !== 'all') {
        $vitMostViewed = \App\Models\Post::query()
            ->published()
            ->orderByDesc('view')
            ->limit($vitCount)
            ->get();
    }
@endphp
@if($vitMostViewed->isNotEmpty())
    <div class="nx-side-card nxb-mvcard{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" {!! $vitStyleAttr !!}>
        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'flame' }}"/></svg> {{ $vitTitle }}</div>
        @foreach($vitMostViewed as $vitMV)
            <a class="nxb-mv{{ $loop->first ? ' nxb-mv--top' : '' }}" href="{{ route('front.articles.show', ['slug' => $vitMV->slug]) }}">
                <span class="nxb-mv-n nx-num">{{ nexus_fa_num(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
                <span class="nxb-mv-body">
                    <span class="nxb-mv-t">{{ $vitMV->title }}</span>
                    <span class="nxb-mv-m">
                        @if($vitShowViews)
                            <span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ nexus_views_fmt($vitMV->view) }} بازدید</span>
                        @endif
                        @if($vitShowDate)
                            <span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ jdate($vitMV->created_at)->format('d F') }}</span>
                        @endif
                    </span>
                </span>
            </a>
        @endforeach
        @if($vitMoreLink !== '' && $vitMoreText !== '')
            <a class="nxb-mv-more" href="{{ $vitMoreLink }}">
                {{ $vitMoreText }}
                <svg width="13" height="13"><use href="#i-arrow-left"/></svg>
            </a>
        @endif
    </div>
@endif
