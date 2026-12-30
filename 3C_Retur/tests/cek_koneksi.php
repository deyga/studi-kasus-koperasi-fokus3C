<?php
require __DIR__ . '/../src/Core/Database.php';

try {
    $total = Database::connection()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    echo "Koneksi berhasil. Jumlah akun: {$total}" . PHP_EOL;
} catch (PDOException $e) {
    echo 'Koneksi gagal: ' . $e->getMessage() . PHP_EOL;
}