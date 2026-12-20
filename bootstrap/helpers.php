<?php

// helper functions

use App\Helpers\ShortcodeHelper;
use App\Models\Admin;
use App\Models\Brand;
use App\Models\Carrier;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Currency;
use App\Models\FieldValue;
use App\Models\Fild;
use App\Models\Gateway;
use App\Models\Option;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\Seller;
use App\Models\SellerInfo;
use App\Models\Slider;
use App\Models\Specification;
use App\Models\SpecificationGroup;
use App\Models\SpecType;
use App\Models\Story;
use App\Models\Tag;
use App\Models\Ticket;
use App\Models\User;
use App\Models\UserOption;
use App\Models\Viewer;
use App\Support\IconRegistry;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Milon\Barcode\DNS1D;
use Spatie\ImageOptimizer\OptimizerChainFactory;

/* add active class to li */

function update_url()
{
    /*dd(env('APP_ENV'));
    if (env('APP_ENV') === 'local') {
        return '';
    }*/

    // سرور بروزرسانی به update.opashop.ir منتقل شد (قبلاً update.weblak.ir روی هاست آلمان).
    // بازگشت به دامنهٔ update.weblak.ir (نیاز محصول — آدرس اصلی جدید API پکیج‌ها).
    $url = 'https://update.weblak.ir/api/v1/check-update?token='.env('SELF_UPDATER_HTTP_PRIVATE_ACCESS_TOKEN', config('self-update.updater_token'));
    $headers_url = @get_headers($url);
    if ($headers_url && strpos($headers_url[0], '200')) {
        /* return $url . '/'; */
        return $url;
    }

    return '';
}
function Admin()
{
    return Auth::guard('adminPanel')->user();
}

function active_class($route_name, $class = 'active')
{
    return Route::is($route_name) || Route::is(app()->getLocale().'.'.$route_name) ? $class : '';
}

function open_class($route_list, $class = 'open')
{
    $text = '';

    foreach ($route_list as $route) {
        if (Route::is($route) || Route::is(app()->getLocale().'.'.$route)) {
            $text = $class;
            break;
        }
    }

    return $text;
}

function option_update($option_name, $option_value)
{
    $option = Option::firstOrNew([
        'option_name' => $option_name,
        'lang' => app()->getLocale(),
    ]);

    $option->option_value = $option_value;
    $option->save();

    Cache::forever('options.'.app()->getLocale().'.'.$option_name, $option_value);

    // write-through به مموی درخواستی تا
    // خواندن بعدی در همین درخواست (رندر مجدد Livewire پس از ذخیره) کهنه نماند.
    if (app()->bound('memo.options')) {
        $nonLanguageOptions = (array) config('general.non_language_options', []);
        $language = in_array($option_name, $nonLanguageOptions) ? 'fa' : app()->getLocale();

        // هم‌سو با شرط «فقدان مقدار» در option(): خالی/تهی ⇒ نشان‌گر null
        $memoValue = (is_null($option_value) || $option_value === false || $option_value == '') ? null : $option_value;
        app('memo.options')->offsetSet($language.'|'.$option_name, $memoValue);
    }
}

/**
 * فاز ۲۵۵ — ثبت زمینهٔ «صفحهٔ فعالِ صفحه‌ساز» برای هم‌پوشانی تنظیمات قالب.
 * ---------------------------------------------------------------------------
 * تم‌ها در کنترلر صفحاتی که ابزارک صفحه‌ساز رندر می‌کنند (صفحهٔ اصلی/مقالات و
 * پیش‌نمایش ویجت‌ساز) این تابع را با شناسهٔ صفحهٔ فعال صدا می‌زنند؛ از آن لحظه
 * تا پایان درخواست، option('کلید') اول تنظیم اختصاصی همان صفحه
 * («wp{id}:کلید») را می‌بیند و اگر نبود مقدار مشترک/سراسری.
 * صفر/null = بدون صفحه (رفتار قدیمی؛ پنل مدیریت هرگز زمینه ثبت نمی‌کند).
 */
function front_widget_page_context(?int $widgetPageId): void
{
    app()->instance('front.option.context', $widgetPageId ?: 0);
}

/**
 * فاز ۲۵۵ — مقدار «مؤثر» یک کلید تنظیمات برای صفحهٔ ابزارک مشخص
 * (تنظیم اختصاصی صفحه → تنظیم مشترک) — بدون تغییر زمینهٔ فعلی درخواست.
 * برای «کپی تنظیمات از صفحهٔ دیگر» در پنل تنظیمات قالب استفاده می‌شود.
 */
function front_page_option(?int $widgetPageId, string $key, string $default_value = '')
{
    if ($widgetPageId) {
        $pageValue = option('wp'.$widgetPageId.':'.$key, null);

        if ($pageValue !== null && $pageValue !== '') {
            return $pageValue;
        }
    }

    return option($key, $default_value);
}

/**
 * فاز ۲۵۵ — پاک‌سازی همهٔ تنظیمات اختصاصی یک صفحهٔ ابزارک.
 * با حذف صفحه در پنل ابزارک‌ها یا دکمهٔ «بازگشت به تنظیمات مشترک» صدا زده می‌شود؛
 * ردیف‌ها حذف و کش هر زبان + مموی همین درخواست باطل می‌شود.
 */
function front_widget_page_options_delete(int $widgetPageId): int
{
    if ($widgetPageId < 1) {
        return 0;
    }

    $like = 'wp'.$widgetPageId.':%';

    $names = Option::query()->where('option_name', 'like', $like)->pluck('option_name');

    if ($names->isEmpty()) {
        return 0;
    }

    Option::query()->where('option_name', 'like', $like)->delete();

    /* ابطال کش هر زبان (کلیدهای گزینه زبان‌محورند) */
    foreach (['fa', 'en'] as $language) {
        $prefix = 'options.'.$language.'.';

        foreach ($names as $name) {
            Cache::forget($prefix.$name);
        }
    }

    /* مموی سطح درخواست هم پاک شود (خواندن بعدی در همین رندر کهنه نماند) */
    if (app()->bound('memo.options')) {
        $memo = app('memo.options');
        $needle = '|wp'.$widgetPageId.':';

        foreach (array_keys($memo->getArrayCopy()) as $memoKey) {
            if (str_contains((string) $memoKey, $needle)) {
                $memo->offsetUnset($memoKey);
            }
        }
    }

    return $names->count();
}

/**
 * ذخیرهٔ گروهی گزینه‌ها — برای فرم‌هایی که ده‌ها گزینه را با هم ذخیره می‌کنند.
 *
 * option_update() به‌ازای هر گزینه یک SELECT + یک UPDATE/INSERT می‌زند؛ فرم‌های
 * تنظیمات پنل (امنیت/بازارچه/چندفروشندگی) با ۲۰ تا ۳۰ گزینه یعنی ۴۰ تا ۶۰ رفت‌وبرگشت
 * به دیتابیس در «هر ذخیره» — روی MySQL هاست اشتراکی یعنی صدها میلی‌ثانیه فقط برای
 * نوشتن، پیش از آنکه رندر و پاسخ هم شروع شود. این نسخه:
 *   ۱. مقادیر فعلی همهٔ گزینه‌ها را با «یک» SELECT می‌خواند؛
 *   ۲. گزینه‌هایی که مقدارشان اصلاً تغییر نکرده را کلاً از نوشتن حذف می‌کند
 *      (ذخیره‌های تکراری بدون تغییر ⇒ صفر کوئری نوشتن)؛
 *   ۳. ردیف‌های واقعاً تغییریافته را داخل «یک» تراکنش ذخیره می‌کند (همان مسیر
 *      Eloquent و همان رخدادها — لاگ فعالیت و ابطال کشِ options دست‌نخورده).
 * کش و مموی درخواستی هم فقط برای گزینه‌های تغییرکرده write-through می‌شوند.
 */
function option_update_many(array $options, ?string $lang = null): void
{
    if ($options === []) {
        return;
    }

    $nonLanguageOptions = (array) config('general.non_language_options', []);
    $lang = $lang ?: app()->getLocale();

    $byLanguage = [];
    foreach ($options as $name => $value) {
        $byLanguage[in_array($name, $nonLanguageOptions) ? 'fa' : $lang][$name] = $value;
    }

    foreach ($byLanguage as $language => $pairs) {
        $existing = Option::where('lang', $language)
            ->whereIn('option_name', array_keys($pairs))
            ->pluck('option_value', 'option_name')
            ->all();

        $dirty = [];
        foreach ($pairs as $name => $value) {
            // مقایسهٔ سست مثل رفتار Eloquent در مقداردهی (int از فرم مقابل رشتهٔ دیتابیس)
            if (! array_key_exists($name, $existing) || $existing[$name] != $value) {
                $dirty[$name] = $value;
            }
        }

        if ($dirty === []) {
            continue;
        }

        DB::transaction(function () use ($language, $existing, $dirty): void {
            foreach ($dirty as $name => $value) {
                if (array_key_exists($name, $existing)) {
                    Option::where('lang', $language)->where('option_name', $name)
                        ->update(['option_value' => $value]);
                } else {
                    Option::create([
                        'lang' => $language,
                        'option_name' => $name,
                        'option_value' => $value,
                    ]);
                }
            }
        });

        foreach ($dirty as $name => $value) {
            Cache::forever('options.'.$language.'.'.$name, $value);

            if (app()->bound('memo.options')) {
                $memoValue = (is_null($value) || $value === false || $value == '') ? null : $value;
                app('memo.options')->offsetSet($language.'|'.$name, $memoValue);
            }
        }
    }
}

function option($option_name, $default_value = '')
{
    /*
     * پیش از نصب، هیچ گزینه‌ای از دیتابیس خوانده نمی‌شود.
     * روی کلون خام (بدون نشان storage/installed و با .envِ خودکارِ ساخته‌شده از
     * .env.example که اعتبارنامه‌ی دیتابیسش خالی است)، هر فراخوانی option()
     * که به دیتابیس برسد (کش گزینه‌ها هم سرد است) با «Access denied» ۵۰۰ می‌دهد؛
     * نمونه‌ی واقعی: SecurityHeaders → SecuritySettings::headersEnabled() →
     * option('security_headers_enabled') روی صفحات /install خودِ نصب‌کننده.
     * چون option() در میدلورها/کامپوزرها/سرویس‌های مختلف صدا زده می‌شود، گارد
     * را در همین نقطه‌ی مرکزی می‌گذاریم تا هر مصرف‌کننده‌ای ایمن باشد؛ مقدار
     * پیش‌فرض آرگومان برمی‌گردد و بعد از نصب رفتار عادی است.
     */
    if (! application_installed()) {
        return $default_value;
    }

    /*
     * فاز ۲۵۵ — هم‌پوشانی «تنظیمات اختصاصی صفحه‌ساز»:
     * تم‌ها پیش از رندر، با front_widget_page_context($id) زمینهٔ «صفحهٔ فعالِ
     * صفحه‌ساز» را ثبت می‌کنند؛ اگر برای همین کلید تنظیمِ اختصاصیِ صفحه
     * («wp{id}:{کلید}») ذخیره شده باشد همان برمی‌گردد، وگرنه مقدار مشترک/سراسری.
     * خود کلیدهای «wp*:» هرگز دوباره هم‌پوشانی نمی‌شوند (گارد) تا حلقه نسازد.
     */
    if (app()->bound('front.option.context') && ! str_starts_with($option_name, 'wp')) {
        $contextId = (int) app('front.option.context');

        if ($contextId > 0) {
            $pageValue = option('wp'.$contextId.':'.$option_name, null);

            if ($pageValue !== null && $pageValue !== '') {
                return $pageValue;
            }
        }
    }

    $non_language_options = config('general.non_language_options');

    if (in_array($option_name, $non_language_options)) {
        $language = 'fa';
    } else {
        $language = app()->getLocale();
    }

    $prefix = 'options.'.$language.'.';

    /*
     * مموی سطح درخواست :
     * پس از بارگذاری گروهی، هر option() یک Cache::get است — با درایور file یعنی
     * I/O دیسک و با درایور database یعنی دو کوئری به جدول cache؛ در حالی‌که
     * لایوت‌ها/کامپوزرهای فروشگاه و پنل در هر رندر ده‌ها بار option() صدا می‌زنند.
     * ممو در «کانتینر» ساکن می‌شود که در php-fpm به‌ازای هر درخواست از نو ساخته
     * می‌شود ⇒ همیشه هم‌گام با کشِ همان درخواست. «نبودِ گزینه» با null نشان‌گذاری
     * می‌شود تا فراخوانی‌های بعدی هم به کش نروند. نوشتن‌ها با write-through در
     * option_update هم‌گام می‌مانند (و حذف مستقیمِ کش در LinkGroups هم ممو را می‌پاکاند).
     */
    if (! app()->bound('memo.options')) {
        app()->instance('memo.options', new \ArrayObject);
    }
    $memo = app('memo.options');
    $memoKey = $language.'|'.$option_name;

    if ($memo->offsetExists($memoKey)) {
        $memoValue = $memo->offsetGet($memoKey);

        return $memoValue === null ? $default_value : $memoValue;
    }

    // بهینه‌سازی کارایی: همه گزینه‌های این زبان با «یک» کوئری بارگذاری و کش
    // می‌شوند (فلگ __loaded__). قبلاً هر option() یک کوئری جدا اجرا می‌کرد
    // و صفحات پنل/فروشگاه ده‌ها کوئری تکراری options داشتند.
    if (! Cache::get($prefix.'__loaded__')) {
        foreach (Option::where('lang', $language)->get() as $opt) {
            Cache::forever($prefix.$opt->option_name, is_null($opt->option_value) ? false : $opt->option_value);
        }
        Cache::forever($prefix.'__loaded__', true);
    }

    $value = Cache::get($prefix.$option_name, '__option_missing__');

    if ($value === '__option_missing__' || is_null($value) || $value === false || $value == '') {
        $memo->offsetSet($memoKey, null);

        return $default_value;
    }

    $memo->offsetSet($memoKey, $value);

    return $value;
}

function user_option_update($option_name, $option_value, $user_id = null)
{
    if (! $user_id) {
        $user_id = auth('adminPanel')->user()->id;
    }

    $option = UserOption::firstOrNew([
        'option_name' => $option_name,
        'admin_id' => $user_id,
    ]);

    $option->option_value = $option_value;
    $option->save();

    // write-through: اگر مموِ سطح درخواست (user_option) ساخته شده باشد،
    // همان‌جا هم به‌روز شود تا خواندنِ بعدی در «همین درخواست» (مثلاً پس از ذخیرهٔ
    // تنظیمات کاربر در یک اکشن Livewire و رندر مجدد) مقدار کهنه نگیرد.
    if (app()->bound('memo.user_options')) {
        app('memo.user_options')->offsetSet($user_id.'|'.$option_name, $option_value);
    }
}

function user_option($option_name, $default_value = '', $user_id = null)
{
    if (! $user_id) {
        if (! auth('adminPanel')->check()) {
            return $default_value;
        }

        $user_id = auth('adminPanel')->user()->id;
    }

    /*
     * مموای سطح درخواست: قبلاً هر فراخوانی user_option یک کوئری جداگانه
     * به user_options می‌زد؛ لایوت‌های پنل قدیمی/پل/فروشنده (global-css + sidebar +
     * master) روی هر بارگذاری صفحه ۴ تا ۶ بار آن را صدا می‌زنند (theme_font ×۲-۳،
     * theme_color، sidebar_collapsed و ...) یعنی ۴-۶ کوئری تکراری به‌ازای هر رندر.
     * ممو در «کانتینر» ساکن می‌شود که در php-fpm به‌ازای هر درخواست از نو ساخته
     * می‌شود ⇒ همیشه دادهٔ تازهٔ همین درخواست (برخلاف static تابعی که بین
     * درخواست‌های همان worker می‌ماند و تغییر تم را با تأخیر نمایش می‌داد).
     */
    if (! app()->bound('memo.user_options')) {
        app()->instance('memo.user_options', new \ArrayObject);
    }
    $memo = app('memo.user_options');

    $key = $user_id.'|'.$option_name;

    if ($memo->offsetExists($key)) {
        $value = $memo->offsetGet($key);

        return ($value === null || $value === '' || $value === false) ? $default_value : $value;
    }

    $option = UserOption::where('option_name', $option_name)->where('admin_id', $user_id)->first();

    $memo->offsetSet($key, $option ? $option->option_value : null);

    return $option ? $option->option_value : $default_value;
}

// add new tags and return tags id
function addTags($tags, $separator = ',')
{
    $tags = explode($separator, $tags);
    $tags_id = [];

    foreach ($tags as $item) {

        if (! $item) {
            continue;
        }

        try {
            $tag = Tag::firstOrCreate([
                'name' => $item,
                'lang' => app()->getLocale(),
            ]);
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }

        if (isset($tag) && $tag) {
            $tags_id[] = $tag->id;
        }
    }

    return $tags_id;
}

function get_cart()
{
    $cart = null;

    if (auth()->check()) {
        $cart = auth()->user()->cart;
    } else {
        $cart_id = Cookie::get('cart_id');

        if ($cart_id) {
            $cart = Cart::whereNull('user_id')->find($cart_id);
        }
    }

    return $cart;
}

/* return true if cart products quantity is ok
 * and return false if cart products quantity is more than product stock
 */
function check_cart_quantity()
{
    $cart = get_cart();

    if (! $cart || ! $cart->products()->count()) {
        return true;
    }

    foreach ($cart->products as $product) {
        $price = $product->prices()->find($product->pivot->price_id);

        // /۸۱ — پیش‌فروش: بدون کنترل موجودی (فقط سقف یک عدد)
        if ($product->isPreOrder()) {
            if ($product->pivot->quantity > 1) {
                return false;
            }

            continue;
        }

        $has_stock = $price->hasStock($product->pivot->quantity);
        if (! $has_stock['status']) {
            return false;
        }
    }

    return true;
}

function check_cart_discount()
{
    $cart = get_cart();

    if (! $cart || ! $cart->products()->count()) {
        return ['status' => true];
    }

    if ($cart->discount) {
        $status = $cart->canUseDiscount();

        return $status;
    }

    return ['status' => true];
}

function check_cart()
{
    return check_cart_quantity() && check_cart_discount()['status'];
}

// get user address
function user_address($key)
{
    if (old($key)) {
        return old($key);
    }

    return auth()->user()->address ? auth()->user()->address->$key : '';
}

function short_content($str, $words = 20, $strip_tags = true)
{
    if ($strip_tags) {
        $str = strip_tags($str);
    }

    return Str::words($str, $words);
}

