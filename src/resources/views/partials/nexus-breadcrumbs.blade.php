{{-- NexusTheme — مسیر راهنما (Breadcrumb) — از متغیر $vitCrumbs استفاده می‌کند
     $vitCrumbs = [['t' => 'عنوان', 'u' => 'لینک یا null'], ...]
     (نام متغیر قدیمی برای سازگاری همهٔ فراخوان‌ها حفظ شده است) --}}
@if(!empty($vitCrumbs))
<nav class="nx-container" aria-label="مسیر صفحه" style="padding-block:14px 4px">
    <div class="nx-crumbs">
        <a href="{{ route('front.index') }}">
            <svg width="14" height="14"><use href="#i-home"/></svg> خانه
        </a>
        @foreach($vitCrumbs as $vitCrumb)
            <svg width="12" height="12" style="opacity:.5"><use href="#i-chev-left"/></svg>
            @if(!empty($vitCrumb['u']))
                <a href="{{ $vitCrumb['u'] }}">{{ $vitCrumb['t'] }}</a>
            @else
                <span class="is-current">{{ $vitCrumb['t'] }}</span>
            @endif
        @endforeach
    </div>
</nav>
@endif
