@extends('layouts.admin')

@section('title', 'Đơn hàng')
@section('page-title', 'Đơn hàng')

@section('content')
    <section x-data="{ query: '', status: 'all' }">
        <div><p class="text-sm text-neutral-500">Xử lý và theo dõi</p><h1 class="mt-1 text-3xl font-black tracking-tight">Quản lý đơn hàng</h1></div>
        <div class="admin-panel mt-6"><div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between"><div class="relative w-full max-w-md"><i data-lucide="search" class="absolute top-1/2 left-4 size-5 -translate-y-1/2 text-neutral-400"></i><label for="order-search" class="sr-only">Tìm đơn hàng</label><input id="order-search" x-model="query" class="input-field pl-12" placeholder="Mã đơn hoặc khách hàng"></div><select x-model="status" class="input-field max-w-52"><option value="all">Tất cả trạng thái</option>@foreach ($statusLabels as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div><div class="mt-5 overflow-x-auto"><table class="w-full min-w-[68rem] text-left text-sm"><thead class="border-y border-neutral-200 bg-neutral-50 text-xs tracking-wide text-neutral-500 uppercase"><tr><th class="px-4 py-3">Mã đơn</th><th class="px-4 py-3">Khách hàng</th><th class="px-4 py-3">Ngày đặt</th><th class="px-4 py-3">Sản phẩm</th><th class="px-4 py-3">Tổng tiền</th><th class="px-4 py-3">Trạng thái</th><th class="px-4 py-3"></th></tr></thead><tbody class="divide-y divide-neutral-100">
                @forelse ($orders as $order)
                    @php($code = 'MV'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT))
                    <tr x-show="{{ Js::from(mb_strtolower($code.' '.$order->ho_ten_nhan)) }}.includes(query.toLowerCase()) && (status === 'all' || status === {{ Js::from($order->trang_thai) }})"><td class="px-4 py-4 font-black">#{{ $code }}</td><td class="px-4 py-4"><p class="font-semibold">{{ $order->ho_ten_nhan }}</p><p class="text-xs text-neutral-500">{{ $order->so_dien_thoai_nhan }}</p></td><td class="px-4 py-4 text-neutral-500">{{ $order->created_at->format('d/m/Y H:i') }}</td><td class="px-4 py-4">{{ $order->items_count }}</td><td class="px-4 py-4 font-bold tabular-nums">{{ number_format((float) $order->tong_tien, 0, ',', '.') }}₫</td><td class="px-4 py-4"><span class="status-dot {{ match ($order->trang_thai) { 'hoan_thanh' => 'text-emerald-700', 'da_huy' => 'text-red-700', 'cho_xac_nhan' => 'text-amber-700', default => 'text-blue-700' } }}">{{ $statusLabels[$order->trang_thai] }}</span></td><td class="px-4 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="inline-flex size-10 items-center justify-center hover:bg-neutral-100" aria-label="Xem đơn {{ $code }}"><i data-lucide="chevron-right" class="size-5"></i></a></td></tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-neutral-500">Chưa có đơn hàng.</td></tr>
                @endforelse
            </tbody></table></div></div>
    </section>
@endsection
