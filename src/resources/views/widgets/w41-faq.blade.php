{{-- ============================================================
    NexusTheme — W-41 سوالات متداول (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + آکاردئون [data-acc] با آیتم‌های
              .nx-acc (button.nx-acc-btn + .nx-acc-body) — عیناً
              سکشن NX-113 قالب (index.html).
    موتور:    main.js → اتصال روی .nx-acc-btn (کلیک = toggle کلاس is-open
              با ارتفاع scrollHeight).
    داده:     nexus_widget_faqs($widget) — question / answer.
              فال‌بک: اگر سوالِ منتشرشده‌ای در DB نبود، ۴ سوالِ عمومی قالب
              رندر می‌شود تا بخش روی نصب‌های تازه خالی نماند.
              گزینهٔ accordion=no → همهٔ آیتم‌ها باز رندر می‌شوند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $faqs = nexus_widget_faqs($widget);
    $head = nexus_head_data($widget, 'سوالات متداول', 'پاسخ سریع‌تر از تماس تلفنی', 'help');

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
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div style="max-width:840px">
          @if($head)
            <div class="nx-wsec-head" data-reveal>
              <div class="nx-wsec-head-title">
                <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
                <div>
                  <h2>{{ $head['title'] }}</h2>
                  @if(trim((string) $head['subtitle']) !== '')
                    <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                  @endif
                </div>
              </div>
              @if(trim((string) $head['link']) !== '')
                <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
              @endif
            </div>
          @endif
          <div data-acc data-reveal>
            @foreach($faqs as $faq)
              <div class="nx-acc {{ $vitAccordion ? ($loop->first ? 'is-open' : '') : 'is-open' }}">
                <button class="nx-acc-btn" type="button">{{ $faq->question }} <svg><use href="#i-chev-down"/></svg></button>
                <div class="nx-acc-body"><div>{!! nl2br(e($faq->answer)) !!}</div></div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
