@extends('layouts.admin')
@section('title', 'Sửa tài khoản')
@section('page-title', 'Sửa tài khoản')
@section('content')
    <div class="max-w-4xl">
        <h1 class="text-3xl font-black">Sửa tài khoản</h1>
        <form novalidate method="POST" action="{{ route('admin.accounts.update', $account) }}" class="admin-panel mt-6">
            @include('admin.accounts._form')
        </form>
    </div>
@endsection
