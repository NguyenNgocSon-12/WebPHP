@extends('layouts.storefront')

@section('title', 'Lịch sử đơn hàng | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Tài khoản" title="Lịch sử đơn hàng" description="Theo dõi các đơn hàng gần đây của bạn." />
    <section class="site-container py-10 sm:py-14">
        <div class="grid gap-4">
            @forelse ($orders as $order)
                <article class="border border-line bg-white">
                    <div class="flex flex-col gap-4 border-b border-line bg-bone px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-wrap gap-x-7 gap-y-2 text-sm"><p><span class="text-neutral-500">Mã đơn</span> <strong>#{{ $order['code'] }}</strong></p><p><span class="text-neutral-500">Ngày đặt</span> <strong>{{ $order['date'] }}</strong></p></div>
                        <span class="status-dot {{ $order['status'] === 'Hoàn thành' ? 'text-emerald-700' : 'text-move-orange' }}">{{ $order['status'] }}</span>
                    </div>
                    <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div><p class="text-sm text-neutral-500">{{ $order['items'] }} sản phẩm</p><p class="mt-1 text-xl font-black tabular-nums">{{ number_format($order['total'], 0, ',', '.') }}₫</p></div>
                        <a href="{{ route('orders.show', $order['id']) }}" class="btn-outline px-4">Xem chi tiết</a>
                    </div>
                </article>
            @empty
                <div class="border border-line bg-white p-8 text-center">
                    <i data-lucide="package-open" class="mx-auto size-10 text-neutral-400"></i>
                    <h2 class="mt-4 text-xl font-black">Bạn chưa có đơn hàng</h2>
                    <p class="mt-2 text-sm text-neutral-500">Các đơn đã đặt sẽ xuất hiện tại đây.</p>
                    <a href="{{ route('products.index') }}" class="btn-primary mt-6">Khám phá sản phẩm</a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
