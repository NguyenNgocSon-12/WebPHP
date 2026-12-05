<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MOVE+ SPORT — trang phục, giày và dụng cụ thể thao dành cho mọi chuyển động.">
    <title>@yield('title', 'MOVE+ SPORT')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden">
    <a href="#main-content" class="sr-only z-[100] bg-white px-4 py-3 text-sm font-bold focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
        Chuyển đến nội dung chính
    </a>

    <x-storefront.header />

    <main id="main-content">
        @if (session('success'))<div class="site-container mt-5 border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>@endif
        @yield('content')
    </main>

    <x-storefront.footer />

    <div
        x-cloak
        x-show="$store.toast.visible"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-3 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-3 opacity-0"
        class="fixed right-4 bottom-4 z-[80] flex max-w-sm items-start gap-3 bg-ink px-4 py-4 text-sm text-white shadow-2xl sm:right-6 sm:bottom-6"
        role="status"
        aria-live="polite"
    >
        <i data-lucide="circle-check" class="mt-0.5 size-5 shrink-0 text-move-orange"></i>
        <span x-text="$store.toast.message"></span>
    </div>

    @stack('scripts')
</body>
</html>
