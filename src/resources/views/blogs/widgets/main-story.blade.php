{{-- ============================================================
    VITRIN Theme — استوری‌های اصلی (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: حباب‌های استوری روی ریل (pw-6) + پخش‌کنندهٔ
    مودال سبک قالب (بدون بوت‌استرپ — اسکریپت اختصاصی سبک در @push).
    منطق قدیمی ۱۰۰٪ حفظ شده:
      • $variables['main_story'] از رجیستری ویجت استوری
      • کوکی story_seen → کلاس unActive روی حباب‌های دیده‌شده
      • فیلتر expiry_date > now()
      • مدت‌زمان: تصویر = duration*1000 یا پیش‌فرض ۱۰۰۰۰ / ویدیو = ۰
      • روت‌های قدیمی: front.setStorySeen / front.setStoryInteraction /
        front.setStoryLike (data-action ها مثل قبل)
      • لایک/نظر، لینک ویجت (liveWidget) و باکس محصول استوری
    ============================================================ --}}
@push('styles')
    <style>
        /* ---------- استایل اختصاصی ویجت استوری (کلاس‌های قالب ویترین) ---------- */
        .storyItem { cursor: pointer; }
        .storyItem .cimg { position: relative; overflow: hidden; }
        .storyItem .cimg::after { content: ""; position: absolute; inset: -4px; border-radius: 50%; border: 3px solid var(--red); transition: border-color .25s; }
        .storyItem.unActive .cimg::after { border-color: var(--line); }
        .storyItem.unActive .cimg img { opacity: .45; }

        .vit-story-modal { position: fixed; inset: 0; z-index: 1200; display: none; }
        .vit-story-modal.on { display: block; }
        .vit-story-modal .story-backdrop { position: absolute; inset: 0; background: rgba(15,10,18,.75); backdrop-filter: blur(4px); }
        .vit-story-modal .story-stage { position: relative; width: min(420px, 94vw); height: min(760px, 92vh); margin: 4vh auto; border-radius: 24px; overflow: hidden; background: var(--grad-dark); color: #fff; }

        .vit-story-modal .story-slide { display: none; position: absolute; inset: 0; flex-direction: column; }
        .vit-story-modal .story-slide.active { display: flex; }

        .story-header { display: flex; align-items: center; gap: 10px; padding: 14px 16px; }
        .story-progress-bars { display: flex; gap: 4px; flex: 1; }
        .story-progress-bars .progress-bar-item { flex: 1; height: 3px; border-radius: 99px; background: rgba(255,255,255,.25); overflow: hidden; }
        .story-progress-bars .progress-bar-fill { display: block; height: 100%; width: 0; background: #fff; transition: width .1s linear; }
        .story-counter { font-size: 10px; font-weight: 700; color: rgba(255,255,255,.75); white-space: nowrap; }
        .story-header .user-info { display: flex; align-items: center; gap: 8px; }
        .story-header .user-avatar { width: 34px; height: 34px; border-radius: 50%; overflow: hidden; background: rgba(255,255,255,.12); display: grid; place-items: center; flex-shrink: 0; }
        .story-header .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .story-header .user-name { font-size: 12px; font-weight: 800; }
        .story-header .story-time { font-size: 10px; color: rgba(255,255,255,.6); }
        .story-header .close-story { border: 0; background: rgba(255,255,255,.12); color: #fff; width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; cursor: pointer; flex-shrink: 0; }

        .story-content { position: relative; flex: 1; overflow: hidden; background: #000; }
        .story-content .story-video-player, .story-content .story-image { width: 100%; height: 100%; object-fit: contain; display: block; }
        .story-content.story-content-with-video .story-video-player, .story-content.story-content-with-video .story-image { height: calc(100% - 92px); }
        .story-video-sound { position: absolute; top: 12px; inset-inline-end: 12px; width: 34px; height: 34px; border-radius: 50%; background: rgba(255,255,255,.18); color: #fff; display: grid; place-items: center; cursor: pointer; }
        .story-video-sound.muted { opacity: .5; }

        .story-footer { padding: 12px 16px 16px; background: linear-gradient(to top, rgba(0,0,0,.55), transparent); }
        .story-likes-comments { list-style: none; display: flex; align-items: center; gap: 16px; margin: 0; padding: 0; }
        .story-likes-comments li { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 800; cursor: pointer; color: #fff; }
        .story-likes-comments .story-likes.liked .ic { color: var(--red); fill: var(--red); }
        .story-widget-area { display: inline-flex; align-items: center; gap: 6px; margin-top: 10px; padding: 7px 12px; border-radius: 12px; background: rgba(255,255,255,.12); color: #fff; font-size: 11px; font-weight: 800; text-decoration: none; }
        .story-product { margin-top: 10px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15); border-radius: 16px; }
        .story-product > a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; color: #fff; text-decoration: none; }
        .story-product .image { width: 54px; height: 54px; border-radius: 12px; overflow: hidden; flex-shrink: 0; background: #fff; }
        .story-product .image img { width: 100%; height: 100%; object-fit: contain; }
        .story-product .meta { display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1; }
        .story-product .title { font-size: 11.5px; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .story-product .discount-percent { background: var(--red); color: #fff; border-radius: 8px; font-size: 10px; font-weight: 900; padding: 1px 7px; width: fit-content; }
        .story-product .product-colors { list-style: none; display: flex; gap: 4px; margin: 0; padding: 0; }
        .story-product .product-colors li { width: 14px; height: 14px; border-radius: 50%; border: 2px solid rgba(255,255,255,.5); }
        .story-product .product-price-now { font-size: 12px; font-weight: 900; }

        .story-nav { position: absolute; top: 50%; transform: translateY(-50%); z-index: 5; width: 34px; height: 34px; border-radius: 50%; border: 0; background: rgba(255,255,255,.16); color: #fff; display: grid; place-items: center; cursor: pointer; }
        .story-nav-prev { inset-inline-start: -52px; }
        .story-nav-next { inset-inline-end: -52px; }
        @media (max-width: 560px) { .story-nav { display: none; } }
    </style>
@endpush

@php
    $variables = get_widget($widget);
    $stories   = $variables['main_story'];

    /* حباب‌های دیده‌شده — از کوکی story_seen (منطق قدیمی) */
    $storySeen = Illuminate\Support\Facades\Cookie::get('story_seen');
    $storySeen = json_decode($storySeen, true);
    if(empty($storySeen)){
        $storySeen = [];
    }
@endphp

@if ($stories->count())

    {{-- حباب‌های استوری روی ریل قالب ویترین --}}
    <section class="sec reveal">
        <div class="wrap">
            @if($widget->option('title'))
                <div class="sec-head">
                    <div class="row g10">
                        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-play"/></svg></span>
                        <div><h2 class="sec-title">{{ $widget->option('title') }}</h2></div>
                    </div>
                </div>
            @endif

            <div class="rail pw-6" data-rail data-rail-scope>
                <div class="rail-track allStoryIndex"
                     data-action="{{ route('front.setStorySeen') }}"
                     data-action-interaction="{{ route('front.setStoryInteraction') }}">
                    @foreach ($stories as $story)
                        @if($story->expiry_date > now())
                            <div data-story-open id="{{ $story->id }}"
                                 class="catcircle storyItem @if(in_array($story->id, $storySeen)) unActive @endif">
                                <span class="cimg">
                                    <img src="{{ $story->cover_image ? asset($story->cover_image) : asset('/no-image-product.svg') }}"
                                         alt="{{ $story->title }}" loading="lazy" decoding="async"
                                         style="width:100%;height:100%;object-fit:cover">
                                </span>
                                <span class="clabel">{{ \Illuminate\Support\Str::limit($story->title, 35) }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- پخش‌کنندهٔ استوری (مودال سبک قالب ویترین — بدون بوت‌استرپ) --}}
    <div class="vit-story-modal" id="story-modal" aria-hidden="true">
        <div class="story-backdrop" data-story-close></div>
        <div class="story-stage">

            @foreach($stories as $index => $story)
                @if($story->expiry_date > now())
                    @php
                        $storyDuration = 10000;
                        if($story->type != 'video' && !empty($story->duration)) {
                           $storyDuration = $story->duration * 1000;
                        } elseif($story->type == 'video') {
                             $storyDuration = 0;
                        }
                    @endphp
                    <div class="story-slide {{ $loop->first ? 'active' : '' }}" id="story-{{ $story->id }}"
                         data-story-id="{{ $story->id }}" data-duration="{{ $storyDuration }}"
                         data-type="{{ $story->type }}">

                        <div class="story-header">
                            <div class="story-progress-bars" data-story-id="{{ $story->id }}"></div>
                            <div class="story-counter">{{ vitrin_fa_num($index + 1) }} / {{ vitrin_fa_num(count($stories)) }}</div>

                            <div class="user-info">
                                <div class="user-avatar">
                                    @if($story->cover_image)
                                        <img src="{{ asset($story->cover_image) }}" alt="avatar">
                                    @else
                                        <svg class="ic ic18"><use href="#i-store"/></svg>
                                    @endif
                                </div>
                                <div class="user-details">
                                    <div class="user-name">{{ $story->title }}</div>
                                    <div class="story-time">{{ $story->updated_at ? $story->updated_at->diffForHumans() : 'چند لحظه پیش' }}</div>
                                </div>
                            </div>

                            <button class="close-story" data-story-close type="button" aria-label="بستن">
                                <svg class="ic ic16"><use href="#i-x"/></svg>
                            </button>
                        </div>

                        <div class="story-content {{ $story->product_id ? 'story-content-with-video' : '' }}">
                            @if($story->type == "video")
                                <video id="video-{{ $story->id }}" controls playsinline class="story-video-player" preload="metadata">
                                    <source src="{{ $story->video }}" type="video/mp4">
                                </video>
                                <div class="story-video-sound" data-story-id="{{ $story->id }}" role="button" aria-label="صدا">
                                    <svg class="ic ic16"><use href="#i-headphones"/></svg>
                                </div>
                            @else
                                <img class="story-image" src="{{ asset($story->image) }}"
                                     alt="{{ $story->title ?: $story->image }}">
                            @endif
                        </div>

                        <div class="story-footer">
                            <ul class="story-likes-comments {{ $story->product_id ? 'with-product' : '' }}">
                                @if($story->active_likes)
                                    <li class="story-likes {{ $story->isLikedByUser() ? 'liked' : '' }}"
                                        data-action="{{ route('front.setStoryLike') }}" role="button">
                                        <svg class="ic ic16"><use href="#i-heart"/></svg>
                                        <span>{{ vitrin_fa_num($story->likes_count) }}</span>
                                    </li>
                                @endif
                                @if($story->active_comments)
                                    <li class="story-comments">
                                        <svg class="ic ic16"><use href="#i-chat"/></svg>
                                        <span>{{ vitrin_fa_num(0) }}</span>
                                    </li>
                                @endif
                            </ul>

                            @if($story->widget_title and $story->widget_link)
                                <a href="{{ $story->widget_link }}" target="_blank" rel="noopener" id="liveWidget"
                                   class="story-widget-area {{ $story->product_id ? 'above-product' : '' }}">
                                    <span id="liveWidgetTitle">{{ $story->widget_title }}</span>
                                    <svg class="ic ic14"><use href="#i-link"/></svg>
                                </a>
                            @endif

                            @if($story->product_id)
                                @php
                                    $product = $story->product;
                                    $color = $product->getPrices()->first()->get_attributes()->first();
                                    $product = [
                                        'link' => route('front.products.show', ['product' => $story->product]),
                                        'title' => $product->title,
                                        'price' => vitrin_fa_num(number_format($product->getPrices()->first()->discount_price)) . ' تومان ',
                                        'discount' => $product->getPrices()->first()->discount ? vitrin_fa_num($product->getPrices()->first()->discount . '%') : '',
                                        'image' => asset($product->image),
                                        'color' => [
                                            'name' => $color->name,
                                            'value' => $color->value,
                                        ]
                                    ];
                                @endphp
                                <div class="story-product">
                                    <a href="{{ $product['link'] }}" target="_blank" rel="noopener">
                                        <span class="image"><img src="{{ $product['image'] }}" alt="{{ $product['title'] }}"></span>
                                        <span class="meta">
                                            <span class="title" title="{{ $product['title'] }}">{{ $product['title'] }}</span>
                                            @if($product['discount'] != "")
                                                <span class="discount-percent">{{ $product['discount'] }}</span>
                                            @endif
                                            <span class="row between w100">
                                                <ul class="product-colors">
                                                    <li title="{{ $product['color']['name'] }}" style="background-color: {{ $product['color']['value'] }};"></li>
                                                </ul>
                                                <span class="product-price-now">{{ $product['price'] }}</span>
                                            </span>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>

                    </div>
                @endif
            @endforeach

            @if(count($stories) > 1)
                <button class="story-nav story-nav-prev" type="button" aria-label="قبلی">
                    <svg class="ic ic18"><use href="#i-chevr"/></svg>
                </button>
                <button class="story-nav story-nav-next" type="button" aria-label="بعدی">
                    <svg class="ic ic18"><use href="#i-chevl"/></svg>
                </button>
            @endif

        </div>
    </div>

@endif

@push('scripts')
    <script>
        /* ============================================================
           پخش‌کنندهٔ استوری قالب ویترین — اسکریپت اختصاصی ویجت
           (جایگزین main-story.js/story-player.js تم قبلی؛ بدون jQuery
           و بدون بوت‌استرپ. روت‌ها و data-action های قدیمی حفظ شده‌اند.)
           ============================================================ */
        (function () {
            'use strict';

            var modal  = document.getElementById('story-modal');
            var scope  = document.querySelector('.allStoryIndex');
            if (!modal || !scope) return;

            var slides   = Array.prototype.slice.call(modal.querySelectorAll('.story-slide'));
            var bubbles  = Array.prototype.slice.call(scope.querySelectorAll('.storyItem'));
            if (!slides.length) return;

            var seenUrl    = scope.getAttribute('data-action') || '';
            var currentIdx = 0;
            var timer      = null;
            var elapsed    = 0;
            var seenInSession = {};

            function csrfToken() {
                var meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.getAttribute('content') : '';
            }
            function fa(n) {
                return String(n).replace(/[0-9]/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; }).replace(/,/g, '٬');
            }
            function post(url, data) {
                if (!url) return;
                var body = new FormData();
                Object.keys(data).forEach(function (k) { body.append(k, data[k]); });
                body.append('_token', csrfToken());
                fetch(url, {
                    method: 'POST',
                    body: body,
                    headers: { 'X-CSRF-TOKEN': csrfToken(), 'X-Requested-With': 'XMLHttpRequest' }
                }).catch(function () { /* خطای شبکه بی‌صدا — مثل قبل */ });
            }

            function markSeen(storyId) {
                if (seenInSession[storyId]) return;
                seenInSession[storyId] = true;
                var bubble = document.getElementById(storyId);
                if (bubble && bubble.classList.contains('storyItem')) bubble.classList.add('unActive');
                post(seenUrl, { story_id: storyId });
            }

            function videoOf(slide) { return slide.querySelector('video'); }

            function buildBars(slide) {
                var wrap = slide.querySelector('.story-progress-bars');
                if (!wrap) return;
                wrap.innerHTML = '';
                var current = slides.indexOf(slide);
                slides.forEach(function (s, i) {
                    var item = document.createElement('span');
                    item.className = 'progress-bar-item';
                    var fill = document.createElement('span');
                    fill.className = 'progress-bar-fill';
                    fill.style.width = (i < current ? '100%' : '0%');
                    item.appendChild(fill);
                    wrap.appendChild(item);
                });
            }

            function stopTimer() { if (timer) { clearInterval(timer); timer = null; } }

            function pauseVideos() {
                slides.forEach(function (s) { var v = videoOf(s); if (v && !v.paused) v.pause(); });
            }

            function goNext() { show(currentIdx + 1); }
            function goPrev() { show(currentIdx - 1); }

            function show(i) {
                stopTimer();
                pauseVideos();
                currentIdx = (i + slides.length) % slides.length;
                slides.forEach(function (s, j) { s.classList.toggle('active', j === currentIdx); });

                var slide = slides[currentIdx];
                var storyId = slide.getAttribute('data-story-id');
                if (storyId) markSeen(storyId);
                buildBars(slide);

                var video = videoOf(slide);
                if (video) {
                    /* استوری ویدیویی: پیشرفت با خود ویدیو (data-duration = ۰ — رفتار قدیمی) */
                    video.muted = slide.__muted || false;
                    var play = video.play();
                    if (play && play.catch) play.catch(function () {});
                    timer = setInterval(function () {
                        if (video.duration && isFinite(video.duration) && video.duration > 0) {
                            paint(slide, (video.currentTime / video.duration) * 100);
                        }
                    }, 200);
                    video.addEventListener('ended', goNext, { once: true });
                } else {
                    elapsed = 0;
                    var duration = parseInt(slide.getAttribute('data-duration'), 10) || 10000;
                    timer = setInterval(function () {
                        elapsed += 100;
                        if (elapsed >= duration) { goNext(); return; }
                        paint(slide, (elapsed / duration) * 100);
                    }, 100);
                }
            }

            function paint(slide, pct) {
                var bars = slide.querySelectorAll('.progress-bar-fill');
                var active = bars[slides.indexOf(slide)];
                if (active) active.style.width = Math.min(pct, 100) + '%';
            }

            function openModal(startIdx) {
                modal.classList.add('on');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                show(typeof startIdx === 'number' ? startIdx : 0);
            }
            function closeModal() {
                stopTimer();
                pauseVideos();
                modal.classList.remove('on');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            /* کلیک روی حباب‌ها (مثل منطق قدیمی storyItem) */
            bubbles.forEach(function (bubble) {
                bubble.addEventListener('click', function () {
                    var slide = document.getElementById('story-' + bubble.id);
                    openModal(slide ? slides.indexOf(slide) : 0);
                });
            });

            /* بستن */
            modal.querySelectorAll('[data-story-close]').forEach(function (el) {
                el.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.classList.contains('on')) closeModal();
            });

            /* قبلی/بعدی */
            var navPrev = modal.querySelector('.story-nav-prev');
            var navNext = modal.querySelector('.story-nav-next');
            if (navPrev) navPrev.addEventListener('click', goPrev);
            if (navNext) navNext.addEventListener('click', goNext);

            /* صدا ویدیو */
            modal.querySelectorAll('.story-video-sound').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var slide = btn.closest('.story-slide');
                    var video = slide ? videoOf(slide) : null;
                    if (!video) return;
                    video.muted = !video.muted;
                    slide.__muted = video.muted;
                    btn.classList.toggle('muted', video.muted);
                });
            });

            /* لایک — همان اندپوینت و پیلود قدیمی (story_id + is_liked) */
            modal.querySelectorAll('.story-likes').forEach(function (like) {
                like.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (like.classList.contains('loading')) return;
                    like.classList.add('loading');
                    var slide  = like.closest('.story-slide');
                    var storyId = slide ? slide.getAttribute('data-story-id') : '';
                    var span    = like.querySelector('span');
                    var wasLiked = like.classList.contains('liked');
                    var count = parseInt((span.textContent || '0').replace(/[۰-۹]/g, function (c) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(c); }), 10) || 0;
                    like.classList.toggle('liked', !wasLiked);
                    span.textContent = fa(Math.max(0, count + (wasLiked ? -1 : 1)));

                    var body = new FormData();
                    body.append('story_id', storyId);
                    body.append('is_liked', wasLiked ? 0 : 1);
                    body.append('_token', csrfToken());
                    fetch(like.getAttribute('data-action'), {
                        method: 'POST',
                        body: body,
                        headers: { 'X-CSRF-TOKEN': csrfToken(), 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(function (r) { return r.json(); }).then(function (res) {
                        if (res && res.success && res.data && typeof res.data.likes_count !== 'undefined') {
                            span.textContent = fa(res.data.likes_count);
                        }
                    }).catch(function () {}).finally(function () {
                        like.classList.remove('loading');
                    });
                });
            });
        })();
    </script>
@endpush
