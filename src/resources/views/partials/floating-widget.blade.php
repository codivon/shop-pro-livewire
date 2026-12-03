{{-- =====================================================================
    ویجت شناور پشتیبانی/تماس — مارک‌آپ VITRIN
    ------------------------------------------------------------
    • کلاس‌ها همان قرارداد CSS موجود (assets/css/floating-widget.css) است:
      fw-wrapper / fw-fab / fw-panel / fw-header / fw-tabs / fw-tab-btn /
      fw-tab-pane / fw-channel / fw-contact-* / fw-hours-badge / fw-footer
    • رفتار (باز/بسته، تب‌ها، رنگ اصلی از data-main-color) در
      js/floating-widget.js است که لایهٔ layouts/master آن را لود می‌کند
      (فاز ۱۹۴ — دارایی‌ها مرکزی لود می‌شوند تا در morph پاک نشوند؛
      بنابراین تگ <script> از این پارشیال حذف شد).
    • آیکون‌ها از اسپرایت قالب ویترین (#i-*) — فونت‌آیکون در این تم لود نمی‌شود.
      نگاشت برندها بدون آیکون اختصاصی در اسپرایت: واتساپ→i-message،
      تلگرام→i-send، ایکس→i-at، یوتیوب→i-play، لینکدین→i-link.
    • منطق قدیمی ۱۰۰٪ حفظ: optionها، فیلتر کانال‌ها، شرط‌ها و ترتیب تب‌ها.
====================================================================== --}}

@php
    $fw_enabled = option('fw_enabled', '1');
    if (!$fw_enabled || $fw_enabled === '0') return;

    /* آیکون هر کانال از اسپرایت قالب ویترین خوانده می‌شود (#i-{icon}) */
    $channels = [
        'whatsapp'  => ['label' => option('fw_whatsapp_label', 'پشتیبانی واتساپ'),  'url' => option('fw_whatsapp_url', ''),  'icon' => 'message',   'color' => '#25D366'],
        'telegram'  => ['label' => option('fw_telegram_label', 'پشتیبانی تلگرام'),  'url' => option('fw_telegram_url', ''),  'icon' => 'send',      'color' => '#2AABEE'],
        'instagram' => ['label' => option('fw_instagram_label', 'اینستاگرام'),       'url' => option('fw_instagram_url', ''), 'icon' => 'instagram', 'color' => '#E1306C'],
        'twitter'   => ['label' => option('fw_twitter_label', 'توییتر/ایکس'),        'url' => option('fw_twitter_url', ''),   'icon' => 'at',        'color' => '#000000'],
        'youtube'   => ['label' => option('fw_youtube_label', 'یوتیوب'),             'url' => option('fw_youtube_url', ''),   'icon' => 'play',      'color' => '#FF0000'],
        'linkedin'  => ['label' => option('fw_linkedin_label', 'لینکدین'),           'url' => option('fw_linkedin_url', ''),  'icon' => 'link',      'color' => '#0077B5'],
    ];

    $chat_channels    = array_filter(['whatsapp' => $channels['whatsapp'], 'telegram' => $channels['telegram']], fn($c) => !empty($c['url']));
    $social_channels  = array_filter(array_diff_key($channels, ['whatsapp' => null, 'telegram' => null]), fn($c) => !empty($c['url']));

    $phone   = option('fw_phone', '');
    $email   = option('fw_email', '');
    $address = option('fw_address', '');
    $working_hours = option('fw_working_hours', '');

    $btn_label = option('fw_button_label');
    $main_color = option('fw_main_color', '#5b6af7');
@endphp

<div class="fw-wrapper" data-main-color="{{ $main_color }}">
    <div class="fw-panel" id="fw-panel">
        <!-- Header -->
        <div class="fw-header">
            {{-- فاز ۲۳۷ — دکمهٔ بستن (فقط در موبایل/تمام‌صفحه دیده می‌شود) --}}
            <button type="button" class="fw-close" aria-label="بستن پشتیبانی آنلاین">
                <svg viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
            <p class="fw-header-title">
                <span class="fw-status-dot"></span>
                {{ option('fw_greeting', 'سلام، چطور می‌تونم کمکتون کنم؟') }}
            </p>
            <p class="fw-header-sub">{{ option('fw_sub_greeting', 'تیم پشتیبانی ما آماده‌ی پاسخ‌گویی است') }}</p>
        </div>

        <!-- Tabs -->
        <div class="fw-tabs">
            @if(count($chat_channels))
                <button class="fw-tab-btn fw-tab-active" data-tab="fw-chat">
                    <svg class="ic ic14"><use href="#i-chat"/></svg>
                    گفتگو
                </button>
            @endif
            @if(count($social_channels))
                <button class="fw-tab-btn" data-tab="fw-social">
                    <svg class="ic ic14"><use href="#i-share"/></svg>
                    شبکه‌ها
                </button>
            @endif
            @if($phone || $email || $address)
                <button class="fw-tab-btn" data-tab="fw-contact">
                    <svg class="ic ic14"><use href="#i-phone"/></svg>
                    تماس
                </button>
            @endif
        </div>

        <div class="fw-body">

            {{-- Chat Tab --}}
            @if(count($chat_channels))
                <div class="fw-tab-pane fw-active" id="fw-chat">
                    @if($working_hours)
                        <div class="fw-hours-badge">
                            <svg class="ic ic14"><use href="#i-clock"/></svg>
                            {{ $working_hours }}
                        </div>
                    @endif
                    @foreach($chat_channels as $key => $ch)
                        <a href="{{ $ch['url'] }}" target="_blank" rel="noopener" class="fw-channel">
                            <div class="fw-ch-icon" style="background: {{ $ch['color'] }};">
                                <svg class="ic ic20"><use href="#i-{{ $ch['icon'] }}"/></svg>
                            </div>
                            <div class="fw-ch-info">
                                <p class="fw-ch-name">{{ $ch['label'] }}</p>
                                <p class="fw-ch-sub">پاسخ سریع</p>
                            </div>
                            {{-- i-chevr + rotate(180deg) در CSS = فلش «ادامه» در RTL --}}
                            <svg class="ic ic14 fw-ch-arrow"><use href="#i-chevr"/></svg>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Social Tab --}}
            @if(count($social_channels))
                <div class="fw-tab-pane" id="fw-social">
                    @foreach($social_channels as $key => $ch)
                        <a href="{{ $ch['url'] }}" target="_blank" rel="noopener" class="fw-channel">
                            <div class="fw-ch-icon" style="background: {{ $ch['color'] }};">
                                <svg class="ic ic20"><use href="#i-{{ $ch['icon'] }}"/></svg>
                            </div>
                            <div class="fw-ch-info">
                                <p class="fw-ch-name">{{ $ch['label'] }}</p>
                            </div>
                            <svg class="ic ic14 fw-ch-arrow"><use href="#i-chevr"/></svg>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Contact Tab --}}
            @if($phone || $email || $address)
                <div class="fw-tab-pane" id="fw-contact">
                    @if($phone)
                        <a href="tel:{{ $phone }}" class="fw-contact-item">
                            <div class="fw-contact-icon"><svg class="ic ic16"><use href="#i-phone"/></svg></div>
                            <div class="fw-contact-text">{{ vitrin_fa_num($phone) }}</div>
                        </a>
                    @endif
                    @if($email)
                        <a href="mailto:{{ $email }}" class="fw-contact-item">
                            <div class="fw-contact-icon"><svg class="ic ic16"><use href="#i-mail"/></svg></div>
                            <div class="fw-contact-text">{{ $email }}</div>
                        </a>
                    @endif
                    @if($address)
                        <div class="fw-contact-item">
                            <div class="fw-contact-icon"><svg class="ic ic16"><use href="#i-pin"/></svg></div>
                            <div class="fw-contact-text" style="direction:rtl;">{{ $address }}</div>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        <div class="fw-footer">پشتیبانی آنلاین &middot; {{ option('info_site_title', 'فروشگاه') }}</div>
    </div>

    <!-- FAB — همان حباب گفتگوی قالب (#i-chat = همان path inline قدیمی) -->
    <button class="fw-fab" id="fw-fab" aria-label="پشتیبانی آنلاین">
        <svg class="ic"><use href="#i-chat"/></svg>
        <span class="fw-fab-close">&times;</span>
    </button>

    @if($btn_label)
        <div class="fw-fab-label">{{ $btn_label }}</div>
    @endif

</div>
