{{-- ============================================================
    VITRIN Theme — B-38 فراخوان کتاب الکترونیکی (Ebook CTA)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — bbox grad-gold row between
    داده:    لینک دانلود + تصویر جلد + توضیح
    آپشن‌ها: title, subtitle, bg_style, bg_custom, container, mt, mb,
    cover_image, description, button_text, button_url, meta
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCover = $widget->option('cover_image', '');
    $vitDesc = trim($widget->option('description', ''));
    $vitBtn = trim($widget->option('button_text', '')) ?: 'دانلود رایگان';
    $vitUrl = trim($widget->option('button_url', ''));
    $vitMeta = trim($widget->option('meta', ''));
    $vitTitle = trim($widget->option('title', '')) ?: 'کتاب رایگان';
    $vitSubtitle = trim($widget->option('subtitle', ''));
    if (!$vitSubtitle && $vitMeta) $vitSubtitle = $vitMeta;
    if (!$vitSubtitle && $vitDesc) $vitSubtitle = $vitDesc;
@endphp
@if($vitUrl || $vitCover)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <a class="bbox grad-gold row between wrap-f g14" href="{{ $vitUrl ?: '#' }}" style="color:var(--ink)">
            <div class="row g14">
                @if($vitCover)
                    <img src="{{ asset($vitCover) }}" alt="{{ $vitTitle }}" style="width:64px;height:84px;object-fit:cover;border-radius:8px">
                @else
                    <span class="sec-ico" style="background:rgba(23,20,28,.1)"><svg class="ic ic20"><use href="#i-book"/></svg></span>
                @endif
                <div>
                    <div class="btitle">{{ $vitTitle }}</div>
                    @if($vitSubtitle) <div class="bsub" style="color:var(--sub)">{{ $vitSubtitle }}</div> @endif
                </div>
            </div>
            <span class="btn btn-ink">{{ $vitBtn }}</span>
        </a>
    </div>
</section>
@endif
