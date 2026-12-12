<?php

namespace App\Enums;

/**
 * Shared by the customer side (checkout / my orders) and the admin area.
 * Flow: pending -> processing -> shipped -> completed, and an order can be cancelled
 * while it is still pending or processing.
 */
enum OrderStatus: string
{
    case Pending    = 'pending';
    case Processing = 'processing';
    case Shipped    = 'shipped';
    case Completed  = 'completed';
    case Cancelled  = 'cancelled';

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

    /** Bootstrap 5 badge classes (used by both the customer and the admin views). */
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

    /** Name used by the admin views. */
    public function badgeClass(): string
    {
        return $this->badge();
    }

    /** @return array<int, self> statuses an order in this status may be moved to */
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
}
