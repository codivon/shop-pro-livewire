{{-- ============================================================
    VITRIN Theme — B-16 خبرنامهٔ مجله (sidebar newsletter mini)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-16) — .swidget + فرم واقعی
    فاز ۲۶۳ — فرم واقعی AJAX به route('front.newsletter.subscribe')؛
    ایمیل در جدول newsletters ذخیره می‌شود و پیغام موفقیت/خطا نمایش داده می‌شود.
    گزینه‌ها: text (متن توضیح)
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitText = trim((string) $widget->option('text', ''));
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
    $vitNlId = 'vit-nl-' . ($widget->id ?? '0');
@endphp
<div class="swidget" style="{{ $vitAttrs['style'] }}">
  <div class="stitle"><svg class="ic ic16 red"><use href="#i-mail"/></svg> خبرنامه مجله</div>
  @if($vitText !== '')
    <div class="fs11 sub mb10">{{ $vitText }}</div>
  @endif
  <form id="{{ $vitNlId }}" action="{{ route('front.newsletter.subscribe') }}" method="POST" class="col g8">
    @csrf
    <input class="inp" name="contact" type="email" placeholder="ایمیل شما..." required autocomplete="email">
    <button type="submit" class="btn btn-red btn-sm btn-block">عضویت</button>
    <div class="vit-nl-msg fs11 fw7 tc mt4" style="display:none"></div>
  </form>
</div>

@push('scripts')
<script>
(function () {
    'use strict';
    var form = document.getElementById('{{ $vitNlId }}');
    if (!form) return;
    var btn = form.querySelector('button[type="submit"]');
    var msg = form.querySelector('.vit-nl-msg');
    var origBtnText = btn ? btn.innerHTML : '';

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!form.contact || !form.contact.value.trim()) return;

        if (btn) { btn.disabled = true; btn.innerHTML = '...'; }
        if (msg) { msg.style.display = 'none'; }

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
                if (msg) {
                    msg.textContent = d.message || 'عضویت شما با موفقیت ثبت شد';
                    msg.style.color = 'var(--green, #16a34a)';
                    msg.style.display = 'block';
                }
                if (btn) { btn.innerHTML = '✓ ثبت شد'; btn.disabled = true; }
                form.contact.value = '';
                if (window.vitrinToast) vitrinToast(d.message || 'عضویت شما با موفقیت ثبت شد', null, 'success');
            } else {
                var errMsg = (d.errors && d.errors.contact && d.errors.contact[0]) || d.message || 'خطا در ثبت عضویت';
                if (msg) {
                    msg.textContent = errMsg;
                    msg.style.color = 'var(--red, #ef4444)';
                    msg.style.display = 'block';
                }
                if (btn) { btn.disabled = false; btn.innerHTML = origBtnText; }
                if (window.vitrinToast) vitrinToast(errMsg, null, 'error');
            }
        })
        .catch(function () {
            if (msg) {
                msg.textContent = 'خطا در ارتباط با سرور؛ دوباره تلاش کنید';
                msg.style.color = 'var(--red, #ef4444)';
                msg.style.display = 'block';
            }
            if (btn) { btn.disabled = false; btn.innerHTML = origBtnText; }
        });
    });
})();
</script>
@endpush
