<?php

class UserRepository
{
    public function findByUsername(string $username): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, password_hash, is_active FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        return $stmt->fetch() ?: null;
    }
}
