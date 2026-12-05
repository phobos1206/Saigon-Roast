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
