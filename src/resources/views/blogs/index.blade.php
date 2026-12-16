@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}"/>
@endpush

@section('content')
    {{-- ============================================================
         مجلهٔ NexusTheme — رندر ویجت‌محور (زبان طراحی NEXSU)
         ------------------------------------------------------------
         قواعد چیدمان (رفتار قدیمی عیناً حفظ شده):
         • هر ویجتِ اصلی که گزینهٔ «نمایش سایدبار کنار ویجت» (sidebar_active)
           آن «بله» باشد، در nx-blog-layout رندر می‌شود؛ ستون سایدبار (aside —
           ۳۲۰px سمت راست در RTL) همیشه و به‌صورت «رزرو» ظاهر می‌شود —
           چه ویجتی در ناحیهٔ سایدبار تعریف شده باشد، چه نشده باشد.
         • ویجت‌های ناحیهٔ sidebar فقط داخل ستون سایدبار ظاهر می‌شوند؛ برای
           جلوگیری از تکرار، آن‌ها کنار «اولین» ویجتِ دارای «بله» رندر می‌شوند
           و گروه‌های بعدیِ دارای «بله»، ستون سایدبار را خالی نگه می‌دارند.
         • فالبک: اگر ویجتی در ناحیهٔ سایدبار تعریف شده باشد ولی هیچ ویجت
           اصلیِ دارای «بله» وجود نداشته باشد، سایدبار کنار اولین گروه
           ویجت‌های اصلی رندر می‌شود تا ابزارک‌های سایدبار هرگز گم نشوند.
         • ویجت‌های اصلی با sidebar_active = no فول‌عرض رندر می‌شوند.
         • top و bottom همیشه فول‌عرض‌اند (مثل blog.html قالب NEXSU).
         ============================================================ --}}
    @php
        $vitArea = fn ($w) => (string) config('front.posts-widgets.' . $w->key . '.area', 'main');

        $vitTop     = $widgets->filter(fn ($w) => $vitArea($w) === 'top');
        $vitSidebar = $widgets->filter(fn ($w) => $vitArea($w) === 'sidebar');
        $vitMain    = $widgets->filter(fn ($w) => $vitArea($w) === 'main');
        $vitBottom  = $widgets->filter(fn ($w) => $vitArea($w) === 'bottom');

        /** رندر امن یک ابزارک مجله */
        $vitRenderPostWidget = function ($w) {
            $moduleView = \App\Services\WidgetRegistry::getView($w->key);
            if ($moduleView && view()->exists($moduleView)) {
                return view($moduleView, ['widget' => $w])->render();
            }
            if (view()->exists('front::blogs.widgets.' . $w->key)) {
                return view('front::blogs.widgets.' . $w->key, ['widget' => $w])->render();
            }
            return '';
        };

        /* گروه‌بندی ویجت‌های اصلی بر اساس sidebar_active — گروه‌های متوالی.
         * از نسخهٔ ۳٫۲: شرط «وجود ویجت سایدبار» برداشته شد؛ «بله» به‌تنهایی
         * ستون سایدبار را حتی وقتی خالی است رزرو می‌کند. */
        $vitGroups = [];
        $vitCur = null;
        foreach ($vitMain as $vitW) {
            $vitOn = (string) $vitW->option('sidebar_active', 'no') === 'yes';
            if ($vitCur === null || $vitCur['on'] !== $vitOn) {
                $vitCur = ['on' => $vitOn, 'items' => collect()];
                $vitGroups[] = $vitCur;
            }
            $vitCur['items']->push($vitW);
        }

        /* فالبک: ویجت سایدبار تعریف شده ولی هیچ ویجت اصلیِ «بله» نیست →
         * سایدبار کنار اولین گروه اصلی رندر می‌شود تا ابزارک‌ها نمایش داده شوند. */
        $vitSidebarPlaced = false;
        if ($vitSidebar->count() > 0) {
            $vitAnyOn = collect($vitGroups)->contains(fn ($g) => $g['on']);
            if (! $vitAnyOn && count($vitGroups) > 0) {
                $vitGroups[0]['on'] = true;
            }
        }
    @endphp

    {{-- مسیر راهنما (nx-crumbs قالب) --}}
    @php $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => null]]; @endphp
    @include('front::partials.nexus-breadcrumbs')

    {{-- ناحیهٔ top — همیشه فول‌عرض --}}
    @foreach ($vitTop as $vitW)
        <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
    @endforeach

    {{-- ویجت‌های اصلی — با/بدون سایدبار بر اساس sidebar_active --}}
    @foreach ($vitGroups as $vitGroup)
        @if ($vitGroup['on'])
            {{-- گروه سایدباردار: aside همیشه رندر می‌شود (حتی خالی)؛
                 ویجت‌های سایدبار فقط در اولین گروه «بله» نمایش داده می‌شوند --}}
            <section class="nx-section">
                <div class="nx-container">
                    <div class="nx-blog-layout">
                        <aside class="nx-blog-side" aria-label="ابزارک‌های مجله">
                            @unless ($vitSidebarPlaced)
                                @foreach ($vitSidebar as $vitW)
                                    <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                                @endforeach
                                @php $vitSidebarPlaced = true; @endphp
                            @endunless
                        </aside>
                        <div class="nx-blog-main">
                            @foreach ($vitGroup['items'] as $vitW)
                                <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @else
            {{-- گروه فول‌عرض --}}
            @foreach ($vitGroup['items'] as $vitW)
                <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
            @endforeach
        @endif
    @endforeach

    {{-- فالبک نهایی: فقط ویجت سایدبار وجود دارد و هیچ ویجت اصلی نیست --}}
    @if (! $vitSidebarPlaced && $vitSidebar->count() > 0)
        <section class="nx-section">
            <div class="nx-container">
                <div class="nx-blog-layout">
                    <aside class="nx-blog-side" aria-label="ابزارک‌های مجله">
                        @foreach ($vitSidebar as $vitW)
                            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                        @endforeach
                    </aside>
                    <div class="nx-blog-main"></div>
                </div>
            </div>
        </section>
    @endif

    {{-- ناحیهٔ bottom — همیشه فول‌عرض --}}
    @foreach ($vitBottom as $vitW)
        <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
    @endforeach
@endsection
