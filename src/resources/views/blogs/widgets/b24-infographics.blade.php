{{-- ============================================================
    VITRIN Theme — b24-infographics — کارت‌های آمار بصری
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitStats = vitrin_widget_blog_stats($widget);
        @endphp
        {!! vitrin_section_head($widget, 'مجله در یک نگاه', 'آمارهای بصری خوانندگان و محتوا', 'trend') !!}
        <div class="grid gc3">
            <div class="infocard">
                <div class="ifig">
                    <div class="bars">
                        <i style="height:35%"></i><i style="height:60%"></i><i style="height:80%"></i><i style="height:95%"></i>
                    </div>
                </div>
                <div class="fs13 fw9">{{ vitrin_copt($widget, 'slot1_title', 'مقالات منتشرشده در ۶ ماه') }}</div>
                <div class="fs11 sub">{{ vitrin_copt($widget, 'slot1_desc', 'روند انتشار رو به رشد است.') }}</div>
                <a class="fs11 red fw8" href="#">{{ vitrin_copt($widget, 'link_text', 'مشاهده گزارش') }}</a>
            </div>
            <div class="infocard">
                <div class="ifig">
                    @php $vitPct = min(100, max(10, (int) ($vitStats['posts'] ?? 50))); @endphp
                    <div style="width:86px;height:86px;border-radius:50%;background:conic-gradient(var(--green) 0 {{ $vitPct }}%,var(--line) {{ $vitPct }}% 100%);display:grid;place-items:center">
                        <span class="fs14 fw9 green" style="background:#fff;width:62px;height:62px;border-radius:50%;display:grid;place-items:center">{{ vitrin_fa_num($vitPct) }}٪</span>
                    </div>
                </div>
                <div class="fs13 fw9">{{ vitrin_copt($widget, 'slot2_title', 'جستجوی «خرید اقساطی»') }}</div>
                <div class="fs11 sub">{{ vitrin_copt($widget, 'slot2_desc', 'بیش از نیمی از جستجوها مرتبط با اقساط است.') }}</div>
                <a class="fs11 red fw8" href="#">{{ vitrin_copt($widget, 'link_text', 'جزئیات بیشتر') }}</a>
            </div>
            <div class="infocard">
                <div class="ifig">
                    <div class="row g8">
                        <span class="badge b-red">۱</span><svg class="ic ic14 sub"><use href="#i-chevl"/></svg>
                        <span class="badge b-gold">۲</span><svg class="ic ic14 sub"><use href="#i-chevl"/></svg>
                        <span class="badge b-green">۳</span>
                    </div>
                </div>
                <div class="fs13 fw9">{{ vitrin_copt($widget, 'slot3_title', 'سه قدم تا اولین نوشته') }}</div>
                <div class="fs11 sub">{{ vitrin_copt($widget, 'slot3_desc', 'ثبت‌نام، انتخاب دسته و ارسال پیش‌نویس.') }}</div>
                <a class="fs11 red fw8" href="#">{{ vitrin_copt($widget, 'link_text', 'شرایط همکاری') }}</a>
            </div>
        </div>
    </div>
</section>
