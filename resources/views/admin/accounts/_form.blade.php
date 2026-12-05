@php
    $editing = isset($account);
    $profile = $editing ? $account->profileDetails() : null;
    $self = $editing && auth()->id() === $account->id;
    $role = old('loai_tai_khoan', $editing ? $account->loai_tai_khoan : 'khach_hang');
    $role = is_string($role) ? $role : 'khach_hang';
    $roles = \App\Models\Account::ROLE_LABELS;
    if ($editing) {
        $roles = ($self || $account->loai_tai_khoan === 'khach_hang')
            ? [$account->loai_tai_khoan => $roles[$account->loai_tai_khoan]]
            : array_intersect_key($roles, array_flip(['nhan_vien', 'admin']));
    }
@endphp
@csrf
@if ($editing) @method('PUT') @endif
<div class="grid gap-5 sm:grid-cols-2" x-data="{ role: {{ Js::from($role) }} }">
    <x-admin.input name="name" label="Họ và tên" :value="$profile?->ho_ten" required maxlength="150" autocomplete="name" />
    <x-admin.input name="email" label="Email" type="email" :value="$editing ? $account->email : ''" :readonly="$self" required maxlength="191" autocomplete="email" />
    <x-admin.input name="phone" label="Số điện thoại" type="tel" :value="$profile?->so_dien_thoai" required autocomplete="tel" placeholder="0912345678 hoặc +84 912 345 678" />
    <div>
        <label for="account-loai_tai_khoan" class="field-label">Loại tài khoản</label>
        <select id="account-loai_tai_khoan" name="loai_tai_khoan" x-model="role" class="input-field" required>
            @foreach ($roles as $value => $label)
                <option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error name="loai_tai_khoan" />
    </div>
    <div x-cloak x-show="role !== 'khach_hang'">
        <x-admin.input name="ma_nhan_vien" label="Mã nhân viên" :value="$editing ? $account->employee?->ma_nhan_vien : ''" maxlength="30" placeholder="Ví dụ: NV003" />
    </div>
    <div x-cloak x-show="role !== 'khach_hang'">
        <x-admin.input name="chuc_vu" label="Chức vụ (không bắt buộc)" :value="$editing ? $account->employee?->chuc_vu : ''" maxlength="100" />
    </div>
    @unless ($editing)
        <x-admin.password name="password" label="Mật khẩu" />
        <x-admin.password name="password_confirmation" label="Xác nhận mật khẩu" />
    @endunless
</div>
<x-input-error name="account" />
<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary">{{ $editing ? 'Lưu thay đổi' : 'Tạo tài khoản' }}</button>
    <a href="{{ $editing ? route('admin.accounts.show', $account) : route('admin.accounts.index') }}" class="btn-outline">Hủy</a>
</div>
