<?php

/** One coupon rule: percent or fixed amount, optional minimum order, expiry and usage limit. */
class Coupon
{
    public $id;
    public $code;
    public $type;        // 'percent' | 'fixed'
    public $value;
    public $minSubtotal;
    public $usageLimit;  // null = unlimited
    public $usedCount;
    public $isActive;
    public $expiresAt;   // null = never

    public static function fromRow(array $row): self
    {
        $c              = new self();
        $c->id          = (int) $row['id'];
        $c->code        = $row['code'];
        $c->type        = $row['type'];
        $c->value       = (int) $row['value'];
        $c->minSubtotal = (int) $row['min_subtotal'];
        $c->usageLimit  = $row['usage_limit'] === null ? null : (int) $row['usage_limit'];
        $c->usedCount   = (int) $row['used_count'];
        $c->isActive    = (int) $row['is_active'] === 1;
        $c->expiresAt   = $row['expires_at'];
        return $c;
    }

    public static function findByCode(string $code): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM coupons WHERE code = ?');
        $stmt->execute([strtoupper(trim($code))]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /** Customer-friendly reason why the coupon cannot be used now, or null when it is valid. */
    public function errorFor(int $subtotal): ?string
    {
        if (!$this->isActive) {
            return 'This coupon is not active.';
        }
        if ($this->expiresAt !== null && strtotime($this->expiresAt) < time()) {
            return 'This coupon has expired.';
        }
        if ($this->usageLimit !== null && $this->usedCount >= $this->usageLimit) {
            return 'This coupon has reached its usage limit.';
        }
        if ($subtotal < $this->minSubtotal) {
            return 'Minimum order for this coupon is ' . money($this->minSubtotal) . '.';
        }
        return null;
    }

    /** Discount in VND, never more than the subtotal. Call errorFor() first. */
    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === 'percent'
            ? (int) floor($subtotal * $this->value / 100)
            : $this->value;

        return max(0, min($discount, $subtotal));
    }

    /** Counts one use, but only if the usage limit still allows it (safe when two orders race). */
    public function consume(): bool
    {
        $stmt = Database::connection()->prepare(
            'UPDATE coupons SET used_count = used_count + 1 WHERE id = ? AND (usage_limit IS NULL OR used_count < usage_limit)'
        );
        $stmt->execute([$this->id]);
        return $stmt->rowCount() === 1;
    }
}
