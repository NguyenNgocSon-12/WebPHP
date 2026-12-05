<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $table = 'khach_hang';

    protected $fillable = ['tai_khoan_id', 'ho_ten', 'so_dien_thoai'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'tai_khoan_id');
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class, 'khach_hang_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'khach_hang_id');
    }

    public function favoriteEntries(): HasMany
    {
        return $this->hasMany(Favorite::class, 'khach_hang_id');
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'yeu_thich', 'khach_hang_id', 'san_pham_id')->withTimestamps();
    }
}
