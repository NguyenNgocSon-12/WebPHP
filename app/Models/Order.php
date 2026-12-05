<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $table = 'don_hang';

    protected $fillable = ['khach_hang_id', 'ho_ten_nhan', 'so_dien_thoai_nhan', 'dia_chi_nhan', 'tong_tien', 'phuong_thuc_thanh_toan', 'trang_thai', 'ghi_chu'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'khach_hang_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'don_hang_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tong_tien' => 'decimal:2',
        ];
    }
}
