@extends('layouts.admin')
@section('title', 'Tài khoản')
@section('page-title', 'Tài khoản')
@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-black">Quản lý tài khoản</h1>
        <a href="{{ route('admin.accounts.create') }}" class="btn-primary"><i data-lucide="user-plus" class="size-4"></i>Tạo tài khoản</a>
    </div>
    <div class="admin-panel mt-6">
        <form novalidate method="GET" action="{{ route('admin.accounts.index') }}" class="grid items-start gap-4 md:grid-cols-[2fr_1fr_1fr_auto]">
            <x-admin.input name="q" label="Tìm tài khoản" :value="request('q')" placeholder="Tên, email, số điện thoại hoặc mã nhân viên" />
            <div>
                <label for="account-role" class="field-label">Loại tài khoản</label>
                <select id="account-role" name="role" class="input-field">
                    <option value="">Tất cả</option>
                    @foreach (\App\Models\Account::ROLE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', request('role')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error name="role" />
            </div>
            <div>
                <label for="account-status" class="field-label">Trạng thái</label>
                <select id="account-status" name="status" class="input-field">
                    <option value="">Tất cả</option>
                    @foreach (\App\Models\Account::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', request('status')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error name="status" />
            </div>
            <div class="flex gap-2 md:pt-7">
                <button class="btn-primary" type="submit">Tìm</button>
                <a href="{{ route('admin.accounts.index') }}" class="btn-outline">Xóa lọc</a>
            </div>
        </form>
        <p class="mt-6 text-sm text-neutral-500">{{ $accounts->total() }} tài khoản</p>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[60rem] text-left text-sm">
                <thead class="border-y border-neutral-200 bg-neutral-50"><tr>
                    <th class="p-3">Họ và tên</th><th class="p-3">Email</th><th class="p-3">Số điện thoại</th>
                    <th class="p-3">Loại tài khoản</th><th class="p-3">Trạng thái</th><th class="p-3">Ngày tạo</th><th class="p-3">Thao tác</th>
                </tr></thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($accounts as $account)
                        <tr>
                            <td class="p-3 font-bold">{{ $account->profileDetails()?->ho_ten ?? 'Chưa cập nhật' }}</td>
                            <td class="p-3">{{ $account->email }}</td>
                            <td class="p-3">{{ $account->profileDetails()?->so_dien_thoai ?? 'Chưa cập nhật' }}</td>
                            <td class="p-3">{{ \App\Models\Account::ROLE_LABELS[$account->loai_tai_khoan] }}</td>
                            <td class="p-3 {{ $account->trang_thai === 'khoa' ? 'text-red-700' : 'text-emerald-700' }}">{{ \App\Models\Account::STATUS_LABELS[$account->trang_thai] }}</td>
                            <td class="p-3">{{ $account->created_at?->format('d/m/Y') }}</td>
                            <td class="p-3"><a href="{{ route('admin.accounts.show', $account) }}" class="font-bold text-move-orange">Chi tiết</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-8 text-center text-neutral-500">Không tìm thấy tài khoản.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-input-error name="page" />
        <div class="mt-6">{{ $accounts->links() }}</div>
    </div>
@endsection
