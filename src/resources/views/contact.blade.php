@extends('front::layouts.master', ['title' => 'تماس با ما'])

@push('styles')
    {{-- CSS افزونهٔ نقشه (پلاگین mapp) — برای حالت mapir --}}
    <link rel="stylesheet" href="{{ theme_asset('plugin/mapp/css/mapp.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/mapp/css/fa/style.css') }}">
@endpush

@push('meta')
    <link rel="canonical" href="{{ route('front.contact.index') }}" />
@endpush

@php
    /* ---- شبکه‌های اجتماعی تنظیم‌شده در پنل (منطق قدیمی حفظ شده؛ آیکن‌ها به اسپرایت قالب NEXSU نگاشت شده‌اند) ---- */
    $cnt_socials = [];
    foreach ([
        'social_telegram'  => ['تلگرام',    'send'],
        'social_whatsapp'  => ['واتساپ',    'message'],
        'social_instagram' => ['اینستاگرام', 'instagram'],
        'social_youtube'   => ['یوتیوب',    'youtube'],
        'social_twitter'   => ['توییتر/ایکس', 'share'],
    ] as $key => $conf) {
        if (option($key)) {
            $cnt_socials[] = ['url' => option($key), 'label' => $conf[0], 'icon' => $conf[1]];
        }
    }
@endphp

