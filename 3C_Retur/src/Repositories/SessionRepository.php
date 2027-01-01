<?php

class SessionRepository
{
    public function create(string $id, int $userId, string $refreshHash, int $ttl): void
    {
        Database::connection()->prepare(
            'INSERT INTO user_sessions (id, user_id, refresh_hash, expires_at)
             VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND))'
        )->execute([$id, $userId, $refreshHash, $ttl]);
    }

    public function findActiveUser(string $sessionId): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT u.id, u.name, u.username, u.location_id, r.name AS role,
                    s.id AS session_id, s.refresh_hash
             FROM user_sessions s
             JOIN users u ON u.id = s.user_id
             JOIN roles r ON r.id = u.role_id
             WHERE s.id = ? AND s.revoked_at IS NULL AND s.expires_at > NOW() AND u.is_active = 1'
        );
        $stmt->execute([$sessionId]);

        return $stmt->fetch() ?: null;
    }

    public function rotate(string $id, string $oldHash, string $newHash): bool
    {
        $stmt = Database::connection()->prepare(
            'UPDATE user_sessions SET refresh_hash = ? WHERE id = ? AND refresh_hash = ?'
        );
        $stmt->execute([$newHash, $id, $oldHash]);

        return $stmt->rowCount() === 1;
    }

    public function revoke(string $id): void
    {
        Database::connection()
            ->prepare('UPDATE user_sessions SET revoked_at = NOW() WHERE id = ?')
            ->execute([$id]);
    }
}
