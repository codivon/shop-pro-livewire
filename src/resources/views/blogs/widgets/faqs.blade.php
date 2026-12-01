{{-- ============================================================
    VITRIN Theme — سوالات متداول (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: W-41 آکاردئون (acc-head / acc-body > inner)
    باز و بسته شدن با theme.js (کلیک روی acc-head → کلاس open)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['faqs'] + option('title') + option('text')
    (آیتم اول مثل قبل باز رندر می‌شود)
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $faqs      = $variables['faqs'];
@endphp

@if ($faqs->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-help"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'سوالات پرتکرار شما') }}</h2>
                        @if($widget->option('text'))
                            <div class="sec-sub">{{ $widget->option('text') }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="wfull">
                @php $vitFaqFirst = true; @endphp
                @foreach($faqs as $faq)
                    <div class="acc{{ $vitFaqFirst ? ' open' : '' }}">
                        <button class="acc-head" type="button">
                            {{ $faq->question }}
                            <svg class="ic ic16"><use href="#i-chevd"/></svg>
                        </button>
                        <div class="acc-body{{ $vitFaqFirst ? ' on' : '' }}">
                            <div class="inner">{{ $faq->answer }}</div>
                        </div>
                    </div>
                    @php $vitFaqFirst = false; @endphp
                @endforeach
            </div>
        </div>
    </section>
@endif
