<?php

namespace App\Models;

use Database\Factories\AccountFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Account extends Authenticatable
{
    /** @use HasFactory<AccountFactory> */
    use HasFactory, Notifiable;

    protected $table = 'tai_khoan';

    protected $fillable = ['email', 'mat_khau', 'loai_tai_khoan', 'trang_thai'];

    protected $hidden = ['mat_khau', 'ma_ghi_nho'];

    public function getAuthPasswordName(): string
    {
        return 'mat_khau';
    }

    public function getRememberTokenName(): string
    {
        return 'ma_ghi_nho';
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class, 'tai_khoan_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'tai_khoan_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mat_khau' => 'hashed',
        ];
    }
}
