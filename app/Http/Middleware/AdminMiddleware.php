<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra nếu người dùng đã đăng nhập và có role là 'admin'
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request); // Cho phép truy cập
        }

        // Nếu không phải admin → từ chối truy cập
        abort(403, 'Bạn không có quyền truy cập trang này.');
    }
}
