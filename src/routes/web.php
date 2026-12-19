<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Themes\NexusTheme\src\Controllers\AddressesController;
use Themes\NexusTheme\src\Controllers\ArticleController;
use Themes\NexusTheme\src\Controllers\BlogController;
use Themes\NexusTheme\src\Controllers\BrandController;
use Themes\NexusTheme\src\Controllers\CartController;
use Themes\NexusTheme\src\Controllers\CommentController;
use Themes\NexusTheme\src\Controllers\ContactController;
use Themes\NexusTheme\src\Controllers\DiscountController;
use Themes\NexusTheme\src\Controllers\FavoriteController;
use Themes\NexusTheme\src\Controllers\FormController;
use Themes\NexusTheme\src\Controllers\ImageController;
use Themes\NexusTheme\src\Controllers\MainController;
use Themes\NexusTheme\src\Controllers\LootboxController;
use Themes\NexusTheme\src\Controllers\NewsletterController;
use Themes\NexusTheme\src\Controllers\OrderController;
use Themes\NexusTheme\src\Controllers\PageController;
use Themes\NexusTheme\src\Controllers\PriceAlertController;
use Themes\NexusTheme\src\Controllers\ProductController;
use Themes\NexusTheme\src\Controllers\ReturnController;
use Themes\NexusTheme\src\Controllers\ReviewController;
use Themes\NexusTheme\src\Controllers\SitemapController;
use Themes\NexusTheme\src\Controllers\StockNotifyController;
use Themes\NexusTheme\src\Controllers\TicketController;
use Themes\NexusTheme\src\Controllers\UserController;
use Themes\NexusTheme\src\Controllers\UserHistoryController;
use Themes\NexusTheme\src\Controllers\VerifyController;
use Themes\NexusTheme\src\Controllers\WalletController;

// ------------------ Front Part Routes

