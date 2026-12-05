@props(['product'])

<article {{ $attributes->merge(['class' => 'product-card group']) }}>
    <div class="product-card-media">
        <a href="{{ route('products.show', $product['slug']) }}" class="block size-full">
            <img
                src="{{ $product['image'] }}"
                alt="{{ $product['name'] }}"
                class="product-card-image"
                loading="lazy"
                width="640"
                height="640"
            >
        </a>
        @if ($product['badge'])
            <span class="absolute top-3 left-3 bg-ink px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-white uppercase">{{ $product['badge'] }}</span>
        @endif
        @auth
            <form method="POST" action="{{ $product['is_favorite'] ? route('favorites.destroy', $product['slug']) : route('favorites.store', $product['slug']) }}">@csrf @if ($product['is_favorite']) @method('DELETE') @endif<button type="submit" class="product-card-favorite {{ $product['is_favorite'] ? 'border-move-orange bg-move-orange text-white' : '' }}" aria-label="{{ $product['is_favorite'] ? 'Bỏ yêu thích' : 'Thêm vào yêu thích' }}"><i data-lucide="heart" class="size-5"></i></button></form>
        @else
            <a href="{{ route('login') }}" class="product-card-favorite" aria-label="Đăng nhập để lưu yêu thích"><i data-lucide="heart" class="size-5"></i></a>
        @endauth
    </div>
    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <p class="truncate text-[11px] font-bold tracking-[0.12em] text-neutral-500 uppercase" title="{{ $product['category'] }} · {{ $product['brand'] }}">{{ $product['category'] }} · {{ $product['brand'] }}</p>
        <a href="{{ route('products.show', $product['slug']) }}" class="mt-2 line-clamp-2 min-h-[3.25rem] text-base leading-6 font-bold tracking-tight hover:text-move-orange sm:text-lg" title="{{ $product['name'] }}">{{ $product['name'] }}</a>
        <div class="mt-4 flex flex-wrap items-baseline gap-2">
            <span class="text-lg font-black tabular-nums">{{ number_format($product['price'], 0, ',', '.') }}₫</span>
            @if ($product['old_price'])
                <span class="text-sm text-neutral-400 line-through tabular-nums">{{ number_format($product['old_price'], 0, ',', '.') }}₫</span>
            @endif
        </div>
        <form method="POST" action="{{ route('cart.items.store') }}" class="mt-auto pt-5">@csrf<input type="hidden" name="variant_id" value="{{ $product['default_variant_id'] }}"><input type="hidden" name="quantity" value="1"><button type="submit" class="btn-dark w-full justify-between px-3 text-[11px] sm:px-4 sm:text-sm" @disabled($product['stock'] < 1 || $product['default_variant_id'] === null)>
            <span class="sm:hidden">{{ $product['stock'] > 0 ? 'Thêm giỏ' : 'Hết hàng' }}</span>
            <span class="hidden sm:inline">{{ $product['stock'] > 0 ? 'Thêm vào giỏ' : 'Hết hàng' }}</span>
            <i data-lucide="shopping-bag" class="size-4 shrink-0"></i>
        </button></form>
    </div>
</article>
