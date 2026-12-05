<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ManageAccountRequest;
use App\Models\Account;
use App\Services\AccountManagement;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(private AccountManagement $management) {}

    public function index(ManageAccountRequest $request): View
    {
        $accounts = Account::query()->with(['customer', 'employee'])
            ->when($request->filled('role'), fn ($query) => $query->where('loai_tai_khoan', $request->input('role')))
            ->when($request->filled('status'), fn ($query) => $query->where('trang_thai', $request->input('status')))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = $request->string('q')->trim()->toString();
                $phone = PhoneNumber::normalize($keyword);
                $phoneTerm = preg_match(PhoneNumber::PATTERN, $phone) ? $phone : $keyword;
                $query->where(function ($query) use ($keyword, $phoneTerm): void {
                    $query->where('email', 'like', '%'.$keyword.'%')
                        ->orWhereHas('customer', fn ($profile) => $profile->where('ho_ten', 'like', '%'.$keyword.'%')->orWhere('so_dien_thoai', 'like', '%'.$phoneTerm.'%'))
                        ->orWhereHas('employee', fn ($profile) => $profile->where('ho_ten', 'like', '%'.$keyword.'%')->orWhere('so_dien_thoai', 'like', '%'.$phoneTerm.'%')->orWhere('ma_nhan_vien', 'like', '%'.$keyword.'%'));
                });
            })->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        return view('admin.accounts.create');
    }

    public function store(ManageAccountRequest $request): RedirectResponse
    {
        $account = DB::transaction(function () use ($request): Account {
            // Kiểm tra lại người thao tác trong transaction, phòng trường hợp vừa bị hạ quyền/khóa.
            $actor = Account::query()->lockForUpdate()->findOrFail($request->user()->id);
            abort_unless($actor->loai_tai_khoan === 'admin' && $actor->trang_thai === 'hoat_dong', 403);
            $account = Account::query()->create([
                'email' => $request->validated('email'), 'mat_khau' => $request->validated('password'),
                'loai_tai_khoan' => $request->validated('loai_tai_khoan'), 'trang_thai' => 'hoat_dong',
            ]);
            $this->saveProfile($account, $request->validated());
            if ($account->loai_tai_khoan === 'khach_hang') {
                $account->customer->cart()->create();
            }

            return $account;
        });

        return redirect()->route('admin.accounts.show', $account)->with('success', 'Đã tạo tài khoản.');
    }

    public function show(Account $account): View
    {
        $account->load(['customer', 'employee']);

        return view('admin.accounts.show', compact('account'));
    }

    public function edit(Account $account): View
    {
        $account->load(['customer', 'employee']);

        return view('admin.accounts.edit', compact('account'));
    }

    public function update(ManageAccountRequest $request, Account $account): RedirectResponse
    {
        DB::transaction(function () use ($request, $account): void {
            $account = $this->management->lockAccount($request->user(), $account);
            $role = $request->validated('loai_tai_khoan');
            $email = $request->validated('email');
            $roleChanged = $account->loai_tai_khoan !== $role;
            $emailChanged = $account->email !== $email;

            if ($roleChanged) {
                if ($account->loai_tai_khoan === 'khach_hang' || $role === 'khach_hang') {
                    throw ValidationException::withMessages(['loai_tai_khoan' => 'Không được chuyển đổi giữa khách hàng và nhân viên/quản trị viên.']);
                }
                $this->management->protectSelf($request->user(), $account, 'loai_tai_khoan');
                if ($role !== 'admin') {
                    $this->management->protectLastAdmin($account, 'loai_tai_khoan');
                }
            }
            if ($emailChanged) {
                $this->management->protectSelf($request->user(), $account, 'email');
            }
            if ($roleChanged || $emailChanged) {
                $this->management->requireDatabaseSessions();
            }

            $oldEmail = $account->email;
            $account->update(['email' => $email, 'loai_tai_khoan' => $role]);
            $this->saveProfile($account, $request->validated());
            if ($roleChanged || $emailChanged) {
                $this->management->revokeAccess($account, $oldEmail);
            }
        });

        return redirect()->route('admin.accounts.show', $account)->with('success', 'Đã cập nhật tài khoản.');
    }

    private function saveProfile(Account $account, array $data): void
    {
        $profile = ['ho_ten' => $data['name'], 'so_dien_thoai' => $data['phone']];
        if ($account->loai_tai_khoan === 'khach_hang') {
            $account->customer()->updateOrCreate([], $profile);
        } else {
            $account->employee()->updateOrCreate([], [
                ...$profile, 'ma_nhan_vien' => $data['ma_nhan_vien'], 'chuc_vu' => $data['chuc_vu'] ?? null,
            ]);
        }
    }

    public function changeStatus(ManageAccountRequest $request, Account $account): RedirectResponse
    {
        DB::transaction(function () use ($request, $account): void {
            $account = $this->management->lockAccount($request->user(), $account);
            $this->management->protectSelf($request->user(), $account, 'trang_thai');
            if ($request->validated('trang_thai') === 'khoa') {
                $this->management->protectLastAdmin($account, 'trang_thai');
            }
            $this->management->requireDatabaseSessions();
            $account->update(['trang_thai' => $request->validated('trang_thai')]);
            $this->management->revokeAccess($account);
        });

        return redirect()->route('admin.accounts.show', $account)->with('success', 'Đã cập nhật trạng thái tài khoản.');
    }

    public function resetPassword(ManageAccountRequest $request, Account $account): RedirectResponse
    {
        DB::transaction(function () use ($request, $account): void {
            $account = $this->management->lockAccount($request->user(), $account);
            $this->management->protectSelf($request->user(), $account, 'password');
            $this->management->requireDatabaseSessions();
            $account->update(['mat_khau' => $request->validated('password')]);
            $this->management->revokeAccess($account);
        });

        return redirect()->route('admin.accounts.show', $account)->with('success', 'Đã cấp mật khẩu mới và thu hồi các phiên đăng nhập cũ.');
    }

    public function destroy(ManageAccountRequest $request, Account $account): RedirectResponse
    {
        DB::transaction(function () use ($request, $account): void {
            $account = $this->management->lockAccount($request->user(), $account);
            $this->management->protectSelf($request->user(), $account, 'account');
            $this->management->protectLastAdmin($account, 'account');
            $customer = $account->customer()->lockForUpdate()->first();
            if ($customer?->orders()->exists()) {
                throw ValidationException::withMessages(['account' => 'Không thể xóa tài khoản đã có đơn hàng, kể cả đơn đã hủy. Bạn có thể khóa tài khoản.']);
            }
            $this->management->revokeAccess($account);
            // Các khóa ngoại hiện có tự dọn giỏ hàng, dòng giỏ hàng và yêu thích.
            $customer?->delete();
            $account->employee()->delete();
            $account->delete();
        });

        return redirect()->route('admin.accounts.index')->with('success', 'Đã xóa tài khoản và dữ liệu liên quan.');
    }
}
