{{-- ============================================================
    NexusTheme — NX-14 مجلهٔ فروشگاه (ریل مقاله)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ + nx-rail از nx-post-card (پارشیال
    مشترک blog-card). فاز ۲۱ — نوار marquee اصطلاحات زیر ریل به درخواست
    کاربر کامل حذف شد (همراه گزینه‌های show_ticker/ticker_terms/ticker_speed
    از کاتالوگ).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'مجله‌ی فروشگاه', 'NEXSU MAG', 'راهنمای خرید، بررسی واقعی و ترفندها', route('front.articles.index'), 'همه مقالات');
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxPosts = nexus_widget_posts($widget, ['count' => $nxCount, 'source' => nexus_copt($widget, 'source', 'latest')]);
    $nxRailId = 'nxMag' . ($widget->id ?? uniqid());
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مجله">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        @if(count($nxPosts))
            <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxPosts as $nxPost)
                    @include('front::partials.blog-card', ['post' => $nxPost])
                @endforeach
            </div>
        @endif
    </div>
</section>
