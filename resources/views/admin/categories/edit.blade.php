@extends('layouts.admin')
@section('title', 'Sửa danh mục')
@section('page-title', 'Sửa danh mục')
@section('content')
    <div class="max-w-3xl"><p class="text-sm text-neutral-500">Catalog</p><h1 class="mt-1 text-3xl font-black">Sửa danh mục</h1><form novalidate method="POST" action="{{ route('admin.categories.update', $category) }}" class="admin-panel mt-6 grid gap-5">@csrf @method('PUT')<div>
        <label for="ten_danh_muc" class="field-label">Tên danh mục</label>
        <input id="ten_danh_muc" name="ten_danh_muc" value="{{ old('ten_danh_muc', $category->ten_danh_muc) }}" required maxlength="150" class="input-field">
        @error('ten_danh_muc')
            <p data-error-for="ten_danh_muc" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div><div><label for="mo_ta" class="field-label">Mô tả</label><textarea id="mo_ta" name="mo_ta" rows="4" maxlength="1000" class="input-field">{{ old('mo_ta', $category->mo_ta) }}</textarea>
        @error('mo_ta')
            <p data-error-for="mo_ta" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div><div class="flex gap-3"><button class="btn-primary">Lưu thay đổi</button><a href="{{ route('admin.categories.index') }}" class="btn-outline">Hủy</a></div></form></div>
@endsection
