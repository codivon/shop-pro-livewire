{{-- ویجت بنرهای کنار اسلایدر (دو بنر عمودی قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $side_banners = $variables['index_slider_banners'] ?? collect();
@endphp
@if(count($side_banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="b2grid">
          @foreach($side_banners as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
              <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
