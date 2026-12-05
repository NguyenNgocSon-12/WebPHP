@extends('layouts.storefront')

@section('title', 'Hồ sơ | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Tài khoản" title="Hồ sơ của tôi" description="Thông tin thành viên MOVE+ của bạn." />
    <section class="site-container grid gap-8 py-10 sm:py-14 lg:grid-cols-[15rem_minmax(0,1fr)]">
        <nav class="border-b border-line pb-5 lg:border-r lg:border-b-0 lg:pr-6" aria-label="Điều hướng tài khoản">
            <a href="{{ route('profile.show') }}" class="flex min-h-12 items-center gap-3 border-l-4 border-move-orange bg-bone px-4 text-sm font-bold"><i data-lucide="circle-user-round" class="size-5"></i>Hồ sơ</a>
            <a href="{{ route('orders.index') }}" class="flex min-h-12 items-center gap-3 border-l-4 border-transparent px-4 text-sm font-semibold text-neutral-600 hover:text-ink"><i data-lucide="package" class="size-5"></i>Đơn hàng</a>
            <a href="{{ route('favorites.index') }}" class="flex min-h-12 items-center gap-3 border-l-4 border-transparent px-4 text-sm font-semibold text-neutral-600 hover:text-ink"><i data-lucide="heart" class="size-5"></i>Yêu thích</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-5">@csrf<button type="submit" class="flex min-h-12 w-full items-center gap-3 border-l-4 border-transparent px-4 text-sm font-semibold text-neutral-600 hover:text-ink"><i data-lucide="log-out" class="size-5"></i>Đăng xuất</button></form>
        </nav>
        <div class="max-w-3xl border border-line bg-white p-5 sm:p-8">
            <div class="flex items-center gap-4 border-b border-line pb-6"><span class="flex size-16 items-center justify-center bg-ink text-xl font-black text-white">{{ mb_strtoupper(mb_substr(auth()->user()->customer?->ho_ten ?? auth()->user()->email, 0, 1)) }}</span><div><h2 class="text-xl font-bold">{{ auth()->user()->customer?->ho_ten ?? auth()->user()->email }}</h2><p class="text-sm text-neutral-500">Thành viên MOVE+</p></div></div>
            <dl class="mt-7 grid gap-6 sm:grid-cols-2">
                <div><dt class="text-sm text-neutral-500">Email</dt><dd class="mt-1 font-semibold">{{ auth()->user()->email }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Số điện thoại</dt><dd class="mt-1 font-semibold">{{ auth()->user()->customer?->so_dien_thoai ?? 'Chưa cập nhật' }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Loại tài khoản</dt><dd class="mt-1 font-semibold">{{ auth()->user()->loai_tai_khoan }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Trạng thái</dt><dd class="mt-1 font-semibold text-emerald-700">Hoạt động</dd></div>
            </dl>
        </div>
    </section>
@endsection
