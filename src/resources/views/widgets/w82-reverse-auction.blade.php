{{-- ============================================================
    VITRIN Theme — W-82 حراج معکوس
    ------------------------------------------------------------
    مارک‌آپ:  از index.html قالب (W-82) — sec-head (timer) + کارت حراج
              card p16 col g10 pos-rel با نشان b-violet «حراج». کارت‌های
              نمونهٔ قالب (۳ حراج با قیمت/تایمر ثابت) فیلد دادهٔ پنل ندارند —
              یک کارت معرفی از گزینه‌ها ساخته می‌شود (text/link/link_text) و
              گزینهٔ image به‌عنوان تصویر پس‌زمینهٔ کارت می‌نشیند.
    گزینه‌ها:  head استاندارد + text/link/link_text/image.
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'شرکت در حراج معکوس';
    $vitImage    = trim((string) $widget->option('image', ''));
@endphp
@if($vitText !== '' || $vitLink !== '' || $vitImage !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'حراج معکوس اوپا', 'پیشنهاد بده، کمترین قیمت برنده‌است', 'timer') !!}
        <div class="card p16 col g10 pos-rel"
             @if($vitImage !== '') style="background:url({{ vitrin_img($vitImage, 1280, 1280) }}) center/cover no-repeat;min-height:200px" @endif>
          <span class="badge b-violet" style="position:absolute;top:14px;inset-inline-start:14px">حراج</span>
          @if($vitText !== '')
            <p class="fs13 sub" style="line-height:2.2;margin-top:10px">{{ $vitText }}</p>
          @endif
          @if($vitLink !== '')
            <a class="btn btn-red btn-sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
          @endif
        </div>
      </div>
    </section>
@endif
