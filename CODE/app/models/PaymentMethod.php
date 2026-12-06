<?php

final class PaymentMethod
{
    const COD  = 'cod';   // cash on delivery
    const CARD = 'card';  // simulated card payment (no real gateway)

    public static function all(): array
    {
        return [self::COD => 'Cash on delivery', self::CARD => 'Card (simulated)'];
    }

    public static function label(string $method): string
    {
        return self::all()[$method] ?? $method;
    }
}
