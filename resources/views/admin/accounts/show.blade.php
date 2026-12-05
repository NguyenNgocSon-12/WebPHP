@extends('layouts.admin')
@section('title', 'Chi tiết tài khoản')
@section('page-title', 'Chi tiết tài khoản')
@section('content')
    @php($profile = $account->profileDetails())
    @php($self = auth()->id() === $account->id)
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-black">Chi tiết tài khoản</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.accounts.edit', $account) }}" class="btn-primary">Sửa thông tin</a>
            <a href="{{ route('admin.accounts.index') }}" class="btn-outline">Danh sách</a>
        </div>
    </div>
    <div class="mt-6 grid items-start gap-6 xl:grid-cols-2">
        <section class="admin-panel">
            <h2 class="text-xl font-bold">Thông tin tài khoản</h2>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-sm text-neutral-500">Họ và tên</dt><dd class="font-semibold">{{ $profile?->ho_ten ?? 'Chưa cập nhật' }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Email</dt><dd class="break-all font-semibold">{{ $account->email }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Số điện thoại</dt><dd class="font-semibold">{{ $profile?->so_dien_thoai ?? 'Chưa cập nhật' }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Loại tài khoản</dt><dd class="font-semibold">{{ \App\Models\Account::ROLE_LABELS[$account->loai_tai_khoan] }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Trạng thái</dt><dd class="font-semibold">{{ \App\Models\Account::STATUS_LABELS[$account->trang_thai] }}</dd></div>
                <div><dt class="text-sm text-neutral-500">Ngày tạo</dt><dd class="font-semibold">{{ $account->created_at?->format('d/m/Y H:i') }}</dd></div>
                @if ($account->loai_tai_khoan !== 'khach_hang')
                    <div><dt class="text-sm text-neutral-500">Mã nhân viên</dt><dd class="font-semibold">{{ $account->employee?->ma_nhan_vien ?? 'Chưa cập nhật' }}</dd></div>
                    <div><dt class="text-sm text-neutral-500">Chức vụ</dt><dd class="font-semibold">{{ $account->employee?->chuc_vu ?? 'Chưa cập nhật' }}</dd></div>
                @endif
            </dl>
        </section>
        @if ($self)
            <p class="admin-panel text-sm text-neutral-600">Đây là tài khoản đang đăng nhập. Bạn có thể sửa thông tin hồ sơ; không thể tự khóa, xóa, đổi email, hạ quyền hoặc cấp lại mật khẩu tại đây.</p>
        @else
            <div class="grid gap-6">
                <section class="admin-panel">
                    <h2 class="text-xl font-bold">Trạng thái truy cập</h2>
                    <form novalidate method="POST" action="{{ route('admin.accounts.status', $account) }}" class="mt-4" onsubmit="return confirm('Thay đổi trạng thái sẽ thu hồi các phiên đăng nhập của tài khoản này. Tiếp tục?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="trang_thai" value="{{ $account->trang_thai === 'hoat_dong' ? 'khoa' : 'hoat_dong' }}">
                        <button class="btn-outline" type="submit">{{ $account->trang_thai === 'hoat_dong' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}</button>
                        <x-input-error name="trang_thai" />
                    </form>
                </section>
                <section class="admin-panel">
                    <h2 class="text-xl font-bold">Cấp lại mật khẩu</h2>
                    <p class="mt-2 text-sm text-neutral-500">Các phiên đăng nhập cũ sẽ bị thu hồi. Thao tác này không tự mở khóa tài khoản.</p>
                    <form novalidate method="POST" action="{{ route('admin.accounts.reset-password', $account) }}" class="mt-4 grid gap-4" onsubmit="return confirm('Cấp mật khẩu mới và thu hồi các phiên đăng nhập cũ?')">
                        @csrf
                        <x-admin.password name="password" label="Mật khẩu mới" />
                        <x-admin.password name="password_confirmation" label="Xác nhận mật khẩu" />
                        <button class="btn-primary justify-self-start" type="submit">Cấp mật khẩu mới</button>
                    </form>
                </section>
                <section class="admin-panel border border-red-200">
                    <h2 class="text-xl font-bold text-red-700">Xóa tài khoản</h2>
                    <p class="mt-2 text-sm text-neutral-500">Chỉ xóa được tài khoản chưa có đơn hàng. Hồ sơ, giỏ hàng và yêu thích sẽ bị xóa vĩnh viễn.</p>
                    <form method="POST" action="{{ route('admin.accounts.destroy', $account) }}" class="mt-4" onsubmit="return confirm('Xóa vĩnh viễn tài khoản cùng hồ sơ, giỏ hàng và yêu thích? Không thể hoàn tác.')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-outline text-red-700" type="submit">Xóa tài khoản</button>
                    </form>
                </section>
            </div>
        @endif
    </div>
    <x-input-error name="account" />
@endsection
