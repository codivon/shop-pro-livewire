{{-- ============================================================
    NexusTheme — NB-11 مقالات بزرگ + کوچک (لیست دوستونه) — فاز ۲۴
    ------------------------------------------------------------
    یک کارت بزرگ شاخص (اولین مقاله/آیتم) کنار ستون کارت‌های کوچک
    افقی؛ درخواست «بزرگ کوچک» کاربر. حالت دستی = آیتم‌های صفحهٔ
    «امکانات قالب ← مقالات بزرگ + کوچک (NB-11)» (آیتم اول = بزرگ).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'بزرگ و کوچک', 'BIG & SMALL', 'یک مقالهٔ شاخص کنار تازه‌ترین‌های تحریریه', route('front.articles.index'), 'همه مقالات');

    $nxSource    = (string) nexus_copt($widget, 'source', 'db');
    $nxCount     = max(1, (int) nexus_copt($widget, 'count', 4) ?: 4);
    $nxSort      = (string) nexus_copt($widget, 'sort', 'latest') === 'mostviewed' ? 'mostviewed' : 'latest';
    $nxShowBadge = nexus_copt($widget, 'show_cat_badge', 'yes') === 'yes';
    $nxShowMeta  = nexus_copt($widget, 'show_meta', 'yes') === 'yes';

    /* تصاویر نمونهٔ قالب به‌ترتیب — فالبک آیتم‌های بی‌تصویر */
    $vitDemoImgs = ['img/blog-1.jpg', 'img/blog-2.jpg', 'img/blog-3.jpg', 'img/blog-4.jpg', 'img/blog-1.jpg', 'img/blog-2.jpg', 'img/blog-3.jpg', 'img/blog-4.jpg'];

    /* بازدید فشردهٔ قالب (۴۸٫۲k) — ارقام فارسی */
    $vitViewsTxt = function ($vitV) {
        $vitV = (int) $vitV;
        $vitTxt = $vitV >= 1000000
            ? rtrim(rtrim(number_format($vitV / 1000000, 1, '.', ''), '0'), '.') . 'M'
            : ($vitV >= 1000
                ? rtrim(rtrim(number_format($vitV / 1000, 1, '.', ''), '0'), '.') . 'K'
                : (string) $vitV);
        return nexus_fa_num(str_replace('.', '٫', $vitTxt));
    };

    /* ساخت آیتم نرمال از یک مقالهٔ واقعی */
    $vitFromPost = function ($vitPost, int $vitIdx) use ($vitDemoImgs, $vitViewsTxt) {
        $vitCat = $vitPost->category->title ?? ($vitPost->categories->first()->title ?? '');
        $vitSrc = $vitPost->image ? asset($vitPost->image) : theme_asset($vitDemoImgs[$vitIdx % 4]);

        return [
            'title'   => (string) $vitPost->title,
            'link'    => route('front.articles.show', ['slug' => $vitPost->slug ?? $vitPost->id]),
            'badge'   => (string) $vitCat,
            'excerpt' => trim(strip_tags((string) ($vitPost->short_description ?? ''))),
            'image'   => nexus_img($vitSrc, 960, 600),
            'views'   => $vitViewsTxt($vitPost->view ?? 0),
            'read'    => nexus_fa_num(max(1, (int) ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))),
            'date'    => nexus_fa_num(jdate($vitPost->created_at)->format('d F Y')),
            'video'   => ($vitPost->post_type ?? '') === 'video',
        ];
    };

    /* ساخت آیتم نرمال از آیتم صفحهٔ امکانات قالب */
    $vitFromEntry = function (array $vitEntry, int $vitIdx) use ($vitDemoImgs) {
        $vitImg = trim((string) ($vitEntry['image'] ?? ''));
        return [
            'title'   => trim((string) ($vitEntry['title'] ?? '')),
            'link'    => trim((string) ($vitEntry['link'] ?? '')) ?: route('front.articles.index'),
            'badge'   => trim((string) ($vitEntry['badge'] ?? '')),
            'excerpt' => trim((string) ($vitEntry['excerpt'] ?? '')),
            'image'   => $vitImg !== '' ? nexus_img($vitImg, 960, 600) : theme_asset($vitDemoImgs[$vitIdx % 4]),
            'views'   => null,
            'read'    => null,
            'date'    => null,
            'video'   => false,
        ];
    };

    /* منبع: مقالهٔ واقعی (اولی بزرگ) یا آیتم‌های صفحهٔ NB-11 */
    $vitItems = collect();
    if ($nxSource === 'db') {
        $vitIds = nexus_widget_category_ids($widget, 'post_categories');
        $vitQ = \App\Models\Post::query()->with(['admin', 'categories'])->published();
        if (!empty($vitIds)) {
            $vitQ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $vitIds));
        }
        if ($nxSort === 'mostviewed') {
            $vitQ->orderByDesc('view');
        } else {
            $vitQ->latest();
        }
        foreach ($vitQ->take($nxCount + 1)->get() as $vitIdx => $vitPost) {
            $vitItems->push($vitFromPost($vitPost, $vitIdx));
        }
    }
    if ($vitItems->isEmpty()) {
        /* فالبک خودکار به صفحهٔ امکانات قالب (و در حالت page، منبع اصلی) */
        $vitPage = function_exists('theme_admin_page') ? theme_admin_page('nb11-posts-split') : null;
        if ($vitPage !== null) {
            foreach (theme_admin_page_entries($vitPage['option_key'], $vitPage['entries']['defaults']) as $vitIdx => $vitEntry) {
                if ($vitIdx > $nxCount) {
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
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مقالات بزرگ و کوچک">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nxb-split" data-reveal>
                @if($vitItems->first())
                    @php $vitBig = $vitItems->shift(); @endphp
                    <a class="nxb-split-big" href="{{ $vitBig['link'] }}">
                        <span class="nxb-split-media">
                            <img src="{{ $vitBig['image'] }}" alt="{{ $vitBig['title'] }}" loading="lazy" decoding="async">
                            @if($nxShowBadge && $vitBig['badge'] !== '')
                                <span class="nx-media-badge"><span class="nx-badge nx-badge--volt">{{ $vitBig['badge'] }}</span></span>
                            @endif
                            @if($vitBig['video'])
                                <span class="nx-video-play"><svg width="18" height="18"><use href="#i-play"/></svg></span>
                            @endif
                        </span>
                        <span class="nxb-split-body">
                            <span class="nxb-split-title">{{ $vitBig['title'] }}</span>
                            @if($vitBig['excerpt'] !== '')
                                <span class="nxb-split-ex">{{ \Illuminate\Support\Str::limit($vitBig['excerpt'], 130) }}</span>
                            @endif
                            @if($nxShowMeta && ($vitBig['read'] !== null || $vitBig['views'] !== null || $vitBig['date'] !== null))
                                <span class="nxb-split-meta">
                                    @if($vitBig['read'] !== null)<span><svg width="13" height="13"><use href="#i-clock"/></svg> {{ $vitBig['read'] }} دقیقه</span>@endif
                                    @if($vitBig['views'] !== null)<span><svg width="13" height="13"><use href="#i-eye"/></svg> {{ $vitBig['views'] }}</span>@endif
                                    @if($vitBig['date'] !== null)<span>{{ $vitBig['date'] }}</span>@endif
                                </span>
                            @endif
                        </span>
                    </a>
                @endif
                @if($vitItems->count())
                    <div class="nxb-split-side">
                        @foreach($vitItems as $vitItem)
                            <a class="nxb-split-row" href="{{ $vitItem['link'] }}">
                                <span class="nxb-split-thumb">
                                    <img src="{{ $vitItem['image'] }}" alt="{{ $vitItem['title'] }}" loading="lazy" decoding="async">
                                </span>
                                <span class="nxb-split-rbody">
                                    @if($nxShowBadge && $vitItem['badge'] !== '')
                                        <span class="nx-badge nx-badge--volt" style="width:max-content">{{ $vitItem['badge'] }}</span>
                                    @endif
                                    <span class="nxb-split-rt">{{ $vitItem['title'] }}</span>
                                    @if($nxShowMeta && ($vitItem['read'] !== null || $vitItem['views'] !== null))
                                        <span class="nxb-split-rmeta">
                                            @if($vitItem['read'] !== null)<span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ $vitItem['read'] }} دقیقه</span>@endif
                                            @if($vitItem['views'] !== null)<span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ $vitItem['views'] }}</span>@endif
                                        </span>
                                    @endif
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
