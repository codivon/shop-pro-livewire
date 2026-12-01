{{-- ============================================================
    VITRIN Theme — ویدیوهای وبلاگ (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: B-08 ویدیوهای مجله (grid gc3 از videocard)
    + پلی‌لیست قدیمی (سایدبار video-blog-item) به‌صورت ردیف‌های
    فشردهٔ newscard — فقط وقتی گرید پُر است (رفتار قدیمی d-none)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['video_grid_posts' / 'video_sidebar_posts']
      + option('title'/'link'/'link_title')
    ============================================================ --}}
@php
    $variables         = get_widget($widget);
    $videoGridPosts    = $variables['video_grid_posts'] ?? collect();
    $videoSidebarPosts = $variables['video_sidebar_posts'] ?? collect();
    $videosLink        = $widget->option('link') ?: route('front.articles.index');
@endphp

@if(count($videoGridPosts) || count($videoSidebarPosts))
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-video"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'آخرین ویدیوهای وبلاگ') }}</h2>
                        <div class="sec-sub">نقد و آموزش به زبان تصویر</div>
                    </div>
                </div>
                @if($widget->option('link_title'))
                    <a class="sec-more" href="{{ $videosLink }}">
                        {{ $widget->option('link_title') }}
                        <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            </div>

            {{-- گرید ویدیوها (B-08) --}}
            @if(count($videoGridPosts))
                <div class="grid gc3">
                    @foreach($videoGridPosts as $gridVideo)
                        <a class="videocard"
                           href="{{ route('front.articles.show', ['slug' => $gridVideo->slug]) }}"
                           aria-label="{{ $gridVideo->title }}">
                            <img src="{{ $gridVideo->image ? asset($gridVideo->image) : asset('/no-image-product.svg') }}"
                                 @if(! $loop->first) loading="lazy" decoding="async" @endif
                                 alt="{{ $gridVideo->title }}">
                            {{-- نشان نوع: ویدیو (پلی) / پادکست (هدفون) — فاز ۲۰۶ --}}
                            @if($gridVideo->post_type === 'video')
                                <span class="play"><svg class="ic ic20"><use href="#i-play"/></svg></span>
                            @elseif($gridVideo->post_type === 'podcast')
                                <span class="play"><svg class="ic ic20"><use href="#i-headphones"/></svg></span>
                            @endif
                            <div class="vt">
                                {{ $gridVideo->title }}
                                <span class="row g4 fs10 fw6 mt4" style="opacity:.75">
                                    <svg class="ic ic12"><use href="#i-calendar"/></svg>
                                    {{ jdate($gridVideo->created_at)->format('d F Y') }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- پلی‌لیست ویدیوها (سایدبار قدیمی) — فقط وقتی گرید پُر است --}}
            @if(count($videoGridPosts) && count($videoSidebarPosts))
                <div class="grid gc2 mt16">
                    @foreach($videoSidebarPosts as $sidebarVideo)
                        <a class="newscard"
                           href="{{ route('front.articles.show', ['slug' => $sidebarVideo->slug]) }}"
                           aria-label="{{ $sidebarVideo->title }}">
                            <img src="{{ $sidebarVideo->image ? asset($sidebarVideo->image) : asset('/no-image-product.svg') }}"
                                 loading="lazy" decoding="async"
                                 alt="{{ $sidebarVideo->title }}">
                            <div>
                                <div class="nt clamp2">
                                    @if($sidebarVideo->post_type === 'video')
                                        <svg class="ic ic12 gold"><use href="#i-play"/></svg>
                                    @elseif($sidebarVideo->post_type === 'podcast')
                                        <svg class="ic ic12 gold"><use href="#i-headphones"/></svg>
                                    @endif
                                    {{ $sidebarVideo->title }}
                                </div>
                                <div class="nd">
                                    <svg class="ic ic12"><use href="#i-calendar"/></svg>
                                    {{ jdate($sidebarVideo->created_at)->format('d F Y') }}
                                    <svg class="ic ic12 ms-auto red"><use href="#i-chevl"/></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