function spec_type($request)
{
    if (! $request->spec_type || ! $request->specification_group) {
        return null;
    }

    $spec_type = SpecType::firstOrCreate([
        'name' => $request->spec_type,
        'lang' => app()->getLocale(),
    ]);

    $group_ordering = 0;

    foreach ($request->specification_group as $group) {

        if (! isset($group['specifications'])) {
            continue;
        }

        $spec_group = SpecificationGroup::firstOrCreate([
            'name' => $group['name'],
            'lang' => app()->getLocale(),
        ]);

        $specification_ordering = 0;

        foreach ($group['specifications'] as $specification) {
            $spec = Specification::firstOrCreate([
                'name' => $specification['name'],
            ]);

            if (! $spec_type->specifications()->where('specification_id', $spec->id)->where('specification_group_id', $spec_group->id)->first()) {
                $spec_type->specifications()->attach([
                    $spec->id => [
                        'specification_group_id' => $spec_group->id,
                        'group_ordering' => $group_ordering,
                        'specification_ordering' => $specification_ordering++,
                    ],
                ]);
            }
        }

        $group_ordering++;
    }

    return $spec_type->id;
}

function viewers_data($number = 7)
{
    $data = [];

    for ($i = 0; $i < $number; $i++) {
        $date = Carbon::now()->subDays($i);

        if ($date->isToday() && Cache::get('admin.views-count-'.$date->format('Y-m-d')) <= 1) {
            Cache::forget('admin.views-count-'.$date->format('Y-m-d'));
        }

        $views = Cache::rememberForever('admin.views-count-'.$date->format('Y-m-d'), function () use ($date) {
            return Viewer::whereDate('created_at', $date)->count();
        });

        $data[jdate($date)->format('l')] = $views;
    }

    return $data;
}

function ip_data($number = 7)
{
    $data = [];

    for ($i = 0; $i < $number; $i++) {
        $date = Carbon::now()->subDays($i);

        $views = Cache::remember('admin.views-ip-'.$date->format('Y-m-d'), now()->addMinutes(10), function () use ($date) {
            return Viewer::whereDate('created_at', $date)->distinct('ip')->count();
        });

        $data[jdate($date)->format('l')] = $views;
    }

    return $data;
}

function array_to_string($array)
{
    $comma_separated = implode("','", $array);
    $comma_separated = "'".$comma_separated."'";

    return $comma_separated;
}

function get_discount_price($price, $discount, $product = null)
{
    $price = $price - ($price * ($discount / 100));

    return to_round_price($price, $product);
}

function to_round_price($price, $product)
{
    if ($product && $product->currency) {
        $price = $price * $product->currency->amount;
    }

    if ($product) {
        $rounding_amount = $product->rounding_amount;

        if ($rounding_amount == 'default') {
            $rounding_amount = option('default_rounding_amount', 'no');
        }

        $rounding_type = $product->rounding_type;

        if ($rounding_type == 'default') {
            $rounding_type = option('default_rounding_type', 'close');
        }

        switch ($rounding_amount) {
            case '100':
            case '1000':
            case '10000':
            case '100000':
                if ($rounding_type == 'up') {
                    $price = ceil($price / $rounding_amount) * $rounding_amount;
                } elseif ($rounding_type == 'down') {
                    $price = floor($price / $rounding_amount) * $rounding_amount;
                } else {
                    $price = round($price / $rounding_amount) * $rounding_amount;
                }
                break;

        }
    }

    return (float) $price;
}

function category_group($key)
{
    switch ($key) {
        case 'postcat':
            return 'دسته بندی وبلاگ';

        case 'productcat':
            return 'دسته بندی محصول';

    }
}

function convert2english($string)
{
    $newNumbers = range(0, 9);
    // 1. Persian HTML decimal
    $persianDecimal = ['&#1776;', '&#1777;', '&#1778;', '&#1779;', '&#1780;', '&#1781;', '&#1782;', '&#1783;', '&#1784;', '&#1785;'];
    // 2. Arabic HTML decimal
    $arabicDecimal = ['&#1632;', '&#1633;', '&#1634;', '&#1635;', '&#1636;', '&#1637;', '&#1638;', '&#1639;', '&#1640;', '&#1641;'];
    // 3. Arabic Numeric
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    // 4. Persian Numeric
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    $string = str_replace($persianDecimal, $newNumbers, $string);
    $string = str_replace($arabicDecimal, $newNumbers, $string);
    $string = str_replace($arabic, $newNumbers, $string);

    return str_replace($persian, $newNumbers, $string);
}

function carbon($string)
{
    return Carbon::createFromFormat('Y-m-d H:i:s', $string, 'Asia/Tehran')->timestamp;
}

function datatable($request, $query)
{
    $page = 1;

    if ($request->pagination && isset($request->pagination['page'])) {
        $page = $request->pagination['page'];
    }

    $columns = ['*'];
    $pageName = 'page';
    $perPage = 10;

    if ($request->pagination && isset($request->pagination['perpage']) && $request->pagination['perpage'] > 0) {
        $perPage = $request->pagination['perpage'];
    }

    if ($query->paginate($perPage, $columns, $pageName, $page)->lastPage() >= $page) {
        return $query->paginate($perPage, $columns, $pageName, $page);
    } else {
        return $query->paginate($perPage, $columns, $pageName, 1);
    }
}

function cart_min($selected_price)
{
    // پیش‌فروش: حداقل ۱ عدد حتی با موجودی صفر (سقف پیش‌فروش = ۱)
    if ($selected_price->product?->isPreOrder()) {
        return 1;
    }

    if ($selected_price->cart_min !== null) {
        return min($selected_price->cart_min, $selected_price->stock);
    }

    return min($selected_price->stock, 1);
}

function cart_max($selected_price)
{
    // پیش‌فروش: سقف خرید هر کالای پیش‌فروشی ۱ عدد است
    if ($selected_price->product?->isPreOrder()) {
        return 1;
    }

    if ($selected_price->cart_max !== null) {
        return min($selected_price->cart_max, $selected_price->stock);
    }

    return $selected_price->stock;
}

function remove_id_from_url($id)
{
    $segments = request()->segments();

    if (($key = array_search($id, $segments)) !== false) {
        unset($segments[$key]);
    }

    return url(implode('/', $segments));
}

function get_separated_values($array, $separator)
{
    if (! $separator) {
        return $array;
    }

    $result = [];

    foreach ($array as $item) {
        foreach (explode($separator, $item) as $val) {
            $result[] = trim($val);
        }
    }

    return array_unique($result);
}

function get_option_property($obj, $property)
{
    $obj = json_decode($obj);

    if (! is_object($obj)) {
        return null;
    }

    if (property_exists($obj, $property)) {
        return $obj->$property;
    }

    return null;
}

function application_installed()
{
    /*
     * فاز ۲۵۳ — نشانِ نصب دیگر «فقطِ فایل» نیست؛ وضعیت واقعی دیتابیس هم سنجیده می‌شود.
     *
     * باگ واقعی کاربر: برای نصب مجدد، دیتابیس را پاک کرد ولی فایل
     * storage/installed از نصب قبلی سر جایش ماند → نشانِ «چسبیده»:
     *   - گاردِ pre-boot فکر می‌کرد نصب شده و ریدایرکت نمی‌کرد؛
     *   - پرووایدرها (Theme/Configs/Permissions) روی جدول‌های ناموجود کوئری
     *     می‌زدند و «هر» درخواست (حتی خودِ /install) ۵۰۰ می‌داد؛
     *   - canInstall هم به‌خاطر همان نشان ۴۰۴ می‌داد → کاربر در ۴۰۴/۵۰۰ گیر کرد.
     *
     * قاعدهٔ جدید: نشان نبود → قطعاً نصب نیست (بدون هیچ کوئری). نشان بود → یک
     * بار در هر درخواست presence جدول migrations بررسی می‌شود:
     *   هست → نصب واقعی است (رفتار قبلی)؛
     *   نیست (دیتابیس پاک‌شده) یا اتصال ناموفق → «نصب‌نشده» در نظر گرفته می‌شود
     *   تا همهٔ گاردهای پرووایدر/میدلور به حالت نصب بروند و نصب‌کننده باز شود
     *   (InstallGate هم نشان‌های قدیمی را پاک می‌کند و مایگریشن‌ها از نو اجرا می‌شوند).
     *
     * هزینه روی سایتِ سالم: یک کوئری سبک information_schema در هر درخواست
     * (کش‌شده در container برای همان درخواست) — در برابر خودترمیمیِ این سناریو
     * قابل‌چشم‌پوشی است. نتیجه در هر درخواست یک‌بار محاسبه می‌شود (استاتیکِ PHP
     * بین درخواست‌های FPM دوام دارد؛ container نیست).
     */
    if (app()->bound('install.probe')) {
        return app('install.probe');
    }

    if (! file_exists(storage_path('installed'))) {
        app()->instance('install.probe', false);

        return false;
    }

    try {
        $installed = \Illuminate\Support\Facades\Schema::hasTable('migrations');
    } catch (\Throwable $e) {
        // اتصال دیتابیس ناموفق/اعتبارنامه غلط → حالت نصب تا کاربر در ویزارد اصلاح کند
        $installed = false;
    }

    app()->instance('install.probe', $installed);

    return $installed;
}

/*
 * امنیتی: اعتبارسنجی نام قالب/ماژول — جلوگیری از path-traversal
 * (LFI در customConfig، symlink attack، حذف دایرکتوری‌های دلخواه و ...)
 * نام معتبر: فقط حروف لاتین، عدد، خط تیره و زیرخط.
 */
function is_safe_extension_name(string $name): bool
{
    return preg_match('/^[A-Za-z0-9_-]{1,100}$/', $name) === 1;
}

/*
 * امنیتی (XSS): پاک‌سازی HTML غنیِ ورودی کاربر (توضیحات محصول/مقاله/صفحه و ...)
 * قبل از ذخیره‌سازی. HTML مجاز (تگ‌های فرمت‌بندی CKEditor) نگه داشته می‌شود و
 * بردارهای اجرای اسکریپت حذف می‌شوند: <script>، event handlers،
 * javascript:/vbscript:/data: URLs، <iframe> خارج از لیست مجاز، <object/embed/form> ...
 */
function sanitize_rich_text(?string $html): ?string
{
    if ($html === null || trim($html) === '') {
        return $html;
    }

    // ۱) حذف کامل بلوک‌های خطرناک همراه با محتوایشان
    $html = preg_replace('/<script\b[^>]*>.*?<\/script\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<style\b[^>]*>.*?<\/style\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<object\b[^>]*>.*?<\/object\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<embed\b[^>]*>.*?(<\/embed\s*>)?/is', '', $html) ?? $html;
    $html = preg_replace('/<form\b[^>]*>.*?<\/form\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<meta\b[^>]*>/is', '', $html) ?? $html;
    $html = preg_replace('/<link\b[^>]*>/is', '', $html) ?? $html;
    $html = preg_replace('/<base\b[^>]*>/is', '', $html) ?? $html;
    $html = preg_replace('/<applet\b[^>]*>.*?(<\/applet\s*>)?/is', '', $html) ?? $html;
    $html = preg_replace('/<iframe(?![^>]*(youtube|youtube-nocookie|aparat|vimeo)\.com)[^>]*>.*?(<\/iframe\s*>)?/is', '', $html) ?? $html;

    // ۲) حذف ویژگی‌های رویداد (on*) در همه‌ی تگ‌ها
    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $html) ?? $html;

    // ۳) خنثی‌سازی URL های خطرناک در href/src/action
    $html = preg_replace(
        '/(\s(?:href|src|action|xlink:href)\s*=\s*)("\s*(?:javascript|vbscript|data:text\/html)[^"]*"|\'\s*(?:javascript|vbscript|data:text\/html)[^\']*\'|(?:javascript|vbscript|data:text\/html)[^\s>]*)/is',
        '$1"#"',
        $html
    ) ?? $html;

    // ۴) حذف استایل‌های حاوی expression/javascript
    $html = preg_replace('/style\s*=\s*("[^"]*(?:javascript:|expression\()[^"]*"|\'[^\']*(?:javascript:|expression\()[^\']*\')/is', '', $html) ?? $html;

    return $html;
}

/*
 * برش «آگاه به HTML» برای متن‌های سنگین مودال (فاز ۲۹۵ + رفع مودال بهم‌ریختهٔ بازار)
 *
 * slimDetailForSnapshot برای سبک‌ماندن اسنپ‌شات لایووایر توضیحات را با Str::limit
 * برش می‌خورد؛ ولی Str::limit رشته را «وسط تگ» می‌بُرد و HTML ناتمام (مثل
 * <div class="row"> بسته‌نشده یا <style> بدون بستن) تحویل مرورگر می‌داد. تگِ بازِ
 * بقیه‌ی مودال (وضعیت نصب، لاگ‌ها و حتی فوتر) را قورت می‌داد و چیدمان مودال
 * کاملاً به‌هم می‌ریخت. این هلپر:
 *   ۱. برش را به قبل از تگِ نیمه‌باز (و انتیتی ناقص و کامنتِ ناقص) عقب می‌برد؛
 *   ۲. تگ‌های بازمانده را با پارسر پشته‌ای به‌ترتیب معکوس می‌بندد تا HTML خروجی
 *      همیشه متعادل باشد و چیدمان مودال هرگز خراب نشود.
 */
function truncate_package_html(?string $html, int $limit = 12000, string $end = '…'): ?string
{
    if ($html === null || $html === '' || mb_strlen($html) <= $limit) {
        return $html;
    }

    /*
     * فاز ۲۹۶ اصلاحیه — بودجهٔ نویسه‌ایِ تگ‌های بستن (قرارداد تست CI):
     * خروجیِ نهایی = cut + «…» + تگ‌های بستن باید حداکثر limit + طولِ end
     * نویسه باشد (سقف مودال: ۱۲۰۰۱)؛ وگرنه snapshot همان‌قدر باد می‌کند
     * (رفعِ «۱۲۰۰۵ ≤ ۱۲۰۰۱ نیست» در detail_modal_data_is_capped_for_snapshot).
     * طولِ تگ‌های بستن فقط بعد از پارس معلوم می‌شود ⇒ برش با بودجهٔ واقعی
     * (limit − طولِ بستن‌ها) در حلقهٔ کوتاه همگرا می‌شود؛ تعادل HTML حفظ می‌شود.
     */
    $closeLen = 0;
    $cut = '';
    $close = '';

    for ($tries = 0; $tries < 24; $tries++) {
        $cut = mb_substr($html, 0, max(0, $limit - $closeLen));

        // کامنت ناتمام (<!-- بدون -->) → برگشت به قبل از شروع کامنت
        $cm = mb_strrpos($cut, '<!--');
        if ($cm !== false && mb_strpos($cut, '-->', $cm + 4) === false) {
            $cut = mb_substr($cut, 0, $cm);
        }

        // تگ نیمه‌باز (آخرین '<' بعد از آخرین '>') → برگشت به قبل از '<'
        $lt = mb_strrpos($cut, '<');
        if ($lt !== false) {
            $gt = mb_strrpos($cut, '>');
            if ($gt === false || $gt < $lt) {
                $cut = mb_substr($cut, 0, $lt);
            }
        }

        // انتیتی ناقص پایانی (مثل &amp بدون ;) → حذف تا متن به‌هم نچسبد
        if (preg_match('/&[a-zA-Z][a-zA-Z0-9]*$|&#\d*$|&#x[0-9a-fA-F]*$/u', $cut)) {
            $cut = preg_replace('/&[a-zA-Z][a-zA-Z0-9]*$|&#\d*$|&#x[0-9a-fA-F]*$/u', '', $cut) ?? $cut;
        }

        // پارسر پشته‌ای: فقط تگ‌های کاملِ داخل $cut دیده می‌شوند
        $voidTags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];
        $stack = [];
        $len = mb_strlen($cut);
        $i = 0;

        while ($i < $len) {
            if (mb_substr($cut, $i, 1) !== '<') {
                $i++;
                continue;
            }

            // کامنت (در این نقطه همیشه کامل است)
            if (mb_substr($cut, $i, 4) === '<!--') {
                $endPos = mb_strpos($cut, '-->', $i + 4);
                $i = ($endPos === false) ? $len : $endPos + 3;
                continue;
            }

            $next = mb_substr($cut, $i + 1, 1);
            if ($next === '' || !preg_match('/[a-zA-Z\/!?]/', $next)) {
                $i++;
                continue;
            }

            // اسکن تا '>' واقعی — با احترام به کوتیشن داخل اتریبیوت‌ها (مثل title="a > b")
            $j = $i + 1;
            $quote = null;
            while ($j < $len) {
                $c = mb_substr($cut, $j, 1);
                if ($quote !== null) {
                    if ($c === $quote) {
                        $quote = null;
                    }
                } elseif ($c === '"' || $c === "'") {
                    $quote = $c;
                } elseif ($c === '>') {
                    break;
                }
                $j++;
            }

            if ($j >= $len) {
                break; // تگ کامل نشده (باید قبلاً هندل شده باشد) — جلوتر نمی‌رویم
            }

            $tagText = mb_substr($cut, $i + 1, $j - $i - 1);
            $i = $j + 1;

            if ($tagText === '' || $tagText[0] === '!' || $tagText[0] === '?') {
                continue; // DOCTYPE / processing instruction
            }

            $isClose = $tagText[0] === '/';
            $nameSrc = $isClose ? mb_substr($tagText, 1) : $tagText;

            if (!preg_match('/^[a-zA-Z][a-zA-Z0-9:_-]*/u', $nameSrc, $nm)) {
                continue;
            }
            $name = strtolower($nm[0]);

            if (in_array($name, $voidTags, true)) {
                continue; // تگ‌های بدون بستن
            }

            if ($isClose) {
                // بستن: نزدیک‌ترین بازِ هم‌نام را پیدا و همهٔ تگ‌های ناسازگارِ زیرش را کنار بگذار
                for ($k = count($stack) - 1; $k >= 0; $k--) {
                    if ($stack[$k] === $name) {
                        array_splice($stack, $k);
                        break;
                    }
                }
            } else {
                // self-closing (<div/>) چیزی روی پشته نمی‌گذارد
                if (str_ends_with(rtrim($tagText), '/')) {
                    continue;
                }
                $stack[] = $name;
            }
        }

        // بستن تگ‌های بازمانده به‌ترتیب معکوس (شامل <style> نیمه‌تمام تا بقیهٔ مودال قورت داده نشود)
        $close = '';
        foreach (array_reverse($stack) as $name) {
            $close .= '</'.$name.'>';
        }
        $closeLen = mb_strlen($close);

        // بودجهٔ کامل رعایت شد (cut + تگ‌های بستن ≤ limit) — «…» روی بودجهٔ +۱ می‌نشیند
        if (mb_strlen($cut) + $closeLen <= $limit) {
            break;
        }
    }

    return $cut.$end.$close;
}

