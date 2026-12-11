{{-- ============================================================
    VITRIN Theme — b35-follow-strip — کارت‌های رنگی شبکه اجتماعی
    فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
        @endphp
        @if($vitShowTitle && $vitTitle !== '')
            <div class="sec-head"><h2 class="sec-title">{{ $vitTitle }}</h2></div>
        @endif
        <div class="grid gc4">
            <a class="bbox grad-red" href="{{ vitrin_copt($widget, 'instagram_url', '#') }}" style="min-height:100px">
                <div class="row g10"><svg class="ic ic24"><use href="#i-instagram"/></svg><div><div class="btitle fs14">اینستاگرام</div><div class="bsub">{{ vitrin_copt($widget, 'instagram_sub', 'دنبال‌کننده') }}</div></div></div>
            </a>
            <a class="bbox grad-violet" href="{{ vitrin_copt($widget, 'telegram_url', '#') }}" style="min-height:100px">
                <div class="row g10"><svg class="ic ic24"><use href="#i-send"/></svg><div><div class="btitle fs14">تلگرام</div><div class="bsub">{{ vitrin_copt($widget, 'telegram_sub', 'عضو') }}</div></div></div>
            </a>
            <a class="bbox grad-green" href="{{ vitrin_copt($widget, 'whatsapp_url', '#') }}" style="min-height:100px">
                <div class="row g10"><svg class="ic ic24"><use href="#i-message"/></svg><div><div class="btitle fs14">واتساپ</div><div class="bsub">{{ vitrin_copt($widget, 'whatsapp_sub', 'عضو') }}</div></div></div>
            </a>
            <a class="bbox grad-gold" href="{{ vitrin_copt($widget, 'rss_url', '#') }}" style="min-height:100px;color:var(--ink)">
                <div class="row g10"><svg class="ic ic24"><use href="#i-rss"/></svg><div><div class="btitle fs14">فید RSS</div><div class="bsub" style="color:var(--sub)">{{ vitrin_copt($widget, 'rss_sub', 'به‌روزرسانی روزانه') }}</div></div></div>
            </a>
        </div>
    </div>
</section>
