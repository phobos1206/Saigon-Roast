<?php

/**
 * Read-only view of the shopping cart kept in the session by the cart page:
 *   $_SESSION['cart'] = [ product_id => quantity, ... ]
 * If the cart owner stores it differently, only this class has to change.
 */
final class Cart
{
    const KEY = 'cart';

    /** @return array<int,int> product_id => quantity (only positive quantities) */
    public static function raw(): array
    {
        $clean = [];
        foreach ((array) ($_SESSION[self::KEY] ?? []) as $id => $qty) {
            if ((int) $qty > 0) {
                $clean[(int) $id] = (int) $qty;
            }
        }
        return $clean;
    }

    /** @return array<int,array{product:Product,quantity:int}> */
    public static function items(): array
    {
        $raw      = self::raw();
        $products = Product::findByIds(array_keys($raw));

        $items = [];
        foreach ($raw as $id => $qty) {
            if (isset($products[$id])) {
                $items[] = ['product' => $products[$id], 'quantity' => $qty];
            }
        }
        return $items;
    }

    public static function isEmpty(): bool
    {
        return self::raw() === [];
    }

    public static function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }
}
