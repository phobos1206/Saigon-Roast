<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Traits\HasOrderScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, HasOrderScopes;   // HasOrderScopes gives the admin: status(), search(), betweenDates(), revenue()

    protected $guarded = [];

    protected $casts = [
        'status'         => OrderStatus::class,
        'payment_method' => PaymentMethod::class,
        'paid_at'        => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /** Owner (member) or a guest who placed / looked up this order in the current session. */
    public function isAccessibleBy(?User $user): bool
    {
        if ($user && $this->user_id !== null && (int) $this->user_id === (int) $user->id) {
            return true;
        }

        return in_array($this->id, (array) session('guest_order_ids', []));
    }
}
