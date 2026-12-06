<?php

/** Order status values. The admin area changes orders.status using these constants. */
final class OrderStatus
{
    const PENDING    = 'pending';
    const PROCESSING = 'processing';
    const SHIPPED    = 'shipped';
    const COMPLETED  = 'completed';
    const CANCELLED  = 'cancelled';

    public static function label(string $status): string
    {
        $labels = [
            self::PENDING    => 'Pending',
            self::PROCESSING => 'Processing',
            self::SHIPPED    => 'Shipped',
            self::COMPLETED  => 'Completed',
            self::CANCELLED  => 'Cancelled',
        ];
        return $labels[$status] ?? ucfirst($status);
    }

    /** CSS class used for the coloured badge. */
    public static function badge(string $status): string
    {
        return 'badge badge-' . $status;
    }
}
