{{-- ============================================================
    NexusTheme — b23-sortbar — نوار مرتب‌سازی و تغییر نما
    زبان طراحی NEXSU: ردیف چیپ‌های nx-chip با is-on (قرارداد blog.html).
    منطق قدیمی حفظ شده: fullUrlWithQuery با پارامتر sort.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitLabel = trim((string) nexus_copt($widget, 'label', 'مرتب‌سازی:'));
    $vitCurrentSort = (string) request('sort', 'latest');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        <div class="nxb-sortbar">
            <span class="nxb-sort-l">{{ $vitLabel }}</span>
            <a class="nx-chip nxb-chip-sm{{ $vitCurrentSort === 'latest' ? ' is-on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}">جدیدترین</a>
            <a class="nx-chip nxb-chip-sm{{ $vitCurrentSort === 'most_viewed' ? ' is-on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'most_viewed']) }}">پربازدید</a>
            <a class="nx-chip nxb-chip-sm{{ $vitCurrentSort === 'most_popular' ? ' is-on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'most_popular']) }}">محبوب‌ترین</a>
            <a class="nx-chip nxb-chip-sm{{ $vitCurrentSort === 'most_commented' ? ' is-on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'most_commented']) }}">پرنظرترین</a>
        </div>
    </div>
</section>
