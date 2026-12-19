<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Giỏ hàng lưu trong session: session('cart') = [product_id => quantity].
 * Đây là nơi DUY NHẤT đọc/ghi session giỏ hàng.
 */
class CartService
{
    public const SESSION_KEY = 'cart';

    /** @return array<int,int> product_id => quantity (chỉ giữ số lượng > 0) */
    public function raw(): array
    {
        $cart = [];
        foreach ((array) session(self::SESSION_KEY, []) as $id => $qty) {
            if ((int) $qty > 0) {
                $cart[(int) $id] = (int) $qty;
            }
        }

        return $cart;
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function quantityOf(int $productId): int
    {
        return $this->raw()[$productId] ?? 0;
    }

    public function set(int $productId, int $quantity): void
    {
        $cart = $this->raw();

        if ($quantity > 0) {
            $cart[$productId] = $quantity;
        } else {
            unset($cart[$productId]);
        }

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $this->set($productId, 0);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /** Giỏ hàng rỗng (bỏ qua các sản phẩm đã bị xoá hoặc ẩn). */
    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();

        if ($cart === []) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(fn (int $qty, int $id) => $products->has($id)
                ? ['product' => $products[$id], 'quantity' => $qty]
                : null)
            ->filter()
            ->values();
    }
}
