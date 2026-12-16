@extends('front::layouts.master', ['title' => $page->title, 'og_image' => asset($page->image)])

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:description" content="{{ $page->meta_description ?? $page->short_description }}">
    <meta name="description" content="{{ $page->meta_description ?? $page->short_description }}">
    <meta name="twitter:description" content="{{ $page->meta_description ?? $page->short_description }}">
    <meta name="twitter:image" content="{{ asset($page->image) }}">
    <link rel="canonical" href="{{ route('front.pages.show', $page) }}">
@endpush

@section('content')
    {{-- ============================================================
         صفحات ثابت CMS (درباره ما / سوالات متداول / قوانین / حریم خصوصی)
         زبان طراحی NEXSU: nx-page-hero + بدنهٔ تایپوگرافی nxb-prose
         منطق قدیمی حفظ شده: متغیر $page (title/content/image/meta)
         اگر صفحه آیتم‌های پرسش‌وپاسخ داشته باشد، آکاردئون nx-acc قالب رندر می‌شود
         فاز ۲۴۴ — اگر محتوای صفحه شورت‌کد ویجت ([widget-KEY] گالری صفحه‌ساز)
         داشته باشد، بدون کارتِ بسته رندر می‌شود تا ویجت‌ها با همان ظاهرِ تمام‌عرض
         و زیبای صفحهٔ اصلی نمایش داده شوند.
    ============================================================ --}}
    @php
        $vitHasWidgetShortcode = is_string($page->content) && str_contains($page->content, '[widget-');
    @endphp
    <main>
        {{-- هیرو صفحه (nx-page-hero قالب) --}}
        <section class="nx-page-hero" aria-label="{{ $page->title }}">
            <div class="nx-grid-bg" aria-hidden="true"></div>
            <div class="nx-container nx-hero-layer">
                <nav class="nx-crumbs" aria-label="مسیر صفحه">
                    <a href="{{ route('front.index') }}"><svg width="13" height="13"><use href="#i-home"/></svg> خانه</a>
                    <span class="is-current">{{ $page->title }}</span>
                </nav>
                <h1 style="margin-top:12px">{{ $page->title }}</h1>
                @if(!empty($page->short_description))
                    <p>{{ $page->short_description }}</p>
                @endif
            </div>
        </section>

        @if(!empty($page->image))
            <section class="nx-section" style="padding-block:26px 0">
                <div class="nx-container">
                    <div class="nx-article-cover">
                        <img src="{{ asset($page->image) }}" alt="{{ $page->title }}" loading="lazy" decoding="async">
                    </div>
                </div>
            </section>
        @endif

        {{-- بدنهٔ صفحه — اگر آیتم پرسش‌وپاسخ دارد آکاردئون، وگرنه محتوای کامل --}}
        @if(!empty($page->items) && is_iterable($page->items))
            <section class="nx-section" style="padding-block:26px 0">
                <div class="nx-container">
                    <div data-acc style="max-width:820px">
                        @foreach ($page->items as $pageItem)
                            <div class="nx-acc{{ $loop->first ? ' is-open' : '' }}">
                                <button class="nx-acc-btn" type="button">{{ $pageItem->question ?? ($pageItem->title ?? '') }}<svg width="15" height="15"><use href="#i-chev-down"/></svg></button>
                                <div class="nx-acc-body"><div>{{ $pageItem->answer ?? ($pageItem->description ?? '') }}</div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @else
            @if($vitHasWidgetShortcode)
                {{-- فاز ۲۴۴ — ویجت‌های شورت‌کدشده: بدون کارت، هم‌چینش صفحهٔ اصلی --}}
                <section class="page-widget-body" style="padding-top:8px">
                    {!! $page->content !!}
                </section>
            @else
                <section class="nx-section" style="padding-block:26px 0">
                    <div class="nx-container">
                        <div class="nxb-prose">
                            {!! $page->content ?? ($page->description ?? '') !!}
                        </div>
                    </div>
                </section>
            @endif
        @endif

        {{-- لینک‌های مرتبط --}}
        <section class="nx-section" style="padding-top:0">
            <div class="nx-container">
                <div class="flex g12" style="justify-content:center;flex-wrap:wrap">
                    <a class="nx-btn nx-btn--ghost" href="{{ route('front.contact.index') }}"><svg width="15" height="15"><use href="#i-headset"/></svg> تماس با ما</a>
                    <a class="nx-btn nx-btn--ghost" href="{{ url('pages/faq') }}"><svg width="15" height="15"><use href="#i-help"/></svg> سوالات متداول</a>
                </div>
            </div>
        </section>
    </main>
@endsection
