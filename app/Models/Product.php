<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'title',
        'description',
        'price',
        'discount_price',
        'discount_start',
        'discount_end',
        'is_active',
        'qr_image',
        'image',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'discount_start' => 'datetime',
            'discount_end' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(ProductContact::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(SellerNotification::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithDiscount($query)
    {
        return $query->where('discount_price', '>', 0)
            ->where('discount_start', '<=', now())
            ->where('discount_end', '>=', now());
    }

    public function scopeByCategory($query, ?string $category)
    {
        return $category
            ? $query->where('category', $category)
            : $query;
    }
}
