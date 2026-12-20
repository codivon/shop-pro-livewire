{{-- ============================================================
    NexusTheme — NB-13 موزاییک مقالات (کارت بزرگ ۲×۲ + خانه‌های کوچک) — فاز ۲۴
    ------------------------------------------------------------
    گرید ترکیبی تصویر-محور: اولین مقاله/آیتم = خانهٔ بزرگ ۲×۲ و بقیه
    خانه‌های ۱×۱ (پیش‌فرض ۶ خانه = مستطیل کامل). حالت دستی = آیتم‌های
    «امکانات قالب ← موزاییک مقالات (NB-13)» (آیتم اول = خانهٔ بزرگ).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'موزاییک مجله', 'MOSAIC', 'چیدمان ترکیبی تصویر-محور؛ اولین مقاله بزرگ‌تر از بقیه', route('front.articles.index'), 'همه مقالات');

    $nxSource    = (string) nexus_copt($widget, 'source', 'db');
    $nxCount     = max(2, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxSort      = (string) nexus_copt($widget, 'sort', 'latest') === 'mostviewed' ? 'mostviewed' : 'latest';
    $nxShowBadge = nexus_copt($widget, 'show_cat_badge', 'yes') === 'yes';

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
            'title'   => (string) $vitPost->title,
            'link'    => route('front.articles.show', ['slug' => $vitPost->slug ?? $vitPost->id]),
            'badge'   => (string) $vitCat,
            'excerpt' => trim(strip_tags((string) ($vitPost->short_description ?? ''))),
            'image'   => nexus_img($vitSrc, 960, 720),
            'views'   => $vitViewsTxt($vitPost->view ?? 0),
            'read'    => nexus_fa_num(max(1, (int) ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))),
            'video'   => ($vitPost->post_type ?? '') === 'video',
        ];
    };

    $vitFromEntry = function (array $vitEntry, int $vitIdx) use ($vitDemoImgs) {
        $vitImg = trim((string) ($vitEntry['image'] ?? ''));
        return [
            'title'   => trim((string) ($vitEntry['title'] ?? '')),
            'link'    => trim((string) ($vitEntry['link'] ?? '')) ?: route('front.articles.index'),
            'badge'   => trim((string) ($vitEntry['badge'] ?? '')),
            'excerpt' => trim((string) ($vitEntry['excerpt'] ?? '')),
            'image'   => $vitImg !== '' ? nexus_img($vitImg, 960, 720) : theme_asset($vitDemoImgs[$vitIdx % 4]),
            'views'   => null,
            'read'    => null,
            'video'   => false,
        ];
    };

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
        foreach ($vitQ->take($nxCount)->get() as $vitIdx => $vitPost) {
            $vitItems->push($vitFromPost($vitPost, $vitIdx));
        }
    }
    if ($vitItems->isEmpty()) {
        $vitPage = function_exists('theme_admin_page') ? theme_admin_page('nb13-posts-mosaic') : null;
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
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="موزاییک مقالات">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nxb-mosaic" data-reveal>
                @foreach($vitItems as $vitItem)
                    <a class="nxb-mosaic-item{{ $loop->first ? ' nxb-mosaic-item--big' : '' }}" href="{{ $vitItem['link'] }}">
                        <img src="{{ $vitItem['image'] }}" alt="{{ $vitItem['title'] }}" loading="lazy" decoding="async">
                        @if($nxShowBadge && $vitItem['badge'] !== '')
                            <span class="nx-media-badge"><span class="nx-badge nx-badge--volt">{{ $vitItem['badge'] }}</span></span>
                        @endif
                        @if($vitItem['video'] && $loop->first)
                            <span class="nx-video-play"><svg width="18" height="18"><use href="#i-play"/></svg></span>
                        @endif
                        <span class="nxb-mosaic-body">
                            <span class="nxb-mosaic-t">{{ $vitItem['title'] }}</span>
                            @if($loop->first && $vitItem['excerpt'] !== '')
                                <span class="nxb-mosaic-ex">{{ \Illuminate\Support\Str::limit($vitItem['excerpt'], 120) }}</span>
                            @endif
                            @if($vitItem['read'] !== null || $vitItem['views'] !== null)
                                <span class="nxb-mosaic-meta">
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
