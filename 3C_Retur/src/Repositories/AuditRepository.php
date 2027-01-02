<?php

class AuditRepository
{
    public function record(int $userId, string $action, string $entity, int $entityId, array $detail): void
    {
        Database::connection()->prepare(
            'INSERT INTO audit_logs (user_id, action, entity, entity_id, detail) VALUES (?, ?, ?, ?, ?)'
        )->execute([$userId, $action, $entity, $entityId, json_encode($detail)]);
    }
}
