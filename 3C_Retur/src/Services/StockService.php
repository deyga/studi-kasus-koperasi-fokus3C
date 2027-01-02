<?php

class StockService
{
    public function listFor(array $user, ?int $requested): array
    {
        // Selain admin hanya boleh melihat stok lokasinya sendiri
        $locationId = $user['role'] === 'admin' ? $requested : (int) $user['location_id'];

        return (new StockRepository())->list($locationId);
    }
}
