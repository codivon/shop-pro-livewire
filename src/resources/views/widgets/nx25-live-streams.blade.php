{{-- ============================================================
    NexusTheme — NX-25 استریمرهای زنده (LIVE)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ + nx-rail از nx-stream-card با
    بج LIVE، شمارندهٔ بینندهٔ زنده (data-stream-viewers) و متن.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'استریمرها، همین حالا زنده', 'LIVE NOW', 'پخش‌های امشب — برو تماشا کن', '/blog', 'همه‌ی پخش‌ها', true);
    $nxRailId = 'nxStream' . ($widget->id ?? uniqid());

    /* فاز ۹ — منبع پخش‌ها: مقالات ویدیویی واقعی مجله؛ اسلات‌های دستی حذف شدند */
    $nxSlots = [];
    $nxStreamPosts = nexus_widget_posts($widget, [
        'post_type' => 'video',
        'count'     => max(1, (int) nexus_copt($widget, 'count', 4) ?: 4),
    ]);
    foreach ($nxStreamPosts as $nxStreamPost) {
        $nxSlots[] = [
            'image' => $nxStreamPost->image ? nexus_img($nxStreamPost->image, 640, 400) : theme_asset('img/esports.jpg'),
            'title' => $nxStreamPost->title,
            'sub'   => nexus_views_fmt($nxStreamPost->view) . ' بازدید',
            'link'  => nexus_article_url($nxStreamPost),
        ];
    }
@endphp
@if(count($nxSlots))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="استریم‌های زنده">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
            <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxSlots as $nxSlot)
                    <article class="nx-stream-card">
                        <div class="nx-stream-thumb">
                            <img src="{{ $nxSlot['image'] }}" alt="{{ $nxSlot['title'] }}" loading="lazy">
                            <span class="nx-live-badge"><i></i>LIVE</span>
                            <span class="nx-stream-viewers" data-stream-viewers>۰ بیننده</span>
                        </div>
                        <div class="nx-stream-body"><b>{{ $nxSlot['title'] }}</b>@if($nxSlot['sub'] !== '')<span>{{ $nxSlot['sub'] }}</span>@endif</div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
