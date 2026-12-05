@extends('layouts.admin')

@section('title', 'Thương hiệu')
@section('page-title', 'Thương hiệu')

@section('content')
    <section x-data="{ query: '' }">
        <div><p class="text-sm text-neutral-500">Đối tác & nhãn hàng</p><h1 class="mt-1 text-3xl font-black tracking-tight">Quản lý thương hiệu</h1></div>
        <form novalidate method="POST" action="{{ route('admin.brands.store') }}" class="admin-panel mt-6 flex flex-col gap-4 sm:flex-row sm:items-end">@csrf<div class="flex-1"><label for="ten_thuong_hieu" class="field-label">Tên thương hiệu</label><input id="ten_thuong_hieu" name="ten_thuong_hieu" value="{{ old('ten_thuong_hieu') }}" required maxlength="150" class="input-field">
            @error('ten_thuong_hieu')
                <p data-error-for="ten_thuong_hieu" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div><button type="submit" class="btn-primary">Thêm thương hiệu</button></form>
        <div class="admin-panel mt-6"><div class="relative max-w-md"><i data-lucide="search" class="absolute top-1/2 left-4 size-5 -translate-y-1/2 text-neutral-400"></i>
            <label for="brand-search" class="sr-only">Tìm thương hiệu</label>
            <input id="brand-search" x-model="query" class="input-field pl-12" placeholder="Tìm thương hiệu"></div><div class="mt-6 grid gap-px bg-neutral-200 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($brands as $brand)
                <article x-show="{{ Js::from(mb_strtolower($brand->ten_thuong_hieu)) }}.includes(query.toLowerCase())" class="flex min-h-44 flex-col justify-between bg-white p-6"><div class="flex items-start justify-between"><span class="text-xs font-bold text-neutral-400">{{ $brand->products_count }} sản phẩm</span><div class="flex gap-2"><a href="{{ route('admin.brands.edit', $brand) }}" class="inline-flex size-10 items-center justify-center border border-neutral-200" aria-label="Sửa {{ $brand->ten_thuong_hieu }}"><i data-lucide="pencil" class="size-4"></i></a><form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" onsubmit="return confirm('Xóa thương hiệu này?')">@csrf @method('DELETE')<button class="inline-flex size-10 items-center justify-center border border-red-200 text-red-700" aria-label="Xóa {{ $brand->ten_thuong_hieu }}"><i data-lucide="trash-2" class="size-4"></i></button></form></div></div><h2 class="text-3xl font-black tracking-[-0.05em]">{{ $brand->ten_thuong_hieu }}</h2></article>
            @empty
                <p class="bg-white p-6 text-neutral-500">Chưa có thương hiệu.</p>
            @endforelse
        </div></div>
    </section>
@endsection
