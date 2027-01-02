<?php

class ProductRepository
{
    public function all(bool $includeInactive): array
    {
        $where = $includeInactive ? '' : 'WHERE is_active = 1';

        return Database::connection()->query("SELECT * FROM products $where ORDER BY name")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $p): int
    {
        $db = Database::connection();
        $db->prepare('INSERT INTO products (sku, name, price) VALUES (?, ?, ?)')
           ->execute([$p['sku'], $p['name'], $p['price']]);
        $id = (int) $db->lastInsertId();

        // Produk baru langsung punya stok 0 di semua lokasi
        $db->prepare('INSERT INTO stocks (location_id, product_id, qty) SELECT id, ?, 0 FROM locations')
           ->execute([$id]);

        return $id;
    }

    public function update(int $id, array $p): void
    {
        Database::connection()
            ->prepare('UPDATE products SET sku = ?, name = ?, price = ?, is_active = ? WHERE id = ?')
            ->execute([$p['sku'], $p['name'], $p['price'], $p['is_active'], $id]);
    }

    public function deactivate(int $id): void
    {
        Database::connection()->prepare('UPDATE products SET is_active = 0 WHERE id = ?')->execute([$id]);
    }
}
