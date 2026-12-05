<?php

namespace App\Models;

use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    protected $table = 'nhan_vien';

    protected $fillable = ['tai_khoan_id', 'ma_nhan_vien', 'ho_ten', 'so_dien_thoai', 'chuc_vu'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'tai_khoan_id');
    }
}
