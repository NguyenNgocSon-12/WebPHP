@extends('layouts.storefront')

@section('title', 'Đăng nhập | MOVE+ SPORT')

@section('content')
    <section class="grid min-h-[42rem] lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-ink lg:block">
            <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1300&q=88" alt="Vận động viên trên sân tập" class="absolute inset-0 size-full object-cover opacity-70" width="1000" height="1100">
            <div class="absolute inset-0 flex items-end p-10 text-white"><p class="max-w-lg text-5xl leading-[0.9] font-black tracking-[-0.055em] uppercase">Tiếp tục hành trình của bạn.</p></div>
        </div>
        <div class="flex items-center justify-center px-4 py-16 sm:px-8">
            <div class="w-full max-w-md">
                <p class="eyebrow">MOVE+ Member</p>
                <h1 class="mt-5 text-4xl font-black tracking-[-0.045em] uppercase">Chào mừng trở lại</h1>
                <p class="mt-3 text-sm leading-6 text-neutral-500">Đăng nhập để xem hồ sơ và lịch sử đơn hàng của bạn.</p>
                <form novalidate method="POST" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
                    @csrf
                    <div>
                        <label for="login-identifier" class="field-label">Email hoặc số điện thoại</label>
                        <input id="login-identifier" name="login" type="text" value="{{ old('login') }}" required class="input-field" autocomplete="username" placeholder="you@example.com hoặc 0912345678">
                        @error('login')
                            <p data-error-for="login" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div x-data="{ visible: false }">
                        <div class="flex items-center justify-between">
                            <label for="login-password" class="field-label">Mật khẩu</label>
                            <a href="{{ route('password.request') }}" class="mb-2 text-xs font-bold text-move-orange underline underline-offset-4 hover:text-ink">Quên mật khẩu?</a>
                        </div>
                        <div class="relative"><input id="login-password" name="password" :type="visible ? 'text' : 'password'" required class="input-field pr-12" autocomplete="current-password"><button type="button" class="absolute top-1/2 right-1 inline-flex size-10 -translate-y-1/2 items-center justify-center" @click="visible = !visible" :aria-label="visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"><i x-show="!visible" data-lucide="eye" class="size-5"></i><i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i></button></div>

                        @error('password')
                            <p data-error-for="password" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror

                    </div>
                    <button type="submit" class="btn-primary w-full">Đăng nhập <i data-lucide="arrow-right" class="size-4"></i></button>
                </form>
                <p class="mt-7 text-center text-sm text-neutral-500">Chưa có tài khoản? <a href="{{ route('register') }}" class="font-bold text-ink underline underline-offset-4">Đăng ký ngay</a></p>
            </div>
        </div>
    </section>
@endsection
