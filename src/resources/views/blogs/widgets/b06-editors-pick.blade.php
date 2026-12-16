{{-- ============================================================
    NexusTheme — b06-editors-pick — کارت‌های انتخاب سردبیر
    زبان طراحی NEXSU: پنل تیرهٔ گرادیانی (nx-grad-dark توکن‌محور) +
    نشان nx-badge--amber + گرید nxb-grid از کارت‌های تیرهٔ nxb-ep.
    منطق قدیمی حفظ شده: badge_text/archive_link + فالبک تصویر.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitEP = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
    $vitBadge = trim((string) nexus_copt($widget, 'badge_text', 'انتخاب سردبیر'));
    $vitArchLink = trim((string) nexus_copt($widget, 'archive_link', ''));
    $vitMoreLink = $vitArchLink !== '' ? $vitArchLink : route('front.articles.index');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($vitEP->count())
            <div class="nxb-ep">
                <div class="flex aic jbc g10" style="flex-wrap:wrap;margin-bottom:16px">
                    <span class="nx-badge nx-badge--amber" style="width:max-content"><svg width="12" height="12"><use href="#i-trophy"/></svg> {{ $vitBadge }}</span>
                    <a class="nxb-ep-more" href="{{ $vitMoreLink }}">نمایش همه <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                </div>
                <div class="nxb-grid nxb-grid-3">
                    @foreach($vitEP as $vitP)
                        <a class="nxb-ep-card" href="{{ nexus_article_url($vitP) }}">
                            <img src="{{ $vitP->image ? nexus_img($vitP->image, 320, 320) : theme_asset('img/blog-3.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                            <div class="nxb-ep-t">{{ $vitP->title }}</div>
                            @php $vitA = $vitP->author ?? $vitP->admin; @endphp
                            <div class="nxb-ep-m">{{ $vitA->full_name ?? '' }} · {{ nexus_fa_num(nexus_reading_min($vitP)) }} دقیقه</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
