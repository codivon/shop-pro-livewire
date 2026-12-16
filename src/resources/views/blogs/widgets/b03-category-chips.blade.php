{{-- ============================================================
    NexusTheme — b03-category-chips — چیپ‌های فیلتر دسته‌بندی با تعداد
    زبان طراحی NEXSU: nx-chip قالب (blog.html [NB-010]) — فعال با is-on.
    منطق قدیمی حفظ شده: nexus_widget_blog_categories + پارامتر cat و
    حالت پیش‌فرض «چیپ اول فعال».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @php
            $vitCats = nexus_widget_blog_categories($widget, max(3, (int) $widget->option('count', 8)));
            $vitActiveCat = (string) request('cat', '');
        @endphp
        @if($vitCats->count())
            <div class="flex g8" style="flex-wrap:wrap">
                @foreach($vitCats as $vitCat)
                    @php $vitChipOn = $vitActiveCat !== '' ? $vitActiveCat === $vitCat->slug : $loop->first; @endphp
                    <a class="nx-chip{{ $vitChipOn ? ' is-on' : '' }}" href="{{ route('front.articles.index', ['cat' => $vitCat->slug]) }}">
                        {{ $vitCat->title }} <span class="nxb-chip-cnt">{{ nexus_fa_num($vitCat->post_count ?? 0) }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
