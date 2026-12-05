<?php

namespace App\Models;

use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    protected $table = 'chi_tiet_don_hang';

    protected $fillable = ['don_hang_id', 'bien_the_id', 'ten_san_pham', 'kich_thuoc', 'mau_sac', 'so_luong', 'don_gia'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'don_hang_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'bien_the_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'so_luong' => 'integer',
            'don_gia' => 'decimal:2',
        ];
    }
}
