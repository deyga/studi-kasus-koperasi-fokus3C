<?php

class AuthHandler
{
    private const COOKIE = 'refresh_token';

    private AuthService $service;

    public function __construct()
    {
        $this->service = new AuthService();
    }

    public function login(): void
    {
        $body = json_decode(file_get_contents('php://input'), true);
        $username = $body['username'] ?? null;
        $password = $body['password'] ?? null;

        if (!is_string($username) || !is_string($password) || trim($username) === '' || $password === '') {
            throw new HttpException(422, 'Username dan password wajib diisi');
        }

        $this->send($this->service->login(trim($username), $password));
    }

    public function refresh(): void
    {
        $this->send($this->service->refresh((string) ($_COOKIE[self::COOKIE] ?? '')));
    }

    public function logout(): void
    {
        $user = Auth::user();
        $this->service->logout($user['session_id']);
        $this->cookie('', time() - 3600);
        Response::json(200, ['message' => 'Logout berhasil']);
    }

    public function me(): void
    {
        $user = Auth::user();
        unset($user['session_id'], $user['refresh_hash']);
        Response::json(200, ['user' => $user]);
    }

    private function send(array $tokens): void
    {
        $this->cookie($tokens['refresh_token'], time() + AuthService::REFRESH_TTL);
        Response::json(200, [
            'access_token' => $tokens['access_token'],
            'token_type'   => 'Bearer',
            'expires_in'   => Token::ACCESS_TTL,
        ]);
    }

    private function cookie(string $value, int $expires): void
    {
        setcookie(self::COOKIE, $value, [
            'expires'  => $expires,
            'path'     => '/api/auth',
            'httponly' => true,
            'samesite' => 'Strict',
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
    }
}
