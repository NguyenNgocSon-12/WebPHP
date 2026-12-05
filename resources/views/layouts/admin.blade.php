<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · MOVE+ SPORT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-neutral-100" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#admin-content" class="sr-only z-[100] bg-white px-4 py-3 text-sm font-bold focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Chuyển đến nội dung</a>

    <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="sidebarOpen = false"></div>

    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-ink text-white transition-transform duration-200 lg:translate-x-0"
        :class="sidebarOpen && 'translate-x-0'"
    >
        <div class="flex h-20 items-center justify-between border-b border-neutral-800 px-6">
            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-black tracking-[-0.06em]">MOVE<span class="text-move-orange">+</span> <span class="text-xs tracking-[0.16em] text-neutral-500">ADMIN</span></a>
            <button type="button" class="inline-flex size-11 items-center justify-center lg:hidden" @click="sidebarOpen = false" aria-label="Đóng menu"><i data-lucide="x" class="size-5"></i></button>
        </div>
        <nav class="flex-1 overflow-y-auto p-4" aria-label="Điều hướng quản trị">
            <p class="px-3 py-3 text-[10px] font-bold tracking-[0.18em] text-neutral-600 uppercase">Vận hành</p>
            @php
                $adminNavigation = [
                    ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
                    ['route' => 'admin.products.index', 'active' => 'admin.products.*', 'label' => 'Sản phẩm', 'icon' => 'package'],
                    ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'label' => 'Danh mục', 'icon' => 'shapes'],
                    ['route' => 'admin.brands.index', 'active' => 'admin.brands.*', 'label' => 'Thương hiệu', 'icon' => 'tags'],
                    ['route' => 'admin.variants.index', 'active' => 'admin.variants.*', 'label' => 'Biến thể', 'icon' => 'boxes'],
                    ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'label' => 'Đơn hàng', 'icon' => 'clipboard-list'],
                ];
                if (auth()->user()->loai_tai_khoan === 'admin') {
                    $adminNavigation[] = ['route' => 'admin.accounts.index', 'active' => 'admin.accounts.*', 'label' => 'Tài khoản', 'icon' => 'users'];
                }
            @endphp
            <div class="grid gap-1">
                @foreach ($adminNavigation as $item)
                    <a href="{{ route($item['route']) }}" class="flex min-h-12 items-center gap-3 px-3 text-sm font-semibold transition-colors {{ request()->routeIs($item['active']) ? 'bg-move-orange text-white' : 'text-neutral-400 hover:bg-neutral-900 hover:text-white' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="size-5"></i>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
        <div class="border-t border-neutral-800 p-4">
            <a href="{{ route('home') }}" class="flex min-h-12 items-center gap-3 px-3 text-sm font-semibold text-neutral-400 hover:text-white"><i data-lucide="shopping-bag" class="size-5"></i>Về cửa hàng</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex min-h-12 w-full items-center gap-3 px-3 text-sm font-semibold text-neutral-400 hover:text-white"><i data-lucide="log-out" class="size-5"></i>Đăng xuất</button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-neutral-200 bg-white/95 px-4 backdrop-blur-md sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button" class="inline-flex size-11 items-center justify-center lg:hidden" @click="sidebarOpen = true" aria-label="Mở menu quản trị"><i data-lucide="menu" class="size-6"></i></button>
                <div>
                    <p class="text-xs font-semibold tracking-[0.14em] text-neutral-400 uppercase">MOVE+ Operations</p>
                    <p class="font-bold">@yield('page-title', 'Dashboard')</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" class="relative inline-flex size-11 items-center justify-center border border-neutral-200" aria-label="Thông báo"><i data-lucide="bell" class="size-5"></i><span class="absolute top-2 right-2 size-2 rounded-full bg-move-orange"></span></button>
                <div class="hidden items-center gap-3 border-l border-neutral-200 pl-4 sm:flex">
                    <span class="flex size-9 items-center justify-center bg-ink text-xs font-bold text-white">{{ mb_strtoupper(mb_substr(auth()->user()->employee?->ho_ten ?? auth()->user()->email, 0, 1)) }}</span>
                    <div><p class="text-sm font-bold">{{ auth()->user()->employee?->ho_ten ?? auth()->user()->email }}</p><p class="text-xs text-neutral-500">{{ auth()->user()->loai_tai_khoan === 'admin' ? 'Quản trị viên' : 'Nhân viên' }}</p></div>
                </div>
            </div>
        </header>

        <main id="admin-content" class="p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-6 flex items-center justify-between gap-4 border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
                    <span>{{ session('success') }}</span><i data-lucide="circle-check" class="size-5"></i>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-bold">Vui lòng kiểm tra lại:</p>
                    <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
