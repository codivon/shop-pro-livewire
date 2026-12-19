{{-- ============================================================
    NexusTheme — b22-sidebar-social — شبکه‌های اجتماعی (آمار دنبال‌کننده)
    فاز ۲۳ — ابزارک ناحیهٔ sidebar مجله (مثل کارت شبکه‌های اجتماعی قالب
    مرجع blog.html): ردیف‌های تلگرام/اینستاگرام/یوتیوب/آپارات با شمارش
    دنبال‌کننده و لینک از تنظیمات سایت (social_*).
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitTitle = trim((string) nexus_copt($widget, 'title', 'مجله را دنبال کنید'));
    $vitIcon  = trim((string) nexus_copt($widget, 'icon', 'share'));
    $vitNote  = trim((string) nexus_copt($widget, 'note', ''));

    /* ردیف‌های شبکهٔ اجتماعی — لینک از تنظیمات سایت، شمارش از تنظیمات ویجت */
    $vitSocials = [];
    if (nexus_copt($widget, 'show_telegram', 'yes') === 'yes') {
        $vitSocials[] = [
            'id'    => 'tg',
            'label' => 'کانال تلگرام',
            'unit'  => 'عضو',
            'count' => trim((string) nexus_copt($widget, 'telegram_members', '')),
            'link'  => trim((string) option('social_telegram', '')),
            'icon'  => 'send',
            'tile'  => 'nxm',
        ];
    }
    if (nexus_copt($widget, 'show_instagram', 'yes') === 'yes') {
        $vitSocials[] = [
            'id'    => 'ig',
            'label' => 'اینستاگرام',
            'unit'  => 'دنبال‌کننده',
            'count' => trim((string) nexus_copt($widget, 'instagram_followers', '')),
            'link'  => trim((string) option('social_instagram', '')),
            'icon'  => 'instagram',
            'tile'  => 'nxb-ton--magenta',
        ];
    }
    if (nexus_copt($widget, 'show_youtube', 'yes') === 'yes') {
        $vitSocials[] = [
            'id'    => 'yt',
            'label' => 'یوتیوب',
            'unit'  => 'مشترک',
            'count' => trim((string) nexus_copt($widget, 'youtube_subscribers', '')),
            'link'  => trim((string) option('social_youtube', '')),
            'icon'  => 'youtube',
            'tile'  => 'nxb-ton--red',
        ];
    }
    if (nexus_copt($widget, 'show_aparat', 'no') === 'yes') {
        $vitSocials[] = [
            'id'    => 'ap',
            'label' => 'آپارات',
            'unit'  => 'دنبال‌کننده',
            'count' => trim((string) nexus_copt($widget, 'aparat_followers', '')),
            'link'  => trim((string) option('social_aparat', '')),
            'icon'  => 'video',
            'tile'  => 'nxb-ton--cyan',
        ];
    }
@endphp
@if(count($vitSocials))
    <div class="nx-side-card nxb-soccard{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" {!! $vitStyleAttr !!}>
        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'share' }}"/></svg> {{ $vitTitle }}</div>
        @if($vitNote !== '')
            <div class="nxb-side-note">{{ $vitNote }}</div>
        @endif
        @foreach($vitSocials as $vitS)
            @if($vitS['link'] !== '')
                <a class="nxb-soc" href="{{ $vitS['link'] }}" target="_blank" rel="noopener">
                    <span class="nxb-soc-tile {{ $vitS['tile'] }}"><svg width="16" height="16"><use href="#i-{{ $vitS['icon'] }}"/></svg></span>
                    <span class="nxb-soc-body">
                        <span class="nxb-soc-l">{{ $vitS['label'] }}</span>
                        <span class="nxb-soc-c"><b class="nx-num">{{ nexus_fa_num(str_replace('.', '٫', $vitS['count'])) }}</b> {{ $vitS['unit'] }}</span>
                    </span>
                    <svg class="nxb-soc-arrow" width="14" height="14"><use href="#i-external"/></svg>
                </a>
            @else
                <div class="nxb-soc">
                    <span class="nxb-soc-tile {{ $vitS['tile'] }}"><svg width="16" height="16"><use href="#i-{{ $vitS['icon'] }}"/></svg></span>
                    <span class="nxb-soc-body">
                        <span class="nxb-soc-l">{{ $vitS['label'] }}</span>
                        <span class="nxb-soc-c"><b class="nx-num">{{ nexus_fa_num(str_replace('.', '٫', $vitS['count'])) }}</b> {{ $vitS['unit'] }}</span>
                    </span>
                    <svg class="nxb-soc-arrow" width="14" height="14"><use href="#i-external"/></svg>
                </div>
            @endif
        @endforeach
    </div>
@endif
