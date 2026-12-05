<?php

namespace App\Services;

use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccountManagement
{
    // Gọi trong transaction. Khóa theo thứ tự ID để các thao tác quản trị không vượt qua nhau.
    public function lockAccount(Account $actor, Account $target): Account
    {
        $accounts = Account::query()->where('loai_tai_khoan', 'admin')
            ->orWhereIn('id', [$actor->id, $target->id])->orderBy('id')->lockForUpdate()->get();
        $currentActor = $accounts->firstWhere('id', $actor->id);
        abort_unless($currentActor?->loai_tai_khoan === 'admin' && $currentActor->trang_thai === 'hoat_dong', 403);
        $account = $accounts->firstWhere('id', $target->id);
        abort_if($account === null, 404);

        return $account;
    }

    public function protectSelf(Account $actor, Account $target, string $field): void
    {
        if ($actor->id === $target->id) {
            throw ValidationException::withMessages([$field => 'Không được thực hiện thao tác này với tài khoản đang đăng nhập.']);
        }
    }

    public function protectLastAdmin(Account $target, string $field): void
    {
        if ($target->loai_tai_khoan === 'admin' && $target->trang_thai === 'hoat_dong'
            && ! Account::query()->where('loai_tai_khoan', 'admin')->where('trang_thai', 'hoat_dong')->whereKeyNot($target->id)->exists()) {
            throw ValidationException::withMessages([$field => 'Phải giữ lại ít nhất một quản trị viên đang hoạt động.']);
        }
    }

    public function requireDatabaseSessions(): void
    {
        $connection = config('session.connection') ?? config('database.default');
        if (config('session.driver') !== 'database' || $connection !== config('database.default')) {
            throw ValidationException::withMessages(['account' => 'Chức năng này cần session database cùng kết nối dữ liệu. Vui lòng kiểm tra cấu hình.']);
        }
    }

    public function revokeAccess(Account $account, ?string $oldEmail = null): void
    {
        $this->requireDatabaseSessions();
        DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', $account->id)->delete();
        // Xóa cả token email cũ khi sửa email, tránh tái sử dụng token cho tài khoản khác.
        Password::broker()->deleteToken($account);
        if ($oldEmail !== null && $oldEmail !== $account->email) {
            $oldAccount = clone $account;
            $oldAccount->email = $oldEmail;
            Password::broker()->deleteToken($oldAccount);
        }
        $account->forceFill(['ma_ghi_nho' => Str::random(60)])->save();
    }
}
