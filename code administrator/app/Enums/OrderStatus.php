<?php

namespace App\Enums;

/** Shared with the admin area: pending -> processing -> shipped -> completed (or cancelled). */
enum OrderStatus: string
{
    case Pending    = 'pending';
    case Processing = 'processing';
    case Shipped    = 'shipped';
    case Completed  = 'completed';
    case Cancelled  = 'cancelled';

    /** @return OrderStatus[] statuses an admin may move to from the current status */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending    => [self::Processing, self::Cancelled],
            self::Processing => [self::Shipped, self::Cancelled],
            self::Shipped    => [self::Completed],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /** Alias used by the admin views (same as badge()). */
    public function badgeClass(): string
    {
        return $this->badge();
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending    => 'Pending',
            self::Processing => 'Processing',
            self::Shipped    => 'Shipped',
            self::Completed  => 'Completed',
            self::Cancelled  => 'Cancelled',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending    => 'bg-warning text-dark',
            self::Processing => 'bg-info text-dark',
            self::Shipped    => 'bg-primary',
            self::Completed  => 'bg-success',
            self::Cancelled  => 'bg-secondary',
        };
    }
}
