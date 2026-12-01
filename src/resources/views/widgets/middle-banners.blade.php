{{-- ویجت بنرهای میانی (۴تایی — قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_banners'];
@endphp
@if(count($banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="grid gc4">
          @foreach($banners as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
              <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