/*
 * پاک‌سازی HTML توضیحات پکیج‌ها (بازار — مثل پنل قدیمی)
 *
 * توضیحات بلندِ API پکیج‌ها «صفحه‌ی معرفی» کامل است (hero، گالری، جدول ویژگی‌ها
 * و…) و استایل‌های خودش را داخل تگ <style> همان HTML می‌آورد — پنل قدیمی همان را
 * خام تزریق می‌کرد و ظاهر مودال دقیقاً همین بود. sanitize_rich_text تگ <style> را
 * «با محتوا» حذف می‌کند و باعث می‌شد توضیحات پکیج در پنل جدید لخت و به‌هم‌ریخته
 * دیده شود. این نسخه تگ <style> را نگه می‌دارد (اسکوپ CSS API پکیج، امن است) ولی
 * بقیه‌ی بردارها (script، on*، javascript: URLs، فرم/آی‌فریم ناامن) مثل قبل حذف می‌شوند.
 */
function sanitize_package_html(?string $html): ?string
{
    if ($html === null || trim($html) === '') {
        return $html;
    }

    $html = preg_replace('/<script\b[^>]*>.*?<\/script\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<object\b[^>]*>.*?<\/object\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<embed\b[^>]*>.*?(<\/embed\s*>)?/is', '', $html) ?? $html;
    $html = preg_replace('/<form\b[^>]*>.*?<\/form\s*>/is', '', $html) ?? $html;
    $html = preg_replace('/<meta\b[^>]*>/is', '', $html) ?? $html;
    $html = preg_replace('/<link\b[^>]*>/is', '', $html) ?? $html;
    $html = preg_replace('/<base\b[^>]*>/is', '', $html) ?? $html;
    $html = preg_replace('/<applet\b[^>]*>.*?(<\/applet\s*>)?/is', '', $html) ?? $html;
    $html = preg_replace('/<iframe(?![^>]*(youtube|youtube-nocookie|aparat|vimeo)\.com)[^>]*>.*?(<\/iframe\s*>)?/is', '', $html) ?? $html;

    $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $html) ?? $html;

    $html = preg_replace(
        '/(\s(?:href|src|action|xlink:href)\s*=\s*)("\s*(?:javascript|vbscript|data:text\/html)[^"]*"|\'\s*(?:javascript|vbscript|data:text\/html)[^\']*\'|(?:javascript|vbscript|data:text\/html)[^\s>]*)/is',
        '$1"#"',
        $html
    ) ?? $html;

    $html = preg_replace('/style\s*=\s*("[^"]*(?:javascript:|expression\()[^"]*"|\'[^\']*(?:javascript:|expression\()[^\']*\')/is', '', $html) ?? $html;

    return $html;
}

function change_env($key, $value, bool $cacheConfig = true)
{
    /*
     * امنیتی (env-injection): مقدار نباید شامل کاراکترهای خط جدید یا نویسه‌های
     * کنترلی باشد وگرنه یک مهاجم می‌تواند کلیدهای دلخواه .env (مثل APP_KEY یا
     * DB_PASSWORD) را تزریق کند. کلید هم فقط [A-Z0-9_] مجاز است.
     */
    $key = strtoupper(trim((string) $key));
    $value = str_replace(["\r", "\n", "\0"], '', (string) $value);
    $value = trim($value);

    if (! preg_match('/^[A-Z][A-Z0-9_]*$/', $key) || $value === '') {
        return false;
    }

    // اگر مقدار فاصله/کاراکتر خاص دارد، داخل کوتیشن قرار می‌گیرد
    if (preg_match('/[\s"\'#\\\\]/', $value) && ! preg_match('/^".*"$/', $value)) {
        $value = '"'.str_replace('"', '\\"', $value).'"';
    }

    /*
     * بازنویسی «خط‌به‌خط» به‌جای split روی همه‌ی فاصله‌ها
     *
     * قبلاً preg_split('/\s+/') کل فایل را تکه‌تکه می‌کرد؛ در نتیجه کامنت‌های
     * چندکلمه‌ای .env (مثل «# Security flags (Phase 15)») به خط‌های بی‌معنی
     * می‌شکستند و بعد از ثبت‌نام مدیر، پارسر dotenv با خطای
     * «Failed to parse dotenv file. Encountered an invalid name»
     * کل برنامه را ۵۰۰ می‌کرد. حالا فقط خط‌های KEY=VALUE بازنویسی می‌شوند
     * و کامنت‌ها/خط‌های خالی دست‌نخورده باقی می‌مانند.
     */
    $envPath = base_path().'/.env';

    if (! file_exists($envPath)) {
        return false;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    $key_exists = false;

    foreach ($lines as $env_key => $line) {
        $trimmed = ltrim($line);

        // حفظ کامنت‌ها و خط‌های خالی
        if ($trimmed === '' || $trimmed[0] === '#' || $trimmed[0] === ';') {
            continue;
        }

        $entry = explode('=', $line, 2);

        if (trim((string) $entry[0]) === $key) {
            /*
             * مقدار از قبل درست است؟ هیچ کاری نکن.
             * بازنویسیِ بی‌دلیل .env در هر ذخیره (حتی وقتی هیچ مقداری عوض نشده)
             * در artisan serve باعث «Environment modified. Restarting server...» و
             * کشته‌شدن همان درخواست می‌شد (ذخیره‌ی تنظیمات دیگر: envها نوشته می‌شدند
             * ولی optionها هرگز!). در php-fpm هم فقط نوشتنِ بیهوده روی دیسک +
             * config:cache اضافی بود. حالا فقط تغییر واقعی فایل را می‌نویسد.
             */
            $existing = trim((string) ($entry[1] ?? ''));
            if (strlen($existing) >= 2
                && ((str_starts_with($existing, '"') && str_ends_with($existing, '"'))
                    || (str_starts_with($existing, "'") && str_ends_with($existing, "'")))) {
                $existing = substr($existing, 1, -1);
            }
            if ($existing === $value) {
                return true;
            }

            $lines[$env_key] = $key.'='.$value;
            $key_exists = true;
            break;
        }
    }

    if (! $key_exists) {
        $lines[] = $key.'='.$value;
    }

    // And overwrite the .env with the new data
    file_put_contents($envPath, implode("\n", $lines)."\n");

    // کش کانفیگ اختیاری است: در جریان درخواستِ فعال، config:cache
    // یک نمونه‌ی دوم Application را بوت می‌کند و Facadeها را جابه‌جا می‌کند
    // که برای ادامه‌ی همان درخواست (مثل افکت ریدایرکت Livewire) خطرناک است.
    if ($cacheConfig) {
        Artisan::call('config:cache');
    }

    return true;
}

/**
 * بازسازی کش کانفیگ «بعد از ارسال پاسخ»، نه وسط چرخهٔ درخواست
 *
 * ریشهٔ ارور پروداکشن «Undefined variable $start» (Livewire HandleComponents.php:584):
 * ConfigCacheCommand::getFreshConfiguration() یک نمونه‌ی دوم Application را کامل بوت
 * می‌کند (ConsoleKernel bootstrap ⇒ RegisterFacades روی اپ دوم ست می‌شود). به‌محض
 * بازگشتِ Artisan::call('config:cache')، Facadeهای همان درخواست فعال به اپِ دوم — که
 * .env «تازه» را خوانده — جابه‌جا می‌شوند. نتیجه: اگر در همان فراخوانی APP_DEBUG در
 * env نوشته شده باشد، خروجی config('app.debug') بین دو بررسی متوالی لایووایر
 * (خط ۵۸۲ قبل از متد و خط ۵۸۴ بعد از آن) برعکس می‌شود؛ در مسیرِ خاموش→روشن،
 * $start فقط در شاخهٔ اول تعریف می‌شود و ارزیابیِ آرگومان trigger() در شاخهٔ دوم
 * ErrorException می‌دهد ⇒ پاسخ ۵۰۰ ⇒ توست هم هرگز به مرورگر نمی‌رسد.
 *
 * راه‌حل: نوشتن envها داخل متد با change_env(..., false) و سپس صدور فرمان بازسازی
 * از طریق همین هلپر — کلیدهای آن با app()->terminating() بعد از send() شدن پاسخ
 * (kernel->terminate) اجرا می‌شوند؛ در آن نقطه جابه‌جایی Facade بی‌ضرر است.
 *
 * قانون بازسازی : production ⇒ config:cache (سرعت)؛ سایر محیط‌ها
 * ⇒ config:clear تا تغییرها فوراً در dev دیده شود. اگر $appEnv صریح داده نشود، از
 * config('app.env') همان لحظه خوانده می‌شود.
 *
 * این هلپر فقط در جریان HTTP/Livewire استفاده شود (پس از آن پاسخ ارسال می‌شود).
 * در مسیرهای کنسولی/نصاب که پاسخی ارسال نمی‌شود، بازسازی را صریح و همگام انجام دهید.
 */
function defer_config_rebuild(?string $appEnv = null): void
{
    $appEnv ??= (string) config('app.env');
    $command = $appEnv === 'production' ? 'config:cache' : 'config:clear';

    app()->terminating(function () use ($command) {
        try {
            Artisan::call($command);
        } catch (\Throwable $e) {
            report($e);
        }
    });
}

/**
 * hasColumn با کش استاتیکِ سطح پروسه
 *
 * Schema::hasColumn روی MySQL هر بار به information_schema کوئری می‌زند (رفت‌وبرگشت
 * کامل به دیتابیس). اسکوپ‌های مرتب‌سازی لیست‌های پنل (Order/User/Admin/City/Province/
 * Transaction و ترِیت‌های Seller/Product) در «هر بارگذاری صفحهٔ لیست با پارامتر sort»
 * این چک را اجرا می‌کردند ⇒ یک کوئری اسکیما به‌ازای هر بارگذاری.
 *
 * نتیجه در هر پروسه کش می‌شود؛ php-fpm بین درخواست‌ها همان پراسس worker را نگه
 * می‌دارد ⇒ در عمل کش حتی بین درخواست‌ها هم گرم می‌ماند.
 *
 * فقط برای چک‌های «ساختارِ پایدار» اسکیما استفاده شود (وجود ستونی که با
 * مایگریشنِ استاندارد ساخته می‌شود). تغییر اسکیما در میانهٔ یک پراسس فقط در
 * تست‌های خاص رخ می‌دهد و چون اسکیمای یک اجرای تست ثابت است، ماندنِ نتیجه در
 * کش بی‌خطر است.
 */
function schema_has_column(string $table, string $column): bool
{
    static $cache = [];

    $key = $table.'.'.$column;

    if (! array_key_exists($key, $cache)) {
        $cache[$key] = \Illuminate\Support\Facades\Schema::hasColumn($table, $column);
    }

    return $cache[$key];
}

function get_current_theme()
{
    $current_theme = config('general.current_theme');

    if (file_exists(base_path().'/themes/'.$current_theme)) {
        $theme = [];
        $theme['name'] = $current_theme;
        $theme['service_provider'] = "Themes\\$current_theme\src\ThemeServiceProvider";

        return $theme;
    }

    return null;
}

function current_theme_name()
{
    return config('front.theme_name');
}

if (! function_exists('theme_display_name')) {
    /**
     * فاز ۴ — نام نمایشی فارسی قالب فعال برای پنل ادمین.
     * از کلید demo.name کانفیگ قالب خوانده می‌شود (مثل کارت قالب‌های پنل)
     * و اگر قالب تعریفش نکرده باشد، به شناسهٔ قالب (theme_name) فالبک می‌کند.
     */
    function theme_display_name(): string
    {
        $demoName = config('front.demo.name');

        return (is_string($demoName) && trim($demoName) !== '')
            ? trim($demoName)
            : (string) config('front.theme_name');
    }
}

function customConfig($path)
{
    if (file_exists($path)) {
        $config = include $path;

        return $config;
    }
}

function str_random($length)
{
    return Str::random($length);
}

function get_svg_contents($path, $default = '')
{
    if (file_exists(public_path($path))) {

        $file_parts = pathinfo($path);

        if ($file_parts['extension'] == 'svg') {
            return file_get_contents(public_path($path));
        }
    }

    return $default;
}

function to_sql($query)
{
    return vsprintf(str_replace(['?'], ['\'%s\''], $query->toSql()), $query->getBindings());
}

function store_user_cart(User $user)
{
    $cart_id = Cookie::get('cart_id');

    if ($cart_id) {
        $cart = Cart::find($cart_id);

        if ($cart && $cart->user_id == null) {

            $user_cart = Cart::where('user_id', $user->id)->first();

            if (! $user_cart) {
                $cart->update([
                    'user_id' => $user->id,
                ]);
            } else {
                foreach ($cart->products as $product) {
                    $query = DB::table('cart_product')->where('cart_id', $user_cart->id)->where('product_id', $product->id)->where('price_id', $product->pivot->price_id);
                    $user_cart_product = $query->first();

                    if (! $user_cart_product) {

                        DB::table('cart_product')->insert([
                            'cart_id' => $user_cart->id,
                            'product_id' => $product->id,
                            'quantity' => $product->pivot->quantity,
                            'price_id' => $product->pivot->price_id,
                        ]);
                    } else {

                        $query->update([
                            'quantity' => $product->pivot->quantity,
                        ]);
                    }
                }

                $cart->delete();
            }

            Cookie::queue(Cookie::forget('cart_id'));
        }
    }
}

function ellips_text($str, $char)
{
    $out = mb_strlen($str, 'utf-8') > $char ? mb_substr($str, 0, $char, 'utf-8').'...' : $str;

    return $out;
}

function gateway_key($driver_name)
{
    if ($driver_name == 'behpardakht') {
        return 'mellat';
    }

    return $driver_name;
}
function get_gateway_configs($gateway)
{
    $gateway = Gateway::where('key', $gateway)->first();
    $configs = [];

    switch ($gateway->key) {
        case 'zarinpal':
            $configs['merchantId'] = $gateway->config('merchantId');
            break;

        case 'toman':
            $user = auth()->user();
            $order = $user->orders->last();
            $items = [];
            foreach ($order->items as $product) {

                $data = [
                    'name' => $product->title,
                    'price' => $product->price. 0,
                    'quantity' => $product->quantity,
                ];
                array_push($items, $data);
                $data = null;
            }

            if ($order->shipping_cost > 0) {
                $shipping = [
                    'name' => $order->carrier->title,
                    'price' => $order->shipping_cost. 0,
                    'quantity' => 1,
                ];
                array_push($items, $shipping);
            }

            $data = [
                'res_number' => $order->id,
                'return_to' => route('front.orders.verify', ['gateway' => 'toman']),
                'items' => $items,
            ];

            $configs['shop_slug'] = $gateway->config('shop_slug');
            $configs['auth_code'] = $gateway->config('auth_code');
            $configs['data'] = $data;
            break;

        case 'payping':
            $configs['merchantId'] = $gateway->config('merchantId');
            break;

        case 'irankish':
            $configs['terminalId'] = $gateway->config('terminalId');
            $configs['password'] = $gateway->config('password');
            $configs['acceptorId'] = $gateway->config('acceptorId');
            $configs['pubKey'] = $gateway->config('pubKey');
            break;

        case 'idpay':
            $configs['merchantId'] = $gateway->config('merchantId');
            break;

        case 'saman':
            $configs['merchantId'] = $gateway->config('merchantId');
            break;

        case 'sep':
            // سپ (سمان الکترونیک): درایور shetabit فقط terminalId + callbackUrl می‌خواهد
            // (callbackUrl در جریان خرید با ->callbackUrl(route(...)) بازنویسی می‌شود)
            $configs['terminalId'] = $gateway->config('terminalId');
            // سوییچ ارسال شماره موبایل خریدار (CellNumber مستند سپ) — پیش‌فرض روشن؛
            // درایور سپ فقط وقتی شماره معتبر باشد پارامتر را می‌فرستد (الزام شخصی‌سازی: هر امکان از تنظیمات)
            $configs['sendCellNumber'] = $gateway->config('sendCellNumber') ?? '1';
            // واحد مبلغ: سپ «ریال» می‌خواهد (مستند ۳.۶: Amount به ریال، عدد صحیح).
            // سوییچ پنل: قیمت‌های فروشگاه تومانی (پیش‌فرض) → درایور ×۱۰ می‌کند؛ ریالی → بدون تبدیل
            $configs['currency'] = ($gateway->config('amountIsToman') ?? '1') === '1' ? 'T' : 'R';
            break;

        case 'behpardakht':
            $configs['terminalId'] = $gateway->config('terminalId');
            $configs['username'] = $gateway->config('username');
            $configs['password'] = $gateway->config('password');
            break;

        case 'payir':
            $configs['merchantId'] = $gateway->config('merchantId');
            break;

        case 'sepehr':
            $configs['terminalId'] = $gateway->config('terminalId');
            break;

        case 'sadad':
            $configs['key'] = $gateway->config('key');
            $configs['merchantId'] = $gateway->config('merchantId');
            $configs['terminalId'] = $gateway->config('terminalId');
            break;

        case 'zibal':
            $configs['merchantId'] = $gateway->config('merchantId');
            break;

    }

    return $configs;
}

/**
 * پروکسی شاپرک: اگر سرور میزبان خارج از ایران باشد، شاپرک (sadad.shaparak.ir و
 * بقیهٔ IPGWها) به درخواست‌ها پاسخ نمی‌دهد و درایورها با cURL 28 (timeout) می‌میرند.
 * درایورهای بانکی (فعلاً سداد) قبل از اتصال این مقدار را به‌عنوان proxy گووزل می‌گذارند.
 * مقدار از گزینهٔ payment_shaparak_proxy خوانده می‌شود (مثل http://user:pass@host:port)؛
 * خالی/تنظیم‌نشده = بدون پروکسی. option() خودش گارد پیش‌ازنصب دارد.
 */
function shaparak_proxy(): ?string
{
    try {
        $proxy = trim((string) option('payment_shaparak_proxy', ''));
    } catch (Throwable $e) {
        // DB در دسترس نیست (یا نصب ناتمام است) — بدون پروکسی ادامه بده تا جریان پرداخت نخوابد
        return null;
    }

    return $proxy !== '' ? $proxy : null;
}

// function get_gateway_configs($gateway)
// {
//     $gateway = Gateway::where('key', $gateway)->first();
//     $configs = [];

//     switch ($gateway->key) {
//         case "zarinpal": {
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 break;
//             }
//         case "payping": {
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 break;
//             }
//         case "idpay": {
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 break;
//             }
//         case "saman": {
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 break;
//             }
//         case "behpardakht": {
//                 $configs['terminalId'] = $gateway->config('terminalId');
//                 $configs['username']   = $gateway->config('username');
//                 $configs['password']   = $gateway->config('password');
//                 break;
//             }
//         case "payir": {
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 break;
//             }
//         case "sepehr": {
//                 $configs['terminalId'] = $gateway->config('terminalId');
//                 break;
//             }
//         case "sadad": {
//                 $configs['key']        = $gateway->config('key');
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 $configs['terminalId'] = $gateway->config('terminalId');
//                 break;
//             }
//         case "zibal": {
//                 $configs['merchantId'] = $gateway->config('merchantId');
//                 break;
//             }
//     }

//     return $configs;
// }

function sluggable_helper_function($string, $separator = '-')
{
    $_transliteration = [
        '/ö|œ/' => 'e',
        '/ü/' => 'e',
        '/Ä/' => 'e',
        '/Ü/' => 'e',
        '/Ö/' => 'e',
        '/À|Á|Â|Ã|Å|Ǻ|Ā|Ă|Ą|Ǎ/' => '',
        '/à|á|â|ã|å|ǻ|ā|ă|ą|ǎ|ª/' => '',
        '/Ç|Ć|Ĉ|Ċ|Č/' => '',
        '/ç|ć|ĉ|ċ|č/' => '',
        '/Ð|Ď|Đ/' => '',
        '/ð|ď|đ/' => '',
        '/È|É|Ê|Ë|Ē|Ĕ|Ė|Ę|Ě/' => '',
        '/è|é|ê|ë|ē|ĕ|ė|ę|ě/' => '',
        '/Ĝ|Ğ|Ġ|Ģ/' => '',
        '/ĝ|ğ|ġ|ģ/' => '',
        '/Ĥ|Ħ/' => '',
        '/ĥ|ħ/' => '',
        '/Ì|Í|Î|Ï|Ĩ|Ī| Ĭ|Ǐ|Į|İ/' => '',
        '/ì|í|î|ï|ĩ|ī|ĭ|ǐ|į|ı/' => '',
        '/Ĵ/' => '',
        '/ĵ/' => '',
        '/Ķ/' => '',
        '/ķ/' => '',
        '/Ĺ|Ļ|Ľ|Ŀ|Ł/' => '',
        '/ĺ|ļ|ľ|ŀ|ł/' => '',
        '/Ñ|Ń|Ņ|Ň/' => '',
        '/ñ|ń|ņ|ň|ŉ/' => '',
        '/Ò|Ó|Ô|Õ|Ō|Ŏ|Ǒ|Ő|Ơ|Ø|Ǿ/' => '',
        '/ò|ó|ô|õ|ō|ŏ|ǒ|ő|ơ|ø|ǿ|º/' => '',
        '/Ŕ|Ŗ|Ř/' => '',
        '/ŕ|ŗ|ř/' => '',
        '/Ś|Ŝ|Ş|Ș|Š/' => '',
        '/ś|ŝ|ş|ș|š|ſ/' => '',
        '/Ţ|Ț|Ť|Ŧ/' => '',
        '/ţ|ț|ť|ŧ/' => '',
        '/Ù|Ú|Û|Ũ|Ū|Ŭ|Ů|Ű|Ų|Ư|Ǔ|Ǖ|Ǘ|Ǚ|Ǜ/' => '',
        '/ù|ú|û|ũ|ū|ŭ|ů|ű|ų|ư|ǔ|ǖ|ǘ|ǚ|ǜ/' => '',
        '/Ý|Ÿ|Ŷ/' => '',
        '/ý|ÿ|ŷ/' => '',
        '/Ŵ/' => '',
        '/ŵ/' => '',
        '/Ź|Ż|Ž/' => '',
        '/ź|ż|ž/' => '',
        '/Æ|Ǽ/' => 'E',
        '/ß/' => 's',
        '/Ĳ/' => 'J',
        '/ĳ/' => 'j',
        '/Œ/' => 'E',
        '/ƒ/' => '',
    ];
    $quotedReplacement = preg_quote($separator, '/');
    $merge = [
        '/[^\s\p{Zs}\p{Ll}\p{Lm}\p{Lo}\p{Lt}\p{Lu}\p{Nd}]/mu' => ' ',
        '/[\s\p{Zs}]+/mu' => $separator,
        sprintf('/^[%s]+|[%s]+$/', $quotedReplacement, $quotedReplacement) => '',
    ];
    $map = $_transliteration + $merge;
    unset($_transliteration);

    return preg_replace(array_keys($map), array_values($map), $string);
}

function admin_route_prefix()
{
    return config('general.admin_route_prefix');
}

function formatSizeUnits($bytes)
{
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2).' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2).' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2).' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes.' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes.' byte';
    } else {
        $bytes = '0 bytes';
    }

    return $bytes;
}

