@extends('layouts.storefront')

@section('title', 'Quên mật khẩu | MOVE+ SPORT')

@section('content')
    <section class="grid min-h-[42rem] lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-ink lg:block">
            <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1300&q=88" alt="Vận động viên trên sân tập" class="absolute inset-0 size-full object-cover opacity-70" width="1000" height="1100">
            <div class="absolute inset-0 flex items-end p-10 text-white"><p class="max-w-lg text-5xl leading-[0.9] font-black tracking-[-0.055em] uppercase">Khôi phục tài khoản của bạn.</p></div>
        </div>
        <div class="flex items-center justify-center px-4 py-16 sm:px-8">
            <div class="w-full max-w-md">
                <p class="eyebrow">MOVE+ Member</p>
                <h1 class="mt-5 text-4xl font-black tracking-[-0.045em] uppercase">Quên mật khẩu</h1>
                <p class="mt-3 text-sm leading-6 text-neutral-500">Nhập địa chỉ email đăng ký tài khoản của bạn. Chúng tôi sẽ gửi liên kết đặt lại mật khẩu qua email.</p>
                <form novalidate method="POST" action="{{ route('password.email') }}" class="mt-8 grid gap-5">
                    @csrf
                    <div>
                        <label for="forgot-email" class="field-label">Email</label>
                        <input id="forgot-email" name="email" type="email" value="{{ old('email') }}" required class="input-field" autocomplete="email" placeholder="you@example.com">

                        @error('email')
                            <p data-error-for="email" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror

                    </div>
                    <button type="submit" class="btn-primary w-full">Gửi liên kết đặt lại <i data-lucide="arrow-right" class="size-4"></i></button>
                </form>
                <p class="mt-7 text-center text-sm text-neutral-500">Đã nhớ mật khẩu? <a href="{{ route('login') }}" class="font-bold text-ink underline underline-offset-4">Quay lại đăng nhập</a></p>
            </div>
        </div>
    </section>
@endsection
