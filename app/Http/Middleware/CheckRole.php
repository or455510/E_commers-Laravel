<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
          // هنا يمكنك إضافة منطق التحقق الخاص بك
        if (Auth::user() && Auth::user()->role !== 'admin' && Auth::user()->role !== 'sale') {
            // إذا لم يكن المستخدم مسؤولًا، يمكنك إعادة توجيهه أو إظهار رسالة خطأ
            return redirect('/')->with('error', 'ليس لديك صلاحية الوصول إلى هذه الصفحة.');

        }
        // إذا كان المستخدم مسؤولًا، استمر في الطلب
        return $next($request);
    }
}
