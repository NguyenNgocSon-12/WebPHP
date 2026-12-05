<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $table = 'danh_muc';

    protected $fillable = ['ten_danh_muc', 'mo_ta'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'danh_muc_id');
    }
}
