<?php

namespace Database\Factories;

use App\Models\Account;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'mat_khau' => 'password',
            'loai_tai_khoan' => 'khach_hang',
            'trang_thai' => 'hoat_dong',
        ];
    }

    public function employee(): static
    {
        return $this->state(fn (): array => ['loai_tai_khoan' => 'nhan_vien']);
    }

    public function admin(): static
    {
        return $this->state(fn (): array => ['loai_tai_khoan' => 'admin']);
    }

    public function locked(): static
    {
        return $this->state(fn (): array => ['trang_thai' => 'khoa']);
    }
}
