{{-- ============================================================
    NexusTheme — w18-newsletter — بخش خبرنامه بزرگ پایین صفحه
    زبان طراحی NEXSU: nx-newsletter قالب (footer/index.html) — جعبهٔ
    گرادیانی با فرم nx-newsletter-form. منطق AJAX قدیمی عیناً حفظ شده
    (x-data vitNewsletterMain + route front.newsletter.subscribe).
    فاز ۲۶۴ نسخهٔ ۳ / فاز ۲۶۷ — فیلد contact + AJAX + پیغام موفق
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'از تخفیف‌ها جا نمان!'));
    $vitSub = trim((string) nexus_copt($widget, 'subtitle', ''));
    $vitBtn = trim((string) nexus_copt($widget, 'button_text', 'عضویت'));
    $vitPh = trim((string) nexus_copt($widget, 'placeholder', 'ایمیل یا موبایل شما را وارد کنید...'));
    $vitChips = [
        nexus_copt($widget, 'chip1_text', 'هدیه‌ها'),
        nexus_copt($widget, 'chip2_text', 'کد تخفیف'),
        nexus_copt($widget, 'chip3_text', 'حراج فصل'),
    ];
    $vitChipIcons = ['gift', 'tag', 'percent'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-newsletter" x-data="vitNewsletterMain()">
            <div>
                @if($vitTitle !== '')<div class="nxb-nl-t">{{ $vitTitle }}</div>@endif
                @if($vitSub)<div class="nxb-nl-d">{{ $vitSub }}</div>@endif
                <div class="flex g8 mt16" style="flex-wrap:wrap">
                    @foreach($vitChips as $vitIdx => $vitChip)
                        @if($vitChip)
                            <span class="nx-chip nxb-chip-ondark">
                                <svg width="13" height="13"><use href="#i-{{ $vitChipIcons[$vitIdx] }}"/></svg> {{ $vitChip }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
            <form @submit.prevent="submit" class="nx-newsletter-form">
                @csrf
                <input class="nx-input" name="contact" type="text" placeholder="{{ $vitPh }}" required aria-label="ایمیل یا موبایل برای خبرنامه">
                <button class="nx-btn nx-btn--primary" type="submit" :disabled="loading">
                    <span x-show="!loading">{{ $vitBtn }}</span>
                    <span x-show="loading" x-cloak>در حال ثبت...</span>
                </button>
                <div x-show="message" x-cloak
                     class="nxb-nl-msg"
                     :style="success ? 'color:var(--green,#2ef08e)' : 'color:#fff;background:rgba(255,255,255,.18);padding:8px 12px;border-radius:10px'"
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
