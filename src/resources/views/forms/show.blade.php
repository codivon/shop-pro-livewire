@extends('front::layouts.master', ['title' => $form->title])

@php
    /* ============================================================
       فرم‌ساز — نمایش فرم داینامیک ساخته‌شده در پنل (forms/show)
       ------------------------------------------------------------
       منطق قدیمی ۱۰۰٪ حفظ شده:
         • $setting و همهٔ سوئیچ‌های عرض/تراز/موقعیت/کلاس سفارشی
         • $fieldsConfig (خوانده‌شده توسط js/pages/blog/form-show.js از data-fields)
         • رندر داینامیک فیلدها بر اساس $form->fields->sortBy('order')
         • فرم واقعی route('front.form.submit') + @csrf + enctype multipart
         • idهای قدیمی برای JS: dynamic-form / submit-btn / form-wrapper-{id} /
           form-description-{id} / error-{name} / file-input-{name} / file-name-{name}
       فقط پوسته با کلاس‌های فرم قالب ویترین تمیز شده (inp / field / btn / checkbox).
       چون بوت‌استرپ در تم ویترین لود نمی‌شود، معادل بومی عرض/تراز/ستون‌ها
       (vit-fw-* / vit-fmx / vit-ff-grid) در استایل محدود همین صفحه تعریف شده؛
       کلاس‌های قدیمی col-* هم برای سازگاری با CSS سفارشی پنل روی المنت‌ها می‌مانند.
       ============================================================ */

    // بارگذاری تنظیمات فرم
    $setting = $form->setting ?? new \App\Models\FormSetting();

    // کلاس‌های عرض فرم (منطق قدیمی)
    $widthClass = '';
    switch($setting->form_width ?? 'full') {
        case 'half':
            $widthClass = 'col-md-6 col-12';
            break;
        case 'third':
            $widthClass = 'col-md-4 col-12';
            break;
        default:
            $widthClass = 'col-12';
    }

    // معادل بومی عرض فرم در ویترین (col-* در این تم استایل ندارد)
    $vitWidthCls = '';
    switch($setting->form_width ?? 'full') {
        case 'half':
            $vitWidthCls = 'vit-fw-half';
            break;
        case 'third':
            $vitWidthCls = 'vit-fw-third';
            break;
    }

    // کلاس‌های تراز فرم (منطق قدیمی)
    $alignmentClass = '';
    switch($setting->form_alignment ?? 'center') {
        case 'center':
            $alignmentClass = 'mx-auto';
            break;
        case 'right':
            $alignmentClass = 'ms-auto';
            break;
        case 'left':
            $alignmentClass = 'me-auto';
            break;
    }

    // معادل بومی تراز — ms-auto / me-auto در ویترین وجود دارند، mx-auto معادل می‌خواهد
    $vitAlignCls = '';
    switch($setting->form_alignment ?? 'center') {
        case 'center':
            $vitAlignCls = 'vit-fmx';
            break;
        case 'right':
            $vitAlignCls = 'ms-auto';
            break;
        case 'left':
            $vitAlignCls = 'me-auto';
            break;
    }

    // موقعیت فرم (top = بالای توضیحات, bottom = زیر توضیحات)
    $formPosition = $setting->form_position ?? 'top';

    // کلاس سفارشی فرم
    $formCustomClass = $setting->form_class ?? '';

    // CSS سفارشی فرم (توسط js/pages/blog/form-show.js تزریق می‌شود — بدون style اینلاین)
    $customCss = $setting->custom_css ?? '';

    // پیکربندی فیلدها برای اعتبارسنجی سمت کلاینت (خوانده شده توسط form-show.js)
    $fieldsConfig = [];
    foreach ($form->fields as $field) {
        $fieldsConfig[] = [
            'name'             => $field->name,
            'label'            => $field->label,
            'type'             => $field->type,
            'required'         => (bool) $field->required,
            'rules_validation' => $field->rules_validation ?? '',
        ];
    }

    /* نگاشت کلاس ستونی پنل فرم‌ساز (col-md-*) به عرض گرید بومی ویترین —
       گرید ۱۲ ستونه؛ پیش‌فرض قدیمی col-md-6 یعنی span 6 */
    $vitColSpan = function ($vitColumnClass) {
        if (preg_match('/col-(?:md-)?(\d{1,2})/', (string) $vitColumnClass, $vitM)) {
            return max(1, min(12, (int) $vitM[1]));
        }
        return 6;
    };
