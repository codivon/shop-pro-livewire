@push('styles')
    {{-- استایل مودال مقایسه — پوسته با ساختار مودال‌های قالب ویترین
         (.rv-ov > .rv-modal > .rv-head/.rv-body — هم‌الگوی مودال‌های کیف پول قالب
         و modalShell در theme.js) ساخته شده؛ فقط جزئیات اختصاصی این مودال
         (عرض، ردیف جستجو، گرید نتایج) این‌جا تعریف می‌شود. حالت بسته با
         style="display:none" روی خودِ .rv-ov مدیریت می‌شود — همان روش قالب
         (profile-wallet.html) — و شیمِ اسکریپت پایین با حذف/بازگرداندنِ همان
         اینلاین، مودال را باز و بسته می‌کند. --}}
    <style>
        /* فاز ۲۸۷ — مودال بالای همهٔ پوسته‌های صفحه (جستجو ۲۳۰ / منوی کشویی ۲۱۰)؛
           پیش‌تر شیم بوت‌استرپ backdrop تیرهٔ z-index 9998 روی مودال می‌ساخت —
           هوک بازکردن به data-vit-open-modal منتقل شد تا شیم اصلاً درگیر نشود */
        #compareModal { z-index: 390; }
        #compareModal .rv-modal { width: min(820px, 94vw); }
        #compareModal .rv-body { gap: 14px; }
        #compareModal .rv-x { margin-inline-start: auto; }  /* بدون rv-step، دکمهٔ بستن به انتهای سربرگ می‌رود */

        /* ردیف جستجو — frow قالب: اینپوت کش می‌آید، دکمه ثابت */
        .cmp-search { display: flex; gap: 10px; }
        .cmp-search .inp { flex: 1; min-width: 0; }
        .cmp-search .btn { flex-shrink: 0; }

        /* گرید نتایج — کارت‌های فشردهٔ یک‌دست (.compare-product > a > img + .product-title) */
        #compareModal .products-row {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(118px, 1fr)); gap: 10px;
        }
        #compareModal .products-row .compare-product {
            background: var(--card); border: 1.5px solid var(--line); border-radius: 14px;
            padding: 8px; transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
            min-width: 0;
        }
        #compareModal .products-row .compare-product:hover {
            transform: translateY(-3px); border-color: var(--red);
            box-shadow: 0 14px 26px -14px rgba(230, 46, 77, .4);
        }
        #compareModal .products-row .compare-product a { display: block; position: relative; }
        /* فاز ۲۸۷ — height:auto حیاتی است: صفت height="320" تصویر (هینت پرزنتیشنال)
           بدون آن بر aspect-ratio غلبه می‌کرد و تصویر ۱۵۰×۳۲۰ دراز می‌شد
           (باگ «کارتها دراز شدند و استایل ندارند» کاربر) */
        #compareModal .products-row .compare-product img {
            display: block; width: 100%; height: auto; aspect-ratio: 1; object-fit: contain;
            background: var(--soft); border-radius: 10px; padding: 6px;
        }
        /* نشان + — روی تاچ (بدون hover) همیشه دیده می‌شود */
        #compareModal .products-row .compare-product .cmp-plus {
            position: absolute; top: 14px; inset-inline-start: 14px; width: 24px; height: 24px;
            border-radius: 8px; background: var(--red); color: #fff; display: grid; place-items: center;
            box-shadow: 0 6px 14px -6px rgba(230, 46, 77, .6);
            opacity: 0; transform: scale(.8); transition: all .18s ease;
        }
        #compareModal .products-row .compare-product:hover .cmp-plus,
        #compareModal .products-row .compare-product:focus-within .cmp-plus { opacity: 1; transform: none; }
        @media (hover: none) {
            #compareModal .products-row .compare-product .cmp-plus { opacity: 1; transform: none; }
        }
        #compareModal .products-row .compare-product .product-title {
            margin: 7px 0 0; font-size: 10.5px; font-weight: 800; color: var(--ink);
            line-height: 1.75; text-align: center;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }
        #compareModal .products-row .cmp-empty {
            grid-column: 1 / -1; display: flex; align-items: center; justify-content: center;
            gap: 8px; padding: 18px; background: var(--soft); border-radius: 14px;
            font-size: 12px; font-weight: 700; color: var(--sub);
        }
    </style>
