فایل‌های این پوشه دو دسته‌اند:

۱) فایل‌های «عیناً از قالب خام نکسو» (nexsu-html-template/assets) — بایت‌به‌بایت یکسان:
   - css/style.css          → همان style.css قالب خام
   - css/showcase.css       → همان showcase.css قالب خام
   - js/main.template.js    → همان main.js قالب خام (نسخهٔ اصلی، بدون تغییر)
   - js/showcase.js         → همان showcase.js قالب خام
   - img/*                  → همان تصاویر قالب خام

۲) فایل‌های «پورت تطبیق‌یافته برای لاراول / Livewire» — ظاهر و رفتار قالب با حفظ قراردادهای اپ:
   - js/main.js             → بازنویسی هستهٔ UI قالب با پشتیبانی از ناوبری SPA و اتصال مجدد
                              پس از هر به‌روزرسانی Livewire (window.nxReinit) — نسخهٔ اصلی قالب
                              در js/main.template.js موجود است.
   - css/nx-extra.css و extra-*.css → لایه‌های سازگاری و تکمیل صفحه‌های اختصاصی اپ
   - js/nx-*.js             → ماژول‌های اپ (SPA، جست‌وجو، پنل کاربری، ابزارک‌ها و ...)
   - fonts/ و vendor/       → فونت‌ها و کتابخانه‌هایی که قالب خام از CDN می‌خواند؛
                              اینجا به‌صورت محلی سرو می‌شوند.
   - widgets/               → تصاویر پیش‌نمایش ابزارک‌ها در پنل مدیریت

توجه: css/style.css، css/showcase.css، js/showcase.js و img/* باید همیشه با نسخهٔ
قالب خام هم‌گام بمانند؛ js/main.template.js هم کپی دست‌نخوردهٔ main.js قالب خام است.
