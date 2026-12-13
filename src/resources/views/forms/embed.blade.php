@php
    /* ============================================================
       فرم‌ساز — ساندکد/امبد فرم داخل محتوا (forms/embed)
       ------------------------------------------------------------
       این ویو بدون لایه رندر می‌شود (خروجی ShortcodeHelper داخل محتوای
       مقالات/صفحات تزریق می‌شود) و باید کاملاً خودکفا باشد.
       منطق قدیمی ۱۰۰٪ حفظ شده:
         • ریشهٔ .shortcode-form + data-form-id / data-position / data-custom-css
           (خوانده‌شده توسط js/pages/blog/form-embed.js)
         • کلاس .shortcode-form-{id} برای اسکوپ تزریق CSS سفارشی فرم
         • idهای قدیمی برای JS: ajax-form-{id} / form-wrapper-{id} /
           form-description-{id} / form-fields-container / file-input-{name} /
           file-name-{name}
         • ارسال با fetch در form-embed.js (کلاس ajax-form)
       فقط پوسته با کلاس‌های فرم قالب ویترین تمیز شده (card / inp / checkbox / btn).
       چون بوت‌استرپ در تم ویترین لود نمی‌شود، معادل بومی عرض/تراز/ستون‌ها
       (vit-fw-* / vit-fmx / vit-ff-grid) در استایل خودکفای همین ویو تعریف شده؛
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

    // CSS سفارشی فرم (توسط js/pages/blog/form-embed.js تزریق می‌شود — بدون style اینلاین)
    $customCss = $setting->custom_css ?? '';

    /* نگاشت کلاس ستونی پنل فرم‌ساز (col-md-*) به عرض گرید بومی ویترین —
       گرید ۱۲ ستونه؛ پیش‌فرض قدیمی col-md-6 یعنی span 6 */
    $vitColSpan = function ($vitColumnClass) {
        if (preg_match('/col-(?:md-)?(\d{1,2})/', (string) $vitColumnClass, $vitM)) {
            return max(1, min(12, (int) $vitM[1]));
        }
        return 6;
    };
@endphp

<link rel="stylesheet" href="{{ theme_asset('css/form-builder.min.css') }}">

{{-- استایل خودکفای فرم ساندکد در ویترین (این ویو لایه ندارد) --}}
<style data-vitrin-form>
    /* گرید فیلدهای داینامیک (معادل row/col-* قدیمی) */
    .vit-ff-grid { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 14px; }
    .vit-ff-grid > .form-group-custom { min-width: 0; }

    /* عرض و تراز بومی فرم */
    .vit-fw-half { max-width: 50%; }
    .vit-fw-third { max-width: 33.3334%; }
    .vit-fmx { margin-inline: auto; }
    @media (max-width: 768px) {
        .vit-ff-grid > .form-group-custom { grid-column: 1 / -1 !important; }
        .vit-fw-half, .vit-fw-third { max-width: 100%; }
    }

    /* پیام خطای فیلد */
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

    /* پیام نتیجهٔ ارسال آجاکس — مارک‌آپ alert قدیمی form-embed.js بدون بوت‌استرپ استایل می‌گیرد */
    .vit-form .alert { border-radius: 14px; padding: 12px 16px; font-size: 12.5px; font-weight: 700; line-height: 2; }
    .vit-form .alert-success { background: var(--green-soft); color: var(--green); }
    .vit-form .alert-danger { background: var(--red-soft); color: var(--red); }
</style>

{{-- فرم ساندکد — ریشهٔ قدیمی .shortcode-form + دیتاهای form-embed.js حفظ شده --}}
<div class="shortcode-form shortcode-form-{{ $form->id }} mt20 mb20"
     data-form-id="{{ $form->id }}"
     data-position="{{ $formPosition }}"
     data-custom-css="{{ $customCss }}">
    <div class="card" style="padding:22px">

        <div class="row g8 mb12">
            <span class="sec-ico soft-violet shrink0"><svg class="ic ic18"><use href="#i-list"/></svg></span>
            <h3 class="fs15 fw9">{{ $form->title }}</h3>
        </div>

        {{-- توضیحات فرم --}}
        @if($form->description)
            <div class="form-description a-body mb16" id="form-description-{{ $form->id }}">
                {!! $form->description !!}
            </div>
        @endif

        {{-- فرم (با قابلیت جابجایی به بالا یا پایین توضیحات) --}}
        <div class="form-wrapper {{ $widthClass }} {{ $alignmentClass }} {{ $formCustomClass }} {{ $vitWidthCls }} {{ $vitAlignCls }}"
             id="form-wrapper-{{ $form->id }}"
             data-position="{{ $formPosition }}">

            <form method="POST" action="{{ route('front.form.submit', $form) }}" class="ajax-form vit-form" id="ajax-form-{{ $form->id }}">
                @csrf

                <div class="vit-ff-grid" id="form-fields-container">
                    @foreach($form->fields->sortBy('order') as $field)
                        @php
                            // تعیین کلاس ستون - اولویت با column_class فیلد (منطق قدیمی)
                            $columnClass = $field->column_class ?? ($setting->default_column_class ?? 'col-md-6');

                            // برای textarea اگر ستون خاصی تنظیم نشده، col-12 بده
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
                                <label for="field_{{ $field->id }}" class="{{ $field->label_class }}">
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
                                           id="field_{{ $field->id }}"
                                           class="inp {{ $field->class }}"
                                           placeholder="{{ $field->placeholder }}"
                                           value="{{ $field->default_value }}"
                                        {{ $field->required ? 'required' : '' }}>
                            @endswitch

                            @if($field->help_text)
                                <small class="fs11 sub">{{ $field->help_text }}</small>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt16">
                    <button type="submit" class="btn btn-red">
                        <svg class="ic ic16"><use href="#i-send"/></svg> <span>{{ $form->button_text }}</span>
                    </button>
                    <div class="form-result mt12"></div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- منطق قدیمی: جابجایی فرم + تزریق CSS سفارشی + ارسال fetch در form-embed.js --}}
<script src="{{ theme_asset('js/pages/blog/form-embed.js') }}"></script>
