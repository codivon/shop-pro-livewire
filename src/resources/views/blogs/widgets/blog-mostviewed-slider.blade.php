{{-- ============================================================
    VITRIN Theme — اسلایدر مطالب وبلاگ (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: اسکلت بخش با ریل (§3.1 کتاب ویجت‌ها)
    کارت مقاله: front::partials.blog-card — موتور اسلایدر:
    data-rail + data-dots + rail-btn (theme.js)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['blog_slider_posts'] + option('title'/'link'/'link_title')
    ============================================================ --}}
@php
    $variables        = get_widget($widget);
    $blogSliderPosts  = $variables['blog_slider_posts'] ?? collect();
    $blogSliderLink   = $widget->option('link') ?: route('front.articles.index');
@endphp

@if(count($blogSliderPosts))
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head" data-rail-scope>
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-trend"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'پربازدید ترین مطالب وبلاگ') }}</h2>
                        <div class="sec-sub">مطالبی که خوانندگان بیشتر دیده‌اند</div>
                    </div>
                </div>
                <div class="row g8">
                    @if($widget->option('link_title'))
                        <a class="sec-more" href="{{ $blogSliderLink }}">
                            {{ $widget->option('link_title') }}
                            <svg class="ic ic14"><use href="#i-chevl"/></svg>
                        </a>
                    @endif
                    <div class="dots" data-dots></div>
                    <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                    <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                </div>
            </div>

            <div class="rail pw-4" data-rail data-rail-scope>
                <div class="rail-track">
                    @foreach($blogSliderPosts as $post)
                        @include('front::partials.blog-card', ['post' => $post])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
