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
    /* ---- شبکه‌های اجتماعی تنظیم‌شده در پنل (منطق قدیمی حفظ شده؛ آیکن‌ها به ست آیکون قالب ویترین نگاشت شده‌اند) ---- */
    $cnt_socials = [];
    foreach ([
        'social_telegram'  => ['تلگرام',    'send'],
        'social_whatsapp'  => ['واتساپ',    'message'],
        'social_instagram' => ['اینستاگرام', 'instagram'],
        'social_youtube'   => ['یوتیوب',    'play'],
        'social_twitter'   => ['توییتر/ایکس', 'share'],
    ] as $key => $conf) {
        if (option($key)) {
            $cnt_socials[] = ['url' => option($key), 'label' => $conf[0], 'icon' => $conf[1]];
        }
    }
@endphp

@section('content')
    <main>
        <div class="wrap">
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

            {{-- بردکرامب (crumb قالب) --}}
            <nav class="crumb" aria-label="مسیر صفحه">
                <a href="{{ route('front.index') }}">خانه</a>
                <span class="sep"><svg class="ic ic12"><use href="#i-chevl"/></svg></span>
                <span class="here">تماس با ما</span>
            </nav>

            {{-- هیرو صفحه (sp-hero قالب) --}}
            <section class="sp-hero">
                <span class="h-eyebrow"><svg class="ic ic14"><use href="#i-headset"/></svg> پشتیبانی ۲۴/۷</span>
                <h1>تماس با ما</h1>
                <p class="h-sub">هر سوالی دارید بپرسید؛ تیم ما در سریع‌ترین زمان ممکن پاسخ می‌دهد. از راه‌های ارتباطی زیر یا فرم همین صفحه می‌توانید با ما در تماس باشید.</p>
                <span class="h-art" aria-hidden="true"><svg class="ic"><use href="#i-headset"/></svg></span>
            </section>

            @if (option('dt_show_contact_top_description'))
                <section class="card sec" style="padding:20px 24px">
                    <div class="a-body">{!! option('dt_show_contact_top_description') !!}</div>
                </section>
            @endif

            {{-- کارت‌های راه‌های ارتباطی — اطلاعات واقعی از optionها (sp-cards قالب) --}}
            <section class="sp-cards sec" aria-label="راه‌های ارتباط با فروشگاه">
                @if (option('info_tel'))
                    <div class="sp-card">
                        <span class="sc-ico soft-green"><svg class="ic ic20"><use href="#i-phone"/></svg></span>
                        <h3 class="sc-t">تلفن تماس</h3>
                        <div class="sc-v dir-ltr"><a href="tel:{{ preg_replace('/\s+/', '', option('info_tel')) }}">{{ vitrin_fa_num(option('info_tel')) }}</a></div>
                        <div class="sc-v">پاسخگویی در ساعات کاری</div>
                    </div>
                @endif

                @if (option('info_email'))
                    <div class="sp-card">
                        <span class="sc-ico soft-orange"><svg class="ic ic20"><use href="#i-mail"/></svg></span>
                        <h3 class="sc-t">ایمیل</h3>
                        <div class="sc-v dir-ltr"><a href="mailto:{{ option('info_email') }}">{{ option('info_email') }}</a></div>
                        <div class="sc-v">پاسخ حداکثر تا ۲۴ ساعت</div>
                    </div>
                @endif

                @if (option('info_address'))
                    <div class="sp-card">
                        <span class="sc-ico soft-red"><svg class="ic ic20"><use href="#i-pin"/></svg></span>
                        <h3 class="sc-t">آدرس فروشگاه</h3>
                        <div class="sc-v">{{ option('info_address') }}</div>
                        @if (option('info_postal_code'))
                            <div class="sc-v dir-ltr">کد پستی: {{ vitrin_fa_num(option('info_postal_code')) }}</div>
                        @endif
                    </div>
                @endif

                @if (count($cnt_socials))
                    <div class="sp-card">
                        <span class="sc-ico soft-violet"><svg class="ic ic20"><use href="#i-chat"/></svg></span>
                        <h3 class="sc-t">شبکه‌های اجتماعی</h3>
                        <div class="sc-v">پاسخ در پیام‌رسان‌ها سریع‌تر است</div>
                        <div class="sp-social mt4">
                            @foreach ($cnt_socials as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"><svg class="ic ic18"><use href="#i-{{ $social['icon'] }}"/></svg></a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            {{-- فرم تماس + اطلاعات دفتر + نقشه (sp-cols قالب) --}}
            <section class="sp-cols sec">
                @if (option('dt_show_form_in_contact', 'yes') == 'yes')
                    {{-- فرم واقعی تماس — id/nameهای قدیمی برای js/pages/contact.js حفظ شده --}}
                    <form class="card sp-form" id="contact-form" action="{{ route('front.contact.store') }}" method="POST">
                        @csrf
                        <h2 class="fs18">فرم تماس با ما</h2>
                        <p class="fs12 sub fw5" style="margin-top:-6px;line-height:2">پیام شما مستقیم به تیم پشتیبانی ارسال می‌شود و معمولاً در کمتر از ۲۴ ساعت پاسخ می‌گیرید؛ فیلدهای ستاره‌دار الزامی‌اند.</p>

                        @if ($errors->any())
                            <div style="background:var(--red-soft);border:1.5px solid rgba(230,46,77,.25);border-radius:14px;padding:12px 16px">
                                <div class="col g4">
                                    @foreach ($errors->all() as $error)
                                        <span class="fs11 red" role="alert"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-info"/></svg> {{ $error }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="frm-grid2">
                            <div class="field">
                                <label for="name">نام و نام‌خانوادگی <span class="red">*</span></label>
                                <input class="inp" id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="مثلاً: سارا محمدی">
                            </div>
                            <div class="field">
                                <label for="email">ایمیل <span class="red">*</span></label>
                                <input class="inp" id="email" type="email" name="email" value="{{ old('email') }}" dir="ltr" autocomplete="email" placeholder="you@example.com">
                            </div>
                        </div>
                        @error('name')
                            <span class="fs11 red" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                        @error('email')
                            <span class="fs11 red" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror

                        <div class="field">
                            <label for="subject">موضوع <span class="red">*</span></label>
                            <input class="inp" id="subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="موضوع پیام">
                        </div>
                        @error('subject')
                            <span class="fs11 red" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror

                        <div class="field">
                            <label for="message">متن پیام <span class="red">*</span></label>
                            <textarea class="inp" id="message" name="message" placeholder="سوال یا توضیح خود را بنویسید؛ اگر سفارش دارید کد سفارش را هم ذکر کنید.">{{ old('message') }}</textarea>
                        </div>
                        @error('message')
                            <span class="fs11 red" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror

                        <x-captcha />

                        <button class="btn btn-red btn-block" type="submit"><svg class="ic ic16"><use href="#i-send"/></svg> ثبت و ارسال پیام</button>
                        <p class="fs9 sub tc">با ارسال این فرم، اطلاعات شما فقط برای پاسخ‌گویی استفاده می‌شود و نزد ما محفوظ می‌ماند.</p>
                    </form>
                @endif

                <div class="col g14">
                    {{-- اطلاعات تماس واقعی از optionها (sp-info قالب) --}}
                    <div class="card sp-info">
                        @if (option('info_address'))
                            <div class="if-row">
                                <span class="if-ico soft-red"><svg class="ic ic18"><use href="#i-pin"/></svg></span>
                                <div><div class="if-k">دفتر مرکزی</div><div class="if-v">{{ option('info_address') }}</div></div>
                            </div>
                        @endif
                        @if (option('info_tel'))
                            <div class="if-row">
                                <span class="if-ico soft-green"><svg class="ic ic18"><use href="#i-phone"/></svg></span>
                                <div><div class="if-k">تلفن</div><div class="if-v dir-ltr">{{ vitrin_fa_num(option('info_tel')) }}</div></div>
                            </div>
                        @endif
                        @if (option('info_email'))
                            <div class="if-row">
                                <span class="if-ico soft-orange"><svg class="ic ic18"><use href="#i-mail"/></svg></span>
                                <div><div class="if-k">ایمیل</div><div class="if-v dir-ltr">{{ option('info_email') }}</div></div>
                            </div>
                        @endif
                        <div class="if-row">
                            <span class="if-ico soft-teal"><svg class="ic ic18"><use href="#i-clock"/></svg></span>
                            <div><div class="if-k">ساعت پاسخگویی</div><div class="if-v">همه‌روزه از ۸ تا ۲۴</div></div>
                        </div>
                    </div>

                    {{-- نقشه — id="map" قدیمی برای js/pages/contact.js حفظ شده؛
                         مارک‌آپ تزئینی sp-map قالب به‌عنوان پیش‌نمایش قبل از بارگذاری نقشه
                         فاز ۲۹۲ — JS نقشه را داخل همین عنصر می‌سازد (نشان/گوگل/مپ/فالبک OSM) --}}
                    @if (option('dt_show_map_in_contact') == 'yes')
                        <div class="sp-map" id="map" role="application" aria-label="نقشهٔ موقعیت فروشگاه">
                            <span class="m-grid" aria-hidden="true"></span>
                            <span class="m-road" aria-hidden="true"></span>
                            <span class="m-pin" aria-hidden="true"><svg class="ic" style="width:100%;height:100%"><use href="#i-pin"/></svg></span>
                            <div class="m-label"><svg class="ic ic14 red"><use href="#i-pin"/></svg> {{ option('info_address', 'موقعیت فروشگاه') }}</div>
                        </div>
                    @endif

                    {{-- دعوت به شبکه‌های اجتماعی --}}
                    @if (count($cnt_socials))
                        <div class="card" style="padding:16px 18px">
                            <div class="row between wrap-f g12">
                                <div>
                                    <div class="fs12 fw8">ما را دنبال کنید</div>
                                    <div class="fs9 sub mt4">خبرهای شگفت‌انگیز و کدهای تخفیف</div>
                                </div>
                                <div class="sp-social">
                                    @foreach ($cnt_socials as $social)
                                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"><svg class="ic ic18"><use href="#i-{{ $social['icon'] }}"/></svg></a>
                                    @endforeach
                                    @if (option('info_email'))
                                        <a href="mailto:{{ option('info_email') }}" aria-label="ایمیل"><svg class="ic ic18"><use href="#i-mail"/></svg></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            {{-- نوار راهنما (از contact.html قالب) --}}
            <section class="card sec" style="padding:20px 24px">
                <div class="row between wrap-f g12">
                    <div class="row-s g14">
                        <span class="soft-teal shrink0" style="width:46px;height:46px;border-radius:14px;display:grid;place-items:center"><svg class="ic ic20"><use href="#i-help"/></svg></span>
                        <div>
                            <h2 class="fs15">پاسخ سریع‌تر می‌خواهید؟</h2>
                            <p class="fs12 sub fw5 mt4" style="line-height:2">پرتکرارترین سوال‌های مشتریان را با جواب کامل و مرحله‌به‌مرحله در صفحه سوالات متداول ببینید؛ شاید بدون تماس، همان‌جا جواب بگیرید.</p>
                        </div>
                    </div>
                    <a class="btn btn-soft-red shrink0" href="{{ url('pages/faq') }}"><svg class="ic ic16"><use href="#i-help"/></svg> سوالات متداول</a>
                </div>
            </section>

            @if (option('dt_show_contact_bottom_description') == 'yes')
                <section class="card sec" style="padding:20px 24px">
                    <div class="a-body">{!! option('dt_contact_bottom_description') !!}</div>
                </section>
            @endif
        </div>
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
