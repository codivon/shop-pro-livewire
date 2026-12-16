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
       فقط پوسته با کلاس‌های فرم قالب NEXSU تمیز شده (nx-input / nx-field /
       nx-check / nx-btn). معادل‌های بومی عرض/تراز/ستون‌ها (nxm-fw-* /
       nxm-fmx / nxm-ff-grid) در استایل محدود همین صفحه تعریف شده؛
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

    // معادل بومی عرض فرم در تم (col-* در این تم استایل ندارد)
    $vitWidthCls = '';
    switch($setting->form_width ?? 'full') {
        case 'half':
            $vitWidthCls = 'nxm-fw-half';
            break;
        case 'third':
            $vitWidthCls = 'nxm-fw-third';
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

    // معادل بومی تراز — ms-auto / me-auto در تم وجود دارند، mx-auto معادل می‌خواهد
    $vitAlignCls = '';
    switch($setting->form_alignment ?? 'center') {
        case 'center':
            $vitAlignCls = 'nxm-fmx';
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

    /* نگاشت کلاس ستونی پنل فرم‌ساز (col-md-*) به عرض گرید بومی تم —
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
        {{-- هیرو صفحه (nx-page-hero قالب) --}}
        <section class="nx-page-hero" aria-label="{{ $form->title }}">
            <div class="nx-grid-bg" aria-hidden="true"></div>
            <div class="nx-container nx-hero-layer">
                <nav class="nx-crumbs" aria-label="مسیر صفحه">
                    <a href="{{ route('front.index') }}"><svg width="13" height="13"><use href="#i-home"/></svg> خانه</a>
                    <span class="is-current">{{ $form->title }}</span>
                </nav>
                <h1 style="margin-top:12px">{{ $form->title }}</h1>
                <p>فرم را کامل کنید و ارسال بزنید؛ فیلدهای ستاره‌دار الزامی‌اند و اطلاعات شما فقط برای بررسی همین فرم استفاده می‌شود.</p>
            </div>
        </section>

        {{-- خطاهای اعتبارسنجی سرور (مسیر غیرآجاکسی قدیمی: redirect back withErrors) --}}
        @if ($errors->any())
            <section class="nx-section" style="padding-block:22px 0">
                <div class="nx-container">
                    <div class="nxm-alert nxm-alert--error" role="alert">
                        <div style="display:flex;flex-direction:column;gap:4px">
                            @foreach ($errors->all() as $error)
                                <span class="nxm-alert-line"><svg width="12" height="12"><use href="#i-help"/></svg> {{ $error }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- کارت فرم --}}
        <section class="nx-section" style="padding-block:22px 0">
            <div class="nx-container">
                <div class="nx-card nx-card-pad">

                    {{-- توضیحات فرم — id قدیمی برای جابجایی فرم در form-show.js حفظ شده --}}
                    <div class="nxb-prose" style="background:none;border:0;padding:0;border-radius:0" id="form-description-{{ $form->id }}">
                        @if($form->description)
                            {!! $form->description !!}
                        @endif
                    </div>

                    {{-- فرم داینامیک (با قابلیت جابجایی نسبت به توضیحات) --}}
                    <div class="form-wrapper {{ $widthClass }} {{ $alignmentClass }} {{ $formCustomClass }} {{ $vitWidthCls }} {{ $vitAlignCls }} mt24"
                         id="form-wrapper-{{ $form->id }}"
                         data-position="{{ $formPosition }}"
                         data-form-id="{{ $form->id }}"
                         data-custom-css="{{ $customCss }}"
                         data-fields="{{ json_encode($fieldsConfig, JSON_UNESCAPED_UNICODE) }}">
                        <form id="dynamic-form" class="nxm-form" method="POST" action="{{ route('front.form.submit', $form) }}" enctype="multipart/form-data" novalidate>
                            @csrf

                            <div class="nxm-ff-grid">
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

                                        // عرض بومی همین فیلد در گرید تم
                                        $vitSpan = $vitColSpan($columnClass);
                                    @endphp

                                    <div class="form-group-custom nx-field {{ $columnClass }} {{ $wrapperClass }}"
                                         data-field-id="{{ $field->id }}"
                                         style="grid-column: span {{ $vitSpan }}">
                                        @if($field->show_label)
                                            <label for="{{ $field->name }}" class="nx-label {{ $field->label_class }}">
                                                {{ $field->label }}
                                                @if($field->required)
                                                    <span style="color:var(--red,#ff4757)">*</span>
                                                @endif
                                            </label>
                                        @endif

                                        @switch($field->type)
                                            @case('textarea')
                                                <textarea name="{{ $field->name }}"
                                                          id="{{ $field->name }}"
                                                          class="nx-input {{ $field->class }}"
                                                          placeholder="{{ $field->placeholder ?? 'متن خود را وارد کنید...' }}"
                                                          rows="4">{{ old($field->name) }}</textarea>
                                                @break

                                            @case('select')
                                                <select name="{{ $field->name }}"
                                                        id="{{ $field->name }}"
                                                        class="nx-input {{ $field->class }}">
                                                    <option value="">انتخاب کنید...</option>
                                                    @foreach($field->options_array as $option)
                                                        <option value="{{ $option }}" {{ old($field->name) == $option ? 'selected' : '' }}>
                                                            {{ $option }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @break

                                            @case('checkbox')
                                                <div style="display:flex;flex-direction:column;gap:8px">
                                                    @foreach($field->options_array as $index => $option)
                                                        <label class="nx-check" for="checkbox-{{ $field->id }}-{{ $index }}">
                                                            <input type="checkbox"
                                                                   id="checkbox-{{ $field->id }}-{{ $index }}"
                                                                   value="{{ $option }}"
                                                                   name="{{ $field->name }}[]"
                                                                   class="{{ $field->class }}"
                                                                {{ in_array($option, (array) old($field->name, [])) ? 'checked' : '' }}>
                                                            <span>{{ $option }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @break

                                            @case('radio')
                                                <div style="display:flex;flex-direction:column;gap:8px">
                                                    @foreach($field->options_array as $index => $option)
                                                        <label class="nxm-radio" for="radio-{{ $field->id }}-{{ $index }}">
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
                                                <label class="nxm-upload" for="file-input-{{ $field->name }}">
                                                    <svg width="18" height="18"><use href="#i-download"/></svg>
                                                    <span>برای آپلود کلیک کنید</span>
                                                </label>
                                                <input type="file"
                                                       name="{{ $field->name }}"
                                                       id="file-input-{{ $field->name }}"
                                                       class="file-input-hidden {{ $field->class }}"
                                                       style="display:none">
                                                <span id="file-name-{{ $field->name }}" class="file-name-display nxm-file-name"></span>
                                                <small class="nxm-file-hint">فرمت‌های مجاز: jpg, png, pdf</small>
                                                @break

                                            @default
                                                <input type="{{ $field->type }}"
                                                       name="{{ $field->name }}"
                                                       id="{{ $field->name }}"
                                                       class="nx-input {{ $field->class }}"
                                                       placeholder="{{ $field->placeholder ?? 'لطفا وارد کنید...' }}"
                                                       value="{{ old($field->name, $field->default_value ?? '') }}">
                                        @endswitch

                                        @if($field->help_text)
                                            <div class="nxm-file-hint"><svg width="12" height="12" style="vertical-align:-2px"><use href="#i-help"/></svg> {{ $field->help_text }}</div>
                                        @endif

                                        {{-- جای پیام خطای هر فیلد — توسط form-show.js (کلاینت) و form-builder.js (422) پر می‌شود --}}
                                        <div class="error-message" id="error-{{ $field->name }}"></div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="submit" class="nx-btn nx-btn--primary mt24" id="submit-btn">
                                <svg width="16" height="16"><use href="#i-send"/></svg> {{ $form->button_text }}
                            </button>
                            <div class="form-result mt12"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ theme_asset('css/form-builder.min.css') }}">

    {{-- استایل محدود فرم‌ساز در تم — بوت‌استرپ در این تم لود نمی‌شود --}}
    <style data-nexus-form>
        /* گرید فیلدهای داینامیک (معادل row/col-* قدیمی) */
        .nxm-ff-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 14px; }
        .nxm-ff-grid > .form-group-custom { min-width: 0; }

        /* عرض و تراز بومی فرم (معادل col-md-6/4 و mx-auto قدیمی) */
        .nxm-fw-half { max-width: 50%; }
        .nxm-fw-third { max-width: 33.3334%; }
        .nxm-fmx { margin-inline: auto; }
        @media (max-width: 768px) {
            .nxm-ff-grid > .form-group-custom { grid-column: 1 / -1 !important; }
            .nxm-fw-half, .nxm-fw-third { max-width: 100%; }
        }

        /* پیام خطای فیلد — هم پیام jQuery Validate هم خطای ۴۲۲ سرور */
        .nxm-form .error-message { font-size: 11px; font-weight: 700; color: var(--red, #ff4757); line-height: 1.8; }
        .nxm-form .error-message:empty { display: none; }
        .nxm-form .nx-input.error, .nxm-form input.error { border-color: var(--red, #ff4757); background: var(--red-soft, rgba(255,71,87,.12)); }

        /* حالت ارسال */
        .nxm-form.loading { opacity: .65; pointer-events: none; }

        /* آپلود فایل */
        .nxm-upload { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; border: 1.5px dashed var(--line); background: var(--surface-2); color: var(--text-2); border-radius: 14px; padding: 20px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer; transition: border-color .2s, color .2s, background .2s; }
        .nxm-upload:hover { border-color: var(--volt); color: var(--volt); background: var(--volt-dim); }
        .file-name-display.has-file { color: var(--green, #2ef08e); font-weight: 800; }
        .nxm-file-name { display: block; font-size: 11px; color: var(--muted); }
        .nxm-file-hint { display: block; font-size: 10.5px; color: var(--muted); line-height: 1.8; }

        /* رادیوی بومی تم */
        .nxm-radio { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--text); cursor: pointer; }
        .nxm-radio input { display: none; }
        .nxm-radio .dot { width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid var(--line); background: var(--surface-2); display: grid; place-items: center; flex-shrink: 0; transition: all .15s; }
        .nxm-radio .dot::after { content: ""; width: 10px; height: 10px; border-radius: 50%; background: var(--volt); opacity: 0; transition: opacity .15s; }
        .nxm-radio input:checked + .dot { border-color: var(--volt); }
        .nxm-radio input:checked + .dot::after { opacity: 1; }

        /* پیام نتیجهٔ ارسال آجاکس */
        .nxm-form .alert { border-radius: 14px; padding: 12px 16px; font-size: 12.5px; font-weight: 700; line-height: 2; }
        .nxm-form .alert-success { background: var(--green-soft, var(--volt-dim)); color: var(--green, var(--volt)); }
        .nxm-form .alert-danger { background: var(--red-soft, rgba(255,71,87,.12)); color: var(--red, #ff4757); }
    </style>
@endpush

@push('scripts')
    {{-- منطق قدیمی: اعتبارسنجی با jQuery Validate + ارسال آجاکسی در form-builder.js +
         جابجایی/CSS سفارشی در form-show.js. jQuery در لایهٔ تم سراسری نیست
         (همان کاری که contact برای contact.js کرده) پس اینجا صریحاً لود می‌شود. --}}
    <script src="{{ theme_asset('js/jquery.min.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/localization/messages_fa.min.js') }}?v=2"></script>
    <script src="{{ theme_asset('js/pages/form-builder.js') }}"></script>
    <script src="{{ theme_asset('js/pages/blog/form-show.js') }}"></script>

    {{-- پیام موفقیت مسیر غیرآجاکسی قدیمی (redirect back with success) با موتور توست تم --}}
    @if (session('success'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('success'))); });</script>
    @endif
@endpush
