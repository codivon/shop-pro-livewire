@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}"/>
@endpush

@section('content')
    {{-- ============================================================
         مجلهٔ تم ویترین — رندر ویجت‌محور (فاز ۲۶۴ نسخهٔ ۳)
         ------------------------------------------------------------
         دو حالت چیدمان خودکار بر اساس ناحیهٔ ویجت‌ها:
         ۱) ویجتی در ناحیه sidebar نباشد → حالت blog-2:
            همهٔ ابزارک‌ها فول‌عرض در جریان صفحه رندر می‌شوند.
         ۲) ویجتی در ناحیه sidebar باشد → حالت blog.html:
            چیدمان cat-layout با سایدبار راست + ستون اصلی چپ.
            ویجت‌های sidebar فقط در سایدبار؛ top/main/bottom فول‌عرض.
         تقسیم ناحیه‌ها از config.front.posts-widgets.{key}.area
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
    @endphp

    {{-- مسیر راهنما --}}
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
                    <div class="col g16">
                        @foreach ($vitMain as $vitW)
                            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                        @endforeach
                    </div>
                    <aside class="col g16">
                        @foreach ($vitSidebar as $vitW)
                            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                        @endforeach
                    </aside>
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
