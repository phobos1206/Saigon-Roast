<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'roast_level',
        'origin',
        'tasting_notes',
        'weight_grams',
        'price',
        'stock',
        'image',
        'description',
        'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Tính giá thành viên (giảm 10% theo config/shop.php)
     */
    public function getMemberPriceAttribute(): int
    {
        $discountPercent = (int) config('shop.member_discount_percent', 10);
        return (int) round($this->price * (100 - $discountPercent) / 100);
    }

    /**
     * Trả về giá áp dụng dựa vào trạng thái đăng nhập
     */
    public function effectivePrice(?User $user = null): int
    {
        return $user ? $this->member_price : (int) $this->price;
    }
}
