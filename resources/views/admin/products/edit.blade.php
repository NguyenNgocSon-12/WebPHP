@extends('layouts.admin')
@section('title', 'Sửa sản phẩm')
@section('page-title', 'Sửa sản phẩm')
@section('content')
    <div class="max-w-4xl"><p class="text-sm text-neutral-500">Catalog</p><h1 class="mt-1 text-3xl font-black">Sửa sản phẩm</h1><form novalidate method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="admin-panel mt-6">@include('admin.products._form')</form></div>
@endsection
