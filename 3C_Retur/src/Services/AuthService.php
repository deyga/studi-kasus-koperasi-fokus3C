<?php

class AuthService
{
    public const REFRESH_TTL = 604800; // 7 hari

    private UserRepository $users;
    private SessionRepository $sessions;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->sessions = new SessionRepository();
    }

    public function login(string $username, string $password): array
    {
        $user = $this->users->findByUsername($username);
        if (!$user || !$user['is_active'] || !password_verify($password, $user['password_hash'])) {
            throw new HttpException(401, 'Username atau password salah');
        }

        $sessionId = bin2hex(random_bytes(32));
        $secret = bin2hex(random_bytes(32));
        $this->sessions->create($sessionId, $user['id'], hash('sha256', $secret), self::REFRESH_TTL);

        return $this->tokens($user['id'], $sessionId, $secret);
    }

    public function refresh(string $refreshToken): array
    {
        [$sessionId, $secret] = array_pad(explode('.', $refreshToken, 2), 2, '');
        $user = $this->sessions->findActiveUser($sessionId);

        if ($user === null || !hash_equals($user['refresh_hash'], hash('sha256', $secret))) {
            throw new HttpException(401, 'Sesi sudah berakhir, silakan login ulang');
        }

        // Refresh token lama langsung tidak berlaku
        $newSecret = bin2hex(random_bytes(32));
        if (!$this->sessions->rotate($sessionId, $user['refresh_hash'], hash('sha256', $newSecret))) {
            throw new HttpException(401, 'Sesi sudah berakhir, silakan login ulang');
        }

        return $this->tokens($user['id'], $sessionId, $newSecret);
    }

    public function logout(string $sessionId): void
    {
        $this->sessions->revoke($sessionId);
    }

    private function tokens(int $userId, string $sessionId, string $secret): array
    {
        return [
            'access_token'  => Token::create($userId, $sessionId),
            'refresh_token' => $sessionId . '.' . $secret,
        ];
    }
}