@section('content')
    <main>
        {{-- متغیرهای نقشه برای js/pages/blog/contact-page-vars.js (بدون اسکریپت اینلاین)
             فاز ۲۹۲ — کلید نشان (neshan_web_api) و زوم (info_map_zoom) هم پاس می‌شود
             تا نقشهٔ نشان که در تنظیمات فعال است واقعاً رندر شود؛ بدون کلید وب نشان
             به فالبک iframe بدون‌کلید (OpenStreetMap) با همان مختصات می‌افتیم --}}
        <div id="contact-page-vars" hidden
             data-map-type="{{ option('info_map_type', 'google') }}"
             data-latitude="{{ option('info_latitude', '38.07709880960678') }}"
             data-longitude="{{ option('info_Longitude', '46.28582686185837') }}"
             data-zoom="{{ option('info_map_zoom', '16') }}"
             data-site-title="{{ option('info_site_title', 'فروشگاه') }}"
             data-mapir-key="{{ option('map_api') }}"
             data-neshan-key="{{ option('neshan_web_api') ?: option('map_api') }}"></div>

        {{-- هیرو صفحه (nx-page-hero قالب — contact.html) --}}
        <section class="nx-page-hero" aria-label="تماس با ما">
            <div class="nx-hero-bg" aria-hidden="true"></div>
            <div class="nx-grid-bg" aria-hidden="true"></div>
            <div class="nx-container nx-hero-layer">
                <nav class="nx-crumbs" aria-label="مسیر صفحه">
                    <a href="{{ route('front.index') }}"><svg width="13" height="13"><use href="#i-home"/></svg> خانه</a>
                    <span class="is-current">تماس با ما</span>
                </nav>
                <h1 style="margin-top:12px">تماس با ما</h1>
                <p>هر سوالی دارید بپرسید؛ تیم ما در سریع‌ترین زمان ممکن پاسخ می‌دهد. از راه‌های ارتباطی زیر یا فرم همین صفحه می‌توانید با ما در تماس باشید.</p>
            </div>
        </section>

        @if (option('dt_show_contact_top_description'))
            <section class="nx-section" style="padding-block:26px 0">
                <div class="nx-container">
                    <div class="nx-card nx-card-pad">
                        <div class="nxb-prose" style="background:none;border:0;padding:0;border-radius:0">{!! option('dt_show_contact_top_description') !!}</div>
                    </div>
                </div>
            </section>
        @endif

        {{-- کارت‌های راه‌های ارتباطی — اطلاعات واقعی از optionها (nx-quick-grid قالب) --}}
        <section class="nx-section" style="padding-block:34px 0" aria-label="راه‌های ارتباط با فروشگاه">
            <div class="nx-container">
                <div class="nx-quick-grid">
                    @if (option('info_tel'))
                        <div class="nx-serv-card">
                            <i class="v1"><svg width="22" height="22"><use href="#i-phone"/></svg></i>
                            <b>تلفن تماس</b>
                            <p><span class="nx-num" style="font-size:14px;color:var(--volt)" dir="ltr"><a href="tel:{{ preg_replace('/\s+/', '', option('info_tel')) }}" style="color:inherit;text-decoration:none">{{ nexus_fa_num(option('info_tel')) }}</a></span><br>پاسخگویی در ساعات کاری</p>
                        </div>
                    @endif

                    @if (option('info_email'))
                        <div class="nx-serv-card">
                            <i class="v2"><svg width="22" height="22"><use href="#i-send"/></svg></i>
                            <b>ایمیل</b>
                            <p><span style="font-size:12.5px;color:var(--cyan)" dir="ltr"><a href="mailto:{{ option('info_email') }}" style="color:inherit;text-decoration:none">{{ option('info_email') }}</a></span><br>پاسخ حداکثر تا ۲۴ ساعت</p>
                        </div>
                    @endif

                    @if (option('info_address'))
                        <div class="nx-serv-card">
                            <i class="v3"><svg width="22" height="22"><use href="#i-pin"/></svg></i>
                            <b>آدرس فروشگاه</b>
                            <p>{{ option('info_address') }}
                            @if (option('info_postal_code'))
                                <br>کد پستی: <span class="nx-num">{{ nexus_fa_num(option('info_postal_code')) }}</span>
                            @endif
                            </p>
                        </div>
                    @endif

                    @if (count($cnt_socials))
                        <div class="nx-serv-card">
                            <i class="v4"><svg width="22" height="22"><use href="#i-chat"/></svg></i>
                            <b>شبکه‌های اجتماعی</b>
                            <p>پاسخ در پیام‌رسان‌ها سریع‌تر است</p>
                            <div class="nx-social mt8" style="flex-wrap:wrap">
                                @foreach ($cnt_socials as $social)
                                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"><svg width="16" height="16"><use href="#i-{{ $social['icon'] }}"/></svg></a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- فرم تماس + اطلاعات دفتر + نقشه (nx-contact-grid قالب) --}}
        <section class="nx-section" aria-label="فرم تماس و اطلاعات تماس">
            <div class="nx-container nx-contact-grid">
                @if (option('dt_show_form_in_contact', 'yes') == 'yes')
                    {{-- فرم واقعی تماس — id/nameهای قدیمی برای js/pages/contact.js حفظ شده --}}
                    <form class="nx-card nx-card-pad" id="contact-form" action="{{ route('front.contact.store') }}" method="POST">
                        @csrf
                        <span class="nx-sec-tag">SEND MESSAGE</span>
                        <h2 style="font-size:18px;font-weight:900;color:var(--text);margin-top:8px">فرم تماس با ما</h2>
                        <p style="font-size:12px;color:var(--muted);line-height:2;margin-top:6px">پیام شما مستقیم به تیم پشتیبانی ارسال می‌شود و معمولاً در کمتر از ۲۴ ساعت پاسخ می‌گیرید؛ فیلدهای ستاره‌دار الزامی‌اند.</p>

                        @if ($errors->any())
                            <div class="nxm-alert nxm-alert--error" style="margin-top:14px">
                                <div style="display:flex;flex-direction:column;gap:4px">
                                    @foreach ($errors->all() as $error)
                                        <span class="nxm-alert-line" role="alert"><svg width="12" height="12"><use href="#i-help"/></svg> {{ $error }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="nxb-frow mt16">
                            <div class="nx-field">
                                <label class="nx-label" for="name">نام و نام‌خانوادگی <span style="color:var(--red,#ff4757)">*</span></label>
                                <input class="nx-input" id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="مثلاً: سارا محمدی">
                            </div>
                            <div class="nx-field">
                                <label class="nx-label" for="email">ایمیل <span style="color:var(--red,#ff4757)">*</span></label>
                                <input class="nx-input" id="email" type="email" name="email" value="{{ old('email') }}" dir="ltr" autocomplete="email" placeholder="you@example.com">
                            </div>
                        </div>
                        @error('name')
                            <span class="nxm-alert-line" style="display:flex;color:var(--red,#ff4757)" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                        @error('email')
                            <span class="nxm-alert-line" style="display:flex;color:var(--red,#ff4757)" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror

                        <div class="nx-field mt16">
                            <label class="nx-label" for="subject">موضوع <span style="color:var(--red,#ff4757)">*</span></label>
                            <input class="nx-input" id="subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="موضوع پیام">
                        </div>
                        @error('subject')
                            <span class="nxm-alert-line" style="display:flex;color:var(--red,#ff4757)" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror

                        <div class="nx-field mt16">
                            <label class="nx-label" for="message">متن پیام <span style="color:var(--red,#ff4757)">*</span></label>
                            <textarea class="nx-input" id="message" name="message" placeholder="سوال یا توضیح خود را بنویسید؛ اگر سفارش دارید کد سفارش را هم ذکر کنید.">{{ old('message') }}</textarea>
                        </div>
                        @error('message')
                            <span class="nxm-alert-line" style="display:flex;color:var(--red,#ff4757)" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror

                        <x-captcha />

                        <button class="nx-btn nx-btn--primary nx-btn--block" type="submit" style="margin-top:16px"><svg width="16" height="16"><use href="#i-send"/></svg> ثبت و ارسال پیام</button>
                        <p class="nxb-side-note" style="text-align:center;margin-top:10px">با ارسال این فرم، اطلاعات شما فقط برای پاسخ‌گویی استفاده می‌شود و نزد ما محفوظ می‌ماند.</p>
                    </form>
                @endif

                <div style="display:flex;flex-direction:column;gap:18px;min-width:0">
                    {{-- اطلاعات تماس واقعی از optionها --}}
                    <div class="nx-card nx-card-pad">
                        @if (option('info_address'))
                            <div class="nxm-info-row">
                                <span class="nxm-info-ico nxm-info-ico--magenta"><svg width="17" height="17"><use href="#i-pin"/></svg></span>
                                <div><div class="nxm-info-k">دفتر مرکزی</div><div class="nxm-info-v">{{ option('info_address') }}</div></div>
                            </div>
                        @endif
                        @if (option('info_tel'))
                            <div class="nxm-info-row">
                                <span class="nxm-info-ico nxm-info-ico--green"><svg width="17" height="17"><use href="#i-phone"/></svg></span>
                                <div><div class="nxm-info-k">تلفن</div><div class="nxm-info-v" dir="ltr">{{ nexus_fa_num(option('info_tel')) }}</div></div>
                            </div>
                        @endif
                        @if (option('info_email'))
                            <div class="nxm-info-row">
                                <span class="nxm-info-ico nxm-info-ico--amber"><svg width="17" height="17"><use href="#i-send"/></svg></span>
                                <div><div class="nxm-info-k">ایمیل</div><div class="nxm-info-v" dir="ltr">{{ option('info_email') }}</div></div>
                            </div>
                        @endif
                        <div class="nxm-info-row">
                            <span class="nxm-info-ico nxm-info-ico--cyan"><svg width="17" height="17"><use href="#i-clock"/></svg></span>
                            <div><div class="nxm-info-k">ساعت پاسخگویی</div><div class="nxm-info-v">همه‌روزه از ۸ تا ۲۴</div></div>
                        </div>
                    </div>

                    {{-- نقشه — id="map" قدیمی برای js/pages/contact.js حفظ شده؛
                         پیش‌نمایش تزئینی nx-mini-map قالب قبل از بارگذاری نقشه
                         فاز ۲۹۲ — JS نقشه را داخل همین عنصر می‌سازد (نشان/گوگل/مپ/فالبک OSM) --}}
                    @if (option('dt_show_map_in_contact') == 'yes')
                        <div class="nxm-map" id="map" role="application" aria-label="نقشهٔ موقعیت فروشگاه">
                            <i class="nxm-map-pin" aria-hidden="true"><svg width="13" height="13"><use href="#i-pin"/></svg></i>
                            <div class="nxm-map-label"><svg width="14" height="14" style="color:var(--volt)"><use href="#i-pin"/></svg> {{ option('info_address', 'موقعیت فروشگاه') }}</div>
                        </div>
                    @endif

                    {{-- دعوت به شبکه‌های اجتماعی --}}
                    @if (count($cnt_socials))
                        <div class="nx-card nx-card-pad">
                            <div class="flex aic jbc g12" style="flex-wrap:wrap">
                                <div>
                                    <div style="font-size:12.5px;font-weight:800;color:var(--text)">ما را دنبال کنید</div>
                                    <div class="nxb-side-note" style="margin-top:4px">خبرهای شگفت‌انگیز و کدهای تخفیف</div>
                                </div>
                                <div class="nx-social">
                                    @foreach ($cnt_socials as $social)
                                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"><svg width="16" height="16"><use href="#i-{{ $social['icon'] }}"/></svg></a>
                                    @endforeach
                                    @if (option('info_email'))
                                        <a href="mailto:{{ option('info_email') }}" aria-label="ایمیل"><svg width="16" height="16"><use href="#i-send"/></svg></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- نوار راهنما (از contact.html قالب) --}}
        <section class="nx-section" style="padding-top:0">
            <div class="nx-container">
                <div class="nx-card nx-card-pad">
                    <div class="flex aic jbc g12" style="flex-wrap:wrap">
                        <div class="flex aic g14" style="flex-wrap:wrap">
                            <span class="nxm-info-ico nxm-info-ico--cyan" style="width:46px;height:46px;border-radius:14px"><svg width="20" height="20"><use href="#i-help"/></svg></span>
                            <div>
                                <h2 style="font-size:15px;font-weight:900;color:var(--text)">پاسخ سریع‌تر می‌خواهید؟</h2>
                                <p class="nxb-side-note" style="margin-top:4px">پرتکرارترین سوال‌های مشتریان را با جواب کامل و مرحله‌به‌مرحله در صفحه سوالات متداول ببینید؛ شاید بدون تماس، همان‌جا جواب بگیرید.</p>
                            </div>
                        </div>
                        <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ url('pages/faq') }}"><svg width="15" height="15"><use href="#i-help"/></svg> سوالات متداول</a>
                    </div>
                </div>
            </div>
        </section>

        @if (option('dt_show_contact_bottom_description') == 'yes')
            <section class="nx-section" style="padding-top:0">
                <div class="nx-container">
                    <div class="nx-card nx-card-pad">
                        <div class="nxb-prose" style="background:none;border:0;padding:0;border-radius:0">{!! option('dt_contact_bottom_description') !!}</div>
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection

