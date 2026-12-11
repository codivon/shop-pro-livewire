@extends('front::layouts.master', ['title' => 'آرشیو مقالات'])

@push('meta')
    <link rel="canonical" href="{{ route('front.articles.index') }}" />
@endpush

@section('content')
@php
    /* ============================================================
       آرشیو مقالات — بازنویسی بر پایهٔ گرید قالب ویترین
       منطق قدیمی حفظ شده: فیلترهای cat/search/tag/profile کنترلر +
       مرتب‌سازی sort (جدیدترین/پربازدید/محبوب‌ترین/پربحث‌ترین/انتخاب سردبیر)
       ============================================================ */

    /* مقادیر مرتب‌سازی قدیمی — دکمه‌های sopt با همان پارامتر sort */
    $vitSort = request()->get('sort', 'latest');

    /* فرمت فشردهٔ بازدید + رنگ آواتار */
    $vitViews = function ($n): string {
        $n = (int) $n;
        $s = $n >= 1000000 ? number_format($n / 1000000, 1, '.', '') . 'M'
            : ($n >= 1000 ? number_format($n / 1000, 1, '.', '') . 'K' : (string) $n);
        return vitrin_fa_num(str_replace('.', '٫', $s));
    };
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];

    /* شبکه‌های اجتماعی نویسنده — فقط آیکون‌های مجاز قالب؛ بقیه با آیکون external */
    $vitSocialIcons = [
        'instagram' => 'instagram',
        'telegram'  => 'send',
        'whatsapp'  => 'message',
    ];

    $vitSearchLabel = request('search') ? 'نتایج جستجو برای «' . request('search') . '»'
        : (request('cat') ? ((App\Models\Category::where('slug', request('cat'))->value('title') ?? 'مقالات') . ' — مقالات')
        : (request('tag') ? 'مقالات برچسب «' . request('tag') . '»' : 'آرشیو مقالات'));
@endphp

<div class="wrap">
    {{-- مسیر راهنما --}}
    @php
        $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => route('front.blog.index')]];
        $vitCrumbs[] = ['t' => $theAuthor ? 'مقالات ' . ($theAuthor->full_name ?? 'نویسنده') : $vitSearchLabel, 'u' => null];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')
</div>

