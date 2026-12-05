@extends('layouts.admin')
@section('title', 'Thêm biến thể')
@section('page-title', 'Thêm biến thể')
@section('content')
    <div class="max-w-3xl"><p class="text-sm text-neutral-500">Kho hàng</p><h1 class="mt-1 text-3xl font-black">Thêm biến thể</h1><form novalidate method="POST" action="{{ route('admin.variants.store') }}" class="admin-panel mt-6">@include('admin.variants._form')</form></div>
@endsection
