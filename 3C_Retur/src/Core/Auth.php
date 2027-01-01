<?php

class Auth
{
    /** Kembalikan user yang login. Isi $roles untuk membatasi peran. */
    public static function user(array $roles = []): array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/^Bearer\s+(\S+)$/i', $header, $match)) {
            throw new HttpException(401, 'Silakan login terlebih dahulu');
        }

        $claims = Token::read($match[1]);
        $user = (new SessionRepository())->findActiveUser((string) ($claims['sid'] ?? ''));
        if ($user === null) {
            throw new HttpException(401, 'Sesi sudah berakhir');
        }

        if ($roles !== [] && !in_array($user['role'], $roles, true)) {
            throw new HttpException(403, 'Anda tidak berhak melakukan aksi ini');
        }

        return $user;
    }
}
