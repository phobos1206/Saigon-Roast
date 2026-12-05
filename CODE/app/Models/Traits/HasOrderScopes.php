<?php

namespace App\Models\Traits;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * Gắn trait này vào App\Models\Order:
 *   use HasOrderScopes;
 * Và khai báo cast:
 *   protected $casts = ['status' => OrderStatus::class];
 */
trait HasOrderScopes
{
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        // Escape ký tự wildcard của SQL LIKE (\, %, _)
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], trim($term));
        $like = "%{$escaped}%";

        return $query->where(function (Builder $q) use ($like) {
            $q->where('order_code', 'like', $like)
              ->orWhere('customer_name', 'like', $like)
              ->orWhere('customer_email', 'like', $like);
        });
    }

    public function scopeBetweenDates(Builder $query, ?string $fromDate, ?string $toDate): Builder
    {
        if (filled($fromDate)) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if (filled($toDate)) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        return $query;
    }

    public function scopeRevenue(Builder $query): Builder
    {
        return $query->where('status', '!=', OrderStatus::Cancelled->value);
    }
}
