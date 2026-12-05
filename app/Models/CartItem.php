<?php

namespace App\Models;

use Database\Factories\CartItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    /** @use HasFactory<CartItemFactory> */
    use HasFactory;

    protected $table = 'chi_tiet_gio_hang';

    protected $fillable = ['gio_hang_id', 'bien_the_id', 'so_luong'];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'gio_hang_id');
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
        ];
    }
}
