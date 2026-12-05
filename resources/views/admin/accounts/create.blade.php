@extends('layouts.admin')
@section('title', 'Tạo tài khoản')
@section('page-title', 'Tạo tài khoản')
@section('content')
    <div class="max-w-4xl">
        <h1 class="text-3xl font-black">Tạo tài khoản</h1>
        <form novalidate method="POST" action="{{ route('admin.accounts.store') }}" class="admin-panel mt-6">
            @include('admin.accounts._form')
        </form>
    </div>
@endsection
