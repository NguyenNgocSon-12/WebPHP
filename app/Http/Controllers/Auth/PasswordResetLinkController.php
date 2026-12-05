<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('customer.auth.forgot-password');
    }

    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        $status = Password::broker()->sendResetLink([
            'email' => $request->string('email')->toString(),
            'trang_thai' => 'hoat_dong',
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Liên kết đặt lại mật khẩu đã được gửi tới email của bạn.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Không tìm thấy tài khoản hoạt động với email này.']);
    }
}
