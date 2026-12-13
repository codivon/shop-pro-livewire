{{-- ============================================================
    VITRIN Theme — b06-editors-pick — کارت‌های تیره انتخاب سردبیر
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitEP = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
            $vitBadge = trim((string) vitrin_copt($widget, 'badge_text', 'انتخاب سردبیر'));
            $vitArchLink = trim((string) vitrin_copt($widget, 'archive_link', ''));
            $vitMoreLink = $vitArchLink !== '' ? $vitArchLink : route('front.articles.index');
        @endphp
        @if($vitEP->count())
            <div class="grad-dark r24 p24">
                <div class="row between mb16 wrap-f g10">
                    <span class="badge b-gold"><svg class="ic ic12"><use href="#i-crown"/></svg> {{ $vitBadge }}</span>
                    <a class="sec-more" href="{{ $vitMoreLink }}" style="color:#fff">نمایش همه <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                </div>
                <div class="grid gc3">
                    @foreach($vitEP as $vitP)
                        <a class="col g10" href="{{ vitrin_article_url($vitP) }}">
                            <img class="r14" style="height:120px;width:100%;object-fit:cover" src="{{ $vitP->image ? vitrin_img($vitP->image, 320, 320) : theme_asset('img/blog/news.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                            <div class="fs13 fw8 white clamp2">{{ $vitP->title }}</div>
                            @php $vitA = $vitP->author ?? $vitP->admin; @endphp
                            <div class="fs10" style="color:rgba(255,255,255,.5)">{{ $vitA->full_name ?? '' }} · {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
