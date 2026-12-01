{{-- ============================================================
    VITRIN Theme — W-41 سوالات متداول
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-41) — sec-head داخل .wfull + آکاردئون
              [data-acc] با آیتم‌های .acc (acc-head + acc-body > inner).
    موتور:    theme.js → initAcc روی .acc-head (کلیک = toggle کلاس open).
    داده:     vitrin_widget_faqs($widget) — question / answer.
              فال‌بک: اگر سوالِ منتشرشده‌ای در DB نبود، ۴ سوالِ عمومی قالب
              رندر می‌شود تا بخش روی نصب‌های تازه خالی نماند.
              گزینهٔ accordion=no → همهٔ آیتم‌ها باز رندر می‌شوند.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $faqs = vitrin_widget_faqs($widget);

    /* فال‌بک — نصب تازه بدون رکورد Faq */
    if (count($faqs) === 0) {
        $faqs = collect([
            (object) ['question' => 'چطور کالای مناسب بودجه‌ام را پیدا کنم؟', 'answer' => 'از فیلترهای قیمت در صفحهٔ دسته‌بندی استفاده کنید یا بخش «خرید بر اساس بودجه» را ببینید تا بهترین گزینه‌ها را در بازهٔ شما ببینید.'],
            (object) ['question' => 'ارسال سفارش چند روزه است؟', 'answer' => 'در تهران ارسال همان روز و در شهرهای بزرگ ایران ۱ تا ۲ روز کاری است.'],
            (object) ['question' => 'شرایط ۷ روز بازگشت کالا چیست؟', 'answer' => 'تا ۷ روز پس از دریافت، کالا بدون قید و شرط قابل مرجوع است؛ کافی است از پنل کاربری درخواست مرجوعی ثبت کنید.'],
            (object) ['question' => 'پرداخت در محل دارید؟', 'answer' => 'بله؛ در تهران و ۹ شهر بزرگ پرداخت در محل فعال است.'],
        ]);
    }

    $vitAccordion = $widget->option('accordion', 'yes') === 'yes';
@endphp
@if(count($faqs))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          {!! vitrin_section_head($widget, 'سوالات متداول اوپاشاپ', 'پاسخ سریع‌تر از تماس تلفنی', 'help') !!}
          <div data-acc>
            @foreach($faqs as $faq)
              <div class="acc {{ $vitAccordion ? ($loop->first ? 'open' : '') : 'open' }}">
                <button class="acc-head" type="button">{{ $faq->question }} <svg class="ic ic16"><use href="#i-chevd"/></svg></button>
                <div class="acc-body">
                  <div class="inner">{!! nl2br(e($faq->answer)) !!}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
