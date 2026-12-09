{{-- ============================================================
    VITRIN Theme — B-39 فراخوان دوره آموزشی (Course CTA)
    ------------------------------------------------------------
    مارک‌آپ: مشابه B-38 ولی با grad-green و آیکون دوره
    داده:    لینک دوره + تصویر + توضیح
    آپشن‌ها: title, subtitle, bg_style, bg_custom, container, mt, mb,
    course_image, course_title, button_text, button_url, meta
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitImg = $widget->option('course_image', '');
    $vitCourseTitle = trim($widget->option('course_title', ''));
    $vitBtn = trim($widget->option('button_text', '')) ?: 'ثبت‌نام در دوره';
    $vitUrl = trim($widget->option('button_url', ''));
    $vitMeta = trim($widget->option('meta', ''));
    $vitTitle = trim($widget->option('title', '')) ?: 'دوره آموزشی';
    $vitSubtitle = trim($widget->option('subtitle', ''));
    if (!$vitSubtitle && $vitMeta) $vitSubtitle = $vitMeta;
@endphp
@if($vitUrl || $vitImg)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <a class="bbox grad-green row between wrap-f g14" href="{{ $vitUrl ?: '#' }}" style="color:#fff">
            <div class="row g14">
                @if($vitImg)
                    <img src="{{ asset($vitImg) }}" alt="{{ $vitCourseTitle ?: $vitTitle }}" style="width:64px;height:64px;object-fit:cover;border-radius:12px">
                @else
                    <span class="sec-ico" style="background:rgba(255,255,255,.15)"><svg class="ic ic20"><use href="#i-play"/></svg></span>
                @endif
                <div>
                    <div class="btitle">{{ $vitCourseTitle ?: $vitTitle }}</div>
                    @if($vitSubtitle) <div class="bsub">{{ $vitSubtitle }}</div> @endif
                </div>
            </div>
            <span class="btn btn-white">{{ $vitBtn }}</span>
        </a>
    </div>
</section>
@endif
