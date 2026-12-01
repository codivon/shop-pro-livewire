{{-- ============================================================
    VITRIN Theme — هدر وبلاگ (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: سایدبار B-18 (جستجو) + B-19 (دسته‌های مجله)
    + ستون اصلی B-01 (feat-hero: بنرها + خبرهای داغ)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['blog_header_categories' / 'blog_header_banners' / 'blog_header_news']
      option('show_search') / option('show_categories')
      بنرها از گروه‌های تکی/دوتایی/سه‌تایی/چهارتایی (فاز ۲۰۶)
    ============================================================ --}}
@php
    $variables            = get_widget($widget);
    $blogHeaderCategories = $variables['blog_header_categories'] ?? collect();
    $blogHeaderBanners    = $variables['blog_header_banners'] ?? collect();
    $blogHeaderNews       = $variables['blog_header_news'] ?? collect();

    /* آیکون‌های چرخشی فهرست دسته‌بندی‌ها (جفت رنگ/آیکون اسپرایت قالب ویترین) */
    $blogCatIcons = [
        ['red', 'book'], ['gold', 'star'], ['orange', 'news'], ['violet', 'layers'],
        ['teal', 'bulb'], ['green', 'compass'], ['pink', 'home'], ['red', 'tag'],
    ];

    /* ستون چپ (بنر + خبرهای داغ) — شرط هم‌ترازی سایدبار */
    $blogHeaderHasLeft = count($blogHeaderBanners) || count($blogHeaderNews);
    $blogHeaderHasSide = $widget->option('show_search', 'yes') === 'yes'
        || ($widget->option('show_categories', 'yes') === 'yes' && count($blogHeaderCategories));

    /* ستون‌بندی گرید بنر بر اساس تعداد (دوتایی: کنار هم، چهارتایی: ۴ ستون) */
    $blogBannerGrid = [
        1 => 'col g14',
        2 => 'b2grid',
        3 => 'b3grid',
        4 => 'grid gc4',
    ][min(count($blogHeaderBanners), 4)] ?? 'col g14';
@endphp

@if($blogHeaderHasSide || $blogHeaderHasLeft)
    <section class="sec reveal">
        <div class="wrap">
            {{-- چیدمان سایدبار+اصلی فقط وقتی سایدبار وجود دارد (در نبود سایدبار، ستون اصلی تمام‌عرض می‌شود — رفتار قدیمی) --}}
            <div class="{{ $blogHeaderHasSide ? 'cat-layout' : 'col g16' }}">

                {{-- سایدبار: جستجو + دسته‌بندی‌ها --}}
                @if($blogHeaderHasSide)
                    <aside class="col g16">

                        @if($widget->option('show_search', 'yes') === 'yes')
                            {{-- B-18 : جستجوی مقالات (فرم واقعی قدیمی) --}}
                            <div class="swidget">
                                <label class="stitle" for="blog-header-search">
                                    <svg class="ic ic16 red"><use href="#i-search"/></svg> جستجوی مقالات
                                </label>
                                <form action="{{ route('front.articles.index') }}" method="get" role="search">
                                    <div class="pos-rel">
                                        <input type="text" id="blog-header-search" name="search"
                                               value="{{ request('search') }}" placeholder="جستجوی مقالات ..."
                                               class="inp" style="padding-inline-start:42px"
                                               aria-label="جستجوی مقالات">
                                        <svg class="ic ic18 sub pos-abs" style="top:14px;inset-inline-start:14px"><use href="#i-search"/></svg>
                                    </div>
                                    <button type="submit" class="btn btn-red btn-sm mt8" style="width:100%">
                                        <svg class="ic ic14"><use href="#i-search"/></svg> جستجو
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if($widget->option('show_categories', 'yes') === 'yes' && count($blogHeaderCategories))
                            {{-- B-19 : دسته‌بندی مقالات (همان لینک‌های قدیمی ?cat=) --}}
                            <div class="swidget">
                                <div class="stitle"><svg class="ic ic16 red"><use href="#i-grid"/></svg> دسته بندی مقالات</div>
                                <a class="fitem" href="{{ route('front.articles.index') }}">
                                    <svg class="ic ic14 red"><use href="#i-news"/></svg> جدیدترین مطالب
                                </a>
                                @foreach($blogHeaderCategories as $blogHeaderCategory)
                                    @php $blogCatIcon = $blogCatIcons[$loop->index % count($blogCatIcons)]; @endphp
                                    <a class="fitem" href="{{ route('front.articles.index').'?cat='.$blogHeaderCategory->slug }}">
                                        <svg class="ic ic14 {{ $blogCatIcon[0] }}"><use href="#i-{{ $blogCatIcon[1] }}"/></svg>
                                        {{ $blogHeaderCategory->title }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                    </aside>
                @endif

                {{-- بنر (از ویجت‌های بنر: تکی/دوتایی/سه‌تایی/چهارتایی) + خبرهای داغ --}}
                @if($blogHeaderHasLeft)
                    <div class="col g16">

                        @if(count($blogHeaderBanners))
                            <div class="{{ $blogBannerGrid }}">
                                @foreach($blogHeaderBanners as $blogHeaderBanner)
                                    @if($blogHeaderBanner->link)
                                        <a class="bbox" href="{{ $blogHeaderBanner->link }}" aria-label="{{ $blogHeaderBanner->title ?: 'بنر' }}">
                                            <img src="{{ $blogHeaderBanner->image ? asset($blogHeaderBanner->image) : asset('/no-image-product.svg') }}"
                                                 style="width:100%;height:100%;object-fit:cover;border-radius:inherit"
                                                 loading="lazy" decoding="async"
                                                 alt="{{ $blogHeaderBanner->title ?: 'بنر' }}">
                                        </a>
                                    @else
                                        <div class="bbox">
                                            <img src="{{ $blogHeaderBanner->image ? asset($blogHeaderBanner->image) : asset('/no-image-product.svg') }}"
                                                 style="width:100%;height:100%;object-fit:cover;border-radius:inherit"
                                                 loading="lazy" decoding="async"
                                                 alt="{{ $blogHeaderBanner->title ?: 'بنر' }}">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if(count($blogHeaderNews))
                            {{-- خبرهای داغ — ساختار feat-hero قالب ویترین (مقالهٔ بزرگ + مینی‌ها) --}}
                            <div class="feat-hero" @if(count($blogHeaderNews) === 1) style="grid-template-columns:1fr" @endif>
                                @foreach($blogHeaderNews as $blogHeaderNewsItem)
                                    @if($loop->first)
                                        <a href="{{ route('front.articles.show', ['slug' => $blogHeaderNewsItem->slug]) }}" class="feat-main">
                                            <img src="{{ $blogHeaderNewsItem->image ? asset($blogHeaderNewsItem->image) : asset('/no-image-product.svg') }}"
                                                 alt="{{ $blogHeaderNewsItem->title }}">
                                            <span class="shade"></span>
                                            <div class="fbody">
                                                <div class="ftags">
                                                    @if($blogHeaderNewsItem->post_type === 'video')
                                                        <span class="ftag"><svg class="ic ic12"><use href="#i-video"/></svg> ویدیو</span>
                                                    @elseif($blogHeaderNewsItem->post_type === 'podcast')
                                                        <span class="ftag"><svg class="ic ic12"><use href="#i-headphones"/></svg> پادکست</span>
                                                    @endif
                                                    @if($blogHeaderNewsItem->category)
                                                        <span class="ftag">{{ $blogHeaderNewsItem->category->title }}</span>
                                                    @endif
                                                </div>
                                                <h2 class="ftitle">{{ $blogHeaderNewsItem->title }}</h2>
                                                <div class="fmeta">
                                                    <span class="m"><svg class="ic ic14"><use href="#i-calendar"/></svg> {{ jdate($blogHeaderNewsItem->created_at)->format('d F Y') }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    @else
                                        <a href="{{ route('front.articles.show', ['slug' => $blogHeaderNewsItem->slug]) }}" class="feat-mini">
                                            <img src="{{ $blogHeaderNewsItem->image ? asset($blogHeaderNewsItem->image) : asset('/no-image-product.svg') }}"
                                                 loading="lazy" decoding="async"
                                                 alt="{{ $blogHeaderNewsItem->title }}">
                                            <span class="shade"></span>
                                            <div class="ft">
                                                @if($blogHeaderNewsItem->post_type === 'video')
                                                    <svg class="ic ic12 gold"><use href="#i-video"/></svg>
                                                @elseif($blogHeaderNewsItem->post_type === 'podcast')
                                                    <svg class="ic ic12 gold"><use href="#i-headphones"/></svg>
                                                @endif
                                                {{ $blogHeaderNewsItem->title }}
                                            </div>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                    </div>
                @endif

            </div>
        </div>
    </section>
@endif