function formatPriceUnits($price)
{
    if ($price >= 1000000000) {
        $price = number_format($price / 1000000000, 2).' میلیارد';
    } elseif ($price >= 1000000) {
        $price = number_format($price / 1000000, 2).' میلیون';
    } elseif ($price >= 1000) {
        $price = number_format($price / 1000, 2).' هزار';
    } else {
        $price = round($price, 2);
    }

    return $price;
}

function convertPersianToEnglish($string)
{
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    $output = str_replace($persian, $english, $string);

    return $output;
}

function get_langs()
{
    return config('app.locales');
}

/**
 * تبدیل رشتهٔ تاریخ/زمان شمسی به Carbon — با پذیرش همهٔ فرمت‌های رایج.
 *
 * پیکر شمسی پنل (@majidh1/jalalidatepicker) مقدار را «Y/m/d H:i:s»
 * (با اسلش) می‌نویسد؛ برخی مسیرهای قدیمی هم «Y-m-d H:i:s» (با خط تیره)
 * می‌فرستند و ممکن است کاربر فقط تاریخ را بدون ساعت وارد کند.
 * قبلاً فقط «Y-m-d H:i:s» پارس می‌شد و در نتیجهٔ عدم تطابق، مقدار
 * بی‌صدا null می‌شد (مثلاً «انقضای ویژه بودن» ذخیره نمی‌شد).
 *
 * ورودی: «Y/m/d H:i:s» یا «Y-m-d H:i:s» یا «Y/m/d» یا «Y-m-d»
 *        (+ ارقام فارسی/عربی یک‌ساله می‌شوند)
 * خروجی: Carbon یا null
 */
if (! function_exists('jalali_to_carbon')) {
    function jalali_to_carbon(?string $value, bool $endOfDayForDateOnly = true): ?\Illuminate\Support\Carbon
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        // ارقام فارسی/عربی → لاتین
        $value = convertPersianToEnglish($value);
        $value = strtr($value, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);

        // فاصله‌های اضافی وسط رشته (بین تاریخ و ساعت) فشرده شوند
        $value = preg_replace('/\s+/', ' ', $value);

        /* نسخهٔ فعلی morilog/jalali یک باگ دارد: parseFromFormat همیشه
           error_count=1 می‌دهد (checkdate با ترتیب آرگومان‌های اشتباه صدا زده
           می‌شود: (month,day,year) در حالی که امضای checkDate (year,month,day)
           است). پس تطبیق فرمت را خودمان با regex انجام می‌دهیم، اعتبار تاریخ
           شمسی را با امضای درستِ checkDate می‌سنجیم و بعد از تبدیل با
           رفت‌وبرگشت شمسی صحت نتیجه را تضمین می‌کنیم. */
        $formats = [
            'Y/m/d H:i:s' => '#^(\d{4})/(\d{1,2})/(\d{1,2}) (\d{1,2}):(\d{2}):(\d{2})$#',
            'Y/m/d H:i'   => '#^(\d{4})/(\d{1,2})/(\d{1,2}) (\d{1,2}):(\d{2})$#',
            'Y-m-d H:i:s' => '#^(\d{4})-(\d{1,2})-(\d{1,2}) (\d{1,2}):(\d{2}):(\d{2})$#',
            'Y-m-d H:i'   => '#^(\d{4})-(\d{1,2})-(\d{1,2}) (\d{1,2}):(\d{2})$#',
            'Y/m/d'       => '#^(\d{4})/(\d{1,2})/(\d{1,2})$#',
            'Y-m-d'       => '#^(\d{4})-(\d{1,2})-(\d{1,2})$#',
        ];

        foreach ($formats as $format => $regex) {
            if (! preg_match($regex, $value, $m)) {
                continue;
            }

            $year = (int) $m[1];
            $month = (int) $m[2];
            $day = (int) $m[3];

            // اعتبار تاریخ شمسی — امضای درست: checkDate(year, month, day, isJalali)
            if (! \Morilog\Jalali\CalendarUtils::checkDate($year, $month, $day, true)) {
                continue;
            }

            try {
                $carbon = \Morilog\Jalali\CalendarUtils::createCarbonFromFormat($format, $value);

                // رفت‌وبرگشت: تاریخ شمسیِ نتیجه باید با ورودی یکی باشد
                $back = \Morilog\Jalali\Jalalian::fromCarbon($carbon);

                if ((int) $back->getYear() !== $year
                    || (int) $back->getMonth() !== $month
                    || (int) $back->getDay() !== $day) {
                    continue;
                }

                // فقط تاریخ (بدون ساعت) → پایان همان روز تا «انقضا» کل روز را پوشش دهد
                if ($endOfDayForDateOnly && in_array($format, ['Y/m/d', 'Y-m-d'], true)) {
                    return $carbon->endOfDay();
                }

                return $carbon;
            } catch (\Throwable $e) {
                continue;
            }
        }

        return null;
    }
}

function get_current_url($lang)
{
    $locale = request()->segment(1);
    $current_url = request()->url();

    if (! $locale || ! array_key_exists($locale, get_langs())) {
        $index = url('/');

        $url = str_replace_first($index, $index.'/'.$lang, $current_url);
    } else {
        $url = str_replace_first($locale, $lang, $current_url);
    }

    return $url;
}

function local_info()
{
    $local = app()->getLocale();

    $locals = get_langs();

    return $locals[$local];
}

function locale_date($date)
{
    if (app()->getLocale() == 'fa') {
        return jdate($date);
    }

    return carbon($date);
}

function str_replace_first($from, $to, $content)
{
    $from = '/'.preg_quote($from, '/').'/';

    return preg_replace($from, $to, $content, 1);
}

function aparat_iframe($string)
{
    $p = '/^(?:https?:\/\/)?(?:www\.)?(?:aparat\.com\/v\/)(\w*)(?:\S+)?$/';
    preg_match($p, $string, $matches);

    if (empty($matches)) {
        return '';
    }

    return '<div class="h_iframe-aparat_embed_frame"><span style="display: block;padding-top: 57%">.</span><iframe data-src="https://www.aparat.com/video/video/embed/videohash/'.$matches[1].'/vt/frame" allowFullScreen="true" webkitallowfullscreen="true" mozallowfullscreen="true"></iframe></div>';
}

function module_asset(string $module, string $path): string
{
    $path = ltrim($path, '/');

    /*
     * نام پوشهٔ public ماژول‌ها یکدست نیست:
     *   • AssetInjector پکیج AI فایل‌ها را در «artificial-intelligence» (kebab) کپی می‌کند
     *   • برخی استقرارها پوشه را با نام خام ماژول («artificialintelligence») دارند
     * گزینهٔ موجود روی دیسک انتخاب می‌شود تا CSS/JS صفحه‌های ادمین هرگز ۴۰۴ نشود.
     */
    $candidates = array_values(array_unique([
        \Illuminate\Support\Str::kebab($module),
        strtolower($module),
        str_replace('_', '-', strtolower($module)),
    ]));

    foreach ($candidates as $name) {
        if (is_file(public_path('modules/'.$name.'/'.$path))) {
            return asset('modules/'.$name.'/'.$path);
        }
    }

    return asset('modules/'.$candidates[0].'/'.$path);
}
function theme_asset($path)
{
    return asset(config('front.asset_path').$path);
}

function theme_path($path)
{
    return base_path(config('front.theme_path').$path);
}

/**
 * فاز ۲۰۸ — رنگ برندِ فعلیِ پنل (از «تنظیمات ظاهری») برای نمودارهای ECharts.
 * نمودارها رنگ را به‌صورت literal می‌خواهند؛ به‌جای هاردکد زمردی، از طیف
 * پوستهٔ فعال خوانده می‌شود تا با تغییر پوسته، نمودارها هم هماهنگ بمانند.
 * گام‌های معتبر: 50..950 — پیش‌فرض 500.
 */
function ap_brand_color(string $step = '500'): string
{
    static $ap_scale = null;

    if (! is_array($ap_scale)) {
        try {
            $ap_scale = \App\Support\PaletteEngine::stateFromOption()['payload']['scale'] ?? [];
        } catch (\Throwable $e) {
            $ap_scale = [];
        }
    }

    return $ap_scale[$step] ?? ($ap_scale['600'] ?? '#059669');
}

function prepareNumber($num)
{
    if (gettype($num) == 'integer' || gettype($num) == 'double') {
        $num = (string) $num;
    }
    $length = strlen($num) % 3;
    if ($length == 1) {
        $num = '00'.$num;
    } elseif ($length == 2) {
        $num = '0'.$num;
    }

    return str_split($num, 3);
}
function threeNumbersToLetter($num, $words, $splitter)
{
    if ((int) preg_replace('/\D/', '', $num) == 0) {
        return '';
    }
    $parsedInt = (int) preg_replace('/\D/', '', $num);
    if ($parsedInt < 10) {
        return $words[0][$parsedInt];
    }
    if ($parsedInt <= 20) {
        return $words[1][$parsedInt - 10];
    }
    if ($parsedInt < 100) {
        $one = $parsedInt % 10;
        $ten = ($parsedInt - $one) / 10;
        if ($one > 0) {
            return $words[2][$ten].$splitter.$words[0][$one];
        }

        return $words[2][$ten];
    }
    $one = $parsedInt % 10;
    $hundreds = ($parsedInt - $parsedInt % 100) / 100;
    $ten = ($parsedInt - (($hundreds * 100) + $one)) / 10;
    $out = [$words[3][$hundreds]];
    $secondPart = (($ten * 10) + $one);
    if ($secondPart > 0) {
        if ($secondPart < 10) {
            array_push($out, $words[0][$secondPart]);
        } elseif ($secondPart <= 20) {
            array_push($out, $words[1][$secondPart - 10]);
        } else {
            array_push($out, $words[2][$ten]);
            if ($one > 0) {
                array_push($out, $words[0][$one]);
            }
        }
    }

    return implode($splitter, $out);
}

function convert_number($number)
{
    $words = [
        [
            '',
            'یک',
            'دو',
            'سه',
            'چهار',
            'پنج',
            'شش',
            'هفت',
            'هشت',
            'نه',
        ],
        [
            'ده',
            'یازده',
            'دوازده',
            'سیزده',
            'چهارده',
            'پانزده',
            'شانزده',
            'هفده',
            'هجده',
            'نوزده',
            'بیست',
        ],
        [
            '',
            '',
            'بیست',
            'سی',
            'چهل',
            'پنجاه',
            'شصت',
            'هفتاد',
            'هشتاد',
            'نود',
        ],
        [
            '',
            'یکصد',
            'دویست',
            'سیصد',
            'چهارصد',
            'پانصد',
            'ششصد',
            'هفتصد',
            'هشتصد',
            'نهصد',
        ],
        [
            '',
            ' هزار ',
            ' میلیون ',
            ' میلیارد ',
            ' بیلیون ',
            ' بیلیارد ',
            ' تریلیون ',
            ' تریلیارد ',
            ' کوآدریلیون ',
            ' کادریلیارد ',
            ' کوینتیلیون ',
            ' کوانتینیارد ',
            ' سکستیلیون ',
            ' سکستیلیارد ',
            ' سپتیلیون ',
            ' سپتیلیارد ',
            ' اکتیلیون ',
            ' اکتیلیارد ',
            ' نانیلیون ',
            ' نانیلیارد ',
            ' دسیلیون ',
        ],
    ];
    $splitter = ' و ';

    $zero = 'صفر';
    if ($number == 0) {
        return $zero;
    }
    if (strlen($number) > 66) {
        return 'خارج از محدوده';
    }
    // Split to sections
    $splittedNumber = prepareNumber($number);
    $result = [];
    $splitLength = count($splittedNumber);
    for ($i = 0; $i < $splitLength; $i++) {
        $sectionTitle = $words[4][$splitLength - ($i + 1)];
        $converted = threeNumbersToLetter($splittedNumber[$i], $words, $splitter);
        if ($converted !== '') {
            array_push($result, $converted.$sectionTitle);
        }
    }

    return implode($splitter, $result);
}

function run_theme_config()
{
    if (function_exists('theme_first_config')) {
        theme_first_config();
    }
}

function barcode($str)
{
    $barcode = new DNS1D;

    if (! is_dir(public_path().'/uploads/barcodes')) {
        File::makeDirectory(public_path().'/uploads/barcodes/');
    }

    return asset($barcode->getBarcodePNGPath($str, 'C39E', 3, 33, [69, 78, 89]));
}

function random_code($letter_count = 2, $number_count = 3)
{
    $numbers = '0123456789';
    $letters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';

    for ($i = 0; $i < $letter_count; $i++) {
        $index = rand(0, strlen($numbers) - 1);
        $randomString .= $letters[$index];
    }

    for ($i = 0; $i < $number_count; $i++) {
        $index = rand(0, strlen($numbers) - 1);
        $randomString .= $numbers[$index];
    }

    return str_shuffle($randomString);
}

function get_slider_search()
{
    return Slider::whereJsonContains('groups', 'search_sliders')
        ->where('published', true)
        ->orderBy('ordering')
        ->get();
}
function seller()
{
    $seller = Seller::where('id', Auth::guard('seller')->id())->first();
    if (! $seller) {
        return null;
    }

    return $seller;
}

function sellerID()
{
    $seller = Seller::where('id', Auth::guard('seller')->id())->first();

    if (! $seller) {
        return null;
    }

    return $seller->id;
}

