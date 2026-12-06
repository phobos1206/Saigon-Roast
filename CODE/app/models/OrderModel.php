<?php

/** Database access for `orders` and `order_items`. Rows are returned as associative arrays. */
final class OrderModel
{
    public static function create(array $order): int
    {
        $pdo     = Database::connection();
        $columns = array_keys($order);   // keys are written by our own code, never by the user
        $marks   = implode(',', array_fill(0, count($columns), '?'));

        $stmt = $pdo->prepare('INSERT INTO orders (' . implode(',', $columns) . ') VALUES (' . $marks . ')');
        $stmt->execute(array_values($order));
        return (int) $pdo->lastInsertId();
    }

    public static function addItem(int $orderId, array $line): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, guest_price, unit_price, quantity, line_total)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $orderId, $line['product_id'], $line['product_name'],
            $line['guest_price'], $line['unit_price'], $line['quantity'], $line['line_total'],
        ]);
    }

    public static function findById(int $id): ?array
    {
        return self::one('SELECT * FROM orders WHERE id = ?', [$id]);
    }

    public static function findByNumber(string $number): ?array
    {
        return self::one('SELECT * FROM orders WHERE order_number = ?', [strtoupper(trim($number))]);
    }

    public static function findByNumberAndEmail(string $number, string $email): ?array
    {
        return self::one(
            'SELECT * FROM orders WHERE order_number = ? AND LOWER(customer_email) = ?',
            [strtoupper(trim($number)), strtolower(trim($email))]
        );
    }

    public static function numberExists(string $number): bool
    {
        return self::one('SELECT id FROM orders WHERE order_number = ?', [$number]) !== null;
    }

    public static function items(int $orderId): array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function forUser(int $userId, int $limit, int $offset): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function countForUser(int $userId): int
    {
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function markPaid(int $id): void
    {
        $stmt = Database::connection()->prepare("UPDATE orders SET payment_status = 'paid', paid_at = ? WHERE id = ?");
        $stmt->execute([date('Y-m-d H:i:s'), $id]);
    }

    /** The owner (member) or a guest who placed / looked up this order in the current session. */
    public static function canAccess(array $order, ?array $user): bool
    {
        if ($user !== null && $order['user_id'] !== null && (int) $order['user_id'] === (int) $user['id']) {
            return true;
        }
        return in_array((int) $order['id'], array_map('intval', $_SESSION['guest_orders'] ?? []), true);
    }

    public static function rememberGuestOrder(int $orderId): void
    {
        $ids = array_map('intval', $_SESSION['guest_orders'] ?? []);
        if (!in_array($orderId, $ids, true)) {
            $ids[] = $orderId;
        }
        $_SESSION['guest_orders'] = $ids;
    }

    private static function one(string $sql, array $params): ?array
    {
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
