@extends('layouts.storefront')

@section('title', 'Giỏ hàng | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Sẵn sàng chốt đơn" title="Giỏ hàng của bạn" />
    <section class="site-container py-10 sm:py-14">
        @error('cart')<div class="mb-6 border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700" role="alert">{{ $message }}</div>@enderror
        @if ($cart->items->isEmpty())
            <div class="border border-line bg-white px-6 py-20 text-center"><i data-lucide="shopping-bag" class="mx-auto size-10 text-neutral-400"></i><h2 class="mt-5 text-2xl font-black uppercase">Giỏ hàng đang trống</h2><p class="mt-3 text-sm text-neutral-500">Hãy chọn sản phẩm và đúng phiên bản bạn cần.</p><a href="{{ route('products.index') }}" class="btn-primary mt-7">Khám phá sản phẩm</a></div>
        @else
            <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_24rem] lg:items-start">
                <div class="border-t border-ink">
                    @foreach ($cart->items as $item)
                        <article class="grid grid-cols-[6rem_minmax(0,1fr)] gap-4 border-b border-line py-5 sm:grid-cols-[8rem_minmax(0,1fr)_auto] sm:gap-6">
                            <a href="{{ route('products.show', $item->variant->product) }}" class="aspect-[4/5] overflow-hidden bg-bone"><img src="{{ $item->variant->product->imageUrl() }}" alt="{{ $item->variant->product->ten_san_pham }}" class="size-full object-cover"></a>
                            <div><a href="{{ route('products.show', $item->variant->product) }}" class="font-bold sm:text-lg">{{ $item->variant->product->ten_san_pham }}</a><p class="mt-2 text-sm text-neutral-500">{{ $item->variant->mau_sac ?: 'Mặc định' }} · Size {{ $item->variant->kich_thuoc ?: 'Tiêu chuẩn' }}</p>
                                <div class="mt-4 flex items-start gap-2">
                                    <form novalidate method="POST" action="{{ route('cart.items.update', $item) }}" class="grid grid-cols-[5rem_auto] items-start gap-2">
                                        @csrf
                                        @method('PATCH')
                                        @php($quantityErrors = $errors->getBag('cartItem'.$item->id))
                                        <label for="quantity-{{ $item->id }}" class="sr-only">Số lượng {{ $item->variant->product->ten_san_pham }}</label>
                                        <input id="quantity-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ min(99, $item->variant->so_luong) }}" value="{{ $quantityErrors->any() ? old('quantity') : $item->so_luong }}" class="col-start-1 row-start-1 h-11 w-20 border border-line px-3" required>
                                        <button class="btn-outline col-start-2 row-start-1 px-4" type="submit">Cập nhật</button>
                                        @error('quantity', 'cartItem'.$item->id)
                                            <p data-error-for="quantity" class="col-span-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                                        @enderror
                                    </form>
                                    <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex size-11 items-center justify-center text-red-700" aria-label="Xóa"><i data-lucide="trash-2" class="size-4"></i></button>
                                    </form>
                                </div>
                            </div>
                            <p class="hidden font-bold tabular-nums sm:block">{{ number_format((int) $item->variant->gia * $item->so_luong, 0, ',', '.') }}₫</p>
                        </article>
                    @endforeach
                </div>
                <aside class="bg-bone p-6 sm:p-8 lg:sticky lg:top-24"><h2 class="text-xl font-black uppercase">Tóm tắt đơn hàng</h2><dl class="mt-6 grid gap-4 text-sm"><div class="flex justify-between"><dt>Tạm tính</dt><dd class="font-semibold">{{ number_format($subtotal, 0, ',', '.') }}₫</dd></div><div class="flex justify-between"><dt>Vận chuyển</dt><dd class="font-semibold">{{ $shipping === 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.').'₫' }}</dd></div><div class="flex justify-between border-t border-neutral-300 pt-4 text-base font-black"><dt>Tổng cộng</dt><dd>{{ number_format($subtotal + $shipping, 0, ',', '.') }}₫</dd></div></dl><a href="{{ route('checkout.index') }}" class="btn-primary mt-7 w-full">Tiến hành thanh toán</a></aside>
            </div>
        @endif
    </section>
@endsection
