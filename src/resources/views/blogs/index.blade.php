@extends('front::layouts.master', ['title' => 'مجله'])

@push('meta')
    <link rel="canonical" href="{{ route('front.blog.index') }}"/>
@endpush

@section('content')
    {{-- ============================================================
         مجلهٔ NexusTheme — رندر ویجت‌محور (زبان طراحی NEXSU)
         ------------------------------------------------------------
         فاز ۲۳ — قواعد چیدمان جدید:
         • ترتیب رندر = دقیقاً ترتیبِ تعیین‌شدهٔ مدیر در ویجت‌ساز مقالات
           (ستون ordering) — دیگر هیچ جداسازی «top/main/bottom» روی
           ترتیب اثر ندارد و همهٔ ابزارک‌ها در یک جریان رندر می‌شوند.
         • ابزارک‌های ناحیهٔ sidebar (بسته به کاتالوگ) فقط داخل ستون
           سایدبار رندر می‌شوند — به ترتیب خودشان.
         • هر ابزارکِ جریان اصلی که گزینهٔ «نمایش سایدبار کنار ویجت»
           (sidebar_active) آن «بله» باشد، در nx-blog-layout رندر می‌شود:
           ستون سایدبار (aside — ۳۲۰px سمت راست در RTL) کنارش ظاهر می‌شود
           و ابزارک‌های ناحیهٔ sidebar داخل همان ستون می‌نشینند.
         • اگر هیچ ابزارک جریانِ اصلیِ دارای «بله» نبود ولی ابزارک سایدبار
           تعریف شده باشد، سایدبار کنار اولین گروه اصلی رندر می‌شود تا
           ابزارک‌های سایدبار هرگز گم نشوند.
         • اگر فقط ابزارک سایدبار وجود دارد، ستون سایدبار به‌تنهایی
           رندر می‌شود.
         ============================================================ --}}
    @php
        /* ناحیهٔ هر ابزارک از کاتالوگ تم خوانده می‌شود؛ ناحیهٔ sidebar یعنی
           «فقط ستون سایدبار» و بقیه در جریان اصلیِ مرتب‌شده رندر می‌شوند. */
        $vitArea = fn ($w) => (string) config('front.posts-widgets.' . $w->key . '.area', 'main');

        $vitSide = $widgets->filter(fn ($w) => $vitArea($w) === 'sidebar')->values();
        $vitFlow = $widgets->reject(fn ($w) => $vitArea($w) === 'sidebar')->values();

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

        /** رندر ستون سایدبار (ابزارک‌های ناحیهٔ sidebar به ترتیب پنل) */
        $vitRenderSidebarColumn = function () use ($vitSide, $vitRenderPostWidget) {
            $vitHtml = '';
            foreach ($vitSide as $vitSw) {
                $vitHtml .= '<div id="widget-' . $vitSw->id . '">'
                    . $vitRenderPostWidget($vitSw)
                    . '</div>';
            }
            return $vitHtml;
        };

        /* گروه‌بندی جریان اصلی بر اساس sidebar_active — گروه‌های متوالی */
        $vitGroups = [];
        $vitCur = null;
        foreach ($vitFlow as $vitW) {
            $vitOn = (string) $vitW->option('sidebar_active', 'no') === 'yes';
            if ($vitCur === null || $vitCur['on'] !== $vitOn) {
                $vitCur = ['on' => $vitOn, 'items' => collect()];
                $vitGroups[] = $vitCur;
            }
            $vitCur['items']->push($vitW);
        }

        /* فالبک: ابزارک سایدبار تعریف شده ولی هیچ ابزارک اصلیِ «بله» نیست →
           سایدبار کنار اولین گروه اصلی رندر می‌شود تا ابزارک‌ها نمایش داده شوند. */
        if ($vitSide->count() > 0
            && count($vitGroups) > 0
            && ! collect($vitGroups)->contains(fn ($g) => $g['on'])) {
            $vitGroups[0]['on'] = true;
        }
    @endphp

    {{-- مسیر راهنما (nx-crumbs قالب) --}}
    @php $vitCrumbs = [['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => null]]; @endphp
    @include('front::partials.nexus-breadcrumbs')

    {{-- جریان اصلی — دقیقاً به ترتیب پنل؛ گروه‌های سایدباردار دوستونه --}}
    @foreach ($vitGroups as $vitGroup)
        @if ($vitGroup['on'])
            {{-- گروه سایدباردار: مثل blog.html قالب — ستون محتوا در راست
                 (فرزند اول گرید در RTL) و aside ۳۲۰px در چپ؛ aside همیشه
                 رندر می‌شود (حتی بدون ابزارک سایدبار) --}}
            <section class="nx-section">
                <div class="nx-container">
                    <div class="nx-blog-layout">
                        <div class="nx-blog-main">
                            @foreach ($vitGroup['items'] as $vitW)
                                <div id="widget-{{ $vitW->id }}">{!! $vitRenderPostWidget($vitW) !!}</div>
                            @endforeach
                        </div>
                        <aside class="nx-blog-side" aria-label="ابزارک‌های مجله">
                            {!! $vitRenderSidebarColumn() !!}
                        </aside>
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

    {{-- فالبک نهایی: فقط ابزارک سایدبار وجود دارد و هیچ ابزارک اصلی نیست --}}
    @if (count($vitGroups) === 0 && $vitSide->count() > 0)
        <section class="nx-section">
            <div class="nx-container">
                <div class="nx-blog-layout">
                    <div class="nx-blog-main"></div>
                    <aside class="nx-blog-side" aria-label="ابزارک‌های مجله">
                        {!! $vitRenderSidebarColumn() !!}
                    </aside>
                </div>
            </div>
        </section>
    @endif
@endsection
