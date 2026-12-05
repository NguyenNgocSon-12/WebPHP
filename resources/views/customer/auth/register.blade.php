@extends('layouts.storefront')

@section('title', 'Đăng ký | MOVE+ SPORT')

@section('content')
    <section class="site-container grid min-h-[44rem] items-center gap-12 py-14 lg:grid-cols-[0.8fr_1.2fr] lg:py-20">
        <div>
            <p class="eyebrow">Thành viên MOVE+</p>
            <h1 class="mt-6 text-5xl leading-[0.9] font-black tracking-[-0.06em] uppercase sm:text-6xl">Tạo tài khoản.<br><span class="text-move-orange">Giữ nhịp tiến lên.</span></h1>
            <ul class="mt-8 grid gap-4 text-sm text-neutral-600">
                <li class="flex gap-3"><i data-lucide="check" class="size-5 text-move-orange"></i>Theo dõi trạng thái đơn hàng</li>
                <li class="flex gap-3"><i data-lucide="check" class="size-5 text-move-orange"></i>Lưu size và lựa chọn yêu thích</li>
                <li class="flex gap-3"><i data-lucide="check" class="size-5 text-move-orange"></i>Nhận ưu đãi thành viên sớm</li>
            </ul>
        </div>
        <div class="border border-line bg-white p-5 sm:p-8">
            <form novalidate method="POST" action="{{ route('register.store') }}" class="grid gap-5 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label for="register-name" class="field-label">Họ và tên</label>
                    <input id="register-name" name="name" value="{{ old('name') }}" required class="input-field" autocomplete="name">
                    @error('name')
                        <p data-error-for="name" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="register-email" class="field-label">Email</label>
                    <input id="register-email" name="email" type="email" value="{{ old('email') }}" required class="input-field" autocomplete="email">
                    @error('email')
                        <p data-error-for="email" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="register-phone" class="field-label">Số điện thoại</label>
                    <input id="register-phone" name="phone" type="tel" value="{{ old('phone') }}" required class="input-field" autocomplete="tel" placeholder="0912345678 hoặc +84 912 345 678">
                    @error('phone')
                        <p data-error-for="phone" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <div x-data="{ visible: false }" class="sm:col-span-2">
                    <label for="register-password" class="field-label">Mật khẩu</label>
                    <div class="relative"><input id="register-password" name="password" :type="visible ? 'text' : 'password'" required minlength="8" class="input-field pr-12" autocomplete="new-password"><button type="button" class="absolute top-1/2 right-1 inline-flex size-10 -translate-y-1/2 items-center justify-center" @click="visible = !visible" :aria-label="visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"><i x-show="!visible" data-lucide="eye" class="size-5"></i><i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i></button></div>

                    @error('password')
                        <p data-error-for="password" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror

                </div>
                <div x-data="{ visible: false }" class="sm:col-span-2">
                    <label for="register-password-confirmation" class="field-label">Xác nhận mật khẩu</label>
                    <div class="relative">
                        <input id="register-password-confirmation" name="password_confirmation" :type="visible ? 'text' : 'password'" required class="input-field pr-12" autocomplete="new-password">
                        <button type="button" class="absolute top-1/2 right-1 inline-flex size-10 -translate-y-1/2 items-center justify-center" @click="visible = !visible" :aria-label="visible ? 'Ẩn mật khẩu xác nhận' : 'Hiện mật khẩu xác nhận'" :aria-pressed="visible" aria-controls="register-password-confirmation">
                            <i x-show="!visible" data-lucide="eye" class="size-5"></i>
                            <i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p data-error-for="password_confirmation" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="flex items-start gap-3 text-sm leading-6"><input name="terms" value="1" type="checkbox" required class="mt-1 size-4 shrink-0 accent-move-orange">Tôi đồng ý với điều khoản sử dụng và chính sách bảo mật.</label>
                    @error('terms')
                        <p data-error-for="terms" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn-primary w-full sm:col-span-2">Tạo tài khoản <i data-lucide="arrow-right" class="size-4"></i></button>
            </form>
            <p class="mt-6 text-center text-sm text-neutral-500">Đã có tài khoản? <a href="{{ route('login') }}" class="font-bold text-ink underline underline-offset-4">Đăng nhập</a></p>
        </div>
    </section>
@endsection
