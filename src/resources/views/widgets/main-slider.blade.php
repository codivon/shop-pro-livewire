{{-- ویجت اسلایدر اصلی (W-01 hero قالب ویترین) — اسلایدر + ستون کناری اختیاری --}}
@php
    $variables = get_widget($widget);
    $main_sliders    = $variables['main_sliders'];
    $side_products = $variables['moment_products'] ?? collect();
    $side_banners  = $variables['index_slider_banners'] ?? collect();
    $has_side      = count($side_products) || count($side_banners);
    $blobColors = ['#ff7a1a', '#0e9f6e', '#8b5cf6', '#e62e4d', '#f2b420'];
@endphp
@if(count($main_sliders))
    <section class="sec reveal">
      <div class="wrap">
        <div class="hero grad-deep" data-hero>
          @foreach($main_sliders as $slider)
            <div class="hero-slide{{ $loop->first ? ' on' : '' }}">
              <span class="hero-blob" style="background:{{ $blobColors[$loop->index % count($blobColors)] }};top:-70px;inset-inline-start:{{ 12 + ($loop->index * 16) }}%"></span>
              <div class="htxt">
                @if($slider->title)
                  <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> {{ \Illuminate\Support\Str::limit($slider->title, 40, '') }}</span>
                @endif
                <h2 class="htitle">{{ $slider->title ?: 'پیشنهاد ویژه' }}</h2>
                @if($slider->description)
                  <p class="hdesc">{{ \Illuminate\Support\Str::limit($slider->description, 160) }}</p>
                @endif
                <a class="btn btn-white mt16" href="{{ $slider->link ?: '#' }}">مشاهده کنید</a>
              </div>
              <img class="himg" src="{{ asset($slider->image) }}" alt="{{ $slider->title ?: 'اسلایدر' }}">
            </div>
          @endforeach
          <div class="hero-dots"></div>
          <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
          <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
        </div>
        @if($has_side)
          <div class="row g14" style="margin-top:14px">
            @if(count($side_products))
              <div class="col-12">
                <div class="rail pw-6" data-rail data-rail-scope>
                  <div class="sec-head" data-rail-scope>
                    <div class="row g10">
                      <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-zap"/></svg></span>
                      <div><h2 class="sec-title">پیشنهادهای شگفت‌انگیز</h2></div>
                      <div class="row g8 ms-auto">
                        <div class="dots" data-dots></div>
                        <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                        <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                      </div>
                    </div>
                  </div>
                  <div class="rail-track">
                    @foreach($side_products as $product)
                      @include('front::partials.product-card', ['product' => $product, 'withTimer' => true])
                    @endforeach
                  </div>
                </div>
              </div>
            @elseif(count($side_banners))
              <div class="b2grid">
                @foreach($side_banners as $banner)
                  <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
                    <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                  </a>
                @endforeach
              </div>
            @endif
          </div>
        @endif
      </div>
    </section>
@endif
