{{-- ============================================================
    مودال تأیید حذف از لیست علاقه‌مندی‌ها — پوستهٔ مودال پنل NEXSU
    (rv-ov / rv-modal قلاب پنل — بدون بوت‌استرپ)
    ------------------------------------------------------------
    مورد استفاده: favorites/index (و به‌صورت تاریخی در profile)
    منطق قدیمی ۱۰۰٪ حفظ شده:
      • #favorite-delete-modal / #favorite-remove-form (idهایی که JS وابسته است)
      • فرم با @csrf + @method('delete') و سابمیت عادی (کنترلر ریدایرکت می‌کند)
      • دکمه‌های لیست با کلاس .favorite-remove-btn و data-action =
        route('front.favorites.destroy') — همان هوک قدیمی favorites/index.js:
        «کلیک → اکشن فرم از data-action → باز شدن مودال»
============================================================ --}}
<div class="rv-ov" id="favorite-delete-modal" style="display:none" role="dialog" aria-modal="true" aria-label="حذف از لیست علاقه‌مندی‌ها">
    <div class="rv-modal" style="width:min(420px,94vw)">
        <div class="rv-head">
            <span class="rv-title"><svg width="16" height="16" style="color:var(--red);vertical-align:-2px"><use href="#i-trash"/></svg> حذف از لیست علاقه‌مندی‌ها</span>
            <button type="button" class="rv-x" data-fav-modal-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
        </div>
        <div class="rv-body">
            <p style="font-size:12px;font-weight:700;color:var(--text-2);line-height:2.2;text-align:center;margin:0">آیا تمایل به حذف این محصول از لیست علاقه‌مندی‌ها دارید؟</p>
            <form id="favorite-remove-form" action="#" method="POST">
                @csrf
                @method('delete')
                <div class="flex g8 mt16" style="justify-content:center">
                    <button type="submit" class="nx-btn nx-btn--danger"><svg width="16" height="16"><use href="#i-trash"/></svg> بله، حذف شود</button>
                    <button type="button" class="nx-btn nx-btn--ghost" data-fav-modal-close>لغو</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict';

        var ov = document.getElementById('favorite-delete-modal');
        if (!ov) return;
        var form = document.getElementById('favorite-remove-form');

        /* باز/بستن مودال — همان دو حالت قدیمی (show/hide بوت‌استرپ) با style پوسته */
        function open() {
            ov.style.display = 'grid';
            document.documentElement.style.overflow = 'hidden';
        }
        function close() {
            ov.style.display = 'none';
            document.documentElement.style.overflow = '';
        }

        /* هوک قدیمی: .favorite-remove-btn → اکشن فرم از data-action + باز شدن مودال */
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.favorite-remove-btn');
            if (!btn) return;
            e.preventDefault();
            if (form && btn.getAttribute('data-action')) {
                form.setAttribute('action', btn.getAttribute('data-action'));
            }
            open();
        });

        /* بستن: دکمهٔ ضربدر/لغو + کلیک روی پس‌زمینه + Escape */
        ov.addEventListener('click', function (e) {
            if (e.target === ov || e.target.closest('[data-fav-modal-close]')) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && ov.style.display !== 'none') close();
        });
    })();
</script>
