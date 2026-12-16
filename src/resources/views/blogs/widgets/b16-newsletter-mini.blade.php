{{-- ============================================================
    NexusTheme — b16-newsletter-mini — فرم خبرنامه کوچک سایدبار
    زبان طراحی NEXSU: nx-side-card + nx-side-title + nx-input و
    nx-btn--primary. منطق AJAX قدیمی عیناً حفظ شده (x-data +
    route front.newsletter.subscribe + فیلد contact).
    فاز ۲۶۴ نسخهٔ ۳ / فاز ۲۶۷ — فیلد contact + AJAX + پیغام موفق
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitTitle = trim((string) nexus_copt($widget, 'title', 'خبرنامه مجله'));
    $vitSub = trim((string) nexus_copt($widget, 'subtitle', ''));
    $vitBtn = trim((string) nexus_copt($widget, 'button_text', 'عضویت'));
    $vitBtnColor = trim((string) nexus_copt($widget, 'button_color', 'red'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'mail'));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['mail' => 'send', 'at' => 'at', 'bell' => 'bell', 'send' => 'send', 'news' => 'news'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" {!! $vitStyleAttr !!} x-data="vitNewsletterMini()">
    @if($vitShowTitle && $vitTitle !== '')
        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'send' }}"/></svg> {{ $vitTitle }}</div>
    @endif
    @if($vitSub)
        <div class="nxb-side-note">{{ $vitSub }}</div>
    @endif
    <form @submit.prevent="submit" class="nxb-side-form">
        @csrf
        <input class="nx-input" name="contact" type="text" placeholder="ایمیل یا موبایل شما..." required aria-label="ایمیل یا موبایل برای خبرنامه">
        <button class="nx-btn nx-btn--primary nx-btn--sm nx-btn--block" type="submit" :disabled="loading">
            <span x-show="!loading">{{ $vitBtn }}</span>
            <span x-show="loading" x-cloak>در حال ثبت...</span>
        </button>
        <div x-show="message" x-cloak
             :class="'nxb-form-msg'"
             :style="success ? 'background:var(--green-soft,var(--volt-dim));color:var(--green,var(--volt))' : 'background:var(--red-soft,rgba(255,71,87,.12));color:var(--red,#ff4757)'"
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
