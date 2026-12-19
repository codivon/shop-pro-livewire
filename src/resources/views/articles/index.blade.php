@extends('front::layouts.master', ['title' => 'آرشیو مقالات'])

@push('meta')
    <link rel="canonical" href="{{ route('front.articles.index') }}" />
@endpush

@section('content')
@php
    /* ============================================================
       آرشیو مقالات — زبان طراحی NEXSU
       منطق قدیمی حفظ شده: فیلترهای cat/search/tag/profile کنترلر +
       مرتب‌سازی sort (جدیدترین/پربازدید/محبوب‌ترین/پربحث‌ترین/انتخاب سردبیر)
       ============================================================ */

    /* مقادیر مرتب‌سازی قدیمی — دکمه‌های data-sort با همان پارامتر sort */
    $vitSort = request()->get('sort', 'latest');

    /* فرمت فشردهٔ بازدید + رنگ آواتار */
    $vitViews = function ($n): string {
        $n = (int) $n;
        $s = $n >= 1000000 ? number_format($n / 1000000, 1, '.', '') . 'M'
            : ($n >= 1000 ? number_format($n / 1000, 1, '.', '') . 'K' : (string) $n);
        return nexus_fa_num(str_replace('.', '٫', $s));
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

{{-- مسیر راهنما --}}
@php
    $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => route('front.blog.index')]];
    $vitCrumbs[] = ['t' => $theAuthor ? 'مقالات ' . ($theAuthor->full_name ?? 'نویسنده') : $vitSearchLabel, 'u' => null];
@endphp
@include('front::partials.nexus-breadcrumbs')

@if($theAuthor)
    {{-- کارت نویسنده — نویسندهٔ آرشیو با دادهٔ واقعی --}}
    <section class="nx-section" style="padding-block:26px 0">
        <div class="nx-container">
            <div class="nxb-authorhero">
                <span class="nxb-av nxb-av--lg" style="background:{{ $vitPalette[($theAuthor->id ?? 0) % count($vitPalette)] }}">{{ mb_substr($theAuthor->full_name ?? 'ن', 0, 1) }}</span>
                <div style="flex:1;min-width:0">
                    <div class="name">
                        <span>{{ $theAuthor->full_name ?? 'ناشناس' }}</span>
                        <span class="nx-badge nx-badge--magenta" style="width:max-content"><svg width="12" height="12"><use href="#i-check"/></svg> مدیریت</span>
                    </div>
                    <p class="bio">{{ $theAuthor->bio ?? 'توضیحاتی برای نویسنده ثبت نشده است.' }}</p>
                    <div class="stats">
                        <span class="m"><svg width="14" height="14"><use href="#i-news"/></svg> {{ nexus_fa_num($theAuthor->published_posts_count) }} مقاله</span>
                        <span class="m"><svg width="14" height="14"><use href="#i-clock"/></svg> عضویت: {{ jdate($theAuthor->created_at)->format('d F Y') }}</span>
                        <span class="m socials">
                            @foreach(['instagram', 'whatsapp', 'telegram', 'twitter', 'facebook', 'rubika', 'eitaa', 'bale'] as $vitPlatform)
                                @php $vitSocialLink = $theAuthor->getSocialLink($vitPlatform); @endphp
                                @if($vitSocialLink)
                                    <a href="{{ $vitSocialLink }}"
                                       title="{{ $vitPlatform }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $vitPlatform }}">
                                        <svg width="14" height="14"><use href="#i-{{ $vitSocialIcons[$vitPlatform] ?? 'external' }}"/></svg>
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

{{-- nx-blog-layout : ستون فهرست در راست (فرزند اول RTL) + سایدبار ۳۲۰px در چپ — مثل blog.html قالب (فاز ۲۳) --}}
<section class="nx-section">
    <div class="nx-container">
        <div class="nx-blog-layout">

            <div class="nx-blog-main">

                {{-- نوار مرتب‌سازی — همان مرتب‌سازی قدیمی (پارامتر sort) --}}
                <div class="nxb-sortbar" id="articles-sortbar">
                    <span class="nxb-sort-l">مرتب‌سازی:</span>
                    <button type="button" class="nx-chip nxb-chip-sm {{ $vitSort === 'latest' ? 'is-on' : '' }}" data-sort="latest">جدیدترین</button>
                    <button type="button" class="nx-chip nxb-chip-sm {{ $vitSort === 'most_viewed' ? 'is-on' : '' }}" data-sort="most_viewed">پربازدید</button>
                    <button type="button" class="nx-chip nxb-chip-sm {{ $vitSort === 'most_popular' ? 'is-on' : '' }}" data-sort="most_popular">محبوب‌ترین</button>
                    <button type="button" class="nx-chip nxb-chip-sm {{ $vitSort === 'most_commented' ? 'is-on' : '' }}" data-sort="most_commented">پربحث‌ترین</button>
                    <button type="button" class="nx-chip nxb-chip-sm {{ $vitSort === 'editor_pick' ? 'is-on' : '' }}" data-sort="editor_pick">انتخاب سردبیر</button>
                    <div class="flex aic g8" style="margin-inline-start:auto" id="articles-viewtoggle">
                        <button type="button" class="nx-icon-btn nxb-viewbtn {{ 'on' }}" data-view="grid" aria-label="نمایش شبکه‌ای" style="width:38px;height:38px"><svg width="16" height="16"><use href="#i-grid"/></svg></button>
                        <button type="button" class="nx-icon-btn nxb-viewbtn" data-view="list" aria-label="نمایش لیستی" style="width:38px;height:38px"><svg width="16" height="16"><use href="#i-menu"/></svg></button>
                    </div>
                    <span class="nxb-sort-total">{{ nexus_fa_num($posts->total()) }} مقاله</span>
                </div>

                {{-- سربرگ گرید مقالات — nx-sec-head قالب --}}
                <div>
                    <div class="nx-sec-head">
                        <div>
                            <span class="nx-sec-tag">FRESH DROP</span>
                            <h2 class="nx-sec-title">{{ $theAuthor ? 'مطالب منتشرشده توسط نویسنده' : $vitSearchLabel }}</h2>
                            <p class="nx-sec-sub">آخرین مطالب منتشرشده در مجله</p>
                        </div>
                        <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.blog.index') }}">نمایش همه <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
                    </div>

                    <div id="articles-container">
                        @include('front::articles.partials.articles-list', ['posts' => $posts])
                    </div>
                </div>

                {{-- صفحه‌بندی قالب --}}
                <div id="pagination-container">
                    @include('front::articles.partials.pagination', ['posts' => $posts])
                </div>

            </div>

            @include('front::articles.partials.sidebar')
        </div>
    </div>
</section>
@endsection

@push('scripts')
    {{-- مرتب‌سازی: همان مقادیر قدیمی sort — ناوبری با حفظ بقیهٔ پارامترها (cat/search/tag/profile) --}}
    <script>
        document.querySelectorAll('#articles-sortbar [data-sort]').forEach(function (btn) {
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
