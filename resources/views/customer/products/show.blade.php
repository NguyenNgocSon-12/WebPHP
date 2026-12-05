@extends('layouts.storefront')

@section('title', $product['name'].' | MOVE+ SPORT')

@section('content')
    <div class="site-container py-6 sm:py-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-neutral-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-ink">Trang chủ</a><i data-lucide="chevron-right" class="size-3"></i>
            <a href="{{ route('products.index') }}" class="hover:text-ink">Sản phẩm</a><i data-lucide="chevron-right" class="size-3"></i>
            <span class="text-ink">{{ $product['name'] }}</span>
        </nav>
    </div>

    <section class="site-container pb-16 sm:pb-20">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.12fr)_minmax(22rem,0.88fr)] lg:gap-14">
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="relative aspect-[4/5] overflow-hidden bg-[#ecebe7] sm:col-span-2">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="size-full object-cover" width="1200" height="1400">
                    @if ($product['badge'])
                        <span class="absolute top-4 left-4 bg-ink px-3 py-2 text-xs font-bold tracking-[0.12em] text-white uppercase">{{ $product['badge'] }}</span>
                    @endif
                </div>
                <div class="aspect-square overflow-hidden bg-bone"><img src="{{ $product['image'] }}" alt="Chi tiết bên hông {{ $product['name'] }}" class="size-full scale-125 object-cover opacity-90" loading="lazy"></div>
                <div class="flex aspect-square items-center justify-center bg-ink p-8 text-white">
                    <div><p class="eyebrow text-neutral-400">Built to move</p><p class="mt-6 text-4xl font-black tracking-[-0.05em] uppercase">Move<br>Forward.</p></div>
                </div>
            </div>

            <div
                class="lg:sticky lg:top-24 lg:self-start"
                x-data="variantPicker({{ Js::from($product['variants']) }}, {{ Js::from($product['colors']) }}, {{ Js::from(old('variant_id')) }}, {{ Js::from((int) old('quantity', 1)) }})"
            >
                <p class="text-xs font-bold tracking-[0.14em] text-move-orange uppercase">{{ $product['category'] }} · {{ $product['brand'] }}</p>
                <h1 class="mt-3 text-4xl leading-none font-black tracking-[-0.05em] uppercase sm:text-5xl">{{ $product['name'] }}</h1>
                <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-2">
                    <span class="text-2xl font-bold tabular-nums" x-text="money(selectedVariant?.price ?? {{ $product['price'] }})">{{ number_format($product['price'], 0, ',', '.') }}₫</span>
                    @if ($product['old_price'])
                        <span class="text-base text-neutral-400 line-through">{{ number_format($product['old_price'], 0, ',', '.') }}₫</span>
                    @endif
                    <span class="text-sm font-semibold" :class="selectedVariant?.stock > 5 ? 'text-emerald-700' : 'text-move-orange'" x-text="selectedVariant?.stock > 0 ? `Còn ${selectedVariant.stock} sản phẩm` : 'Hết hàng'"></span>
                </div>
                <div class="mt-4 flex items-center gap-2 text-sm">
                    <i data-lucide="star" class="size-4 fill-move-orange text-move-orange"></i>
                    <strong>{{ $product['rating'] }}</strong>
                    <span class="text-neutral-500">({{ $product['reviews'] }} đánh giá)</span>
                </div>
                <p class="mt-6 border-y border-line py-6 text-base leading-7 text-neutral-600">{{ $product['description'] }}</p>

                <form novalidate method="POST" action="{{ route('cart.items.store') }}" class="mt-7">@csrf
                    <input type="hidden" name="variant_id" :value="selectedVariantId">

                    <fieldset>
                        <legend class="flex w-full items-center justify-between gap-4 text-sm font-bold">
                            <span>Màu sắc</span>
                            <span class="font-normal text-neutral-500" x-text="selectedColor"></span>
                        </legend>
                        <div class="mt-3 flex flex-wrap gap-3">
                            <template x-for="color in colors" :key="color.name">
                                <button
                                    type="button"
                                    class="inline-flex min-h-12 items-center gap-2.5 border px-4 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink disabled:cursor-not-allowed disabled:opacity-40"
                                    :class="selectedColor === color.name ? 'border-ink bg-ink text-white' : 'border-line bg-white hover:border-ink'"
                                    :disabled="colorStock(color.name) < 1"
                                    :aria-pressed="selectedColor === color.name"
                                    @click="selectColor(color.name)"
                                >
                                    <span class="size-5 rounded-full border border-black/15 ring-1 ring-white" :style="`background-color: ${color.value}`"></span>
                                    <span x-text="color.name"></span>
                                    <i x-show="selectedColor === color.name" data-lucide="check" class="size-4"></i>
                                </button>
                            </template>
                        </div>
                    </fieldset>

                    <fieldset class="mt-7">
                        <legend class="flex w-full items-center justify-between gap-4 text-sm font-bold">
                            <span>Kích thước</span>
                            <span class="font-normal text-neutral-500">Đã chọn: <strong class="text-ink" x-text="selectedSize"></strong></span>
                        </legend>
                        <div class="mt-3 grid grid-cols-4 gap-2 sm:grid-cols-5">
                            <template x-for="size in availableSizes" :key="size">
                                <button
                                    type="button"
                                    class="relative min-h-12 border text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink disabled:cursor-not-allowed disabled:bg-neutral-100 disabled:text-neutral-400"
                                    :class="selectedSize === size ? 'border-ink bg-ink text-white' : 'border-line bg-white hover:border-ink'"
                                    :disabled="!isSizeAvailable(size)"
                                    :aria-pressed="selectedSize === size"
                                    @click="selectSize(size)"
                                >
                                    <span x-text="size"></span>
                                    <span x-show="!isSizeAvailable(size)" class="absolute inset-x-2 top-1/2 h-px -rotate-12 bg-neutral-400"></span>
                                </button>
                            </template>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-neutral-500">Chọn màu trước để xem các kích thước còn hàng.</p>

                        @error('variant_id')
                            <p data-error-for="variant_id" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror

                    </fieldset>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <div class="w-full sm:w-36">
                            <div class="flex h-13 items-center justify-between border border-line bg-white">
                            <button type="button" class="inline-flex size-12 items-center justify-center disabled:opacity-40" @click="decreaseQuantity" :disabled="quantity <= 1" aria-label="Giảm số lượng"><i data-lucide="minus" class="size-4"></i></button>
                            <input name="quantity" type="number" min="1" :max="Math.min(99, selectedVariant?.stock ?? 1)" x-model.number="quantity" class="w-10 bg-transparent text-center text-sm font-bold outline-none" aria-label="Số lượng" required>
                            <button type="button" class="inline-flex size-12 items-center justify-center disabled:opacity-40" @click="increaseQuantity" :disabled="quantity >= Math.min(99, selectedVariant?.stock ?? 1)" aria-label="Tăng số lượng"><i data-lucide="plus" class="size-4"></i></button>
                            </div>

                            @error('quantity')
                                <p data-error-for="quantity" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                            @enderror

                        </div>
                        <button type="submit" class="btn-primary min-h-13 flex-1" :disabled="!selectedVariant || selectedVariant.stock < 1">
                            <span x-text="selectedVariant?.stock > 0 ? 'Thêm vào giỏ' : 'Hết hàng'"></span>
                            <i data-lucide="shopping-bag" class="size-4"></i>
                        </button>
                    </div>
                </form>

                <ul class="mt-8 grid gap-3 text-sm text-neutral-700">
                    @foreach ($product['features'] as $feature)
                        <li class="flex items-start gap-3"><i data-lucide="check" class="mt-0.5 size-4 shrink-0 text-move-orange"></i>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-8 grid grid-cols-3 gap-px bg-line text-center text-xs font-semibold">
                    <div class="bg-paper p-4"><i data-lucide="truck" class="mx-auto mb-2 size-5"></i>Giao nhanh</div>
                    <div class="bg-paper p-4"><i data-lucide="rotate-ccw" class="mx-auto mb-2 size-5"></i>Đổi 30 ngày</div>
                    <div class="bg-paper p-4"><i data-lucide="shield-check" class="mx-auto mb-2 size-5"></i>Chính hãng</div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-line bg-white py-16 sm:py-20">
        <div class="site-container">
            <div class="flex items-end justify-between gap-4"><div><p class="eyebrow">Tiếp tục khám phá</p><h2 class="section-title mt-5">Có thể bạn sẽ thích</h2></div><a href="{{ route('products.index') }}" class="hidden text-sm font-bold uppercase sm:inline-flex">Xem tất cả</a></div>
            <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-3 lg:gap-6">
                @foreach ($relatedProducts as $relatedProduct)
                    <x-storefront.product-card :product="$relatedProduct" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
