<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $table = 'san_pham';

    protected $fillable = ['danh_muc_id', 'thuong_hieu_id', 'ten_san_pham', 'slug', 'mo_ta', 'hinh_anh', 'trang_thai'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'danh_muc_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'thuong_hieu_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'san_pham_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'yeu_thich', 'san_pham_id', 'khach_hang_id')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return array{
     *     id: int,
     *     slug: string,
     *     name: string,
     *     category: string,
     *     brand: string,
     *     price: int,
     *     old_price: null,
     *     badge: null,
     *     image: string,
     *     rating: float,
     *     reviews: int,
     *     colors: array<int, array{name: string, value: string}>,
     *     sizes: array<int, string>,
     *     description: string,
     *     features: array<int, string>,
     *     stock: int
     * }
     */
    public function toStorefrontArray(bool $isFavorite = false): array
    {
        $this->loadMissing(['category', 'brand', 'variants']);

        $sizes = $this->variants->pluck('kich_thuoc')->filter()->unique()->values()->all();
        $colorNames = $this->variants->pluck('mau_sac')->filter()->unique()->values();
        $colors = $colorNames->map(fn (string $color): array => [
            'name' => $color,
            'value' => match ($color) {
                'Đen' => '#171717',
                'Trắng' => '#f5f5f4',
                'Đỏ' => '#dc2626',
                'Xanh' => '#2563eb',
                'Xám' => '#737373',
                'Tím' => '#7e22ce',
                default => '#ef5a20',
            },
        ])->all();

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->ten_san_pham,
            'category' => $this->category->ten_danh_muc,
            'brand' => $this->brand?->ten_thuong_hieu ?? 'MOVE+',
            'price' => (int) ($this->variants->min('gia') ?? 0),
            'old_price' => null,
            'badge' => null,
            'image' => $this->imageUrl(),
            'rating' => 4.8,
            'reviews' => 0,
            'colors' => $colors !== [] ? $colors : [['name' => 'Mặc định', 'value' => '#171717']],
            'sizes' => $sizes !== [] ? $sizes : ['Tiêu chuẩn'],
            'description' => $this->mo_ta ?? '',
            'features' => ['Sản phẩm chính hãng', 'Kiểm tra chất lượng trước khi giao', 'Hỗ trợ đổi size trong 30 ngày'],
            'stock' => (int) $this->variants->sum('so_luong'),
            'variants' => $this->variants->map(fn (ProductVariant $variant): array => [
                'id' => $variant->id,
                'label' => trim(($variant->kich_thuoc ?: 'Tiêu chuẩn').' · '.($variant->mau_sac ?: 'Mặc định')),
                'size' => $variant->kich_thuoc ?: 'Tiêu chuẩn',
                'color' => $variant->mau_sac ?: 'Mặc định',
                'price' => (int) $variant->gia,
                'stock' => $variant->so_luong,
            ])->values()->all(),
            'default_variant_id' => $this->variants->first(fn (ProductVariant $variant): bool => $variant->so_luong > 0)?->id,
            'is_favorite' => $isFavorite,
        ];
    }

    public function imageUrl(): string
    {
        if ($this->hinh_anh === null || $this->hinh_anh === '') {
            return asset('images/product-placeholder.svg');
        }

        return str_starts_with($this->hinh_anh, 'storage/')
            ? asset($this->hinh_anh)
            : asset('uploads/products/'.$this->hinh_anh);
    }
}