@endpush

{{-- ============================================================
     مودال «افزودن محصول برای مقایسه» — تبدیل به قالب ویترین
     ---------------------------------------------------------------------------
     قالب استاتیک ویترین مودال مقایسه ندارد؛ پوسته با ساختار مودال‌های خودِ
     قالب (.rv-ov > .rv-modal > .rv-head/.rv-body) بازسازی شده و سیم‌کشی
     کامل (باز/بستن + سابمیت ایجکسی) توسط همین پارشیال انجام می‌شود. از فاز ۲۸۷
     دکمه/کاشی صفحهٔ مقایسه با هوک اختصاصی data-vit-open-modal="#compareModal"
     مودال را باز می‌کنند — عمداً نه با data-bs-toggle="modal" — تا شیم بوت‌استرپِ
     مسترلیوت backdrop تیرهٔ سراسری (z-index 9998) روی مودال نسازد (باگ «کاور
     تیره روی مودال» کاربر). اسکریپت پایین با گارد data-vitWired از دو بار بستن
     شنونده‌ها جلوگیری می‌کند.
     ---------------------------------------------------------------------------
     قراردادهای قدیمی عیناً حفظ شده:
       • #compareModal — شناسهٔ مودال (کاشی صفحه با data-vit-open-modal بازش می‌کند)
       • .compare-modal — کلاس ریشهٔ مودال (هدف سلکتور «.compare-modal
         .products-row» در compare.js قدیمی)
       • #compareModalLabel — عنوان (aria-labelledby)
       • data-bs-dismiss="modal" — دکمهٔ بستن (شیم با همین هوک می‌بندد)
       • #compare-products-form — action = front.products.similar-compare
         (POST) + @csrf
       • hidden products[] به‌ازای هر محصول ($products) + hidden current_url
         ($current_url) + input[name=search] (required، placeholder «جستجو...»)
       • .products-row — ظرف نتایج؛ پاسخ AJAX متد similarCompare خودِ همین
         ویو است و شیم محتوای .products-row پاسخ را با innerHTML همین ظرف
         جابه‌جا می‌کند (رفتار compare.js قدیمی: $(data).find('.products-row'))
       • کارت‌ها: .compare-product > a > img + .product-title
       • لینک هر کارت = current_url . '/' . product->id (افزودن به مقایسه)
       • تصویر با src مستقیم (data-src توسط lazyloadxt در مودال مخفی تعویض
         نمی‌شد و تصویر خالی می‌ماند) + فال‌بک no-image-product.svg
       • متغیرها: $products / $similar_products / $current_url
     ============================================================ --}}
