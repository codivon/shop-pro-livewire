{{-- ============================================================
    VITRIN Theme — b12-comparison-teaser — تک‌کارت مقایسه افقی
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitComp = vitrin_widget_posts($widget, ['count' => 1])->first();
            $vitBadge = trim((string) vitrin_copt($widget, 'badge_text', 'مقایسه'));
            $vitBadgeColor = trim((string) vitrin_copt($widget, 'badge_color', 'violet'));
        @endphp
        @if($vitComp)
            <article class="postrow">
                <a href="{{ vitrin_article_url($vitComp) }}" class="pimg">
                    <img src="{{ $vitComp->image ? asset($vitComp->image) : theme_asset('img/blog/laptop.jpg') }}" alt="{{ $vitComp->title }}" loading="lazy">
                    <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--{{ $vitBadgeColor }})">{{ $vitBadge }}</span>
                </a>
                <div class="pbody">
                    <a href="{{ vitrin_article_url($vitComp) }}" class="ptitle">{{ $vitComp->title }}</a>
                    <p class="fs11 sub clamp2 fw5">{{ vitrin_excerpt($vitComp, 30) }}</p>
                    <div class="row between mt8 wrap-f g10">
                        @php $vitA = $vitComp->author ?? $vitComp->admin; @endphp
                        <div class="row g8"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitComp) }}">{{ mb_substr($vitA->full_name ?? '?', 0, 1) }}</span><span class="fs11 fw8">{{ $vitA->full_name ?? '' }}</span></div>
                        <div class="row g12 fs10 sub fw6">
                            <span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitComp)) }} دقیقه</span>
                            <span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt((int)($vitComp->view ?? 0)) }}</span>
                        </div>
                    </div>
                </div>
            </article>
        @endif
    </div>
</section>
