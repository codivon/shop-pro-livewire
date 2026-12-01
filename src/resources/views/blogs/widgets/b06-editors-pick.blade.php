{{-- ============================================================
    VITRIN Theme — B-06 انتخاب سردبیر (editors pick)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-06) — جعبهٔ تیرهٔ grad-dark r24 p24
              با نشان طلایی «انتخاب سردبیر» + لینک آرشیو + grid gc3 از
              کارت‌های سادهٔ تصویر/عنوان/متا روی زمینهٔ تیره
    لینک:     «آرشیو انتخاب‌ها» به آرشیو مقالات با sort=editor_pick
              (ArticleController از پارامتر sort پشتیبانی می‌کند).
    گزینه‌ها: source (فالبک editor_pick)/post_type/count
    داده:     vitrin_widget_posts($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
@endphp
@if($vitPosts->count())
    <div class="grad-dark r24 p24">
      <div class="row between mb16 wrap-f g10">
        <span class="badge b-gold"><svg class="ic ic12"><use href="#i-crown"/></svg> انتخاب سردبیر</span>
        @try
          <a class="sec-more" href="{{ route('front.articles.index', ['sort' => 'editor_pick']) }}" style="color:#fff">آرشیو انتخاب‌ها <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
        @catch (\Throwable $vitE)
          <a class="sec-more" href="#" style="color:#fff">آرشیو انتخاب‌ها <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
        @endtry
      </div>
      <div class="grid gc3">
        @foreach($vitPosts as $vitP)
          <a class="col g10" href="{{ vitrin_article_url($vitP) }}">
            <img class="r14" style="height:120px;width:100%;object-fit:cover"
                 src="{{ $vitP->image ? asset($vitP->image) : theme_asset('img/blog/ai.jpg') }}"
                 alt="{{ $vitP->title }}" @if(! $loop->first) loading="lazy" decoding="async" @endif>
            <div class="fs13 fw8 white clamp2">{{ $vitP->title }}</div>
            <div class="fs10" style="color:rgba(255,255,255,.5)">@if(($vitP->admin->fullname ?? '') !== ''){{ $vitP->admin->fullname }} · @endif{{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</div>
          </a>
        @endforeach
      </div>
    </div>
@endif