Route::group(['as' => 'front.'], function () {
    // ------------------ PWA (فاز ۲۶۹)
    Route::get('/manifest.json', function () {
        return response()->view('front::pwa.manifest')->header('Content-Type', 'application/json');
    })->name('pwa.manifest');
    Route::get('/sw.js', function () {
        return response()->view('front::pwa.sw')->header('Content-Type', 'application/javascript; charset=utf-8');
    })->name('pwa.sw');

    // ------------------ MainController
    Route::get('/', [MainController::class, 'index'])->name('index');

    Route::get('/stores', [MainController::class, 'showStore'])->name('showStore');
    Route::get('/store/{seller}', [MainController::class, 'showSellerStore'])->name('showSellerStore');
    // ------------------ blogs
    Route::get('blog/search', [BlogController::class, 'search'])->name('blog.search');

    Route::prefix('blog')->group(function () {
        Route::get('', [BlogController::class, 'index'])->name('blog.index');

        // روت‌های اصلی
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

        // روت لایک مقاله
        Route::post('/articles/like', [ArticleController::class, 'likeToggle'])->name('articles.like');

        // روت‌های نظرات
        Route::prefix('/articles')->name('articles.comments.')->group(function () {
            Route::post('/{post}/comments', [ArticleController::class, 'commentStore'])->name('store');
            Route::post('/comments/reply', [ArticleController::class, 'commentReply'])->name('reply');
            Route::post('/comments/{comment}/like', [ArticleController::class, 'commentLike'])->name('like');
        });

        // ─── استوری‌ها (ویجت main-story تمپلیت ویترین) ───
        // لایک استوری = همان لایک پست (Post با تریت HasLikes)
        Route::post('stories/like', [ArticleController::class, 'likeToggle'])->name('setStoryLike');

        // فاز ۲۶۸ — رأی‌گیری نظرسنجی (AJAX)
        Route::post('poll/{widget}/vote', [ArticleController::class, 'pollVote'])->name('blog.poll.vote');
        // ردیابی «دیده‌شدن» و تعامل استوری — endpoint سبک JSON (بدون دیتابیس)
        Route::post('stories/seen', fn () => response()->json(['status' => 'ok']))->name('setStorySeen');
        Route::post('stories/interaction', fn () => response()->json(['status' => 'ok']))->name('setStoryInteraction');
    });

    //    Route::resource('blog/articles', ArticleController::class)->only(['index', 'show']);
    //    Route::get('blogs/category/{category}', [BlogController::class, 'category'])->name('blogs.category');
    //    Route::get('blogs/tag/{slug}', [BlogController::class, 'tag'])->name('blogs.tag');

    // ------------------ products

    /* فاز ۲۸۵ — روت مردهٔ get-stores-cached حذف شد: کلاس قدیمی
       App\Http\Controllers\Front\ProductController وجود ندارد؛ هر درخواست به آن
       ۵۰۰ با stack trace کامل (نشت مسیرهای سرور) می‌داد. مصرف‌کنندهٔ این روت
       در فرانت نیست — فرانت از POST product/get-stores استفاده می‌کند. */

    /* فاز ۲۸۵ — خط لولهٔ تصویر پاسخگو: /img/{preset}/{path}
       preset = [c]WxH — بدون c = scaleDown، با c = برش cover.
       کش دیسکی public/imgcache بعد از اولین تولید مستقیم (بدون PHP) سرو می‌شود. */


    Route::get('img/{preset}/{path}', [ImageController::class, 'resize'])
        ->where(['preset' => '[cCc]?\d{1,4}x\d{1,4}', 'path' => '.+'])
        ->name('img.resize');

    Route::get('search/category/{category}', [ProductController::class, 'category'])->name('products.category');
    Route::get('search/category-products/{category}', [ProductController::class, 'categoryProducts'])->name('products.category-products');
    Route::get('search/category-specials/{category}', [ProductController::class, 'categorySpecials'])->name('products.category-specials');

    Route::get('product/specials', [ProductController::class, 'specials'])->name('products.specials');
    Route::get('product/discount', [ProductController::class, 'discount'])->name('products.discount');
    Route::get('product/{product}/prices', [ProductController::class, 'prices'])->name('products.prices');
    Route::get('product/compare/{product1}/{product2?}/{product3?}', [ProductController::class, 'compare'])->name('products.compare');
    Route::post('product/compare', [ProductController::class, 'similarCompare'])->name('products.similar-compare');
    Route::get('products/{price}/priceChart', [ProductController::class, 'priceChart'])->name('products.priceChart');
    Route::get('products/reviews/getComments', [ProductController::class, 'getCommentsAjax'])->name('products.getComments');
    Route::get('products/questions/getQuestions', [ProductController::class, 'getQuestionAjax'])->name('products.getQuestions');
    Route::post('product/get-stores', [ProductController::class, 'get_stores'])->name('products.get_stores');
    Route::get('p/{id}', [ProductController::class, 'shortLink'])->name('products.shortLink');
    Route::get('product/{product}', [ProductController::class, 'show'])->name('products.show');

    // FIX مقیاس: rate-limit فقط در محیط production اعمال می‌شود (در تست/محیط تست محدود نیست)
    Route::get('search', [ProductController::class, 'index'])
        ->middleware(array_filter([production_throttle('front-search')]))
        ->name('products.index');
    Route::post('search', [ProductController::class, 'ajax_search'])
        ->middleware(array_filter([production_throttle('front-ajax-search')]))
        ->name('products.ajax_search');

    // جستجوی لحظه‌ای پیشرفتهٔ هدر (محصولات + دسته‌بندی + برند؛ JSON + کش)
    Route::get('search/suggest', [ProductController::class, 'suggest'])
        ->middleware(array_filter([production_throttle('front-suggest')]))
        ->name('products.suggest');

    // ------------------ cart
    Route::get('cart', [CartController::class, 'show'])->name('cart');
    Route::post('cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::put('cart', [CartController::class, 'update']);
    Route::delete('cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::post('stock-notify', [StockNotifyController::class, 'store']);

    /* فاز ۸ — جعبهٔ شانس ویجت NX-20: برد جایزه با محدودیت روزانهٔ
       سمت سرور (هر بازدیدکننده روزی یک‌بار) — انتخاب وزن‌دار جوایز
       صفحهٔ امکانات قالب فقط اینجا انجام می‌شود. */
    Route::post('nx/lootbox/claim', [LootboxController::class, 'claim'])
        ->name('nx-loot.claim')->middleware('throttle:30,1');

    // -----------------: هشدار کاهش قیمت
    Route::post('price-alert', [PriceAlertController::class, 'store'])->name('price-alert.store');
    Route::delete('price-alert', [PriceAlertController::class, 'destroy'])->name('price-alert.destroy');

    // ------------------forms
    Route::get('form/{form}', [FormController::class, 'show'])->name('form.show');
    Route::post('form/submit/{form}', [FormController::class, 'submit'])->name('form.submit');

    // ------------------ pages
    Route::get('pages/{page}', [PageController::class, 'show'])->name('pages.show');

    // ------------------ brands
    Route::get('brands/{brand}', [BrandController::class, 'show'])->name('brands.show');

    // ------------------ Sitemap Routes ------------------
    Route::prefix('sitemap')->name('sitemap.')->group(function () {

        // فایل اصلی sitemap.xml
        Route::get('/xml', [SitemapController::class, 'index'])->name('index');
        Route::get('/', [SitemapController::class, 'index']); // alias

        // Sitemap محصولات (با صفحه‌بندی)
        Route::get('products-{page}.xml', [SitemapController::class, 'products'])->name('products');
        Route::get('products.xml', [SitemapController::class, 'products'])->name('products.first');

        // Sitemap مقالات (با صفحه‌بندی)
        Route::get('articles-{page}.xml', [SitemapController::class, 'articles'])->name('articles');
        Route::get('articles.xml', [SitemapController::class, 'articles'])->name('articles.first');

        // Sitemap صفحات استاتیک
        Route::get('statics.xml', [SitemapController::class, 'statics'])->name('statics');

        // Sitemap دسته‌بندی‌ها
        Route::get('product_categories.xml', [SitemapController::class, 'productCategories'])->name('product_categories');
        Route::get('article_categories.xml', [SitemapController::class, 'articleCategories'])->name('article_categories');

        // Sitemap برچسب‌ها (تگ‌ها)
        Route::get('product_tags.xml', [SitemapController::class, 'productTags'])->name('product_tags');
        Route::get('article_tags.xml', [SitemapController::class, 'articleTags'])->name('article_tags');

        // Sitemap برندها
        Route::get('brands.xml', [SitemapController::class, 'brands'])->name('brands');

        // Sitemap صفحات
        Route::get('pages.xml', [SitemapController::class, 'pages'])->name('pages');

        // Sitemap فرم‌ها
        Route::get('forms.xml', [SitemapController::class, 'forms'])->name('forms');

        // Sitemap فروشگاه‌ها
        Route::get('stores.xml', [SitemapController::class, 'stores'])->name('stores');

        // تولید دستی همه sitemap ها
        Route::get('generate', [SitemapController::class, 'generateAll'])->name('generate');
    });

    // مسیر مستقیم sitemap.xml (برای گوگل)
    Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');

    // ------------------ contacts
    Route::resource('contact', ContactController::class)->only(['index', 'store']);

    // ------------------ orders
    Route::any('orders/payment/callback/{gateway}', [OrderController::class, 'verify'])->name('orders.verify');

    // ------------------ wallet
    Route::any('wallet/payment/callback/{gateway}', [WalletController::class, 'verify'])->name('wallet.verify');

    // ------------------ authentication required
    Route::group(['middleware' => ['auth', 'verified', 'CheckPasswordChange']], function () {

        // ------------------ MainController

        Route::get('checkout', [MainController::class, 'checkout'])->name('checkout');
        Route::get('checkout-prices', [MainController::class, 'getPrices'])->name('checkout.prices');
        Route::get('/checkout/delivery-dates', [MainController::class, 'getDeliveryDatesAjax'])->name('checkout.delivery-dates');
        Route::get('orderResultInfo/{order}', [MainController::class, 'orderResultInfo'])->name('orderResultInfo');
        // ------------------ discount
        Route::post('discount', [DiscountController::class, 'store'])->name('discount.store');
        Route::delete('discount', [DiscountController::class, 'destroy'])->name('discount.destroy');

        // ------------------ orders
        // تم — نام‌گذاری resourceها با نام‌های کوتاه (front.orders.* و…)
        // چون ویوهای تم و کدهای هسته (مثل Listenerهای سفارش) با همین نام‌ها صدا می‌زنند
        Route::resource('profile/orders', OrderController::class)->names('orders');
        Route::get('profile/orders/pay/{order}', [OrderController::class, 'pay'])->name('orders.pay');
        Route::get('profile/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
        // ------------------ wallet
        Route::post('profile/wallet/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');
        Route::resource('profile/wallet', WalletController::class)->only(['index', 'store', 'show'])->names('wallet');

        Route::get('profile/notifications', [UserController::class, 'notifications'])->name('notifications.index');
        Route::post('profile/notifications/mark-as-read', [UserController::class, 'markAsRead'])->name('notifications.mark-as-read');
        Route::get('profile/messages', [UserController::class, 'messages'])->name('messages.index');
        Route::get('profile/messages/show/{message}', [UserController::class, 'messages_show'])->name('messages.show');

        // ─── : امکان «معرفی افراد» به پکیج باشگاه مشتریان منتقل شد ───
        // لینک‌های قدیمی /profile/referrals به صفحهٔ معرفی دوستان پکیج هدایت می‌شوند
        // (اگر پکیج/امکان خاموش باشد، خود صفحهٔ پکیج با پیام مناسب ریدایرکت می‌کند).
        // Route::get('profile/referrals', [UserController::class, 'referrals'])->name('user.referrals.index');
        Route::get('profile/referrals', fn () => redirect()->to('/profile/club/referrals'))->name('user.referrals.index');

        // ------------------ user
        Route::get('profile', [UserController::class, 'profile'])->name('user.profile');
        Route::get('profile/edit-profile', [UserController::class, 'editProfile'])->name('user.profile.edit');
        Route::put('profile', [UserController::class, 'update_profile'])->name('user.profile.update');
        Route::get('profile/change-password', [UserController::class, 'changePassword'])->name('user.password');
        Route::put('profile/change-password', [UserController::class, 'updatePassword'])->name('user.password.update');

        Route::group(['middleware' => ['EnsureForceChange']], function () {
            Route::get('profile/force-change-password', [UserController::class, 'forceChangePassword'])->name('user.force-change-password');
            Route::post('profile/force-change-password', [UserController::class, 'forceUpdatePassword'])->name('user.force-update-password');
        });

        // ------------------ products
        Route::get('products/{price}/download', [ProductController::class, 'download'])->name('products.download');
        Route::post('products/{product}/comments', [ProductController::class, 'comments'])->name('product.comments');

        // ------------------ blogs
        Route::post('blogs/{post}/comments', [BlogController::class, 'comments'])->name('post.comments');

        // ------------------ favorites
        Route::resource('profile/favorites', FavoriteController::class)->only(['index', 'store', 'destroy'])->names('favorites');

        // ------------------ addresses
        Route::resource('profile/addresses', AddressesController::class)->only(['index', 'store', 'destroy', 'show', 'update'])->names('addresses');
        Route::get('profile/addresses/active/{address}', [AddressesController::class, 'active_address'])->name('addresses.active');

        // ------------------ user-history
        Route::get('profile/user-history', [UserHistoryController::class, 'index'])->name('user.user-history');
        Route::delete('profile/user-history', [UserHistoryController::class, 'destroy'])->name('user.user-history.delete');

        // ------------------ comments
        Route::resource('profile/comments', CommentController::class)->only(['index', 'store', 'destroy'])->names('comments');
        // ------------------ tickets
        Route::resource('profile/tickets', TicketController::class)->except(['destroy'])->names('tickets');

        Route::prefix('profile/returns')->name('returns.')->middleware(['auth', 'verified'])->group(function () {
            Route::get('/', [ReturnController::class, 'index'])->name('index');
            Route::get('/create/{order}/{orderItem}', [ReturnController::class, 'create'])->name('create');
            Route::post('/create/{order}/{orderItem}', [ReturnController::class, 'store'])->name('store');
            Route::get('/{returnRequest}', [ReturnController::class, 'show'])->name('show');
            Route::post('/{returnRequest}/cancel', [ReturnController::class, 'cancel'])->name('cancel');
            // مشتری ثبت می‌کند که محصول را ارسال کرده
            Route::post('/{returnRequest}/mark-shipped', [ReturnController::class, 'markShipped'])->name('mark_shipped');
        });

        // ------------------ reviews

        Route::resource('reviews', ReviewController::class)->only(['store', 'index']);
        Route::get('reviews/{product}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::post('reviews/{review}/like', [ReviewController::class, 'like'])->name('reviews.like');
        Route::post('reviews/{review}/dislike', [ReviewController::class, 'dislike'])->name('reviews.dislike');

        // ------------------ question-answer
        Route::post('comments/{comment}/like', [ProductController::class, 'like'])->name('comments.like');
        Route::post('comments/{comment}/dislike', [ProductController::class, 'dislike'])->name('comments.dislike');

        // unsubscribe newsletter
        Route::get('newsletter/unsubscribe/{id}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

    });

    // subscribe newsletter
    Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

    // ------------------ verify user routes
    Route::group(['middleware' => ['auth', 'notVerified', 'CheckPasswordChange']], function () {
        Route::get('verify', [VerifyController::class, 'showVerify'])->name('verify.showVerify');
        Route::post('verify', [VerifyController::class, 'verifyCode'])->name('verify.verifyCode')->middleware('throttle:15,1');
        Route::get('change-username', [VerifyController::class, 'showChangeUsername'])->name('verify.showChangeUsername');
        Route::post('change-username', [VerifyController::class, 'changeUsername'])->name('verify.changeUsername');
    });

    Route::post('/login', [UserController::class, 'Check_Mobile_Email'])->name('user.CheckMobileEmail');
    Route::get('/login/password', [UserController::class, 'ShowPasswordForm'])->name('user.CheckMobileEmailPassword');
    Route::post('/login/password/checkCodeRegister', [UserController::class, 'Register_Mobile'])->name('user.Register_Mobile');
    Route::post('/login/CheckPassword', [UserController::class, 'CheckPassword'])->name('user.CheckPassword');
    Route::get('/welcome', [UserController::class, 'welcome'])->name('user.welcome');

});
// get auth user in 404 page
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
