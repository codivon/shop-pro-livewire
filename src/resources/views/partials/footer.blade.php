{{-- ============================================================
     NexusTheme — فوتر فروشگاه (زبان طراحی NEXSU)
     • nx-footer-grid: برند + گروه‌های لینک پنل + اعتماد
     • نوار اعتماد بالای فوتر با کلید «تنظیمات قالب ← فوتر»
     ============================================================ --}}

@php
    $nxSiteTitle = option('info_site_title', 'فروشگاه');
    $nxLogo = trim((string) option('info_logo', ''));
    /* لوگوی دارک‌مود (هم‌قرارداد هدر) */
    $nxLogoDark = trim((string) option('info_logo_dark', ''));

    /* متن دربارهٔ ما */
    $nxAboutText = trim((string) option('info_footer_text', ''))
        ?: trim((string) option('info_about_us', ''))
        ?: trim((string) option('info_short_description', ''));

    /* شبکه‌های اجتماعی */
    $nxSocialKeys = [
        'social_instagram' => ['i-instagram', 'اینستاگرام'],
        'social_telegram'  => ['i-send',      'تلگرام'],
        'social_whatsapp'  => ['i-message',   'واتس‌اپ'],
        'social_eitaa'     => ['i-send',      'ایتا'],
        'social_x'         => ['i-at',        'توییتر (ایکس)'],
        'social_aparat'    => ['i-video',     'آپارات'],
        'social_youtube'   => ['i-youtube',   'یوتیوب'],
        'social_linkedin'  => ['i-external',  'لینکدین'],
        'social_rubika'    => ['i-message',   'روبیکا'],
        'social_bale'      => ['i-message',   'بله'],
    ];
    $nxSocials = collect($nxSocialKeys)->filter(fn ($v, $k) => trim((string) option($k, '')) !== '');

    /* گروه‌های لینک پنل که واقعاً لینک دارند */
    $nxFilledGroups = collect($footer_links)->filter(
        fn ($group) => $links->where('link_group_id', $group['key'])->isNotEmpty()
    )->values();

    /* فاز ۱۴ — لینک‌های فوتر اختصاصی قالب (امکانات قالب ← لینک‌های فوتر):
       اگر دادهٔ جدید موجود باشد، همان منبع اصلی فوتر می‌شود
       (گروه‌ها با enabled/pages فیلتر شده + لینک‌ها با enabled/new_tab) */
    $nxThemeLinkGroups = function_exists('nexus_footer_link_groups') ? nexus_footer_link_groups() : [];

    /* نشان‌های اعتماد پنل (تب مجوزها) */
    $nxBadges = [];
    try { $nxBadges = front_trust_badges(); } catch (\Throwable $e) { $nxBadges = []; }

    /* نوار اعتماد با کلید «تنظیمات قالب ← فوتر» خاموش/روشن می‌شود؛
       نسخهٔ ابزارکی آن (w89-trust-strip) برای قرارگیری در هر صفحه موجود است. */
    $nxFooterTrust = option('nexus_footer_trust_status', 'yes') !== 'no';
@endphp

