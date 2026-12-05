<?php

namespace App\Http\Requests\Admin;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Employee;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class ManageAccountRequest extends FormRequest
{
    protected $redirectRoute = 'admin.accounts.index';

    public function authorize(): bool
    {
        return $this->user()?->loai_tai_khoan === 'admin';
    }

    protected function prepareForValidation(): void
    {
        // GET sai bộ lọc về URL sạch; POST sai trở lại đúng form đã gửi.
        if (! $this->isMethod('GET')) {
            $this->redirectRoute = null;
        }
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
        if (is_string($this->input('phone'))) {
            $this->merge(['phone' => PhoneNumber::normalize($this->input('phone'))]);
        }
        if (is_string($this->input('ma_nhan_vien'))) {
            $this->merge(['ma_nhan_vien' => mb_strtoupper(trim($this->input('ma_nhan_vien')))]);
        }
    }

    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        $account = $this->route('account');
        if ($action === 'index') {
            return ['q' => ['nullable', 'string', 'max:191'], 'role' => ['nullable', Rule::in(array_keys(Account::ROLE_LABELS))],
                'status' => ['nullable', Rule::in(array_keys(Account::STATUS_LABELS))], 'page' => ['nullable', 'integer', 'min:1']];
        }
        if ($action === 'changeStatus') {
            return ['trang_thai' => ['required', Rule::in(array_keys(Account::STATUS_LABELS))]];
        }
        if ($action === 'resetPassword') {
            return $this->passwordRules();
        }
        if (! in_array($action, ['store', 'update'], true)) {
            return [];
        }

        $roles = $account === null ? array_keys(Account::ROLE_LABELS)
            : ($account->loai_tai_khoan === 'khach_hang' ? ['khach_hang'] : ['nhan_vien', 'admin']);
        $isEmployee = in_array($this->input('loai_tai_khoan'), ['nhan_vien', 'admin'], true);

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:191', Rule::unique('tai_khoan', 'email')->ignore($account)],
            'phone' => ['required', 'string', 'regex:'.PhoneNumber::PATTERN],
            'loai_tai_khoan' => ['required', Rule::in($roles)],
            'ma_nhan_vien' => [Rule::excludeIf(! $isEmployee), Rule::requiredIf($isEmployee), 'nullable', 'string', 'max:30',
                Rule::unique('nhan_vien', 'ma_nhan_vien')->ignore($account?->employee?->id)],
            'chuc_vu' => [Rule::excludeIf(! $isEmployee), 'nullable', 'string', 'max:100'],
            'trang_thai' => ['prohibited'],
            ...($action === 'store' ? $this->passwordRules() : ['password' => ['prohibited'], 'password_confirmation' => ['prohibited']]),
        ];
    }

    private function passwordRules(): array
    {
        return ['password' => ['required', 'string', Password::min(8)],
            'password_confirmation' => ['required', 'string', 'same:password']];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->has('phone') || ! in_array($this->route()->getActionMethod(), ['store', 'update'], true)) {
                return;
            }
            $accountId = $this->route('account')?->id;
            // Đăng nhập dùng được cả hai loại hồ sơ nên số điện thoại không được trùng chéo.
            foreach ([Customer::class, Employee::class] as $model) {
                if ($model::query()->where('so_dien_thoai', $this->input('phone'))
                    ->when($accountId !== null, fn ($query) => $query->where('tai_khoan_id', '!=', $accountId))->exists()) {
                    $validator->errors()->add('phone', 'Số điện thoại này đã được sử dụng.');
                    break;
                }
            }
        }];
    }

    public function messages(): array
    {
        return ['password_confirmation.same' => 'Xác nhận mật khẩu không khớp.',
            'password_confirmation.required' => 'Vui lòng xác nhận mật khẩu.',
            'loai_tai_khoan.in' => 'Không được chuyển đổi giữa khách hàng và nhân viên/quản trị viên.',
            'email.unique' => 'Email này đã được sử dụng.', 'ma_nhan_vien.unique' => 'Mã nhân viên đã tồn tại.'];
    }
}
