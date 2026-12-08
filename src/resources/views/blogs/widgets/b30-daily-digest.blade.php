{{-- ============================================================
    VITRIN Theme — B-30 خبرنامهٔ روزانه (daily digest — iconline)
    ------------------------------------------------------------
    مارک‌آپ:  blog.html قالب (B-39/B-30 یک section مشترک با grid gc2 از
              دو .iconline دارند) — چون این دو ابزارک جدا هستند، هر ابزارک
              «منطقاً» آیکون‌لاین خودش را رندر می‌کند.
    فاز ۲۶۳ — فرم واقعی AJAX به route('front.newsletter.subscribe')؛
    ایمیل در جدول newsletters ذخیره می‌شود و پیغام موفقیت/خطا نمایش داده می‌شود.
    گزینه‌ها: title/subtitle/link_text
    ناحیه:    bottom — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', ''));
    $vitSubtitle = trim((string) $widget->option('subtitle', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'عضویت';
    $vitNlId = 'vit-dig-' . ($widget->id ?? '0');
@endphp
@if($vitTitle !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-red"><svg class="ic ic20"><use href="#i-mail"/></svg></span>
          <div>
            <div class="t1">{{ $vitTitle }}</div>
            @if($vitSubtitle !== '')
              <div class="t2">{{ $vitSubtitle }}</div>
            @endif
          </div>
          <form id="{{ $vitNlId }}" action="{{ route('front.newsletter.subscribe') }}" method="POST" class="row g8 ms-auto" style="align-items:center">
            @csrf
            <input class="inp" name="contact" type="email" placeholder="ایمیل شما..." required autocomplete="email" style="width:200px;max-width:40vw">
            <button type="submit" class="btn btn-soft-red btn-sm">{{ $vitLinkText }}</button>
          </form>
        </div>
      </div>
    </section>

    @push('scripts')
    <script>
    (function () {
        'use strict';
        var form = document.getElementById('{{ $vitNlId }}');
        if (!form) return;
        var btn = form.querySelector('button[type="submit"]');
        var origBtnText = btn ? btn.innerHTML : '';

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.contact || !form.contact.value.trim()) return;

            if (btn) { btn.disabled = true; btn.innerHTML = '...'; }

            var fd = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin'
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                var d = res.data || {};
                if (res.ok && d.success) {
                    if (btn) { btn.innerHTML = '✓ ثبت شد'; btn.disabled = true; }
                    form.contact.value = '';
                    if (window.vitrinToast) vitrinToast(d.message || 'عضویت شما با موفقیت ثبت شد', null, 'success');
                } else {
                    var errMsg = (d.errors && d.errors.contact && d.errors.contact[0]) || d.message || 'خطا در ثبت عضویت';
                    if (btn) { btn.disabled = false; btn.innerHTML = origBtnText; }
                    if (window.vitrinToast) vitrinToast(errMsg, null, 'error');
                }
            })
            .catch(function () {
                if (btn) { btn.disabled = false; btn.innerHTML = origBtnText; }
                if (window.vitrinToast) vitrinToast('خطا در ارتباط با سرور', null, 'error');
            });
        });
    })();
    </script>
    @endpush
@endif