<footer class="nx-footer" role="contentinfo">
    @if($nxFooterTrust)
    {{-- نوار اعتماد --}}
    <div class="nx-trust-strip">
        <div class="nx-container nx-trust-strip-in">
            <div class="nx-trust"><span class="nx-trust-ico" style="color:var(--green)"><svg width="20" height="20"><use href="#i-truck"/></svg></span><div><b>ارسال سریع</b><small>به سراسر ایران</small></div></div>
            <div class="nx-trust"><span class="nx-trust-ico" style="color:var(--volt)"><svg width="20" height="20"><use href="#i-shield"/></svg></span><div><b>ضمانت اصالت</b><small>کالای اصل و اورجینال</small></div></div>
            <div class="nx-trust"><span class="nx-trust-ico" style="color:var(--amber)"><svg width="20" height="20"><use href="#i-refresh"/></svg></span><div><b>۷ روز بازگشت</b><small>بدون قید و شرط</small></div></div>
            <div class="nx-trust"><span class="nx-trust-ico" style="color:var(--magenta)"><svg width="20" height="20"><use href="#i-wallet"/></svg></span><div><b>پرداخت امن</b><small>درگاه بانکی معتبر</small></div></div>
            <div class="nx-trust"><span class="nx-trust-ico" style="color:var(--cyan)"><svg width="20" height="20"><use href="#i-headset"/></svg></span><div><b>پشتیبانی ۲۴/۷</b><small>همه‌روزه کنار شما</small></div></div>
        </div>
    </div>
    @endif

    <div class="nx-container">
        <div class="nx-footer-grid">
            {{-- ستون برند --}}
            <div>
                <a class="nx-logo{{ $nxLogoDark ? ' nx-has-darklogo' : '' }}" href="{{ route('front.index') }}" aria-label="{{ $nxSiteTitle }}">
                    @if($nxLogo)
                        @php
                            $nxLogoDimF = nexus_img_dim($nxLogo);
                            $nxLogoDarkDimF = $nxLogoDark ? nexus_img_dim($nxLogoDark) : null;
                        @endphp
                        <img class="nx-logo-light" src="{{ nexus_img($nxLogo, 300, 300) }}"
                             width="{{ $nxLogoDimF[0] ?? 160 }}" height="{{ $nxLogoDimF[1] ?? 38 }}"
                             alt="{{ $nxSiteTitle }}" style="width:auto;height:38px">
                        @if($nxLogoDark)
                            <img class="nx-logo-dark" src="{{ nexus_img($nxLogoDark, 300, 300) }}"
                                 width="{{ $nxLogoDarkDimF[0] ?? 160 }}" height="{{ $nxLogoDarkDimF[1] ?? 38 }}"
                                 alt="{{ $nxSiteTitle }}" style="width:auto;height:38px">
                        @endif
                    @else
                        <span><b>{{ strtoupper($nxSiteTitle) }}</b><small>POWER YOUR SHOP</small></span>
                    @endif
                </a>
                @if($nxAboutText)
                    <p class="text-2" style="font-size:12.5px;margin-top:14px;line-height:2.1">{{ $nxAboutText }}</p>
                @endif
                @if($nxSocials->isNotEmpty())
                    <div class="nx-social mt16">
                        @foreach($nxSocials as $key => [$icon, $label])
                            <a href="{{ option($key) }}" target="_blank" rel="noopener nofollow" aria-label="{{ $label }}" title="{{ $label }}">
                                <svg width="17" height="17"><use href="#{{ $icon }}"/></svg>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ستون‌های لینک — فاز ۱۴: دادهٔ اختصاصی قالب اولویت دارد؛
                 وگرنه فالبک به گروه‌های قدیمی پنل --}}
            @if(count($nxThemeLinkGroups))
                @foreach(collect($nxThemeLinkGroups)->take(3) as $nxThemeGroup)
                    <div>
                        <h4>{{ $nxThemeGroup['title'] }}</h4>
                        <ul>
                            @foreach(collect($nxThemeGroup['links'])->take(7) as $nxThemeLink)
                                <li><a href="{{ $nxThemeLink['url'] }}" @if($nxThemeLink['new_tab']) target="_blank" rel="noopener" @endif>{{ $nxThemeLink['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @else
                @foreach($nxFilledGroups->take(3) as $nxGroup)
                    <div>
                        <h4>{{ option('link_groups_' . $nxGroup['key'], $nxGroup['name']) }}</h4>
                        <ul>
                            @foreach($links->where('link_group_id', $nxGroup['key'])->take(6) as $nxLink)
                                <li><a href="{{ $nxLink->link }}">{{ $nxLink->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            @endif

            {{-- ستون مجله (وقتی گروه کم است کامل‌تر می‌شود) --}}
            @if(count($nxThemeLinkGroups) === 0 && $nxFilledGroups->count() < 4)
                <div>
                    <h4>دسترسی سریع</h4>
                    <ul>
                        <li><a href="{{ route('front.blog.index') }}">آخرین مقالات</a></li>
                        <li><a href="{{ route('front.articles.index') }}">همه مقالات</a></li>
                        <li><a href="{{ route('front.products.specials') }}">شگفت‌انگیزها</a></li>
                        <li><a href="{{ route('front.products.discount') }}">تخفیف‌ها</a></li>
                        <li><a href="{{ route('front.contact.index') }}">تماس با ما</a></li>
                    </ul>
                </div>
            @endif

            {{-- ستون اعتماد و مجوزها --}}
            <div>
                <h4>اعتماد و پرداخت</h4>
                <div class="nx-trust-row" style="margin-top:6px">
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--volt)"><use href="#i-shield"/></svg> ضمانت اصالت کالا</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--cyan)"><use href="#i-lock"/></svg> درگاه امن بانکی</div>
                    <div class="nx-trust-item"><svg width="15" height="15" style="color:var(--magenta)"><use href="#i-award"/></svg> بازگشت ۷ روزه</div>
                </div>
                @if($nxBadges)
                    <div class="nx-fbadges">
                        @foreach($nxBadges as $nxBadge)
                            @if($nxBadge['type'] === 'html')
                                @php
                                    $nxBadgeCode = (string) $nxBadge['code'];
                                    $nxBadgeCode = preg_replace('/<a\b(?![^>]*\baria-label=)/iu', '<a aria-label="نماد اعتماد الکترونیکی" ', $nxBadgeCode);
                                    $nxBadgeCode = preg_replace('/(<img\b[^>]*\balt=")"/iu', '$1نماد اعتماد الکترونیکی"', $nxBadgeCode);
                                    $nxBadgeCode = preg_replace('/(<img\b(?![^>]*\balt=)[^>]*)>/iu', '$1 alt="نماد اعتماد الکترونیکی">', $nxBadgeCode);
                                @endphp
                                {!! $nxBadgeCode !!}
                            @elseif($nxBadge['type'] === 'image')
                                @if($nxBadge['link'] !== '')
                                    <a href="{{ $nxBadge['link'] }}" target="_blank" rel="nofollow noopener" title="{{ $nxBadge['title'] }}">
                                        <img loading="lazy" src="{{ $nxBadge['image'] }}" alt="{{ $nxBadge['title'] ?: 'مجوز' }}" style="height:52px;object-fit:contain">
                                    </a>
                                @else
                                    <img loading="lazy" src="{{ $nxBadge['image'] }}" alt="{{ $nxBadge['title'] ?: 'مجوز' }}" style="height:52px;object-fit:contain">
                                @endif
                            @else
                                <span class="nx-chip">{{ $nxBadge['title'] ?: 'نماد اعتماد' }}</span>
                            @endif
                        @endforeach
                    </div>
                @endif
                @if(trim((string) option('info_tel', '')) !== '')
                    <div class="flex aic g8 mt16 text-muted" style="font-size:11px">
                        <svg width="15" height="15"><use href="#i-phone"/></svg> {{ nexus_fa_num(option('info_tel')) }}
                        @if(trim((string) option('info_address', '')) !== '')
                            | <svg width="15" height="15"><use href="#i-pin"/></svg> {{ option('info_address') }}
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- نوار کپی‌رایت — فاز ۱۵: اعتبار «طراحی و توسعه توسط وب‌لاک» کنار کپی‌رایت --}}
        <div class="nx-footer-bottom">
            <span>© {{ nexus_fa_num(jdate(now())->format('Y')) }} {{ $nxSiteTitle }} — تمام حقوق محفوظ است.</span>
            <span class="flex aic g12">
                <a href="https://weblak.ir" target="_blank" rel="noopener" title="طراحی و توسعه توسط وب‌لاک">طراحی و توسعه توسط وب‌لاک</a>
                <a href="{{ route('front.contact.index') }}">تماس با ما</a>
                <a href="{{ url('pages/faq') }}">پرسش‌های متداول</a>
                <a href="{{ route('front.showStore') }}">فروشنده شوید</a>
            </span>
        </div>
    </div>
</footer>
