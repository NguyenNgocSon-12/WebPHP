@extends('layouts.admin')

@section('title', 'Biến thể')
@section('page-title', 'Biến thể')

@section('content')
    <section x-data="{ query: '' }">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-sm text-neutral-500">Size · màu · giá · tồn kho</p><h1 class="mt-1 text-3xl font-black tracking-tight">Quản lý biến thể</h1></div><a href="{{ route('admin.variants.create') }}" class="btn-dark self-start"><i data-lucide="plus" class="size-4"></i>Thêm biến thể</a></div>
        <div class="admin-panel mt-6"><div class="relative max-w-md"><i data-lucide="search" class="absolute top-1/2 left-4 size-5 -translate-y-1/2 text-neutral-400"></i><label for="variant-search" class="sr-only">Tìm biến thể</label><input id="variant-search" x-model="query" class="input-field pl-12" placeholder="Tìm sản phẩm hoặc SKU"></div><div class="mt-5 overflow-x-auto"><table class="w-full min-w-[72rem] text-left text-sm"><thead class="border-y border-neutral-200 bg-neutral-50 text-xs tracking-wide text-neutral-500 uppercase"><tr><th class="px-4 py-3">Sản phẩm</th><th class="px-4 py-3">SKU</th><th class="px-4 py-3">Kích thước</th><th class="px-4 py-3">Màu</th><th class="px-4 py-3">Giá</th><th class="px-4 py-3">Tồn</th><th class="px-4 py-3 text-right">Thao tác</th></tr></thead><tbody class="divide-y divide-neutral-100">
                @forelse ($variants as $variant)
                    <tr x-show="{{ Js::from(mb_strtolower($variant->product->ten_san_pham.' '.$variant->sku)) }}.includes(query.toLowerCase())"><td class="px-4 py-4 font-bold">{{ $variant->product->ten_san_pham }}</td><td class="px-4 py-4 font-mono text-xs">{{ $variant->sku }}</td><td class="px-4 py-4">{{ $variant->kich_thuoc ?: '—' }}</td><td class="px-4 py-4">{{ $variant->mau_sac ?: '—' }}</td><td class="px-4 py-4 font-semibold tabular-nums">{{ number_format((float) $variant->gia, 0, ',', '.') }}₫</td><td class="px-4 py-4"><span class="font-bold {{ $variant->so_luong < 10 ? 'text-amber-700' : 'text-emerald-700' }}">{{ $variant->so_luong }}</span></td><td class="px-4 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.variants.edit', $variant) }}" class="btn-outline px-3" aria-label="Sửa {{ $variant->sku }}"><i data-lucide="pencil" class="size-4"></i></a><form method="POST" action="{{ route('admin.variants.destroy', $variant) }}" onsubmit="return confirm('Xóa biến thể này?')">@csrf @method('DELETE')<button class="inline-flex min-h-11 items-center border border-red-200 px-3 text-red-700" aria-label="Xóa {{ $variant->sku }}"><i data-lucide="trash-2" class="size-4"></i></button></form></div></td></tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-neutral-500">Chưa có biến thể.</td></tr>
                @endforelse
            </tbody></table></div></div>
    </section>
@endsection
