{{-- ============================================================
    VITRIN Theme — فرم خبرنامهٔ فوتر (لایووایر ۴)
    ------------------------------------------------------------
    کامپوننت: Themes\VitrinTheme\src\Livewire\NewsletterBox
      public: $contact / $done
      متد:    submit() — اعتبارسنجی + ذخیره + dispatch رویدادهای مرورگری
    مارک‌آپ nform قالب ویترین (W-18 خبرنامه؛ همان قرارداد پارشیال
      partials/vitrin-newsletter.blade.php که دست‌نخورده می‌ماند)
    منطق ثبت و توست همان قرارداد قدیمی:
      • wire:submit="submit" + wire:model="contact" + wire:loading.attr
      • متن دکمه با CSS و :disabled جابه‌جا می‌شود (مستقل از مورف DOM)
      • موفقیت → رویداد «newsletter-subscribed» → vitrinToast قالب
      • خطا    → رویداد «newsletter-error» → vitrinToast + @error زیر فیلد
    ============================================================ --}}
<form wire:submit="submit" class="nform nl-form" novalidate>
    <input type="text"
           name="contact"
           wire:model="contact"
           class="inp @error('contact') nl-error @enderror"
           placeholder="ایمیل یا شماره موبایل شما"
           aria-label="ایمیل یا شماره موبایل برای خبرنامه">
    <button class="btn btn-red" type="submit"
            wire:loading.attr="disabled" wire:target="submit">
        <span class="nl-label">عضویت</span>
        <span class="nl-busy" aria-hidden="true">در حال ثبت…</span>
    </button>

    @error('contact')
        <div class="fs11 red nl-error-msg" style="width:100%">{{ $message }}</div>
    @enderror
</form>

<style>
    /* جابه‌جایی متن دکمه فقط با وضعیت disabled — مستقل از مورف DOM */
    .nl-form button:disabled .nl-label { display: none; }
    .nl-form button:disabled .nl-busy { display: inline; }
    .nl-form button:disabled { opacity: .75; cursor: wait; }
    .nl-form { flex-wrap: wrap; }
    .nl-error-msg { margin-top: 6px; color: var(--red); }
    /* خطای اعتبارسنجی روی خود فیلد (کلاس .nl-error با directive خطا ست می‌شود) */
    .nl-form .inp.nl-error { border-color: var(--red); }
    .nl-form .inp.nl-error:focus { outline: none; border-color: var(--red); box-shadow: 0 0 0 3px var(--red-soft); }
</style>

@script
<script>
    $wire.on('newsletter-subscribed', () => {
        if (typeof window.vitrinToast === 'function') {
            window.vitrinToast('عضویت شما در خبرنامه با موفقیت ثبت شد');
        }
    });

    $wire.on('newsletter-error', (params) => {
        /* پارامتر بسته به نسخهٔ لایووایر آبجکت یا آرایهٔ تک‌عضوی می‌آید */
        var payload = Array.isArray(params) ? (params[0] || {}) : (params || {});
        var message = payload.message || 'خطایی رخ داده است؛ دوباره تلاش کنید';
        if (typeof window.vitrinToast === 'function') {
            window.vitrinToast(message);
        }
    });
</script>
@endscript
