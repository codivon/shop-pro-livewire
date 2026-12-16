{{-- ============================================================
    NexusTheme — NB-06 ویدیوهای مجله (سکشن «ویدیوهای مجله»)
    ------------------------------------------------------------
    مارک‌آپ عیناً: گرید nx-vid-grid از nx-video-card (تصویر + دکمهٔ
    play + مدت + بج + عنوان + بازدید). منبع: مقالات ویدیویی یا
    آخرین مقالات. مدت زمان = زمان مطالعهٔ مقاله.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'ویدیوهای مجله', 'TV', 'بازکردن جعبه، تست و مصاحبه‌های اختصاصی', route('front.articles.index'), 'همه ویدیوها', false);
    $nxSource = (string) nexus_copt($widget, 'source', 'video');
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 3) ?: 3);

    $nxPosts = nexus_widget_posts($widget, ['count' => $nxCount * 3]);
    if ($nxSource === 'video') {
        $nxVideoPosts = $nxPosts->filter(fn ($p) => in_array(($p->post_type ?? ''), ['video', 'podcast']));
        if ($nxVideoPosts->count() >= 1) {
            $nxPosts = $nxVideoPosts;
        }
    }
    $nxPosts = $nxPosts->take($nxCount);
@endphp
@if(count($nxPosts))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="ویدیوهای مجله">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nx-vid-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px">
                @foreach($nxPosts as $nxPost)
                    @php
                        $nxReadMin = max(1, (int) ceil(str_word_count(strip_tags((string) ($nxPost->content ?? ''))) / 200));
                        $nxDur = sprintf('%02d:00', min(59, $nxReadMin));
                        $nxCat = $nxPost->category->title ?? ($nxPost->categories->first()->title ?? null);
                        $nxViews = nexus_fa_num((string) nexus_views_fmt((int) ($nxPost->view ?? 0))) . ' بازدید';
                        $nxImg = $nxPost->image ? asset($nxPost->image) : theme_asset('img/monitor.jpg');
                    @endphp
                    <article class="nx-video-card" data-reveal>
                        <div class="nx-video-thumb">
                            <a href="{{ nexus_article_url($nxPost) }}" aria-label="{{ $nxPost->title }}">
                                <img src="{{ $nxImg }}" alt="{{ $nxPost->image_alt ?: $nxPost->title }}" loading="lazy">
                            </a>
                            <span class="nx-video-play"><svg width="20" height="20"><use href="#i-play"/></svg></span>
                            <span class="nx-video-dur">{{ nexus_fa_num($nxDur) }}</span>
                        </div>
                        <div class="nx-video-body">
                            @if($nxCat)
                                <span class="nx-badge nx-badge--amber" style="width:max-content">{{ $nxCat }}</span>
                            @endif
                            <h3><a href="{{ nexus_article_url($nxPost) }}">{{ $nxPost->title }}</a></h3>
                            <div class="nx-post-meta"><span><svg><use href="#i-eye"/></svg> {{ $nxViews }}</span></div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
