{{-- ویجت بنر تکی (W-09 بنر عریض قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $banner = $variables['banner'];
@endphp
@if($banner || $widget->option('image'))
    <section class="sec reveal">
      <div class="wrap">
        <a class="bbox grad-deep" href="{{ $widget->option('link', '#') }}" style="min-height:190px" title="{{ $banner->title ?? '' }}">
          <div>
            <div class="btitle">{{ $banner->title ?? $widget->option('title', 'پیشنهاد ویژه') }}</div>
            <span class="btn btn-white btn-sm mt12">مشاهده کنید</span>
          </div>
          @if($widget->option('image'))
            <img class="bimg" src="{{ asset($widget->option('image')) }}" alt="{{ $banner->title ?? 'بنر' }}">
          @endif
        </a>
      </div>
    </section>
@endif
