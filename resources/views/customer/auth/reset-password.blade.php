@extends('layouts.storefront')

@section('title', 'Đặt lại mật khẩu | MOVE+ SPORT')

@section('content')
    <section class="grid min-h-[42rem] lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-ink lg:block">
            <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1300&q=88" alt="Vận động viên trên sân tập" class="absolute inset-0 size-full object-cover opacity-70" width="1000" height="1100">
            <div class="absolute inset-0 flex items-end p-10 text-white"><p class="max-w-lg text-5xl leading-[0.9] font-black tracking-[-0.055em] uppercase">Tạo mật khẩu mới.</p></div>
        </div>
        <div class="flex items-center justify-center px-4 py-16 sm:px-8">
            <div class="w-full max-w-md">
                <p class="eyebrow">MOVE+ Member</p>
                <h1 class="mt-5 text-4xl font-black tracking-[-0.045em] uppercase">Đặt lại mật khẩu</h1>
                <p class="mt-3 text-sm leading-6 text-neutral-500">Nhập mật khẩu mới cho tài khoản của bạn để tiếp tục đăng nhập.</p>
                <form novalidate method="POST" action="{{ route('password.store') }}" class="mt-8 grid gap-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div>
                        <label for="reset-email" class="field-label">Email</label>
                        <input id="reset-email" name="email" type="email" value="{{ old('email', $request->string('email')->toString()) }}" required class="input-field" autocomplete="email">

                        @error('email')
                            <p data-error-for="email" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror


                        @error('token')
                            <p data-error-for="token" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror

                    </div>
                    <div x-data="{ visible: false }">
                        <label for="reset-password" class="field-label">Mật khẩu mới</label>
                        <div class="relative">
                            <input id="reset-password" name="password" :type="visible ? 'text' : 'password'" required minlength="8" class="input-field pr-12" autocomplete="new-password">
                            <button type="button" class="absolute top-1/2 right-1 inline-flex size-10 -translate-y-1/2 items-center justify-center" @click="visible = !visible" :aria-label="visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'">
                                <i x-show="!visible" data-lucide="eye" class="size-5"></i>
                                <i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i>
                            </button>
                        </div>

                        @error('password')
                            <p data-error-for="password" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror

                    </div>
                    <div x-data="{ visible: false }">
                        <label for="reset-password-confirmation" class="field-label">Xác nhận mật khẩu mới</label>
                        <div class="relative">
                            <input id="reset-password-confirmation" name="password_confirmation" :type="visible ? 'text' : 'password'" required class="input-field pr-12" autocomplete="new-password">
                            <button type="button" class="absolute top-1/2 right-1 inline-flex size-10 -translate-y-1/2 items-center justify-center" @click="visible = !visible" :aria-label="visible ? 'Ẩn mật khẩu xác nhận' : 'Hiện mật khẩu xác nhận'" :aria-pressed="visible" aria-controls="reset-password-confirmation">
                                <i x-show="!visible" data-lucide="eye" class="size-5"></i>
                                <i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i>
                            </button>
                        </div>

                        @error('password_confirmation')
                            <p data-error-for="password_confirmation" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror

                    </div>
                    <button type="submit" class="btn-primary w-full">Cập nhật mật khẩu <i data-lucide="arrow-right" class="size-4"></i></button>
                </form>
                <p class="mt-7 text-center text-sm text-neutral-500"><a href="{{ route('login') }}" class="font-bold text-ink underline underline-offset-4">Quay lại đăng nhập</a></p>
            </div>
        </div>
    </section>
@endsection
