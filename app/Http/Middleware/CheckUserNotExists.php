<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

class CheckUserNotExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $users_count = Admin::count();
        } catch (\Throwable $e) {
            /*
             * فاز ۲۵۳ — جدول admins هنوز ساخته نشده (نصب ناتمام/قطع وسط کار).
             * قبلاً QueryException خام (۵۰۰) می‌داد؛ حالا به نصب‌کننده برمی‌گردیم
             * تا نصب ادامه پیدا کند — بعد از نصب کامل، این صفحه دوباره به‌کار
             * خودش (ثبت‌نام مدیر/۴۰۴ پس از وجود مدیر) برمی‌گردد.
             */
            return redirect('/install');
        }

        if ($users_count) {
            abort(404);
        }

        return $next($request);
    }
}
