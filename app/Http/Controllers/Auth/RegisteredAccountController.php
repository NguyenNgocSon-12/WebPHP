<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterAccountRequest;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredAccountController extends Controller
{
    public function create(): View
    {
        return view('customer.auth.register');
    }

    public function store(RegisterAccountRequest $request): RedirectResponse
    {
        $account = DB::transaction(function () use ($request): Account {
            $account = Account::query()->create([
                'email' => $request->string('email')->lower()->toString(),
                'mat_khau' => $request->string('password')->toString(),
                'loai_tai_khoan' => 'khach_hang',
                'trang_thai' => 'hoat_dong',
            ]);

            $customer = $account->customer()->create([
                'ho_ten' => $request->string('name')->trim()->toString(),
                'so_dien_thoai' => $request->string('phone')->trim()->toString(),
            ]);

            $customer->cart()->create();

            return $account;
        });

        Auth::login($account);
        $request->session()->regenerate();

        return redirect()->route('profile.show');
    }
}
