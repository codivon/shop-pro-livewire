{{-- ============================================================
    VITRIN Theme — W-16 فروشگاه در اینستاگرام
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-16) — sec-head (با sec-more به مقصد
              اینستاگرام) + grid gc6 از تایل‌های .ugc (تصویر + قلب .ulike).
    گزینه‌ها:  head + instagram_url (مقصد sec-more و فال‌بک لینک تایل‌ها) +
              banner_group/banner_count/banner_height/banner_radius/banner_fit
    داده:     vitrin_widget_banners($widget) — image/link/title
    فال‌بک:   گروه بنر خالی → ۶ تایل با fallback_image (الگوی w43)؛
              بدون ردیف گزینه، تصویر واقعی قالب استفاده می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $banners = vitrin_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    $head = vitrin_head_data($widget, 'فروشگاه در اینستاگرام', 'همراه ما در شبکه‌های اجتماعی', 'instagram');
    $vitMoreLink = trim((string) $widget->option('instagram_url', ''))
        ?: trim((string) $widget->option('title_link', ''));
    $vitMoreText = trim((string) $widget->option('title_link_text', '')) ?: 'دنبال کنید';

    $vitHeight = (int) $widget->option('banner_height', 170);
    $vitFit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست (الگوی w43)؛
       بدون ردیف گزینه، تصویر قالب به‌عنوان پیش‌فرض استفاده می‌شود */
    /* فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شد؛ فقط «تصویر فال‌بک» ست‌شدهٔ مدیر */
    $vitFallback = trim((string) (vitrin_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? vitrin_img($vitFallback, 640, 640) : null;

    /* رنگ پس‌زمینهٔ sec-ico بر اساس کلید آیکون (پیش‌فرض قالب: اینستاگرام/صورتی) */
    $vitSoft = [
        'flame' => 'orange', 'sparkles' => 'red', 'percent' => 'red', 'target' => 'red',
        'gift' => 'red', 'news' => 'red', 'trend' => 'green', 'basket' => 'green',
        'leaf' => 'green', 'truck' => 'green', 'medal' => 'gold', 'star' => 'gold',
        'send' => 'gold', 'eye' => 'violet', 'book' => 'violet', 'instagram' => 'pink',
        'store' => 'ink', 'award' => 'ink', 'grid' => 'ink', 'search' => 'ink', 'zap' => 'orange',
    ];
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="sec-head">
          @if($head)
            <div class="row g10">
              <span class="sec-ico soft-{{ $vitSoft[$head['icon']] ?? 'pink' }}"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                @endif
              </div>
            </div>
          @endif
          @if($vitMoreLink !== '')
            <a class="sec-more" href="{{ $vitMoreLink }}"{!! $vitTarget !!}>{{ $vitMoreText }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          @endif
        </div>
        <div class="grid gc6">
          @if(count($banners))
            @foreach($banners as $banner)
              <a class="ugc" href="{{ $banner->link ?: ($vitMoreLink ?: '#') }}"{!! $vitTarget !!}
                 @if($vitHeight > 0) style="height:{{ $vitHeight }}px;aspect-ratio:auto" @endif
                 aria-label="{{ $banner->title ?: 'پست اینستاگرام' }}">
                <img src="{{ vitrin_img($banner->image, 640, 640) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->image_alt ?: ($banner->title ?: 'پست اینستاگرام') }}"
                     style="object-fit:{{ $vitFit }}">
                <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg></span>
              </a>
            @endforeach
          @else
            @for($vitI = 0; $vitI < 6; $vitI++)
              <a class="ugc" href="{{ $vitMoreLink ?: '#' }}"{!! $vitTarget !!}
                 @if($vitHeight > 0) style="height:{{ $vitHeight }}px;aspect-ratio:auto" @endif
                 aria-label="پست اینستاگرام">
                <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async"
                     alt="پست اینستاگرام"
                     style="object-fit:{{ $vitFit }}">
                <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg></span>
              </a>
            @endfor
          @endif
        </div>
      </div>
    </section>
@endif
