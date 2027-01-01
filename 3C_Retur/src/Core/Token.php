<?php

use Ahc\Jwt\JWT;

class Token
{
    public const ACCESS_TTL = 900; // 15 menit

    private static function jwt(): JWT
    {
        // Kunci rahasia dibuat otomatis di tiap laptop dan tidak ikut di-commit
        $file = __DIR__ . '/../../storage/jwt_secret.key';
        if (!is_file($file)) {
            file_put_contents($file, bin2hex(random_bytes(32)), LOCK_EX);
        }

        return new JWT(trim(file_get_contents($file)), 'HS256', self::ACCESS_TTL);
    }

    public static function create(int $userId, string $sessionId): string
    {
        return self::jwt()->encode(['sub' => $userId, 'sid' => $sessionId]);
    }

    public static function read(string $token): array
    {
        try {
            return self::jwt()->decode($token);
        } catch (Exception $e) {
            throw new HttpException(401, 'Token tidak valid atau kedaluwarsa');
        }
    }
}