@if($theAuthor)
    {{-- کارت نویسنده — مارک‌آپ authorbox قالب با دادهٔ واقعی --}}
    <section class="sec reveal">
        <div class="wrap">
            <div class="authorbox">
                <span class="avatar av-64" style="background:{{ $vitPalette[($theAuthor->id ?? 0) % count($vitPalette)] }}">{{ mb_substr($theAuthor->full_name ?? 'ن', 0, 1) }}</span>
                <div class="grow">
                    <div class="row g8 wrap-f">
                        <span class="fs14 fw9">{{ $theAuthor->full_name ?? 'ناشناس' }}</span>
                        <span class="badge b-red"><svg class="ic ic12"><use href="#i-checkc"/></svg> مدیریت</span>
                    </div>
                    <p class="adesc">{{ $theAuthor->bio ?? 'توضیحاتی برای نویسنده ثبت نشده است.' }}</p>
                    <div class="astats">
                        <span class="m"><svg class="ic ic14"><use href="#i-news"/></svg> {{ vitrin_fa_num($theAuthor->published_posts_count) }} مقاله</span>
                        <span class="m"><svg class="ic ic14"><use href="#i-calendar"/></svg> عضویت: {{ jdate($theAuthor->created_at)->format('d F Y') }}</span>
                        <span class="m row g8">
                            @foreach(['instagram', 'whatsapp', 'telegram', 'twitter', 'facebook', 'rubika', 'eitaa', 'bale'] as $vitPlatform)
                                @php $vitSocialLink = $theAuthor->getSocialLink($vitPlatform); @endphp
                                @if($vitSocialLink)
                                    <a href="{{ $vitSocialLink }}" class="sharebtn" style="width:30px;height:30px"
                                       title="{{ $vitPlatform }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $vitPlatform }}">
                                        <svg class="ic ic14"><use href="#i-{{ $vitSocialIcons[$vitPlatform] ?? 'external' }}"/></svg>
                                    </a>
                                @endif
                            @endforeach
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- cat-layout : سایدبار + ستون فهرست --}}
<section class="sec reveal">
    <div class="wrap">
        <div class="cat-layout">

            @include('front::articles.partials.sidebar')

            <div class="col g16">

                {{-- sortbar — همان مرتب‌سازی قدیمی (پارامتر sort) --}}
                <div class="sortbar" id="articles-sortbar">
                    <span class="sl">مرتب‌سازی:</span>
                    <button type="button" class="sopt {{ $vitSort === 'latest' ? 'on' : '' }}" data-sort="latest">جدیدترین</button>
                    <button type="button" class="sopt {{ $vitSort === 'most_viewed' ? 'on' : '' }}" data-sort="most_viewed">پربازدید</button>
                    <button type="button" class="sopt {{ $vitSort === 'most_popular' ? 'on' : '' }}" data-sort="most_popular">محبوب‌ترین</button>
                    <button type="button" class="sopt {{ $vitSort === 'most_commented' ? 'on' : '' }}" data-sort="most_commented">پربحث‌ترین</button>
                    <button type="button" class="sopt {{ $vitSort === 'editor_pick' ? 'on' : '' }}" data-sort="editor_pick">انتخاب سردبیر</button>
                    <div class="viewtoggle ms-auto" id="articles-viewtoggle">
                        <button type="button" class="on" data-view="grid" aria-label="نمایش شبکه‌ای"><svg class="ic ic16"><use href="#i-grid"/></svg></button>
                        <button type="button" data-view="list" aria-label="نمایش لیستی"><svg class="ic ic16"><use href="#i-list"/></svg></button>
                    </div>
                    <span class="fs11 sub fw7">{{ vitrin_fa_num($posts->total()) }} مقاله</span>
                </div>

                {{-- گرید مقالات — کارت‌های POSTCARD قالب --}}
                <div>
                    <div class="sec-head">
                        <div class="row g10">
                            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                            <div>
                                <h2 class="sec-title">{{ $theAuthor ? 'مطالب منتشرشده توسط نویسنده' : $vitSearchLabel }}</h2>
                                <div class="sec-sub">آخرین مطالب منتشرشده در مجله</div>
                            </div>
                        </div>
                        <a class="sec-more" href="{{ route('front.blog.index') }}">نمایش همه <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                    </div>

                    <div id="articles-container">
                        @include('front::articles.partials.articles-list', ['posts' => $posts])
                    </div>
                </div>

                {{-- صفحه‌بندی قالب ویترین --}}
                <div id="pagination-container">
                    @include('front::articles.partials.pagination', ['posts' => $posts])
                </div>

            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    {{-- مرتب‌سازی: همان مقادیر قدیمی sort — ناوبری با حفظ بقیهٔ پارامترها (cat/search/tag/profile) --}}
    <script>
        document.querySelectorAll('.sortbar .sopt[data-sort]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var url = new URL(window.location.href);
                if (btn.dataset.sort === 'latest') { url.searchParams.delete('sort'); }
                else { url.searchParams.set('sort', btn.dataset.sort); }
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });
        });

        {{-- اگر sort در URL هست، بعد از بارگذاری اسکرول بیاید روی شروع گرید مقالات --}}
        (function () {
            var params = new URLSearchParams(window.location.search);
            if (params.has('sort')) {
                window.addEventListener('load', function () {
                    var target = document.getElementById('articles-sortbar');
                    if (!target) { return; }
                    var rect = target.getBoundingClientRect();
                    var offset = window.pageYOffset + rect.top - 16;
                    window.scrollTo({ top: offset, behavior: 'smooth' });
                });
            }
        })();

        {{-- فاز ۲۶۹ — viewtoggle: تغییر نما بین شبکه‌ای و لیستی --}}
        {{-- data-view روی .articles-list-container (عنصر درونی) ست می‌شود چون CSS به آن targeting دارد --}}
        (function () {
            var outer = document.getElementById('articles-container');
            var toggle = document.getElementById('articles-viewtoggle');
            if (!outer || !toggle) { return; }
            var container = outer.querySelector('.articles-list-container');
            if (!container) { container = outer; }
            var buttons = toggle.querySelectorAll('button[data-view]');

            function applyView(view) {
                if (view !== 'grid' && view !== 'list') { view = 'grid'; }
                container.setAttribute('data-view', view);
                buttons.forEach(function (b) {
                    b.classList.toggle('on', b.dataset.view === view);
                });
                try { localStorage.setItem('articles-view', view); } catch (e) {}
            }

            var saved = 'grid';
            try { saved = localStorage.getItem('articles-view') || 'grid'; } catch (e) {}
            applyView(saved);

            buttons.forEach(function (b) {
                b.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    applyView(b.dataset.view);
                });
            });
        })();
    </script>
@endpush