function seller_info()
{
    $seller = SellerInfo::where('seller_id', Auth::guard('seller')->id())->first();
    if (! $seller) {
        return null;
    }

    return $seller;
}

function get_seller($id)
{
    $seller = Seller::where('id', $id)->first();
    if (! $seller) {
        return null;
    }

    return $seller;
}
function get_seller_info($id)
{

    $seller = SellerInfo::where('seller_id', $id)->first();
    if ($seller) {
        return $seller;
    }

    return null;
}

function checkAiToken($token, $created_by = null)
{
    $response = Http::get('https://ai.webtpro.ir/api/check-token', [
        'token_key' => $token,
        'created_by' => $created_by,
    ]);

    return json_decode($response);
}
function multi_language()
{
    $languages = ['persian', 'English (US)', 'English (UK)', 'French', 'Spanish', 'German', 'Italian', 'Dutch', 'Portuguese', 'Portuguese (BR)', 'Swedish', 'Norwegian', 'Danish', 'Romanian', 'Czech', 'Slovak', 'Slovenian', 'Hungarian', 'Croatian', 'Polish', 'Greek', 'Turkish', 'Russian', 'Hindi', 'Thai', 'Japanese', 'Chinese (Simplified)', 'Korean'];

    return $languages;
}

function run_fix_helper()
{
    $brand = Brand::where('slug', 'گیرا-GIRA')->first();
    $products = Product::where('brand_id', $brand->id)->get();

    $tags = addTags(',ای قفل ,آی قفل,اقای قفل,آقای قفل,قفل من,Hd rtg,Hrhd rtg,Rtg lk,Ghoflman,Ay ghofl,Aghaye ghofl,خرید از ای قفل,خرید از اقای قفل,خرید از آی قفل,خرید از آقای قفل,خرید از قفل من,خرید قفل از ای قفل,خرید قفل از اقای قفل,خرید قفل از آی قفل,خرید قفل از آقای قفل,خرید قفل از قفل من,خرید قفل کتابی گیرا از ای قفل,خرید قفل کتابی گیرا از اقای قفل,خرید قفل کتابی گیرا از آی قفل,خرید قفل کتابی گیرا از آقای قفل,خرید قفل کتابی گیرا از قفل من,خرید قفل دیسک گیرا از ای قفل,خرید قفل دیسک گیرا از اقای قفل,خرید قفل دیسک گیرا از آی قفل,خرید قفل دیسک گیرا از آقای قفل,خرید قفل دیسک گیرا از قفل من,خرید قفل موتورسیکلت گیرا از ای قفل,خرید قفل موتورسیکلت گیرا از اقای قفل,خرید قفل موتورسیکلت گیرا از آی قفل,خرید قفل موتورسیکلت گیرا از آقای قفل,خرید قفل موتورسیکلت گیرا از قفل من,خرید قفل اویز گیرا از ای قفل,خرید قفل اویز گیرا از اقای قفل,خرید قفل اویز گیرا از آی قفل,خرید قفل اویز گیرا از آقای قفل,خرید قفل اویز گیرا از قفل من,خرید قفل آویز گیرا از ای قفل,خرید قفل آویز گیرا از اقای قفل,خرید قفل آویز گیرا از آی قفل,خرید قفل آویز گیرا از آقای قفل,خرید قفل آویز گیرا از قفل من,خرید قفل گیرا از ای قفل,خرید قفل گیرا از اقای قفل,خرید قفل گیرا از آی قفل,خرید قفل گیرا از آقای قفل,خرید قفل گیرا از قفل من,قفل گیرا,خرید قفل گیرا,قفل کتابی گیرا,خرید قفل کتابی گیرا,قفل آویز گیرا,خرید قفل آویز گیرا,قفل دیسک گیرا,خرید قفل دیسک گیرا,قفل موتورسیکلت گیرا,خرید قفل موتورسیکلت گیرا,قفل اویز گیرا,خرید قفل اویز گیرا,خرید قفل عصایی گیرا از ای قفل,خرید قفل عصایی گیرا از اقای قفل,خرید قفل عصایی گیرا از آی قفل,خرید قفل عصایی گیرا از آقای قفل,خرید قفل عصایی گیرا از قفل من,قفل کتابی,قفل دیسک,قفل اویز,قفل آویز,قفل موتورسیکلت,قفل عصایی,خرید قفل آپارتمانی گیرا از ای قفل,خرید قفل آپارتمانی گیرا از اقای قفل,خرید قفل آپارتمانی گیرا از آی قفل,خرید قفل آپارتمانی گیرا از آقای قفل,خرید قفل آپارتمانی گیرا از قفل من,Rtg,Rtg uwhdd,RTG ;JHFD,RTG NDS;,RTG UWHDD,خرید قفل اپارتمانی گیرا از ای قفل,خرید قفل اپارتمانی گیرا از اقای قفل,خرید قفل اپارتمانی گیرا از آی قفل,خرید قفل اپارتمانی گیرا از آقای قفل,خرید قفل اپارتمانی گیرا از قفل من');

    foreach ($products as $product) {
        $product_tags = $product->tags()->pluck('tags.id')->toArray();
        $all_tags = array_merge($tags, $product_tags);

        $product->tags()->sync(array_unique($all_tags));
    }
}

function saveFieldValues(array $filds, string $belongsTo, int $relatedId)
{
    $requiredFilds = Fild::whereIn('id', array_keys($filds))->get();

    $rules = [];
    foreach ($requiredFilds as $fild) {
        if ($fild->required) {
            $rules["filds.{$fild->id}"] = 'required';

            if ($fild->type == 'email') {
                $rules["filds.{$fild->id}"] .= '|email';
            } elseif ($fild->type == 'number') {
                $rules["filds.{$fild->id}"] .= '|numeric';
            }
        }
    }

    foreach ($filds as $fieldId => $value) {
        FieldValue::updateOrCreate(
            [
                'field_id' => $fieldId,
                'belongs_to' => $belongsTo,
                'related_id' => $relatedId,
            ],
            ['value' => $value]
        );
    }
}

/* ═══════════════════════════════════════════════════════════════════════
 * گارد یکپارچگی vendor Intervention Image
 *
 * خطای جدید سرور لایو هنگام ذخیرهٔ محصول:
 *   Class Intervention\Image\EncodedImage contains 5 abstract methods and
 *   must therefore be declared abstract or implement the remaining methods
 *   (Intervention\Image\Interfaces\FileInterface::save, toFilePointer, size, ...)
 *   at vendor/intervention/image/src/EncodedImage.php:9
 *
 * ریشه: فایل‌های vendor روی هاست از دو نسخهٔ مختلف v3 مخلوط شده‌اند —
 * «FileInterface» جدید است و «File/EncodedImage» قدیمی؛ این خطا E_ERROR /
 * E_COMPILE_ERROR است و با try/catch قابل شکار نیست (در لاگ، مسیر
 * handleShutdown دیده می‌شود). یعنی هیچ try/catchی دور encode نجات نمی‌دهد.
 *
 * راه‌حل: پیش از بارگذاری «هر» کلاسی از Intervention، یکپارچگی فایل‌ها با
 * تحلیل متنی (بدون autoload — چون خود autoload نقطهٔ انفجار است) بررسی
 * می‌شود؛ اگر vendor مخلوط/معیوب بود، کل خط تصویر به پیاده‌سازی «GD خالص»
 * می‌رود که به هیچ کلاسی از Intervention وابسته نیست — آپلود محصول روی
 * بدترین سرور ممکن هم کار می‌کند.
 * ═══════════════════════════════════════════════════════════════════════ */

if (! function_exists('shop_vendor_php_methods')) {
    /** استخراج نام متدهای یک فایل PHP (بدون بارگذاری کلاس) — کامنت‌ها حذف می‌شوند */
    function shop_vendor_php_methods(string $code): array
    {
        $code = (string) preg_replace('/\/\*.*?\*\//s', '', $code);
        $code = (string) preg_replace('/\/\/[^\n]*/', '', $code);
        $code = (string) preg_replace('/(?<![:"\'])#[^\n]*/', '', $code);

        if (! preg_match_all('/function\s+&?\s*(\w+)\s*\(/', $code, $m)) {
            return [];
        }

        return $m[1];
    }
}

if (! function_exists('shop_vendor_php_uses')) {
    /** نقشهٔ alias های use در سربرگ فایل — برای حل نام کوتاه به FQN */
    function shop_vendor_php_uses(string $code): array
    {
        $map = [];

        if (preg_match_all('/^\s*use\s+([\w\\\\]+)(?:\s+as\s+(\w+))?\s*;/m', $code, $m, PREG_SET_ORDER)) {
            foreach ($m as $hit) {
                $fqn = trim($hit[1], '\\');
                $pos = strrpos($fqn, '\\');
                $alias = $hit[2] ?? ($pos === false ? $fqn : substr($fqn, $pos + 1));
                $map[strtolower($alias)] = $fqn;
            }
        }

        return $map;
    }
}

if (! function_exists('shop_vendor_resolve_file')) {
    /**
     * فایل کلاس/ترِیت/اینترفیس را از روی نام پیدا می‌کند.
     * ریشهٔ namespace پکیج (Intervention\Image\) همان پوشهٔ src است؛ نام‌های
     * کوتاهِ هم-namespace هم با کاندیدهای استاندارد پکیج حل می‌شوند.
     * خروجی null یعنی در این پکیج قابل حل نیست (مثل Stringable سراسری).
     */
    function shop_vendor_resolve_file(string $srcDir, string $name): ?string
    {
        $name = trim($name, '\\');

        if ($name === '') {
            return null;
        }

        $candidates = [];

        if (str_contains($name, '\\')) {
            $candidates[] = $name; // FQN کامل
        } else {
            // نام کوتاه — کاندیدهای استاندارد پکیج Intervention Image
            $candidates[] = 'Intervention\\Image\\'.$name;
            $candidates[] = 'Intervention\\Image\\Interfaces\\'.$name;
            $candidates[] = 'Intervention\\Image\\Traits\\'.$name;
            $candidates[] = 'Intervention\\Image\\Drivers\\Gd\\'.$name;
            $candidates[] = 'Intervention\\Image\\Drivers\\Gd\\Encoders\\'.$name;
            $candidates[] = 'Intervention\\Image\\Encoders\\'.$name;
        }

        foreach ($candidates as $candidate) {
            $relative = (string) preg_replace('/^Intervention\\\\Image\\\\/', '', $candidate);
            $file = $srcDir.'/'.str_replace('\\', '/', $relative).'.php';

            if (is_file($file)) {
                return $file;
            }
        }

        return null;
    }
}

if (! function_exists('shop_vendor_class_actual_methods')) {
    /**
     * جمع همهٔ متدهای «قابل ارائه» یک کلاس فقط از روی فایل‌ها:
     * خود کلاس + بدنهٔ آن (traitها) + والد(ها) به‌صورت بازگشتی
     */
    function shop_vendor_class_actual_methods(string $srcDir, string $classFqn, array &$seen, int $depth = 0): array
    {
        $methods = [];

        if ($depth > 8) {
            return $methods;
        }

        $key = strtolower(trim($classFqn, '\\'));

        if (isset($seen[$key])) {
            return $methods;
        }

        $seen[$key] = true;

        $file = shop_vendor_resolve_file($srcDir, $classFqn);

        if ($file === null) {
            return $methods; // والد/trait خارج از این پکیج (مثل Stringable) — نادیده
        }

        $code = (string) file_get_contents($file);
        $uses = shop_vendor_php_uses($code);
        $methods = array_merge($methods, shop_vendor_php_methods($code));

        // فقط بدنهٔ کلاس/ترِیت — تا use های سربرگ فایل با trait اشتباه نشوند
        if (preg_match('/\b(?:class|trait|interface)\s+\w+[^\{]*\{/', $code, $cm, PREG_OFFSET_CAPTURE)) {
            $body = (string) substr($code, (int) $cm[0][1]);

            if (preg_match_all('/^\s*use\s+([\w\\\\,\s]+);/m', $body, $traitHits, PREG_SET_ORDER)) {
                foreach ($traitHits as $hit) {
                    foreach (explode(',', $hit[1]) as $trait) {
                        $trait = trim($trait);

                        if ($trait === '' || ! preg_match('/^[\w\\\\]+$/', $trait)) {
                            continue; // شکل‌های پیچیده (adaptation) پشتیبانی نمی‌شوند — کافی است
                        }

                        $traitFqn = trim($uses[strtolower($trait)] ?? $trait, '\\');
                        $methods = array_merge(
                            $methods,
                            shop_vendor_class_actual_methods($srcDir, $traitFqn, $seen, $depth + 1)
                        );
                    }
                }
            }

            if (preg_match('/\bextends\s+([\w\\\\]+)/', $cm[0][0], $pm)) {
                $parent = trim($uses[strtolower($pm[1])] ?? $pm[1], '\\');
                $methods = array_merge(
                    $methods,
                    shop_vendor_class_actual_methods($srcDir, $parent, $seen, $depth + 1)
                );
            }
        }

        return $methods;
    }
}

if (! function_exists('shop_vendor_interface_required_methods')) {
    /**
     * جمع متدهای لازم از زنجیرهٔ اینترفیس‌ها.
     * خروجی null یعنی اینترفیسِ Intervention قابل حل نبود → vendor معیوب است.
     */
    function shop_vendor_interface_required_methods(string $srcDir, string $ifaceFqn, array &$seen, int $depth = 0): ?array
    {
        if ($depth > 8) {
            return [];
        }

        $key = strtolower(trim($ifaceFqn, '\\'));

        if (isset($seen[$key])) {
            return [];
        }

        $seen[$key] = true;

        $file = shop_vendor_resolve_file($srcDir, $ifaceFqn);

        if ($file === null) {
            // اینترفیس بیرونی (مثل Stringable) نادیده گرفته می‌شود؛
            // اینترفیسِ خود Intervention که پیدا نشد یعنی فایل‌ها ناقص‌اند
            $isPackageOwned = str_starts_with(trim($ifaceFqn, '\\'), 'Intervention\\Image\\');

            return $isPackageOwned ? null : [];
        }

        $code = (string) file_get_contents($file);
        $uses = shop_vendor_php_uses($code);
        $methods = shop_vendor_php_methods($code);

        if (preg_match('/interface\s+\w+[^\{]*extends\s+([^\{]+?)\s*\{/', $code, $m)) {
            foreach (explode(',', $m[1]) as $parent) {
                $parent = trim($parent);

                if ($parent === '') {
                    continue;
                }

                $parentFqn = trim($uses[strtolower($parent)] ?? $parent, '\\');
                $sub = shop_vendor_interface_required_methods($srcDir, $parentFqn, $seen, $depth + 1);

                if ($sub === null) {
                    return null;
                }

                $methods = array_merge($methods, $sub);
            }
        }

        return $methods;
    }
}

if (! function_exists('shop_intervention_vendor_ok')) {
    /**
     * vendor Intervention سالم است؟ (تحلیل متنی، بدون بارگذاری کلاس)
     *
     * نتیجه در همان درخواست کش می‌شود؛ پارامتر اختیاری برای تست‌هاست
     * (مسیر src یک کپی دیگر — مثل vendor داخلی ماژول‌ها).
     */
    function shop_intervention_vendor_ok(?string $interventionSrcDir = null): bool
    {
        static $cached = null;

        if ($cached !== null && $interventionSrcDir === null) {
            return $cached;
        }

        $verdict = true;

        try {
            $src = $interventionSrcDir ?? base_path('vendor/intervention/image/src');

            if (! is_dir($src)) {
                $verdict = false; // پوشهٔ src اصلاً نیست — Intervention قابل اتکا نیست
            } elseif (is_file($src.'/EncodedImage.php')) {
                // v3 — زنجیرهٔ EncodedImage باید همهٔ متدهای اینترفیس‌ها را بدهد
                $seenI = [];
                $seenC = [];

                $required = shop_vendor_interface_required_methods(
                    $src,
                    'Intervention\\Image\\Interfaces\\EncodedImageInterface',
                    $seenI
                );
                $actual = shop_vendor_class_actual_methods(
                    $src,
                    'Intervention\\Image\\EncodedImage',
                    $seenC
                );

                $verdict = $required !== null
                    && $required !== []
                    && empty(array_diff(array_unique($required), array_unique($actual)));
            }
            // بدون EncodedImage.php → v2 است → لایهٔ سازگار خودش هندل می‌کند
        } catch (Throwable) {
            $verdict = false;
        }

        // دیسک سالم است، اما OPcache (با validate_timestamps=0) ممکن است
        // کلاسِ کامپایل‌شدهٔ کهنه (از دورِ مخلوط) را سرو کند — همان دام لاگ ۰۶:۴۶.
        if ($verdict) {
            $stale = shop_intervention_opcache_stale($src);

            if ($stale) {
                $verdict = false;
            }
        }

        if ($interventionSrcDir === null) {
            $cached = $verdict;
        }

        return $verdict;
    }
}

if (! function_exists('shop_intervention_opcache_stale')) {
    /**
     * آیا OPcache کلاسِ کامپایل‌شدهٔ کهنه از این پوشهٔ src دارد؟
     *
     * دام واقعی لاگ ۰۶:۴۶ کاربر: دیسک بعد از git pull سالم است (پروب متنی سبز
     * می‌شود) اما با opcache.validate_timestamps=0، کلاس‌های کامپایل‌شدهٔ دورِ
     * مخلوط در حافظه می‌مانند و همان لحظهٔ load منفجر می‌شوند. این پروب mtime
     * نسخهٔ کامپایل‌شده را با mtime دیسک مقایسه می‌کند.
     *
     * خروجی: true = کهنه (نامعتبر) | false = تازه | null = OPcache در دسترس نیست/نمی‌توان گفت
     */
    function shop_intervention_opcache_stale(string $srcDir): ?bool
    {
        if (! function_exists('opcache_get_status') || ! function_exists('opcache_get_configuration')) {
            return null; // OPcache لود نیست — کلاس‌ها از دیسک خوانده می‌شوند؛ پروب دیسک کافی است
        }

        try {
            $directives = @opcache_get_configuration()['directives'] ?? [];

            // با بازاعتبارسنجی فعال، خود OPcache با دیسک هم‌تراز می‌شود
            if ((bool) ($directives['opcache.validate_timestamps'] ?? true)) {
                return false;
            }

            $status = @opcache_get_status(true);

            if (! is_array($status)) {
                return null; // (مثلاً enable_cli=0 در CLI)
            }

            $prefix = rtrim($srcDir, '/').'/';

            foreach ((array) ($status['scripts'] ?? []) as $script) {
                $fullPath = (string) ($script['full_path'] ?? '');

                if ($fullPath === '' || ! str_starts_with($fullPath, $prefix)) {
                    continue;
                }

                $diskAt = @filemtime($fullPath);

                if ($diskAt !== false && (int) $diskAt !== (int) ($script['timestamp'] ?? 0)) {
                    return true; // نسخهٔ کامپایل‌شده ≠ دیسک — کلاس‌های کهنه
                }
            }

            return false; // چیزی از Intervention در کش نبود یا همه هم‌عصر دیسک‌اند
        } catch (Throwable) {
            return null;
        }
    }
}

