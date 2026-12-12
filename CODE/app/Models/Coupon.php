<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active'  => 'boolean',
        'expires_at' => 'datetime',
    ];

    public static function findByCode(string $code): ?self
    {
        return static::where('code', strtoupper(trim($code)))->first();
    }

    /** Returns a customer-friendly reason the coupon cannot be used, or null if it is valid. */
    public function errorFor(int $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'This coupon is not active.';
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'This coupon has expired.';
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'This coupon has reached its usage limit.';
        }
        if ($subtotal < (int) $this->min_subtotal) {
            return 'Minimum order for this coupon is ' . \App\Support\Money::format((int) $this->min_subtotal) . '.';
        }
        return null;
    }

    /** Discount in VND, never more than the subtotal. Call errorFor() first. */
    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === 'percent'
            ? (int) floor($subtotal * (int) $this->value / 100)
            : (int) $this->value;

        return max(0, min($discount, $subtotal));
    }
}
