{{-- ============================================================
    NexusTheme — b24-infographics — کارت‌های آمار بصری
    زبان طراحی NEXSU: nx-card + گرید nxb-grid-3؛ نمودار میله‌ای/دایره‌ای
    با توکن‌ها. منطق قدیمی حفظ شده: nexus_widget_blog_stats + اسلات‌ها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitStats = nexus_widget_blog_stats($widget);

    $head = nexus_head_data($widget, 'مجله در یک نگاه', 'آمارهای بصری خوانندگان و محتوا', 'trend');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'trend' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        <div class="nxb-grid nxb-grid-3">
            <div class="nx-card nx-card-pad nxb-info">
                <div class="nxb-info-fig">
                    <div class="nxb-bars" aria-hidden="true">
                        <i style="height:35%"></i><i style="height:60%"></i><i style="height:80%"></i><i style="height:95%"></i>
                    </div>
                </div>
                <div class="nxb-info-t">{{ nexus_copt($widget, 'slot1_title', 'مقالات منتشرشده در ۶ ماه') }}</div>
                <div class="nxb-info-d">{{ nexus_copt($widget, 'slot1_desc', 'روند انتشار رو به رشد است.') }}</div>
                <a class="nxb-info-link" href="#"> {{ nexus_copt($widget, 'link_text', 'مشاهده گزارش') }} <svg width="12" height="12"><use href="#i-arrow-left"/></svg></a>
            </div>
            <div class="nx-card nx-card-pad nxb-info">
                <div class="nxb-info-fig">
                    @php $vitPct = min(100, max(10, (int) ($vitStats['posts'] ?? 50))); @endphp
                    <div class="nxb-donut" style="--pct:{{ $vitPct }}%">
                        <span>{{ nexus_fa_num($vitPct) }}٪</span>
                    </div>
                </div>
                <div class="nxb-info-t">{{ nexus_copt($widget, 'slot2_title', 'جستجوی «خرید اقساطی»') }}</div>
                <div class="nxb-info-d">{{ nexus_copt($widget, 'slot2_desc', 'بیش از نیمی از جستجوها مرتبط با اقساط است.') }}</div>
                <a class="nxb-info-link" href="#">{{ nexus_copt($widget, 'link_text', 'جزئیات بیشتر') }} <svg width="12" height="12"><use href="#i-arrow-left"/></svg></a>
            </div>
            <div class="nx-card nx-card-pad nxb-info">
                <div class="nxb-info-fig">
                    <div class="flex aic g8">
                        <span class="nx-badge nx-badge--magenta">۱</span><svg width="13" height="13" style="opacity:.5"><use href="#i-chev-left"/></svg>
                        <span class="nx-badge nx-badge--amber">۲</span><svg width="13" height="13" style="opacity:.5"><use href="#i-chev-left"/></svg>
                        <span class="nx-badge nx-badge--green">۳</span>
                    </div>
                </div>
                <div class="nxb-info-t">{{ nexus_copt($widget, 'slot3_title', 'سه قدم تا اولین نوشته') }}</div>
                <div class="nxb-info-d">{{ nexus_copt($widget, 'slot3_desc', 'ثبت‌نام، انتخاب دسته و ارسال پیش‌نویس.') }}</div>
                <a class="nxb-info-link" href="#">{{ nexus_copt($widget, 'link_text', 'شرایط همکاری') }} <svg width="12" height="12"><use href="#i-arrow-left"/></svg></a>
            </div>
        </div>
    </div>
</section>
