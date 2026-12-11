{{-- ============================================================
    VITRIN Theme — b16-newsletter-mini — فرم خبرنامه کوچک سایدبار
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ / فاز ۲۶۷ — فیلد contact + AJAX + پیغام موفق
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) vitrin_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'خبرنامه مجله'));
    $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
    $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت'));
    $vitBtnColor = trim((string) vitrin_copt($widget, 'button_color', 'red'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'mail'));
    $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"{!! $vitStyleAttr !!} x-data="vitNewsletterMini()">
    @if($vitShowTitle && $vitTitle !== '')
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @endif
    @if($vitSub)
        <div class="fs11 sub mb10">{{ $vitSub }}</div>
    @endif
    <form @submit.prevent="submit" class="col g8">
        @csrf
        <input class="inp" name="contact" type="text" placeholder="ایمیل یا موبایل شما..." required>
        <button class="btn btn-{{ $vitBtnColor }} btn-sm btn-block" type="submit" :disabled="loading">
            <span x-show="!loading">{{ $vitBtn }}</span>
            <span x-show="loading" x-cloak>در حال ثبت...</span>
        </button>
        <div x-show="message" x-cloak
             :class="success ? 'fs11 fw7 mt6 p8 r10 tc' : 'fs11 fw7 mt6 p8 r10 tc'"
             :style="success ? 'background:var(--green-soft,#e6f7ee);color:var(--green,#0e9f6e)' : 'background:var(--red-soft,#fdecef);color:var(--red,#e62e4d)'"
             x-text="message"></div>
    </form>
</div>
<script>
    function vitNewsletterMini() {
        return {
            loading: false,
            success: false,
            message: '',
            submit() {
                var form = this.$el;
                var data = new FormData(form);
                this.loading = true;
                this.message = '';
                fetch('{{ route("front.newsletter.subscribe") }}', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': data.get('_token') },
                    body: data
                }).then(function (r) { return r.json(); }).then(function (res) {
                    if (res.success) {
                        this.success = true;
                        this.message = res.message;
                        form.querySelector('[name="contact"]').value = '';
                    } else if (res.errors) {
                        this.success = false;
                        var first = Object.values(res.errors)[0];
                        this.message = Array.isArray(first) ? first[0] : first;
                    } else if (res.message) {
                        this.success = false;
                        this.message = res.message;
                    }
                }.bind(this)).catch(function () {
                    this.success = false;
                    this.message = 'خطا در ارتباط با سرور. دوباره تلاش کنید.';
                }.bind(this)).finally(function () {
                    this.loading = false;
                }.bind(this));
            }
        };
    }
</script>
