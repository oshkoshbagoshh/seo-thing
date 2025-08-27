<?php
namespace App\Services;

final class SecurityService
{
    public static function generateApiKey(int $bytes = 32): string
    {
        $raw = random_bytes($bytes);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }
}
