@extends('layouts.admin')

@section('title', 'Sản phẩm')
@section('page-title', 'Sản phẩm')

@section('content')
    <section>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm text-neutral-500">Danh mục hàng hóa</p><h1 class="mt-1 text-3xl font-black tracking-tight">Quản lý sản phẩm</h1></div><a href="{{ route('admin.products.create') }}" class="btn-dark self-start"><i data-lucide="plus" class="size-4"></i>Thêm sản phẩm</a></div>
        <div class="admin-panel mt-6">
            <form novalidate method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div class="relative w-full max-w-md"><i data-lucide="search" class="absolute top-1/2 left-4 size-5 -translate-y-1/2 text-neutral-400"></i><label for="admin-product-search" class="sr-only">Tìm sản phẩm</label><input id="admin-product-search" name="q" value="{{ is_string(old('q', $query)) ? old('q', $query) : '' }}" class="input-field pl-12" placeholder="Tìm tên hoặc danh mục">
                @error('q')
                    <p data-error-for="q" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div><div class="flex items-center gap-3"><span class="text-sm text-neutral-500">{{ $products->count() }} sản phẩm</span><button class="btn-outline px-4" type="submit">Tìm</button></div></form>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[68rem] text-left text-sm"><thead class="border-y border-neutral-200 bg-neutral-50 text-xs tracking-wide text-neutral-500 uppercase"><tr><th class="px-4 py-3">Sản phẩm</th><th class="px-4 py-3">Danh mục</th><th class="px-4 py-3">Biến thể</th><th class="px-4 py-3">Kho</th><th class="px-4 py-3">Trạng thái</th><th class="px-4 py-3 text-right">Thao tác</th></tr></thead><tbody class="divide-y divide-neutral-100">
                    @forelse ($products as $product)
                        <tr><td class="px-4 py-4"><div class="flex items-center gap-3"><img src="{{ $product->imageUrl() }}" alt="" class="size-12 object-cover" width="48" height="48"><div><p class="font-bold">{{ $product->ten_san_pham }}</p><p class="text-xs text-neutral-400">{{ $product->brand?->ten_thuong_hieu ?? 'Không thương hiệu' }}</p></div></div></td><td class="px-4 py-4 text-neutral-500">{{ $product->category->ten_danh_muc }}</td><td class="px-4 py-4 font-semibold">{{ $product->variants_count }}</td><td class="px-4 py-4 font-semibold">{{ (int) $product->variants_sum_so_luong }}</td><td class="px-4 py-4"><span class="status-dot {{ $product->trang_thai === 'dang_ban' ? 'text-emerald-700' : 'text-neutral-500' }}">{{ $product->trang_thai === 'dang_ban' ? 'Đang bán' : 'Ngừng bán' }}</span></td><td class="px-4 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.products.edit', $product) }}" class="btn-outline px-3" aria-label="Sửa {{ $product->ten_san_pham }}"><i data-lucide="pencil" class="size-4"></i></a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Xóa sản phẩm này?')">@csrf @method('DELETE')<button class="inline-flex min-h-11 items-center border border-red-200 px-3 text-red-700 hover:bg-red-50" aria-label="Xóa {{ $product->ten_san_pham }}"><i data-lucide="trash-2" class="size-4"></i></button></form></div></td></tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-neutral-500">Không tìm thấy sản phẩm.</td></tr>
                    @endforelse
                </tbody></table>
            </div>
        </div>
    </section>
@endsection
