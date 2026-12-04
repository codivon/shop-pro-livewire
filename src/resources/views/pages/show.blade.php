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
         مارک‌آپ مقالهٔ قالب ویترین: crumb + sp-hero + کارت a-body
         منطق قدیمی حفظ شده: متغیر $page (title/content/image/meta)
         اگر صفحه آیتم‌های پرسش‌وپاسخ داشته باشد، آکاردئون .acc قالب رندر می‌شود
         فاز ۲۴۴ — اگر محتوای صفحه شورت‌کد ویجت ([widget-KEY] گالری صفحه‌ساز)
         داشته باشد، بدون کارتِ بسته رندر می‌شود تا ویجت‌ها با همان ظاهرِ تمام‌عرض
         و زیبای صفحهٔ اصلی نمایش داده شوند.
    ============================================================ --}}
    @php
        $vitHasWidgetShortcode = is_string($page->content) && str_contains($page->content, '[widget-');
    @endphp
    <main>
        <div class="wrap">
            {{-- بردکرامب (crumb قالب) --}}
            <nav class="crumb" aria-label="مسیر صفحه">
                <a href="{{ route('front.index') }}">خانه</a>
                <span class="sep"><svg class="ic ic12"><use href="#i-chevl"/></svg></span>
                <span class="here">{{ $page->title }}</span>
            </nav>

            {{-- هیرو صفحه (sp-hero قالب) --}}
            <section class="sp-hero">
                <span class="h-eyebrow"><svg class="ic ic14"><use href="#i-book"/></svg> {{ option('info_site_title', 'اوپاشاپ') }}</span>
                <h1>{{ $page->title }}</h1>
                @if(!empty($page->short_description))
                    <p class="h-sub">{{ $page->short_description }}</p>
                @endif
                <span class="h-art" aria-hidden="true"><svg class="ic"><use href="#i-info"/></svg></span>
            </section>

            @if(!empty($page->image))
                <section class="sec">
                    <div class="card" style="padding:14px">
                        <img src="{{ asset($page->image) }}" alt="{{ $page->title }}" style="width:100%;border-radius:14px" loading="lazy" decoding="async">
                    </div>
                </section>
            @endif

            {{-- بدنهٔ صفحه — اگر آیتم پرسش‌وپاسخ دارد آکاردئون، وگرنه محتوای کامل --}}
            @if(!empty($page->items) && is_iterable($page->items))
                <section class="card sec">
                    <div class="faq-group">
                        @foreach ($page->items as $pageItem)
                            <div class="acc{{ $loop->first ? ' open' : '' }}">
                                <button class="acc-head" type="button">{{ $pageItem->question ?? ($pageItem->title ?? '') }}<svg class="ic ic16"><use href="#i-chevd"/></svg></button>
                                <div class="acc-body"><div class="inner">{{ $pageItem->answer ?? ($pageItem->description ?? '') }}</div></div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @else
                @if($vitHasWidgetShortcode)
                    {{-- فاز ۲۴۴ — ویجت‌های شورت‌کدشده: بدون کارت، هم‌چینش صفحهٔ اصلی --}}
                    <section class="sec page-widget-body">
                        {!! $page->content !!}
                    </section>
                @else
                    <section class="sec">
                        <div class="card" style="padding:28px">
                            <div class="a-body">
                                {!! $page->content ?? ($page->description ?? '') !!}
                            </div>
                        </div>
                    </section>
                @endif
            @endif

            {{-- لینک‌های مرتبط (مطابق quick links قالب) --}}
            <section class="sec row g12 jc-center wrap-f">
                <a class="btn btn-ghost" href="{{ route('front.contact.index') }}"><svg class="ic ic16"><use href="#i-headset"/></svg> تماس با ما</a>
                <a class="btn btn-ghost" href="{{ url('pages/faq') }}"><svg class="ic ic16"><use href="#i-help"/></svg> سوالات متداول</a>
            </section>
        </div>
    </main>
@endsection
