@extends('layouts.admin')

@section('title', 'Danh mục')
@section('page-title', 'Danh mục')

@section('content')
    <section>
        <div><p class="text-sm text-neutral-500">Cấu trúc catalog</p><h1 class="mt-1 text-3xl font-black tracking-tight">Quản lý danh mục</h1></div>
        <form novalidate method="POST" action="{{ route('admin.categories.store') }}" class="admin-panel mt-6 grid gap-4 sm:grid-cols-[1fr_2fr_auto] sm:items-end">@csrf<div><label for="ten_danh_muc" class="field-label">Tên danh mục</label><input id="ten_danh_muc" name="ten_danh_muc" value="{{ old('ten_danh_muc') }}" required maxlength="150" class="input-field">
            @error('ten_danh_muc')
                <p data-error-for="ten_danh_muc" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div><div><label for="mo_ta" class="field-label">Mô tả</label><input id="mo_ta" name="mo_ta" value="{{ old('mo_ta') }}" maxlength="1000" class="input-field">
            @error('mo_ta')
                <p data-error-for="mo_ta" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div><button type="submit" class="btn-primary">Thêm danh mục</button></form>
        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($categories as $category)
                <article class="admin-panel"><div class="flex items-start justify-between gap-4"><div><h2 class="text-xl font-black">{{ $category->ten_danh_muc }}</h2><p class="mt-2 text-sm text-neutral-500">{{ $category->mo_ta ?: 'Chưa có mô tả.' }}</p></div><span class="flex size-10 shrink-0 items-center justify-center bg-neutral-100 text-sm font-black">{{ $category->products_count }}</span></div><div class="mt-6 flex gap-2 border-t border-neutral-100 pt-4"><a href="{{ route('admin.categories.edit', $category) }}" class="btn-outline flex-1 px-4"><i data-lucide="pencil" class="size-4"></i>Sửa</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Xóa danh mục này?')">@csrf @method('DELETE')<button class="inline-flex min-h-11 items-center border border-red-200 px-4 text-sm font-bold text-red-700 hover:bg-red-50"><i data-lucide="trash-2" class="size-4"></i></button></form></div></article>
            @empty
                <p class="text-sm text-neutral-500">Chưa có danh mục.</p>
            @endforelse
        </div>
    </section>
@endsection
