@extends('layouts.admin')
@section('title', 'Thêm sản phẩm')
@section('page-title', 'Thêm sản phẩm')
@section('content')
    <div class="max-w-4xl"><p class="text-sm text-neutral-500">Catalog</p><h1 class="mt-1 text-3xl font-black">Thêm sản phẩm</h1><form novalidate method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="admin-panel mt-6">@include('admin.products._form')</form></div>
@endsection
