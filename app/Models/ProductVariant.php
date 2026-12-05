<?php

namespace App\Models;

use Database\Factories\ProductVariantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    /** @use HasFactory<ProductVariantFactory> */
    use HasFactory;

    protected $table = 'bien_the_san_pham';

    protected $fillable = ['san_pham_id', 'sku', 'kich_thuoc', 'mau_sac', 'gia', 'so_luong'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'san_pham_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'bien_the_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'bien_the_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gia' => 'decimal:2',
            'so_luong' => 'integer',
        ];
    }
}
