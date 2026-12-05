@extends('layouts.storefront')

@section('title', 'Chi tiết đơn hàng | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Đơn hàng" title="Đơn #MV{{ str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) }}" description="Đặt ngày {{ $order->created_at->format('d/m/Y H:i') }}" />
    <section class="site-container py-10 sm:py-14">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="border border-line bg-white">@foreach ($order->items as $item)<div class="flex gap-4 border-b border-line p-5 last:border-0"><img src="{{ $item->variant?->product?->imageUrl() ?? asset('images/product-placeholder.svg') }}" class="size-24 object-cover" alt="{{ $item->ten_san_pham }}"><div class="flex-1"><h2 class="font-bold">{{ $item->ten_san_pham }}</h2><p class="mt-1 text-sm text-neutral-500">{{ $item->mau_sac }} · Size {{ $item->kich_thuoc }} · SL {{ $item->so_luong }}</p><p class="mt-3 font-black">{{ number_format((int) $item->don_gia * $item->so_luong, 0, ',', '.') }}₫</p></div></div>@endforeach</div>
            <aside class="bg-bone p-6"><h2 class="text-xl font-black uppercase">Giao hàng</h2><dl class="mt-5 grid gap-4 text-sm"><div><dt class="text-neutral-500">Người nhận</dt><dd class="font-semibold">{{ $order->ho_ten_nhan }} · {{ $order->so_dien_thoai_nhan }}</dd></div><div><dt class="text-neutral-500">Địa chỉ</dt><dd class="font-semibold">{{ $order->dia_chi_nhan }}</dd></div><div><dt class="text-neutral-500">Trạng thái</dt><dd class="font-semibold">{{ str_replace('_', ' ', $order->trang_thai) }}</dd></div><div class="border-t border-neutral-300 pt-4"><dt>Tổng cộng</dt><dd class="text-xl font-black">{{ number_format((int) $order->tong_tien, 0, ',', '.') }}₫</dd></div></dl>@if ($order->trang_thai === 'cho_xac_nhan')<form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-6">@csrf @method('PATCH')<button class="btn-outline w-full text-red-700" type="submit">Hủy đơn hàng</button></form>@endif</aside>
        </div>
    </section>
@endsection
