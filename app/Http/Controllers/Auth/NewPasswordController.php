<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('customer.auth.reset-password', [
            'request' => $request,
            'token' => $token,
        ]);
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::broker()->reset(
            [
                ...$request->only('email', 'password', 'password_confirmation', 'token'),
                'trang_thai' => 'hoat_dong',
            ],
            function (Account $account, string $password): void {
                $account->forceFill([
                    'mat_khau' => $password,
                    'ma_ghi_nho' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Mật khẩu của bạn đã được đặt lại thành công.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.']);
    }
}
