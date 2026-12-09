{{-- ============================================================
    VITRIN Theme — B-30 خبرنامه روزانه (نوار)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > iconline > ico + t1/t2 + btn
    گزینه‌ها: title, subtitle, button_text, button_link, mt, mb
    ============================================================ --}}
@php
    $attrs  = vitrin_section_attrs($widget);
    $vitTitle = trim($widget->option('title', '')) ?: 'خبرنامه روزانه مجله';
    $vitSub = trim(vitrin_copt($widget, 'subtitle', '')) ?: 'هر صبح ساعت ۸؛ خلاصه تمام مطالب در یک ایمیل';
    $vitBtnText = trim(vitrin_copt($widget, 'button_text', '')) ?: 'عضویت';
    $vitBtnLink = trim(vitrin_copt($widget, 'button_link', ''));
@endphp
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="iconline">
            <span class="ico soft-red"><svg class="ic ic20"><use href="#i-mail"/></svg></span>
            <div><div class="t1">{{ $vitTitle }}</div><div class="t2">{{ $vitSub }}</div></div>
            @if($vitBtnLink)
                <a class="btn btn-soft-red btn-sm ms-auto" href="{{ $vitBtnLink }}">{{ $vitBtnText }}</a>
            @else
                <button class="btn btn-soft-red btn-sm ms-auto" data-toggle>{{ $vitBtnText }}</button>
            @endif
        </div>
    </div>
</section>
