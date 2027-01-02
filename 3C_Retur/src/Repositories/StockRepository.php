<?php

class StockRepository
{
    public function list(?int $locationId): array
    {
        $sql = 'SELECT s.location_id, l.name AS location, s.product_id, p.sku, p.name AS product, s.qty
                FROM stocks s
                JOIN locations l ON l.id = s.location_id
                JOIN products p ON p.id = s.product_id';
        $params = [];
        if ($locationId !== null) {
            $sql .= ' WHERE s.location_id = ?';
            $params[] = $locationId;
        }
        $stmt = Database::connection()->prepare($sql . ' ORDER BY s.location_id, p.name');
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
