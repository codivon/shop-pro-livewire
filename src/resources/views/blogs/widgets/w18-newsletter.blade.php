{{-- ============================================================
    VITRIN Theme — w18-newsletter — بخش خبرنامه بزرگ پایین صفحه
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ / فاز ۲۶۷ — فیلد contact + AJAX + پیغام موفق
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'از تخفیف‌ها جا نمان!'));
    $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
    $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت'));
    $vitPh = trim((string) vitrin_copt($widget, 'placeholder', 'ایمیل یا موبایل شما را وارد کنید...'));
    $vitChips = [
        vitrin_copt($widget, 'chip1_text', 'هدیه‌ها'),
        vitrin_copt($widget, 'chip2_text', 'کد تخفیف'),
        vitrin_copt($widget, 'chip3_text', 'حراج فصل'),
    ];
    $vitChipIcons = ['gift', 'tag', 'percent'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="newsletter" x-data="vitNewsletterMain()">
            <div>
                @if($vitTitle !== '')<div class="ntitle">{{ $vitTitle }}</div>@endif
                @if($vitSub)<div class="ndesc">{{ $vitSub }}</div>@endif
                <div class="row g8 mt16">
                    @foreach($vitChips as $vitIdx => $vitChip)
                        @if($vitChip)
                            <span class="chip chip-sm" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff">
                                <svg class="ic ic14"><use href="#i-{{ $vitChipIcons[$vitIdx] }}"/></svg> {{ $vitChip }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
            <form @submit.prevent="submit" class="nform">
                @csrf
                <input class="inp" name="contact" type="text" placeholder="{{ $vitPh }}" required>
                <button class="btn btn-red" type="submit" :disabled="loading">
                    <span x-show="!loading">{{ $vitBtn }}</span>
                    <span x-show="loading" x-cloak>در حال ثبت...</span>
                </button>
                <div x-show="message" x-cloak
                     class="fs12 fw8 mt8"
                     :style="success ? 'color:#0e9f6e' : 'color:#fff;background:rgba(255,255,255,.18);padding:8px 12px;border-radius:10px'"
                     x-text="message"></div>
            </form>
        </div>
    </div>
</section>
<script>
    function vitNewsletterMain() {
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
