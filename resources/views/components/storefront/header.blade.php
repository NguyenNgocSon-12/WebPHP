@php
    $activeSection = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('products.index') && request('q') === 'chạy bộ' => 'running',
        request()->routeIs('products.index') && (array) request('categories', request('category') ? [request('category')] : []) === ['Quần áo thể thao'] => 'apparel',
        request()->routeIs('products.index') && request('sort') === 'newest' => 'newest',
        request()->routeIs('products.*') => 'products',
        default => null,
    };
    $navigation = [
        ['key' => 'home', 'label' => 'Trang chủ', 'url' => route('home')],
        ['key' => 'products', 'label' => 'Sản phẩm', 'url' => route('products.index')],
        ['key' => 'running', 'label' => 'Chạy bộ', 'url' => route('products.index', ['q' => 'chạy bộ'])],
        ['key' => 'apparel', 'label' => 'Trang phục', 'url' => route('products.index', ['category' => 'Quần áo thể thao'])],
        ['key' => 'newest', 'label' => 'Hàng mới', 'url' => route('products.index', ['sort' => 'newest'])],
    ];
@endphp
<div class="bg-ink px-4 py-2 text-center text-[11px] font-semibold tracking-[0.14em] text-white uppercase">
    Miễn phí vận chuyển cho đơn từ 1.500.000₫ · Đổi trả trong 30 ngày
</div>

