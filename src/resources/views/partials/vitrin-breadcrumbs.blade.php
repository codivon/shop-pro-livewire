{{-- VITRIN Theme — مسیر راهنما (Breadcrumb) — از متغیر $vitCrumbs استفاده می‌کند
     $vitCrumbs = [['t' => 'عنوان', 'u' => 'لینک یا null'], ...] --}}
@if(!empty($vitCrumbs))
<nav class="wrap-w" aria-label="مسیر صفحه" style="padding-block:14px 4px">
    <div class="row g8 fs12 sub wrap-f">
        <a href="{{ route('front.index') }}" class="row g4" style="align-items:center">
            <svg class="ic ic14"><use href="#i-home"/></svg> خانه
        </a>
        @foreach($vitCrumbs as $vitCrumb)
            <svg class="ic ic12" style="opacity:.5"><use href="#i-chevl"/></svg>
            @if(!empty($vitCrumb['u']))
                <a href="{{ $vitCrumb['u'] }}">{{ $vitCrumb['t'] }}</a>
            @else
                <span class="fw7" style="color:var(--ink)">{{ $vitCrumb['t'] }}</span>
            @endif
        @endforeach
    </div>
</nav>
@endif
