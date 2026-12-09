@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}"/>
@endpush

@section('content')
    {{-- ============================================================
         مجلهٔ تم ویترین — رندر ویجت‌محور (بر اساس blog-2.html)
         ------------------------------------------------------------
         فاز ۲۶۴ نسخهٔ ۲ — دو حالت چیدمان خودکار:
         ۱) فقط ابزارک‌های top/main/bottom فعال (blog-2): همهٔ ابزارک‌ها
            فول‌عرض در جریان صفحه رندر می‌شوند — هر ابزارک خودش sec/wrap دارد.
         ۲) ابزارک sidebar هم فعال باشد (blog.html): چیدمان ستونی cat-layout
            با سایدبار + ستون اصلی.
         تقسیم ناحیه‌ها از متادیتای کانفیگ (config.front.posts-widgets.{key}.area):
           top / main / sidebar / bottom — ترتیب درون ناحیه = ordering پنل.
         ============================================================ --}}
    @php
        $vitArea = fn ($w) => (string) config('front.posts-widgets.' . $w->key . '.area', 'main');

        $vitTop     = $widgets->filter(fn ($w) => $vitArea($w) === 'top');
        $vitSidebar = $widgets->filter(fn ($w) => $vitArea($w) === 'sidebar');
        $vitMain    = $widgets->filter(fn ($w) => $vitArea($w) === 'main');
        $vitBottom  = $widgets->filter(fn ($w) => $vitArea($w) === 'bottom');

        /** رندر امن یک ابزارک مجله — ویوی تم + اولویت ویجت‌های ماژول‌ها (HTML برمی‌گرداند) */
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
    @endphp

    {{-- مسیر راهنما — همان crumb بالای blog-2.html --}}
    <div class="wrap">
        @php $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => null]]; @endphp
        @include('front::partials.vitrin-breadcrumbs')
    </div>

    @if ($vitSidebar->count())
        {{-- ── حالت blog.html: چیدمان ستونی سایدبار + ستون اصلی --}}
        @foreach ($vitTop as $vitW)
            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
        @endforeach
        <section class="sec reveal">
            <div class="wrap">
                <div class="cat-layout">
                    <aside class="col g16">
                        @foreach ($vitSidebar as $vitW)
                            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                        @endforeach
                    </aside>
                    <div class="col g16">
                        @foreach ($vitMain as $vitW)
                            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        @foreach ($vitBottom as $vitW)
            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
        @endforeach
    @else
        {{-- ── حالت blog-2: همهٔ ابزارک‌ها فول‌عرض در جریان صفحه --}}
        @foreach ($vitTop->concat($vitMain)->concat($vitBottom) as $vitW)
            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
        @endforeach
    @endif
@endsection
