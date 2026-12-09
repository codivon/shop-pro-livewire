{{-- ============================================================
    VITRIN Theme — B-21 شبکه‌های اجتماعی (Sidebar Social)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > row > col tc (sharebtn + count)
    داده:    لینک‌های شبکه‌های اجتماعی از تنظیمات قالب
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, instagram_url,
    telegram_url, youtube_url, aparat_url, show_counts, button_style, icon_color
    ============================================================ --}}
@php
    $vitInsta = $widget->option('instagram_url', '#');
    $vitTg = $widget->option('telegram_url', '#');
    $vitYt = $widget->option('youtube_url', '#');
    $vitAp = $widget->option('aparat_url', '#');
    $vitShowCounts = $widget->option('show_counts', 'yes') === 'yes';
    $vitBtnStyle = $widget->option('button_style', 'circle');
    $vitIconColor = $widget->option('icon_color', 'red');
    $vitTitle = trim($widget->option('title', '')) ?: 'مجله را دنبال کنید';
    $vitInstaCount = option('social_instagram_count', '');
    $vitTgCount = option('social_telegram_count', '');
    $vitYtCount = option('social_youtube_count', '');
    $vitApCount = option('social_aparat_count', '');
@endphp
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-share"/></svg> {{ $vitTitle }}</div>
    <div class="row g10 wrap-f">
        @if($vitInsta !== '')
            <div class="col g4 tc">
                <a class="sharebtn {{ $vitBtnStyle === 'square' ? 'sq' : ($vitBtnStyle === 'pill' ? 'pill' : '') }}" href="{{ $vitInsta }}" aria-label="اینستاگرام" target="_blank" rel="noopener"><svg class="ic ic18"><use href="#i-instagram"/></svg></a>
                @if($vitShowCounts && $vitInstaCount) <span class="fs10 sub fw7">{{ vitrin_fa_num($vitInstaCount) }}</span> @endif
            </div>
        @endif
        @if($vitTg !== '')
            <div class="col g4 tc">
                <a class="sharebtn tg {{ $vitBtnStyle === 'square' ? 'sq' : ($vitBtnStyle === 'pill' ? 'pill' : '') }}" href="{{ $vitTg }}" aria-label="تلگرام" target="_blank" rel="noopener"><svg class="ic ic18"><use href="#i-send"/></svg></a>
                @if($vitShowCounts && $vitTgCount) <span class="fs10 sub fw7">{{ vitrin_fa_num($vitTgCount) }}</span> @endif
            </div>
        @endif
        @if($vitYt !== '')
            <div class="col g4 tc">
                <a class="sharebtn yt {{ $vitBtnStyle === 'square' ? 'sq' : ($vitBtnStyle === 'pill' ? 'pill' : '') }}" href="{{ $vitYt }}" aria-label="یوتیوب" target="_blank" rel="noopener"><svg class="ic ic18"><use href="#i-youtube"/></svg></a>
                @if($vitShowCounts && $vitYtCount) <span class="fs10 sub fw7">{{ vitrin_fa_num($vitYtCount) }}</span> @endif
            </div>
        @endif
        @if($vitAp !== '')
            <div class="col g4 tc">
                <a class="sharebtn ap {{ $vitBtnStyle === 'square' ? 'sq' : ($vitBtnStyle === 'pill' ? 'pill' : '') }}" href="{{ $vitAp }}" aria-label="آپارات" target="_blank" rel="noopener"><svg class="ic ic18"><use href="#i-video"/></svg></a>
                @if($vitShowCounts && $vitApCount) <span class="fs10 sub fw7">{{ vitrin_fa_num($vitApCount) }}</span> @endif
            </div>
        @endif
    </div>
</div>