@push('scripts')
    {{-- اسکریپت‌های قدیمی تماس jQuery‌محورند (block/unblock در scripts.js) --}}
    <script src="{{ theme_asset('js/jquery.min.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery.blockUI.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/localization/messages_fa.min.js') }}?v=2"></script>
    @if(option('info_map_type')=='mapir')
        <script type="text/javascript" src="{{ theme_asset('plugin/mapp/js/mapp.env.js') }}"></script>
        <script type="text/javascript" src="{{ theme_asset('plugin/mapp/js/mapp.min.js?v=1') }}"></script>
    @elseif(option('info_map_type')=='google')
        {{-- defer: اسکریپت گوگل‌مپ روی IP ایران چندثانیه پارس را قفل می‌کند؛ contact.js گارد typeof google دارد --}}
        <script src="https://maps.googleapis.com/maps/api/js?key={{ option('map_api') }}" defer></script>
    @elseif(option('info_map_type')=='neshan')
        {{-- فاز ۲۹۲ — پشتیبانی نقشهٔ نشان (نوع فعال در تنظیمات این سایت):
             Web SDK نشان بر پایهٔ Leaflet است؛ CSS و JS آن مثل گوگل با defer --}}
        <link rel="stylesheet" href="https://static.neshan.org/sdk/web/leaflet/1.4.0/leaflet.css">
        <script src="https://static.neshan.org/sdk/web/leaflet/1.4.0/static-load.js" defer></script>
    @endif

    <script src="{{ theme_asset('js/pages/blog/contact-page-vars.js') }}"></script>
    <script src="{{ theme_asset('js/pages/contact.js?v=3') }}"></script>
@endpush
