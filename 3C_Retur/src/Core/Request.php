<?php

class Request
{
    public static function json(): array
    {
        $body = json_decode(file_get_contents('php://input'), true);
        if (!is_array($body)) {
            throw new HttpException(422, 'Body harus berupa JSON yang valid');
        }

        return $body;
    }
}
