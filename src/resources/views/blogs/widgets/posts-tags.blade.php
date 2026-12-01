{{-- هشتگ‌های داغ وبلاگ — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: B-15 «ابر برچسب‌ها» قالب (blog-2.html نسخهٔ تمام‌عرض) → .wfull + .tagcloud --}}
@php
    $variables = get_widget($widget);
    $tags      = $variables['tags'];
@endphp

@if ($tags->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="wfull">
                <div class="sec-head" style="margin-bottom:16px">
                    <div class="row g10">
                        <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-tag"/></svg></span>
                        <div>
                            <h2 class="sec-title">{{ $widget->option('title', 'هشتگ‌های') }} <span class="red">داغ</span></h2>
                            <div class="sec-sub">پرکاربردترین برچسب‌های مقالات</div>
                        </div>
                    </div>
                </div>
                <div class="tagcloud">
                    @foreach ($tags as $tag)
                        <a class="tg {{ $loop->iteration <= 2 ? 'big' : '' }}"
                           href="{{ route('front.articles.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
