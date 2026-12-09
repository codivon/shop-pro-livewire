@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}"/>
@endpush

@section('content')
    {{-- ============================================================
         مجلهٔ تم ویترین — رندر ویجت‌محور (فاز ۲۶۴ نسخهٔ ۳٫۱)
         ------------------------------------------------------------
         چیدمان بر اساس گزینهٔ «نمایش سایدبار» (sidebar_active) ویجت‌های اصلی:
         • هر گروه متوالی از ویجت‌های اصلی که sidebar_active = yes دارند
           (به‌شرط وجود ویجت در ناحیه sidebar) داخل cat-layout رندر می‌شود:
           ستون سایدبار (aside — ستون ۲۸۰px راست در RTL) + ستون اصلی.
         • ویجت‌های اصلی با sidebar_active = no فول‌عرض رندر می‌شوند.
         • ویجت‌های ناحیه sidebar فقط داخل ستون سایدبار ظاهر می‌شوند.
         • top و bottom همیشه فول‌عرض‌اند (مثل blog.html).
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

        /* گروه‌بندی ویجت‌های اصلی بر اساس sidebar_active — گروه‌های متوالی */
        $vitGroups = [];
        $vitCur = null;
        foreach ($vitMain as $vitW) {
            $vitOn = $vitSidebar->count() > 0
                && (string) $vitW->option('sidebar_active', 'no') === 'yes';
            if ($vitCur === null || $vitCur['on'] !== $vitOn) {
                $vitCur = ['on' => $vitOn, 'items' => collect()];
                $vitGroups[] = $vitCur;
            }
            $vitCur['items']->push($vitW);
        }
    @endphp

    {{-- مسیر راهنما --}}
    <div class="wrap">
        @php $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => null]]; @endphp
        @include('front::partials.vitrin-breadcrumbs')
    </div>

    {{-- ناحیهٔ top — همیشه فول‌عرض --}}
    @foreach ($vitTop as $vitW)
        <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
    @endforeach

    {{-- ویجت‌های اصلی — با/بدون سایدبار بر اساس sidebar_active --}}
    @foreach ($vitGroups as $vitGroup)
        @if ($vitGroup['on'])
            {{-- گروه سایدباردار: aside اول (ستون ۲۸۰px در RTL) سپس ستون اصلی --}}
            <section class="sec reveal">
                <div class="wrap">
                    <div class="cat-layout">
                        <aside class="col g16">
                            @foreach ($vitSidebar as $vitW)
                                <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                            @endforeach
                        </aside>
                        <div class="col g16">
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

    {{-- ناحیهٔ bottom — همیشه فول‌عرض --}}
    @foreach ($vitBottom as $vitW)
        <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
    @endforeach
@endsection
