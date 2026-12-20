{{-- ============================================================
    NexusTheme — NB-14 فهرست رتبه‌دار مقالات (برترین‌ها) — فاز ۲۴
    ------------------------------------------------------------
    ردیف‌های شماره‌دار (۰۱..) با شمارهٔ بزرگ ولت و تصویر بندانگشتی؛
    درخواست «و...» کاربر (سبک برترین‌ها). حالت دستی = آیتم‌های
    «امکانات قالب ← فهرست رتبه‌دار مقالات (NB-14)». پیش‌فرض
    پربازدیدترین‌ها؛ دسکتاپ دوستونه.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'برترین‌های مجله', 'TOP RANKED', 'پرخواننده‌ترین‌ها با شمارهٔ رتبهٔ بزرگ', route('front.articles.index'), 'همه مقالات');

    $nxSource    = (string) nexus_copt($widget, 'source', 'db');
    $nxCount     = max(1, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxSort      = (string) nexus_copt($widget, 'sort', 'mostviewed') === 'latest' ? 'latest' : 'mostviewed';
    $nxTwocol    = nexus_copt($widget, 'twocol', 'yes') === 'yes';
    $nxShowThumb = nexus_copt($widget, 'show_thumb', 'yes') === 'yes';

    $vitDemoImgs = ['img/blog-1.jpg', 'img/blog-2.jpg', 'img/blog-3.jpg', 'img/blog-4.jpg'];

    $vitViewsTxt = function ($vitV) {
        $vitV = (int) $vitV;
        $vitTxt = $vitV >= 1000000
            ? rtrim(rtrim(number_format($vitV / 1000000, 1, '.', ''), '0'), '.') . 'M'
            : ($vitV >= 1000
                ? rtrim(rtrim(number_format($vitV / 1000, 1, '.', ''), '0'), '.') . 'K'
                : (string) $vitV);
        return nexus_fa_num(str_replace('.', '٫', $vitTxt));
    };

    $vitFromPost = function ($vitPost, int $vitIdx) use ($vitDemoImgs, $vitViewsTxt) {
        $vitCat = $vitPost->category->title ?? ($vitPost->categories->first()->title ?? '');
        $vitSrc = $vitPost->image ? asset($vitPost->image) : theme_asset($vitDemoImgs[$vitIdx % 4]);

        return [
            'title' => (string) $vitPost->title,
            'link'  => route('front.articles.show', ['slug' => $vitPost->slug ?? $vitPost->id]),
            'badge' => (string) $vitCat,
            'image' => $vitSrc,
            'views' => $vitViewsTxt($vitPost->view ?? 0),
            'read'  => nexus_fa_num(max(1, (int) ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))),
        ];
    };

    $vitFromEntry = function (array $vitEntry, int $vitIdx) use ($vitDemoImgs) {
        $vitImg = trim((string) ($vitEntry['image'] ?? ''));
        return [
            'title' => trim((string) ($vitEntry['title'] ?? '')),
            'link'  => trim((string) ($vitEntry['link'] ?? '')) ?: route('front.articles.index'),
            'badge' => trim((string) ($vitEntry['badge'] ?? '')),
            'image' => $vitImg !== '' ? nexus_img($vitImg, 480, 340) : theme_asset($vitDemoImgs[$vitIdx % 4]),
            'views' => null,
            'read'  => null,
        ];
    };

    $vitItems = collect();
    if ($nxSource === 'db') {
        $vitIds = nexus_widget_category_ids($widget, 'post_categories');
        $vitQ = \App\Models\Post::query()->with(['admin', 'categories'])->published();
        if (!empty($vitIds)) {
            $vitQ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $vitIds));
        }
        if ($nxSort === 'latest') {
            $vitQ->latest();
        } else {
            $vitQ->orderByDesc('view');
        }
        foreach ($vitQ->take($nxCount)->get() as $vitIdx => $vitPost) {
            $vitItems->push($vitFromPost($vitPost, $vitIdx));
        }
    }
    if ($vitItems->isEmpty()) {
        $vitPage = function_exists('theme_admin_page') ? theme_admin_page('nb14-posts-ranked') : null;
        if ($vitPage !== null) {
            foreach (theme_admin_page_entries($vitPage['option_key'], $vitPage['entries']['defaults']) as $vitIdx => $vitEntry) {
                if ($vitItems->count() >= $nxCount) {
                    break;
                }
                $vitItem = $vitFromEntry($vitEntry, $vitIdx);
                if ($vitItem['title'] === '') {
                    continue;
                }
                $vitItems->push($vitItem);
            }
        }
    }
@endphp
@if(count($vitItems))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="فهرست رتبه‌دار مقالات">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nxb-rank{{ $nxTwocol && $vitItems->count() > 2 ? ' nxb-rank-2' : '' }}" data-reveal>
                @foreach($vitItems as $vitItem)
                    <a class="nxb-rank-row" href="{{ $vitItem['link'] }}">
                        <span class="nxb-rank-n nx-num">{{ nexus_fa_num(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
                        @if($nxShowThumb)
                            <span class="nxb-rank-thumb">
                                <img src="{{ $vitItem['image'] }}" alt="{{ $vitItem['title'] }}" loading="lazy" decoding="async">
                            </span>
                        @endif
                        <span class="nxb-rank-body">
                            @if($vitItem['badge'] !== '')
                                <span class="nxb-rank-badge">{{ $vitItem['badge'] }}</span>
                            @endif
                            <span class="nxb-rank-t">{{ $vitItem['title'] }}</span>
                            @if($vitItem['read'] !== null || $vitItem['views'] !== null)
                                <span class="nxb-rank-meta">
                                    @if($vitItem['read'] !== null)<span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ $vitItem['read'] }} دقیقه</span>@endif
                                    @if($vitItem['views'] !== null)<span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ $vitItem['views'] }}</span>@endif
                                </span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
