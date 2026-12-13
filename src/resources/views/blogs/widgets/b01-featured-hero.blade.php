{{-- ============================================================
    VITRIN Theme — b01-featured-hero — بنر قهرمان صفحه با کارت اصلی + مینی
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitHeroPosts = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 1)) + max(0, (int) $widget->option('mini_count', 2))]);
            $vitMain = $vitHeroPosts->first();
            $vitMinis = $vitHeroPosts->slice(1, (int) $widget->option('mini_count', 2));
            $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
        @endphp
        @if($vitMain)
            <div class="feat-hero">
                <a href="{{ vitrin_article_url($vitMain) }}" class="feat-main">
                    <img src="{{ $vitMain->image ? vitrin_img($vitMain->image, 800, 800) : theme_asset('img/blog/hero1.jpg') }}" alt="{{ $vitMain->title }}">
                    <span class="shade"></span>
                    <div class="fbody">
                        <div class="ftags">
                            @foreach($vitMain->categories->take(2) as $vitCat)
                                <span class="ftag">{{ $vitCat->title }}</span>
                            @endforeach
                        </div>
                        <h2 class="ftitle">{{ $vitMain->title }}</h2>
                        <div class="fmeta">
                            @php $vitAuthor = $vitMain->author ?? $vitMain->admin; @endphp
                            <span class="m"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitMain) }}">{{ mb_substr($vitAuthor->full_name ?? '?', 0, 1) }}</span> {{ $vitAuthor->full_name ?? '' }}</span>
                            <span class="m"><svg class="ic ic14"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitMain)) }} دقیقه</span>
                            <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ vitrin_views_fmt((int)($vitMain->view ?? 0)) }}</span>
                        </div>
                    </div>
                </a>
                @if($vitMinis->count())
                    <div class="feat-side">
                        @foreach($vitMinis as $vitMini)
                            <a href="{{ vitrin_article_url($vitMini) }}" class="feat-mini">
                                <img src="{{ $vitMini->image ? vitrin_img($vitMini->image, 320, 320) : theme_asset('img/blog/news.jpg') }}" alt="{{ $vitMini->title }}">
                                <span class="shade"></span>
                                <div class="ft">{{ $vitMini->title }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
