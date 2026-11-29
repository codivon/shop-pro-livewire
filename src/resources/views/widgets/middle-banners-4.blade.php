{{-- بنرهای میانی سانیار (۴ بنر عرضی) --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_4_banners'];
@endphp

@if(count($banners))
    <div class="banner pb-20">
        <div class="container-fluid">
            <div class="row g-3">
                @foreach($banners as $banner)
{{-- فاز ۲۲۰ — در موبایل ۲×۲: دو بنر کنار هم + دو بنر زیر آن‌ها --}}
                    <div class="col-6 col-md-3">
                        <a href="{{ $banner->link ?: '#' }}">
                            <img loading="lazy" decoding="async" src="{{ asset($banner->image) }}" class="img-fluid rounded-3 shadow-box" alt="{{ $banner->title ?: 'بنر' }}">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
