<?php

namespace Themes\VitrinTheme\src\Controllers;

use App\Models\Cart;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function show()
    {
        $city_id = auth()->check() && auth()->user()->address  ? auth()->user()->address->city_id : null;

        return view('front::carts.index', compact('city_id'));
    }

    public function store(Product $product, Request $request)
    {
        /*$request->validate([
            'quantity' => 'required|numeric|min:1',
        ]);*/
        $request->request->add(['quantity' => '1']);

        if ($product->isSinglePrice()) {
            // پیش‌فروش: اگر هیچ قیمت موجودی‌داری نیست، اولین قیمت منتشرشده
            $price = $product->getPrices()->first()
                ?? ($product->isPreOrder() ? $product->saleablePrices(true)->first() : null);
        } else {
            $request->validate([
                'price_id' => ['required', Rule::exists('prices', 'id')->where('product_id', $product->id)->where('deleted_at', null)]
            ]);

            $price = $product->prices()->find($request->price_id);

            // پیش‌فروش: فقط قیمت «منتشرشده» قابل پیش‌خرید است (محدودیت Price)
            if ($product->isPreOrder() && $price && ! $price->published) {
                $price = null;
            }
        }

        if (! $price) {
            return response(['status' => 'error', 'message' => 'قیمتی برای این محصول یافت نشد']);
        }


        // create or get user cart
        if (auth()->check()) {
            $cart = auth()->user()->getCart();
        } else {
            $cart_id = Cookie::get('cart_id');

            if (!$cart_id || !($cart = Cart::find($cart_id)) || $cart->user_id != null) {
                $cart = Cart::create([
                    'user_id' => null,
                ]);
            }

            Cookie::queue(Cookie::make('cart_id', $cart->id));
        }

        $cart_product = $cart->products()
            ->wherePivot('product_id', $product->id)
            ->wherePivot('price_id', $price->id)
            ->first();

        if (!$cart_product) {

            // /۸۱ — پیش‌فروش: عبور کنترل‌شده از گیت موجودی
            $stock_status = $product->isPreOrder()
                ? ['status' => true]
                : $price->hasStock($request->quantity);

            if (!$stock_status['status']) {
                return response(['status' => 'error', 'message' => $stock_status['message']]);
            }

            $cart->products()->attach([
                $product->id => [
                    'product_id' => $product->id,
                    'quantity'   => $request->quantity,
                    'price_id'   => $price->id
                ],
            ]);
        }
        else {

            if ($product->isDownload()) {
                return response([
                    'status' => 'error',
                    'message' => 'این فایل قبلا در سبد اضافه شده است'
                ]);
            }

            // /۸۱ — پیش‌فروش: تنها یک عدد از کالای پیش‌فروش مجاز است
            if ($product->isPreOrder()) {
                return response([
                    'status'  => 'error',
                    'message' => 'این کالا پیش‌فروش است و تنها یک عدد از آن قابل سفارش است'
                ]);
            }

            $stock_status = $price->hasStock($request->quantity + $cart_product->pivot->quantity);

            if (!$stock_status['status']) {
                return response(['status' => 'error', 'message' => $stock_status['message']]);
            }

            $cart->products()
                ->wherePivot('product_id', $product->id)
                ->wherePivot('price_id', $price->id)
                ->updateExistingPivot($product->id, [
                    'quantity' => $cart_product->pivot->quantity + $request->quantity
                ]);
        }

        /* فاز ۲۱۰ — شمارندهٔ دقیق سبد هم در پاسخ:
           قبلاً فقط HTML سبد کشویی برمی‌گشت و JS مجبور بود شمارندهٔ هدر را
           از داخل HTML حدس بزند (regex/شمارش گره‌ها)؛ در برخی حالت‌ها
           (کوکی/تمپلیت/ترتیب گره‌ها) این حدس غلط می‌شد و عدد روی آیکن
           سبد و آیتم‌های سایدبار به‌روز نمی‌شد. حالا cart_count صریح است. */
        return response([
            'status' => 'success',
            'cart_count' => $cart->products()->count(),
            'cart' => view('front::partials.cart')->with('render_cart', $cart)->render(),
        ]);
    }

    public function update(Request $request)
    {
        $cart = get_cart();

        $errors = [];

        foreach ($cart->products as $product) {

            $price     = $product->prices()->find($product->pivot->price_id);
            $quantity  = $request->input('product-' . $product->pivot->id);
            // /۸۱ — پیش‌فروش: بدون کنترل موجودی (فقط سقف یک عدد)
            $has_stock = $product->isPreOrder()
                ? ($product->pivot->quantity > 1 ? ['status' => false, 'message' => 'این کالا پیش‌فروش است و تنها یک عدد از آن قابل سفارش است'] : ['status' => true])
                : $price->hasStock($quantity, true);

            if (!$has_stock['status']) {
                $errors[] = $has_stock['message'];
            }
        }

        if (!empty($errors)) {
            /* پاسخ ای‌جکسی هم شکل قبلی (errors) را حفظ می‌کند.
               علاوه بر errors، وضعیت واقعی سبد (area/cart/cart_count)
               هم برمی‌گردد تا JS بعد از نمایش خطا، شمارشگر را به مقدار مجاز برگرداند
               و دیگر «عدد غلط روی صفحه بماند». */
            if ($request->ajax() || $request->wantsJson()) {
                return response(array_merge(
                    ['status' => 'error', 'errors' => $errors],
                    $this->ajaxPayload()
                ), 406);
            }
            return response(['errors' => $errors], 406);
        }

        foreach ($cart->products as $product) {
            $quantity = $request->input('product-' . $product->pivot->id);
            if ($quantity === '0') {
                DB::table('cart_product')->where('cart_id', $cart->id)->where('id', $product->pivot->id)->delete();
            } else if (intval($quantity) && $product->isPhysical() && $product->addableToCart()) {
                DB::table('cart_product')->where('cart_id', $cart->id)->where('id', $product->pivot->id)->update([
                    'quantity' => $quantity,
                ]);
            }
        }

        /* تغییرات سبد با AJAX و بدون رفرش صفحه:
           رندر مجدد ناحیهٔ سبد + سایدبار + سبد کشویی هدر */
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($this->ajaxPayload());
        }

        return response('success');
    }

    public function destroy($id)
    {
        $cart = get_cart();

        if ($cart) {
            DB::table('cart_product')->where('cart_id', $cart->id)->where('id', $id)->delete();
        }

        /* حذف محصول با AJAX و بدون رفرش صفحه */
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json($this->ajaxPayload());
        }

        return redirect()->route('front.cart');
    }

    /**
     * دادهٔ مشترک پاسخ‌های ای‌جکسی سبد خرید:
     * ناحیهٔ صفحهٔ سبد (آیتم‌ها یا حالت خالی) + سایدبار + سبد کشویی + شمارنده
     */
    private function ajaxPayload(): array
    {
        /* رابطهٔ products بعد از تغییرات باید تازه شود */
        $cart = get_cart();

        if ($cart) {
            $cart->unsetRelation('products');
            $cart->load('products');
        }

        $hasItems = $cart && $cart->products->count();

        return [
            'status'    => 'success',
            'cart_count' => $hasItems ? $cart->products->count() : 0,
            /* فاز ۲۳۵ — مبلغ نهایی لحظه‌ای برای نوار خرید موبایل (.m-cartbar) */
            'final_total' => $hasItems ? (int) $cart->finalPrice() : 0,
            /* ناحیهٔ اصلی صفحهٔ سبد — یا لیست یا حالت خالی */
            'area'      => $hasItems
                ? view('front::carts.partials.cart-page-area', ['cart' => $cart])->render()
                : view('front::carts.partials.cart-empty-area')->render(),
            /* سایدبار سفارش شما (در صفحهٔ سبد و پرداخت) */
            'sidebar'   => $hasItems
                ? view('front::carts.partials.checkout-sidebar', ['cart' => $cart])->render()
                : '',
            /* سبد کشویی هدر (سایدبار سمت چپ) */
            'cart'      => view('front::partials.cart', ['render_cart' => $cart])->render(),
        ];
    }
}
