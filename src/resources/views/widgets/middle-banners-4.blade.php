{{-- ویجت بنرهای ۲×۲ (قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_4_banners'];
@endphp
@if(count($banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="grid gc2">
          @foreach($banners->take(4) as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
              <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
