{{-- ============================================================
    NexusTheme — b35-follow-strip — کارت‌های رنگی شبکه اجتماعی
    زبان طراحی NEXSU: بنرهای گرادیانی nx-grad-* (توکن‌محور extra-widgets)
    با محتوای nxb-social. منطق قدیمی حفظ شده: آدرس‌های شبکه‌ها + زیرنویس‌ها.
    فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($vitShowTitle && $vitTitle !== '')
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <h2>{{ $vitTitle }}</h2>
                </div>
            </div>
        @endif
        <div class="nxb-grid nxb-grid-4">
            <a class="nxb-social nx-grad-red" href="{{ nexus_copt($widget, 'instagram_url', '#') }}">
                <svg width="22" height="22"><use href="#i-instagram"/></svg>
                <div><div class="nxb-social-t">اینستاگرام</div><div class="nxb-social-s">{{ nexus_copt($widget, 'instagram_sub', 'دنبال‌کننده') }}</div></div>
            </a>
            <a class="nxb-social nx-grad-red" href="{{ nexus_copt($widget, 'telegram_url', '#') }}">
                <svg width="22" height="22"><use href="#i-send"/></svg>
                <div><div class="nxb-social-t">تلگرام</div><div class="nxb-social-s">{{ nexus_copt($widget, 'telegram_sub', 'عضو') }}</div></div>
            </a>
            <a class="nxb-social nx-grad-green" href="{{ nexus_copt($widget, 'whatsapp_url', '#') }}">
                <svg width="22" height="22"><use href="#i-message"/></svg>
                <div><div class="nxb-social-t">واتساپ</div><div class="nxb-social-s">{{ nexus_copt($widget, 'whatsapp_sub', 'عضو') }}</div></div>
            </a>
            <a class="nxb-social nx-grad-gold nxb-social--ink" href="{{ nexus_copt($widget, 'rss_url', '#') }}">
                <svg width="22" height="22"><use href="#i-globe"/></svg>
                <div><div class="nxb-social-t">فید RSS</div><div class="nxb-social-s">{{ nexus_copt($widget, 'rss_sub', 'به‌روزرسانی روزانه') }}</div></div>
            </a>
        </div>
    </div>
</section>
