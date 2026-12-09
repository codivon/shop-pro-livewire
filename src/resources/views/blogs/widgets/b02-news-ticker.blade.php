{{-- ============================================================
    VITRIN Theme — B-02 نوار اخبار (News Ticker)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — ticker + marquee-wrap + marquee-track
    داده:    vitrin_widget_posts($widget) — عناوین مقالات
    آپشن‌ها: title, bg_style, container, mt, mb, source, post_type,
    count, speed, direction, show_date, show_cat_badge, show_timestamp
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitPosts = vitrin_widget_posts($widget);
    $vitSpeed = $widget->option('speed', 'normal');
    $vitSpeedMap = ['slow' => '60s', 'normal' => '40s', 'fast' => '25s'];
    $vitDur = $vitSpeedMap[$vitSpeed] ?? '40s';
    $vitDir = $widget->option('direction', 'rtl');
    $vitShowDate = $widget->option('show_date', 'no') === 'yes';
    $vitShowCat = $widget->option('show_cat_badge', 'no') === 'yes';
    $vitTitle = trim($widget->option('title', ''));
    $vitLabel = $vitTitle !== '' ? $vitTitle : 'داغ‌ترین‌ها';
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <div class="ticker" data-speed="{{ $vitDur }}" data-dir="{{ $vitDir }}">
            <div class="tlabel"><svg class="ic ic14"><use href="#i-zap"/></svg> {{ $vitLabel }}</div>
            <div class="marquee-wrap grow">
                <div class="marquee-track" style="animation-duration:{{ $vitDur }};animation-direction:{{ $vitDir === 'ltr' ? 'reverse' : 'normal' }}">
                    @foreach([$vitPosts, $vitPosts] as $vitBatch)
                        @foreach($vitBatch as $vitPost)
                            <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                                {{ $vitPost->title }}
                                @if($vitShowCat && ($vitPost->category->title ?? null)) <span class="ccnt">{{ $vitPost->category->title }}</span> @endif
                                @if($vitShowDate) <span class="fs10 sub">{{ jdate($vitPost->created_at)->format('d F') }}</span> @endif
                            </a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