if (! function_exists('shop_register_intervention_trap')) {
    /**
     * تلهٔ تشخیصی برای کرش Fatal مربوط به Intervention
     *
     * چون خطای «abstract methods» غیرقابل شکار است، در shutdown آخرین خطا
     * بررسی می‌شود؛ اگر از Intervention بود، لاگِ شفاف با راهنمای درمان
     * نوشته می‌شود تا دفعهٔ بعد ریشه در چند ثانیه پیدا شود.
     */
    function shop_register_intervention_trap(): void
    {
        static $registered = false;

        if ($registered) {
            return;
        }

        $registered = true;

        register_shutdown_function(static function (): void {
            $last = error_get_last();

            if (! $last || ! in_array((int) $last['type'], [E_ERROR, E_COMPILE_ERROR, E_PARSE, E_CORE_ERROR], true)) {
                return;
            }

            $message = (string) ($last['message'] ?? '');
            $file = (string) ($last['file'] ?? '');

            if (! str_contains($message, 'Intervention') && ! str_contains($file, 'intervention')) {
                return;
            }

            try {
                Log::error(
                    'کرش Fatal در Intervention Image: «'.$message.'» @ '.$file
                    .' — به احتمال زیاد vendor روی هاست مخلوط/معیوب است. درمان: '
                    .'php artisan ops:intervention-doctor (خروجی --json را برای بررسی بفرستید) '
                    .'سپس composer install + optimize:clear + ریست OPcache از پنل هاست.'
                );
            } catch (Throwable) {
                // لاگ در دسترس نیست — کاری نمی‌توان کرد
            }
        });
    }
}

/* ═══════════════════════════════════════════════════════════════════════
 * لایهٔ سازگاری Intervention Image
 *
 * مشکل واقعی کاربر (سرور لایو): با vendor قدیمی (v3 آلفا فاقد read() و
 * انکودرهای نهایی) هنگام ذخیرهٔ محصول (افزودن از دیجی‌کالا و ویرایش) این خطا
 * می‌آمد: Call to undefined method Intervention\Image\ImageManager::read()
 *
 * این لایه با «تشخیص قابلیت» روی هر سه نسل کار می‌کند:
 *   v2        → make() / resize()+constraint / insert() / encode(فرمت, کیفیت)
 *   v3 آلفا   → make() با سازندهٔ آرایه‌ای / انکودر آبجکتی در صورت وجود
 *   v3 نهایی  → read() / scale() / place() / انکودر آبجکتی
 * ═══════════════════════════════════════════════════════════════════════ */

if (! function_exists('shop_image_manager')) {
    /**
     * ImageManager سازگار با هر نسخهٔ Intervention — یک‌بار ساخته، با پروب واقعی
     * اعتبارسنجی و کش می‌شود
     *
     * درس تازه از سرور لایو (خطای «Unknown driver type.» هنگام ذخیرهٔ
     * محصول دیجی‌کالا): تشخیص نسخه با class_exists(Driver::class) غلط از آب درمی‌آید
     * چون روی هاست کاربر، ماژول SeoAudit vendor خودش را با Intervention v2 دارد و
     * سیمبل ImageManager از vendor ماژول لود می‌شود، در حالی که کلاس Driver v3 هنوز
     * از vendor اصلی قابل لود است → به سازندهٔ v2 آرایهٔ ['driver' => DriverObject]
     * داده می‌شد؛ v2 آرایه را می‌پذیرفت اما هنگام make() در createDriver منفجر می‌شد.
     *
     * راه‌حل قطعی: هیچ حدس نسخه‌ای در کار نیست — کاندیدها به ترتیب ساخته می‌شوند و
     * هر کاندید با «پروب» واقعی (بازکردن یک PNG یک‌پیکسلی در حافظه) اعتبارسنجی
     * می‌شود؛ هر نسخه‌ای که decode واقعی را رد کند کنار گذاشته می‌شود.
     */
    function shop_image_manager(): object
    {
        static $manager = null;

        if ($manager !== null) {
            return $manager;
        }

        // PNG یک‌پیکسلی شفاف معتبر — پروب باید decode واقعی باشد نه فقط ساخت آبجکت
        $probePng = (string) base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==',
            true
        );

        $candidates = [];

        if (class_exists(Driver::class)) {
            // v3 نهایی — سازندهٔ (string|DriverInterface)
            $candidates[] = static fn (): object => new ImageManager(new Driver);

            // v3 آلفا — سازندهٔ آرایه‌ای؛ توجه: v2 هم آرایه را می‌پذیرد ولی در
            // createDriver هنگام make() منفجر می‌شود — پروب واقعی آن را می‌گیرد
            $candidates[] = static fn (): object => new ImageManager(['driver' => new Driver]);
        }

        // v2 — درایور رشته‌ای ('gd' یا 'imagick')
        foreach (extension_loaded('imagick') ? ['imagick', 'gd'] : ['gd'] as $v2Driver) {
            $candidates[] = static fn (): object => new ImageManager(['driver' => $v2Driver]);
        }

        $constructed = null;

        foreach ($candidates as $build) {
            try {
                $candidate = $build();
            } catch (Throwable) {
                continue; // این شکل سازنده با کلاسِ لودشده نمی‌سازد
            }

            try {
                shop_image_open($candidate, $probePng);

                return $manager = $candidate; // پروب سبز — همین نسخه درست است
            } catch (Throwable) {
                $constructed ??= $candidate; // ساخته می‌شود ولی decode نمی‌کند — پشتیبان بدترین حالت
            }
        }

        // هیچ نسخه‌ای پروب را رد نکرد (مثلاً GD در دسترس نیست) — مثل قبل fail-safe
        if ($constructed !== null) {
            return $manager = $constructed;
        }

        // پناه آخر — خطای بعدی در نقطهٔ مصرف کنترل‌شده نمایش داده می‌شود
        return $manager = new ImageManager(['driver' => 'gd']);
    }
}

if (! function_exists('shop_image_open')) {
    /** بازکردن تصویر از باینری/مسیر/فایل — v3 نهایی: read() | آلفا و v2: make() */
    function shop_image_open(object $manager, mixed $input): object
    {
        if (method_exists($manager, 'read')) {
            return $manager->read($input);
        }

        return $manager->make($input);
    }
}

if (! function_exists('shop_image_scale')) {
    /** تغییر اندازه با حفظ نسبت — best-effort؛ خطا آپلود را نمی‌شکند */
    function shop_image_scale(object $image, ?int $width, ?int $height): void
    {
        if (! $width && ! $height) {
            return;
        }

        try {
            if (method_exists($image, 'scale')) {
                $image->scale($width, $height); // v3 (آلفا و نهایی)

                return;
            }

            if (method_exists($image, 'resize')) {
                // v2 — قید حفظ نسبت + عدم بزرگ‌نمایی
                $image->resize($width, $height, function ($constraint) {
                    if (method_exists($constraint, 'aspectRatio')) {
                        $constraint->aspectRatio();
                    }
                    if (method_exists($constraint, 'upsize')) {
                        $constraint->upsize();
                    }
                });
            }
        } catch (Throwable) {
            // تغییر اندازه اختیاری است — تصویر اصلی ذخیره می‌شود
        }
    }
}

if (! function_exists('shop_image_watermark')) {
    /** واترمارک — v3: place() | v2: insert() — خطا بی‌صدا نادیده گرفته می‌شود */
    function shop_image_watermark(object $image, object $manager, string $watermarkPath, string $position = 'bottom-right', int $offset = 25): void
    {
        try {
            $watermark = shop_image_open($manager, $watermarkPath);

            if (method_exists($image, 'place')) {
                $image->place($watermark, $position, $offset, $offset, 100);

                return;
            }

            if (method_exists($image, 'insert')) {
                $image->insert($watermark, $position, $offset, $offset);
            }
        } catch (Throwable) {
            // واترمارک اختیاری است — نباید آپلود را خراب کند
        }
    }
}

if (! function_exists('shop_image_encode')) {
    /**
     * انکود به فرمت/کیفیت — خروجی: [باینری, فرمت واقعی]
     * v3: انکودر آبجکتی | v2: encode(فرمت, کیفیت)
     * اگر فرمت هدف (مثل webp) پشتیبانی نشود → jpg → png → پیش‌فرض؛ آپلود هرگز نمی‌شکند
     */
    function shop_image_encode(object $image, string $format, int $quality): array
    {
        $format = strtolower($format) === 'jpeg' ? 'jpg' : strtolower($format);

        // انکودرهای آبجکتی — دو namespace برای پوشش v3 آلفا و نهایی
        $encoderCandidates = [
            'webp' => ['Intervention\\Image\\Encoders\\WebpEncoder', 'Intervention\\Image\\Drivers\\Gd\\Encoders\\WebpEncoder'],
            'jpg' => ['Intervention\\Image\\Encoders\\JpegEncoder', 'Intervention\\Image\\Drivers\\Gd\\Encoders\\JpegEncoder'],
            'png' => ['Intervention\\Image\\Encoders\\PngEncoder', 'Intervention\\Image\\Drivers\\Gd\\Encoders\\PngEncoder'],
        ];

        foreach ($encoderCandidates[$format] ?? [] as $encoderClass) {
            if (! class_exists($encoderClass)) {
                continue;
            }

            try {
                $encoder = $format === 'png' ? new $encoderClass : new $encoderClass($quality);
                $encoded = $image->encode($encoder);

                return [is_object($encoded) ? (string) $encoded : $encoded, $format];
            } catch (Throwable) {
                // سقوط به مسیر بعدی
            }
        }

        // مسیر رشته‌ای — v2 (و بعضی آلفاها)
        $tryFormats = $format === 'webp' ? ['webp', 'jpg', 'png'] : [$format, 'png'];

        foreach ($tryFormats as $try) {
            try {
                $encoded = $image->encode($try, $quality);

                return [is_object($encoded) ? (string) $encoded : $encoded, $try];
            } catch (Throwable) {
                // فرمت بعدی
            }
        }

        // آخرین پناه — انکود پیش‌فرض (فرمت ورودی حفظ می‌شود)؛ فرمت واقعی از mime خوانده می‌شود
        $encoded = $image->encode();
        $bytes = is_object($encoded) ? (string) $encoded : $encoded;

        if (is_object($encoded) && method_exists($encoded, 'mimeType')) {
            $ext = match ($encoded->mimeType()) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
                'image/avif' => 'avif',
                default => $format,
            };

            return [$bytes, $ext];
        }

        return [$bytes, $format];
    }
}

if (! function_exists('shop_upload_image_options')) {
    /**
     * ساخت تنظیمات پیش‌فرض آپلود (مشترک بین مسیر Intervention و GD خالص)
     */
    function shop_upload_image_options(string $storagePath, array $options = []): array
    {
        return array_merge([
            'optimize' => option('optimizeImage', true),
            'quality' => option('optimizeImage', 80),
            'format' => option('changePhotoFormat', 'webp'), // فرمت: webp, jpg, png
            'watermark' => option('watermarkStatus', false),
            'watermarkPath' => option('watermarkImage'),
            'watermarkImagePosition' => option('watermarkImagePosition', 'bottom-right'),
            'size' => null, // در صورت نیاز، محدودیت اندازه
            'path' => "uploads/$storagePath/", // مسیر پیش‌فرض ذخیره
            'field' => 'image', // نام فیلد پیش‌فرض
        ], $options);
    }
}

if (! function_exists('shop_delete_previous_upload')) {
    /** حذف تصویر قبلی مدل (مشترک بین دو مسیر آپلود) */
    function shop_delete_previous_upload(string $storagePath, $postId, array $options): void
    {
        if (! $postId) {
            return;
        }

        $model = null;
        switch ($storagePath) {
            case 'posts': $model = Post::find($postId);
                break;
            case 'products': $model = Product::find($postId);
                break;
            case 'categories': $model = Category::find($postId);
                break;
            case 'users': $model = User::find($postId);
                break;
            case 'users/avatars': $model = User::find($postId);
                break;
            case 'brands': $model = Brand::find($postId);
                break;
            case 'carriers': $model = Carrier::find($postId);
                break;
            case 'admins': $model = Admin::find($postId);
                break;
            case 'stories': $model = Story::find($postId);
                break;
            case 'sellers': $model = Seller::find($postId);
                break;
            case 'sellers/logo': $model = Seller::find($postId);
                break;
            case 'sellers/documents': $model = Seller::find($postId);
                break;
            case 'sellerInfo': $model = SellerInfo::where('seller_id', $postId)->first();
                break;
            case 'options': $model = Option::where('option_name', $postId)->first();
                break;
        }

        // حذف تصویر قبلی در صورتی که مدل موجود باشد و تصویر داشته باشد
        if ($model && $model->{$options['field']}) {
            $oldImagePath = str_replace('/uploads/', '', $model->{$options['field']});
            if (Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }
        }
    }
}

if (! function_exists('shop_image_optimizer_enabled')) {
    /**
     * آیا بهینه‌ساز spatie/image-optimizer اصلاً باید اجرا شود؟
     *
     * زنجیرهٔ بهینه‌ساز برای هر تصویر چند پروسهٔ shell (jpegoptim/pngquant/
     * optipng/gifsicle/svgo) می‌سازد؛ اگر باینری‌ها روی هاست نصب نباشند (حالت
     * غالبِ هاست اشتراکی) هر spawn شکست می‌خورد و آپلود تصویر چند صد
     * میلی‌ثانیه اضافه کند می‌شود — حتی وقتی خروجی نهایی همان فایلِ بدون
     * بهینه‌سازی است.
     *
     * تصمیم (یک‌بار در هر ریکوئست، static):
     *   1) env IMAGE_OPTIMIZER_ENABLED اگر ست شده باشد → حرف نهایی همان است
     *   2) proc_open بسته باشد → بهینه‌ساز عملاً کار نمی‌کند → خاموش
     *   3) هیچ‌کدام از باینری‌ها در PATH نباشد → خاموش (بدون spawnِ بی‌فایده)
     *   4) در غیر این صورت فعال (رفتار قبلی)
     */
    function shop_image_optimizer_enabled(): bool
    {
        static $enabled = null;

        if ($enabled !== null) {
            return $enabled;
        }

        $forced = env('IMAGE_OPTIMIZER_ENABLED');

        // مقدار خالی در .env یعنی «auto» (تشخیص خودکار) — فقط مقدار صریح، حرف نهایی است
        if ($forced !== null && trim((string) $forced) !== '') {
            return $enabled = in_array(strtolower(trim((string) $forced)), ['1', 'true', 'on', 'yes'], true);
        }

        if (! function_exists('proc_open')) {
            return $enabled = false;
        }

        foreach (['jpegoptim', 'pngquant', 'optipng', 'gifsicle', 'svgo', 'cwebp'] as $bin) {
            try {
                $process = \Symfony\Component\Process\Process::fromShellCommandline('command -v '.$bin);
                $process->run();

                if ($process->isSuccessful()) {
                    return $enabled = true;
                }
            } catch (Throwable) {
                // شل در دسترس نیست — ادامهٔ جست‌وجو بی‌معناست
                break;
            }
        }

        return $enabled = false;
    }
}

function uploadOptimizedImage($file, $storagePath, $postId = null, $options = [])
{
    // تلهٔ تشخیصی برای کرش‌های Fatal مربوط به Intervention (لاگ درمان‌محور)
    shop_register_intervention_trap();

    $options = shop_upload_image_options($storagePath, $options);

    // مسیر GD خالص «مسیرِ اصلی» آپلود است؛ Intervention فقط پشتیبانِ آخر.
    // چرا: روی هاست کاربر حتی بعد از pull، OPcache با validate_timestamps=0 کلاس‌های
    // کهنهٔ مخلوط را از حافظه سرو می‌کند — پروب متنی دیسک را سالم می‌بیند اما کلاسی
    // که واقعاً load می‌شود کهنه است و همان کرش غیرقابل‌شکار «abstract methods» را
    // می‌دهد . GD هیچ وابستگی به کلاس‌ها ندارد؛
    // در بدترین سرور ممکن (vendor مخلوط + OPcache کهنه) هم آپلود کار می‌کند.
    if (function_exists('imagecreatefromstring')) {
        return upload_optimized_image_via_gd($file, $storagePath, $postId, $options);
    }

    // بدون GD (فوق‌العاده نادر) — پروب تصمیم می‌گیرد (vendor مخلوط = ذخیرهٔ خام)
    if (! shop_intervention_vendor_ok()) {
        return upload_optimized_image_via_gd($file, $storagePath, $postId, $options);
    }

    // حذف تصویر قبلی (اگر postId مشخص شده باشد)
    shop_delete_previous_upload($storagePath, $postId, $options);

    // ImageManager سازگار با v2 / v3 آلفا / v3 نهایی
    $manager = shop_image_manager();

    // خواندن تصویر : read در v3 نهایی، make در v3 آلفا و v2
    // فرمت‌هایی که درایورِ فعلی سرور باز نمی‌کند (مثل webp روی GD قدیمی،
    // دقیقاً باینری «RIFF…WEBP» لاگ کاربر): فایل خام ذخیره می‌شود تا آپلود محصول
    // هرگز ۵۰۰ ندهد؛ نمایش تصویر مهم‌تر از بهینه‌سازی است.
    try {
        $image = shop_image_open($manager, $file->getContent());
    } catch (Throwable) {
        $rawExtension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $rawPath = $options['path'].str_replace('/', '-', $storagePath).'-'.uniqid().'.'.$rawExtension;

        Storage::disk('public')->put($rawPath, $file->getContent());

        return $rawPath;
    }

    if (! empty($options['size'])) {
        if (is_array($options['size']) && count($options['size']) === 2) {
            // اگر مقدار size آرایه‌ای باشد [عرض, ارتفاع]
            shop_image_scale($image, (int) $options['size'][0], (int) $options['size'][1]);
        } elseif (is_numeric($options['size'])) {
            // اگر مقدار size فقط یک عدد باشد (مثلاً 100)
            shop_image_scale($image, (int) $options['size'], (int) $options['size']);
        }
    }

    if ($options['watermark'] and $options['watermarkPath'] and file_exists(public_path($options['watermarkPath']))) {
        // اعمال واترمارک
        shop_image_watermark($image, $manager, public_path($options['watermarkPath']), $options['watermarkImagePosition'], 25);
    }

    // **انکود به فرمت هدف : اگر فرمت (مثل webp) پشتیبانی نشود خودکار
    // به jpg و سپس png سقوط می‌کند تا آپلود محصول هرگز شکست نخورد**
    [$encodedImage, $actualFormat] = shop_image_encode($image, $options['format'], (int) $options['quality']);

    // ایجاد نام منحصربه‌فرد برای فایل — با فرمت واقعیِ خروجی (سازگار با fallback انکودر)
    $modified_storagePath = str_replace('/', '-', $storagePath);
    $fileName = $modified_storagePath.'-'.uniqid().'.'.$actualFormat;
    $filePath = $options['path'].$fileName; // مسیر ذخیره در `public`

    // ذخیره تصویر در مسیر تعیین‌شده
    Storage::disk('public')->put($filePath, $encodedImage);

    // بهینه‌سازی تصویر
    if ($options['optimize'] && shop_image_optimizer_enabled()) {
        $optimizerChain = OptimizerChainFactory::create();
        $optimizerChain->optimize(public_path($filePath));
    }

    return $filePath;
}
// تابع کمکی جدید برای پردازش تصاویر ذخیره شده
function uploadOptimizedImageFromPath($imagePath, $storagePath, $postId = null, $options = [])
{
    // ایجاد یک شیء شبیه UploadedFile از مسیر فایل
    $imageContent = file_get_contents($imagePath);

    // ایجاد یک کلاس موقت که شبیه UploadedFile رفتار کند
    $tempFile = new UploadedFile(
        $imagePath,
        basename($imagePath),
        mime_content_type($imagePath),
        null,
        true // test mode
    );

    // فراخوانی تابع اصلی
    return uploadOptimizedImage($tempFile, $storagePath, $postId, $options);
}

