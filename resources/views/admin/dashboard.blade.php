@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-sm text-neutral-500">Ngày {{ now()->format('d/m/Y') }}</p><h1 class="mt-1 text-3xl font-black tracking-tight">Tổng quan cửa hàng</h1></div>
        <a href="{{ route('admin.products.create') }}" class="btn-dark self-start"><i data-lucide="plus" class="size-4"></i>Thêm sản phẩm</a>
    </div>

    @php
        $stats = [
            ['label' => 'Doanh thu tháng', 'value' => number_format($monthlyRevenue, 0, ',', '.').'₫', 'icon' => 'dollar-sign'],
            ['label' => 'Tổng đơn hàng', 'value' => number_format($orderCount, 0, ',', '.'), 'icon' => 'shopping-cart'],
            ['label' => 'Khách hàng', 'value' => number_format($customerCount, 0, ',', '.'), 'icon' => 'users'],
            ['label' => 'Sản phẩm đang bán', 'value' => number_format($productCount, 0, ',', '.'), 'icon' => 'package'],
        ];
    @endphp
    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="admin-panel"><span class="flex size-10 items-center justify-center bg-neutral-100"><i data-lucide="{{ $stat['icon'] }}" class="size-5"></i></span><p class="mt-6 text-sm text-neutral-500">{{ $stat['label'] }}</p><p class="mt-1 text-3xl font-black tracking-tight tabular-nums">{{ $stat['value'] }}</p></article>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="admin-panel">
            <div class="flex items-center justify-between"><div><h2 class="text-lg font-black">Đơn hàng mới</h2><p class="text-sm text-neutral-500">Dữ liệu trực tiếp từ MySQL</p></div><a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-move-orange uppercase">Xem tất cả</a></div>
            <div class="mt-5 grid gap-1">
                @forelse ($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between gap-4 border-b border-neutral-100 py-4 last:border-0">
                        <div><p class="text-sm font-bold">#MV{{ str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) }}</p><p class="mt-1 text-xs text-neutral-500">{{ $order->ho_ten_nhan }} · {{ $order->items_count }} SP</p></div>
                        <p class="text-sm font-bold tabular-nums">{{ number_format((float) $order->tong_tien, 0, ',', '.') }}₫</p>
                    </a>
                @empty
                    <p class="py-8 text-center text-sm text-neutral-500">Chưa có đơn hàng.</p>
                @endforelse
            </div>
        </section>

        <section class="admin-panel">
            <div class="flex items-center justify-between"><div><h2 class="text-lg font-black">Tồn kho cần chú ý</h2><p class="text-sm text-neutral-500">Sản phẩm có ít hơn 30 đơn vị</p></div><a href="{{ route('admin.variants.index') }}" class="text-xs font-bold text-move-orange uppercase">Quản lý kho</a></div>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[32rem] text-left text-sm"><thead class="border-y border-neutral-200 bg-neutral-50 text-xs text-neutral-500 uppercase"><tr><th class="px-3 py-3">Sản phẩm</th><th class="px-3 py-3">Danh mục</th><th class="px-3 py-3">Tồn</th></tr></thead><tbody class="divide-y divide-neutral-100">
                    @forelse ($lowStockProducts as $product)
                        <tr><td class="px-3 py-4 font-bold">{{ $product->ten_san_pham }}</td><td class="px-3 py-4 text-neutral-500">{{ $product->category->ten_danh_muc }}</td><td class="px-3 py-4 font-bold text-amber-700">{{ (int) $product->variants_sum_so_luong }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-3 py-8 text-center text-neutral-500">Tồn kho đang ổn định.</td></tr>
                    @endforelse
                </tbody></table>
            </div>
        </section>
    </div>
@endsection
