{{-- ============================================================
    VITRIN Theme — b30-daily-digest — خبرنامه خطی فشرده
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'خبرنامه روزانه مجله'));
            $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
            $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'mail'));
            $vitLink = trim((string) vitrin_copt($widget, 'link', '#newsletter'));
        @endphp
        <div class="iconline">
            <span class="ico soft-red"><svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg></span>
            <div>
                <div class="t1">{{ $vitTitle }}</div>
                @if($vitSub)<div class="t2">{{ $vitSub }}</div>@endif
            </div>
            <a class="btn btn-soft-red btn-sm ms-auto" href="{{ $vitLink }}">{{ $vitBtn }}</a>
        </div>
    </div>
</section>