if (! function_exists('shop_gd_fallback_encode')) {
    /**
     * پردازش/انکود تصویر با GD خالص — بدون بارگذاری هیچ کلاسی از Intervention
     *
     * چرا: خطای «EncodedImage contains 5 abstract methods...» سرور لایو یک
     * E_ERROR غیرقابل شکار است و در لحظهٔ autoload رخ می‌دهد؛ تنها راه نجات،
     * نرسیدن به آن کلاس‌هاست.
     *
     * خروجی: [باینری, پسوند واقعی] — یا [null, پسوند اصلی] یعنی decode نشد
     *
     */
    function shop_gd_fallback_encode(string $binary, string $format, int $quality, ?int $maxWidth = null, ?int $maxHeight = null, ?string $watermarkPath = null, string $watermarkPosition = 'bottom-right', int $watermarkOffset = 25): array
    {
        $format = strtolower($format) === 'jpeg' ? 'jpg' : strtolower($format);

        if (! function_exists('imagecreatefromstring')) {
            return [null, $format]; // اصلاً GD نیست — خام ذخیره شود
        }

        $src = @imagecreatefromstring($binary);

        if ($src === false) {
            return [null, $format];
        }

        // چرخش بر اساس EXIF (بهترین تلاش — برای عکس‌های موبایلِ چرخیده)
        try {
            if (function_exists('exif_read_data') && function_exists('imagerotate')) {
                $tmp = @tempnam(sys_get_temp_dir(), 'apori');

                if ($tmp !== false) {
                    @file_put_contents($tmp, $binary);
                    $exif = @exif_read_data($tmp);
                    @unlink($tmp);

                    $orientation = (int) ($exif['Orientation'] ?? 1);
                    $angle = match ($orientation) {
                        3 => 180,
                        6 => -90,
                        8 => 90,
                        default => 0,
                    };

                    if ($angle !== 0) {
                        $rotated = @imagerotate($src, $angle, 0);

                        if ($rotated !== false) {
                            imagedestroy($src);
                            $src = $rotated;
                        }
                    }
                }
            }
        } catch (Throwable) {
            // چرخش اختیاری است
        }

        // آلفای سالم برای png/webp
        if (function_exists('imagepalettetotruecolor')) {
            @imagepalettetotruecolor($src);
        }

        if (function_exists('imagealphablending') && function_exists('imagesavealpha')) {
            @imagealphablending($src, false);
            @imagesavealpha($src, true);
        }

        // مقیاس با حفظ نسبت — فقط کوچک‌کردن (هرگز بزرگ‌نمایی نمی‌کنیم)
        if ($maxWidth || $maxHeight) {
            try {
                $w = (int) imagesx($src);
                $h = (int) imagesy($src);
                $scaleW = $maxWidth ? $maxWidth / max(1, $w) : PHP_FLOAT_MAX;
                $scaleH = $maxHeight ? $maxHeight / max(1, $h) : PHP_FLOAT_MAX;
                $scale = min($scaleW, $scaleH, 1.0);

                if ($scale < 1.0) {
                    $nw = max(1, (int) round($w * $scale));
                    $nh = max(1, (int) round($h * $scale));
                    $dst = false;

                    if (function_exists('imagescale')) {
                        $dst = @imagescale($src, $nw, $nh);
                    }

                    if ($dst === false && function_exists('imagecreatetruecolor') && function_exists('imagecopyresampled')) {
                        $dst = @imagecreatetruecolor($nw, $nh);

                        if ($dst !== false) {
                            @imagealphablending($dst, false);
                            @imagesavealpha($dst, true);
                            @imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
                        }
                    }

                    if ($dst !== false) {
                        imagedestroy($src);
                        $src = $dst;

                        if (function_exists('imagealphablending') && function_exists('imagesavealpha')) {
                            @imagealphablending($src, false);
                            @imagesavealpha($src, true);
                        }
                    }
                }
            } catch (Throwable) {
                // مقیاس اختیاری است — ابعاد اصلی ذخیره می‌شود
            }
        }

        // واترمارک با GD خالص (بعد از مقیاس — هم‌تراز با ترتیب مسیر Intervention:
        // مقیاس ← واترمارک ← انکود)؛ خطا = بدون واترمارک، آپلود نمی‌شکند
        if ($watermarkPath !== null && $watermarkPath !== '' && is_file($watermarkPath)) {
            $withWatermark = shop_gd_apply_watermark($src, $watermarkPath, $watermarkPosition, $watermarkOffset);

            if ($withWatermark !== null) {
                $src = $withWatermark;
            }
        }

        // انکود — فقط با توابعی که واقعاً در بیلد GD سرور وجود دارند؛
        // فرمت درخواستی → جایگزین‌های بعدی (webp → jpg → png)
        $encoders = [
            'webp' => ['imagewebp' => 'webp', 'imagejpeg' => 'jpg', 'imagepng' => 'png'],
            'jpg' => ['imagejpeg' => 'jpg', 'imagepng' => 'png'],
            'png' => ['imagepng' => 'png'],
        ];

        foreach ($encoders[$format] ?? ['imagepng' => 'png'] as $function => $ext) {
            if (! function_exists($function)) {
                continue;
            }

            $out = '';

            try {
                ob_start();
                $ok = $function === 'imagepng'
                    ? $function($src, null, min(9, max(0, (int) round((100 - max(1, min(100, $quality))) / 11))))
                    : $function($src, null, max(1, min(100, $quality)));
                $out = (string) ob_get_clean();

                if (! $ok) {
                    $out = '';
                }
            } catch (Throwable) {
                @ob_end_clean();
                $out = '';
            }

            if ($out !== '') {
                imagedestroy($src);

                return [$out, $ext];
            }
        }

        imagedestroy($src);

        return [null, $format];
    }
}

if (! function_exists('shop_gd_apply_watermark')) {
    /**
     * درج واترمارک با GD خالص (هم‌رفتار با shop_image_watermark مسیر Intervention)
     *
     * واترمارک (معمولاً PNG آلفادار) با imagecopy و blending سالم درج می‌شود؛
     * اگر بزرگ‌تر از تصویر بود متناسب کوچک می‌شود؛ خطا = بدون واترمارک (fail-safe).
     */
    function shop_gd_apply_watermark($src, string $watermarkPath, string $position = 'bottom-right', int $offset = 25)
    {
        try {
            $wmBinary = (string) @file_get_contents($watermarkPath);

            if ($wmBinary === '' || ! function_exists('imagecreatefromstring')) {
                return null;
            }

            $wm = @imagecreatefromstring($wmBinary);

            if ($wm === false || ! is_object($wm)) {
                return null;
            }

            if (function_exists('imagepalettetotruecolor')) {
                @imagepalettetotruecolor($wm);
            }

            if (function_exists('imagealphablending') && function_exists('imagesavealpha')) {
                @imagealphablending($wm, true);
                @imagesavealpha($wm, true);
            }

            $W = (int) imagesx($src);
            $H = (int) imagesy($src);
            $w = (int) imagesx($wm);
            $h = (int) imagesy($wm);

            if ($w > $W || $h > $H) {
                // واترمارک بزرگ‌تر از تصویر — متناسب کوچک می‌شود (هرگز بزرگ‌نمایی نمی‌کنیم)
                $scale = min($W / max(1, $w), $H / max(1, $h), 1.0);
                $nw = max(1, (int) round($w * $scale));
                $nh = max(1, (int) round($h * $scale));
                $resized = function_exists('imagecreatetruecolor') ? @imagecreatetruecolor($nw, $nh) : false;

                if ($resized !== false && function_exists('imagecopyresampled')) {
                    @imagealphablending($resized, false);
                    @imagesavealpha($resized, true);
                    @imagecopyresampled($resized, $wm, 0, 0, 0, 0, $nw, $nh, $w, $h);
                    imagedestroy($wm);
                    $wm = $resized;
                    $w = $nw;
                    $h = $nh;
                }
            }

            if (function_exists('imagealphablending')) {
                @imagealphablending($src, true);
            }

            $x = match ($position) {
                'top-left', 'bottom-left' => $offset,
                'top-right', 'bottom-right' => max(0, $W - $w - $offset),
                'center' => max(0, (int) round(($W - $w) / 2)),
                default => max(0, $W - $w - $offset),
            };

            $y = match ($position) {
                'top-left', 'top-right' => $offset,
                'bottom-left', 'bottom-right' => max(0, $H - $h - $offset),
                'center' => max(0, (int) round(($H - $h) / 2)),
                default => max(0, $H - $h - $offset),
            };

            // imagecopy (نه imagecopymerge) — آلفای خود واترمارک حفظ می‌شود
            @imagecopy($src, $wm, $x, $y, 0, 0, $w, $h);
            imagedestroy($wm);

            return $src;
        } catch (Throwable) {
            return null;
        }
    }
}

if (! function_exists('upload_optimized_image_via_gd')) {
    /**
     * کل مسیر آپلود با GD خالص (بدون هیچ کلاسی از Intervention)
     *
     * رفتار و خروجی دقیقاً مثل uploadOptimizedImage است:
     * حذف تصویر قبلی → decode (خطا = ذخیرهٔ خام) → مقیاس → انکود با سقوط فرمت
     * → ذخیره با پسوند واقعی → بهینه‌ساز اختیاری
     */
    function upload_optimized_image_via_gd($file, string $storagePath, $postId = null, $options = [])
    {
        $options = shop_upload_image_options($storagePath, $options);
        shop_delete_previous_upload($storagePath, $postId, $options);

        $binary = (string) $file->getContent();
        $originalExt = strtolower($file->getClientOriginalExtension() ?: 'bin');

        // اندازهٔ هدف — همان قرارداد options['size'] مسیر اصلی
        $maxWidth = $maxHeight = null;

        if (! empty($options['size'])) {
            if (is_array($options['size']) && count($options['size']) === 2) {
                $maxWidth = (int) $options['size'][0];
                $maxHeight = (int) $options['size'][1];
            } elseif (is_numeric($options['size'])) {
                $maxWidth = (int) $options['size'];
                $maxHeight = (int) $options['size'];
            }
        }

        [$encoded, $ext] = shop_gd_fallback_encode(
            $binary,
            (string) $options['format'],
            (int) $options['quality'],
            $maxWidth,
            $maxHeight,
            // واترمارک (هم‌شرط با مسیر Intervention: watermark + watermarkPath + وجود فایل)
            (! empty($options['watermark']) && ! empty($options['watermarkPath']) && is_file(public_path((string) $options['watermarkPath'])))
                ? public_path((string) $options['watermarkPath'])
                : null,
            (string) ($options['watermarkImagePosition'] ?? 'bottom-right')
        );

        $modified_storagePath = str_replace('/', '-', $storagePath);

        if ($encoded === null) {
            // decode نشد — فایل خام با پسوند اصلی ذخیره می‌شود؛ آپلود هرگز ۵۰۰ نمی‌دهد
            $rawPath = $options['path'].$modified_storagePath.'-'.uniqid().'.'.$originalExt;
            Storage::disk('public')->put($rawPath, $binary);

            return $rawPath;
        }

        $fileName = $modified_storagePath.'-'.uniqid().'.'.$ext;
        $filePath = $options['path'].$fileName;

        Storage::disk('public')->put($filePath, $encoded);

        // بهینه‌ساز فقط وقتی باینری‌ها واقعاً در دسترس‌اند
        if ($options['optimize'] && shop_image_optimizer_enabled()) {
            try {
                OptimizerChainFactory::create()->optimize(public_path($filePath));
            } catch (Throwable) {
                // بهینه‌ساز اختیاری است — نباید آپلود را بشکند
            }
        }

        return $filePath;
    }
}

if (! function_exists('parse_shortcodes')) {
    function parse_shortcodes($content)
    {
        return ShortcodeHelper::parse($content);
    }
}

function currencyTitle()
{

    $option = Option::where('option_name', 'default_currency_id')->first();

    $currency_id = null;
    if ($option) {
        $currency = Currency::detectLang()->find($option->option_value);
        if ($currency) {
            return $currency->title;
        }

        return 'ریال';
    }

    $value = Cache::rememberForever('options.default_currency_id', function () {
        $currency = Currency::detectLang()->find(option('default_currency_id'));

        if ($currency) {
            return $currency->title;
        }

        return 'تومان';
    });

    if (is_null($value) || $value === false) {
        return 'تومان';
    }

    return $value;
}

