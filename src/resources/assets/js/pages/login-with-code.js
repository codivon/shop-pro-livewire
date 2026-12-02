jQuery('#login-with-code-form').validate({
    rules: {
        mobile: {
            required: true
        }
    }
});

$(document).ready(function () {
    $('#login-with-code-form').submit(function (e) {
        e.preventDefault();

        if ($(this).valid()) {
            var formData = new FormData(this);
            var form = $(this);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                success: function (data) {
                    var url = new URL(form.data('redirect'));

                    url.searchParams.set('mobile', $('#mobile').val());
                    window.location.href = url;
                },

                /* فاز ۲۳۴ — خطای ارسال کد (شمارهٔ نامعتبر / کپچا): آلرت زیبا + متن قرمز */
                error: function (xhr) {
                    var msg = 'اطلاعات وارد شده صحیح نیست؛ لطفاً دوباره تلاش کنید.';
                    try {
                        var res = xhr.responseJSON || JSON.parse(xhr.responseText);
                        if (res && res.errors) {
                            for (var k in res.errors) {
                                if (Object.prototype.hasOwnProperty.call(res.errors, k)) {
                                    msg = Array.isArray(res.errors[k]) ? res.errors[k][0] : String(res.errors[k]);
                                    break;
                                }
                            }
                        } else if (res && res.message) {
                            msg = res.message;
                        }
                    } catch (e) { /* پاسخ JSON نبود — پیام پیش‌فرض */ }
                    if (window.vitrinToast) vitrinToast(msg, null, 'error');
                    var box = document.getElementById('vit-lwc-error');
                    if (box) {
                        box.querySelector('span').textContent = msg;
                        box.hidden = false;
                        box.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    }
                },

                beforeSend: function (xhr) {
                    block('.form-ui');
                    xhr.setRequestHeader(
                        'X-CSRF-TOKEN',
                        $('meta[name="csrf-token"]').attr('content')
                    );
                },
                complete: function () {
                    unblock('.form-ui');
                },

                cache: false,
                contentType: false,
                processData: false
            });
        }
    });
});
