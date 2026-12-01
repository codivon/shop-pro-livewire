{{-- ============================================================
    VITRIN Theme — B-26 کارت گفت‌وگو (interview card)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-26) — .postrow با تصویر تیرهٔ
              گرادیانی و آواتار حرف اول + نشان «گفت‌وگو» + عنوان/متن
    تصویر:    اگر گزینهٔ image پر باشد تصویر واقعی؛ وگرنه همان جعبهٔ
              گرادیانی قالب با حرف اول عنوان.
    گزینه‌ها: title/text/link/image (+ bg_style/container/mt روی ریشه)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitBgCls = '';
    if (str_contains($attrs['class'], 'vit-bg-soft')) {
        $vitBgCls = 'vit-bg-soft';
    } elseif (str_contains($attrs['class'], 'vit-bg-panel')) {
        $vitBgCls = 'vit-bg-panel';
    }

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitLink  = trim((string) $widget->option('link', ''));
    $vitImage = trim((string) $widget->option('image', ''));
@endphp
@if($vitTitle !== '')
    <article class="postrow @if($vitBgCls !== ''){{ $vitBgCls }}@endif" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      @if($vitImage !== '')
        <a href="{{ $vitLink ?: '#' }}" class="pimg">
          <img src="{{ asset($vitImage) }}" alt="{{ $vitTitle }}" loading="lazy" decoding="async">
        </a>
      @else
        <a href="{{ $vitLink ?: '#' }}" class="pimg grad-dark" style="display:grid;place-items:center">
          <span class="avatar av-64" style="background:rgba(255,255,255,.14)">{{ mb_substr($vitTitle, 0, 1) }}</span>
        </a>
      @endif
      <div class="pbody">
        <span class="badge b-soft-red" style="width:fit-content">گفت‌وگو</span>
        <a href="{{ $vitLink ?: '#' }}" class="ptitle">{{ $vitTitle }}</a>
        @if($vitText !== '')
          <p class="fs11 sub clamp2 fw5">{{ $vitText }}</p>
        @endif
      </div>
    </article>
@endif