if (! function_exists('module_is_active')) {
    function module_is_active(string $moduleName): bool
    {
        try {
            return app('modules')->isEnabled($moduleName);
        } catch (Exception $e) {
            return false;
        }
    }
}
if (! function_exists('module_is_active')) {
    function module_is_active(string $moduleName): bool
    {
        try {
            return app('modules')->isEnabled($moduleName);
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (! function_exists('module_is_ready')) {
    /**
     * چک می‌کند ماژول فعال است و (در صورت مشخص کردن) جداول حیاتی آن وجود دارند.
     *
     * @param  array  $requiredTables  اگر خالی باشد، فقط فعال بودن ماژول چک می‌شود.
     */
    function module_is_ready(string $moduleName, array $requiredTables = []): bool
    {
        if (! module_is_active($moduleName)) {
            return false;
        }

        // اگر جدولی برای چک کردن مشخص نشده، همین فعال بودن کافی است
        if (empty($requiredTables)) {
            return true;
        }

        try {
            foreach ($requiredTables as $table) {
                if (! Schema::hasTable($table)) {
                    return false;
                }
            }

            return true;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (! function_exists('ap_widget_grid_class')) {
    /**
     * فاز ۲۰۳ — تبدیل کلاس‌های گرید بوت‌استرپِ کانفیگ ابزارک‌ها
     * (مثلاً 'col-md-4 col-6' در HomeWidgets/PostsWidgets هر قالب)
     * به کلاس‌های ستونِ اختصاصی پنل (ap-wcol-*) که در گرید ۱۲ ستونهٔ
     * فرم ابزارک معنایش دقیق بوت‌استرپی را می‌دهند:
     *
     *   col-N        → ap-wcol-N          (همهٔ عرض‌ها)
     *   col-{bp}-N   → ap-wcol-{bp}-N     (از breakpoint به بالا)
     *   col / col-{bp} (خودکار) → تمام‌عرض در همان نقطهٔ شکست
     *
     * چرا مستقیم col-6 نمی‌گذاریم؟ تیلویند ۴ برای هر عدد یک ابزارک
     * داینامیک می‌سازد (.col-6 { grid-column: 6 }) و چیدمان گرید
     * فرم را خراب می‌کند؛ پس رشتهٔ خام بوت‌استرپ هرگز به DOM نمی‌رسد.
     * کلاس‌های غیرستونی (مثل mt-3 یا کلاس سفارشی قالب) دست‌نخورده می‌مانند.
     * اگر هیچ ستونی در کلاس نبود → fallback (پیش‌فرض: نصف‌عرض از sm به بالا
     * تا رفتار قبلیِ گرید دوستونه برای فیلدهای بدون class حفظ شود).
     */
    function ap_widget_grid_class(?string $class, string $fallback = 'ap-wcol-12 ap-wcol-sm-6'): string
    {
        $tokens = preg_split('/\s+/', trim((string) $class)) ?: [];
        $out = [];
        $hasBaseColumn = false;

        foreach ($tokens as $token) {
            if ($token === '') {
                continue;
            }

            $lower = strtolower($token);

            /* col-N — ستون در همهٔ عرض‌ها */
            if (preg_match('/^col-(1[0-2]|[1-9])$/', $lower, $m)) {
                $out[] = 'ap-wcol-' . $m[1];
                $hasBaseColumn = true;
                continue;
            }

            /* col — ستون خودکار = تمام‌عرض */
            if ($lower === 'col') {
                $out[] = 'ap-wcol-12';
                $hasBaseColumn = true;
                continue;
            }

            /* col-{bp} — ستون خودکار از breakpoint به بالا = تمام‌عرض */
            if (preg_match('/^col-(sm|md|lg|xl|xxl)$/', $lower, $m)) {
                $out[] = 'ap-wcol-' . $m[1] . '-12';
                continue;
            }

            /* col-{bp}-N — ستون از breakpoint به بالا */
            if (preg_match('/^col-(sm|md|lg|xl|xxl)-(1[0-2]|[1-9])$/', $lower, $m)) {
                $out[] = 'ap-wcol-' . $m[1] . '-' . $m[2];
                continue;
            }

            /* کلاس‌های متفرقه بدون تغییر */
            $out[] = $token;
        }

        /* معناشناسی بوت‌استرپ: col-md-N زیر md تمام‌عرض است؛
           پس اگر هیچ ستون پایه‌ای (col/col-N) نیامده، fallback اضافه می‌شود */
        if (! $hasBaseColumn) {
            array_unshift($out, $fallback);
        }

        return trim(implode(' ', array_unique($out)));
    }
}

if (! function_exists('ap_clean_legacy_class')) {
    /**
     * حذف کلاس‌های ستونِ بوت‌استرپ (col، col-6، col-md-3، col-xl-4 و…)
     * از کلاس‌های دریافتی از کانفیگ قالب/ماژول‌ها.
     *
     * چرا: تیلویند ۴ برای هر عدد یک ابزارک داینامیک col-* می‌سازد
     * (مثلاً .col-6 { grid-column: 6 }) — پس کلاس قدیمی «col-6» بوت‌استرپ در
     * گریدهای تیلویند، آیتم را به ستون ۶ می‌برد و چیدمان کارت/فرم را به‌هم می‌ریزد.
     * کلاس‌های معتبر تیلویند مثل col-span-2 دست‌نخورده می‌مانند.
     */
    function ap_clean_legacy_class(?string $class): string
    {
        if (! $class) {
            return '';
        }

        // فقط ستون‌های بوت‌استرپ: col / col-N / col-{bp} / col-{bp}-N (N ∈ 1..12)
        $clean = preg_replace(
            '/\bcol(?:-(?:1[0-2]|[1-9])|-(?:sm|md|lg|xl|xxl)(?:-(?:1[0-2]|[1-9]))?)(?=\s|$)/i',
            '',
            $class
        );

        return trim((string) preg_replace('/\s+/', ' ', (string) $clean));
    }
}

if (! function_exists('icon_class')) {
    /**
     * بخش «کلاس» از مقدار آیکون (قرارداد class|style).
     * مقدار کامل را برای سازگاری با <i class="{{ icon_class($menu->icon) }}"> می‌شکند.
     */
    function icon_class(?string $value): string
    {
        return IconRegistry::iconClass($value);
    }
}

if (! function_exists('icon_style')) {
    /**
     * بخش «استایل» از مقدار آیکون (قرارداد class|style).
     * رنگ/اندازهٔ انتخابگر آیکون: mdi mdi-store|color:#ef4444;font-size:24px
     */
    function icon_style(?string $value): string
    {
        return IconRegistry::iconStyle($value);
    }
}

if (! function_exists('icon_render')) {
    /**
     * رندر هر مقدار آیکون (SVG خام / نام Lucide / کلاس FA یا MDI / class|style).
     * مقدار ناشناخته → رشتهٔ خالی (هیچ‌وقت متن خام رندر نمی‌شود).
     */
    function icon_render(?string $value, string $class = ''): string
    {
        return IconRegistry::render($value, $class);
    }
}

if (! function_exists('menu_icon')) {
    /**
     * رندر امن آیکون منوی فرانت (هم فونت‌آیکون، هم SVG/Lucide).
     *
     * قبلاً تم‌ها `<i class="{{ icon_class(...) }}">` می‌زدند که فقط با
     * کلاس فونت‌آیکون کار می‌کرد؛ آیکون Lucide/SVG خالی رندر می‌شد و
     * آیکون بدون استایل داخل `<i>` فضای خالی می‌گذاشت (بهم‌ریختگی منو).
     * خروجی داخل span با inline-flex قرار می‌گیرد تا SVG/فونت هم‌تراز متن
     * منو بنشیند و ارتفاع خط به‌هم نریزد؛ مقدار خالی/ناشناخته → رشتهٔ خالی.
     */
    function menu_icon(?string $value, string $spacing = '0.4rem'): string
    {
        $html = trim(\App\Support\IconRegistry::render($value));

        if ($html === '') {
            return '';
        }

        return '<span style="display:inline-flex;align-items:center;vertical-align:middle;margin-inline-end:'.$spacing.';line-height:1" aria-hidden="true">'
            .$html.'</span>';
    }
}

if (! function_exists('en_digits')) {
    /**
     * تبدیل ارقام فارسی/عربی به انگلیسی (ورودی‌های عددی مثل کد ملی
     * و شناسهٔ ملی؛ کاربر ممکن است با کیبورد فارسی تایپ کرده باشد).
     */
    function en_digits(mixed $value): string
    {
        return strtr((string) $value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}

if (! function_exists('shop_make_upload_web_readable')) {
    /**
     * فاز ۱۹۶ — تضمین خواندنی‌بودنِ وبِ فایل‌های آپلودی دیسک «local» (ریشهٔ public/uploads).
     *
     * ریشهٔ باگ «تصویر برند ذخیره می‌شود، فایل هم هست، ولی 404 می‌خورد»:
     * دیسک local تا قبل از فاز ۱۹۶ کلید visibility نداشت؛ طبق پیش‌فرض Laravel
     * (Visibility::PRIVATE) فایل با 0600 و پوشه با 0700 ساخته می‌شد. وب‌سرور
     * (مالک دیگری از پروسهٔ PHP) حق خواندن ندارد → تست !-f در htaccess رد
     * می‌شود → درخواست به index.php می‌رسد → Laravel 404 می‌دهد.
     * تصاویر products چون از دیسک public (visibility=public) می‌روند سالم‌اند.
     *
     * این helper بعد از هر آپلود صدا زده می‌شود تا حتی اگر config:cache سرور
     * کهنه بماند (و visibility جدید را نخواند)، پرم‌ها قطعاً درست باشند.
     */
    function shop_make_upload_web_readable(string $relativePath): void
    {
        try {
            $uploadsRoot = public_path('uploads');
            $absolute = $uploadsRoot.'/'.ltrim($relativePath, '/');

            if (is_file($absolute)) {
                @chmod($absolute, 0644);
            }

            /* همهٔ پوشه‌های والدِ داخل uploads هم خواندنی شوند (0755) */
            $dir = dirname($absolute);
            while (is_dir($dir) && str_starts_with($dir, $uploadsRoot)) {
                @chmod($dir, 0755);

                if ($dir === $uploadsRoot) {
                    break;
                }

                $dir = dirname($dir);
            }
        } catch (Throwable $e) {
            /* شکست chmod هرگز آپلود را نبکند */
        }
    }
}

if (! function_exists('shop_heal_brands_upload_permissions')) {
    /**
     * فاز ۱۹۶ — خودترمیمی پرم فایل‌های «موجود» تصاویر برندها.
     *
     * فایل‌هایی که قبل از این فاز آپلود شده‌اند (0600/0700 private) با همین
     * helper قابل‌خواندنِ وب می‌شوند — بدون نیاز به دستور دستی روی سرور.
     * مالکِ فایل‌ها همان پروسهٔ PHP است، پس chmod همیشه موفق است.
     * در mount صفحهٔ برندها و فرم برند صدا زده می‌شود؛ اولین بازدید ادمین
     * تصاویر را برای front هم سالم می‌کند.
     */
    function shop_heal_brands_upload_permissions(): void
    {
        try {
            $dir = public_path('uploads/brands');

            if (! is_dir($dir)) {
                return;
            }

            @chmod($dir, 0755);

            foreach (glob($dir.'/*') ?: [] as $file) {
                if (is_file($file)) {
                    @chmod($file, 0644);
                }
            }
        } catch (Throwable $e) {
            /* هرگز صفحهٔ ادمین را نبکند */
        }
    }
}

/* =====================================================================
 * فاز ۲۲۷ — گروه‌های نمایش اسلایدر/بنر «بر اساس قالب فعال»
 * ---------------------------------------------------------------------
 * هر قالب، گروه‌های اسلایدر و بنر مخصوص خودش را در فایل کانفیگ
 * themes/{Theme}/config/general.php با کلیدهای sliderGroups /
 * bannerGroups / bannerGroupsPlace تعریف می‌کند (صفحه => لیست گروه).
 * پنل مدیریت (افزودن/ویرایش اسلایدر و بنر) باید فقط گروه‌های همان
 * قالب فعال را نشان دهد؛ مثلاً تم ویترین گروه‌هایی مثل
 * w04_two_banners دارد که در تم‌های دیگر معنا ندارند.
 * اگر قالبِ فعال این کلیدها را تعریف نکرده باشد (قالب‌های قدیمی)،
 * مدل‌ها به کاتالوگ ثابت قبلی خودشان fallback می‌کنند.
 * ===================================================================== */

if (! function_exists('theme_slider_groups')) {
    /**
     * گروه‌های نمایش اسلایدر از کانفیگ قالب فعال.
     * خروجی: [key => ['label' => .., 'size' => .., 'icon' => .., 'page' => ..]]
     */
    function theme_slider_groups(): array
    {
        $catalog = config('front.sliderGroups', []);

        if (! is_array($catalog) || $catalog === []) {
            return [];
        }

        $out = [];

        foreach ($catalog as $page => $items) {
            foreach ((array) $items as $item) {
                $key = is_array($item) ? ($item['group'] ?? null) : null;

                if (! $key || isset($out[$key])) {
                    continue;
                }

                /* ابعاد — از size ('890 * 1780') یا width/height */
                $size = (string) ($item['size'] ?? '');
                if ($size === '' && isset($item['width'], $item['height'])) {
                    $size = $item['width'].' * '.$item['height'];
                }
                $size = str_replace('*', '×', $size);

                $out[$key] = [
                    'label' => (string) ($item['name'] ?? $key),
                    'size'  => $size,
                    'icon'  => 'fa-image',
                    'page'  => (string) $page,
                ];

                /* فاز ۴ — فیلدهای شخصی‌سازی اختصاصی گروه (در صورت تعریف در تم).
                   هر تم می‌تواند برای هر گروه اسلایدر فهرست فیلدها را تعریف کند؛
                   با تیک‌خوردن گروه در فرم ادمین، همین فیلدها باز می‌شوند و مقادیرشان
                   در ستون JSON group_settings رکورد اسلایدر ذخیره می‌شود.
                   ساختار هر فیلد: ['key' =>, 'label' =>, 'type' => text|url|icon|textarea|select,
                                    'default' =>, 'section' => (عنوان بخش اختیاری),
                                    'options' => (برای select/icon)] */
                $fields = $item['fields'] ?? null;
                if (is_array($fields) && $fields !== []) {
                    $out[$key]['fields'] = array_values(array_filter($fields, 'is_array'));
                }

                /* گزینه‌های مجاز آیکون برای فیلدهای type=icon (اسپرایت i-* تم) */
                $iconOpts = $item['iconOptions'] ?? null;
                if (is_array($iconOpts) && $iconOpts !== []) {
                    $out[$key]['iconOptions'] = array_values($iconOpts);
                }
            }
        }

        return $out;
    }
}

if (! function_exists('theme_admin_pages')) {
    /**
     * فاز ۶ — صفحات اختصاصی پنل مدیریت قالب فعال.
     * ---------------------------------------------------------------------------
     * هر قالب می‌تواند با فایل «themes/{Theme}/config/AdminPages.php» (که سرویس‌
     * پروایدر قالب آن را در config('front.adminPages') می‌گذارد) صفحاتِ
     * امکاناتِ اضافهٔ خودش را به پنل ادمین اعلام کند. اپ برای هر صفحهٔ اعلام‌شده:
     *   • یک زیرمنو داخل گروه «امور ظاهری» می‌سازد (عنوان گروه از کلید menu)
     *   • یک مسیر + صفحهٔ کامل با فرم «آیتم‌های نامحدود» می‌سازد
     *   • مقادیر را در option با کلید «theme_page_{key}» ذخیره می‌کند
     * قالبی که این فایل را ندارد یا pages خالی است، خروجی این تابع [] است و
     * هیچ منو/مسیر/صفحه‌ای اضافه نمی‌شود (رفتار «نیست = هیچ»).
     *
     * خروجی: [
     *   'menu'  => ['title' =>, 'icon' =>],
     *   'pages' => [key => ['key','title','description','icon','route','option_key',
     *                       'entries' => ['label','fields',[...defaults]]]],
     * ]
     */
    function theme_admin_pages(): array
    {
        $catalog = config('front.adminPages', []);

        if (! is_array($catalog) || $catalog === [] || empty($catalog['pages'])) {
            return [];
        }

        $normalizeFields = static function ($fields): array {
            $out = [];
            foreach ((array) $fields as $field) {
                if (! is_array($field) || empty($field['key'])) {
                    continue;
                }
                $out[] = [
                    'key'         => (string) $field['key'],
                    'label'       => (string) ($field['label'] ?? $field['key']),
                    /* فاز ۱۰ — انواع جدید: product (چندکالا با جستجو) /
                       product_one (تک‌کالا با جستجو) / icon (انتخابگر آیکون
                       مختص قالب) / image (انتخابگر رسانه‌های سایت) */
                    'type'        => in_array($field['type'] ?? 'text', ['text', 'select', 'textarea', 'number', 'product', 'product_one', 'icon', 'image'], true) ? $field['type'] : 'text',
                    'placeholder' => (string) ($field['placeholder'] ?? ''),
                    'help'        => (string) ($field['help'] ?? ''),
                    'required'    => (bool) ($field['required'] ?? false),
                    'default'     => (string) ($field['default'] ?? ''),
                    'col'         => ($field['col'] ?? 'full') === 'half' ? 'half' : 'full',
                    'options'     => array_values(array_map(
                        static fn ($o) => is_array($o)
                            ? ['value' => (string) ($o['value'] ?? ''), 'title' => (string) ($o['title'] ?? '')]
                            : ['value' => (string) $o, 'title' => (string) $o],
                        (array) ($field['options'] ?? [])
                    )),
                ];
            }

            return $out;
        };

        $pages = [];

        foreach ((array) $catalog['pages'] as $page) {
            if (! is_array($page)) {
                continue;
            }

            $key = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string) ($page['key'] ?? ''));
            if ($key === '' || isset($pages[$key])) {
                continue;
            }

            $entries = is_array($page['entries'] ?? null) ? $page['entries'] : [];

            $pages[$key] = [
                'key'         => $key,
                'title'       => (string) ($page['title'] ?? $key),
                'description' => (string) ($page['description'] ?? ''),
                'icon'        => (string) ($page['icon'] ?? 'settings-2'),
                /* فاز ۱۴ — صفحات با رابط اختصاصی (ui=footer-links) به کامپوننت
                   مخصوص خودشان می‌روند؛ بقیه مثل قبل فرم عمومی آیتم‌ها */
                'ui'          => (string) ($page['ui'] ?? ''),
                'route'       => (($page['ui'] ?? '') === 'footer-links' && \Route::has('np.theme-footer-links.show'))
                    ? 'np.theme-footer-links.show'
                    : 'np.theme-page.show',
                'option_key'  => 'theme_page_'.$key,
                /* فاز ۱۲ — صفحات جفت‌شده: با هر «افزودن» N آیتم با هم ساخته
                   می‌شوند (نبرد بنچمارک NX-30 با ۲ = طرف ۱ + طرف ۲)؛ پیش‌فرض ۱ */
                'add_batch'   => max(1, (int) ($page['add_batch'] ?? 1)),
                'entries'     => [
                    'label'    => (string) ($entries['label'] ?? 'آیتم'),
                    'fields'   => $normalizeFields($entries['fields'] ?? []),
                    'defaults' => array_values(array_filter((array) ($entries['defaults'] ?? []), 'is_array')),
                ],
            ];
        }

        if ($pages === []) {
            return [];
        }

        $menu = is_array($catalog['menu'] ?? null) ? $catalog['menu'] : [];

        return [
            'menu'  => [
                'title' => (string) ($menu['title'] ?? 'امکانات قالب'),
                'icon'  => (string) ($menu['icon'] ?? 'sparkles'),
            ],
            'pages' => $pages,
        ];
    }
}

if (! function_exists('theme_admin_page')) {
    /**
     * یک صفحهٔ اختصاصی قالب با کلید — ناموجود = null (روت و فرم ۴۰۴ می‌دهند).
     */
    function theme_admin_page(?string $key): ?array
    {
        if ($key === null || $key === '') {
            return null;
        }

        return theme_admin_pages()['pages'][$key] ?? null;
    }
}

if (! function_exists('theme_admin_page_entries')) {
    /**
     * آیتم‌های ذخیره‌شدهٔ یک صفحهٔ اختصاصی قالب (JSON در جدول option).
     * خالی بودن ذخیره‌شده = آیتم‌های پیش‌فرض خود قالب؛ قالب بدون پیش‌فرض = [].
     */
    function theme_admin_page_entries(string $optionKey, array $defaults = []): array
    {
        $raw = option($optionKey, '');

        if (trim((string) $raw) !== '') {
            $decoded = json_decode((string) $raw, true);

            if (is_array($decoded)) {
                return array_values($decoded);
            }
        }

        return array_values($defaults);
    }
}

if (! function_exists('theme_banner_groups')) {
    /**
     * گروه‌های نمایش بنر از کانفیگ قالب فعال.
     * خروجی: [key => ['label' => .., 'size' => .., 'icon' => .., 'page' => ..]]
     */
    function theme_banner_groups(): array
    {
        $catalog = config('front.bannerGroups', []);

        if (! is_array($catalog) || $catalog === []) {
            return [];
        }

        $out = [];

        foreach ($catalog as $page => $items) {
            foreach ((array) $items as $item) {
                $key = is_array($item) ? ($item['group'] ?? null) : null;

                if (! $key || isset($out[$key])) {
                    continue;
                }

                $size = (string) ($item['size'] ?? '');
                if ($size === '' && isset($item['width'], $item['height'])) {
                    $size = $item['width'].' * '.$item['height'];
                }
                $size = str_replace('*', '×', $size);

                $out[$key] = [
                    'label' => (string) ($item['name'] ?? $key),
                    'size'  => $size,
                    'icon'  => 'fa-square',
                    'page'  => (string) $page,
                ];
            }
        }

        return $out;
    }
}

if (! function_exists('theme_banner_places')) {
    /**
     * موقعیت‌های نمایش بنر از کانفیگ قالب فعال (bannerGroupsPlace).
     * خروجی: [key => label]
     */
    function theme_banner_places(): array
    {
        $catalog = config('front.bannerGroupsPlace', []);

        if (! is_array($catalog) || $catalog === []) {
            return [];
        }

        $out = [];

        foreach ($catalog as $item) {
            $key = is_array($item) ? ($item['group'] ?? null) : null;

            if ($key && ! isset($out[$key])) {
                $out[$key] = (string) ($item['name'] ?? $key);
            }
        }

        return $out;
    }
}
