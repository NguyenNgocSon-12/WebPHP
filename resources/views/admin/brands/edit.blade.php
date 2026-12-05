@extends('layouts.admin')
@section('title', 'Sửa thương hiệu')
@section('page-title', 'Sửa thương hiệu')
@section('content')
    <div class="max-w-2xl"><p class="text-sm text-neutral-500">Catalog</p><h1 class="mt-1 text-3xl font-black">Sửa thương hiệu</h1><form novalidate method="POST" action="{{ route('admin.brands.update', $brand) }}" class="admin-panel mt-6 grid gap-5">@csrf @method('PUT')<div>
        <label for="ten_thuong_hieu" class="field-label">Tên thương hiệu</label>
        <input id="ten_thuong_hieu" name="ten_thuong_hieu" value="{{ old('ten_thuong_hieu', $brand->ten_thuong_hieu) }}" required maxlength="150" class="input-field">
        @error('ten_thuong_hieu')
            <p data-error-for="ten_thuong_hieu" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div><div class="flex gap-3"><button class="btn-primary">Lưu thay đổi</button><a href="{{ route('admin.brands.index') }}" class="btn-outline">Hủy</a></div></form></div>
@endsection
