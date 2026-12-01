{{-- کادر مقالات باکس اول بزرگ — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: بخش «داغ‌ترین مطالب مجله» (W-15 index.html) → .b2grid هم‌ترازِ
     مقالهٔ بزرگ (postrow.postcard) + فهرست فشردهٔ کارت‌های کوچک (postcard) --}}
@php
    $variables = get_widget($widget);
    $posts     = $variables['posts']->values();

    $bigBoxPost    = $posts->first();
    $bigBoxCat     = $bigBoxPost ? $bigBoxPost->category : null;
    $bigBoxExcerpt = $bigBoxPost
        ? trim(strip_tags((string) ($bigBoxPost->summary ?: $bigBoxPost->short_description ?? '')))
        : '';

    /* آواتار نویسنده با رنگ چرخشی پالت قالب (هم‌دستور کارت مقالهٔ مشترک) */
    $vitPalette     = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    $vitAvatarColor = fn ($p) => $vitPalette[($p->id ?? 0) % count($vitPalette)];
@endphp

@if ($posts->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-book"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'مطالب ویژه') }} <span class="red">وبلاگ</span></h2>
                        <div class="sec-sub">انتخاب تحریریه از تازه‌ترین مطالب</div>
                    </div>
                </div>
                @if ($widget->option('link_title') and $widget->option('link'))
                    <a class="sec-more" href="{{ $widget->option('link') }}">
                        {{ $widget->option('link_title') }} <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            </div>

            {{-- مقالهٔ اول (بزرگ) + فهرست فشردهٔ مقالات کوچک --}}
            @if ($posts->count() > 1)
                <div class="b2grid" style="align-items:start">
                    <article class="postrow postcard">
                        <a href="{{ route('front.articles.show', ['slug' => $bigBoxPost->slug]) }}" class="pimg"
                           style="width:340px;min-height:260px" aria-label="{{ $bigBoxPost->title }}">
                            @if ($bigBoxPost->image)
                                <img src="{{ asset($bigBoxPost->image) }}" alt="{{ $bigBoxPost->title }}">
                            @endif
                            @if ($bigBoxPost->post_type === 'video')
                                <span class="ptype" title="ویدیو"><svg class="ic ic16"><use href="#i-video"/></svg></span>
                            @elseif ($bigBoxPost->post_type === 'podcast')
                                <span class="ptype" title="پادکست"><svg class="ic ic16"><use href="#i-headphones"/></svg></span>
                            @endif
                        </a>
                        <div class="pbody">
                            @if ($bigBoxCat)
                                <a class="badge b-soft-red" style="width:fit-content"
                                   href="{{ route('front.articles.index', ['cat' => $bigBoxCat->slug]) }}">{{ $bigBoxCat->title }}</a>
                            @endif
                            <a href="{{ route('front.articles.show', ['slug' => $bigBoxPost->slug]) }}" class="ptitle">
                                {{ $bigBoxPost->title }}
                            </a>
                            @if ($bigBoxExcerpt !== '')
                                <p class="pdesc fs11 sub" style="line-height:2.2">{{ \Illuminate\Support\Str::limit($bigBoxExcerpt, 220) }}</p>
                            @endif
                            <div class="pfoot">
                                <div class="pauthor">
                                    @if ($bigBoxPost->admin)
                                        <span class="avatar av-24" style="background:{{ $vitAvatarColor($bigBoxPost) }}">{{ mb_substr($bigBoxPost->admin->full_name ?? 'ن', 0, 1) }}</span>
                                        <span class="n">{{ $bigBoxPost->admin->full_name ?? 'نویسنده' }}</span>
                                    @else
                                        <span class="avatar av-24" style="background:#e62e4d">ن</span>
                                        <span class="n">نویسنده</span>
                                    @endif
                                </div>
                                <div class="pmeta">
                                    <span class="m"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ jdate($bigBoxPost->created_at)->format('d F Y') }}</span>
                                    <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num(number_format((int) $bigBoxPost->view)) }} بازدید</span>
                                </div>
                            </div>
                            <a class="sec-more mt8" href="{{ route('front.articles.show', ['slug' => $bigBoxPost->slug]) }}">
                                ادامه مطلب <svg class="ic ic14"><use href="#i-chevl"/></svg>
                            </a>
                        </div>
                    </article>

                    <div class="col g14">
                        @foreach ($posts->skip(1) as $smallPost)
                            <article class="postcard">
                                <a href="{{ route('front.articles.show', ['slug' => $smallPost->slug]) }}" class="pimg"
                                   style="height:120px" aria-label="{{ $smallPost->title }}">
                                    @if ($smallPost->image)
                                        <img src="{{ asset($smallPost->image) }}" alt="{{ $smallPost->title }}" loading="lazy" decoding="async">
                                    @endif
                                    @if ($smallPost->category)
                                        <span class="pcat">{{ $smallPost->category->title }}</span>
                                    @endif
                                </a>
                                <div class="pbody">
                                    @if ($smallPost->category)
                                        <a class="badge b-soft-red" style="width:fit-content"
                                           href="{{ route('front.articles.index', ['cat' => $smallPost->category->slug]) }}">{{ $smallPost->category->title }}</a>
                                    @endif
                                    <a href="{{ route('front.articles.show', ['slug' => $smallPost->slug]) }}" class="ptitle clamp2" style="height:auto">
                                        {{ $smallPost->title }}
                                    </a>
                                    <div class="pmeta">
                                        <span class="m"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ jdate($smallPost->created_at)->format('d F Y') }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                {{-- تنها یک مقاله: کارت بزرگ تمام‌عرض --}}
                <article class="postrow postcard">
                    <a href="{{ route('front.articles.show', ['slug' => $bigBoxPost->slug]) }}" class="pimg"
                       style="width:340px;min-height:260px" aria-label="{{ $bigBoxPost->title }}">
                        @if ($bigBoxPost->image)
                            <img src="{{ asset($bigBoxPost->image) }}" alt="{{ $bigBoxPost->title }}">
                        @endif
                        @if ($bigBoxPost->post_type === 'video')
                            <span class="ptype" title="ویدیو"><svg class="ic ic16"><use href="#i-video"/></svg></span>
                        @elseif ($bigBoxPost->post_type === 'podcast')
                            <span class="ptype" title="پادکست"><svg class="ic ic16"><use href="#i-headphones"/></svg></span>
                        @endif
                    </a>
                    <div class="pbody">
                        @if ($bigBoxCat)
                            <a class="badge b-soft-red" style="width:fit-content"
                               href="{{ route('front.articles.index', ['cat' => $bigBoxCat->slug]) }}">{{ $bigBoxCat->title }}</a>
                        @endif
                        <a href="{{ route('front.articles.show', ['slug' => $bigBoxPost->slug]) }}" class="ptitle">
                            {{ $bigBoxPost->title }}
                        </a>
                        @if ($bigBoxExcerpt !== '')
                            <p class="pdesc fs11 sub" style="line-height:2.2">{{ \Illuminate\Support\Str::limit($bigBoxExcerpt, 220) }}</p>
                        @endif
                        <div class="pfoot">
                            <div class="pauthor">
                                @if ($bigBoxPost->admin)
                                    <span class="avatar av-24" style="background:{{ $vitAvatarColor($bigBoxPost) }}">{{ mb_substr($bigBoxPost->admin->full_name ?? 'ن', 0, 1) }}</span>
                                    <span class="n">{{ $bigBoxPost->admin->full_name ?? 'نویسنده' }}</span>
                                @else
                                    <span class="avatar av-24" style="background:#e62e4d">ن</span>
                                    <span class="n">نویسنده</span>
                                @endif
                            </div>
                            <div class="pmeta">
                                <span class="m"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ jdate($bigBoxPost->created_at)->format('d F Y') }}</span>
                                <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num(number_format((int) $bigBoxPost->view)) }} بازدید</span>
                            </div>
                        </div>
                        <a class="sec-more mt8" href="{{ route('front.articles.show', ['slug' => $bigBoxPost->slug]) }}">
                            ادامه مطلب <svg class="ic ic14"><use href="#i-chevl"/></svg>
                        </a>
                    </div>
                </article>
            @endif
        </div>
    </section>
@endif
