{{-- ویجت سوالات متداول (W-41 آکاردئون قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $faqs = $variables['faqs'];
@endphp
@if(count($faqs))
    <section class="sec reveal">
      <div class="wrap">
        @if($widget->option('title'))
          <div class="sec-head">
            <div class="row g10">
              <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-help"/></svg></span>
              <div><h2 class="sec-title">{{ $widget->option('title') }}</h2></div>
            </div>
          </div>
        @endif
        <div class="wfull">
          @php $vitFaqFirst = true; @endphp
          @foreach($faqs->take(8) as $faq)
            <div class="acc">
              <button class="acc-head">{{ $faq->question }} <svg class="ic ic16"><use href="#i-chevd"/></svg></button>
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
