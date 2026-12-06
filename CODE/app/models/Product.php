<?php

/** Row of the `products` table (owned by the database/catalogue members; we only read it and reduce stock). */
class Product
{
    public $id;
    public $name;
    public $price;  // whole VND
    public $stock;

    public static function fromRow(array $row): self
    {
        $p        = new self();
        $p->id    = (int) $row['id'];
        $p->name  = $row['name'];
        $p->price = (int) $row['price'];
        $p->stock = (int) $row['stock'];
        return $p;
    }

    /** @return Product[] indexed by product id */
    public static function findByIds(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt  = Database::connection()->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($marks)");
        $stmt->execute(array_values($ids));

        $found = [];
        foreach ($stmt->fetchAll() as $row) {
            $found[(int) $row['id']] = self::fromRow($row);
        }
        return $found;
    }

    /**
     * Atomically takes $qty from stock. The "stock >= ?" condition means two buyers can never
     * both get the last item: the second UPDATE touches 0 rows and we report failure.
     */
    public static function decrementStock(int $id, int $qty): bool
    {
        $stmt = Database::connection()->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
        $stmt->execute([$qty, $id, $qty]);
        return $stmt->rowCount() === 1;
    }
}