<div class="rv-ov compare-modal" id="compareModal" tabindex="-1" style="display:none"
     role="dialog" aria-modal="true" aria-labelledby="compareModalLabel" aria-hidden="true">
    <div class="rv-modal">
        <div class="rv-head">
            <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
            <div class="rv-title" id="compareModalLabel">افزودن محصول برای مقایسه</div>
            <button type="button" class="rv-x" data-bs-dismiss="modal" aria-label="بستن">
                <svg class="ic ic16"><use href="#i-x"/></svg>
            </button>
        </div>
        <div class="rv-body">
            <form id="compare-products-form" action="{{ route('front.products.similar-compare') }}" method="post">
                @csrf
                @foreach ($products as $product)
                    <input type="hidden" name="products[]" value="{{ $product->id }}">
                @endforeach
                <input type="hidden" name="current_url" value="{{ $current_url }}">

                <div class="cmp-search">
                    <input type="text" class="form-control inp" name="search"
                           placeholder="جستجو..." autocomplete="off" required>
                    <button type="submit" class="btn btn-red">
                        <svg class="ic ic16"><use href="#i-search"/></svg> جستجو کن
                    </button>
                </div>
            </form>

            {{-- نتایج — شیمِ اسکریپت پایین innerHTML همین ظرف را با پاسخ
                 AJAX (خودِ این ویو) جابه‌جا می‌کند --}}
            <div class="products-row">
                @if ($similar_products->count())
                    @foreach ($similar_products as $product)
                        <div class="compare-product">
                            <a href="{{ $current_url . '/' . $product->id }}">
                                {{-- فاز ۲۸۷ — نشان + : سیگنال بصری «افزودن به مقایسه»;
                                     روی دستگاه‌های لمسی همیشه نمایان است --}}
                                <span class="cmp-plus" aria-hidden="true"><svg class="ic ic12"><use href="#i-plus"/></svg></span>
                                {{-- تصویر با src مستقیم؛ data-src توسط lazyloadxt
                                     در مودال‌های مخفی هیچ‌وقت تعویض نمی‌شد و تصویر خالی می‌ماند --}}
                                <img loading="lazy" decoding="async" width="320" height="320"
                                     src="{{ $product->image ? vitrin_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                                     alt="{{ $product->title }}">
                                <p class="product-title">{{ $product->title }}</p>
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="cmp-empty"><svg class="ic ic16"><use href="#i-info"/></svg> چیزی برای مقایسه یافت نشد!</div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        /* سیم‌کشی مودال مقایسه — فقط یک بار در صفحه (گارد data-vitWired):
           بازکردن با هوک‌های قدیمی [data-bs-target="#compareModal"]، بستن با
           [data-bs-dismiss="modal"] / کلیک پس‌زمینه / Escape، و سابمیت ایجکسی
           فرم جستجو به front.products.similar-compare (endpoint قدیمی). */
        (function () {
            var modal = document.getElementById('compareModal');
            if (!modal || modal.getAttribute('data-vitWired') === '1') return;
            modal.setAttribute('data-vitWired', '1');

            function csrf() {
                var m = document.querySelector('meta[name="csrf-token"]');
                return m ? m.getAttribute('content') : '';
            }
            function toast(msg) { if (window.vitrinToast) window.vitrinToast(msg); }

            function openModal() {
                modal.style.display = '';               /* .rv-ov قالب: display:grid */
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            /* باز/بستن — فاز ۲۸۷: هوک اختصاصی data-vit-open-modal (کاشی/دکمهٔ صفحهٔ
               مقایسه)؛ عمداً از data-bs-toggle="modal" استفاده نمی‌کنیم تا شیم
               بوت‌استرپِ مسترلیوت backdrop تیرهٔ سراسری (z-index 9998) روی این
               مودال نسازد — همان باگ «کاور تیره روی مودال» کاربر. بستن با
               [data-bs-dismiss="modal"] / کلیک پس‌زمینه / Escape. */
            document.addEventListener('click', function (e) {
                var opener = e.target.closest('[data-vit-open-modal="#compareModal"]');
                if (opener) { e.preventDefault(); openModal(); return; }
                if (e.target.closest('#compareModal [data-bs-dismiss="modal"]')) { e.preventDefault(); closeModal(); return; }
                if (e.target === modal) closeModal();   /* کلیک روی پس‌زمینه */
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.style.display !== 'none') closeModal();
            });

            /* سابمیت ایجکسی فرم — همان رفتار compare.js قدیمی:
               POST کامل فرم (products[]/current_url/search + _token) و
               جایگزینی innerHTML ظرف .products-row با پاسخ سرور
               (پاسخ = خودِ این ویو؛ محتوای .products-row آن استخراج می‌شود). */
            var form = modal.querySelector('#compare-products-form');
            if (!form) return;
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = form.querySelector('[type="submit"]');
                if (btn) btn.disabled = true;
                fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                    body: new FormData(form)
                })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        var row = modal.querySelector('.products-row');
                        var fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('.products-row');
                        if (row && fresh) row.innerHTML = fresh.innerHTML;
                        else toast('خطا در جستجو — دوباره تلاش کنید');
                    })
                    .catch(function () { toast('خطا در ارتباط با سرور'); })
                    .then(function () { if (btn) btn.disabled = false; });
            });
        })();
    </script>
@endpush
