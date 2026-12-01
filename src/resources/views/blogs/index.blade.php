@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}"/>
@endpush

@section('content')
    {{-- ============================================================
         مجلهٔ تم ویترین — رندر ویجت‌محور (B-01..B-42)
         ------------------------------------------------------------
         تقسیم ناحیه‌ها از متادیتای کانفیگ هر ابزارک (config.front.posts-widgets.{key}.area):
           top     → بخش‌های تمام‌عرض بالای صفحه (B-01/B-02/B-03)
           sidebar → ستون کناری cat-layout
           main    → ستون اصلی cat-layout (لیست + بلوک‌های میانی)
           bottom  → بخش‌های تمام‌عرض پایین صفحه (B-27/B-38/B-39/B-30)
         ترتیب درون هر ناحیه = ordering خود ابزارک‌ها در پنل.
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

    {{-- مسیر راهنما --}}
    <div class="wrap">
        @php $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => null]]; @endphp
        @include('front::partials.vitrin-breadcrumbs')
    </div>

    {{-- بخش‌های تمام‌عرض بالای صفحه --}}
    @foreach ($vitTop as $vitW)
        <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
    @endforeach

    {{-- چیدمان ستونی: سایدبار + ستون اصلی --}}
    @if ($vitSidebar->count() || $vitMain->count())
        <section class="sec reveal">
            <div class="wrap">
                <div class="cat-layout">
                    @if ($vitSidebar->count())
                        <aside class="col g16">
                            @foreach ($vitSidebar as $vitW)
                                <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                            @endforeach
                        </aside>
                    @endif
                    <div class="col g16">
                        @foreach ($vitMain as $vitW)
                            <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- بخش‌های تمام‌عرض پایین صفحه --}}
    @foreach ($vitBottom as $vitW)
        <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
    @endforeach
@endsection
