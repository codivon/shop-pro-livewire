{{-- ============================================================
     VITRIN Theme — فوتر فروشگاه (trust-strip + footer-main + fcopy)
     لینک‌ها از گروه‌های لینک پنل ادمین + شبکه‌های اجتماعی از تنظیمات
     ============================================================ --}}

@php
    $vitSiteTitle = option('info_site_title', 'اوپاشاپ');
    $vitLogo = trim((string) option('info_logo', ''));
    /* فاز ۲۹۲ — لوگوی دارک‌مود (هم‌قرارداد هدر) */
    $vitLogoDark = trim((string) option('info_logo_dark', ''));

    /* متن دربارهٔ ما */
    $vitAboutText = trim((string) option('info_footer_text', ''))
        ?: trim((string) option('info_about_us', ''))
        ?: trim((string) option('info_short_description', ''));

    /* شبکه‌های اجتماعی */
    $vitSocialKeys = [
        'social_instagram' => ['i-instagram', 'اینستاگرام'],
        'social_telegram'  => ['i-send',      'تلگرام'],
        'social_whatsapp'  => ['i-message',   'واتس‌اپ'],
        'social_eitaa'     => ['i-send',      'ایتا'],
        'social_x'         => ['i-at',        'توییتر (ایکس)'],
        'social_aparat'    => ['i-video',     'آپارات'],
        'social_youtube'   => ['i-video',     'یوتیوب'],
        'social_linkedin'  => ['i-external',  'لینکدین'],
        'social_rubika'    => ['i-message',   'روبیکا'],
        'social_bale'      => ['i-message',   'بله'],
    ];
    $vitSocials = collect($vitSocialKeys)->filter(fn ($v, $k) => trim((string) option($k, '')) !== '');

    /* گروه‌های لینک پنل که واقعاً لینک دارند */
    $vitFilledGroups = collect($footer_links)->filter(
        fn ($group) => $links->where('link_group_id', $group['key'])->isNotEmpty()
    )->values();

    /* فاز ۱۵ — لینک‌های فوتر اختصاصی قالب (امکانات قالب ← لینک‌های فوتر):
       اگر دادهٔ جدید موجود باشد، همان منبع اصلی فوتر می‌شود
       (گروه‌ها با enabled/pages فیلتر شده + لینک‌ها با enabled/new_tab)؛
       وگرنه فالبک به گروه‌های قدیمی پنل (جدول links). */
    $vitThemeLinkGroups = function_exists('vitrin_footer_link_groups') ? vitrin_footer_link_groups() : [];

    /* نشان‌های اعتماد پنل (تب مجوزها) */
    $vitBadges = [];
    try { $vitBadges = front_trust_badges(); } catch (\Throwable $e) { $vitBadges = []; }
@endphp

@php
    /* فاز ۲۳۷ — نوار اعتماد فوتر با کلید «تنظیمات قالب ← فوتر» خاموش/روشن می‌شود؛
       نسخهٔ ابزارکی آن (W-89) برای قرارگیری در هر صفحه در ابزارک‌ها موجود است. */
    $vitFooterTrust = option('vitrin_footer_trust_status', 'yes') !== 'no';
@endphp