@endphp

@push('meta')
    {{-- مثل بقیهٔ صفحات تبدیل‌شده (brands/sellerStore) — منطق قدیمی متا نداشت؛ افزوده برای هم‌سانی SEO --}}
    <meta property="og:title" content="{{ $form->title }}" />
    <link rel="canonical" href="{{ route('front.form.show', ['form' => $form->slug ?? $form->id]) }}" />
@endpush

@section('content')
    <main>
        <div class="wrap">
            {{-- بردکرامب (crumb قالب) --}}
            <nav class="crumb" aria-label="مسیر صفحه">
                <a href="{{ route('front.index') }}">خانه</a>
                <span class="sep"><svg class="ic ic12"><use href="#i-chevl"/></svg></span>
                <span class="here">{{ $form->title }}</span>
            </nav>

            {{-- هیرو صفحه (sp-hero قالب) --}}
            <section class="sp-hero">
                <span class="h-eyebrow"><svg class="ic ic14"><use href="#i-list"/></svg> فرم آنلاین</span>
                <h1>{{ $form->title }}</h1>
                <p class="h-sub">فرم را کامل کنید و ارسال بزنید؛ فیلدهای ستاره‌دار الزامی‌اند و اطلاعات شما فقط برای بررسی همین فرم استفاده می‌شود.</p>
                <span class="h-art" aria-hidden="true"><svg class="ic"><use href="#i-send"/></svg></span>
            </section>

            {{-- خطاهای اعتبارسنجی سرور (مسیر غیرآجاکسی قدیمی: redirect back withErrors) --}}
            @if ($errors->any())
                <section class="card sec" role="alert" style="padding:14px 18px;background:var(--red-soft);border-color:rgba(230,46,77,.25)">
                    <div class="col g4">
                        @foreach ($errors->all() as $error)
                            <span class="fs11 red fw7"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-info"/></svg> {{ $error }}</span>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- کارت فرم — معادل content-box قدیمی با پوستهٔ ویترین --}}
            <section class="card sec" style="padding:24px">

                {{-- توضیحات فرم — id قدیمی برای جابجایی فرم در form-show.js حفظ شده --}}
                <div class="a-body" id="form-description-{{ $form->id }}">
                    @if($form->description)
                        {!! $form->description !!}
                    @endif
                </div>

                {{-- فرم داینامیک (با قابلیت جابجایی نسبت به توضیحات) --}}
                <div class="form-wrapper {{ $widthClass }} {{ $alignmentClass }} {{ $formCustomClass }} {{ $vitWidthCls }} {{ $vitAlignCls }} mt20"
                     id="form-wrapper-{{ $form->id }}"
                     data-position="{{ $formPosition }}"
                     data-form-id="{{ $form->id }}"
                     data-custom-css="{{ $customCss }}"
                     data-fields="{{ json_encode($fieldsConfig, JSON_UNESCAPED_UNICODE) }}">
                    <form id="dynamic-form" class="vit-form" method="POST" action="{{ route('front.form.submit', $form) }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="vit-ff-grid">
                            @foreach($form->fields->sortBy('order') as $field)
                                @php
                                    // تعیین کلاس ستون - اولویت با column_class فیلد (منطق قدیمی)
                                    $columnClass = $field->column_class ?? ($setting->default_column_class ?? 'col-md-6');

                                    // برای textarea اگر ستون خاصی تنظیم نشده و type textarea است، col-12 بده
                                    if ($field->type === 'textarea' && empty($field->column_class)) {
                                        $columnClass = 'col-12';
                                    }

                                    // کلاس والد فیلد
                                    $wrapperClass = $field->wrapper_class ?? '';

                                    // عرض بومی همین فیلد در گرید ویترین
                                    $vitSpan = $vitColSpan($columnClass);
                                @endphp

                                <div class="form-group-custom field {{ $columnClass }} {{ $wrapperClass }}"
                                     data-field-id="{{ $field->id }}"
                                     style="grid-column: span {{ $vitSpan }}">
                                    @if($field->show_label)
                                        <label for="{{ $field->name }}" class="{{ $field->label_class }}">
                                            {{ $field->label }}
                                            @if($field->required)
                                                <span class="red">*</span>
                                            @endif
                                        </label>
                                    @endif

                                    @switch($field->type)
                                        @case('textarea')
                                            <textarea name="{{ $field->name }}"
                                                      id="{{ $field->name }}"
                                                      class="inp {{ $field->class }}"
                                                      placeholder="{{ $field->placeholder ?? 'متن خود را وارد کنید...' }}"
                                                      rows="4">{{ old($field->name) }}</textarea>
                                            @break

                                        @case('select')
                                            <select name="{{ $field->name }}"
                                                    id="{{ $field->name }}"
                                                    class="inp {{ $field->class }}">
                                                <option value="">انتخاب کنید...</option>
                                                @foreach($field->options_array as $option)
                                                    <option value="{{ $option }}" {{ old($field->name) == $option ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @break

                                        @case('checkbox')
                                            <div class="col g8 mt4">
                                                @foreach($field->options_array as $index => $option)
                                                    <label class="checkbox" for="checkbox-{{ $field->id }}-{{ $index }}">
                                                        <input type="checkbox"
                                                               id="checkbox-{{ $field->id }}-{{ $index }}"
                                                               value="{{ $option }}"
                                                               name="{{ $field->name }}[]"
                                                               class="{{ $field->class }}"
                                                            {{ in_array($option, (array) old($field->name, [])) ? 'checked' : '' }}>
                                                        <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                        <span>{{ $option }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                            @break

                                        @case('radio')
                                            <div class="col g8 mt4">
                                                @foreach($field->options_array as $index => $option)
                                                    <label class="vit-radio" for="radio-{{ $field->id }}-{{ $index }}">
                                                        <input type="radio"
                                                               name="{{ $field->name }}"
                                                               value="{{ $option }}"
                                                               class="{{ $field->class }}"
                                                               id="radio-{{ $field->id }}-{{ $index }}"
                                                            {{ old($field->name) == $option ? 'checked' : '' }}>
                                                        <span class="dot"></span>
                                                        <span>{{ $option }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                            @break

                                        @case('file')
                                            <label class="vit-upload" for="file-input-{{ $field->name }}">
                                                <svg class="ic ic18"><use href="#i-imageplus"/></svg>
                                                <span>برای آپلود کلیک کنید</span>
                                            </label>
                                            <input type="file"
                                                   name="{{ $field->name }}"
                                                   id="file-input-{{ $field->name }}"
                                                   class="file-input-hidden {{ $field->class }}"
                                                   style="display:none">
                                            <span id="file-name-{{ $field->name }}" class="file-name-display fs11 sub"></span>
                                            <small class="fs10 sub">فرمت‌های مجاز: jpg, png, pdf</small>
                                            @break

                                        @default
                                            <input type="{{ $field->type }}"
                                                   name="{{ $field->name }}"
                                                   id="{{ $field->name }}"
                                                   class="inp {{ $field->class }}"
                                                   placeholder="{{ $field->placeholder ?? 'لطفا وارد کنید...' }}"
                                                   value="{{ old($field->name, $field->default_value ?? '') }}">
                                    @endswitch

                                    @if($field->help_text)
                                        <div class="fs11 sub mt4"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-info"/></svg> {{ $field->help_text }}</div>
                                    @endif

                                    {{-- جای پیام خطای هر فیلد — توسط form-show.js (کلاینت) و form-builder.js (422) پر می‌شود --}}
                                    <div class="error-message" id="error-{{ $field->name }}"></div>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-red mt20" id="submit-btn">
                            <svg class="ic ic16"><use href="#i-send"/></svg> {{ $form->button_text }}
                        </button>
                        <div class="form-result mt12"></div>
                    </form>
                </div>
            </section>
        </div>
    </main>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ theme_asset('css/form-builder.min.css') }}">

    {{-- استایل محدود فرم‌ساز در ویترین — بوت‌استرپ در این تم لود نمی‌شود --}}
    <style data-vitrin-form>
        /* گرید فیلدهای داینامیک (معادل row/col-* قدیمی) */
        .vit-ff-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 14px; }
        .vit-ff-grid > .form-group-custom { min-width: 0; }

        /* عرض و تراز بومی فرم (معادل col-md-6/4 و mx-auto قدیمی) */
        .vit-fw-half { max-width: 50%; }
        .vit-fw-third { max-width: 33.3334%; }
        .vit-fmx { margin-inline: auto; }
        @media (max-width: 768px) {
            .vit-ff-grid > .form-group-custom { grid-column: 1 / -1 !important; }
            .vit-fw-half, .vit-fw-third { max-width: 100%; }
        }

        /* پیام خطای فیلد — هم پیام jQuery Validate هم خطای ۴۲۲ سرور */
        .vit-form .error-message { font-size: 11px; font-weight: 700; color: var(--red); line-height: 1.8; }
        .vit-form .error-message:empty { display: none; }
        .vit-form .inp.error, .vit-form input.error { border-color: var(--red); background: var(--red-soft); }

        /* حالت ارسال */
        .vit-form.loading { opacity: .65; pointer-events: none; }

        /* آپلود فایل — معادل upload-label قدیمی */
        .vit-upload { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; border: 1.5px dashed var(--line); background: var(--soft); color: var(--sub); border-radius: 14px; padding: 20px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer; transition: border-color .2s, color .2s, background .2s; }
        .vit-upload:hover { border-color: var(--red); color: var(--red); background: var(--red-soft); }
        .file-name-display.has-file { color: var(--green); font-weight: 800; }

        /* رادیوی بومی ویترین (هم‌خانوادهٔ checkbox قالب) */
        .vit-radio { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--ink); cursor: pointer; }
        .vit-radio input { display: none; }
        .vit-radio .dot { width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid var(--line); background: #fff; display: grid; place-items: center; flex-shrink: 0; transition: all .15s; }
        .vit-radio .dot::after { content: ""; width: 10px; height: 10px; border-radius: 50%; background: var(--red); opacity: 0; transition: opacity .15s; }
        .vit-radio input:checked + .dot { border-color: var(--red); }
        .vit-radio input:checked + .dot::after { opacity: 1; }
        html[data-theme="dark"] .vit-radio .dot { background: #2b2436; border-color: #423a52; }

        /* پیام نتیجهٔ ارسال آجاکس — مارک‌آپ alert قدیمی form-builder.js بدون بوت‌استرپ استایل می‌گیرد */
        .vit-form .alert { border-radius: 14px; padding: 12px 16px; font-size: 12.5px; font-weight: 700; line-height: 2; }
        .vit-form .alert-success { background: var(--green-soft); color: var(--green); }
        .vit-form .alert-danger { background: var(--red-soft); color: var(--red); }
    </style>
@endpush

@push('scripts')
    {{-- منطق قدیمی: اعتبارسنجی با jQuery Validate + ارسال آجاکسی در form-builder.js +
         جابجایی/CSS سفارشی در form-show.js. jQuery در لایهٔ ویترین سراسری نیست
         (همان کاری که contact برای contact.js کرده) پس اینجا صریحاً لود می‌شود. --}}
    <script src="{{ theme_asset('js/jquery.min.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/localization/messages_fa.min.js') }}?v=2"></script>
    <script src="{{ theme_asset('js/pages/form-builder.js') }}"></script>
    <script src="{{ theme_asset('js/pages/blog/form-show.js') }}"></script>

    {{-- پیام موفقیت مسیر غیرآجاکسی قدیمی (redirect back with success) با موتور توست ویترین --}}
    @if (session('success'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('success'))); });</script>
    @endif
@endpush