<header x-data="{ menuOpen: false, searchOpen: false, accountOpen: false }" @keydown.escape.window="menuOpen = false; searchOpen = false; accountOpen = false" class="sticky top-0 z-50 bg-paper">
    <div class="border-b border-neutral-200 bg-paper/95 backdrop-blur-md">
        <div class="site-container flex h-18 items-center justify-between gap-4">
            <button
                type="button"
                class="inline-flex size-11 items-center justify-center lg:hidden"
                @click="menuOpen = !menuOpen"
                :aria-expanded="menuOpen"
                aria-controls="mobile-navigation"
                aria-label="Mở menu"
            >
                <i x-show="!menuOpen" data-lucide="menu" class="size-6"></i>
                <i x-cloak x-show="menuOpen" data-lucide="x" class="size-6"></i>
            </button>

            <a href="{{ route('home') }}" class="flex shrink-0 items-baseline gap-1 text-2xl font-black tracking-[-0.06em]" aria-label="MOVE+ SPORT - Trang chủ">
                MOVE<span class="text-move-orange">+</span>
                <span class="text-[10px] font-bold tracking-[0.22em] text-neutral-500">SPORT</span>
            </a>

            <nav class="hidden items-center gap-7 lg:flex" aria-label="Điều hướng chính">
                @foreach ($navigation as $item)
                    <a href="{{ $item['url'] }}" class="text-sm font-semibold transition-colors hover:text-move-orange {{ $activeSection === $item['key'] ? 'text-move-orange' : '' }}" @if ($activeSection === $item['key']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-1 sm:gap-2">
                <button type="button" class="hidden size-11 items-center justify-center transition-colors hover:bg-neutral-100 sm:inline-flex" @click="searchOpen = !searchOpen; accountOpen = false; if (searchOpen) { $nextTick(() => $refs.headerSearch.focus()) }" aria-label="Tìm kiếm" :aria-expanded="searchOpen">
                    <i data-lucide="search" class="size-5"></i>
                </button>
                <div class="relative hidden sm:block" @click.outside="accountOpen = false">
                    <button
                        type="button"
                        class="inline-flex size-11 items-center justify-center transition-colors hover:bg-neutral-100"
                        @click="accountOpen = !accountOpen; searchOpen = false"
                        :aria-expanded="accountOpen"
                        aria-haspopup="menu"
                        aria-controls="account-menu"
                        aria-label="Mở menu tài khoản"
                    >
                        <i data-lucide="user" class="size-5"></i>
                    </button>

                    <div
                        id="account-menu"
                        x-cloak
                        x-show="accountOpen"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="translate-y-1 opacity-0"
                        x-transition:enter-end="translate-y-0 opacity-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="translate-y-0 opacity-100"
                        x-transition:leave-end="translate-y-1 opacity-0"
                        class="absolute top-full right-0 z-50 mt-2 w-72 border border-neutral-200 bg-white p-2 shadow-xl"
                        role="menu"
                        aria-label="Tài khoản"
                    >
                        @auth
                            <div class="border-b border-neutral-200 px-3 py-3">
                                <p class="truncate text-sm font-bold">{{ auth()->user()->customer?->ho_ten ?? auth()->user()->employee?->ho_ten ?? 'Tài khoản MOVE+' }}</p>
                                <p class="mt-1 truncate text-xs text-neutral-500">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="py-2">
                                @if (auth()->user()->loai_tai_khoan === 'khach_hang')
                                    <a href="{{ route('profile.show') }}" class="flex min-h-11 items-center gap-3 px-3 text-sm font-semibold hover:bg-neutral-100" role="menuitem"><i data-lucide="circle-user-round" class="size-4"></i>Hồ sơ của tôi</a>
                                    <a href="{{ route('orders.index') }}" class="flex min-h-11 items-center gap-3 px-3 text-sm font-semibold hover:bg-neutral-100" role="menuitem"><i data-lucide="package" class="size-4"></i>Đơn hàng của tôi</a>
                                    <a href="{{ route('favorites.index') }}" class="flex min-h-11 items-center gap-3 px-3 text-sm font-semibold hover:bg-neutral-100" role="menuitem"><i data-lucide="heart" class="size-4"></i>Sản phẩm yêu thích</a>
                                @else
                                    <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center gap-3 px-3 text-sm font-semibold hover:bg-neutral-100" role="menuitem"><i data-lucide="layout-dashboard" class="size-4"></i>Trang quản trị</a>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-neutral-200 pt-2">
                                @csrf
                                <button type="submit" class="flex min-h-11 w-full items-center gap-3 px-3 text-left text-sm font-semibold text-red-700 hover:bg-red-50" role="menuitem"><i data-lucide="log-out" class="size-4"></i>Đăng xuất</button>
                            </form>
                        @else
                            <div class="px-3 py-3"><p class="font-bold">Tài khoản MOVE+</p><p class="mt-1 text-sm leading-5 text-neutral-500">Đăng nhập để xem hồ sơ và đơn hàng.</p></div>
                            <div class="grid gap-2 border-t border-neutral-200 p-2">
                                <a href="{{ route('login') }}" class="btn-dark w-full" role="menuitem">Đăng nhập</a>
                                <a href="{{ route('register') }}" class="btn-outline w-full" role="menuitem">Tạo tài khoản</a>
                            </div>
                        @endauth
                    </div>
                </div>
                <a href="{{ route('cart.index') }}" class="relative inline-flex size-11 items-center justify-center transition-colors hover:bg-neutral-100" aria-label="Giỏ hàng">
                    <i data-lucide="shopping-bag" class="size-5"></i>
                    @auth
                        @php($cartCount = auth()->user()->customer?->cart?->items()->sum('so_luong') ?? 0)
                        @if ($cartCount > 0)<span class="absolute top-0.5 right-0 flex min-w-5 items-center justify-center rounded-full bg-move-orange px-1 text-[10px] leading-5 font-bold text-white">{{ $cartCount }}</span>@endif
                    @endauth
                </a>
            </div>
        </div>

        <form
            x-cloak
            x-show="searchOpen"
            x-transition
            action="{{ route('products.index') }}"
            class="border-t border-neutral-200 bg-white"
            role="search"
        >
            <div class="site-container flex items-center gap-3 py-4">
                <i data-lucide="search" class="size-5 text-neutral-500"></i>
                <label for="header-search" class="sr-only">Tìm sản phẩm</label>
                <input id="header-search" name="q" type="search" class="w-full bg-transparent text-base" placeholder="Tìm giày, trang phục, dụng cụ..." x-ref="headerSearch">
                <button type="submit" class="text-sm font-bold uppercase">Tìm</button>
            </div>
        </form>

        <nav
            id="mobile-navigation"
            x-cloak
            x-show="menuOpen"
            x-transition
            class="absolute inset-x-0 border-t border-neutral-200 bg-paper px-4 py-5 shadow-xl lg:hidden"
            aria-label="Điều hướng trên điện thoại"
        >
            <div class="grid gap-1">
                @foreach ($navigation as $item)
                    <a href="{{ $item['url'] }}" class="flex min-h-12 items-center justify-between border-b border-neutral-200 text-base font-bold {{ $activeSection === $item['key'] ? 'text-move-orange' : '' }}" @if ($activeSection === $item['key']) aria-current="page" @endif>{{ $item['key'] === 'products' ? 'Tất cả sản phẩm' : $item['label'] }} <i data-lucide="chevron-right" class="size-4"></i></a>
                @endforeach
                @auth
                    <a href="{{ route('profile.show') }}" class="mt-4 btn-dark">Tài khoản của tôi</a>
                    <a href="{{ route('favorites.index') }}" class="btn-outline mt-2">Yêu thích</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline mt-2 w-full">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-4 btn-dark">Đăng nhập</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
