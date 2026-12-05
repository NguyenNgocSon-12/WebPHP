<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountActive
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra cả phiên đã đăng nhập, không chỉ lúc nhập mật khẩu.
        if ($request->user() !== null && $request->user()->trang_thai !== 'hoat_dong') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.',
            ]);
        }

        return $next($request);
    }
}
