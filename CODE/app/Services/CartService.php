<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Minimal read-only view of the session cart: session('cart') = [product_id => quantity].
 * If the cart owner uses another structure, only this class needs to change.
 */
class CartService
{
    public const KEY = 'cart';

    public function raw(): array
    {
        return array_filter((array) session(self::KEY, []), fn ($qty) => (int) $qty > 0);
    }

    /** @return Collection<int, array{product: Product, quantity: int}> */
    public function items(): Collection
    {
        $raw = $this->raw();
        if (! $raw) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->map(fn ($qty, $id) => $products->has($id)
                ? ['product' => $products[$id], 'quantity' => (int) $qty]
                : null)
            ->filter()
            ->values();
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }
}
