{{-- ============================================================
    NexusTheme — NB-02 مقاله شاخص (سکشن «مقاله شاخص هفته»)
    ------------------------------------------------------------
    مارک‌آپ عیناً: nx-post-hero با تصویر تمام، بج، عنوان بزرگ، توضیح،
    دکمهٔ مطالعه و متادیتا. منبع: مقالهٔ شاخص مجله یا فهرست دستی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxHeight = max(220, (int) nexus_copt($widget, 'height', 430) ?: 430);
    $nxShowMeta = nexus_copt($widget, 'show_meta', 'yes') === 'yes';
    $nxCta = trim((string) nexus_copt($widget, 'cta_text', 'مطالعه مقاله'));

    $nxData = null;
    if ($nxSource === 'db') {
        $nxPosts = nexus_widget_posts($widget, ['count' => 1]);
        $nxPost = $nxPosts->first();
        if ($nxPost) {
            $nxReadMin = max(1, (int) ceil(str_word_count(strip_tags((string) ($nxPost->content ?? ''))) / 200));
            $nxViews = (int) ($nxPost->view ?? 0);
            $nxData = [
                'image'  => $nxPost->image ? asset($nxPost->image) : theme_asset('img/blog-1.jpg'),
                'badge'  => $nxPost->category->title ?? trim((string) nexus_copt($widget, 'badge_text', 'داغ این هفته')),
                'title'  => $nxPost->title,
                'desc'   => nexus_excerpt($nxPost, 30),
                'link'   => nexus_article_url($nxPost),
                'author' => $nxPost->author->full_name ?? ($nxPost->author->name ?? null),
                'date'   => nexus_fa_num(jdate($nxPost->created_at)->format('d F Y')),
                'read'   => nexus_fa_num($nxReadMin) . ' دقیقه',
                'views'  => nexus_fa_num((string) nexus_views_fmt($nxViews)) . ' بازدید',
            ];
        }
    }
    if ($nxData === null) {
        /* فاز ۲۰ — اولویت تصویر: آدرس URL (خارجی/داخلی) > فایل آپلودی > پیش‌فرض قالب */
        $nxManualImgUrl = trim((string) nexus_copt($widget, 'manual_image_url', ''));
        if ($nxManualImgUrl === '') {
            $nxManualImg = trim((string) nexus_copt($widget, 'manual_image', ''));
            $nxManualImgUrl = $nxManualImg !== '' ? nexus_media_url($nxManualImg) : theme_asset('img/blog-1.jpg');
        }
        $nxData = [
            'image'  => $nxManualImgUrl,
            'badge'  => trim((string) nexus_copt($widget, 'manual_badge', '')),
            'title'  => trim((string) nexus_copt($widget, 'manual_title', '')),
            'desc'   => trim((string) nexus_copt($widget, 'manual_desc', '')),
            'link'   => trim((string) nexus_copt($widget, 'manual_link', '')),
            'author' => null,
            'date'   => null,
            'read'   => null,
            'views'  => null,
        ];
    }
@endphp
@if($nxData['title'] !== '')
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مقاله شاخص هفته">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-post-hero" data-reveal="zoom" style="min-height:{{ $nxHeight }}px">
                <img src="{{ $nxData['image'] }}" alt="{{ $nxData['title'] }}" loading="eager">
                <div>
                    @if($nxData['badge'] !== '')
                        <span class="nx-badge nx-badge--volt" style="width:max-content"><svg width="11" height="11"><use href="#i-zap"/></svg> {{ $nxData['badge'] }}</span>
                    @endif
                    <h2 style="font-size:clamp(24px,3.6vw,42px);font-weight:900;line-height:1.5;margin-top:12px;max-width:760px">
                        <a href="{{ $nxData['link'] }}">{{ $nxData['title'] }}</a>
                    </h2>
                    @if($nxData['desc'] !== '')
                        <p style="color:rgba(255,255,255,.82);font-size:13.5px;margin-top:10px;max-width:640px;line-height:2">{{ $nxData['desc'] }}</p>
                    @endif
                    <div class="flex aic g12 mt16" style="flex-wrap:wrap">
                        @if($nxCta !== '')
                            <a href="{{ $nxData['link'] }}" class="nx-btn nx-btn--primary nx-btn--sm">{{ $nxCta }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
                        @endif
                        @if($nxShowMeta && ($nxData['author'] || $nxData['date']))
                            <span class="nx-post-meta" style="border-top:0;padding-top:0;margin-top:0;color:rgba(255,255,255,.75)">
                                @if($nxData['author'])<span>{{ $nxData['author'] }}</span>@endif
                                @if($nxData['date'])<span>{{ $nxData['date'] }}</span>@endif
                                @if($nxData['read'])<span><svg><use href="#i-clock"/></svg> {{ $nxData['read'] }}</span>@endif
                                @if($nxData['views'])<span><svg><use href="#i-eye"/></svg> {{ $nxData['views'] }}</span>@endif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
