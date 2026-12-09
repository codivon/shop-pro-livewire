{{-- ============================================================
    VITRIN Theme — b26-interview-card — تک‌کارت گفت‌وگو با آواتار
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitInt = vitrin_widget_posts($widget, ['count' => 1])->first();
            $vitBadge = trim((string) vitrin_copt($widget, 'badge_text', 'گفت‌وگو'));
        @endphp
        @if($vitInt)
            <article class="postrow">
                <div class="pimg grad-dark" style="display:grid;place-items:center">
                    @php $vitA = $vitInt->author ?? $vitInt->admin; @endphp
                    <span class="avatar av-64" style="background:rgba(255,255,255,.14)">{{ mb_substr($vitA->full_name ?? '?', 0, 1) }}</span>
                </div>
                <div class="pbody">
                    <span class="badge b-soft-red" style="width:fit-content">{{ $vitBadge }}</span>
                    <a href="{{ vitrin_article_url($vitInt) }}" class="ptitle">{{ $vitInt->title }}</a>
                    <p class="fs11 sub clamp2 fw5">{{ vitrin_excerpt($vitInt, 30) }}</p>
                    <div class="row between mt8 wrap-f g10">
                        <div class="row g8"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitInt) }}">{{ mb_substr($vitA->full_name ?? '?', 0, 1) }}</span><span class="fs11 fw8">{{ $vitA->full_name ?? '' }}</span></div>
                        <div class="row g12 fs10 sub fw6">
                            <span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitInt)) }} دقیقه</span>
                            <span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt((int)($vitInt->view ?? 0)) }}</span>
                        </div>
                    </div>
                </div>
            </article>
        @endif
    </div>
</section>
