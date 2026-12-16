{{-- ============================================================
    NexusTheme — فرم خبرنامهٔ فوتر (لایووایر ۴)
    ------------------------------------------------------------
    کامپوننت: Themes\NexusTheme\src\Livewire\NewsletterBox
      public: $contact / $done
      متد:    submit() — اعتبارسنجی + ذخیره + dispatch رویدادهای مرورگری
    مارک‌آپ nx (زبان قالب NEXSU — فرم‌های nx-input/nx-btn؛ هم‌قرارداد
      پارشیال partials/nexus-newsletter.blade.php)
    منطق ثبت و توست همان قرارداد قدیمی:
      • wire:submit="submit" + wire:model="contact" + wire:loading.attr
      • متن دکمه با CSS و :disabled جابه‌جا می‌شود (مستقل از مورف DOM)
      • موفقیت → رویداد «newsletter-subscribed» → nxToast قالب
      • خطا    → رویداد «newsletter-error» → nxToast + @error زیر فیلد
    ============================================================ --}}
<form wire:submit="submit" class="nx-nl-form" novalidate>
    <input type="text"
           name="contact"
           wire:model="contact"
           class="nx-input @error('contact') nx-nl-error @enderror"
           placeholder="ایمیل یا شماره موبایل شما"
           aria-label="ایمیل یا شماره موبایل برای خبرنامه">
    <button class="nx-btn nx-btn--primary" type="submit"
            wire:loading.attr="disabled" wire:target="submit">
        <span class="nx-nl-label">عضویت</span>
        <span class="nx-nl-busy" aria-hidden="true">در حال ثبت…</span>
    </button>

    @error('contact')
        <div class="nx-nl-error-msg" style="width:100%">{{ $message }}</div>
    @enderror
</form>

<style>
    /* جابه‌جایی متن دکمه فقط با وضعیت disabled — مستقل از مورف DOM */
    .nx-nl-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: stretch; }
    .nx-nl-form .nx-input { flex: 1; min-width: 0; }
    .nx-nl-form button:disabled .nx-nl-label { display: none; }
    .nx-nl-form button:disabled .nx-nl-busy { display: inline; }
    .nx-nl-form button:disabled { opacity: .75; cursor: wait; }
    .nx-nl-error-msg { margin-top: 6px; color: #ff4757; font-size: 11.5px; }
    /* خطای اعتبارسنجی روی خود فیلد (کلاس .nx-nl-error با directive خطا ست می‌شود) */
    .nx-nl-form .nx-input.nx-nl-error { border-color: #ff4757; }
    .nx-nl-form .nx-input.nx-nl-error:focus { outline: none; border-color: #ff4757; box-shadow: 0 0 0 3px rgba(255,71,87,.14); }
</style>

@script
<script>
    $wire.on('newsletter-subscribed', () => {
        if (typeof window.nxToast === 'function') {
            window.nxToast('عضویت شما در خبرنامه با موفقیت ثبت شد', 'ok');
        }
    });

    $wire.on('newsletter-error', (params) => {
        /* پارامتر بسته به نسخهٔ لایووایر آبجکت یا آرایهٔ تک‌عضوی می‌آید */
        var payload = Array.isArray(params) ? (params[0] || {}) : (params || {});
        var message = payload.message || 'خطایی رخ داده است؛ دوباره تلاش کنید';
        if (typeof window.nxToast === 'function') {
            window.nxToast(message, 'error');
        }
    });
</script>
@endscript
