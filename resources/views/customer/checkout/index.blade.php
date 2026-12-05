@extends('layouts.storefront')

@section('title', 'Thanh toán | MOVE+ SPORT')

@section('content')
    <x-storefront.page-header eyebrow="Bước cuối" title="Thanh toán" description="Kiểm tra thông tin giao hàng và đặt đơn thật vào hệ thống." />
    <section class="site-container py-10 sm:py-14">
        @if ($errors->has('cart'))<div class="mb-6 border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">{{ $errors->first('cart') }}</div>@endif
        <form novalidate method="POST" action="{{ route('checkout.store') }}" class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_24rem] lg:items-start">@csrf
            <div class="grid gap-8">
                <fieldset class="border border-line bg-white p-5 sm:p-8"><legend class="px-2 text-lg font-black uppercase">01 · Thông tin giao hàng</legend><div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="field-label" for="name">Họ và tên *</label>
                        <input class="input-field" id="name" name="name" value="{{ old('name', auth()->user()->customer?->ho_ten) }}" required>
                        @error('name')
                            <p data-error-for="name" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="field-label" for="phone">Số điện thoại *</label>
                        <input class="input-field" id="phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone', auth()->user()->customer?->so_dien_thoai) }}" placeholder="0912345678 hoặc +84 912 345 678" required>
                        @error('phone')
                            <p data-error-for="phone" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="address">Địa chỉ nhận hàng *</label>
                        <textarea class="input-field py-3" id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
                        @error('address')
                            <p data-error-for="address" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="note">Ghi chú</label>
                        <textarea class="input-field py-3" id="note" name="note" rows="2">{{ old('note') }}</textarea>
                        @error('note')
                            <p data-error-for="note" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div></fieldset>
                <fieldset class="border border-line bg-white p-5 sm:p-8"><legend class="px-2 text-lg font-black uppercase">02 · Thanh toán</legend><div class="mt-4 grid gap-3"><label class="flex min-h-16 items-center gap-4 border border-line px-4"><input type="radio" name="payment" value="COD" @checked(old('payment', 'COD') === 'COD')><span><strong>Thanh toán khi nhận hàng</strong></span></label><label class="flex min-h-16 items-center gap-4 border border-line px-4"><input type="radio" name="payment" value="chuyen_khoan" @checked(old('payment') === 'chuyen_khoan')><span><strong>Chuyển khoản ngân hàng</strong></span></label>
                    @error('payment')
                        <p data-error-for="payment" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div></fieldset>
            </div>
            <aside class="bg-bone p-6 sm:p-8 lg:sticky lg:top-24"><h2 class="text-xl font-black uppercase">Đơn hàng</h2><div class="mt-5 space-y-4">@foreach ($cart->items as $item)<div class="flex justify-between gap-3 border-b border-neutral-300 pb-4"><div><p class="text-sm font-bold">{{ $item->variant->product->ten_san_pham }}</p><p class="text-xs text-neutral-500">{{ $item->variant->mau_sac }} · {{ $item->variant->kich_thuoc }} · SL {{ $item->so_luong }}</p></div><p class="text-sm font-semibold">{{ number_format((int) $item->variant->gia * $item->so_luong, 0, ',', '.') }}₫</p></div>@endforeach</div><dl class="mt-6 grid gap-3"><div class="flex justify-between"><dt>Tạm tính</dt><dd>{{ number_format($subtotal, 0, ',', '.') }}₫</dd></div><div class="flex justify-between"><dt>Vận chuyển</dt><dd>{{ $shipping === 0 ? 'Miễn phí' : number_format($shipping, 0, ',', '.').'₫' }}</dd></div><div class="flex justify-between border-t border-neutral-300 pt-4 font-black"><dt>Tổng</dt><dd>{{ number_format($subtotal + $shipping, 0, ',', '.') }}₫</dd></div></dl><button type="submit" class="btn-primary mt-7 w-full">Đặt hàng</button></aside>
        </form>
    </section>
@endsection
