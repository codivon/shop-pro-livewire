{{-- ویجت اسلایدر تمام‌صفحه (hero تمام‌عرض قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $fullscreen_slider = $variables['fullscreen_slider'];
    $blobColors = ['#ff7a1a', '#0e9f6e', '#8b5cf6', '#f2b420'];
@endphp
@if(count($fullscreen_slider))
    <section class="sec reveal" style="margin-top:-10px">
      <div class="wrap-w">
        <div class="hero grad-deep" data-hero style="border-radius:0">
          @foreach($fullscreen_slider as $slider)
            <div class="hero-slide{{ $loop->first ? ' on' : '' }}">
              <span class="hero-blob" style="background:{{ $blobColors[$loop->index % count($blobColors)] }};top:-80px;inset-inline-start:{{ 10 + ($loop->index * 18) }}%"></span>
              <div class="htxt">
                <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> پیشنهاد ویژه</span>
                <h2 class="htitle">{{ $slider->title ?: 'فروش ویژه' }}</h2>
                @if($slider->description)
                  <p class="hdesc">{{ \Illuminate\Support\Str::limit($slider->description, 160) }}</p>
                @endif
                <a class="btn btn-white mt16" href="{{ $slider->link ?: '#' }}">مشاهده کنید</a>
              </div>
              <img class="himg" src="{{ asset($slider->image) }}" alt="{{ $slider->title ?: 'اسلایدر تمام صفحه' }}">
            </div>
          @endforeach
          <div class="hero-dots"></div>
          <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
          <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
        </div>
      </div>
    </section>
@endif
