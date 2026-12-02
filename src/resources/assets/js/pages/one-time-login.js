if ($("#countdown-verify-end").length) {
    var $countdownOptionEnd = $("#countdown-verify-end");

    $countdownOptionEnd.countdown({
        date: resend_time * 1000, // 1 minute later
        text: '<span class="day">%s</span><span class="hour">%s</span><span>: %s</span><span>%s</span>',
        end: function() {
            $countdownOptionEnd.html("<a href='" + $('#countdown-verify-end').data('action') + "' class='btn-link-border link-border-verify form-account-link'>ارسال مجدد</a>");
        }
    });
}

$('#one-time-login-form').submit(function(e) {
    e.preventDefault();

    if ($(this).valid()) {

        var formData = new FormData(this);
        var form = $(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function(data) {
                window.location.href = redirect_url;
            },

            /* فاز ۲۳۴ — کد تایید اشتباه: آلرت زیبا + متن قرمز داخل فرم */
            error: function(xhr) {
                var msg = 'کد تایید وارد شده اشتباه است؛ لطفاً دوباره تلاش کنید.';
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
                var box = document.getElementById('vit-otp-error');
                if (box) {
                    box.querySelector('span').textContent = msg;
                    box.hidden = false;
                    box.scrollIntoView({ block: 'center', behavior: 'smooth' });
                }
            },

            beforeSend: function(xhr) {
                block('.form-ui');
                xhr.setRequestHeader("X-CSRF-TOKEN", $('meta[name="csrf-token"]').attr('content'));
            },
            complete: function() {
                unblock('.form-ui');
            },

            cache: false,
            contentType: false,
            processData: false
        });
    }
});

$(document).ready(function() {
    $('.activation-code-input').activationCodeInput({
        number: 5
    })
})
