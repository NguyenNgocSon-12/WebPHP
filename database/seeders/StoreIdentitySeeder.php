<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class StoreIdentitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminAccount = Account::query()->create([
            'email' => 'admin@sport.vn',
            'mat_khau' => 'Admin@123',
            'loai_tai_khoan' => 'admin',
            'trang_thai' => 'hoat_dong',
        ]);

        $employeeAccount = Account::query()->create([
            'email' => 'nv01@sport.vn',
            'mat_khau' => 'Admin@123',
            'loai_tai_khoan' => 'nhan_vien',
            'trang_thai' => 'hoat_dong',
        ]);

        Employee::query()->create([
            'tai_khoan_id' => $adminAccount->id,
            'ma_nhan_vien' => 'NV001',
            'ho_ten' => 'Quản trị viên',
            'so_dien_thoai' => '0901000001',
            'chuc_vu' => 'Quản trị hệ thống',
        ]);

        Employee::query()->create([
            'tai_khoan_id' => $employeeAccount->id,
            'ma_nhan_vien' => 'NV002',
            'ho_ten' => 'Phạm Minh Tuấn',
            'so_dien_thoai' => '0901000002',
            'chuc_vu' => 'Nhân viên bán hàng',
        ]);

        foreach ([
            ['email' => 'an.nguyen@gmail.com', 'ho_ten' => 'Nguyễn Văn An', 'so_dien_thoai' => '0912345678'],
            ['email' => 'binh.tran@gmail.com', 'ho_ten' => 'Trần Thị Bình', 'so_dien_thoai' => '0923456789'],
            ['email' => 'chi.le@gmail.com', 'ho_ten' => 'Lê Hoàng Chi', 'so_dien_thoai' => '0934567890'],
        ] as $customerData) {
            $account = Account::query()->create([
                'email' => $customerData['email'],
                'mat_khau' => 'Khach@123',
                'loai_tai_khoan' => 'khach_hang',
                'trang_thai' => 'hoat_dong',
            ]);

            Customer::query()->create([
                'tai_khoan_id' => $account->id,
                'ho_ten' => $customerData['ho_ten'],
                'so_dien_thoai' => $customerData['so_dien_thoai'],
            ]);
        }
    }
}
