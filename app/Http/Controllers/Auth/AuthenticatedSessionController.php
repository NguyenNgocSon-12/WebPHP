<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\Customer;
use App\Models\Employee;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('customer.auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $login = $request->string('login')->trim()->toString();
        $email = $this->resolveLoginEmail($login);

        if (! Auth::attempt([
            'email' => $email ?? '',
            'password' => $request->string('password')->toString(),
            'trang_thai' => 'hoat_dong',
        ])) {
            return back()->withErrors([
                'login' => 'Email, số điện thoại hoặc mật khẩu không chính xác.',
            ])->onlyInput('login');
        }

        $request->session()->regenerate();

        if (in_array($request->user()->loai_tai_khoan, ['admin', 'nhan_vien'], true)) {
            return redirect()->intended(route('admin.dashboard'));
        }

        // Khách đăng nhập thành công luôn về trang chủ.
        $request->session()->forget('url.intended');

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function resolveLoginEmail(string $login): ?string
    {
        if (filter_var($login, FILTER_VALIDATE_EMAIL) !== false) {
            return mb_strtolower($login);
        }

        $phone = PhoneNumber::normalize($login);

        if (! preg_match(PhoneNumber::PATTERN, $phone)) {
            return null;
        }

        $customerEmail = Customer::query()
            ->with('account')
            ->where('so_dien_thoai', $phone)
            ->first()
            ?->account
            ?->email;

        if ($customerEmail !== null) {
            return $customerEmail;
        }

        return Employee::query()
            ->with('account')
            ->where('so_dien_thoai', $phone)
            ->first()
            ?->account
            ?->email;
    }
}