<footer>
    @if($vitFooterTrust)
    {{-- نوار اعتماد --}}
    <div class="trust-strip">
        <div class="wrap-w">
            <div class="trust"><span class="ico soft-green"><svg class="ic ic20"><use href="#i-truck"/></svg></span><div><div class="t1">ارسال سریع</div><div class="t2">به سراسر ایران</div></div></div>
            <div class="trust"><span class="ico soft-red"><svg class="ic ic20"><use href="#i-shield"/></svg></span><div><div class="t1">ضمانت اصالت</div><div class="t2">کالای اصل و اورجینال</div></div></div>
            <div class="trust"><span class="ico soft-orange"><svg class="ic ic20"><use href="#i-refresh"/></svg></span><div><div class="t1">۷ روز بازگشت</div><div class="t2">بدون قید و شرط</div></div></div>
            <div class="trust"><span class="ico soft-violet"><svg class="ic ic20"><use href="#i-wallet"/></svg></span><div><div class="t1">پرداخت امن</div><div class="t2">درگاه بانکی معتبر</div></div></div>
            <div class="trust"><span class="ico soft-teal"><svg class="ic ic20"><use href="#i-headset"/></svg></span><div><div class="t1">پشتیبانی ۲۴/۷</div><div class="t2">همه‌روزه کنار شما</div></div></div>
        </div>
    </div>
    @endif

    <div class="footer-main">
        <div class="wrap-w">
            <div class="footer-grid">
                {{-- ستون برند --}}
                <div class="fcol">
                    <a class="brandlogo{{ $vitLogoDark ? ' vit-has-darklogo' : '' }}" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
                        @if($vitLogo)
                            {{-- فاز ۲۸۵ — لوگو پاسخگو تا ۳۰۰px (نمایش ≈۴۰px + رتینا)
                                 فاز ۲۹۲ — رندر دوتایی لوگو برای دارک‌مود (هم‌قرارداد هدر) --}}
                            @php
                                $vitLogoDimF = vitrin_img_dim($vitLogo);
                                $vitLogoDarkDimF = $vitLogoDark ? vitrin_img_dim($vitLogoDark) : null;
                            @endphp
                            <img class="vit-logo-light" src="{{ vitrin_img($vitLogo, 300, 300) }}"
                                 width="{{ $vitLogoDimF[0] ?? 300 }}" height="{{ $vitLogoDimF[1] ?? 120 }}"
                                 alt="{{ $vitSiteTitle }}" style="width:auto;max-height:40px">
                            @if($vitLogoDark)
                                <img class="vit-logo-dark" src="{{ vitrin_img($vitLogoDark, 300, 300) }}"
                                     width="{{ $vitLogoDarkDimF[0] ?? 300 }}" height="{{ $vitLogoDarkDimF[1] ?? 120 }}"
                                     alt="{{ $vitSiteTitle }}" style="width:auto;max-height:40px">
                            @endif
                        @else
                            <span class="mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg></span>
                            <span><span class="t1">{{ $vitSiteTitle }}</span><span class="t2">{{ $vitSiteTitle }}</span></span>
                        @endif
                    </a>
                    @if($vitAboutText)
                        <p class="fdesc">{{ $vitAboutText }}</p>
                    @endif
                    @if($vitSocials->isNotEmpty())
                        <div class="fsoc">
                            @foreach($vitSocials as $key => [$icon, $label])
                                <a href="{{ option($key) }}" target="_blank" rel="noopener nofollow" aria-label="{{ $label }}" title="{{ $label }}">
                                    <svg class="ic ic18"><use href="#{{ $icon }}"/></svg>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ستون‌های لینک — فاز ۱۵: دادهٔ اختصاصی قالب اولویت دارد؛
                     وگرنه فالبک به گروه‌های قدیمی پنل --}}
                @if(count($vitThemeLinkGroups))
                    @foreach(collect($vitThemeLinkGroups)->take(3) as $vitThemeGroup)
                        <div class="fcol">
                            <div class="ftitle">{{ $vitThemeGroup['title'] }}</div>
                            <ul>
                                @foreach(collect($vitThemeGroup['links'])->take(7) as $vitThemeLink)
                                    <li><a href="{{ $vitThemeLink['url'] }}" @if($vitThemeLink['new_tab']) target="_blank" rel="noopener" @endif>{{ $vitThemeLink['title'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                @else
                    @foreach($vitFilledGroups->take(3) as $vitGroup)
                        <div class="fcol">
                            <div class="ftitle">{{ option('link_groups_' . $vitGroup['key'], $vitGroup['name']) }}</div>
                            <ul>
                                @foreach($links->where('link_group_id', $vitGroup['key'])->take(6) as $vitLink)
                                    <li><a href="{{ $vitLink->link }}">{{ $vitLink->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                @endif

                {{-- ستون مجله (وقتی گروه کم است کامل‌تر می‌شود) --}}
                @if(count($vitThemeLinkGroups) === 0 && $vitFilledGroups->count() < 4)
                    <div class="fcol">
                        <div class="ftitle">مجله {{ $vitSiteTitle }}</div>
                        <ul>
                            <li><a href="{{ route('front.blog.index') }}">آخرین مقالات</a></li>
                            <li><a href="{{ route('front.articles.index') }}">همه مقالات</a></li>
                            <li><a href="{{ route('front.products.specials') }}">شگفت‌انگیزها</a></li>
                            <li><a href="{{ route('front.products.discount') }}">تخفیف‌ها</a></li>
                        </ul>
                    </div>
                @endif

                {{-- نشان‌های اعتماد --}}
                @if($vitBadges)
                    <div class="fbadge">
                        @foreach($vitBadges as $vitBadge)
                            @if($vitBadge['type'] === 'html')
                                {{-- فاز ۲۸۵ — PageSpeed: «Links do not have a discernible name» —
                                     کد HTML ادمین (مثل نشان enamad) لینک بدون متن دارد؛
                                     aria-label لینک و alt خالیِ تصویر داخلش را پر می‌کنیم --}}
                                @php
                                    $vitBadgeCode = (string) $vitBadge['code'];
                                    $vitBadgeCode = preg_replace('/<a\b(?![^>]*\baria-label=)/iu', '<a aria-label="نماد اعتماد الکترونیکی" ', $vitBadgeCode);
                                    $vitBadgeCode = preg_replace('/(<img\b[^>]*\balt=")"/iu', '$1نماد اعتماد الکترونیکی"', $vitBadgeCode);
                                    $vitBadgeCode = preg_replace('/(<img\b(?![^>]*\balt=)[^>]*)>/iu', '$1 alt="نماد اعتماد الکترونیکی">', $vitBadgeCode);
                                @endphp
                                {!! $vitBadgeCode !!}
                            @elseif($vitBadge['type'] === 'image')
                                @if($vitBadge['link'] !== '')
                                    <a href="{{ $vitBadge['link'] }}" target="_blank" rel="nofollow noopener" title="{{ $vitBadge['title'] }}">
                                        <img loading="lazy" src="{{ $vitBadge['image'] }}" alt="{{ $vitBadge['title'] ?: 'مجوز' }}" class="zb" style="height:52px;object-fit:contain">
                                    </a>
                                @else
                                    <img loading="lazy" src="{{ $vitBadge['image'] }}" alt="{{ $vitBadge['title'] ?: 'مجوز' }}" class="zb" style="height:52px;object-fit:contain">
                                @endif
                            @else
                                <div class="zb">{{ $vitBadge['title'] ?: 'نماد اعتماد' }}</div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- نوار کپی‌رایت — فاز ۱۵: نام فروشگاه + اعتبار «طراحی و توسعه توسط وب‌لاک» --}}
        <div class="fcopy"><div class="wrap-w">
            <span>© {{ vitrin_fa_num(jdate(now())->format('Y')) }} {{ $vitSiteTitle }} — تمامی حقوق محفوظ است.</span>
            <a class="fcopy-link" href="https://weblak.ir" target="_blank" rel="noopener" title="طراحی و توسعه توسط وب‌لاک">طراحی و توسعه توسط وب‌لاک</a>
        </div></div>
    </div>
</footer>
