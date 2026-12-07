<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod  = 'cod';
    case Card = 'card'; // simulated card payment, no real gateway

    public function label(): string
    {
        return match ($this) {
            self::Cod  => 'Cash on delivery',
            self::Card => 'Card (simulated)',
        };
    }
}
