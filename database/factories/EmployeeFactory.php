<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tai_khoan_id' => Account::factory()->employee(),
            'ma_nhan_vien' => fake()->unique()->bothify('NV###'),
            'ho_ten' => fake()->name(),
            'so_dien_thoai' => fake()->numerify('09########'),
            'chuc_vu' => 'Nhân viên bán hàng',
        ];
    }
}
